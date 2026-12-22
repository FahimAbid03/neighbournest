<?php
defined('APP') or exit;
session_name('NNSESSION');
$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$path = rtrim($path,'/') . '/';
session_set_cookie_params(['path'=>$path, 'httponly'=>true, 'samesite'=>'Lax']);
session_start();
header('Cache-Control: no-store');
$_SESSION['token'] ??= bin2hex(random_bytes(24));

function go($page) {
    header("Location: index.php?page=" . $page);
    exit;
}

function reply($errors = [], $next = '', $extra = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['valid'=>!$errors, 'errors'=>$errors, 'next'=>$next] + $extra);
    exit;
}

function fail($message) {
    reply(['request'=>$message]);
}

class Controller
{
    protected $user, $uid, $admin, $approved, $input, $id;

    public function __construct($user, $input = [])
    {
        $this->user = $user;
        $this->uid = $user['id'] ?? 0;
        $this->admin = $user && $user['role'] === 'Admin';
        $this->approved = $user && $user['status'] === 'Approved';
        $this->input = $input;
        $this->id = $input['id'] ?? null;
    }

    protected function validate($validator)
    {
        $errors = $validator->check($this->input);
        if ($errors) reply($errors);
        return $this->input;
    }
}
