<?php
ob_start("ob_gzhandler");
require_once("../../../content-data.php");

require_once $base_properties . 'news_properties.php';
require_once $base_components . 'header.php';
require_once $base_properties . 'buttons_properties.php';
require_once $base_components . 'pagination/pagination.php';


// Buscar TODAS as categorias principais
$todas_categorias = $conn->listPostCategory(1);

// Buscar TODAS as subcategorias principais
$todas_tags = $conn->listPostCategory(3);


if (empty($todas_categorias)) {
    header("Location: " . $base_url);
    die();
}

// Configurações comuns
$pagina = 'noticia_ver';
$field_order = "data_publicacao DESC";
$limit = 12;
$adjacents = 2;

// Paginação
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;
?>

<link rel="stylesheet" href="<?= $base_css; ?>newsTodas.css">

<main class="margin-layout">
    <div class="page-header headerTitulo">
        <div class="container-fluid px-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <h1 class="page-titulo mb-3 mb-md-0 me-md-4"><?= $html_title; ?></h1>
                <div class="news-search-container flex-grow-1" style="max-width: 600px;">
                    <form id="form-busca" class="news-search-form w-100">
                        <div class="input-group">
                            <input type="text" name="q" id="campo-busca" class="form-control" placeholder="<?= $text['news_placeholder'] ?>">
                            <?= criarSearchButton() ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row justify-content-between">
            <!-- Filtro Lateral (coluna esquerda) -->
            <div class="divfiltroLateral col-lg-3 col-md-4 pe-lg-3">
                <div class="card mb-4 noScale">
                    <div class="filtroLateralCat card-header text-white">
                        <h5 class="filtroLateral pb-0 mb-0"><?= $filter['cat'] ?></h5>
                    </div>
                    <div class="card-body">
                        <form id="filtro-categorias">
                            <div class="list-group">
                                <label class="list-group-item">
                                    <input class="form-check-input me-2" type="radio" name="categoria" value="0"
                                        <?= (!isset($_GET['categoria']) || $_GET['categoria'] == 0) ? 'checked' : '' ?>>
                                    <?= $text['allcat'] ?? 'Todas as Categorias' ?>
                                </label>
                                <?php
                                foreach ($todas_categorias as $categoria): ?>
                                    <label class="list-group-item">
                                        <input class="form-check-input me-2" type="radio"
                                            name="categoria"
                                            value="<?= $categoria['codigo'] ?>"
                                            <?= (isset($_GET['categoria']) && $_GET['categoria'] == $categoria['codigo']) ? 'checked' : '' ?>>
                                        <?= htmlspecialchars($categoria['nome']) ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </form>
                        
                    </div>
                    <!-- Filtro subcategoria -->
                    <?php
                    if (count($todas_tags) > 0) :
                    ?>
                        <div class="filtroLateralTags card-header text-white">
                            <h5 class="tag-title pb-0 mb-0"><?= $filter['subcat'] ?></h5>
                        </div>
                        <div class="card-body">
                            <form id="filtro-subcategorias">
                                <div class="list-group">
                                    <?php
                                    foreach ($todas_tags as $tags): ?>
                                        <label class="list-group-item">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="subcategoria" value="<?= $tags['codigo'] ?>" id="id_<?= $tags['codigo'] ?>">
                                                <label class="form-check-label ms-2" for="id_<?= $tags['codigo'] ?>">
                                                    <?= htmlspecialchars($tags['nome']) ?>
                                                </label>
                                            </div>
                                        </label>
                                    <?php endforeach;
                                    ?>
                                </div>
                            </form>
                        </div>
                    <?php
                    endif;
                    ?>
                </div>
            </div>

            <!-- Container dos posts (coluna direita) -->
            <div class="cardList col-11 col-md-9">
                <div id="lista-posts" class="row g-3 justify-content-center">
                    <!-- Os posts serão carregados aqui via AJAX -->
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formBusca = document.getElementById('form-busca');
        const campoBusca = document.getElementById('campo-busca');
        const listaPosts = document.getElementById('lista-posts');
        const filtroCategorias = document.getElementById('filtro-categorias');
        const filtroSubCategorias = document.querySelectorAll('#filtro-subcategorias input[name="subcategoria"]');

        // Carrega posts iniciais
        carregarPosts();

        formBusca.addEventListener('submit', function(e) {
            e.preventDefault();
            carregarPosts();
        });

        // Evento de change para o filtro de categorias
        filtroCategorias.addEventListener('change', function(e) {
            if (e.target.matches('input[name="categoria"]')) {
                carregarPosts();
            }
        });

        // Filtro subcategorias (checkbox)
        filtroSubCategorias.forEach(cb => {
            cb.addEventListener('change', function() {
                carregarPosts();
            });
        });

        // Evento de input para busca em tempo real (opcional)
        campoBusca.addEventListener('input', debounce(function() {
            carregarPosts();
        }, 500));

        function carregarPosts(page = 1) {
            const termo = campoBusca.value.trim();
            const categoria = document.querySelector('#filtro-categorias input[name="categoria"]:checked').value;
            const subcategorias = checkedCheckboxes(filtroSubCategorias);

            // Mostrar loading
            listaPosts.innerHTML = `<div class="col-12 text-center my-4"><div class="spinner-border text-primary" role="status"></div></div>`;

            // Preparar parâmetros
            const params = new URLSearchParams();

            if (termo) params.append('q', termo);
            if (categoria && categoria !== '0') params.append('categoria', categoria);

            // Adiciona ao request
            if (subcategorias.length > 0) {
                subcategorias.forEach(tag => {
                    params.append('subcategorias[]', tag);
                });
            }

            params.append('page', page);

            fetch(`<?php echo $base_pages_url; ?>noticias/busca_ajax.php?${params.toString()}`)
                .then(response => {
                    if (!response.ok) throw new Error('Erro na resposta');
                    return response.text();
                })
                .then(html => {
                    // Insere o novo conteúdo na página
                    listaPosts.innerHTML = html;

                    // Configura os eventos de clique para os links de paginação
                    document.querySelectorAll('.page-link').forEach(link => {
                        link.addEventListener('click', function(e) {
                            e.preventDefault();

                            // Verifica se o link tem o atributo data-page
                            if (this.dataset.page) {
                                const page = parseInt(this.dataset.page);

                                // Rola suavemente para o topo dos resultados
                                window.scrollTo({
                                    top: listaPosts.offsetTop - 100,
                                    behavior: 'smooth'
                                });

                                // Carrega os posts da página selecionada
                                carregarPosts(page);
                            }
                        });
                    });
                })
                .catch(error => {
                    console.error('Erro:', error);
                    listaPosts.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger">
                            Erro ao carregar posts. <button onclick="carregarPosts(${page})" 
                            class="btn btn-sm btn-outline-danger">Tentar novamente</button>
                        </div>
                    </div>
                `;
                });
        }

        // Função auxiliar para debounce (evita muitas requisições)
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    });

    function checkedCheckboxes(checkboxes) {
        const checkedValues = [];
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                checkedValues.push(checkbox.value);
            }
        });
        return checkedValues;
    }
</script>

<?php require_once $base_components . 'footer.php'; ?>