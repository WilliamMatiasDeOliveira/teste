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
        $this->middlewareAuth();
        $this->createLayoutAdmin('admin/slides/create', "Cadastrar Slide");
    }

    // public function store()
    // {
    //     if (!isset($_POST['slides'])) {
    //         echo "Nenhum slide enviado";
    //         exit;
    //     }

    //     $slides = $_POST['slides'];
    //     $files  = $_FILES['slides'];

    //     $slideModel = new AdminSlide();
    //     $total = $slideModel->contSlides();

    //     // maximo 5 imagens
    //     if($total > 4){
    //        $_SESSION['max_slide'] = "O slide não pode conter mais doque 5 imagem !";
    //        header("Location: /admin/home/slides/index");
    //        exit;
    //     }

    //     foreach ($slides as $index => $slide) {

    //         $titulo = $slide['titulo'];
    //         $descricao = $slide['descricao'];

    //         // dados da imagem
    //         $imageName = $files['name'][$index]['imagem'];
    //         $tmpName   = $files['tmp_name'][$index]['imagem'];
    //         $destino = __DIR__ . "/../../../public/assets/uploads/slides/";

    //         // gerar nome único
    //         $novoNome = uniqid() . "_" . $imageName;

    //         if (!is_dir($destino)) {
    //             mkdir($destino, 0777, true);
    //         }

    //         // mover imagem
    //         move_uploaded_file(
    //             $tmpName,
    //             $destino . $novoNome
    //         );

    //         // salvar no banco
    //         $slideModel->create($titulo, $descricao, $novoNome);
    //     }

    //     header("Location: /admin/home/slides/index");
    //     exit;
    // }

    public function store()
    {
        $this->middlewareAuth(); // Garante segurança

        if (!isset($_POST['slides'])) {
            header("Location: /admin/home/slides/index");
            exit;
        }

        $slides = $_POST['slides'];
        $files  = $_FILES['slides'];
        $slideModel = new AdminSlide();

        // 1. Validar quantidade total antes de processar arquivos
        $totalExistente = $slideModel->contSlides();
        $totalEnviado = count($slides);

        if (($totalExistente + $totalEnviado) > 5) {
            $_SESSION['max_slide'] = "O sistema permite no máximo 5 slides ativos!";
            header("Location: /admin/home/slides/index");
            exit;
        }

        // foreach ($slides as $index => $slide) {
        //     $tmpName = $files['tmp_name'][$index]['imagem'];
        //     $imageName = $files['name'][$index]['imagem'];
        //     $extenssion = pathinfo($imageName, PATHINFO_EXTENSION);

        //     $extenssoesPermitidas = ["jpg", "jpeg", "png"];

        //     if (!in_array($extenssion, $extenssoesPermitidas)) {
        //         $_SESSION['max_slide'] = "A imagem '{$imageName}' possui uma extensão inválida! \n Extensões permitidas: " . implode(", ", $extenssoesPermitidas);
        //         header("Location: /admin/home/slides/index");
        //         exit;
        //     }


        //     if (empty($tmpName)) continue;

        //     // --- VALIDAÇÃO DE DIMENSÕES ---
        //     $dimensoes = getimagesize($tmpName);
        //     $largura = $dimensoes[0];
        //     $altura  = $dimensoes[1];

        //     $minLargura = 1200;
        //     $minAltura  = 400;

        //     if ($largura < $minLargura || $altura < $minAltura) {
        //         $_SESSION['max_slide'] = "A imagem '{$imageName}' é muito pequena! Use pelo menos {$minLargura}x{$minAltura}px.";
        //         header("Location: /admin/home/slides/index");
        //         exit;
        //     }
        //     // ------------------------------

        //     $titulo = $slide['titulo'];
        //     $descricao = $slide['descricao'];
        //     $destino = __DIR__ . "/../../../public/assets/uploads/slides/";
        //     $novoNome = uniqid() . "_" . $imageName;

        //     if (!is_dir($destino)) {
        //         mkdir($destino, 0777, true);
        //     }

        //     if (move_uploaded_file($tmpName, $destino . $novoNome)) {
        //         $slideModel->create($titulo, $descricao, $novoNome);
        //     }
        // }

        foreach ($slides as $index => $slide) {
            // 1. Pega o caminho temporário primeiro
            $tmpName = $files['tmp_name'][$index]['imagem'] ?? '';
            $imageName = $files['name'][$index]['imagem'] ?? '';

            // SE NÃO FOI ENVIADO ARQUIVO NESSE ÍNDICE, PULA PARA O PRÓXIMO
            if (empty($tmpName) || $files['error'][$index]['imagem'] !== UPLOAD_ERR_OK) {
                continue;
            }

            // 2. Validação de Extensão (Segura)
            $extension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            $extensoesPermitidas = ["jpg", "jpeg", "png"];

            if (!in_array($extension, $extensoesPermitidas)) {
                $_SESSION['max_slide'] = "A imagem '{$imageName}' possui uma extensão inválida!";
                header("Location: /admin/home/slides/index");
                exit;
            }

            // 3. VALIDAÇÃO DE DIMENSÕES (Agora com garantia de que o arquivo existe)
            $dimensoes = getimagesize($tmpName);
            if ($dimensoes === false) {
                $_SESSION['max_slide'] = "O arquivo enviado não é uma imagem válida!";
                header("Location: /admin/home/slides/index");
                exit;
            }

            $largura = $dimensoes[0];
            $altura  = $dimensoes[1];
            $minLargura = 1600;
            $minAltura  = 500;

            if ($largura < $minLargura || $altura < $minAltura) {
                $_SESSION['max_slide'] = "A imagem '{$imageName}' é pequena demais ({$largura}x{$altura}px). Use pelo menos {$minLargura}x{$minAltura}px.";
                header("Location: /admin/home/slides/create");
                exit; // DAQUI ELE NÃO PASSA SE FOR MENOR
            }

            // 4. Processamento final (Só chega aqui se passar em tudo)
            $titulo = $slide['titulo'];
            $descricao = $slide['descricao'];
            $destino = __DIR__ . "/../../../public/assets/uploads/slides/";
            $novoNome = uniqid() . "_" . $imageName;

            if (!is_dir($destino)) {
                mkdir($destino, 0777, true);
            }

            if (move_uploaded_file($tmpName, $destino . $novoNome)) {
                $slideModel->create($titulo, $descricao, $novoNome);
            }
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
    //     $res = $slide->delete((int)$id);

    //     if (!$res) {
    //         $_SESSION['error'] = "Erro ao deletar slide !";
    //         header("Location: /admin/home/slides/index");
    //         exit;
    //     }

    //     header("Location: /admin/home/slides/index");
    //     exit;
    // }

    public function delete($id)
    {
        $this->middlewareAuth();
        $slideModel = new AdminSlide();

        // 1. Busca os dados do slide para saber o nome da imagem
        $dadosSlide = $slideModel->find((int)$id);

        if (!$dadosSlide) {
            $_SESSION['error'] = "Slide não encontrado!";
            header("Location: /admin/home/slides/index");
            exit;
        }

        // 2. Define o caminho do arquivo
        $caminhoArquivo = __DIR__ . "/../../../public/assets/uploads/slides/" . $dadosSlide['imagem'];

        // 3. Tenta remover o arquivo físico da pasta
        if (file_exists($caminhoArquivo)) {
            unlink($caminhoArquivo);
        }

        // 4. Agora deleta o registro do banco de dados
        $res = $slideModel->delete((int)$id);

        if (!$res) {
            $_SESSION['error'] = "Erro ao deletar slide do banco!";
            header("Location: /admin/home/slides/index");
            exit;
        }

        header("Location: /admin/home/slides/index");
        exit;
    }
}
