<?php

    require_once '../authenticate.php';
    $active_module = 15;
	$core->checkModulePermission($active_module, $user_id);

    require_once 'denu-class.php';
    
    $conn = New Denuncia($connection);

    $result = $conn->listDenuncia();

    echo json_encode($result);

?>