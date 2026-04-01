<?php

    require_once '../authenticate.php';
    $active_module = 7;
	$core->checkModulePermission($active_module, $user_id);

    require_once 'pag-class.php';
    
    $conn = New Pagina($connection);

    $result = $conn->listPaginas($user_id);

    echo json_encode($result);

?>