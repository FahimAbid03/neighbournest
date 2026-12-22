<?php
class Report
{
    public function reports() {
        return rows("SELECT r.id,p.title,r.reason,r.status FROM reports r JOIN posts p ON p.id=r.post_id ORDER BY r.id DESC");
    }

    public function reviewReport($choice,$id) {
        $old = $choice === 'Restored' ? 'Hidden' : 'Pending review';
        return runSQL("UPDATE reports SET status=? WHERE id=? AND status=?",[$choice,$id,$old])->affected_rows;
    }

    public function reportPost($uid,$id,$reason) {
        runSQL("INSERT INTO reports(user_id,post_id,reason) VALUES(?,?,?)",[$uid,$id,$reason]);
    }
}
