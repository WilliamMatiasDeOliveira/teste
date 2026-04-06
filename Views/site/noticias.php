<section class="py-5">
    <div class="container">
        <div class="titulo-noticias mb-5 text-center">
            <h2>Notícias e Novidades</h2>
            <div class="linha mx-auto"></div>
        </div>

        <div class="row g-4">
            <?php for($i=0; $i<6; $i++): ?>
            <div class="col-12 col-md-4">
                <div class="card-noticia h-100 shadow-sm">
                    <img src="public/assets/imgs/capa.png" class="card-img-top">
                    <div class="conteudo p-4">
                        <span class="data text-danger fw-bold">04/04/2026</span>
                        <h5 class="fw-bold mt-2">Título da Notícia que pode ocupar duas linhas</h5>
                        <p class="text-secondary">Breve resumo do que o trabalhador vai encontrar ao ler esta matéria completa...</p>
                        <a href="#" class="btn btn-outline-danger btn-sm">Leia Mais</a>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
                <li class="page-item active"><a class="page-link" href="#" style="background-color: #c00; border-color: #c00;">1</a></li>
                <li class="page-item"><a class="page-link" href="#" class="text-danger">2</a></li>
                <li class="page-item"><a class="page-link" href="#" class="text-danger">Próximo</a></li>
            </ul>
        </nav>
    </div>
</section>