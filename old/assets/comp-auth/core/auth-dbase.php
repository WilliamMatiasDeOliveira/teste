<?php

	$hostAuth 	 = 'mysqlsind.consir.com.br';
	$dbAuth   	 = 'sindicatos';
	$userAuth 	 = 'bduseradmsgsuser';
	$passAuth 	 = 'sgssenha';
	$charset = 'utf8';

	$dsnAuth = "mysql:host=$hostAuth;port=3306;dbname=$dbAuth;charset=$charset";

	$options = [
	    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
	    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	    PDO::ATTR_EMULATE_PREPARES   => false,
	];
	try {
		$connectionAuth = new PDO($dsnAuth, $userAuth, $passAuth, $options);
	} catch (\PDOException $e) {
		// Log do erro em produção
		error_log("Erro de conexão PDO: " . $e->getMessage());
	}
	
	// Garanta que $connection está disponível globalmente se necessário
	if (!isset($connectionAuth) || !($connectionAuth instanceof PDO)) {
		die("Falha crítica na inicialização do banco de dados");
	}
?>