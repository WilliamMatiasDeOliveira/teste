<?php
$conn = new Post($connection);

if ($form_type == "inclusao") {
	$form_action = "post-add.php";

	$form_id				= "";
	$form_categoria			= "";
	$form_titulo 			= "";
	$form_chamada 			= "";
	$form_link 				= "";
	$form_texto 			= "";
	$form_data_publicacao 	= " value='" . date("d/m/Y") . "'";
	$form_hora_publicacao 	= "";
	$form_minuto_publicacao = "";
	$form_tipo 				= "";
	$form_status 			= "";
	$form_capa 				= "";
	$form_galeria 			= "";
	$form_tags 				= "";

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Publicar</button>";
	$form_btn_del = "";
} elseif ($form_type == "alteracao") {
	$get_id = $_GET["id"];
	$form_action = "post-edit-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Post não encontrado', 'post-list.php');
	} else {
		$result = $conn->listPostId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				$form_id				= $row["codigo"];
				$form_categoria			= $row["categoria"];
				$form_galeria			= $row["galeria"];
				$form_titulo 			= " value='" . $row["titulo"] . "'";
				$form_chamada 			= " value='" . $row["chamada"] . "'";
				$form_link 				= " value='" . $row["link"] . "'";
				$form_texto 			= $row["texto"];
				$form_data_publicacao 	= " value='" . $row["data_publicacao"] . "'";
				$form_hora_publicacao 	= $row["hora_publicacao"];
				$form_minuto_publicacao = $row["minuto_publicacao"];
				$form_tipo 				= $row["tipo"];
				$form_status 			= $row["status"];
				$form_capa 				= ($row["capa"] != "" ? SITE_MAIN_IMG . $row["capa"] : "");
				$form_tags 				= " value='" . $row["tags"] . "'";
			}
		} else {
			$core->flashMessage('error', 'Post não encontrado', 'post-list.php');
		}
	}

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";
	$form_btn_del = "<a href=\"javascript:alerta_pop('post-del.php?id=" . $form_id . "','ATENÇÃO! VOCÊ REALMENTE DESEJA EXCLUIR ESSE POST? \n\nEssa ação não poderá ser revertida');\" type='submit' name='btn_env' class='btn btn-secondary btn-lg ml-3'><i class='fas fa-trash mr-1'></i> Excluir</a>";
} else {
	$core->flashMessage('error', 'Acesso inválido', 'post-list.php');
}
?>

<form id="fpost" name="fpost" action="<?php echo $form_action; ?>" method="post">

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

					<div class="position-relative form-group">
						<label for="categoria">Categoria</label>
						<select class="form-control" name="categoria" id="categoria" onchange="changeMainAspect(<?php echo SITE_MAIN_IMG_WIDTH; ?>, <?php echo SITE_MAIN_IMG_HEIGHT; ?>, 44, 150, 150)" required>
							<?php
							echo "<option value=''>Escolha uma categoria</option>";
							$categorias = $conn->listPostCategory($user_id);
							foreach ($categorias as $categoria) {
								if ($categoria["permissao"] == 1) {
									if ($categoria["codigo"] == $form_categoria) {
										echo "<option value=" . $categoria["codigo"] . " selected>" . $categoria["nome"] . "</option>";
									} else {
										echo "<option value=" . $categoria["codigo"] . ">" . $categoria["nome"] . "</option>";
									}
								}
							}
							?>
						</select>
					</div>

					<!-- <div class="position-relative form-group">
						<label for="chamada">Chamada</label>
						<input type="text" class="form-control" name="chamada" id="chamada" maxlength="200" <?php echo $form_chamada; ?>>
					</div> -->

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
						<div class="col-xl-6 col-md-12 col-6">
							<div class="position-relative form-group">
								<label for="tipo">Tipo</label>
								<select class="form-control" name="tipo" id="tipo" required>
									<?php
									$tipos = $conn->listPostType();
									foreach ($tipos as $tipo) {
										if ($tipo["codigo"] == $form_tipo) {
											echo "<option value=" . $tipo["codigo"] . " selected>" . $tipo["nome"] . "</option>";
										} else {
											echo "<option value=" . $tipo["codigo"] . ">" . $tipo["nome"] . "</option>";
										}
									}
									?>
								</select>
							</div>
						</div>
						<div class="col-xl-6 col-md-12 col-6">
							<div class="position-relative form-group">
								<label for="status">Status</label>
								<select class="form-control" name="status" id="status" required>
									<?php
									$status_list = $conn->listPostStatus();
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

					<div class="position-relative form-group">
						<div class="tags-header">
							<label class="tags-title">Tags</label>
							<span class="tags-selected-count" id="selectedCount">0 selecionadas</span>
						</div>
						<div class="tags-container">
							<?php
							// Buscar as subcategorias com classificacao = 3
							$subcategories = $conn->listSubcategories();

							// Converter as tags atuais em array para verificação
							$current_tags = array();
							if (!empty($form_tags)) {
								// Remove o 'value=' e as aspas, depois converte para array
								$tags_string = str_replace(["value='", "'"], "", $form_tags);
								$current_tags = explode(',', $tags_string);
								$current_tags = array_map('trim', $current_tags);
							}

							if ($subcategories !== 'error' && count($subcategories) > 0) {
								foreach ($subcategories as $subcat) {
									$checked = in_array($subcat['codigo'], $current_tags) ? 'checked' : '';

									echo "
                <div class='form-check'>
                    <input type='checkbox' class='form-check-input tag-checkbox' name='tags_array[]' value='{$subcat['codigo']}' id='tag_{$subcat['codigo']}' $checked>
                    <label class='form-check-label' for='tag_{$subcat['codigo']}'>{$subcat['nome']}</label>
                </div>
                ";
								}
							} else {
								echo "<p class='text-muted'>Nenhuma subcategoria disponível</p>";
							}
							?>
						</div>
						<input type="hidden" name="tags" id="tags_hidden" <?php echo $form_tags; ?>>
					</div>
					<div class="card-footer">
						<?php
						echo $form_btn . $form_btn_del;
						?>
					</div>
				</div>
			</div>
		</div>
	</div>

</form>