<?php 
	require_once '../authenticate.php';
    $active_module = 1;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'post-class.php';
	$conn = New Post($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
		$usuario = $core->userId();
		$get_id = $_GET["id"];
		
		$check_id = $core->checkId($get_id);

		if ($check_id !== false) {
			$del = $conn->delPost($get_id, $usuario);

			if ($del === true) {
				$core->flashMessage('success', 'Post excluído com sucesso', 'post-list.php');		
			} else {
				if ($del == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'post-list.php');		
				} elseif ($del == "notfound") {
					$core->flashMessage('error', 'Esse post não foi encontrado', 'post-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'post-list.php');		
				}
			}
		} else {
			$core->flashMessage('error', 'O post não foi encontrado', 'post-list.php');			
		}		
	} else {
		$core->flashMessage('error', 'Acesso inválido', 'post-list.php');		
	}

?>