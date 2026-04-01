<?php 
	$conn = New Galeria($connection);	

	if ($form_type == "inclusao") {
		$form_action = "gal-cat-add.php";

		$form_id				= "";
		$form_nome				= "";
		$form_status 			= "";

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Cadastrar</button>";
		$form_btn_del = "";

	} elseif ($form_type == "alteracao") {
		$get_id = $_GET["id"];
		$form_action = "gal-cat-edit-add.php";

		$check_id = $core->checkId($get_id);

		if ($check_id === false) {
			$core->flashMessage('error', 'Categoria não encontrada', 'gal-cat-list.php');
		} else {
			$result = $conn->listGaleriaCatId($check_id);
			if ($result !== 'error') {
				foreach ($result as $row) {
					$form_id		= $row["codigo"];
					$form_nome		= " value='". $row["nome"] ."'";
					$form_status 	= $row["status"];
				}
			} else {
				$core->flashMessage('error', 'Categoria não encontrada', 'gal-cat-list.php');
			}
		}

		$form_btn = "<button type='submit' name='btn_env' class='btn btn-info btn-lg'><i class='fas fa-check mr-1'></i> Atualizar</button>";					
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'gal-cat-list.php');
	}
?>

<form id="finfocat" name="finfocat" action="<?php echo $form_action; ?>" method="post">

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
					<label for="nome">Nome</label>
					<input type="text" class="form-control form-control-lg" name="nome" id="nome" maxlength="200" <?php echo $form_nome; ?> required>
				</div>

				<div class="position-relative form-group">				
					<label for="status">Status</label>
					<select class="form-control" name="status" id="status" required>
						<?php
							$status_list = $conn->listGaleriaCatStatus();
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