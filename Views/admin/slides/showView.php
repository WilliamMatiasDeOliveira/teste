<?php

if (isset($_SESSION['slides'])) {
    $slides = $_SESSION['slides'];
}
?>

<!-- criar quatro cads seguindo a identidade visual com comandos de criart , editar e excluir -->
<div class="container py-5">
    <h1 class="text-center mb-4">Gerenciar o Slide</h1>

    <div class="row g-4">

        <!-- CARD 1 -->
        <div class="col-12 col-md-6 col-lg-6">
            <a href="/admin/home/slides/index">
                <div class="card h-100 shadow-sm card-hover">
                    <div class="card-header text-white">
                        Listar Todas as imagens
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-primary">Listar</h6>
                        <p class="card-text">
                            Veja Todas as Imagens Adicionadas no Slide.
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <!-- CARD 2 -->
        <div class="col-12 col-md-6 col-lg-6">
            <a href="/admin/home/slides/create">
                <div class="card h-100 shadow-sm card-hover">
                    <div class="card-header text-white">
                        Criar um Slide
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-primary">Criar</h6>
                        <p class="card-text">
                            Monte seu Slide com as imagens, titulos e subtitulos desejadas.
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <!-- CARD 3 -->
        <!-- <div class="col-12 col-md-6 col-lg-4">
            <a href="#">
                <div class="card h-100 shadow-sm card-hover">
                    <div class="card-header text-white">
                        Título 3
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Subtítulo</h6>
                        <p class="card-text">
                            Texto de exemplo para o card.
                        </p>
                    </div>
                </div>
            </a>
        </div> -->

    </div>
</div>

<style>
    .card-hover {
        transition: 0.3s;
        border-radius: 10px;
    }

    .card-hover:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        background-color: #af1f24
    }

    h1 {
        color: #00afef;
    }

    a{
        text-decoration: none;
    }
</style>


<script>
    document.getElementById('inputImagem').addEventListener('change', function() {
    const file = this.files[0];
    const img = new Image();

    img.onload = function() {
        const larguraMinima = 1200;
        const alturaMinima = 500;

        if (this.width < larguraMinima || this.height < alturaMinima) {
            alert(`A imagem é muito pequena! Use no mínimo ${larguraMinima}x${alturaMinima}px.`);
            document.getElementById('inputImagem').value = ""; // Limpa o campo
        }
    };

    img.src = URL.createObjectURL(file);
});
</script>