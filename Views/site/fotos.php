<section class="py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-danger">Home</a></li>
                <li class="breadcrumb-item active">Galeria</li>
                <li class="breadcrumb-item active" aria-current="page">Fotos</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="titulo-noticias mb-5">
            <h2>Galeria de Fotos</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-4">
            <?php for($i=1; $i<=6; $i++): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <a href="#" class="d-block">
                        <img src="https://via.placeholder.com/600x400?text=Album+<?= $i ?>" class="img-fluid" alt="Álbum">
                        <div class="p-3 text-center">
                            <h5 class="fw-bold mb-0">Título do Álbum <?= $i ?></h5>
                            <span class="text-muted small">12 fotos</span>
                        </div>
                    </a>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
