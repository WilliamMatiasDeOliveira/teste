<?php 
	require_once '../authenticate.php';
    $active_module = 1;
	$core->checkModulePermission($active_module, $user_id);
		
	require_once 'post-class.php';
	$conn = New Post($connection);	

	$usuario = $core->userId();
	$post = $core->checkId($_GET["id"]);	
	if ($post === false) {
		$core->flashMessage('error', 'Post não encontrado', 'post-list.php');
	} else {    
		$targetPath = POST_GALLERY . $post . '/';	

		if (!file_exists($targetPath)) {
		    mkdir($targetPath, 0755, true);
		}	
		 
		if (!empty($_FILES)) {
		    $tempFile = $_FILES['file']['tmp_name'];
			$name_file = explode('.', $_FILES["file"]["name"]);
			$extFile = strtolower(end($name_file));
			$arquivo = $post . '_' . md5($tempFile . microtime()) . '.' . $extFile;
		    $targetFile = $targetPath . $arquivo;
		    move_uploaded_file($tempFile,$targetFile);
			$conn->insertPhoto($usuario, $post, $arquivo);
		}
	}
?>
