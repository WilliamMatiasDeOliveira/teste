<?php
declare(strict_types=1);

namespace App\Controllers;

abstract class Controller{

    public function createLayout($page, $title){
        $title = $title ?? "Nome Padrão";
        require_once __DIR__ . "/../../Views/layouts/header.php";
        require_once __DIR__ . "/../../Views/layouts/nav.php";
        require_once __DIR__ . "/../../Views/$page.php";
        require_once __DIR__ . "/../../Views/layouts/footer.php";
    }

    public function middlewareAuth(){
        if(!isset($_SESSION['user'])){
            header("Location: /login");
            exit;
        }
    }

    public function middlewareGuest(){
        if(isset($_SESSION['user'])){
            header("Location: /dashboard");
            exit;
        }
    }

    public function cleanInput($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}