<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\AdminSlide;

class AdminSlideController extends Controller
{
    public function showView()
    {
        $this->createLayoutAdmin('admin/slides/showView', "Gerenciar Slides");
    }

    public function index()
    {
        $slide = new AdminSlide();
        $slides = $slide->all();

        $_SESSION['slides'] = $slides;

        $this->createLayoutAdmin('admin/slides/index', "Lista de Imagens");
    }

    public function create(){
        $this->createLayoutAdmin('admin/slides/create', "Cadastrar Slide");
    }

    public function store()
    {
        $titulo = $_POST['titulo'];
        $descricao = $_POST['descricao'];

        // upload imagem
        $imagem = $_FILES['imagem']['name'];
        $tmp = $_FILES['imagem']['tmp_name'];

        move_uploaded_file($tmp, "public/uploads/" . $imagem);

        $slide = new AdminSlide();
        $slide->create($titulo, $descricao, $imagem);

        header("Location: /admin/slides");
        exit;
    }

    public function delete($id)
    {
        $slide = new AdminSlide();
        $slide->delete((int)$id);

        header("Location: /admin/slides");
        exit;
    }
}