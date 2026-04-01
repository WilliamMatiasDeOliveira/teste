<?php

	include_once 'sc-core/sc-mods/no-cache.php';

    if (!file_exists( __DIR__ . "/sc-core/config.php" )) {
	    header("location:error.php");
	    die();
    } else {
        require_once( __DIR__ . "/sc-core/config.php" );
        if (isset($conError) && $conError == 1) {
        	header("location:error.php");
        	die();
        }        
        require_once( __DIR__ . "/sc-core/login.php" ); 
        $verify_login = new HandleLogin($connection);

	    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			
			$error 		= array();
			$email 		= '';
			$password	= '';

			if (empty($_POST['log_mail'])) {
				$error["email"] = 'Por favor digite o e-mail';
			} else {
				$email = trim(htmlspecialchars(($_POST['log_mail'])));
				if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
					$error["email"] = 'E-mail inválido';
				}
			}

			if (empty($_POST['log_passwd'])) {
				$error["passwd"] = 'Por favor digite a senha';
			} else {
				$password = trim(htmlspecialchars(($_POST['log_passwd'])));
				if (strlen($password) < 8) {
					$error["passwd"] = 'A senha tem que ter mais de 8 caracteres';
				}
			}

			$result_login = $verify_login->checkLogin($email, $password);

			if ($result_login["error"] == 1) {
				$error["login"] = $result_login["message"];
				session_start();
				$_SESSION["message"] = $error;
				header("location:index.php");
				die();
			} else {
				if (isset($_SESSION["message"])) {
					$_SESSION = array();
					session_destroy();
				}
				header("location:sc-core/sc-mods/home/");
				die();
			}					
	    }
	}
?>