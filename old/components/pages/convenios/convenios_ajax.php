<?php
require_once("../../../content-data.php");
require_once $base_components . "pagination/pagination.php";
require_once $base_properties . "text_properties.php";


if (!isset($_GET['categoria']) || !is_numeric($_GET['categoria'])) :
    echo $alerts['get_cat'];
    exit;
endif;

$categoria = intval($_GET['categoria']);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Se categoria == 0 → Todos
if ($categoria === 0) :
    // Busca todos os convênios ativos
    $convenios = $conn->listConvenio('all');
    $categoria_info = true; // força válido
else :
    // Busca convênios de uma categoria específica
    $categoria_info = $conn->checkConvenio($categoria);

    if ($categoria_info === 'error' || empty($categoria_info)) : ?>
        <div class='alert alert-warning'><?= $alerts['error_cat']; ?></div>
    <?php
        exit;
    endif;

    $convenios = $conn->listConvenio($categoria);
endif;

// Implementação básica de paginação manual
$total = count($convenios);
$total_pages = ceil($total / $limit);
$convenios_paginados = array_slice($convenios, $offset, $limit);

if (!empty($convenios_paginados)) :
    foreach ($convenios_paginados as $convenio) :
        // Determina se o conteúdo vai ultrapassar
        $text_length = strlen(strip_tags($convenio["texto"]));
        $content_class = ($text_length > 500) ? 'content-overflow' : '';
    ?>
        <div class='card noScale card-convenio mb-4 <?= $content_class; ?>'>
            <?= $link; ?>
            <?php
            // Container da imagem (flutuante à esquerda)
            if (!empty($convenio["capa"])) :
            ?>
                <div class='img-container'>
                    <img src='<?= $base_url . 'capas/' . htmlspecialchars($convenio["capa"]) ?>' class="card-img-top" alt=' <?= htmlspecialchars($convenio["titulo"]); ?>'>
                </div>
            <?php
            endif;
            ?>
            <!-- Container do conteúdo (fluirá ao redor da imagem) -->
            <div class='card-content'>
                <div class="card-head">
                    <h4 class='card-title'>
                        <?= htmlspecialchars($convenio["titulo"]); ?>
                    </h4>
                    <div class="conv-body">
                        <span class='categoria-convencao'><?= $convenio['categoria']; ?></span>
                        <?php
                        // Data de publicação
                        if (isset($convenio["data_publicacao"])) :
                            $data_format = explode("-", $convenio["data_publicacao"]);
                            $day = explode(" ", $data_format[2]);
                        ?>
                            <span class='data-convencao'><?= $day[0] . '/' . $data_format[1] . '/' . $data_format[0]; ?></span>
                        <?php
                        endif;
                        ?>
                    </div>
                    <!-- Texto do convênio -->
                    <?php
                    if (!empty($convenio["texto"])) :
                    ?>
                </div>
                <div class='card-text'><?= nl2br($convenio["texto"]); ?></div>
            <?php
                    endif;
            ?>
            </div>
            </a>
        </div>

    <?php
    endforeach;

    // Paginação - fechar este if corretamente
    if ($total_pages > 1) :
        renderPagination($page, $total_pages);
    endif;
else : // Este else agora pertence ao if principal
    ?>
    <div class='alert alert-info'><?= $no['conv']; ?></div>
<?php endif; ?>