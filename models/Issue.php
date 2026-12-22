<?php
class Issue
{
    public function loadIssues(&$data,$uid,$page,$selectedId) {
        $data['issues'] = rows("SELECT i.*,(SELECT COUNT(*) FROM issue_support WHERE issue_id=i.id) AS supports
                                FROM issues i ORDER BY id DESC");
        $data['supportedIssues'] = array_column(rows("SELECT issue_id FROM issue_support WHERE user_id=?",[$uid]),'issue_id');
        foreach ($data['issues'] as &$issue) {
            if ($page === 'issue' && $issue['id'] == $selectedId) {
                $issue['updates'] = array_column(rows("SELECT CONCAT(DATE_FORMAT(created_at,'%d %b %Y'), ' - ',status,' - ',progress) AS line
                    FROM issue_updates WHERE issue_id=? ORDER BY id",[$issue['id']]),'line');
            }
        }
    }

    public function saveIssue($uid,$title,$category,$location,$description) {
        return runSQL("INSERT INTO issues(user_id,title,category,location,description) VALUES(?,?,?,?,?)",
                      [$uid,$title,$category,$location,$description])->insert_id;
    }

    public function addProgress($id,$status,$progress) {
        runSQL("UPDATE issues SET status=? WHERE id=?",[$status,$id]);
        runSQL("INSERT INTO issue_updates(issue_id,status,progress) VALUES(?,?,?)",[$id,$status,$progress]);
    }

    public function issueExists($id) {
        return firstRow("SELECT id FROM issues WHERE id=?",[$id]);
    }

    public function recordIssue($uid,$input) {
        global $conn;
        $conn->begin_transaction();
        $id = $this->saveIssue($uid,$input['title'],$input['category'],$input['location'],$input['description']);
        $this->addProgress($id,'Open','Issue submitted.');
        $conn->commit();
    }

    public function updateIssue($id,$status,$progress) {
        global $conn;
        $conn->begin_transaction();
        $this->addProgress($id,$status,$progress);
        $conn->commit();
    }

    public function toggleSupport($uid,$id)
    {
        $existing = firstRow("SELECT user_id FROM issue_support WHERE user_id=? AND issue_id=?",[$uid,$id]);
        if ($existing) {
            runSQL("DELETE FROM issue_support WHERE user_id=? AND issue_id=?",[$uid,$id]);
        } else {
            runSQL("INSERT INTO issue_support(user_id,issue_id) VALUES(?,?)",[$uid,$id]);
        }
        $row = firstRow("SELECT COUNT(*) AS total FROM issue_support WHERE issue_id=?",[$id]);
        return ['active'=>!$existing, 'count'=>$row['total']];
    }
}
