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
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // tempo máximo de inatividade (30 min)
        $timeout = 1800;

        if (!isset($_SESSION['user'])) {
            header("Location: /sc-cont");
            exit;
        }

        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > $timeout) {
                session_unset();
                session_destroy();
                header("Location: /sc-cont");
                exit;
            }
        }

        $_SESSION['last_activity'] = time();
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
