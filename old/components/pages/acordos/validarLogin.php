<?php
session_start();
require_once '../../../configs.php';
require_once $auth_comp . 'core/config.php';
require_once $auth_comp . 'core/auth/EmpresaAuth.php';

// Cria instância do sistema de autenticação
$auth = new SindicatoAuth\EmpresaAuth($connectionAuth);

// Verifica se o usuário está logado
if (!$auth->isLogged()) {
    header("Location: " . $base_url . "login");
    exit();
}
?>