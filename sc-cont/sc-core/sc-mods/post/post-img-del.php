<?php 
	require_once '../authenticate.php';
    $active_module = 1;
	$core->checkModulePermission($active_module, $user_id);
	
	require_once 'post-class.php';
	$conn = New Post($connection);	

	if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		$foto = $_GET["img"];
		$post = $_GET["gal"];
		
		$check_foto = $core->checkId($foto);
		$check_post = $core->checkId($post);

		if ($check_foto !== false && $check_post !== false) {
			$del = $conn->delPhoto($foto, $post);

			if ($del === true) {
				$core->flashMessage('success', 'Post excluído com sucesso', 'post-list.php');		
			} else {
				if ($edit == "error") {
					$core->flashMessage('error', 'Erro ao excluir informações', 'post-list.php');		
				} elseif ($edit == "notfound") {
					$core->flashMessage('error', 'Esse post não foi encontrado', 'post-list.php');		
				} else {
					$core->flashMessage('error', 'Ocorreu algum erro', 'post-list.php');		
				}
			}
		} else {
			// $core->flashMessage('error', 'A post não foi encontrada', 'post-list.php');			
		}		
	} else {
		// $core->flashMessage('error', 'Acesso inválido', 'post-list.php');		
	}

?>