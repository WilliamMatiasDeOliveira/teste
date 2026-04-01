<?php
require_once __DIR__ . '/../../configs.php';
require_once $base_properties . 'global_properties.php';
require_once $base_properties . 'empresa_properties.php';

if (!ob_start("ob_gzhandler")) ob_start();

// Inicia a sessão no início do arquivo
session_start();

if (!file_exists(__DIR__ . "/core/config.php")) {
	header("location:error.php");
	die();
} else {
	require_once(__DIR__ . "/core/config.php");
	if (isset($conError) && $conError == 1) {
		header("location:error.php");
		die();
	}
}

require_once(__DIR__ . "/core/auth/EmpresaAuth.php");

// Verifica se há mensagens de erro da tentativa de login
$loginError = $cnpjError = $passwordError = '';
if (isset($_SESSION['message'])) {
	if (isset($_SESSION['message']['login'])) {
		$loginError = $_SESSION['message']['login'];
	}
	if (isset($_SESSION['message']['cnpj'])) {
		$cnpjError = $_SESSION['message']['cnpj'];
	}
	if (isset($_SESSION['message']['passwd'])) {
		$passwordError = $_SESSION['message']['passwd'];
	}
	// Limpa as mensagens após exibi-las
	unset($_SESSION['message']);
}

// Verifica se já está logado (redireciona se estiver)
$auth = new SindicatoAuth\EmpresaAuth($connectionAuth);
if ($auth->isLogged()) {
	header("Location:" . $base_url . 'acordos');
	exit();
}

include_once 'core/mods/no-cache.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo htmlspecialchars($empresa['nome']); ?> | Login</title>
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
			padding: 10px 10px 7px 10px;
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
	<link rel="shortcut icon" href="<?= $base_assets_url ?>img/icons/favicon.png" />
</head>

<body>
	<div class="login">
		<form name="log_form" id="log_form" method="post" action="<?php echo htmlspecialchars($auth_url . "logon.php"); ?>" autocomplete="off">
			<div class="logo"><img src="<?php echo htmlspecialchars($empresa['logoEmail']); ?>" alt="Logotipo"></div>

			<?php if (!empty($loginError)) echo "<div class='log-error'>" . htmlspecialchars($loginError) . "</div>" ?>

			<label for="log_cnpj">CNPJ</label>
			<input type="text" name="log_cnpj" id="log_cnpj" maxlength="18" required placeholder="00.000.000/0000-00">
			<span class="error"><?php if (!empty($cnpjError)) echo htmlspecialchars($cnpjError) ?></span>

			<label for="log_passwd">Senha</label>
			<input type="password" name="log_passwd" id="log_passwd" maxlength="20" required>
			<span class="error"><?php if (!empty($passwordError)) echo htmlspecialchars($passwordError) ?></span>

			<input type="submit" class="botao" name="log_btn" id="log_btn" value="Logar">
		</form>
	</div>

	<script>
		var myForm = document.getElementById("log_form");
		myForm.reset();

		myForm.onsubmit = function(e) {
			var myFormError = 0;
			var myFormUser = document.getElementById("log_cnpj");
			var myFormPass = document.getElementById("log_passwd");

			if (myFormUser.value.trim() === "") {
				myFormError = 1;
				alert('Por favor digite o CNPJ');
			}
			if (myFormPass.value.trim() === "") {
				myFormError = 1;
				alert('Por favor digite a senha');
			}
			if (myFormError === 1) {
				e.preventDefault();
			}
		}
	</script>
</body>

</html>