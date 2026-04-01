<?php

    require_once '../authenticate.php';
    $active_module = 14;
	$core->checkModulePermission($active_module, $user_id);

    require_once 'fili-class.php';
    
    $conn = New Filiado($connection);

    $result = $conn->listFiliados();

    echo json_encode($result);

?>