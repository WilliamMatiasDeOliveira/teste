<?php
declare(strict_types=1);

namespace App\Controllers;

class AdminController extends Controller
{
    public function login()
    {
        $this->createLayout('admin/login', 'Login');
    }

    public function dashboard(){
        $this->createLayout('admin/dashboard', 'Dashboard');
    }
}