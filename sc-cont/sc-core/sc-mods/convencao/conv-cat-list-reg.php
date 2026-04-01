<?php

    require_once '../authenticate.php';
    $active_module = 4;
	$core->checkModulePermission($active_module, $user_id);
	    
    require_once 'conv-class.php';
    
    $conn = New Convencao($connection);

    $result = $conn->listConvencaoCat();

    echo json_encode($result);

?>