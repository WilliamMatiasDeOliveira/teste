<?php
$conn = new Denuncia($connection);
if ($form_type == "Visualização de Denúncia") {
	$get_id = $_GET["id"];
	$form_action = "denu-view-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Denúncia não encontrada', 'denu-list.php');
	} else {
		$result = $conn->listDenunciaId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				$form_id = $row["id"];

				// Processamento de dados
				$form_empresa = " value='" . htmlspecialchars($row["empresa"]) . "'";
				$form_assunto = " value='" . htmlspecialchars($row["assunto"]) . "'";
				$form_denuncia = htmlspecialchars($row["denuncia"]);

				$data_denuncia       	= $row["data_denuncia"];
				$form_data_denuncia 	= DateTime::createFromFormat('Y-m-d H:i:s', $data_denuncia);


				if ($form_data_denuncia) $anoFormatado = $form_data_denuncia->format('d/m/Y H:i');
				else $anoFormatado = 'Data inválida';

				// Se falhar, tenta só a data
				if (!$form_data_denuncia) $form_data_denuncia = DateTime::createFromFormat('Y-m-d', $data_denuncia);
			}
		} else {
			$core->flashMessage('error', 'Denúncia não encontrada', 'denu-list.php');
		}
	}

	$form_btn = buttonAtt('Voltar', 'btn btn-info btn-lg', 'bi bi-arrow-return-left mr-2');
} else {
	$core->flashMessage('error', 'Acesso inválido', 'denu-list.php');
}
?>

<form id="fdenu" name="fdenu" action="<?php echo $form_action; ?>" method="post">
	<div class="row mb-3">
		<div class="col-lg-8">
			<div class="main-card mb-3 card">
				<div class="card-body">
					<?php if ($form_id != ""): ?>
						<input type="hidden" name="id" id="id" value="<?= htmlspecialchars($form_id) ?>" required>
					<?php endif; ?>
					<div class="row mb-3">
						<div class="col-md-5">
							<label>Empresa</label>
							<input type="text" class="form-control form-control-lg" <?= $form_empresa ?> readonly>
						</div>
						<div class="col-md-7">
							<label>Assunto</label>
							<input type="text" class="form-control form-control-lg" <?= $form_assunto ?> readonly>
						</div>
					</div>

					<div class="row mb-3">
						<div class="col-md-12">
							<label>Denúncia</label>
							<textarea name="denuncia" class="form-control form-control-lg" rows="20" readonly><?= $form_denuncia ?></textarea>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- COLUNA DIREITA -->
		<div class="col-lg-4">
			<div class="main-card mb-3 card">
				<div class="card-body">
					<div class="form-row">
						<div class="col-lg-12 col-md-6 col-sm-6 col-12">
							<div class="position-relative form-group">
								<label>Denúncia feita em: </label>
								<label>
									<span class="input-group-text"><i class="fas fa-calendar-alt">
											<?= $anoFormatado ?></i></span>
								</label>
							</div>
						</div>
					</div>
					<div class="card-footer" style="justify-content: center;">
						<?= $form_btn ?>
					</div>
				</div>
			</div>
		</div>

	</div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>