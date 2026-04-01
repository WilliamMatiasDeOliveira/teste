<?php 
	require_once '../authenticate.php';
    $active_module = 9;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'vid-class.php';
	$conn = New Video($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delVideo($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Vídeo excluído com sucesso', 'vid-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'vid-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse vídeo não foi encontrado', 'vid-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'vid-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'O vídeo não foi encontrado', 'vid-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'vid-list.php');		
	}

?>