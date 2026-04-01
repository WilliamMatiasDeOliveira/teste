<div class="container my-5">
    <form id="form-contato" method="post" action="<?= $base_forms_url ?>contato/form_contato_send.php">

        <link rel="stylesheet" href="<?= $base_css; ?>forms.css">

        <div class="card noScale mb-4">
            <div class="card-header text-white">
                <h4 class="tituloCard mb-0"><?= $form['contato_titulo']; ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nome" class="form-label"><?= $form['nome']; ?></label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label"><?= $form['email']; ?></label>
                        <input type="email" class="form-control" name="email" id="email" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="telefone" class="form-label"><?= $form['cel']; ?></label>
                        <input type="text" class="form-control celular" name="celular" id="celular">
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="assunto" class="form-label"><?= $form['assunto']; ?></label>
                        <input type="text" class="form-control" name="assunto" id="assunto" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                        <div class="charCounter" data-for="assunto" style="text-align: right; font-size: 0.8em; color: #666;" max-lenght="30">0/30</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mensagem" class="form-label"><?= $form['msg']; ?></label>
                    <textarea class="form-control" name="mensagem" id="mensagem" rows="5" required></textarea>
                    <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                        <span class="msg"></span>
                    </div>
                    <div class="charCounter" data-for="mensagem" style="text-align: right; font-size: 0.8em; color: #666;" max-lenght="200">0/200</div>
                </div>
            </div>
        </div>

        <?php require_once($base_forms . 'captcha.php') ?>

    </form>
</div>

<?php
require_once $base_assets . 'scripts/scripts.php';
?>
<script src="<?= $base_assets_url ?>scripts/validaForm.js"></script>