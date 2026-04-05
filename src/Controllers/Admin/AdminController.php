<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;

class AdminController extends Controller
{
    // GET
    public function login()
    {
        $this->middlewareGuest();
        $this->createLayout('admin/login', 'Login');
    }

    public function logout()
    {
        $this->middlewareAuth();
        // remove todas as variáveis de sessão
        $_SESSION = [];

        // destrói a sessão
        session_destroy();

        // redireciona para a home
        header("Location: /");
        exit;
    }

    public function dashboard()
    {
        $this->middlewareAuth();
        $this->createLayoutAdmin('admin/dashboard', 'Dashboard');
    }
}
