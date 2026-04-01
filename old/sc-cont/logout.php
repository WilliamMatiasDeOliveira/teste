<?php 
	
	if (!ob_start("ob_gzhandler")) ob_start();
    
    if (!file_exists( __DIR__ . "/sc-core/config.php" )) {
	    header("location:error.php");
	    die();
    } else {
        require_once ( __DIR__ . "/sc-core/config.php" ); 
        if (isset($conError) && $conError == 1) {
        	header("location:error.php");
        	die();
        }
        
        require_once ( __DIR__ . "/sc-core/login.php" ); 
        
        $verify_login = new HandleLogin($connection);        
        $autenticado = $verify_login->autenthicateUser();

        if ($autenticado === true) {
			$verify_login->logoutUser();			
        	$verify_login->destroySession();
		}

		header("location:index.php");
	    die();
    }

?>
