<section class="py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-danger">Home</a></li>
                <li class="breadcrumb-item active">Comunicação</li>
                <li class="breadcrumb-item active" aria-current="page">Informativo</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="titulo-noticias mb-5">
            <h2>Informativos</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-4">
            <?php for($i=1; $i<=4; $i++): ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <img src="https://via.placeholder.com/300x400?text=Informativo+Edicao+<?= $i ?>" class="card-img-top" alt="Informativo">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">Edição <?= $i ?>/2024</h5>
                        <p class="text-muted small">Mês de Referência</p>
                        <a href="#" class="btn btn-outline-danger btn-sm"><i class="fas fa-eye me-1"></i> Visualizar</a>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
