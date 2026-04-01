<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('log_errors', 1);


$selectDefault = '<option value=""> Selecione uma Opção </option>';
$invalidMsg = '<div class="invalid-feedback d-flex align-items-center gap-1" style="display: none;">
                                <span class="msg"></span>
                    </div>';

$conn = new Filiado($connection);
if ($form_type == "alteracao") {
	$get_id = $_GET["id"];
	$form_action = "fili-edit-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Filiado não encontrado', 'fili-list.php');
	} else {
		$result = $conn->listFiliadosId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				/* ===== DATA DE CADASTRO ===== */
				$dataCadastroBanco = $row["user_data_cadastro"];
				$form_data_cadastro = DateTime::createFromFormat('Y-m-d H:i:s', $dataCadastroBanco);

				if ($form_data_cadastro) {
					$dataCadastroFormatada = $form_data_cadastro->format('d/m/Y H:i');
				} else {
					$dataCadastroFormatada = 'Data inválida';
				}

				/* ===== DATA DE ATUALIZAÇÃO ===== */
				$dataAtualizacaoBanco = $row["user_data_filiacao"];
				$form_data_atualizacao = DateTime::createFromFormat('Y-m-d H:i:s', $dataAtualizacaoBanco);

				if ($form_data_atualizacao) {
					$dataAtualizacaoFormatada = $form_data_atualizacao->format('d/m/Y H:i');
				} else {
					$dataAtualizacaoFormatada = '';
				}
			}
		} else {
			$core->flashMessage('error', 'Filiado não encontrado', 'fili-list.php');
		}
	}

	$form_btn = buttonAtt('Publicar');
} else {
	$core->flashMessage('error', 'Acesso inválido', 'fili-list.php');
}

/* Helper para preencher o form */
function fv($arr, $key)
{
	return htmlspecialchars($arr[$key] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<script>
    console.log(<?= json_encode($row) ?>);
</script>
<form id="ffili" name="ffili" action="<?php echo $form_action; ?>" method="post">
	<div class="row mb-3">
		<div class="col-lg-8">
			<div class="main-card mb-3 card">
				<div class="card-body">
					<input type="hidden" name="id" id='id' value="<?= fv($row, 'user_id') ?>">
					<div class="row mb-3">
						<div class="col-md-8">
							<label class="form-label" for="nome"><?= $form['nome'] . ' ' . $text['required']; ?></label>
							<input class="form-control mask-nome" type="text" id="nome" name="nome" placeholder="Nome Completo" maxlength="200" required value="<?= fv($row, 'user_nome') ?>">
						</div>
						<div class="col-md-4">
							<label class="form-label" for="tel_celular"><?= $form['cel'] . ' ' . $text['required']; ?></label>
							<input class="form-control onlyNumbers" type="text" name="tel_celular" id="tel_celular" placeholder="(99) 98765-4321"
								value="<?= fv($row, 'user_cel') ?>" maxlength="15" required>
						</div>
					</div>

					<div class="row mb-3">
						<div class="col-md-3">
							<label class="form-label" for="nascimento"><?= $form['data_nasc']; ?></label>
							<input class="form-control" type="date" name="nascimento" id="nascimento" value="<?= !empty($row['user_nasc']) ? date('Y-m-d', strtotime($row['user_nasc'])) : '' ?>">
						</div>
						<div class="col-md-3">
							<label class="form-label" for='cpf'><?= $form['cpf'] . ' ' . $text['required']; ?></label>
							<input class="form-control mask-cpf" type="text" name="cpf" id='cpf' maxlength="14" value="<?= fv($row, 'user_cpf') ?>">
							<?= $invalidMsg; ?>
						</div>
						<div class="col-md-6">
							<label>E-mail</label>
							<label class="form-label required" for="email"><?= $form['email'] . ' ' . $text['required']; ?></label>
							<input class="form-control" type="email" name="email" id="email" placeholder="seuemail@dominio.com.br" maxlength="100" required value="<?= fv($row, 'user_email') ?>">
							<?= $invalidMsg; ?>
						</div>
					</div>
					<section class='pessoal'>
						<h5 class="card-title"><?= $form['filiar_pessoal']; ?></h5>
						<div class="row mb-3">
							<div class="col-md-4">
								<label class="form-label" for="cep"><?= $form['cep']; ?></label>
								<input class="form-control cep mask-cep" type="text" name="cep" id="cep" placeholder="00000-000" maxlength="9" value="<?= fv($row, 'user_cep') ?>">
							</div>
							<div class="col-md-8">
								<label class="form-label" for="rua"><?= $form['endereco']; ?></label>
								<input class="form-control mask-nome" type="text" name="rua" id="rua" maxlength="100"
									value="<?= fv($row, 'user_endereco') ?>">
							</div>
						</div>
						<div class="row mb-3">
							<div class="col-md-2">
								<label class="form-label" for="numero"><?= $form['num']; ?></label>
								<input class="form-control onlyNumbers" type="text" name="numero" id="numero" maxlength="4" value="<?= fv($row, 'user_num') ?>">
							</div>
							<div class="col-md-2">
								<label class="form-label" for="complemento"><?= $form['comp']; ?></label>
								<input type="text" class="form-control" name="complemento" id="complemento"
									value="<?= fv($row, 'user_comp') ?>">
							</div>
						</div>
						<div class="row mb-3">
							<div class="col-md-4">
								<label class="form-label" for="bairro"><?= $form['bairro']; ?></label>
								<input class="form-control" type="text" name="bairro" id="bairro" maxlength="100" readonly
									value="<?= fv($row, 'user_bairro') ?>">
							</div>
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label for="cidade" class="form-label"><?= $form['cidade']; ?></label>
									<input class="form-control mask-nome" type="text" name="cidade" id="cidade" maxlength="100" readonly
										value="<?= fv($row, 'user_cidade') ?>">
								</div>
							</div>
							<div class="col-md-4">
								<div class="position-relative form-group">
									<label for="estado" class="form-label"><?= $form['estado']; ?></label>
									<input type="text" name="estado" id="estado" class="form-control" maxlength="50" readonly
										value="<?= fv($row, 'user_uf') ?>">
								</div>
							</div>
						</div>
					</section>
					<section class='profissional'>
						<h5 class="card-title"><?= $form['filiar_emprego']; ?></h5>
						<div class="row mb-3">
							<div class="col-md-8">
								<label for="empresa" class="form-label"><?= $form['empresa']; ?></label>
								<input type="text" class="form-control" name="empresa" id="empresa" value="<?= fv($row, 'user_empresa') ?>" required>
							</div>
							<div class="col-md-4">
								<label for="admissao" class="form-label"><?= $form['data_adm']; ?></label>
								<input type="date" class="form-control" name="admissao" id="admissao" value="<?= fv($row, 'user_admissao') ?>" required>
							</div>
						</div>
						<div class="row mb-3">
							<div class="col-md-3">
								<label for="cep_empresa" class="form-label"><?= $form['cep'] . ' ' . $form['empresa']; ?></label>
								<input class="form-control cep mask-cep" type="text" name="cep_empresa" id="cep_empresa" placeholder="00000-000" maxlength="9" value="<?= fv($row, 'cep_empresa') ?>">
							</div>
							<div class="col-md-6">
								<label for="rua_empresa" class="form-label"><?= $form['endereco'] . ' ' . $form['empresa']; ?></label>
								<input type="text" class="form-control mask-nome" name="rua_empresa" id="rua_empresa" value="<?= fv($row, 'endereco_empresa') ?>" required>
							</div>
							<div class="col-md-3">
								<label for="cidade" class="form-label"><?= $form['cidade'] . ' ' . $form['empresa']; ?></label>
								<input type="text" class="form-control mask-nome" name="cidade_empresa" id="cidade_empresa" value="<?= fv($row, 'cidade_empresa') ?>" readonly required>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>

		<!-- COLUNA DIREITA -->
		<div class="col-lg-4">
			<div class="main-card mb-3 card">
				<div class="card-body">
					<div class="form-row">
						<label><?= $form['cadastrado']; ?></label>
						<div class="input-group mb-3">
							<span class="input-group-text">
								<i class="fas fa-calendar-alt"></i>
							</span>
							<input type="text" class="form-control"
								value="<?= $dataCadastroFormatada ?>" readonly>
						</div>
					</div>
					<div class="card-footer">
						<?= $form_btn ?>
					</div>
				</div>
			</div>
		</div>

	</div>
</form>

<?php
require_once '../../../../assets/scripts/scripts.php';
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../../../../assets/scripts/apiCep.js"></script>
<script src="../../../../assets/scripts/mascaras.js"></script>
<script src="../../../../assets/scripts/formAtualize.js"></script>