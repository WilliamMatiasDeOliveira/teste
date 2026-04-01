<?php 
	
	// if (!ob_start("ob_gzhandler")) ob_start();
    
    // if (!file_exists( __DIR__ . "/sc-core/config.php" )) {
	//     header("location:error.php");
	//     die();
    // } else {
    //     require_once ( __DIR__ . "/sc-core/config.php" ); 
    //     if (isset($conError) && $conError == 1) {
    //     	header("location:error.php");
    //     	die();
    //     }
        
    //     require_once ( __DIR__ . "/sc-core/login.php" ); 
        
    //     $verify_login = new HandleLogin($connection);        
    //     $autenticado = $verify_login->autenthicateUser();

    //     if ($autenticado === true) {
	// 		$verify_login->logoutUser();			
    //     	$verify_login->destroySession();
	// 	} else {
	// 		session_start();
	// 		if (isset($_SESSION["message"])) {
	// 			if (isset($_SESSION["message"]["login"])) {
	// 				$loginError = $_SESSION["message"]["login"];
	// 			}
	// 			if (isset($_SESSION["message"]["email"])) {
	// 				$emailError = $_SESSION["message"]["email"];
	// 			}
	// 			if (isset($_SESSION["message"]["passwd"])) {
	// 				$passwordError = $_SESSION["message"]["passwd"];
	// 			}
	// 		}
	// 		$_SESSION = array();
	// 		session_destroy();
	// 	}
    // }

    // include_once 'sc-core/sc-mods/no-cache.php';
?>
		
	<!DOCTYPE html>
	<html lang="pt-br">
	    <head>
	        <meta charset="utf-8">
	        <meta name="viewport" content="width=device-width, initial-scale=1.0">
	        <title><?php echo SYS_NAME; ?> | Login</title>
			<style>
				.login {
				    font-family: Arial, Helvetica, sans-serif;
				    border: 1px solid #CCC;
				    width: 90%;
				    max-width: 320px;
				    padding: 20px;
				    margin: 0;
				    position: absolute;
				    top: 50%;
				    left: 50%;
				    transform: translate(-50%, -50%);
				    box-sizing: border-box;
				}
				.login .logo {
					border: 1px solid #CCC;
					text-align: center;
				}
				.login .logo img {
					max-width: 290px;
					max-height: 100px;
					/* padding: 10px 10px 7px 10px; */
					width: 100%;
					overflow: hidden;
					object-fit: contain;
				}
				.login label {
				    color: #777;
				    display: block;
				    margin-top: 15px;
				    margin-bottom: 5px;
				}
				.login input {
				    font-size: 16px;
				    display: block;
				    width: 100%;
				    box-sizing: border-box;
				    padding: 10px 5px;
				    border: 1px solid #999999;
				}
				.login .error {
					display: block;
					color: red;
					margin-top: 5px;
					font-size: 13px;
				}
				.login .botao {
				    color: #FFF;
				    font-weight: bold;
				    background-color: #333;
				    border-color: #333;
				    margin: 30px auto 0 auto;
				    cursor: pointer;
				}
				.login .log-error {
				    color: #FFF;
				    font-weight: bold;
				    background-color: red;
				    padding: 10px;
				    font-size: 14px;
				    text-align: center;
				}							
			</style>
		</head>

		<body>
			<div class="login">
				<form name="log_form" id="log_form" method="post" action="<?php echo htmlspecialchars("logon.php");?>" autocomplete="off">
					<div class="logo"><img src="<?php echo SITE_LOGO; ?>" alt="Logotipo"></div>

					<?php if (isset($loginError)) echo "<div class=log-error>" . $loginError . "</div>" ?>

					<label for="log_mail">E-mail</label>
					<input type="email" name="log_mail" id="log_mail" maxlength="100" required>
					<span class="error"><?php if (isset($emailError)) echo $emailError ?></span>

					<label for="log_passwd">Senha</label>
					<input type="password" name="log_passwd" id="log_passwd" maxlength="20" required>
					<span class="error"><?php if (isset($passwordError)) echo $passwordError ?></span>
					
					<input type="submit" class="botao" name="log_btn" id="log_btn" value="Logar">					
				</form>
			</div>
		</body>
	</html>

<script>

	var myForm = document.getElementById("log_form");
	myForm.reset();

	myForm.onsubmit = function(e) {
		var myFormError = 0;
		var myFormUser = document.getElementById("log_mail");
		var myFormPass = document.getElementById("log_passwd");

		if (myFormUser.value == "") {
			myFormError = 1;
			alert('Por favor digite o e-mail');
		}
		if (myFormPass.value == "") {
			myFormError = 1
			alert('Por favor digite a senha');
		}
		if (myFormError == 1) {
			e.preventDefault();
		}
	}

</script>