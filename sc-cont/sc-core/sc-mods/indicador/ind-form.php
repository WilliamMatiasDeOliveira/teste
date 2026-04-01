<?php 
	$conn = New Indicador($connection);	

	if ($form_type == "inclusao") {
		$form_action = "ind-add.php";

		$form_id				= "";
		$form_indicador			= "";
		$form_legenda_grafico 	= "";
		$form_legenda_valor		= "";
		$form_valor 			= "";
		$form_data_publicacao 	= " value='". date("d/m/Y") ."'";
		$form_hora_publicacao 	= "";
		$form_minuto_publicacao = "";
		$form_status 			= "";

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Publicar</button>";
		$form_btn_del = "";

	} elseif ($form_type == "alteracao") {
		$get_id = $_GET["id"];
		$form_action = "ind-edit-add.php";

		$check_id = $core->checkId($get_id);

		if ($check_id === false) {
			$core->flashMessage('error', 'Índice não encontrado', 'ind-list.php');
		} else {
			$result = $conn->listIndiceId($check_id);
			if ($result !== 'error') {
				foreach ($result as $row) {
					$form_id				= $row["codigo"];
					$form_indicador			= $row["indicador"];
					$form_legenda_grafico 	= " value='". $row["legenda_grafico"] ."'";
					$form_legenda_valor 	= " value='". $row["legenda_valor"] ."'";
					$form_valor 			= " value='". $row["valor"] ."'";
					$form_data_publicacao 	= " value='". $row["data_publicacao"] ."'";
					$form_hora_publicacao 	= $row["hora_publicacao"];
					$form_minuto_publicacao = $row["minuto_publicacao"];
					$form_status 			= $row["status"];
				}
			} else {
				$core->flashMessage('error', 'Índice não encontrado', 'ind-list.php');
			}
		}

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";					
		$form_btn_del = "<a href=\"javascript:alerta_pop('ind-del.php?id=".$form_id."','ATENÇÃO! VOCÊ REALMENTE DESEJA EXCLUIR ESSE ÍNDICE? \n\nEssa ação não poderá ser revertida');\" type='submit' name='btn_env' class='btn btn-secondary btn-lg ml-3'><i class='fas fa-trash mr-1'></i> Excluir</a>";

	} else {
		$core->flashMessage('error', 'Acesso inválido', 'ind-list.php');
	}
?>

<form id="find" name="find" action="<?php echo $form_action; ?>" method="post">

<div class="row">
	<div class="col-lg-8">
		<div class="main-card mb-3 card">
            <div class="card-body">

				<?php
					if ($form_id != "") {
						echo "<input type=hidden name=codigo id=codigo value='".$form_id."' required>";
					}
				?>

				<div class="position-relative form-group">
					<label for="indicador">Indicador</label>
					<select class="form-control" name="indicador" id="indicador" required>
						<?php
							echo "<option value=''>Escolha um indicador</option>";
							$indicadores = $conn->listIndicadorCategory();
							foreach ($indicadores as $indicador) {
								if ($indicador["codigo"] == $form_indicador) {
									echo "<option value=" . $indicador["codigo"] . " selected>" . $indicador["nome"] . "</option>";
								} else {
									echo "<option value=" . $indicador["codigo"] . ">" . $indicador["nome"] . "</option>";
								}
							}
						?>
					</select>
				</div>

				<div class="position-relative form-group">
					<label for="legenda_grafico">Legenda do gráfico</label>
					<input type="text" class="form-control basicAutoComplete" name="legenda_grafico" id="legenda_grafico" maxlength="50" <?php echo $form_legenda_grafico; ?> required>
				</div>

				<div class="position-relative form-group">
					<label for="legenda_valor">Legenda do valor</label>
					<input type="text" class="form-control basicAutoComplete" name="legenda_valor" id="legenda_valor" maxlength="50" <?php echo $form_legenda_valor; ?> required>
				</div>

				<div class="position-relative form-group">
					<label for="valor">Valor</label>
					<input type="text" class="form-control" name="valor" id="valor" maxlength="40" <?php echo $form_valor; ?> required>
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
							<label><?= $form['publicar']; ?></label>
							<div class="input-group">							
							    <div class="input-group-prepend">
							    	<span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
							    </div>
								<input type="text" class="inline load-calendar form-control" name="data_publicacao" id="data_publicacao" <?php echo $form_data_publicacao; ?> required>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-lg-6 col-md-3 col-sm-3 col-6">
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
					<div class="col-xl-4 col-lg-6 col-md-3 col-sm-3 col-6">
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
							$status_list = $conn->listIndicadorStatus();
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

				<!-- <div class="position-relative form-group">
					<label for="tags">Tags</label>
					<input type="text" class="load-tags form-control" name="tags" id="tags" <?php // echo $form_tags; ?>>
				</div> -->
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