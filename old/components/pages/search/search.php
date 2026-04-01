<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!ob_start("ob_gzhandler")) ob_start();
require_once("../../../content-data.php");
require_once "search_functions.php";

require_once $base_properties . 'global_properties.php';
require_once $base_properties . 'news_properties.php';
require_once $base_properties . 'buttons_properties.php';
require_once $base_properties . 'search_properties.php';
require_once $base_components . 'pagination/pagination.php';

// Configurações
$pagina = 'busca';
$limit = 12;
$adjacents = 2;

// parâmetros da busca
$q    = isset($_GET['q']) ? trim($_GET['q']) : '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$termo_busca = $q;

require_once $base_components . 'header.php';

if ($id > 0) {
    $stmt = $connection->prepare("SELECT * FROM sc_posts WHERE id = :id AND status = 1");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total = count($results);
    $termo_busca = ''; // para não disparar AJAX
} else {
    // busca normal
    $busca = searchAll($connection, $q, $offset, $limit);
    $results = $busca['dados'];
    $total   = $busca['total'];
}

?>

<main class="margin-layout">
    <div class="container">
        <div class="row justify-content-between">
            <!-- Resultados -->
            <div class="cardList">
                <?php if (empty($termo_busca)): ?>
                    <div class="text-center py-5">
                        <i class="<?= $icon['search']; ?> display-1 text-muted mb-3"></i>
                        <h3 class="text-muted"><?= $search_text['title']; ?></h3>
                        <p class="text-muted"><?= $search_text['subtitle']; ?></p>
                    </div>
                <?php else: ?>
                    <div id="lista-resultados" class="row g-3 justify-content-center">
                        <!-- Os resultados serão carregados aqui via AJAX -->
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formBusca = document.getElementById('form-search');
        const listaResultados = document.getElementById('lista-resultados');
        const filtroCategorias = document.getElementById('filtro-categorias');
        const filtroTipos = document.getElementById('filtro-tipos');

        <?php if (!empty($termo_busca)): ?>
            // Carrega resultados iniciais
            carregarResultados();

            // Evento de change para os filtros
            if (filtroCategorias) {
                filtroCategorias.addEventListener('change', function(e) {
                    if (e.target.matches('input[name="categoria"]')) {
                        carregarResultados();
                    }
                });
            }

            if (filtroTipos) {
                filtroTipos.addEventListener('change', function(e) {
                    if (e.target.matches('input[name="tipo[]"]')) {
                        carregarResultados();
                    }
                });
            }

            function carregarResultados(page = 1) {
                const termo = '<?= $termo_busca ?>';
                const categoria = document.querySelector('#filtro-categorias input[name="categoria"]:checked')?.value || '0';

                // Obter tipos selecionados
                const tiposSelecionados = [];
                document.querySelectorAll('#filtro-tipos input[name="tipo[]"]:checked').forEach(cb => {
                    tiposSelecionados.push(cb.value);
                });

                // Mostrar loading
                listaResultados.innerHTML = `
                <div class="col-12 text-center my-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2">Buscando resultados...</p>
                </div>
            `;

                // Preparar parâmetros
                const params = new URLSearchParams();
                params.append('q', termo);
                params.append('categoria', categoria);
                params.append('tipos', tiposSelecionados.join(','));
                params.append('page', page);

                fetch(`<?php echo $base_pages_url; ?>search/search_ajax.php?${params.toString()}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Erro na resposta');
                        return response.text();
                    })
                    .then(html => {
                        listaResultados.innerHTML = html;

                        // Configurar paginação
                        document.querySelectorAll('.page-link').forEach(link => {
                            link.addEventListener('click', function(e) {
                                e.preventDefault();
                                if (this.dataset.page) {
                                    const newPage = parseInt(this.dataset.page);
                                    window.scrollTo({
                                        top: listaResultados.offsetTop - 100,
                                        behavior: 'smooth'
                                    });
                                    carregarResultados(newPage);
                                }
                            });
                        });
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        listaResultados.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger">
                            Erro ao carregar resultados. 
                            <button onclick="carregarResultados(${page})" class="btn btn-sm btn-outline-danger">
                                Tentar novamente
                            </button>
                        </div>
                    </div>
                `;
                    });
            }
        <?php endif; ?>
    });
</script>

<?php require_once $base_components . 'footer.php'; ?>