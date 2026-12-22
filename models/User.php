<?php
class User
{
    public function account($id) {
        return firstRow("SELECT id,name,email,building,status,role FROM users WHERE id=?",[$id]);
    }

    public function byEmail($email) {
        return firstRow("SELECT * FROM users WHERE email=?",[$email]);
    }

    public function registerUser($name,$email,$building,$password) {
        $hash = password_hash($password,PASSWORD_DEFAULT);
        return runSQL("INSERT INTO users(name,email,building,password_hash) VALUES(?,?,?,?)",
                      [$name,$email,$building,$hash])->insert_id;
    }

    public function updateRequest($name,$building,$uid) {
        runSQL("UPDATE users SET name=?, building=? WHERE id=? AND status='Pending'",[$name,$building,$uid]);
    }

    public function updateProfile($name,$email,$building,$hash,$uid) {
        runSQL("UPDATE users SET name=?,email=?,building=?,password_hash=? WHERE id=?",
               [$name,$email,$building,$hash,$uid]);
    }
}
