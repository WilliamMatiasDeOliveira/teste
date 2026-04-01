<?php
ob_start("ob_gzhandler");
require_once __DIR__ . '/../../../../content-data.php';

$categoria_id = isset($_GET['c']) ? intval($_GET['c']) : 0;
$categoria_info = $conn->getVideoCategoryById($categoria_id);

if ($categoria_info === 'error' || empty($categoria_info)) {
    header("Location: " . $base_url . "videos/");
    exit();
}

$html_title = 'Vídeos - ' . $categoria_info['nome'];
$pagina = $html_title;

// Configurações de paginação
$limit = 12;
$page = isset($_GET['g']) ? max(1, intval($_GET['g'])) : 1;
$offset = ($page - 1) * $limit;

require_once $base_components . 'header.php';
require_once $base_components . 'pagination/pagination.php';
require_once $base_assets . 'scripts/scripts.php';
?>

<script src="<?= $base_assets_url; ?>scripts/videoModal.js" defer="defer"></script>

<link rel="stylesheet" href="<?= $base_css ?>galeriaVideosVer.css">

<main class="margin-layout">
    <div class="galeria-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $pag_videos ?>/"><?= $text_title['video']; ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($categoria_info['nome']) ?></li>
                </ol>
            </nav>
            <div class="galeria-header">
                <h1><?= htmlspecialchars($categoria_info['nome']) ?></h1>
                <?php if (!empty($categoria_info['descricao'])): ?>
                    <p class="lead"><?= htmlspecialchars($categoria_info['descricao']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="secGaleria">
        <div class="container">
            <?php
            $total_videos = $conn->countVideosByCategory($categoria_id);
            $videos = $conn->getVideosByCategory($categoria_id, "data_publicacao DESC", $limit, $offset);

            if ($videos !== 'error' && !empty($videos)) : ?>
                <div class="row">
                    <?php foreach ($videos as $video) : ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="video-card card noScale h-100">
                                <div class="video-thumbnail-wrapper"
                                    data-embed="<?= htmlspecialchars($video['embed']) ?>"
                                    data-title="<?= htmlspecialchars($video['titulo']) ?>">
                                    <?= convertEmbedToThumbnail($video['embed']); ?>
                                    <div class="video-overlay">
                                        <i class="bi bi-play-btn-fill play-icon"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title"><?= htmlspecialchars(mb_strimwidth($video['titulo'], 0, 50, '...')); ?></h4>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php
                $total_pages = ceil($total_videos / $limit);
                renderPagination($page, $total_pages, 'g');
                ?>

                <!-- Modal para vídeo em tela cheia -->
                <div class="modal fade video-modal" id="videoModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="videoModalTitle"></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="ratio ratio-16x9">
                                    <iframe id="videoModalFrame" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else : ?>
                <div class="alert alert-info"><?= $no['video'] ?></div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
require_once $base_components . 'footer.php';
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Paginação
        const paginationLinks = document.querySelectorAll('.page-link[data-page]');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.getAttribute('data-page');
                const url = new URL(window.location.href);
                url.searchParams.set('g', page);
                window.location.href = url.toString();
            });
        });
    });
</script>