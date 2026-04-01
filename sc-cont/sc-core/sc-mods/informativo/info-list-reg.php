<?php

    require_once '../authenticate.php';
    $active_module = 3;
	$core->checkModulePermission($active_module, $user_id);
    
    require_once 'info-class.php';
    
    $conn = New Informativo($connection);

    $result = $conn->listInformativos();

    echo json_encode($result);

?>