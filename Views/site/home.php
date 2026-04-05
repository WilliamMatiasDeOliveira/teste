<?php
if (isset($_SESSION['slides'])) {
    $slides = $_SESSION['slides'];
    unset($_SESSION['slides']);
}

?>




<!-- CARROSSEL DE IMAGENS -->
<div id="carouselExampleCaptions" class="carousel slide carousel-fade"
    data-bs-ride="carousel"
    data-bs-interval="1000">

    <div class="carousel-inner">


        <?php if (isset($slides) && !empty($slides)): ?>
            <?php foreach ($slides as $key => $slide): ?>
                <?php
                // Se for o primeiro item (índice 0), adiciona 'active'
                $active = ($key === 0) ? "active" : "";
                ?>
                <div class="carousel-item <?= $active ?>">
                    <img src="public/assets/uploads/slides/<?= $slide['imagem'] ?>" class="d-block w-100 img-fluid">
                    <div class="carousel-caption">
                        <h2><?= $slide['titulo'] ?></h2>
                        <p><?= $slide['descricao'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="carousel-item active">
                <img src="public/assets/imgs/capa.png" class="d-block w-100 img-fluid">
                <div class="carousel-caption">
                    <h2>Bem-vindo ao Sindicato</h2>
                    <p>Trabalhando pelos direitos da categoria.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="public/assets/imgs/capa2.jpg" class="d-block w-100 img-fluid">
                <div class="carousel-caption">
                    <h2>Convênios</h2>
                    <p>Conheça nossos benefícios.</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="public/assets/imgs/capa.png" class="d-block w-100 img-fluid">
                <div class="carousel-caption">
                    <h2>Associe-se</h2>
                    <p>Faça parte do sindicato.</p>
                </div>
            </div>
        <?php endif; ?>



    </div>
</div>

<!-- SEÇÃO MANCHETE -->
<section class="manchete-principal py-5 bg-light">
    <div class="container">
        <div class="row align-items-center bg-white shadow-sm rounded-4 overflow-hidden g-0">

            <div class="col-12 col-lg-7">
                <div class="img-manchete-wrapper">
                    <img src="public/assets/imgs/capa_inst.jpg" class="img-fluid w-100 h-100" alt="Manchete do Dia">
                    <div class="tag-categoria">DESTAQUE</div>
                </div>
            </div>

            <div class="col-12 col-lg-5 p-4 p-md-5">
                <span class="text-muted d-block mb-2"><i class="fa-regular fa-calendar-days me-2"></i>04 de Abril, 2026</span>
                <h2 class="fw-bold mb-3">Título da Grande Manchete do Sindicato aqui para chamar atenção</h2>
                <p class="text-secondary mb-4">
                    Este é um breve resumo da notícia mais importante. Aqui você explica em poucas palavras o que está acontecendo para incentivar o clique do associado...
                </p>
                <a href="#" class="btn-manchete">
                    Ler Notícia Completa <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </div>
</section>


<!-- SEÇÃO NOTICIAS -->
<section class="noticias py-5">
    <div class="container">

        <div class="titulo-noticias mb-4">
            <h2>Notícias</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-4">

            <!-- CARD 1 -->
            <div class="col-12 col-md-6">
                <div class="card-noticia">

                    <span class="badge-noticia">NOTÍCIAS GERAIS</span>
                    <span class="data-noticia">27/03/2026</span>

                    <img src="public/assets/imgs/capa.png" alt="">

                    <div class="conteudo">
                        <h5>Notícia nova</h5>
                        <p>
                            Qualquer texto de notícia Qualquer texto de notícia...
                        </p>
                    </div>

                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-12 col-md-6">
                <div class="card-noticia">

                    <span class="badge-noticia">NOTÍCIAS GERAIS</span>
                    <span class="data-noticia">26/03/2026</span>

                    <img src="public/assets/imgs/capa2.jpg" alt="">

                    <div class="conteudo">
                        <h5>Notícia fora do slider</h5>
                        <p>
                            Informação sobre eventos recentes, importantes ou interessantes...
                        </p>
                    </div>

                </div>
            </div>

        </div>

        <div class="text-start mt-4">
            <a href="#" class="btn-ver-mais">Veja mais Notícias <i class="fa-solid fa-arrow-right"></i></a>
        </div>

    </div>
</section>

<!-- SEÇÃO HISTÓRIA -->
<section class="historia py-5">
    <div class="container">

        <div class="titulo-noticias mb-4">
            <h2>Nossa História</h2>
            <div class="linha"></div>
        </div>

        <div class="row align-items-center">

            <!-- IMAGEM -->
            <div class="col-12 col-md-5 mb-3 mb-md-0">
                <img src="public/assets/imgs/capa_inst.jpg" class="img-fluid img-historia">
            </div>

            <!-- TEXTO -->
            <div class="col-12 col-md-7">
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit...
                    Lorem ipsum dolor sit amet consectetur adipisicing elit...
                    Lorem ipsum dolor sit amet consectetur adipisicing elit...
                </p>

                <a href="#" class="btn-ver-mais">
                    Veja Nossa História <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>


<!-- SEÇÃO SERVIÇOS -->
<section class="servicos py-5">
    <div class="container">
        <div class="row justify-content-center text-center">

            <div class="col-12 mb-3 col-md-3">
                <div class="card-servico">
                    <i class="fa-solid fa-handshake"></i>
                    <p>Acordos e Convenções</p>
                </div>
            </div>

            <div class="col-12 mb-3 col-md-3">
                <div class="card-servico">
                    <i class="fa-solid fa-users"></i>
                    <p>Convênios</p>
                </div>
            </div>

            <div class="col-12 mb-3 col-md-3">
                <div class="card-servico">
                    <i class="fa-solid fa-barcode"></i>
                    <p>Contribuição</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SEÇÃO INFORMATIVOS -->
<section class="informativos py-5">
    <div class="container">

        <div class="titulo-noticias mb-4">
            <h2>Informativos</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-4">

            <div class="col-6 col-md-3">
                <div class="card-informativo">
                    <img src="public/assets/imgs/capa2.jpg" alt="">
                    <p>Termo Teste23</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card-informativo">
                    <img src="public/assets/imgs/capa_inst.jpg" alt="">
                    <p>Termo Teste21</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card-informativo">
                    <img src="public/assets/imgs/logo-header.png" alt="">
                    <p>Termo Teste21</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card-informativo">
                    <img src="public/assets/imgs/logo-header.png" alt="">
                    <p>Termo Teste19</p>
                </div>
            </div>

        </div>

        <div class="text-start mt-4">
            <a href="#" class="btn-ver-mais">Veja mais Informativos</a>
        </div>

    </div>
</section>

<!-- SEÇÃO SEDE -->
<section class="sede py-5">
    <div class="container">

        <div class="titulo-noticias mb-4">
            <h2>Nossa Sede</h2>
            <div class="linha"></div>
        </div>

        <div class="mapa">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3691.4625061465363!2d-48.55136572395054!3d-22.29834151641101!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94c7581aac18b3e7%3A0xbe6d2d044e7355b6!2sConsir%20Inform%C3%A1tica!5e0!3m2!1spt-BR!2sbr!4v1774980232016!5m2!1spt-BR!2sbr"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>

    </div>
</section>

<style>
    .carousel-item {
        height: auto;
        /* Remove os 500px */
    }

    .carousel-item img {
        height: auto;
        max-height: 600px;
        /* Define apenas um limite máximo */
        object-fit: contain;
    }

    /* Ajuste Geral da Legenda */
    .carousel-caption {
        background-color: rgba(0, 0, 0, 0.5);
        /* Aumentei um pouco a opacidade para ler melhor */
        padding: 15px;
        border-radius: 10px;
        bottom: 20px;
        /* Distância do fundo */
        left: 10%;
        right: 10%;
    }

    /* Para telas menores que 768px (celulares) */
    /* Ajustes específicos para CELULAR */
    @media (max-width: 768px) {
        .carousel-item {
            height: 250px;
            /* Reduzi um pouco para o celular */
        }

        .carousel-item img {
            height: 100%;
        }

        .carousel-caption {
            padding: 8px;
            bottom: 10px;
            /* Cola mais a legenda embaixo para sobrar espaço */
        }

        .carousel-caption h2 {
            font-size: 1.2rem;
            /* Diminui o título no celular */
            margin-bottom: 5px;
        }

        .carousel-caption p {
            font-size: 0.9rem;
            /* Diminui o texto no celular */
            margin-bottom: 0;
            /* Limita a 2 linhas para não vazar */
            display: -webkit-box;
            /* -webkit-line-clamp: 2; */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* SEÇÃO MANCHETE */
        .manchete-principal .img-manchete-wrapper {
            position: relative;
            height: 400px;
            /* Altura fixa para o destaque no desktop */
        }

        .manchete-principal .img-manchete-wrapper img {
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .manchete-principal .row:hover img {
            transform: scale(1.05);
            /* Efeito de zoom suave ao passar o mouse no card */
        }

        .tag-categoria {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #c00;
            color: #fff;
            padding: 5px 20px;
            font-weight: bold;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        .btn-manchete {
            display: inline-block;
            padding: 12px 30px;
            background-color: #c00;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-manchete:hover {
            background-color: #900;
            color: white;
            box-shadow: 0 5px 15px rgba(204, 0, 0, 0.3);
        }

        /* Ajustes para Celular */
        @media (max-width: 991px) {
            .manchete-principal .img-manchete-wrapper {
                height: 250px;
            }

            .manchete-principal h2 {
                font-size: 1.5rem;
            }
        }


    }
</style>