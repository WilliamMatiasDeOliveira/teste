<?php

declare(strict_types=1);

namespace App\Controllers\Login;

use App\Controllers\Controller;
use App\Models\Login;

class LoginController extends Controller
{

    // POST
    public function login()
    {
        $old = $_POST;
        $error = [];

        $email = $this->cleanInput($_POST['email']);
        $senha = $_POST['senha'];

        if (empty($email)) {
            $error['email'] = 'O campo email deve ser preenchido';
        }

        if (empty($senha)) {
            $error['password'] = 'O campo password deve ser preenchido';
        }

        if (!empty($error)) {
            $_SESSION['error'] = $error;
            $_SESSION['old'] = $old;
            header('Location: /sc-cont');
            exit;
        }

        $user = new Login();
        $res = $user->login($email, $senha);

        if ($res) {
            $_SESSION['user'] = $res;
            header('Location: /admin/dashboard');
            exit;
        }

        $_SESSION['message'] = 'Email ou senha incorretos !';
        $_SESSION['old'] = $old;
        header('Location: /sc-cont');
        exit;
    }
}
