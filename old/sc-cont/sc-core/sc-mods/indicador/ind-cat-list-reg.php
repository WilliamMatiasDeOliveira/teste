<?php

    require_once '../authenticate.php';
    $active_module = 11;
	$core->checkModulePermission($active_module, $user_id);
	    
    require_once 'ind-class.php';
    
    $conn = New Indicador($connection);

    $result = $conn->listIndicadorCat();

    echo json_encode($result);

?>