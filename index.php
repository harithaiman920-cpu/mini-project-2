<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/includes/db_connect.php';

session_start();

use App\Controllers\MainController;

$controller = new MainController($conn);

$action = isset($_GET['action']) ? $_GET['action'] : 'home';

switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    case 'dashboard':
        $controller->dashboard();
        break;
    case 'register':
        $controller->register();
        break;
    case 'admin_dashboard':
        $controller->manageUsers();
        break;
    case 'edit':
        $controller->editUser();
        break;
    case 'delete':
        $controller->handleDelete();
        break;
    case 'change_password':
        $controller->changePassword();
        break;
    case 'add_student':
        $controller->addStudent();
        break;
    case 'upload_pic': // NEW ROUTE
        $controller->uploadProfilePicture();
        break;
    case 'home':
    default:
        $controller->home();
        break;
}