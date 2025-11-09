<?php
require_once __DIR__ . '/../core/Controller.php';

class User extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User_model');
    }

    public function index() {
        $data['users'] = $this->userModel->getAllUsers();
        $this->view('list', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->userModel->addUser($_POST);
            header('Location: ../public/index.php');
        }
    }

    public function edit($id) {
        $data['user'] = $this->userModel->getUserById($id);
        $this->view('edit', $data);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->userModel->updateUser($_POST);
            header('Location: ../public/index.php');
        }
    }

    public function delete($id) {
        $this->userModel->deleteUser($id);
        header('Location: ../public/index.php');
    }
}
