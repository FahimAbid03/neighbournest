<?php
class Event
{
    public function loadEvents(&$data,$uid,$admin) {
        $sql = "SELECT e.*,details AS time,
                (SELECT COUNT(*) FROM event_rsvps WHERE event_id=e.id) AS people FROM events e";
        if (!$admin) $sql .= " WHERE status='Published'";
        $data['events'] = rows($sql." ORDER BY id");
        $data['joinedEvents'] = array_column(rows("SELECT event_id FROM event_rsvps r JOIN events e
            ON r.event_id=e.id WHERE user_id=? AND status='Published'",[$uid]),'event_id');
    }

    public function publishedEvent($id) {
        return firstRow("SELECT id FROM events WHERE id=? AND status='Published'",[$id]);
    }

    public function toggleRsvp($uid,$id)
    {
        $existing = firstRow("SELECT user_id FROM event_rsvps WHERE user_id=? AND event_id=?",[$uid,$id]);
        if ($existing) {
            runSQL("DELETE FROM event_rsvps WHERE user_id=? AND event_id=?",[$uid,$id]);
        } else {
            runSQL("INSERT INTO event_rsvps(user_id,event_id) VALUES(?,?)",[$uid,$id]);
        }
        $row = firstRow("SELECT COUNT(*) AS total FROM event_rsvps WHERE event_id=?",[$id]);
        return ['active'=>!$existing, 'count'=>$row['total']];
    }

    public function save($id,$form)
    {
        $values = [$form["title"],$form["details"],$form["location"],$form["description"]];
        if (!$id) {
            runSQL("INSERT INTO events(title,details,location,description) VALUES(?,?,?,?)",$values);
            return true;
        }
        $values[] = $id;
        $stmt = runSQL("UPDATE events SET title=?,details=?,location=?,description=? WHERE id=?",$values);
        // An unchanged row is valid. A missing row is not.
        if ($stmt->affected_rows > 0) return true;
        return firstRow("SELECT id FROM events WHERE id=?",[$id]) !== null;
    }

    public function changeVisibility($choice,$id)
    {
        return runSQL("UPDATE events SET status=? WHERE id=?",[$choice,$id])->affected_rows;
    }
}
