<?php
require_once 'config/database.php';
require_once 'models/Task.php';

class TaskController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->model = new Task($db);
    }

    public function index() {
        $stmt = $this->model->read();
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include_once 'views/task/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->title = $_POST['title'];
            $this->model->description = $_POST['description'];
            if ($this->model->create()) {
                header('Location: index.php');
            }
        }
        include_once 'views/task/create.php';
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header('Location: index.php');
        }
    }
}
?>