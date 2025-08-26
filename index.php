
<?php
// Front controller
require_once 'config/database.php';
require_once 'controllers/TaskController.php';

$controller = new TaskController();
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
?>