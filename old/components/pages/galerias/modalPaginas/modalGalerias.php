    <div class="post-gallery mt-4">
        <div class="row gallery-container">
            <?php foreach ($all_fotos as $index => $foto): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 gallery-item">
                    <div class="card noScale h-100 p-0">
                        <a href="#" class="gallery-link d-block h-100"
                            data-bs-toggle="modal"
                            data-bs-target="#fotoModal"
                            data-index="<?= $index ?>">
                            <img src="<?= $base_url ?>arquivos/galerias/<?= $info_galeria ?>/<?= htmlspecialchars($foto['arquivo']) ?>"
                                class="card-img-top img-fluid w-100 h-100 object-fit-cover"
                                alt="<?= htmlspecialchars($foto['legenda'] ?? '') ?>"
                                loading="lazy">
                        </a>
                        <?php if (!empty($foto['legenda'])): ?>
                            <div class="card-footer small"><?= htmlspecialchars($foto['legenda']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-transparent border-0" style="height: 90vh;">
                <!-- Botão de fechar -->
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 10; font-size: 1.5rem;"></button>
                <div class="modal-body d-flex justify-content-center align-items-center flex-column">
                    <div class="d-flex justify-content-center align-items-center gap-1"> <!-- Ajuste: gap-3 para gap-1 -->
                        <div id="thumb-left" class="d-flex align-items-center gap-1"></div> <!-- Ajuste: gap-2 para gap-1 -->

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

                        <div id="thumb-right" class="d-flex align-items-center gap-1"></div> <!-- Ajuste: gap-2 para gap-1 -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fotosAlbum = <?= json_encode($all_fotos) ?>;
            let currentIndex = 0;
            const btnPrev = document.getElementById('btn-prev');
            const btnNext = document.getElementById('btn-next');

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
                thumb.src = '<?= $base_url ?>arquivos/galerias/<?= $info_galeria ?>/' + foto.arquivo;
                thumb.alt = foto.legenda || '';
                thumb.style.cursor = 'pointer';

                // Ajustes para miniaturas mais compactas
                const scale = 1 - distance * 0.15;
                const opacity = 1 - distance * 0.2;
                const size = 80 * scale; // Reduzido de 100 para 80

                wrapper.style.transform = `scale(${scale})`;
                wrapper.style.opacity = opacity;
                thumb.style.width = size + 'px';
                thumb.style.height = size + 'px';
                thumb.style.objectFit = 'cover';
                thumb.style.borderRadius = '4px';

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

                modalImg.src = '<?= $base_url ?>arquivos/galerias/<?= $info_galeria ?>/' + foto.arquivo;
                modalImg.alt = foto.legenda || '';
                modalLegenda.textContent = foto.legenda || '';

                renderThumbnails();
            }

            fotoModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const index = parseInt(button.dataset.index);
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
        });
    </script>