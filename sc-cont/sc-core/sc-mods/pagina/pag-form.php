<?php
$conn = new Pagina($connection);

if ($form_type == "inclusao") {
	/* Arquivo não existe atualmente pois está "bloqueado" criação de páginas pela interface*/
	$form_action = "pag-add.php";

	$form_id				= "";
	$form_categoria			= "";
	$form_titulo 			= "";
	$form_link 				= "";
	$form_texto 			= "";
	$form_status 			= "";
	$form_galeria 			= "";
	$form_capa 				= "";

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Publicar</button>";
	$form_btn_del = "";
} elseif ($form_type == "alteracao") {
	$get_id = $_GET["id"];
	$form_action = "pag-edit-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Página não encontrada', 'pag-list.php');
	} else {
		$result = $conn->listPaginaId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				$form_id				= $row["codigo"];
				$form_categoria			= $row["categoria"];
				$form_galeria			= $row["galeria"];
				$form_titulo 			= $row["titulo"];
				$form_link 				= " value='" . $row["link"] . "'";
				$form_texto 			= $row["texto"];
				$form_status 			= $row["status"];
				$form_capa 				= ($row["capa"] != "" ? SITE_MAIN_IMG . $row["capa"] : "");
			}
		} else {
			$core->flashMessage('error', 'Página não encontrada', 'pag-list.php');
		}
	}

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";
} else {
	$core->flashMessage('error', 'Acesso inválido', 'pag-list.php');
}
?>

<form id="fpag" name="fpag" action="<?php echo $form_action; ?>" method="post">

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
						<label>Nome da Página</label>
						<?php echo "<h2 class=page-title>" . $form_titulo . "</h2>"; ?>
					</div>

					<div class="position-relative form-group">
						<label for="link">Link</label>
						<div class="input-group">
							<input class="form-control" type="text" name="link" id="link" maxlength="255" <?php echo $form_link; ?>>
							<div class="input-group-append">
								<a data-toggle="modal" href="#" data-target="#fileModal" class="btn btn-secondary icon-lg"><i class="fas fa-file-import"></i></a>
							</div>
						</div>
					</div>

					<div class="position-relative form-group">
						<label for="galeria">Galeria</label>
						<select class="form-control" name="galeria" id="galeria">
							<option value='0'>Escolha uma galeria</option>
							<?php
							$galerias = $conn->listGaleriasNome();
							foreach ($galerias as $galeria) {
								$selected = ($galeria["id"] == $form_galeria) ? 'selected' : '';
								echo "<option value='{$galeria["id"]}' $selected>{$galeria["titulo"]}</option>";
							}
							?>
						</select>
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

					<div class="position-relative form-group">
						<label for="status">Status</label>
						<select class="form-control" name="status" id="status" required>
							<?php
							$status_list = $conn->listPaginaStatus();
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
				</div>
				<div class="card-footer">
					<?php
					echo $form_btn;
					?>
				</div>
			</div>
		</div>
	</div>

</form>