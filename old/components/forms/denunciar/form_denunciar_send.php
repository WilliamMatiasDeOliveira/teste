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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Código de verificação
    $codigo_enviado = $_POST['captcha'] ?? '';
    $codigo_gerado  = $_SESSION['captcha'] ?? '';

    if (strtolower($codigo_enviado) !== strtolower($codigo_gerado)) {
        enviarErro('2');
        exit;
    }

    // Sanitização e validação dos dados do formulário
    $trabalho                = mb_convert_case(trim($_POST['empresa'] ?? ''), MB_CASE_TITLE, "UTF-8");
    $assunto                = htmlspecialchars(trim($_POST['assunto'] ?? ''), ENT_QUOTES, 'UTF-8');
    $denuncia               = htmlspecialchars(trim($_POST['denuncia'] ?? ''), ENT_QUOTES, 'UTF-8');


    //Validações básicas
    if (empty($trabalho) || empty($assunto) || empty($denuncia) ) {
        enviarErro('5');
    }

    // Validação de comprimento
    $limites = [
        'empresa' => ['min' => 3, 'max' => 100],
        'assunto' => ['min' => 3, 'max' => 50],
        'denuncia' => ['min' => 10, 'max' => 1000]
    ];

    foreach ($limites as $campo => $limite) {
        $valor = trim($_POST[$campo] ?? '');
        $tamanho = mb_strlen($valor);
        if ($tamanho < $limite['min'] || $tamanho > $limite['max']) {
            enviarErro(ucfirst($campo) . " deve ter entre {$limite['min']} e {$limite['max']} caracteres.");
        }
    }

    try {
        $sql = "INSERT INTO sc_denuncia (
                empresa,
				assunto,
				denuncia,
				data_denuncia
            ) VALUES (
			?, 
			?, 
			?, 
			NOW()
		)";


        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $trabalho,
            $assunto,
            $denuncia,
        ]);

        require_once $base_forms . 'denunciar/emailDenuncia.php';

        $emailEnviado = sendEmailDenuncia($trabalho, $assunto, $denuncia);

        // Redirecionamento com operador ternário
        header('Location: ' . $base_components_url . 'messages/message.php?ms=' . ($emailEnviado ? '4' : '3'));
        exit;
    } catch (Exception $e) {
        error_log("Erro no formulário de denúncia: " . $e->getMessage());
        enviarErro('6');
        exit;
    }
}
