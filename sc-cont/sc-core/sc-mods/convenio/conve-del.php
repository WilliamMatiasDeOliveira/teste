<?php 
	require_once '../authenticate.php';
    $active_module = 6;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'conve-class.php';
	$conn = New Convenio($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delConvenio($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Convênio excluído com sucesso', 'conve-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'conve-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse post não foi encontrado', 'conve-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'conve-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'O convênio não foi encontrado', 'conve-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'conve-list.php');		
	}

?>