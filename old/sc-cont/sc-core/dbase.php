<?php
	$host 	 = '189.50.110.46';
	$db   	 = 'testes_consir_com_br_5';
	$user 	 = 'consirteste5';
	$pass 	 = 'default5';
	$charset = 'utf8';

	$dsn = "mysql:host=$host;port=3306;dbname=$db;charset=$charset";

	$options = [
	    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
	    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	    PDO::ATTR_EMULATE_PREPARES   => false,
	];
	try {
		$connection = new PDO($dsn, $user, $pass, $options);
	} catch (\PDOException $e) {
		// Log do erro em produção
		error_log("Erro de conexão PDO: " . $e->getMessage());
	}
	
	// Garanta que $connection está disponível globalmente se necessário
	if (!isset($connection) || !($connection instanceof PDO)) {
		die("Falha crítica na inicialização do banco de dados");
	}
?>