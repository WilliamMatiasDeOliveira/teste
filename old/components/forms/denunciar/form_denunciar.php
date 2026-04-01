<div class="container my-5">
    <form id="form-contato" method="post" action="<?= $base_forms_url  ?>denunciar/form_denunciar_send.php">

        <link rel="stylesheet" href="<?= $base_css; ?>forms.css">
        
        <div class="card noScale mb-4">
            <div class="card-header text-white">
                <h4 class="tituloCard mb-0"><?= $form['denuncia_titulo']; ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="empresa" class="form-label"><?= $form['empresa']; ?></label>
                        <input type="text" class="form-control" name="empresa" id="empresa" required>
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
                        <div class="charCounter" data-for="assunto" style="text-align: right; font-size: 0.8em; color: #666;" max-length="30">0/30</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="denuncia" class="form-label"><?= $form['msg']; ?></label>
                    <textarea class="form-control" name="denuncia" id="denuncia" rows="10" maxlength="999" required></textarea>
                    <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                        <span class="msg"></span>
                    </div>
                    <div class="charCounter" data-for="denuncia" style="text-align: right; font-size: 0.8em; color: #666;" max-length="1000">0/1000</div>
                </div>
            </div>
        </div>

        <?php require_once ($base_forms . 'captcha.php')?>

    </form>
</div>

<?php
require_once $base_assets . 'scripts/scripts.php';
?>
<script src="<?= $base_assets_url ?>scripts/validaForm.js"></script>