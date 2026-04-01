<?php
/* ativa o buffer de saída e aplica compressão gzip nos dados antes de enviá-los ao navegador */
ob_start("ob_gzhandler");
require_once("content-data.php");

$pagina      = 'home';
$html_title  = 'Home';
require_once $base_components . 'header.php';
require_once $base_img . 'icons/icones.php';
?>

<?php
$tem_popup = 0;
$tem_popup = $conn->checkPopup();
?>

<?php
$main_img_path = $base_url . "capas/";
?>

<?php
include_once $base_pages . 'slider/comp_slider.php'
?>
<main class="flex-grow-1">
    <?php
    include_once $base_pages . 'noticias/comp_noticia.php';
    include_once $base_pages . 'institucional/comp_institucional.php';
    include_once $base_pages . 'outros_destaques/comp_outros_destaques.php';
    include_once $base_pages . 'informativos/comp_informativos.php';
    include_once $base_pages . 'galerias/galeriaVideos/comp_videos.php';
    include_once $base_components . 'map.php';
    require_once $base_components . 'footer.php';
    ?>

    <?php require_once $base_assets . 'scripts/scripts.php'; ?>

    <?php
    if ($tem_popup && $tem_popup !== 'error') :
        $popup_info = $tem_popup;
        include_once $base_components . 'popup/popup_comp.php';
    endif;
    ?>

    <script src="<?= $base_assets_url ?>scripts/owl/owl.carousel.min.js"></script>
    <script>
        // Aguarda o DOM carregar
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializa o Owl Carousel
            var destaques = $("#destaques");

            // Configuração do tempo (em milissegundos)
            var slideDuration = 1000; // 5 segundos para cada slide
            var progressBar = document.getElementById('sliderProgressBar');
            var currentProgress = 0;
            var progressInterval;
            var isPaused = false;

            // Inicializa o Owl Carousel com configurações personalizadas
            destaques.owlCarousel({
                items: 1,
                loop: true,
                margin: 0,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 10000, // 3000ms = 3 segundos (mude aqui!)
                autoplayHoverPause: true,
                smartSpeed: 700,
                onInitialized: startProgress,
                onTranslate: resetProgress,
                onDrag: pauseProgress,
                onDragged: resumeProgress
            });

            // Função para iniciar a barra de progresso
            function startProgress() {
                if (progressInterval) clearInterval(progressInterval);
                currentProgress = 0;
                progressBar.style.width = '0%';

                progressInterval = setInterval(function() {
                    if (!isPaused) {
                        currentProgress += 1;
                        var progressPercentage = (currentProgress / (slideDuration / 100)) * 10;

                        if (progressPercentage <= 100) {
                            progressBar.style.width = progressPercentage + '%';
                        }

                        // Quando chegar a 100%, avança para o próximo slide
                        if (currentProgress >= slideDuration / 10) {
                            currentProgress = 0;
                            destaques.trigger('next.owl.carousel');
                        }
                    }
                }, 100); // Atualiza a cada 100ms
            }

            // Função para resetar a barra de progresso
            function resetProgress() {
                currentProgress = 0;
                progressBar.style.width = '0%';
            }

            // Função para pausar o progresso
            function pauseProgress() {
                isPaused = true;
            }

            // Função para resumir o progresso
            function resumeProgress() {
                isPaused = false;
            }

            // Pausa quando o mouse está sobre o slider
            destaques.on('mouseenter', function() {
                pauseProgress();
            });

            // Resumes quando o mouse sai do slider
            destaques.on('mouseleave', function() {
                resumeProgress();
            });

            // Pausa quando clica nos dots de navegação
            $('.owl-dot').on('click', function() {
                pauseProgress();
                setTimeout(function() {
                    resumeProgress();
                }, 500);
            });

            // Evento quando o slide muda
            destaques.on('changed.owl.carousel', function(event) {
                resetProgress();
            });
        });
    </script>