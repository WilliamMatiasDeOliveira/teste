<?php

    require_once '../authenticate.php';
    $active_module = 6;
	$core->checkModulePermission($active_module, $user_id);
    
    require_once 'conve-class.php';
    
    $conn = New Convenio($connection);

    $result = $conn->listConveniosCat();

    echo json_encode($result);

?>