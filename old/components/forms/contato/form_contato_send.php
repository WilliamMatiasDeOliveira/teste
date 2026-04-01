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
    $codigo_gerado  = $_POST['captcha'] ?? '';

    if (strtolower($codigo_enviado) !== strtolower($codigo_gerado)) {
        enviarErro('2');
        exit;
    }

    // Sanitização e validação dos dados do formulário
    $nome                   = mb_convert_case(trim($_POST['nome'] ?? ''), MB_CASE_TITLE, "UTF-8");
    $email                  = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

    // Remove tudo que não é número do celular e formata (opcional)
    $celular                = preg_replace('/[^0-9]/', '', $_POST['celular'] ?? '');
    $celular                = !empty($celular) ? $celular : null; // Mantém como null se vazio

    $assunto                = htmlspecialchars(trim($_POST['assunto'] ?? ''), ENT_QUOTES, 'UTF-8');
    $mensagem               = htmlspecialchars(trim($_POST['mensagem'] ?? ''), ENT_QUOTES, 'UTF-8');


    //Validações básicas
    if (empty($nome) || empty($email) || empty($assunto) || empty($mensagem) || !filter_var($email, FILTER_VALIDATE_EMAIL) || (!empty($celular) && strlen($celular) !== 11)) {
        enviarErro('5');
    }

    // Validação de comprimento
    $limites = [
        'nome' => ['min' => 3, 'max' => 50],
        'assunto' => ['min' => 3, 'max' => 30],
        'mensagem' => ['min' => 10, 'max' => 200]
    ];

    foreach ($limites as $campo => $limite) {
        $valor = trim($_POST[$campo] ?? '');
        $tamanho = mb_strlen($valor);
        if ($tamanho < $limite['min'] || $tamanho > $limite['max']) {
            enviarErro(ucfirst($campo) . " deve ter entre {$limite['min']} e {$limite['max']} caracteres.");
        }
    }

    try {
        $sql = "INSERT INTO sc_contatos (
                nome,
				email,
				celular,
				assunto,
				mensagem,
				data_contato
            ) VALUES (
			?, 
			?, 
			?, 
			?, 
			?, 
			NOW()
		)";


        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nome,
            $email,
            $celular,
            $assunto,
            $mensagem,
        ]);

        require_once $base_forms . 'contato/emailContato.php';
        
        $emailEnviado = sendEmailContato($nome, $email, $assunto, $mensagem, $celular);

        // Redirecionamento com operador ternário
        header('Location: ' . $base_components_url . 'messages/message.php?ms=' . ($emailEnviado ? '4' : '3'));
        exit;
    } catch (Exception $e) {
        error_log("Erro no formulário de contato: " . $e->getMessage());
        enviarErro('6');
        exit;
    }
}
