<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!ob_start("ob_gzhandler")) ob_start();
session_start();

require_once("../../../content-data.php");
require_once $base_components . "pagination/pagination.php";
require_once $base_properties . 'search_properties.php';
require_once("search_functions.php");

// Parâmetros
$q    = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$busca = searchAll($connection, $q, $offset, $limit);
$results = $busca['dados'];
$total   = $busca['total'];
?>

<div class="search-results">

    <?php if (!empty($results)):
        foreach ($results as $post):
            switch ($post['tipo']) {
                case 'convenio':
                    $post['link'] = 'resultados/convenio-' . $post['id'];

                    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $post['titulo'])));
                    $slug = trim($slug, '-');
                    $url = $base_url . 'noticias/' . $post['id'] . '-' . $slug;
                    $texto = substr(strip_tags($post['texto']), 0, 200) . '...';

                    break;
                case 'pagina':
                    $slug = slugify($post['titulo']);

                    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $post['titulo'])));
                    $slug = trim($slug, '-');
                    $url = $base_url . 'noticias/' . $post['id'] . '-' . $slug;
                    $texto = substr(strip_tags($post['texto']), 0, 200) . '...';

                    $post['link'] = 'resultados/' . $post['id'] . '-' . $slug;
                    break;
                case 'informativo':
                    // já vem pronto do banco (URL completa)
                    break;
            }

            // Processar e ordenar as tags
            $tags_array = [];
            if (!empty($post['tags_nomes'])) {
                $tags_nomes = explode('||', $post['tags_nomes']);
                $tags_ids = explode(',', $post["tags_ids"]);
                $tags_status = explode(',', $post["tags_status"]);

                for ($i = 0; $i < count($tags_nomes); $i++) {
                    if (!empty($tags_nomes[$i]) && $tags_status[$i] == 1) {
                        $tags_array[] = [
                            'id' => $tags_ids[$i],
                            'nome' => htmlspecialchars($tags_nomes[$i])
                        ];
                    }
                }

                // Ordenar as tags por nome
                usort($tags_array, function ($a, $b) {
                    return strcmp($a['nome'], $b['nome']);
                });
            }
    ?>
            <div class="search-item mb-4">
                <?php if (!empty($post['link'])):
                    $linkFinal = $post['link'];

                    // se já for URL absoluta, usa direto
                    if (preg_match('/^https?:\/\//', $linkFinal)) {
                        $href = $linkFinal;
                        $target = '_blank';
                    } else {
                        $href = $base_url . $linkFinal;
                        $target = '';
                    }
                ?>
                    <a href="<?= $href ?>" target="<?= $target ?>">
                    <?php else: ?>
                        <div class="search-item no-link">
                        <?php endif; ?>
                        <div class='search-header d-flex mb-1'>
                            <div class='search-title d-block'>
                                <h4 class='lh-1 mb-0 pb-0'><?= sanitizeTexto($post['titulo']) ?></h4>
                                <span class="search-data fs-7 fst-italic text-muted ms-3">Publicado em <?= convertDate($post['data_publicacao']) ?></span>
                            </div>
                            <?php
                            if (!empty($tags_array)): ?>
                                <div class="ms-auto d-flex gap-3">
                                    <?php foreach ($tags_array as $array): ?>
                                        <span class="search-tags ms-auto text-center"><?php echo $array['nome']; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif;
                            ?>
                        </div>
                        <h6 class='search-text text-black ms-3'>
                            <?php
                            if (!empty($texto) && $texto) {
                                echo sanitizeTexto($texto);
                            }
                            ?>
                        </h6>
                        <?php if (!empty($post['link'])): ?>
                    </a>
                <?php else: ?>
            </div>
        <?php endif; ?>
</div>
<?php endforeach; ?>
<h5 class="text-muted text-center d-block"><?= $search_text['total']; ?><strong><?= $total; ?></strong></h5>
<?php else: ?>
    <p class="text-muted"><?= $search_text['none']; ?><strong><?= htmlspecialchars($q) ?></strong>.</p>
<?php endif; ?>

</div>

<?php
// Paginação
if ($total > $limit) : ?>
    <div class="col-12 mt-4">
        <?php
        $total_pages = ceil($total / $limit);
        renderPagination($page, $total_pages, 'page', 2);
        ?>
    </div>
<?php endif;
