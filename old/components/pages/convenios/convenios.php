<?php
ob_start("ob_gzhandler");
include_once("../../../content-data.php");
$pagina     = 'Convênios';
$html_title = $pagina;
require_once $base_components . 'header.php';
?>


<style>
    .categorias-convenios .form-select {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
</style>

<link rel="stylesheet" href="<?= $base_css; ?>convenios.css">
<main>
    <div class="convenios-header">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header d-block d-lg-flex">
                        <h1 class="page-titulo"><?= $pagina ?></h1>
                        <?php
                        // Busca categorias ativas usando função checkConvenio
                        $categorias = $conn->checkConvenio('all'); // Adapte conforme implementação

                        if ($categorias !== 'error' && !empty($categorias)) :
                        ?>
                            <div class='categorias-convenios mb-3 w-100'>
                                <div class='d-block d-md-flex align-items-center gap-3 ms-auto'>
                                    <label for='selectCategoria' class='form-label mb-2 mb-md-0 flex-shrink-0 text-red fw-bold'><?= $filter['cat']; ?></label>
                                    <select class='form-select flex-grow-1' id='selectCategoria'>

                                        <!-- Opção "Todos" sempre primeiro -->
                                        <option value='0' selected><?= $text['all']; ?></option>
                                        <?php
                                        foreach ($categorias as $categoria) :
                                        ?>
                                            <option value="<?= $categoria['id']; ?>">
                                                <?= htmlspecialchars($categoria['nome']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="secConvenios">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Área de conteúdo das categorias -->
                    <div class='conteudo-categorias'>
                        <!-- Carregamento inicial para "Todos" -->
                        <div class='conteudo-categoria active' id='conteudo-cat-0'></div>
                        <?php foreach ($categorias as $categoria) : ?>
                            <div class='conteudo-categoria' id='conteudo-cat-<?= $categoria['id']; ?>'></div>
                        <?php endforeach; ?>
                    </div>

                <?php else : ?>
                    <p class='text-center'><?= $no['category']; ?></p>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Função para carregar o conteúdo da categoria
        function loadCategoria(categoriaId, page = 1) {
            const container = document.getElementById('conteudo-cat-' + categoriaId);
            if (!container) return;

            container.innerHTML = "<div class='text-center p-3'>Carregando...</div>";

            fetch(`<?php echo $base_pages_url; ?>convenios/convenios_ajax.php?categoria=${categoriaId}&page=${page}`)
                .then(response => response.text())
                .then(html => {
                    container.innerHTML = html;
                    setupPaginationEvents(); // Configura os eventos após carregar o conteúdo
                })
                .catch(error => {
                    console.error('Erro:', error);
                    container.innerHTML = "<div class='text-center p-3 text-danger'>Ocorreu um erro ao carregar o conteúdo.</div>";
                });
        }

        // Configura os eventos de paginação
        function setupPaginationEvents() {
            // Remove todos os listeners antigos primeiro
            document.querySelectorAll('.pagination .page-link').forEach(link => {
                link.replaceWith(link.cloneNode(true));
            });

            // Adiciona os novos listeners
            document.querySelectorAll('.pagination .page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = this.dataset.page;
                    const categoriaId = document.getElementById('selectCategoria').value;

                    if (categoriaId) {
                        // Força o scroll para o topo antes do carregamento
                        const container = document.getElementById('conteudo-cat-' + categoriaId);
                        if (container) {
                            container.scrollIntoView({
                                behavior: 'auto',
                                block: 'start'
                            });

                            // Limpa o conteúdo e carrega a nova página
                            container.innerHTML = "<div class='text-center p-3'>Carregando...</div>";
                            loadCategoria(categoriaId, page);
                        }
                    }
                });
            });
        }

        // Evento para o select de categoria
        document.getElementById('selectCategoria').addEventListener('change', function() {
            const categoriaId = this.value;

            // Remove a classe active de todos os conteúdos
            document.querySelectorAll('.conteudo-categoria').forEach(c => {
                c.classList.remove('active');
                c.innerHTML = '';
            });

            // Adiciona active no conteúdo correspondente
            const conteudo = document.getElementById('conteudo-cat-' + categoriaId);
            if (conteudo) {
                conteudo.classList.add('active');
            }

            // Carrega o conteúdo
            loadCategoria(categoriaId, 1);
        });

        // Carregar conteúdo inicial automaticamente
        function loadInitialContent() {
            const selectCategoria = document.getElementById('selectCategoria');
            const initialCategoryId = selectCategoria ? selectCategoria.value : '0';

            // Garante que o container "Todos" está ativo
            document.querySelectorAll('.conteudo-categoria').forEach(c => {
                c.classList.remove('active');
                c.innerHTML = '';
            });

            const initialContainer = document.getElementById('conteudo-cat-' + initialCategoryId);
            if (initialContainer) {
                initialContainer.classList.add('active');
                loadCategoria(initialCategoryId, 1);
            }
        }

        // Aguarda um pequeno delay para garantir que tudo está carregado
        setTimeout(loadInitialContent, 100);
    });
</script>

<?php
require_once $base_components . 'footer.php';
?>