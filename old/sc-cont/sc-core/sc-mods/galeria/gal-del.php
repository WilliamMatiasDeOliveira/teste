<?php 
	require_once '../authenticate.php';
    $active_module = 5;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'gal-class.php';
	$conn = New Galeria($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delGaleria($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Galeria excluída com sucesso', 'gal-list.php');		
			} else {
				if ($del == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'gal-list.php');		
				} elseif ($del == "notfound") {
					$core->flashMessage('error', 'Esse post não foi encontrado', 'gal-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'gal-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'A galeria não foi encontrada', 'gal-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'gal-list.php');		
	}

?>