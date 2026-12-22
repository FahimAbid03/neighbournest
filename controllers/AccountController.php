<?php
class AccountController extends Controller
{
    private function signIn($id)
    {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$id;
        $_SESSION['token'] = bin2hex(random_bytes(24));
    }

    public function register()
    {
        if ($this->user) fail('Log out first.');
        $form = $this->validate(new RegisterValidation());
        $model = new User();
        if ($model->byEmail($form['email'])) reply(['email'=>'Email already registered.']);
        $id = $model->registerUser($form['name'],$form['email'],$form['building'],$form['password']);
        $this->signIn($id);
        reply([], 'membership');
    }

    public function login()
    {
        if ($this->user) fail('Log out first.');
        $form = $this->validate(new LoginValidation());
        $user = (new User())->byEmail($form['email']);
        if (!$user || !password_verify($form['password'],$user['password_hash'])) {
            reply(['password'=>'Incorrect email or password.']);
        }
        $this->signIn($user['id']);
        $remember = isset($form['remember']);
        setcookie('nn_email', $remember ? $user['email'] : '', [
            'expires'=> $remember ? time()+7*86400 : time()-3600,
            'path'=>session_get_cookie_params()['path'], 'httponly'=>true, 'samesite'=>'Lax'
        ]);
        if ($user['status'] !== 'Approved') reply([], 'membership');
        reply([], $user['role'] === 'Admin' ? 'admin' : 'feed');
    }

    public function editRequest()
    {
        if (!$this->user || $this->user['status'] !== 'Pending') fail('Check membership status.');
        $form = $this->validate(new PendingProfileValidation());
        (new User())->updateRequest($form['name'],$form['building'],$this->uid);
        reply([], 'membership');
    }

    public function editProfile()
    {
        $form = $this->validate(new ProfileEditValidation());
        $model = new User();
        $existing = $model->byEmail($form['email']);
        if ($existing && $existing['id'] != $this->uid) reply(['email'=>'Email already used.']);
        $hash = $model->byEmail($this->user['email'])['password_hash'];
        if (($form['newPassword'] ?? '') !== '') {
            if (!password_verify($form['currentPassword'],$hash)) reply(['currentPassword'=>'Incorrect current password.']);
            $hash = password_hash($form['newPassword'],PASSWORD_DEFAULT);
        }
        $model->updateProfile($form['name'],$form['email'],$form['building'],$hash,$this->uid);
        if ($form['email'] !== $this->user['email']) {
            setcookie('nn_email','',time()-3600,session_get_cookie_params()['path']);
        }
        reply([], 'profile');
    }

    public function logout()
    {
        $path = session_get_cookie_params()['path'];
        session_unset();
        session_destroy();
        setcookie(session_name(), '', time()-3600, $path);
        reply([], 'login');
    }
}
