<?php
$conn = new Popup($connection);

if ($form_type == "inclusao") {
	$form_action = "pop-add.php";

	$form_id				= "";
	$form_titulo 			= "";
	$form_data_inicio 		= " value='" . date("d/m/Y") . "'";
	$form_hora_inicio 		= "";
	$form_minuto_inicio 	= "";
	$form_data_fim			= " value='" . date('d/m/Y', strtotime('+1 Week')) . "'";
	$form_hora_fim 			= "";
	$form_minuto_fim		= "";
	$form_texto 			= "";
	$form_data_publicacao 	= " value='" . date("d/m/Y") . "'";
	$form_hora_publicacao 	= "";
	$form_minuto_publicacao = "";
	$form_status 			= "";

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Publicar</button>";
	$form_btn_del = "";
} elseif ($form_type == "alteracao") {
	$get_id = $_GET["id"];
	$form_action = "pop-edit-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Popup não encontrado', 'pop-list.php');
	} else {
		$result = $conn->listPopupId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				$form_id				= $row["codigo"];
				$form_titulo 			= " value='" . $row["titulo"] . "'";
				$form_texto 			= $row["texto"];
				
				$form_data_inicio		= " value='" . $row["data_inicio"] . "'";
				$form_hora_inicio 		= $row["hora_inicio"];
				$form_minuto_inicio 	= $row["minuto_inicio"];

				$form_data_fim			= " value='" . $row["data_fim"] . "'";
				$form_hora_fim 			= $row["hora_fim"];
				$form_minuto_fim 		= $row["minuto_fim"];
				
				$form_data_publicacao 	= " value='" . $row["data_publicacao"] . "'";
				$form_hora_publicacao 	= $row["hora_publicacao"];
				$form_minuto_publicacao = $row["minuto_publicacao"];

				$form_status 			= $row["status"];
			}
		} else {
			$core->flashMessage('error', 'Popup não encontrado', 'pop-list.php');
		}
	}

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";
	$form_btn_del = "<a href=\"javascript:alerta_pop('pop-del.php?id=" . $form_id . "','ATENÇÃO! VOCÊ REALMENTE DESEJA EXCLUIR ESSE POPUP? \n\nEssa ação não poderá ser revertida');\" type='submit' name='btn_env' class='btn btn-secondary btn-lg ml-3'><i class='fas fa-trash mr-1'></i> Excluir</a>";
} else {
	$core->flashMessage('error', 'Acesso inválido', 'pop-list.php');
}
?>

<form id="fpop" name="fpop" action="<?php echo $form_action; ?>" method="post">

	<div class="row">
		<div class="col-lg-8">
			<div class="main-card mb-3 card">
				<div class="card-body">

					<?php
					if ($form_id != "") {
						echo "<input type=hidden name=codigo id=codigo value='" . $form_id . "' required>";
					}
					?>

					<div class="position-relative form-group">
						<label for="titulo">Título</label>
						<input type="text" class="form-control form-control-lg" name="titulo" id="titulo" maxlength="200" <?php echo $form_titulo; ?> required>
					</div>

					<div class="form-row">
						<div class="row mb-3 me-5">
							<div class="col-6">
								<div class="position-relative form-group">
									<label>Data inicial</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
										</div>
										<input type="text" class="inline load-calendar form-control" name="data_inicio" id="data_inicio" <?php echo $form_data_inicio; ?> required>
									</div>
								</div>
							</div>
							<div class="col-3">
								<div class="position-relative form-group">
									<label>Hora(s)</label>
									<select class="form-control mt-a" name="hora_inicio" id="hora_inicio" required>
										<?php
										$horas_inicio = $core->listHours();
										foreach ($horas_inicio as $hora_inicio) {
											if ($form_hora_inicio != "") {
												if ($hora_inicio == $form_hora_inicio) {
													echo "<option value=" . $hora_inicio . " selected>" . $hora_inicio . " hs</option>";
												} else {
													echo "<option value=" . $hora_inicio . ">" . $hora_inicio . " hs</option>";
												}
											} else {
												if ($hora_inicio == date('H')) {
													echo "<option value=" . $hora_inicio . " selected>" . $hora_inicio . " hs</option>";
												} else {
													echo "<option value=" . $hora_inicio . ">" . $hora_inicio . " hs</option>";
												}
											}
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-3">
								<div class="position-relative form-group">
									<label>Minuto(s)</label>
									<select class="form-control mt-a" name="minuto_inicio" id="minuto_inicio" required>
										<?php
										$minutos_inicio = $core->listMinutes();
										foreach ($minutos_inicio as $minuto_inicio) {
											if ($form_minuto_inicio != "") {
												if ($minuto_inicio == $form_minuto_inicio) {
													echo "<option value=" . $minuto_inicio . " selected>" . $minuto_inicio . "</option>";
												} else {
													echo "<option value=" . $minuto_inicio . ">" . $minuto_inicio . "</option>";
												}
											} else {
												if ($minuto_inicio == date('i')) {
													echo "<option value=" . $minuto_inicio . " selected>" . $minuto_inicio . "</option>";
												} else {
													echo "<option value=" . $minuto_inicio . ">" . $minuto_inicio . "</option>";
												}
											}
										}
										?>
									</select>
								</div>
							</div>
						</div>
						<div class="row mb-3">
							<div class="col-6">
								<div class="position-relative form-group">
									<label>Data fim</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
										</div>
										<input type="text" class="inline load-calendar form-control" name="data_fim" id="data_fim" <?php echo $form_data_fim; ?> required>
									</div>
								</div>
							</div>
							<div class="col-3">
								<div class="position-relative form-group">
									<label>Hora(s)</label>
									<select class="form-control mt-a" name="hora_fim" id="hora_fim" required>
										<?php
										$horas_fim = $core->listHours();
										foreach ($horas_fim as $hora_fim) {
											if ($form_hora_fim != "") {
												if ($hora_fim == $form_hora_fim) {
													echo "<option value=" . $hora_fim . " selected>" . $hora_fim . " hs</option>";
												} else {
													echo "<option value=" . $hora_fim . ">" . $hora_fim . " hs</option>";
												}
											} else {
												if ($hora_fim == date('H')) {
													echo "<option value=" . $hora_fim . " selected>" . $hora_fim . " hs</option>";
												} else {
													echo "<option value=" . $hora_fim . ">" . $hora_fim . " hs</option>";
												}
											}
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-3">
								<div class="position-relative form-group">
									<label>Minuto(s)</label>
									<select class="form-control mt-a" name="minuto_fim" id="minuto_fim" required>
										<?php
										$minutos_fim = $core->listMinutes();
										foreach ($minutos_fim as $minuto_fim) {
											if ($form_minuto_fim != "") {
												if ($minuto_fim == $form_minuto_fim) {
													echo "<option value=" . $minuto_fim . " selected>" . $minuto_fim . "</option>";
												} else {
													echo "<option value=" . $minuto_fim . ">" . $minuto_fim . "</option>";
												}
											} else {
												if ($minuto_fim == date('i')) {
													echo "<option value=" . $minuto_fim . " selected>" . $minuto_fim . "</option>";
												} else {
													echo "<option value=" . $minuto_fim . ">" . $minuto_fim . "</option>";
												}
											}
										}
										?>
									</select>
								</div>
							</div>
						</div>
					</div>

					<div class="position-relative form-group">
						<label for="texto">Texto</label>
						<textarea class="load-editor" name="texto" id="texto"><?php echo $form_texto; ?></textarea>
					</div>

				</div>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="main-card mb-3 card">
				<div class="card-body">

					<div class="form-row">
						<div class="col-lg-12 col-md-6 col-sm-6 col-12">
							<div class="position-relative form-group">
								<label>Publicar em</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
									</div>
									<input type="text" class="inline load-calendar form-control" name="data_publicacao" id="data_publicacao" <?php echo $form_data_publicacao; ?> required>
								</div>
							</div>
						</div>
						<div class="col-auto">
							<div class="position-relative form-group">
								<select class="form-control mt-a" name="hora_publicacao" id="hora_publicacao" required>
									<?php
									$horas = $core->listHours();
									foreach ($horas as $hora) {
										if ($form_hora_publicacao != "") {
											if ($hora == $form_hora_publicacao) {
												echo "<option value=" . $hora . " selected>" . $hora . " hs</option>";
											} else {
												echo "<option value=" . $hora . ">" . $hora . " hs</option>";
											}
										} else {
											if ($hora == date('H')) {
												echo "<option value=" . $hora . " selected>" . $hora . " hs</option>";
											} else {
												echo "<option value=" . $hora . ">" . $hora . " hs</option>";
											}
										}
									}
									?>
								</select>
							</div>
						</div>
						<div class="col-auto">
							<div class="position-relative form-group">
								<select class="form-control mt-a" name="minuto_publicacao" id="minuto_publicacao" required>
									<?php
									$minutos = $core->listMinutes();
									foreach ($minutos as $minuto) {
										if ($form_minuto_publicacao != "") {
											if ($minuto == $form_minuto_publicacao) {
												echo "<option value=" . $minuto . " selected>" . $minuto . "</option>";
											} else {
												echo "<option value=" . $minuto . ">" . $minuto . "</option>";
											}
										} else {
											if ($minuto == date('i')) {
												echo "<option value=" . $minuto . " selected>" . $minuto . "</option>";
											} else {
												echo "<option value=" . $minuto . ">" . $minuto . "</option>";
											}
										}
									}
									?>
								</select>
							</div>
						</div>
					</div>

					<div class="position-relative form-group">
						<label for="status">Status</label>
						<select class="form-control" name="status" id="status" required>
							<?php
							$status_list = $conn->listPopupStatus();
							foreach ($status_list as $status) {
								if ($status["codigo"] == $form_status) {
									echo "<option value=" . $status["codigo"] . " selected>" . $status["nome"] . "</option>";
								} else {
									echo "<option value=" . $status["codigo"] . ">" . $status["nome"] . "</option>";
								}
							}
							?>
						</select>
					</div>

				</div>
				<div class="card-footer">
					<?php
					echo $form_btn . $form_btn_del;
					?>
				</div>
			</div>
		</div>
	</div>

</form>