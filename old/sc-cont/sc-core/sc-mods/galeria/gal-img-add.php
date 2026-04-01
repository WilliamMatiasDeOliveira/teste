<?php 
	require_once '../authenticate.php';
    $active_module = 5;
	$core->checkModulePermission($active_module, $user_id);
		
	require_once 'gal-class.php';
	$conn = New Galeria($connection);	

	$usuario = $core->userId();
	$galeria = $core->checkId($_GET["id"]);	
	if ($galeria === false) {
		$core->flashMessage('error', 'Galeria não encontrada', 'gal-list.php');
	} else {    
		$targetPath = SITE_GALLERY . $galeria . '/';	

		if (!file_exists($targetPath)) {
		    mkdir($targetPath, 0755, true);
		}	
		 
		if (!empty($_FILES)) {
		    $tempFile = $_FILES['file']['tmp_name'];
			$name_file = explode('.', $_FILES["file"]["name"]);
			$extFile = strtolower(end($name_file));

			$extArray = ["jpg", "jpeg", "png", "gif"];

			if (in_array($extFile, $extArray)) {
				$arquivo = $galeria . '_' . md5($tempFile . microtime()) . '.' . $extFile;
			    $targetFile = $targetPath . $arquivo;
			    move_uploaded_file($tempFile,$targetFile);
				$conn->insertPhoto($usuario, $galeria, $arquivo);
			}
		}
	}
?>
