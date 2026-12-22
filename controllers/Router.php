<?php
class Router
{
    public function run()
    {
        $uid = $_SESSION['uid'] ?? 0;
        $user = (new User())->account($uid);
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller = new PageController($user);
            $controller->index();
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }
        if (!hash_equals($_SESSION['token'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
            fail('Session changed. Refresh the page and try again.');
        }

        $input = $this->readInput();
        $action = $_GET['action'] ?? '';
        if (!is_string($action)) fail('Invalid action.');
        $this->dispatch($action,$user,$input);
    }

    private function dispatch($action,$user,$input)
    {
        $account = new AccountController($user, $input);
        switch ($action) {
            case 'login': $account->login(); return;
            case 'logout': $account->logout(); return;
            case 'register': $account->register(); return;
            case 'pending-profile': $account->editRequest(); return;
        }
        if (!$user || $user['status'] !== 'Approved') fail('Approval required.');
        $this->residentAction($action,$user,$input);
    }

    private function residentAction($action,$user,$input)
    {
        $posts = new PostController($user, $input);
        $events = new EventController($user, $input);
        $issues = new IssueController($user, $input);
        switch ($action) {
            case 'profile-edit': (new AccountController($user,$input))->editProfile(); return;
            case 'post': $posts->save(); return;
            case 'comment': $posts->comment(); return;
            case 'report': $posts->report(); return;
            case 'complete': $posts->complete(); return;
            case 'like': $posts->like(); return;
            case 'rsvp': $events->rsvp(); return;
            case 'issue': $issues->create(); return;
            case 'support': $issues->support(); return;
        }
        if ($user['role'] !== 'Admin') fail('Admin access required.');
        $this->adminAction($action,$user,$input);
    }

    private function adminAction($action,$user,$input)
    {
        $issues = new IssueController($user,$input);
        $admin = new AdminController($user, $input);
        switch ($action) {
            case 'issue-update': $issues->update(); return;
            case 'review': $admin->review(); return;
            case 'moderate': $admin->moderate(); return;
            case 'content': $admin->saveContent(); return;
            case 'visibility': $admin->visibility(); return;
            default: fail('Unknown action.');
        }
    }

    private function readInput()
    {
        $input = [];
        $passwords = ['password','currentPassword','newPassword','confirm'];
        foreach ($_POST as $key => $value) {
            if (!is_string($value) || str_contains($value, chr(0))) fail('Invalid input.');
            $input[$key] = in_array($key,$passwords,true) ? $value : trim($value);
        }
        if (isset($input['id'])) {
            $input['id'] = filter_var($input['id'], FILTER_VALIDATE_INT);
            if ($input['id'] < 1) fail('Invalid record.');
        }
        $errors = (new InputValidation())->check($input);
        if ($errors) reply($errors);
        return $input;
    }
}

