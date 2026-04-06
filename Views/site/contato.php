<section class="py-5">
    <div class="container">
        <div class="titulo-noticias mb-5">
            <h2>Entre em Contato / Denuncie</h2>
            <div class="linha"></div>
        </div>

        <div class="row g-5">
            <div class="col-lg-7">
                <div class="bg-white p-4 rounded-4 shadow-sm border">
                    <form action="enviar.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Assunto</label>
                            <select class="form-select" name="assunto">
                                <option>Dúvida Geral</option>
                                <option>Denúncia Sigilosa</option>
                                <option>Sugestão</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nome</label>
                                <input type="text" class="form-control" placeholder="Seu nome completo">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">WhatsApp/Telefone</label>
                                <input type="text" class="form-control" placeholder="(00) 00000-0000">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mensagem</label>
                            <textarea class="form-control" rows="5" placeholder="Escreva aqui os detalhes..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" style="background-color: #c00;">Enviar Mensagem</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="p-4 bg-light rounded-4">
                    <h4 class="fw-bold mb-4">Informações de Contato</h4>
                    <div class="d-flex mb-3">
                        <i class="fa-solid fa-location-dot text-danger fs-4 me-3"></i>
                        <p>Rua Exemplo, 123 - Centro<br>Cidade - Estado, CEP 00000-000</p>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fa-solid fa-phone text-danger fs-4 me-3"></i>
                        <p>(00) 3333-3333</p>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fa-brands fa-whatsapp text-danger fs-4 me-3"></i>
                        <p>(00) 99999-9999</p>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="fa-solid fa-envelope text-danger fs-4 me-3"></i>
                        <p>contato@sindicato.org.br</p>
                    </div>

                    <h4 class="fw-bold mt-5 mb-3">Horário de Atendimento</h4>
                    <p class="mb-0">Segunda a Sexta: 08h às 18h</p>
                </div>
            </div>
        </div>
    </div>
</section>