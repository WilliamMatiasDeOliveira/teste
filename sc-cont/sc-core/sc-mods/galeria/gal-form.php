<?php 
	$conn = New Galeria($connection);	

	if ($form_type == "inclusao") {
		$form_action = "gal-add.php";

		$gal_id = $conn->createGaleria($user_id);

		if ($gal_id === false) {
			$core->flashMessage('error', 'Erro ao criar galeria', 'gal-list.php');
		} else {
			$form_id				= "";
			$form_categoria			= "";
			$form_titulo 			= "";
			$form_link 				= "";
			$form_texto 			= "";
			$form_data_publicacao 	= " value='". date("d/m/Y") ."'";
			$form_hora_publicacao 	= "";
			$form_minuto_publicacao = "";
			$form_status 			= "";
			$form_capa 				= "";
			$form_tags 				= "";

			$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Publicar</button>";
			$form_btn_del = "";
		}
	} elseif ($form_type == "alteracao") {
		$get_id = $_GET["id"];
		$form_action = "gal-edit-add.php";

		$check_id = $core->checkId($get_id);

		if ($check_id === false) {
			$core->flashMessage('error', 'Galeria não encontrada', 'gal-list.php');
		} else {
			$result = $conn->listGaleriaId($check_id);
			if ($result !== 'error') {
				foreach ($result as $row) {
					$form_id				= $row["codigo"];
					$form_categoria			= $row["categoria"];
					$form_titulo 			= " value='". $row["titulo"] ."'";
					$form_link 				= " value='". $row["link"] ."'";
					$form_texto 			= $row["texto"];
					$form_data_publicacao 	= " value='". $row["data_publicacao"] ."'";
					$form_hora_publicacao 	= $row["hora_publicacao"];
					$form_minuto_publicacao = $row["minuto_publicacao"];
					$form_status 			= $row["status"];
					$form_capa 				= ($row["capa"] != "" ? SITE_MAIN_IMG . $row["capa"] : "");
					$form_tags 				= " value='". $row["tags"] ."'";
				}
			} else {
				$core->flashMessage('error', 'Galeria não encontrada', 'gal-list.php');
			}
		}

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";					
		$form_btn_del = "<a href=\"javascript:alerta_pop('gal-del.php?id=".$form_id."','ATENÇÃO! VOCÊ REALMENTE DESEJA EXCLUIR ESSA GALERIA? \n\nEssa ação não poderá ser revertida');\" type='submit' name='btn_env' class='btn btn-secondary btn-lg ml-3'><i class='fas fa-trash mr-1'></i> Excluir</a>";

	} else {
		$core->flashMessage('error', 'Acesso inválido', 'gal-list.php');
	}
?>

<form id="fgal" name="fgal" action="<?php echo $form_action; ?>" method="post">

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
							$categorias = $conn->listGaleriaCategory();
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
					<label for="link">Link</label>
					<div class="input-group">
					    <input class="form-control" type="text" name="link" id="link" maxlength="255" <?php echo $form_link; ?>>
					</div>
				</div>

				<div class="position-relative form-group">
					<label for="fotos">Fotos</label>
					<div id="myfiles" name="myfiles" class="dropzone"></div>
				    <div class="galeria-fotos" id="fotos" name="fotos"></div>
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
							$status_list = $conn->listGaleriaStatus();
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

				<div class="position-relative form-group">
					<label for="capa">Capa</label>
					<div>
						<label class="cabinet center-block">
							<figure>
								<img src="" class="gambar img-responsive img-thumbnail" id="item-img-output" />
								<figcaption>Selecionar</figcaption>
							</figure>
							<input type="file" class="item-img file center-block" name="file_photo" id="file_photo" />
							<input type="hidden" id="imagebase64" name="imagebase64">
							<input type="hidden" id="sem_capa" name="sem_capa">
						</label>
						<a href="javascript:removeCapa();" class="btn btn-light btn-remover remover_capa">Remover</a>
					</div>
				</div>

				<div class="clearfix"></div>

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