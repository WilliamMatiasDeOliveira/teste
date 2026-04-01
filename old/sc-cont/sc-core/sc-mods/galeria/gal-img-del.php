<?php 
	require_once '../authenticate.php';
    $active_module = 5;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'gal-class.php';
	$conn = New Galeria($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		$foto = $_GET["img"];
		$galeria = $_GET["gal"];
		
		$check_foto = $core->checkId($foto);
		$check_galeria = $core->checkId($galeria);

		if ($check_foto !== false && $check_galeria !== false) {
			$del = $conn->delPhoto($foto, $galeria);

			if ($del === true) {
				$core->flashMessage('success', 'Galeria excluída com sucesso', 'gal-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'gal-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse post não foi encontrado', 'gal-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'gal-list.php');		
				}
			}
		} else {
			// $core->flashMessage('error', 'A galeria não foi encontrada', 'gal-list.php');			
		}		
	} else {
		// $core->flashMessage('error', 'Acesso inválido', 'gal-list.php');		
	}

?>