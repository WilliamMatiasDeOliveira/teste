<?php
require_once("sc-cont/sc-core/dbase.php");
require_once("content-functions.php");
require_once("content-class.php");
include_once("configs.php");

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

ini_set('log_errors', 1);

// Diretório de logs
$logDir = rtrim($base, '/') . '/logs/';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// Nome do arquivo = nome da página + data
$pageName = basename($_SERVER['SCRIPT_NAME'], '.php');
$logFile  = sprintf('%s%s_%s.log', $logDir, $pageName, date('Y-m-d'));

// Define o arquivo de log
ini_set('error_log', $logFile);

// ====== LIMPEZA AUTOMÁTICA DE LOGS ANTIGOS ======
// Apaga logs com mais de X dias (ex: 15 dias)
$maxDays = 15;
$files = glob($logDir . '*.log');
$now = time();

foreach ($files as $file) {
    if (is_file($file)) {
        $fileAgeDays = ($now - filemtime($file)) / 86400;
        if ($fileAgeDays > $maxDays) {
            @unlink($file);
        }
    }
}

// Verificação rigorosa da conexão
if (!isset($connection) || !($connection instanceof PDO)) {
    die("Erro: Conexão com o banco de dados não inicializada corretamente");
}

// Teste adicional da conexão
try {
    $connection->query("SELECT 1");
} catch (PDOException $e) {
    die("Erro: Conexão com o banco de dados está inativa");
}

$conn = new Content($connection);
$pdo = $connection;
