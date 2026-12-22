<?php
class PageController extends Controller
{
    public function index()
    {
        $user = $this->user;
        $uid = $user['id'] ?? 0;
        $admin = $this->admin;
        $page = $_GET['page'] ?? 'index';
        $this->checkPage($page);
        if ($page === 'issue-edit' && !$this->selectedId()) go('admin-issues');
        $rememberedEmail = $_COOKIE['nn_email'] ?? '';
        if (!is_string($rememberedEmail)) $rememberedEmail = '';
        $data = [];
        if ($user) {
            $data['account'] = $user;
            $data['account']['requestId'] = $uid;
            $data['members'] = [$user];
        }
        if ($this->approved) $this->loadData($data,$page);
        require "views/$page.php";
    }

    private function selectedId()
    {
        if (!isset($_GET['id'])) return null;
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        return $id > 0 ? $id : null;
    }

    private function checkPage($page)
    {
        $user = $this->user;
        $approved = $this->approved;
        $admin = $this->admin;
        $public = ['index','register','login'];
        $management = ['admin','admin-issues','issue-edit','members','moderation','content','content-form'];
        $resident = ['membership','pending-profile','profile','profile-edit','events','event','issues','issue','issue-form','feed','help','post','post-form','services'];

        if (!in_array($page, array_merge($public,$management,$resident), true)) {
            http_response_code(404);
            exit('Page not found.');
        }
        if (!$user && !in_array($page,$public)) go('login');
        if ($user && in_array($page,$public)) go($approved ? ($admin ? 'admin' : 'feed') : 'membership');
        if ($user && !$approved && !in_array($page,['membership','pending-profile'])) go('membership');
        if (in_array($page,$management) && !$admin) go('feed');
        if ($page === 'pending-profile' && $user['status'] !== 'Pending') go('membership');
    }

    private function loadData(&$data,$page)
    {
        $admin = $this->admin;
        $uid = $this->uid;
        $managementModel = new Admin();
        $selectedId = $this->selectedId() ?? 1;
        if (in_array($page,['feed','help','post','post-form','profile'])) {
            $term = $page === 'feed' && is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
            (new Post())->loadPosts($data,$uid,$page,$selectedId,$term);
        }
        if (in_array($page,['admin','feed','event','events','content','content-form','profile'])) (new Event())->loadEvents($data,$uid,$admin);
        if (in_array($page,['admin','feed','issue','issues','issue-edit','admin-issues'])) (new Issue())->loadIssues($data,$uid,$page,$selectedId);
        if (in_array($page,['services','admin','content','content-form'])) $data['services'] = (new Service())->services($admin);
        if ($admin && in_array($page,['admin','members'])) $data['members'] = $managementModel->residents();
        if ($admin && in_array($page,['admin','moderation'])) $data['reports'] = (new Report())->reports();
    }
}
