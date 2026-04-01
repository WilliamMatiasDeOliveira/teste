<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclui o autoload do PHPMailer
require_once('../../assets/scripts/PHPMailer/src/Exception.php');
require_once('../../assets/scripts/PHPMailer/src/PHPMailer.php');
require_once('../../assets/scripts/PHPMailer/src/SMTP.php');

require_once('../../configs.php');
require_once($base_properties . 'empresa_properties.php');
require_once($base_properties . 'email_properties.php');


function sendEmail($nomeCliente, $emailCliente, $trabalhoCliente)
{
    // Configurações

    global $empresa, $sender;

    // Criar o objeto PHPMailer
    $mail = new PHPMailer(true);

    try {

        //$mail->SMTPDebug = 2; // Mostra informações detalhadas no navegador
        //$mail->Debugoutput = 'html'; // Formata a saída em HTML

        // Configurações do servidor
        $mail->isSMTP();
        $mail->Host       = $sender['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $sender['email'];
        $mail->Password   = $sender['senha'];
        $mail->SMTPSecure = ''; // ou 'ssl' se necessário
        /* $mail->Port       = $smtpPort; */
        $mail->CharSet    = 'UTF-8';

        $mail->SMTPAutoTLS = false; // Desabilitando o TLS automático
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // =============================
        // E-mail para o Cliente
        // =============================
        $mail->setFrom($sender['email'], $empresa['nome']);
        $mail->addAddress($emailCliente, $nomeCliente);
        $mail->addReplyTo($empresa['email'], $empresa['nome']);
        $mail->isHTML(true);
        $mail->Subject = 'Confirmação de Associação - ' . $empresa['nome'];
        $mail->Body = "
        <div style='width: 100%; max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; background-color: #f9f9f9; border: 1px solid #ddd; padding: 20px;'>
            <div style='text-align: center;'>
                <img src='" . $empresa['logoEmail'] . "' alt='Logo' style='max-height: 80px;'>
            </div>
            <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>
            <h2 style='color: #333;'>Olá, {$nomeCliente}!</h2>
            <p style='font-size: 16px; color: #555;'>Obrigado por se associar à <strong>" . $empresa['nome'] . "</strong>.</p>
            <p style='font-size: 16px; color: #555;'>Recebemos seu cadastro com sucesso.</p>
            <br>
            <p style='font-size: 14px; color: #777;'>Atenciosamente,<br><strong>" . $empresa['nome'] . "</strong></p>
        </div>
        ";

        $mail->send(); // Envia o e-mail para o cliente

        // =============================
        // E-mail para a Empresa
        // =============================

        $mail->clearAddresses(); // Limpa os destinatários anteriores
        $mail->addAddress($empresa['email']);
        $mail->Subject = "Novo Associado Registrado";
        $mail->Body = "
        <div style='width: 100%; max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; background-color: #f9f9f9; border: 1px solid #ddd; padding: 20px;'>
            <div style='text-align: center;'>
                <img src='" . $empresa['logoEmail'] . "' alt='Logo' style='max-height: 80px;'>
            </div>
            <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>
            <h2 style='color: #333;'>Novo Associado Registrado</h2>
            <p style='font-size: 16px; color: #555;'><strong>Nome:</strong> {$nomeCliente}</p>
            <p style='font-size: 16px; color: #555;'><strong>E-mail:</strong> {$emailCliente}</p>
            <p style='font-size: 16px; color: #555;'><strong>Empresa:</strong> {$trabalhoCliente}</p>
        </div>
        ";

        $mail->send(); // Envia para a empresa

        return true; // Quando enviar com sucesso
    } catch (Exception $e) {
        // Você pode tratar o erro ou logar
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        return false;
    }
}
