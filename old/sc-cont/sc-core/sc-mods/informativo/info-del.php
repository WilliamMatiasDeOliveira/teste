<?php 
	require_once '../authenticate.php';
    $active_module = 3;
	$core->checkModulePermission($active_module, $user_id);
		
	require_once 'info-class.php';
	$conn = New Informativo($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delInformativo($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Informativo excluído com sucesso', 'info-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'info-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse informativo não foi encontrado', 'info-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'info-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'O informativo não foi encontrado', 'info-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'info-list.php');		
	}

?>