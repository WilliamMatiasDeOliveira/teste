<?php

namespace App\Core;

use App\Controllers\Admin\AdminController;
use App\Controllers\Admin\AdminSlideController;
use App\Controllers\Home\HomeController;
use App\Controllers\Login\LoginController;
use Home;

class Router
{
    private array $routes = [];
    public function __construct()
    {

        $this->routes = [
            "GET" => [
                // rota de entrada da aplicação
                "/" => [HomeController::class, "index"],
                "/historia" => [HomeController::class, "historia"],
                "/diretoria" => [HomeController::class, "diretoria"],
                "/sede" => [HomeController::class, "sede"],
                "/acordos" => [HomeController::class, "acordos"],
                "/convenios" => [HomeController::class, "convenios"],
                "/homologacao" => [HomeController::class, "homologacao"],
                "/noticias" => [HomeController::class, "noticias"],
                "/informativo" => [HomeController::class, "informativo"],
                "/eventos" => [HomeController::class, "eventos"],
                "/fotos" => [HomeController::class, "fotos"],
                "/videos" => [HomeController::class, "videos"],
                "/associe" => [HomeController::class, "associe"],
                "/contato" => [HomeController::class, "contato"],
                "/denuncie" => [HomeController::class, "denuncie"],

                // rota admin
                "/sc-cont" => [AdminController::class, "login"],
                "/admin/dashboard" => [AdminController::class, "dashboard"],
                "/admin/logout" => [AdminController::class, "logout"],

                "/admin/home/config" => [AdminSlideController::class, "showView"],
                "/admin/home/slides/index" => [AdminSlideController::class, "index"],
                "/admin/home/slides/create" => [AdminSlideController::class, "create"],
                "/admin/home/slides/edit/{id}" => [AdminSlideController::class, "edit"],
                "/admin/home/slides/delete/{id}" => [AdminSlideController::class, "delete"],
            ],
            "POST" => [
                "/login" => [LoginController::class, 'login'],
                "/admin/home/slides/store" => [AdminSlideController::class, "store"],
                "/admin/home/slides/update" => [AdminSlideController::class, "update"],
            ]
        ];
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = str_replace("\\", "/", $uri);
        $uri = str_replace("/front_sintricom", "", $uri);
        $uri = rtrim($uri, "/");
        $uri = $uri == "" ? "/" : $uri;

        if (!isset($this->routes[$method])) {
            header("content-type: application/json");
            echo json_encode(["error" => "Método http não exite !"]);
            exit;
        }

        foreach ($this->routes[$method] as $route => $handler) {
            $routeParts = explode("/", $route);
            $uriParts = explode("/", $uri);

            if (count($routeParts) != count($uriParts)) {
                continue;
            }

            $params = [];
            $match = true;

            for ($i = 0; $i < count($routeParts); $i++) {
                if (str_starts_with($routeParts[$i], "{") && str_ends_with($routeParts[$i], "}")) {
                    $paramName = trim($routeParts[$i], "{}");
                    $params[$paramName] = $uriParts[$i];
                } else {
                    if ($routeParts[$i] !== $uriParts[$i]) {
                        $match = false;
                        break;
                    }
                }
            }

            if ($match) {
                [$controller, $action] = $handler;
                $instance = new $controller();

                if (!class_exists($controller)) {
                    header("Content-Type: application/json");
                    exit;
                }

                if (!method_exists($instance, $action)) {
                    header("Content-Type: application/json");
                    exit;
                }

                // $instance->$action($params);
                $instance->$action(...array_values($params));
                return;
            }
        } // fim foreach
    } // fim metodo
}// fim classe