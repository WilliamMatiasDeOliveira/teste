<section class="py-3 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-danger">Home</a></li>
                <li class="breadcrumb-item active">Fale Conosco</li>
                <li class="breadcrumb-item active" aria-current="page">Denuncie</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="titulo-noticias mb-5">
            <h2>Denuncie</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-5">
            <div class="col-lg-5">
                <h3 class="fw-bold mb-4">Canal de Denúncias</h3>
                <p class="mb-4 lead text-danger">Seus direitos estão sendo desrespeitados? Não se cale! Utilize este canal seguro para relatar irregularidades.</p>
                <p>O Sindicato garante o sigilo absoluto da sua identidade. Suas informações serão tratadas com total discrição e investigadas por nossa equipe.</p>
                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-triangle me-2"></i> <strong>Atenção:</strong> Forneça o máximo de detalhes possível para facilitar a investigação.
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow p-4">
                    <form action="#" method="POST">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Empresa da Denúncia</label>
                                <input type="text" class="form-control" placeholder="Nome da empresa ou obra" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Local da Ocorrência</label>
                                <input type="text" class="form-control" placeholder="Endereço ou setor" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Assunto</label>
                                <select class="form-select" required>
                                    <option value="">Selecione um assunto</option>
                                    <option value="atraso-pagamento">Atraso de Pagamento</option>
                                    <option value="falta-epi">Falta de EPI / Segurança</option>
                                    <option value="assedio">Assédio Moral / Sexual</option>
                                    <option value="horas-extras">Horas Extras não pagas</option>
                                    <option value="outros">Outros</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Descrição Detalhada</label>
                                <textarea class="form-control" rows="5" placeholder="Descreva o que está acontecendo..." required></textarea>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="anonimo">
                                    <label class="form-check-label" for="anonimo">Desejo manter minha denúncia anônima</label>
                                </div>
                            </div>
                            <div class="col-md-12 mt-4">
                                <button type="submit" class="btn btn-danger btn-lg w-100">Enviar Denúncia</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
