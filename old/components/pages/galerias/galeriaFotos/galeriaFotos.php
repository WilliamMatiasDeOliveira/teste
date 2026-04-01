<?php
ob_start("ob_gzhandler");
require_once("../../../../content-data.php");

$html_title = 'Galeria de Fotos';
$pagina = 'Galeria de Fotos';

// Configurações de paginação
$limit = 12;
$page = isset($_GET['g']) ? max(1, intval($_GET['g'])) : 1;

$offset = ($page - 1) * $limit;

require_once $base_components . 'header.php';
require_once $base_components . 'pagination/pagination.php';
?>
<style>
    @import url('<?= $base_css ?>galeria.css');
</style>
<main class="margin-layout">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="galeria-header">
                    <h1 class="page-titulo"><?= $html_title ?></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="secGaleria">
        <div class="container">
            <?php
            // Contagem de álbuns
            $total_albuns = $conn->countImgs();

            // Obtém álbuns paginados
            $albuns = $conn->listImgs("data_publicacao DESC", $limit, $offset);
            $total_pages = ceil($total_albuns / $limit);

            if ($albuns !== 'error') {
                echo '<div class="row">';
                foreach ($albuns as $fotos) {
                    renderfotosCard($fotos);
                }
                echo '</div>';
                renderPagination($page, $total_pages);
            }
            ?>
        </div>
    </div>
</main>

<?php require_once $base_components . 'footer.php'; ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paginationLinks = document.querySelectorAll('.page-link[data-page]');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.getAttribute('data-page');
                const url = new URL(window.location.href);
                url.searchParams.set('g', page);
                window.location.href = url.toString(); // Redireciona a nova página
            });
        });
    });
</script>

<?php
function renderfotosCard($fotos)
{
    global $pag_fotos, $base_url;

    $slug = criarSlug($fotos['titulo']);

    $link = $pag_fotos . '/' . $fotos['id'] . '-' . $slug . '/';
    $capa = !empty($fotos['capa']) ? $fotos['capa'] : "sem_capa_galeria.png";

?>
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card h-100 shadow-sm">
            <a href="<?= $link; ?>" title="<?= htmlspecialchars($fotos['titulo']); ?>">
                <img src="<?= $base_url . 'capas/' . $capa; ?>"
                    class="card-img-top"
                    alt="<?= $fotos['titulo']; ?>"
                    loading="lazy">
            </a>
            <div class="galeriaCorpo">
                <h5 class="galeria"><?= mb_strimwidth($fotos['titulo'], 0, 30, '...') ?></h5>
            </div>
        </div>
    </div>
<?php
}
?>