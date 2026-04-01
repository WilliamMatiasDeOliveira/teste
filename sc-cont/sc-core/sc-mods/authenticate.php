<?php
	if (!ob_start("ob_gzhandler")) ob_start();

	if (session_status() == PHP_SESSION_NONE) session_start();

   	if (!file_exists("../../config.php")) {
	    header("location:error.php");
	    die();
    } else {
        require_once  '../../config.php'; 
        if (isset($conError) && $conError == 1) {
        	header("location:../../../error.php");
        	die();
        }        
        require_once  '../../login.php'; 
        
        $verify_login = new HandleLogin($connection);        
        $autenticado = $verify_login->autenthicateUser();

        if ($autenticado == 1) {
			if (isset($_SESSION["message"])) {
				$_SESSION["message"] = array();
			}
		} else {
        	$verify_login->destroySession();        
			header("location:../../../");
			die();
		}

		include_once 'no-cache.php';

		require_once 'classes.php';
		$core = New Core($connection);
		$user_id = $core->userId(); 
	}
?>