<?php
class Admin
{
    public function residents() {
        return rows("SELECT id,name,building,status FROM users WHERE role='Resident' ORDER BY id DESC");
    }

    public function reviewMember($choice,$id) {
        return runSQL("UPDATE users SET status=? WHERE id=? AND role='Resident' AND status='Pending'",[$choice,$id])->affected_rows;
    }
}
