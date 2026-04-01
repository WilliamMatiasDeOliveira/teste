<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Login;

class LoginController extends Controller
{

    public function login()
    {
        $old = $_POST;
        $error = [];

        $email = $this->cleanInput($_POST['email']);
        $password = $_POST['password'];

        if (empty($email)) {
            $error['email'] = 'O campo email deve ser preenchido';
        }

        if (empty($password)) {
            $error['password'] = 'O campo password deve ser preenchido';
        }

        if (!empty($error)) {
            $_SESSION['error'] = $error;
            $_SESSION['old'] = $old;
            header('Location: /sc-cont');
            exit;
        }

        $user = new Login();
        $res = $user->login($email, $password);

        if ($res) {
            header('Location: /admin/dashboard');
            exit;
        }

        $_SESSION['message'] = 'Email ou senha incorretos !';
        $_SESSION['old'] = $old;
        header('Location: /sc-cont');
        exit;
    }
}
