<?php
declare(strict_types=1);

namespace App\Controllers\Home;

use App\Controllers\Controller;

class HomeController extends Controller{
    public function index(): void
    {
        $this->middlewareGuest();
        $this->createLayout("site/home", "Home");
    }

    
}