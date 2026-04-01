<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../../../content-data.php");
require_once $base_components . "pagination/pagination.php";
require_once $base_properties . "text_properties.php";

// Parâmetros recebidos
$params = [
    'q' => isset($_GET['q']) ? trim($_GET['q']) : '',
    'categoria' => isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0,
    'subcategorias' => isset($_GET['subcategorias']) && is_array($_GET['subcategorias'])
        ? array_map('intval', $_GET['subcategorias'])
        : []
];

// Configurações de paginação
$limit = 12;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

try {
    // Determinar categorias para busca
    if ($params['categoria'] > 0) {
        $categorias_para_busca = [$params['categoria']];
    } else {
        $categorias_para_busca = [];
    }

    // Determinar subcategorias para busca
    $subcategorias_para_busca = !empty($params['subcategorias'])
        ? $params['subcategorias'] // já vem como array de ints
        : [];

    // Parâmetros para a busca
    $params = [
        'q' => isset($_GET['q']) ? trim($_GET['q']) : '',
        'categorias'   => $categorias_para_busca,
        'subcategorias' => $subcategorias_para_busca
    ];

    $resultados = $conn->buscarPosts($params, $offset, $limit);

    /* Paginação */
    $total_resultados = $conn->contarPostsBusca($params);

    if (empty($resultados)) : ?>
        <div class="col-12">
            <div class="alert alert-info">
                <?php
                // Há termo digitado?
                if (!empty($params['q'])) : ?>

                    <?= $no['not_found']; ?>
                    <strong><?= htmlspecialchars($params['q']) ?></strong>

                    <?php
                    // Categoria selecionada?
                    if ($params['categoria'] > 0) :
                        $categoria_nome = $conn->getPostaCategoryName($params['categoria']);
                    ?>
                        <?= $text['search_cat']; ?>
                        <strong><?= htmlspecialchars($categoria_nome) ?></strong>
                    <?php else : ?>

                        <?= $no['result']; ?>

                    <?php endif; ?>

                <?php else : ?>

                    <?= $no['result']; ?>

                <?php endif; ?>
            </div>
        </div>
    <?php
        exit;
    endif;

    // Exibir os posts
    foreach ($resultados as $post):
        
        $slug = criarSlug($post["titulo"]);

        $url = $base_url . 'noticias/' . $post["id"] . '-' . $slug;
        $capa = !empty($post["capa"]) ? $post["capa"] : "sem_capa_news.png";

        $texto = !empty($post["chamada"]) ? $post["chamada"] :
            substr(strip_tags($post["texto"]), 0, 150) . '...';
        $textoLimpo = sanitizeTexto($texto);
    ?>

        <div class="card noScale card-noticias mb-4">
            <?php
            $redirect = (!empty($post["link"])) ? $post["link"] : $url;
            $target = !empty($post["link"]) ? 'target="_blank"' : '';
            ?>
            <a href="<?= $redirect; ?>" <?= $target; ?> class="d-flex cardOrientation" style="text-decoration: none; color: inherit;">
                <div class="img-container">
                    <img src="<?= $base_url; ?>capas/<?= $capa; ?>" class="card-img-top">
                    <?php
                    // EXIBIR CATEGORIA PRINCIPAL - USA categoria_nome do JOIN
                    if (!empty($post['categoria_nome'])) :
                    ?>
                        <div class="noticias-categoria">
                            <?= htmlspecialchars($post['categoria_nome']); ?>
                        </div>
                    <?php else : ?>
                        <div class="noticias-categoria">Geral</div>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <div class="noticias-data d-none d-md-flex"><?= convertDate($post["data_publicacao"]); ?></div>
                    <h4 class="noticias-titulo"><?= htmlspecialchars($post["titulo"]); ?></h4>
                    <div class="noticias-text"><?= $textoLimpo; ?></div>
                    <?php
                    // EXIBIR TAGS - funciona mesmo quando tags_array está vazio
                    if (!empty($post['tags_array'])) :
                    ?>
                        <!-- <div class="noticias-tags">
                            <?php
                            foreach ($post['tags_array'] as $tag_nome) :
                            ?>
                                <span class="badge tags-danger"><?= htmlspecialchars(trim($tag_nome)); ?></span>
                            <?php endforeach; ?>
                        </div> -->
                    <?php endif; ?>
                </div>
            </a>
        </div>
    <?php endforeach;
    // Paginação
    if ($total_resultados > $limit) : ?>
        <div class="col-12 mt-4">
            <?php
            $total_pages = ceil($total_resultados / $limit);
            renderPagination($page, $total_pages, 'page', 2);
            ?>
        </div>
    <?php endif;
} catch (Exception $e) {
    error_log("Erro: " . $e->getMessage());
    ?>
    <div class="col-12">
        <div class="alert alert-danger">Erro: <?= htmlspecialchars($e->getMessage()); ?></div>
    </div>
<?php
}
