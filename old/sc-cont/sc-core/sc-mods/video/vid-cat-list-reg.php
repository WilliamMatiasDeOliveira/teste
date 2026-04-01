<?php

    require_once '../authenticate.php';
    $active_module = 9;
	$core->checkModulePermission($active_module, $user_id);
	    
    require_once 'vid-class.php';
    
    $conn = New Video($connection);

    $result = $conn->listVideoCat();

    echo json_encode($result);

?>