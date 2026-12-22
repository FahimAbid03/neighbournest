<?php
defined('APP') or exit;
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli("127.0.0.1", "root", "", "neighbournest", 3306);
$conn->set_charset("utf8mb4");

// PHP 8.1+ accepts the values directly in execute().
function runSQL($sql, $values = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    $stmt->execute($values);
    return $stmt;
}

function rows($sql, $values = []) {
    return runSQL($sql, $values)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function firstRow($sql, $values = []) {
    return rows($sql, $values)[0] ?? null;
}
