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

    public function create()
    {
        $this->createLayoutAdmin('admin/slides/create', "Cadastrar Slide");
    }

    public function store()
    {
        if (!isset($_POST['slides'])) {
            echo "Nenhum slide enviado";
            exit;
        }

        $slides = $_POST['slides'];
        $files  = $_FILES['slides'];

        $slideModel = new AdminSlide();

        foreach ($slides as $index => $slide) {

            $titulo = $slide['titulo'];
            $descricao = $slide['descricao'];

            // dados da imagem
            $imageName = $files['name'][$index]['imagem'];
            $tmpName   = $files['tmp_name'][$index]['imagem'];
            $destino = __DIR__ . "/../../../public/assets/uploads/slides/";

            // gerar nome único
            $novoNome = uniqid() . "_" . $imageName;

            if (!is_dir($destino)) {
                mkdir($destino, 0777, true);
            }

            // mover imagem
            move_uploaded_file(
                $tmpName,
                $destino . $novoNome
            );

            // salvar no banco
            $slideModel->create($titulo, $descricao, $novoNome);
        }

        header("Location: /admin/home/slides/index");
        exit;
    }

    public function edit($id)
    {
        $slide = new AdminSlide();
        $res = $slide->edit($id);

        $_SESSION['slide'] = $res;
        $this->createLayoutAdmin("admin/slides/edit", "Editar Slide");
    }

    public function update()
    {
        $id = $_POST['id'];
        $titulo = $_POST['titulo'];
        $descricao = $_POST['descricao'];

        $imagem = null;

        if (!empty($_FILES['imagem']['name'])) {
            $destino = dirname(__DIR__, 3) . "/public/assets/uploads/slides/";

            if (!is_dir($destino)) {
                mkdir($destino, 0777, true);
            }

            $novoNome = uniqid() . "_" . $_FILES['imagem']['name'];

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                $destino . $novoNome
            );

            $imagem = $novoNome;
        }

        $slideModel = new AdminSlide();
        $slideModel->update($id, $titulo, $descricao, $imagem);

        header("Location: /admin/home/slides/index");
    }










    // public function delete($id)
    // {
    //     $slide = new AdminSlide();
    //     $slide->delete((int)$id);

    //     header("Location: /admin/slides");
    //     exit;
    // }
}
