<?php 
	require_once '../authenticate.php';
    $active_module = 4;
	$core->checkModulePermission($active_module, $user_id);
		
	require_once 'conv-class.php';
	$conn = New Convencao($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delConvencao($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Convenção excluída com sucesso', 'conv-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'conv-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Essa convenção não foi encontrada', 'conv-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'conv-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'A convenção não foi encontrado', 'conv-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'conv-list.php');		
	}

?>