<?php
require_once("../../../content-data.php");
require_once $base_components . "pagination/pagination.php";
require_once $base_properties . "text_properties.php";

if (!isset($_GET['categoria']) || !is_numeric($_GET['categoria'])) {
    echo "Categoria inválida.";
    exit;
}

$categoria = intval($_GET['categoria']);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$total = $conn->countConvNews($categoria);
$acordos = $conn->listConvNews($categoria, 'data_publicacao DESC', $offset, $limit);
$total_pages = ceil($total / $limit);


if ($acordos !== 'error') {
    echo "<div class='row'>";
    foreach ($acordos as $acordo) {
        $link = "<a href='" . htmlspecialchars($acordo["link"]) . "' target='_blank'>";

        echo "<div class='col-12 col-md-6 mb-4'>"; // Alterado para col-md-6 (2 colunas)
        echo "<div class='card h-100'>";
        echo $link;
        echo "<div class='card-body'>";
        // Container flex para título e data
        echo "<div class='d-flex justify-content-between align-items-start'>";
        echo "<h4 class='card-title'>" . htmlspecialchars($acordo["titulo"]) . "</h4>";
        echo "<span class='data-convencao'>" . date('d/m/Y', strtotime($acordo["data_publicacao"])) . "</span>";
        echo "</div>";
        echo "</a>";
        echo "</div>"; // fecha card-body
        echo "</div>"; // fecha card
        echo "</div>"; // fecha col
    }
    echo "</div>"; // fecha row

    // Paginação
    renderPagination($page, $total_pages);
}
