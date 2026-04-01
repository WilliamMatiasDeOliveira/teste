<?php
function renderPagination($current_page, $total_pages, $query_param = 'page', $adjacents = 2)
{
    // Mantém todos os parâmetros GET exceto 'page'
    $query_params = $_GET;
    unset($query_params['page']);
    $query_string = http_build_query($query_params);

    // Calcula o intervalo de páginas
    if ($total_pages <= (1 + ($adjacents * 2))) {
        $start = 1;
        $end = $total_pages;
    } else {
        if (($current_page - $adjacents) > 1) {
            if (($current_page + $adjacents) < $total_pages) {
                $start = ($current_page - $adjacents);
                $end = ($current_page + $adjacents);
            } else {
                $start = ($total_pages - (1 + ($adjacents * 2)));
                $end = $total_pages;
            }
        } else {
            $start = 1;
            $end = (1 + ($adjacents * 2));
        }
    }
    // Gera a paginação com atributos data-* para AJAX
    echo "<ul class='pagination justify-content-center'>";

    // Primeira página
    echo "<li class='page-item " . ($current_page <= 1 ? 'disabled' : '') . "'>";
    echo "<a class='page-link' href='#' data-page='1'><i class='bi bi-chevron-double-left'></i></a>";
    echo "</li>";

    // Página anterior
    echo "<li class='page-item " . ($current_page <= 1 ? 'disabled' : '') . "'>";
    echo "<a class='page-link' href='#' data-page='" . ($current_page > 1 ? $current_page - 1 : 1) . "'><i class='bi bi-chevron-left'></i></a>";
    echo "</li>";

    // Páginas numeradas
    for ($i = $start; $i <= $end; $i++) {
        echo "<li class='page-item " . ($i == $current_page ? 'active' : '') . "'>";
        echo "<a class='page-link' href='#' data-page='$i'>$i</a>";
        echo "</li>";
    }

    // Próxima página
    echo "<li class='page-item " . ($current_page >= $total_pages ? 'disabled' : '') . "'>";
    echo "<a class='page-link' href='#' data-page='" . ($current_page < $total_pages ? $current_page + 1 : $total_pages) . "'><i class='bi bi-chevron-right'></i></a>";
    echo "</li>";

    // Última página
    echo "<li class='page-item " . ($current_page >= $total_pages ? 'disabled' : '') . "'>";
    echo "<a class='page-link' href='#' data-page='$total_pages'><i class='bi bi-chevron-double-right'></i></a>";
    echo "</li>";

    echo "</ul>";
}
?>