<?php
declare(strict_types=1);

namespace App\Controllers\Home;

use App\Controllers\Controller;
use App\Models\AdminSlide;

class HomeController extends Controller{
    public function index(): void
    {
        $this->middlewareGuest();
        $slides = new AdminSlide();
        $slides = $slides->all();
        $_SESSION['slides'] = $slides;
        $this->createLayout("site/home", "Home");
    }

    
}