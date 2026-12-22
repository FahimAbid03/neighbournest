<?php
class Service
{
    public function services($admin) {
        $sql = "SELECT *, 'Contact the provider at the listed location' AS contact FROM services";
        if (!$admin) $sql .= " WHERE status='Active'";
        return rows($sql." ORDER BY id");
    }

    public function save($id,$form)
    {
        $values = [$form["title"],$form["details"],$form["location"],$form["description"]];
        if (!$id) {
            runSQL("INSERT INTO services(name,category,location,description) VALUES(?,?,?,?)",$values);
            return true;
        }
        $values[] = $id;
        $stmt = runSQL("UPDATE services SET name=?,category=?,location=?,description=? WHERE id=?",$values);
        // An unchanged row is valid. A missing row is not.
        if ($stmt->affected_rows > 0) return true;
        return firstRow("SELECT id FROM services WHERE id=?",[$id]) !== null;
    }

    public function changeVisibility($choice,$id)
    {
        return runSQL("UPDATE services SET status=? WHERE id=?",[$choice,$id])->affected_rows;
    }

}
