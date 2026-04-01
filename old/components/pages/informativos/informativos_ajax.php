<?php
require_once("../../../content-data.php");
require_once("{$base_components}pagination/pagination.php");

if (!isset($_GET['categoria']) || !is_numeric($_GET['categoria'])) {
    echo "Categoria inválida.";
    exit;
}

$categoria = intval($_GET['categoria']);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$total = $conn->countPageNews($categoria);
$informativos = $conn->listPageNews($categoria, 'data_publicacao DESC', $offset, $limit);
$total_pages = ceil($total / $limit);

if ($informativos !== 'error') {
    echo "<div class='row'>";
    foreach ($informativos as $info) {
        $link = "<a href='" . htmlspecialchars($info["link"]) . "' target='_blank'>";

        $data_convert = explode('/', convertDate($info["data_publicacao"]));

        echo "<div class='col-12 col-sm-5 col-md-3 col-lg-3 mb-4'>";
        echo "<div class='card shadow-sm h-100'>";
        echo $link;
        echo "<div class='info-capa'><img src='{$base_url}capas/" . (!empty($info["capa"]) ? $info["capa"] : "sem_capa_info.png") . "' class='img-fluid'></div>";
        echo "<div class='infoCorpo'><h4 class='info'>" . $info["titulo"] . "</h4></div>";
        echo "</a>";
        echo "</div></div>";
    }
    echo "</div>";

    // Paginação
    renderPagination($page, $total_pages);
}
