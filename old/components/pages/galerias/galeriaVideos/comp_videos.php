<link rel="stylesheet" href="<?= $base_css ?>comp_videos.css">
<link rel="stylesheet" href="<?= $base_css ?>galeriaVideosVer.css">
<script src="<?= $base_assets_url; ?>scripts/videoModal.js" defer="defer"></script>

<?php
require_once $base_properties . 'buttons_properties.php';
require_once $base_assets . 'scripts/scripts.php';
?>
<section class="video-section">
    <div class="video-margin">
        <div class="col-md-12">
            <h1 class="page-titulo text-center mb-5 text-white"><?= $text_title['last'] ?></h1>
        </div>
        <div class="secGaleria">
            <div class="container">
                <?php $todos_videos = $conn->getLastVideos(4); ?>
                <div class="row">
                    <?php
                    foreach ($todos_videos as $index => $vid) :
                    ?>
                        <div class="col-md-6 mb-4">
                            <div class="video-card card noScale h-100" style="border:none;">
                                <div class="video-thumbnail-wrapper"
                                    data-embed="<?= htmlspecialchars($vid['embed']); ?>"
                                    data-title="<?= htmlspecialchars($vid['titulo']); ?>">
                                    <?= convertEmbedToThumbnail($vid['embed']); ?>
                                    <div class="video-overlay">
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title fs-5"><?= htmlspecialchars(mb_strimwidth($vid['titulo'], 0, 50, '...')); ?></h4>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Modal para vídeo em tela cheia -->
                <div class="modal fade video-modal" id="videoModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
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
                <div class="col-md-12 d-flex mt-3">
                    <a href="<?= $buttons['videos']['link']; ?>" class="btn btn-info ms-auto" target="_blank"><?= $buttons['videos']['title']; ?></a>
                </div>
            </div>
        </div>
    </div>
</section>