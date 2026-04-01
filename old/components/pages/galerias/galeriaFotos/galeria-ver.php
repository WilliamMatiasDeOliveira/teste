<?php
ob_start("ob_gzhandler");
require_once("../../../../content-data.php");

require_once $base_components . 'pagination/pagination.php';

if (!isset($_GET['g']) || !is_numeric($_GET['g'])) {
    header("Location: " . $base_url . "album/");
    exit;
}

$galeria_id = intval($_GET['g']);
$galeria_info = $conn->checkGaleria($galeria_id);

if ($galeria_info === 'error' || empty($galeria_info)) {
    header("Location: " . $base_url . "album/");
    exit;
}

$limit = 24;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$html_title = 'Galeria de Fotos';
$pagina = $html_title;

require_once $base_components . 'header.php';

$total_fotos = $conn->countGalleryPhotos($galeria_id);
$fotos = $conn->listGalleryPhotos($galeria_id, $limit, $offset);
$all_fotos = $conn->listGalleryPhotos($galeria_id, 9999, 0); // para o modal
?>

<link rel="stylesheet" href="<?= $base_css ?>galeriaVer.css">


<main class="margin-layout galeria-single">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= $pag_fotos ?>"><?= $html_title; ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($galeria_info[0]['titulo']) ?></li>
            </ol>
        </nav>
        <div class="galeria-header">
            <h1 class="mb-4"><?= htmlspecialchars($galeria_info[0]['titulo']) ?></h1>
        </div>

        <?php if ($total_fotos > 0 && is_array($fotos) && !empty($fotos)): ?>
            <div class="row gallery-container">
                <?php foreach ($fotos as $foto):
                    $legenda = htmlspecialchars($foto['legenda'] ?? '');
                ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 gallery-item">
                        <div class="card noScale h-100 p-0">
                            <a href="#" class="gallery-link d-block h-100" data-bs-toggle="modal" data-bs-target="#fotoModal"
                                data-foto="<?= htmlspecialchars($foto['arquivo']) ?>"
                                data-legenda="<?= $legenda ?>">
                                <img src="<?= $base_url ?>arquivos/galerias/<?= $galeria_id ?>/<?= htmlspecialchars($foto['arquivo']) ?>"
                                    class="card-img-top img-fluid w-100 h-100 object-fit-cover" alt="<?= $legenda ?>" loading="lazy">
                            </a>
                            <?php if (!empty($legenda)): ?>
                                <div class="card-footer small"><?= $legenda ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach;
                // Paginação
                if ($total_fotos > $limit) {
                    echo '<div class="col-12 mt-4">';
                    $total_pages = ceil($total_fotos / $limit);

                    renderPagination($page, $total_pages, 'page', 2);
                    echo '</div>';
                }
                ?>

            </div>
        <?php else: ?>
            <div class="alert alert-info"><?= $no['album']; ?></div>
        <?php endif; ?>
    </div>
</main>

<!-- Modal com miniaturas laterais -->
<div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0" style="height: 85vh;">
            <!-- Botão de fechar -->
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 10; font-size: 1.5rem;"></button>
            <div class="modal-body d-flex justify-content-center align-items-center flex-column">
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <div id="thumb-left" class="d-flex align-items-center gap-2"></div>

                    <div class="text-center position-relative">
                        <button class="btn btn-dark btn-sm position-absolute top-50 start-0 translate-middle-y d-md-none" id="btn-prev">
                            ◀
                        </button>
                        <img src="" class="modal-img img-fluid rounded shadow" style="max-height: 80vh; width: auto;" alt="">
                        <button class="btn btn-dark btn-sm position-absolute top-50 end-0 translate-middle-y d-md-none" id="btn-next">
                            ▶
                        </button>
                        <div class="modal-legenda mt-2 text-white fw-medium text-center"></div>
                    </div>

                    <div id="thumb-right" class="d-flex align-items-center gap-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    const fotosAlbum = <?= json_encode($all_fotos) ?>;
    let currentIndex = 0;
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');

    document.addEventListener('DOMContentLoaded', function() {
        const fotoModal = document.getElementById('fotoModal');
        const modalImg = fotoModal.querySelector('.modal-img');
        const modalLegenda = fotoModal.querySelector('.modal-legenda');
        const thumbLeft = fotoModal.querySelector('#thumb-left');
        const thumbRight = fotoModal.querySelector('#thumb-right');

        btnPrev.addEventListener('click', () => {
            if (currentIndex > 0) {
                showImage(currentIndex - 1);
            }
        });

        btnNext.addEventListener('click', () => {
            if (currentIndex < fotosAlbum.length - 1) {
                showImage(currentIndex + 1);
            }
        });

        function createThumb(foto, index, distance) {
            const wrapper = document.createElement('div');
            wrapper.className = 'thumb-wrapper';

            const thumb = document.createElement('img');
            thumb.src = '<?= $base_url ?>arquivos/galerias/<?= $galeria_id ?>/' + foto.arquivo;
            thumb.alt = foto.legenda || '';
            thumb.style.cursor = 'pointer';

            const scale = 1 - distance * 0.15;
            const opacity = 1 - distance * 0.2;
            const size = 100 * scale;

            wrapper.style.transform = `scale(${scale})`;
            wrapper.style.opacity = opacity;
            thumb.style.width = size + 'px';
            thumb.style.height = size + 'px';

            thumb.addEventListener('click', () => {
                showImage(index);
            });

            wrapper.appendChild(thumb);
            return wrapper;
        }

        function renderThumbnails() {
            thumbLeft.innerHTML = '';
            thumbRight.innerHTML = '';

            for (let i = 1; i <= 3; i++) {
                if (currentIndex - i >= 0) {
                    thumbLeft.prepend(createThumb(fotosAlbum[currentIndex - i], currentIndex - i, i));
                }
                if (currentIndex + i < fotosAlbum.length) {
                    thumbRight.appendChild(createThumb(fotosAlbum[currentIndex + i], currentIndex + i, i));
                }
            }
        }

        function showImage(index) {
            currentIndex = index;
            const foto = fotosAlbum[index];

            modalImg.src = '<?= $base_url ?>arquivos/galerias/<?= $galeria_id ?>/' + foto.arquivo;
            modalImg.alt = foto.legenda || '';
            modalLegenda.textContent = foto.legenda || '';

            renderThumbnails();
        }

        fotoModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const arquivo = button.dataset.foto;
            const index = fotosAlbum.findIndex(f => f.arquivo === arquivo);
            if (index >= 0) {
                showImage(index);
            }
        });

        // Navegação por teclado
        document.addEventListener('keydown', function(e) {
            if (!document.getElementById('fotoModal').classList.contains('show')) return;

            if (e.key === 'ArrowLeft') {
                if (currentIndex > 0) showImage(currentIndex - 1);
            } else if (e.key === 'ArrowRight') {
                if (currentIndex < fotosAlbum.length - 1) showImage(currentIndex + 1);
            }
        });

        // Configura os eventos de paginação
        function setupPaginationEvents() {
            document.querySelectorAll(".pagination .page-link").forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();
                    const page = this.getAttribute('data-page');
                    if (page) {
                        // Atualiza a URL sem recarregar (opcional)
                        const url = new URL(window.location.href);
                        url.searchParams.set('page', page);
                        window.history.pushState({}, '', url);

                        // Recarrega a página
                        window.location.href = url.href;
                    }
                });
            });
        }
        setupPaginationEvents();
    });
</script>

<?php require_once $base_components . 'footer.php'; ?>