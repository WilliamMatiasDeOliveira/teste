<?php
ob_start("ob_gzhandler");
include_once("../../../content-data.php");


$pagina     = 'Informativos';
require_once $base_properties . 'informativos_properties.php';
require_once $base_components . 'header.php';
?>

<link rel="stylesheet" href="<?= $base_css; ?>informativos.css">
<link rel="stylesheet" href="<?= $base_css; ?>news.css">

<main class="margin-layout">
    <div class="info-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="info-header">
                        <h1 class="page-titulo"><?php echo $html_title ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="secInformativos">
        <div class="container">
            <div class="row">
                <?php
                $informativos = $conn->listInfoCat();
                if ($informativos !== 'error') {
                    echo "<div class='col-12'>";
                    echo "<div class='accordion' id='accordionInformativos'>";

                    $first = true; // Flag para identificar a primeira categoria

                    foreach ($informativos as $informativo) {
                        echo "<div class='accordion-item'>";
                        echo "<h2 class='accordion-header' id='heading_" . $informativo["codigo"] . "'>";
                        echo "<button class='accordion-button" . ($first ? "" : " collapsed") . "' type='button' data-bs-toggle='collapse' data-bs-target='#collapse_" . $informativo["codigo"] . "' aria-expanded='" . ($first ? "true" : "false") . "' aria-controls='collapse_" . $informativo["codigo"] . "'>";
                        echo $informativo["titulo"];
                        echo "</button>";
                        echo "</h2>";
                        echo "<div id='collapse_" . $informativo["codigo"] . "' class='accordion-collapse collapse" . ($first ? " show" : "") . "' aria-labelledby='heading_" . $informativo["codigo"] . "' data-bs-parent='#accordionInformativos'>";
                        echo "<div class='accordion-body'>";
                        echo "<div class='conteudo-cat' id='conteudo-cat-" . $informativo['codigo'] . "'>";
                        echo "<div class='text-center p-3'>Carregando...</div>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";
                        echo "</div>";

                        $first = false;
                    }
                    echo "</div>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Carrega a primeira categoria automaticamente
        const firstAccordion = document.querySelector('.accordion-collapse.show');
        if (firstAccordion) {
            const categoriaId = firstAccordion.id.replace("collapse_", "");
            const container = document.getElementById("conteudo-cat-" + categoriaId);

            if (!container.dataset.loaded) {
                loadCategoriaPage(categoriaId, 1);
                container.dataset.loaded = "true";
            }
        }

        // Configura os eventos para as demais categorias
        document.querySelectorAll(".accordion-collapse:not(.show)").forEach(function(accordion) {
            accordion.addEventListener("show.bs.collapse", function() {
                const categoriaId = this.id.replace("collapse_", "");
                const container = document.getElementById("conteudo-cat-" + categoriaId);

                if (!container.dataset.loaded) {
                    loadCategoriaPage(categoriaId, 1);
                    container.dataset.loaded = "true";
                }
            });
        });

        // Função para carregar o conteúdo da categoria
        function loadCategoriaPage(categoriaId, page) {
            const container = document.getElementById("conteudo-cat-" + categoriaId);
            container.innerHTML = "<div class='text-center p-3'>Carregando...</div>";

            fetch(`<?php echo $base_pages_url; ?>informativos/informativos_ajax.php?categoria=${categoriaId}&page=${page}`)
                .then(response => response.text())
                .then(html => {
                    container.innerHTML = html;
                    setupPaginationEvents();
                })
                .catch(error => {
                    console.error('Erro:', error);
                    container.innerHTML = "<div class='text-center p-3 text-danger'>Ocorreu um erro ao carregar o conteúdo.</div>";
                });
        }

        // Configura os eventos de paginação
        function setupPaginationEvents() {
            document.querySelectorAll(".pagination .page-link").forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();
                    const page = this.getAttribute('data-page');
                    const accordion = this.closest(".accordion-collapse");
                    const categoriaId = accordion ? accordion.id.replace("collapse_", "") : null;

                    if (categoriaId && page) {
                        loadCategoriaPage(categoriaId, page);

                        // Rolagem suave para o topo do conteúdo
                        const container = document.getElementById("conteudo-cat-" + categoriaId);
                        container.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        }
    });
</script>

<?php
require_once $base_components . 'footer.php';
?>