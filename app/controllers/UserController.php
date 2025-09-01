<?php
require_once '../core/Auth.php';

class UserController
{
    public function index()
    {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo '<h1>Acesso Negado</h1><p>Somente administradores.</p>';
            return;
        }
        require_once '../app/models/UserModel.php';
        $users = (new UserModel())->findAll();
        require_once '../app/views/user/index.php';
    }

    public function create()
    {
        if (!Auth::isAdmin()) {
            exit('Negado');
        }

        $error = '';
        if ($_POST) {
            $model = new UserModel();
            if ($model->create($_POST)) {
                header('Location: /user/index');
                exit;
            } else {
                $error = 'Erro ao criar usuário.';
            }
        }
        require_once '../app/views/user/create.php';
    }

    public function edit()
    {
        if (!Auth::isAdmin()) {
            exit('Negado');
        }

        $id = $_GET[0] ?? null;
        if (!$id) exit('ID não informado');

        $model = new UserModel();
        $user = $model->findById($id);
        if (!$user) exit('Usuário não encontrado');

        $error = '';
        if ($_POST) {
            if ($model->update($id, $_POST)) {
                header('Location: /user/index');
                exit;
            } else {
                $error = 'Erro ao atualizar.';
            }
        }
        require_once '../app/views/user/edit.php';
    }

    public function delete()
    {
        if (!Auth::isAdmin()) {
            exit('Negado');
        }

        $id = $_GET[0] ?? null;
        if ($id) {
            (new UserModel())->delete($id);
        }
        header('Location: /user/index');
        exit;
    }
}
