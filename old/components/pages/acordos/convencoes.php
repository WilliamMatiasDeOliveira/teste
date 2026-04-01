<?php
ob_start("ob_gzhandler");
/* require_once ("validarLogin.php"); */ // /* CASO NÃO USE VALIDAÇÃO, EXCLUIR*/
require_once("../../../content-data.php");

$html_title = 'Acordos e Convenções';
$pagina     = 'Acordos';
require_once $base_components . 'header.php';
?>
<style>
    @import url('<?php echo $base_css . "convencoes.css"; ?>');
</style>
<main class="margin-layout">
    <div class="info-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="acordo-header">
                        <h1 class="page-titulo"><?= $html_title ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="secAcordos">
        <div class="container">
            <div class="row">
                <?php
                $acordos = $conn->listConvCat();
                if ($acordos !== 'error') : ?>
                    <div class='col-12'>
                        <div class='accordion' id='accordionAcordos'>
                            <?php
                            foreach ($acordos as $acordo) :

                            ?>
                                <div class='accordion-item'>
                                    <h2 class='accordion-header' id='heading_<?= $acordo["codigo"]; ?>'>
                                        <button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#collapse_<?= $acordo["codigo"]; ?>' aria-expanded='false' aria-controls='collapse_<?= $acordo["codigo"]; ?>'>
                                            <?= $acordo["titulo"]; ?>
                                        </button>
                                    </h2>
                                    <div id='collapse_<?= $acordo["codigo"]; ?>' class='accordion-collapse collapse' aria-labelledby='heading_<?= $acordo["codigo"]; ?>' data-bs-parent='#accordionAcordos'>
                                        <div class='accordion-body'>
                                            <div class='conteudo-cat' id='conteudo-cat-<?= $acordo['codigo']; ?>'>
                                                <div class='text-center p-3'><?= $text['loading']; ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php
require_once $base_components . 'footer.php';
?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".accordion-collapse").forEach(function(accordion) {
            accordion.addEventListener("show.bs.collapse", function() {
                const categoriaId = this.id.replace("collapse_", "");
                const container = document.getElementById("conteudo-cat-" + categoriaId);

                if (!container.dataset.loaded) {
                    loadCategoriaPage(categoriaId, 1);
                    container.dataset.loaded = "true";
                }
            });
        });

        // Delegação para os botões de paginação
        document.addEventListener("click", function(e) {
            if (e.target.matches(".page-link")) {
                e.preventDefault();
                const page = e.target.dataset.page;
                const accordion = e.target.closest(".accordion-collapse");
                const categoriaId = accordion ? accordion.id.replace("collapse_", "") : null;

                if (categoriaId && page) {
                    loadCategoriaPage(categoriaId, page);
                }
            }
        });

        // Função para carregar o conteúdo da categoria
        function loadCategoriaPage(categoriaId, page) {
            const container = document.getElementById("conteudo-cat-" + categoriaId);
            container.innerHTML = "<div class='text-center p-3'>Carregando...</div>";

            fetch(`<?php echo $base_pages_url; ?>acordos/convencoes_ajax.php?categoria=${categoriaId}&page=${page}`)
                .then(response => response.text())
                .then(html => {
                    container.innerHTML = html;

                    // Adiciona os eventos de clique após carregar o conteúdo
                    setupPaginationEvents();
                })
                .catch(error => {
                    console.error('Erro:', error);
                    container.innerHTML = "<div class='text-center p-3 text-danger'>Ocorreu um erro ao carregar o conteúdo.</div>";
                });
        }

        // Configura os eventos de clique na paginação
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
        // Configura os eventos de clique inicialmente
        setupPaginationEvents();
    });
</script>