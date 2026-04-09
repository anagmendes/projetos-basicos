<?php
session_start();

require_once '../app/model/UserModel.php';

class UserController {
    public function index(): void {
        $users = UserModel::getAll();
        require_once '../app/view/user/index.php';
    }

    public function store(): void {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($name) || empty($email)) {
            $_SESSION['error'] = 'Nome e e-mail são obrigatórios.';
            header('Location: /users');
            exit;
        }

        UserModel::create($name, $email);
        header('Location: /users');
        exit;
    }

    public function delete(): void {
        $id = $_GET['id'] ?? '';

        if (!UserModel::delete($id)) {
            $_SESSION['error'] = 'Usuário não encontrado.';
        }

        header('Location: /users');
        exit;
    }
}