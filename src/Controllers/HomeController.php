<?php
declare(strict_types=1);

namespace App\Controllers;

class HomeController extends Controller{
    public function index(): void
    {
        $this->middlewareGuest();
        $this->createLayout("site/home", "Home");
    }
}