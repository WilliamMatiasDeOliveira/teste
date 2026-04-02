<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\Slide;

class AdminSlideController extends Controller
{
    public function index()
    {
        $slide = new Slide();
        $slides = $slide->all();

        $this->createLayout('admin/slides/index', 'Slides', [
            'slides' => $slides
        ]);
    }

    public function store()
    {
        $titulo = $_POST['titulo'];
        $descricao = $_POST['descricao'];

        // upload imagem
        $imagem = $_FILES['imagem']['name'];
        $tmp = $_FILES['imagem']['tmp_name'];

        move_uploaded_file($tmp, "public/uploads/" . $imagem);

        $slide = new Slide();
        $slide->create($titulo, $descricao, $imagem);

        header("Location: /admin/slides");
        exit;
    }

    public function delete($id)
    {
        $slide = new Slide();
        $slide->delete((int)$id);

        header("Location: /admin/slides");
        exit;
    }
}