<?php 
	require_once '../authenticate.php';
    $active_module = 2;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'pop-class.php';
	$conn = New Popup($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delPopup($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Popup excluído com sucesso', 'pop-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'pop-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse popup não foi encontrado', 'pop-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'pop-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'O popup não foi encontrado', 'pop-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'pop-list.php');		
	}

?>