<?php
require_once '../../configs.php';
include_once 'sc-core/sc-mods/no-cache.php';

if (!file_exists(__DIR__ . "/core/config.php")) {
    header("location:error.php");
    die();
}

require_once(__DIR__ . "/core/config.php");

// Verifica se a conexão está disponível
if (!isset($connectionAuth) || !($connectionAuth instanceof PDO)) {
    die("Erro: Conexão com o banco de dados não disponível");
}

require_once __DIR__ . "/core/auth/EmpresaAuth.php";

$auth = new SindicatoAuth\EmpresaAuth($connectionAuth);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = [];
    $cnpj = trim($_POST['log_cnpj'] ?? '');
    $senha = trim($_POST['log_passwd'] ?? '');

    // Validações básicas
    if (empty($cnpj)) {
        $error['cnpj'] = 'CNPJ obrigatório';
    } elseif (strlen(preg_replace('/[^0-9]/', '', $cnpj)) !== 14) {
        $error['cnpj'] = 'CNPJ inválido (14 dígitos)';
    }

    if (empty($senha)) {
        $error['passwd'] = 'Senha obrigatória';
    }

    // Só tenta login se não houver erros de validação
    if (empty($error)) {
        $result = $auth->login($cnpj, $senha);
        if ($result['error']) {
            $error['login'] = $result['message'];
        }
    }

    // Tratamento de erros
    if (!empty($error)) {
        $_SESSION['message'] = $error;
        header("Location:" . $base_url . 'login');
        exit();
    }

    // Sucesso - redireciona para área logada
    header("Location:" . $base_url . 'acordos');
    exit();
}