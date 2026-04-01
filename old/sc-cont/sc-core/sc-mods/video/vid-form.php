<?php 
	$conn = New Video($connection);	

	if ($form_type == "inclusao") {
		$form_action = "vid-add.php";

		$form_id				= "";
		$form_categoria			= "";
		$form_titulo 			= "";
		$form_embed 			= "";
		$form_data_publicacao 	= " value='". date("d/m/Y") ."'";
		$form_hora_publicacao 	= "";
		$form_minuto_publicacao = "";
		$form_status 			= "";
		$form_capa 				= "";

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Publicar</button>";
		$form_btn_del = "";

	} elseif ($form_type == "alteracao") {
		$get_id = $_GET["id"];
		$form_action = "vid-edit-add.php";

		$check_id = $core->checkId($get_id);

		if ($check_id === false) {
			$core->flashMessage('error', 'Vídeo não encontrado', 'vid-list.php');
		} else {
			$result = $conn->listVideoId($check_id);
			if ($result !== 'error') {
				foreach ($result as $row) {
					$form_id				= $row["codigo"];
					$form_categoria			= $row["categoria"];
					$form_titulo 			= " value='". $row["titulo"] ."'";
					$form_embed 			= $row["embed"];
					$form_data_publicacao 	= " value='". $row["data_publicacao"] ."'";
					$form_hora_publicacao 	= $row["hora_publicacao"];
					$form_minuto_publicacao = $row["minuto_publicacao"];
					$form_status 			= $row["status"];
					$form_capa 				= ($row["capa"] != "" ? SITE_MAIN_IMG . $row["capa"] : "");
				}
			} else {
				$core->flashMessage('error', 'Vídeo não encontrado', 'vid-list.php');
			}
		}

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";					
		$form_btn_del = "<a href=\"javascript:alerta_pop('vid-del.php?id=".$form_id."','ATENÇÃO! VOCÊ REALMENTE DESEJA EXCLUIR ESSA PUBLICAÇÃO? \n\nEssa ação não poderá ser revertida');\" type='submit' name='btn_env' class='btn btn-secondary btn-lg ml-3'><i class='fas fa-trash mr-1'></i> Excluir</a>";

	} else {
		$core->flashMessage('error', 'Acesso inválido', 'vid-list.php');
	}
?>

<form id="vpost" name="vpost" action="<?php echo $form_action; ?>" method="post">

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
					<label for="titulo">Título</label>
					<input type="text" class="form-control form-control-lg" name="titulo" id="titulo" maxlength="200" <?php echo $form_titulo; ?> required>
				</div>

				<div class="position-relative form-group">
					<label for="categoria">Categoria</label>
					<select class="form-control" name="categoria" id="categoria" required>
						<?php
							echo "<option value=''>Escolha uma categoria</option>";
							$categorias = $conn->listVideoCategory();
							foreach ($categorias as $categoria) {
								if ($categoria["codigo"] == $form_categoria) {
									echo "<option value=" . $categoria["codigo"] . " selected>" . $categoria["nome"] . "</option>";
								} else {
									echo "<option value=" . $categoria["codigo"] . ">" . $categoria["nome"] . "</option>";
								}
							}
						?>
					</select>
				</div>
				
				<div class="position-relative form-group">
					<label for="embed">Código de incorporação</label>
					<textarea class="load-editor-embed" name="embed" id="embed"><?php echo $form_embed; ?></textarea>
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
				
				<div class="form-row">
					<div class="col-xl-12 col-md-12 col-12">	
						<div class="position-relative form-group">				
							<label for="status">Status</label>
							<select class="form-control" name="status" id="status" required>
								<?php
									$status_list = $conn->listVideoStatus();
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
				</div>
				<div class="clearfix"></div>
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