<?php
$conn = new Post($connection);

if ($form_type == "inclusao") {
	$form_action = "post-cat-add.php";

	$form_id				= "";
	$form_nome				= "";
	$form_tipo				= "";
	$form_status 			= "";

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Cadastrar</button>";
	$form_btn_del = "";
} elseif ($form_type == "alteracao") {
	$get_id = $_GET["id"];
	$form_action = "post-cat-edit-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Categoria não encontrada', 'post-cat-list.php');
	} else {
		$result = $conn->listPostCatId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				$form_id		= $row["codigo"];
				$form_nome		= " value='" . $row["nome"] . "'";
				$form_tipo 		= $row["classificacao"];
				$form_status 	= $row["status"];
			}
		} else {
			$core->flashMessage('error', 'Categoria não encontrada', 'post-cat-list.php');
		}
	}

	$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";
} else {
	$core->flashMessage('error', 'Acesso inválido', 'post-cat-list.php');
}
?>

<form id="fpostcat" name="fpostcat" action="<?php echo $form_action; ?>" method="post">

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
						<label for="nome">Nome</label>
						<input type="text" class="form-control form-control-lg" name="nome" id="nome" maxlength="200" <?php echo $form_nome; ?> required>
					</div>

					<div class="position-relative form-group">
						<label for="tipo">Tipo</label>
						<select class="form-control" name="tipo" id="tipo" required>
							<?php
							$type_list = $conn->listPostCatType();
							foreach ($type_list as $type) {
								if ($type["codigo"] == $form_tipo) {
									echo "<option value=" . $type["codigo"] . " selected>" . $type["nome"] . "</option>";
								} else {
									echo "<option value=" . $type["codigo"] . ">" . $type["nome"] . "</option>";
								}
							}
							?>
						</select>
					</div>

					<div class="position-relative form-group">
						<label for="status">Status</label>
						<select class="form-control" name="status" id="status" required>
							<?php
							$status_list = $conn->listPostCatStatus();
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
					echo $form_btn;
					?>
				</div>
			</div>
		</div>
	</div>

</form>