<?php

    require_once '../authenticate.php';
    $active_module = 2;
	$core->checkModulePermission($active_module, $user_id);
    
    require_once 'pop-class.php';
    
    $conn = New Popup($connection);

    $result = $conn->listPopups();

    echo json_encode($result);

?>