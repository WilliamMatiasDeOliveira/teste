<?php

    require_once '../authenticate.php';
    $active_module = 1;
	$core->checkModulePermission($active_module, $user_id);
    
    require_once 'post-class.php';
    
    $conn = New Post($connection);

    $result = $conn->listPosts($user_id);

    echo json_encode($result);

?>