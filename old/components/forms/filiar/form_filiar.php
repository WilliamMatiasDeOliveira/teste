<?php
//Camada de validações e variaveis tratadas
require_once '../../../content-data.php';
?>

<link rel="stylesheet" href="<?= $base_css; ?>forms.css">

<div class="container my-5">
    <form id="form-associe" method="post" action="<?= $base_forms_url  ?>filiar/form_filiar_send.php">

        <!-- DADOS PESSOAIS -->
        <div class="card noScale mb-4">
            <div class="card-header text-white">
                <h4 class="tituloCard mb-0"><?= $form['filiar_pessoal']; ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label for="nome" class="form-label required"><?= $form['nome'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control" name="nome" id="nome" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="nascimento" class="form-label required"><?= $form['data_nasc'] . ' ' . $text['required']; ?></label>
                        <input type="date" class="form-control" name="nascimento" id="nascimento" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="cpf" class="form-label required"><?= $form['cpf'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control" maxlength="14" name="cpf" id="cpf" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="tel_celular" class="form-label"><?= $form['cel']; ?></label>
                        <input type="text" class="form-control celular" name="tel_celular" id="tel_contato">
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="email" class="form-label required"><?= $form['email'] . ' ' . $text['required']; ?></label>
                        <input type="email" class="form-control" name="email" id="email" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <label for="cep" class="form-label required"><?= $form['cep'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control cep" name="cep" id="cep" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="rua" class="form-label required"><?= $form['endereco'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control" name="rua" id="rua" required>
                    </div>
                    <div class="col-md-1">
                        <label for="numero" class="form-label"><?= $form['num']; ?></label>
                        <input type="text" class="form-control" name="numero" id="numero">
                    </div>
                    <div class="col-md-3">
                        <label for="complemento" class="form-label"><?= $form['comp']; ?></label>
                        <input type="text" class="form-control" name="complemento" id="complemento">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="bairro" class="form-label"><?= $form['bairro']; ?></label>
                        <input type="text" class="form-control" name="bairro" id="bairro" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for="cidade" class="form-label"><?= $form['cidade']; ?></label>
                        <input type="text" class="form-control" name="cidade" id="cidade" readonly>
                    </div>
                    <div class="col-md-4">
                        <label for="estado" class="form-label"><?= $form['estado']; ?></label>
                        <input type="text" name="estado" id="estado" class="form-control" readonly>
                    </div>
                </div>
            </div>
        </div>

        <!-- DADOS DE EMPREGO -->
        <div class="card noScale mb-4">
            <div class="card-header text-white">
                <h4 class="mb-0"><?= $form['filiar_emprego']; ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label for="empresa_form" class="form-label required"><?= $form['empresa'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control" name="empresa_form" id="empresa_form" required>
                    </div>
                    <div class="col-md-2">
                        <label for="admissao" class="form-label required"><?= $form['data_adm'] . ' ' . $text['required']; ?></label>
                        <input type="date" class="form-control" name="admissao" id="admissao" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label for="cep" class="form-label required"><?= $form['cep'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control cep" name="cep_empresa" id="cep_empresa" required>
                        <div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                            <span class="msg"></span>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label for="rua" class="form-label required"><?= $form['endereco'] . ' ' . $text['required']; ?></label>
                        <input type="text" class="form-control" name="rua_empresa" id="rua_empresa" required>
                    </div>
                    <div class="col-md-5">
                        <label for="cidade" class="form-label"><?= $form['cidade']; ?></label>
                        <input type="text" class="form-control" name="cidade_empresa" id="cidade_empresa" readonly>
                    </div>
                </div>
            </div>
        </div>

        <!-- DEPENDENTES -->
        <!-- <div class="card noScale mb-4">
            <div class="card-header text-white">
                <h4 class="mb-0">Dependentes</h4>
            </div>
            <div class="card-body">
                <p class="mb-3">Informe os dados dos dependentes. Deixe em branco se não tiver.</p>

                <?php for ($i = 1; $i <= 3; $i++) : ?>
                    <div class="border rounded p-3 mb-3">
                        <h6 class="text-secondary">Dependente <?= $i ?></h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dep_nome<?= $i ?>" class="form-label">Nome</label>
                                <input type="text" class="form-control" name="dep_nome<?= $i ?>" id="dep_nome<?= $i ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="dep_nascimento<?= $i ?>" class="form-label">Nascimento</label>
                                <input type="date" class="form-control" name="dep_nascimento<?= $i ?>" id="dep_nascimento<?= $i ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="dep_parentesco<?= $i ?>" class="form-label">Parentesco</label>
                                <input type="text" class="form-control" name="dep_parentesco<?= $i ?>" id="dep_parentesco<?= $i ?>">
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div> -->

        <?php require_once ($base_forms . 'captcha.php')?>

    </form>
</div>

<?php
require_once $base_assets . 'scripts/scripts.php';
?>

<script src="<?= $base_assets_url ?>scripts/apiCep.js"></script>
<script src="<?= $base_assets_url ?>scripts/validaForm.js"></script>