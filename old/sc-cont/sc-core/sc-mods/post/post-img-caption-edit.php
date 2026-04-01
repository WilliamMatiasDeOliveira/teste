<?php
    require_once '../authenticate.php';
    $active_module = 1;
    $core->checkModulePermission($active_module, $user_id);

	require_once 'post-class.php';
	$conn = New Post($connection);

	$foto = $core->checkId($_POST["foto"]);
	$post = $core->checkId($_POST["post_id"]);
	$legenda = $_POST["legenda"];

	echo "<script>console.log('".$_POST["foto"]."');</script>";


	if ($foto === false || $post === false) {
		echo "<script>alert('Imagem / Post não encontrado');</script>";
	} else {
		$conn_fields = array(
			array(
				'foto', 'Foto', $foto, 1, 'int' 
			), 
			array(
				'post', 'Post', $post, 1, 'int' 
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
					// echo "<script>console.log('Ok');</script>";
				} else {
					if ($edit == "error") {					
						echo "<script>alert('Erro ao editar informações');</script>";		
					} elseif ($edit == "notfound") {
						echo "<script>alert('Esse post não foi encontrado');</script>";		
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
