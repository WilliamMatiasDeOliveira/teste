<?php
    require_once '../authenticate.php';
    $active_module = 5;
    $core->checkModulePermission($active_module, $user_id);

	require_once 'gal-class.php';
	$conn = New Galeria($connection);

	$foto = $core->checkId($_POST["foto"]);
	$galeria = $core->checkId($_POST["galeria"]);
	$legenda = $_POST["legenda"];

	if ($foto === false || $galeria === false) {
		echo "<script>alert('Imagem / Galeria não encontrada');</script>";
	} else {
		$conn_fields = array(
			array(
				'foto', 'Foto', $foto, 1, 'int' 
			), 
			array(
				'galeria', 'Galeria', $galeria, 1, 'int' 
			), 
			array(
				'legenda', 'Legenda', $legenda, 1, 'string' 
			)
		);
		
		$check_empty = $core->checkEmptyInput($conn_fields);

		if ($check_empty === true) {
			$legenda = "";

			$clean_input = $core->cleanInput($conn_fields, $purifier);	

			if (is_array($clean_input)) {
				
				$edit = $conn->editPhotoCaption($clean_input);

				if ($edit === true) {
					// echo "<script>alert('Ok');</script>";
				} else {
					if ($edit == "error") {					
						echo "<script>alert('Erro ao editar informações');</script>";		
					} elseif ($edit == "notfound") {
						echo "<script>alert('Essa galeria não foi encontrada');</script>";		
					} else {
						echo "<script>alert('Ocorreu algum erro');</script>";		
					}
				}
			}
		} else {
			echo "<script>alert('A legenda está vazia');</script>";
		}			
	}
 ?>
