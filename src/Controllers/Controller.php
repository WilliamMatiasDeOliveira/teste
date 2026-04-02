<?php

declare(strict_types=1);

namespace App\Controllers;

abstract class Controller
{

    public function createLayout($page, $title)
    {
        $title = $title ?? "Nome Padrão";
        require_once __DIR__ . "/../../Views/layouts/header.php";
        require_once __DIR__ . "/../../Views/layouts/nav.php";
        require_once __DIR__ . "/../../Views/$page.php";
        require_once __DIR__ . "/../../Views/layouts/footer.php";
    }

    public function createLayoutAdmin($page, $title)
    {
        $title = $title ?? "Nome Padrão";
        require_once __DIR__ . "/../../Views/layouts/header.php";
        require_once __DIR__ . "/../../Views/layouts/nav-admin.php";
        require_once __DIR__ . "/../../Views/$page.php";
        require_once __DIR__ . "/../../Views/layouts/footer.php";
    }

    public function middlewareAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /sc-cont");
            exit;
        }
    }

    public function middlewareGuest(): void
    {
        if (isset($_SESSION['user'])) {
            header("Location: /admin/dashboard");
            exit;
        }
    }

    public function cleanInput($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}
