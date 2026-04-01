<?php

    require_once '../authenticate.php';
    $active_module = 5;
	$core->checkModulePermission($active_module, $user_id);
	    
    require_once 'gal-class.php';
    
    $conn = New Galeria($connection);

    $result = $conn->listGaleriasCat();

    echo json_encode($result);

?>