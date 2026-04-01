<?php
ob_start("ob_gzhandler");
require_once __DIR__ . '/../../../../content-data.php';

$html_title = 'Galeria de Vídeos';
$pagina = 'Galeria de Vídeos';

require_once $base_components . 'header.php';
?>

<link rel="stylesheet" href="<?= $base_css ?>galeria.css">

<main class="margin-layout">
    <div class="galeria-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="galeria-header">
                        <h1 class="page-titulo"><?= $html_title ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="secGaleria">
        <div class="container">
            <div class="row">
                <?php
                $categorias = $conn->getVideoCategoriesWithCount();

                if ($categorias !== 'error' && !empty($categorias)) {
                    foreach ($categorias as $categoria) {
                        $tituloSemAcentos = iconv('UTF-8', 'ASCII//TRANSLIT', $categoria['nome']);
                        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($tituloSemAcentos));
                        $slug = preg_replace('/-+/', '-', $slug);
                        $slug = trim($slug, '-');

                        echo '
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="category-card card">
                                <a href="' . $pag_videos . '\categoria/' . $categoria['id'] . '-' . $slug . '/" class="text-decoration-none text-dark">
                                    <div class="card-body text-center">
                                        <div class="category-icon">
                                            <i class="bi bi-play-btn-fill"></i>
                                        </div>
                                        <h3 class="card-title h5">' . htmlspecialchars($categoria['nome']) . '</h3>
                                        <p class="card-text small text-muted">' . htmlspecialchars($categoria['descricao'] ?? '') . '</p>
                                        <span class="category-badge badge rounded-pill">
                                            ' . $categoria['total_videos'] . ' vídeo' . ($categoria['total_videos'] != 1 ? 's' : '') . '
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<div class="col-12"><div class="alert alert-info">Nenhuma categoria disponível no momento.</div></div>';
                }
                ?>
            </div>
        </div>
    </div>
</main>

<?php require_once $base_components . 'footer.php'; ?>