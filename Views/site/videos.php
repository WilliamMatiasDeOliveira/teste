<section class="py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-danger">Home</a></li>
                <li class="breadcrumb-item active">Galeria</li>
                <li class="breadcrumb-item active" aria-current="page">Vídeos</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="titulo-noticias mb-5">
            <h2>Galeria de Vídeos</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-4">
            <?php for($i=1; $i<=3; $i++): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm overflow-hidden h-100">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="YouTube video" allowfullscreen></iframe>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">Título do Vídeo <?= $i ?></h5>
                        <p class="text-muted small">Publicado em: 01/01/2024</p>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
