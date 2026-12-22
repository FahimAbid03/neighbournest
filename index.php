<?php
define('APP', true);
require 'controllers/Controller.php';
require 'controllers/Router.php';

try {
    require 'models/database.php';
    require_once 'controllers/AccountController.php';
    require_once 'controllers/AdminController.php';
    require_once 'controllers/EventController.php';
    require_once 'controllers/IssueController.php';
    require_once 'controllers/PageController.php';
    require_once 'controllers/PostController.php';
    require_once 'models/Admin.php';
    require_once 'models/Comment.php';
    require_once 'models/Event.php';
    require_once 'models/Issue.php';
    require_once 'models/Post.php';
    require_once 'models/Report.php';
    require_once 'models/Service.php';
    require_once 'models/User.php';
    require_once 'models/validation/CommentValidation.php';
    require_once 'models/validation/ContentValidation.php';
    require_once 'models/validation/InputValidation.php';
    require_once 'models/validation/IssueUpdateValidation.php';
    require_once 'models/validation/IssueValidation.php';
    require_once 'models/validation/LoginValidation.php';
    require_once 'models/validation/PendingProfileValidation.php';
    require_once 'models/validation/PostValidation.php';
    require_once 'models/validation/ProfileEditValidation.php';
    require_once 'models/validation/RegisterValidation.php';
    require_once 'models/validation/ReportValidation.php';

    $router = new Router();
    $router->run();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        fail($e->getCode() == 1062 ? 'This record already exists.' : 'Check MySQL and your inputs.');
    }
    http_response_code(503);
    exit('Check MySQL, models/database.php and the neighbournest database.');
}
