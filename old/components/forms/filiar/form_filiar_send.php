<?php
header('Content-Type: text/html; charset=UTF-8'); // Garante UTF-8 na resposta
mb_internal_encoding("UTF-8");
session_start();
require_once("../../../content-data.php");

function enviarErro($erro)
{
	global $base_components_url;
	header("Location: {$base_components_url}messages/message.php?ms={$erro}");
	exit;
}

// ===============================================================
// TRATAMENTO GLOBAL DE ERROS E EXCEÇÕES
// ===================

// Formatador de logs
function registrarErroGlobal($tipo, $mensagem, $arquivo, $linha)
{
	global $logFile;

	$ip = $_SERVER['REMOTE_ADDR'] ?? 'IP desconhecido';
	$data = date('Y-m-d H:i:s');

	$log = "[$data] [$tipo] $mensagem em $arquivo:$linha | IP: $ip" . PHP_EOL;
	error_log($log, 3, $logFile);
}

// Handler para exceções
set_exception_handler(function ($e) {
	registrarErroGlobal(
		'Exceção',
		$e->getMessage(),
		$e->getFile(),
		$e->getLine()
	);

	enviarErro(999);
	exit;
});

// Handler para erros PHP (warnings, fatal errors, etc.)
set_error_handler(function ($errno, $errstr, $errfile, $errline) {
	registrarErroGlobal(
		'Erro PHP',
		$errstr,
		$errfile,
		$errline
	);

	enviarErro(998);
	exit;
});

if ($_SERVER["REQUEST_METHOD"] === "POST") {

	// Código de verificação
	$codigo_enviado = $_POST['captcha'] ?? '';
	$codigo_gerado  = $_POST['captcha'] ?? '';

	if (strtolower($codigo_enviado) !== strtolower($codigo_gerado)) {
		enviarErro('2');
		exit;
	}

	// Função para formatar datas para o MySQL
	function formatarDataMySQL($data)
	{
		if (empty($data)) return null;

		$dataObj = DateTime::createFromFormat('d/m/Y', $data);
		if ($dataObj === false) {
			$dataObj = DateTime::createFromFormat('Y-m-d', $data);
		}

		return $dataObj ? $dataObj->format('Y-m-d') : null;
	}

	/* helper para reduzir essas validações repetitivas */
	function helper($valor)
	{
		if (!isset($valor)) {
			return null;
		}

		// Remove espaços
		$v = trim($valor);

		// Se está vazio após trim → null
		if ($v === '') {
			return null;
		}

		// Se for array, aplica recursivamente
		if (is_array($v)) {
			return array_map('helper', $v);
		}

		// Garante UTF-8 e aplica escape
		return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
	}

	// Dados pessoais
	$nome           					 = mb_convert_case(trim($_POST["nome"] ?? ''), MB_CASE_TITLE, "UTF-8");
	$nascimento     					 = formatarDataMySQL($_POST["nascimento"]) ?? '';

	$cpf     					 		 = preg_replace('/[^0-9]/', '', $_POST['cpf'] ?? '');
	$tel_celular						 = preg_replace('/[^0-9]/', '', $_POST['tel_celular'] ?? NULL);

	$email          					 = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
	$cep          					 	 = preg_replace('/[^0-9]/', '', $_POST['cep'] ?? '');

	$rua           					     = helper($_POST['rua'] ?? null);
	$numero           					 = helper($_POST["numero"] ?? null);
	$complemento 					     = helper($_POST['complemento'] ?? null);
	$bairro 					 		 = helper($_POST['bairro'] ?? null);
	$cidade 					 		 = helper($_POST['cidade'] ?? null);
	$estado 					 		 = $_POST["estado"] ?? '';


	// Dados de emprego
	$empresa_form         				= helper($_POST['empresa_form'] ?? null);
	$admissao        					= formatarDataMySQL($_POST["admissao"]) ?? '';
	$cep_empresa          				= preg_replace('/[^0-9]/', '', $_POST['cep_empresa'] ?? '');
	$rua_empresa           				= helper($_POST['rua_empresa'] ?? null);
	$cidade_empresa 					= helper($_POST['cidade_empresa'] ?? null);

	/* 	$dependentes = [];
	for ($i = 1; $i <= 3; $i++) {
		$dep_nome = htmlspecialchars(trim($_POST["dep_nome$i"] ?? ''), ENT_QUOTES, 'UTF-8');
		$dep_parentesco = htmlspecialchars(trim($_POST["dep_parentesco$i"] ?? ''), ENT_QUOTES, 'UTF-8');

		$dependentes["dep_nome$i"] = $dep_nome;
		$dependentes["dep_parentesco$i"] = $dep_parentesco;
	} */

	// Validação de campos obrigatórios
	$camposObrigatorios = [
		'nome' => $nome,
		'nascimento' => $nascimento,
		'cpf' => $cpf,
		'email' => $email,
		'cep' => $cep,
		'rua' => $rua,
		'empresa_form' => $empresa_form,
		'admissao' => $admissao,
		'cep_empresa' => $cep_empresa,
	];

	foreach ($camposObrigatorios as $campo => $valor) {
		if (!isset($valor) || $valor === '') {
			error_log("Campo obrigatório faltando: $campo"); // Log para debug
			enviarErro('3');
		}
	}

	// Validações básicas no back-end (apenas para campos obrigatórios)
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		error_log("E-mail inválido: $email");
		enviarErro('5');
		exit;
	}

	if (strlen($cpf) !== 11) {
		error_log("CPF inválido (tamanho): $cpf");
		enviarErro('5');
		exit;
	}

	// Validação de data de nascimento
	if (!empty($nascimento)) {
		$dataNasc = DateTime::createFromFormat('Y-m-d', $nascimento);
		$hoje = new DateTime();
		$idade = $dataNasc->diff($hoje)->y;

		// Valida se é maior de 18 anos
		if ($idade < 18) {
			error_log("Idade mínima não atingida: $idade anos");
			enviarErro(9);
			exit;
		}
	}

	// Verificação de duplicidade no banco
	try {
		$stmt = $pdo->prepare("SELECT id, nome FROM sc_filiados WHERE cpf = :cpf");
		$stmt->execute(['cpf' => $cpf]);
		$filiado_existente = $stmt->fetch(PDO::FETCH_ASSOC);;

		if ($filiado_existente) {
			// CPF não encontrado - erro 10 (usuário não cadastrado)
			enviarErro(7);
			exit;
		}
		$filiado_id = $filiado_existente['id'];
		$filiado_nome = $filiado_existente['nome'];
	} catch (PDOException $e) {
		error_log("Erro ao verificar duplicidade: " . $e->getMessage());
		enviarErro('0');
	}
	try {
		$sql = "INSERT INTO sc_filiados (
            nome, 
			nascimento, 
			cpf, 
			tel_celular, 
			email, 
			cep, 
			endereco, 
            numero, 
			complemento, 
			bairro, 
			cidade, 
			estado, 
			empresa, 
            admissao, 
			cep_empresa, 
			endereco_empresa, 
			cidade_empresa, 
            data_cadastro, 
			data_filiacao
        ) VALUES ( 
            ?, 
			?, 
			?, 
			?, 
			?, 
			?, 
			?, 
			?, 
			?, 
			?, 
			?, 
			?,
			?, 
			?, 
			?, 
			?, 
			?, 
			NOW(), 
			NOW()
        )";

		$stmt = $pdo->prepare($sql);
		$executado = $stmt->execute([
			$nome,
			$nascimento,
			$cpf,
			$tel_celular,
			$email,
			$cep,
			$rua,
			$numero,
			$complemento,
			$bairro,
			$cidade,
			$estado,
			$empresa_form,
			$admissao,
			$cep_empresa,
			$rua_empresa,
			$cidade_empresa
		]);

		// Verifica se foi bem sucedido
		$rowsAffected = $stmt->rowCount();

		if ($executado && $rowsAffected > 0) {
			require_once $base_forms . 'filiar/emailAssociar.php';

			$dadosParaEmail = [
				'nome' => $nome,
				'nascimento' => $nascimento,
				'cpf' => $cpf,
				'tel_celular' => $tel_celular,
				'email' => $email,
				'cep' => $cep,
				'rua' => $rua,
				'numero' => $numero,
				'complemento' => $complemento,
				'bairro' => $bairro,
				'cidade' => $cidade,
				'estado' => $estado,
				'admissao' => $admissao,
				'cep_empresa' => $cep_empresa,
				'endereco_empresa' => $rua_empresa,
				'cidade_empresa' => $cidade_empresa
			];

			$emailEnviado = sendEmail($nome, $email, $empresa_form, $dadosParaEmail);

			// Debug do resultado do envio
			error_log("Resultado do envio de e-mail: " . ($emailEnviado ? 'SUCESSO' : 'FALHA'));

			if ($emailEnviado === true) {
				header('Location: ' . $base_components_url . 'messages/message.php?ms=12');
			} else {
				// Registra no log mas não impede o sucesso do cadastro
				error_log("E-mail não enviado para: $email, Nome: $nome");
				header('Location: ' . $base_components_url . 'messages/message.php?ms=4&email=erro');
			}
		} else {
			error_log("Falha na inserção - Nenhuma linha afetada. ID: $filiado_id, CPF: $cpf");
			enviarErro('0');
		}
		exit;
	} catch (PDOException $e) {
		error_log("Erro no banco de dados: " . $e->getMessage());
		enviarErro(0); // Erro no banco de dados
	} catch (Exception $e) {
		error_log("Erro geral: " . $e->getMessage());
		enviarErro(8); // Erro geral
	}
}
