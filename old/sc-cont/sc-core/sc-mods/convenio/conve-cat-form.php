<?php
$conn = new Convenio($connection);

if ($form_type == "inclusao") {
	$form_action = "conve-cat-add.php";

	$form_id				= "";
	$form_nome				= "";
	$form_status 			= "";

	$form_btn = buttonAtt('Cadastrar');
	$form_btn_del = "";
} elseif ($form_type == "alteracao") {
	$get_id = $_GET["id"];
	$form_action = "conve-cat-edit-add.php";

	$check_id = $core->checkId($get_id);

	if ($check_id === false) {
		$core->flashMessage('error', 'Categoria não encontrada', 'conve-cat-list.php');
	} else {
		$result = $conn->listConvenioCatId($check_id);
		if ($result !== 'error') {
			foreach ($result as $row) {
				$form_id		= $row["codigo"];
				$form_nome		= " value='" . $row["nome"] . "'";
				$form_status 	= $row["status"];
			}
		} else {
			$core->flashMessage('error', 'Categoria não encontrada', 'conve-cat-list.php');
		}
	}

	$form_btn = buttonAtt();
} else {
	$core->flashMessage('error', 'Acesso inválido', 'conve-cat-list.php');
}
?>

<form id="fconvecat" name="fconvecat" action="<?php echo $form_action; ?>" method="post">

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
						<label for="status">Status</label>
						<select class="form-control" name="status" id="status" required>
							<?php
							$status_list = $conn->listConvenioCatStatus();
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