<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclui o autoload do PHPMailer
require_once('../../../assets/scripts/PHPMailer/src/Exception.php');
require_once('../../../assets/scripts/PHPMailer/src/PHPMailer.php');
require_once('../../../assets/scripts/PHPMailer/src/SMTP.php');

require_once('../../../configs.php');

require_once($base_properties . 'empresa_properties.php');
require_once($base_properties . 'email_properties.php');


function sendEmailContato($nome, $emailCliente, $assunto, $mensagem, $celular = '')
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
        // E-mail para a Empresa
        // =============================

        $mail->setFrom($sender['email'], $empresa['nome']);
        $mail->addAddress($empresa['email'], $empresa['nome']);
        $mail->isHTML(true);
        $mail->Subject = "Novo Contato - " . htmlspecialchars($assunto);

        $mail->Body = "
        <div style='width: 100%; max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);'>
            <div style='text-align: center; margin-bottom: 20px;'>
                <img src='" . htmlspecialchars($empresa['logoEmail'], ENT_QUOTES) . "' alt='Logo' style='max-height: 80px;'>
            </div>
            
            <div style='background-color: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 25px; text-align: center;'>
                <h2 style='color: #2c3e50; margin: 0; font-size: 22px;'>Novo Contato Recebido</h2>
            </div>
            
            <div style='margin-bottom: 20px;'>
                <h3 style='color: #3498db; margin-top: 0; margin-bottom: 15px; font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Detalhes do Contato</h3>
                
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 8px 0; width: 100px; font-weight: bold; color: #34495e;'>Assunto:</td>
                        <td style='padding: 8px 0; color: #555;'>" . htmlspecialchars($assunto, ENT_QUOTES) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; color: #34495e;'>Nome:</td>
                        <td style='padding: 8px 0; color: #555;'>" . htmlspecialchars($nome, ENT_QUOTES) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; color: #34495e;'>E-mail:</td>
                        <td style='padding: 8px 0;'>
                            <a href='mailto:{$emailCliente};' style='color: #2980b9; text-decoration: none;'>{$emailCliente}</a>
                        </td>
                    </tr>
                    " . (!empty($celular) ? "
                    <tr>
                        <td style='padding: 8px 0; font-weight: bold; color: #34495e;'>Telefone:</td>
                        <td style='padding: 8px 0;'>
                            <a href='tel:" . htmlspecialchars($celular, ENT_QUOTES) . "' style='color: #2980b9; text-decoration: none;'>" . htmlspecialchars($celular, ENT_QUOTES) . "</a>
                        </td>
                    </tr>
                    " : "") . "
                </table>
            </div>
            
            <div style='background-color: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 25px;'>
                <h4 style='color: #2c3e50; margin-top: 0; margin-bottom: 10px;'>Mensagem:</h4>
                <div style='background-color: #ffffff; padding: 15px; border: 1px solid #eee; border-radius: 4px;'>
                    <p style='margin: 0; color: #555; line-height: 1.5; white-space: pre-wrap;'>" . nl2br(htmlspecialchars($mensagem, ENT_QUOTES)) . "</p>
                </div>
            </div>
            
            <div style='text-align: center; font-size: 13px; color: #95a5a6; border-top: 1px solid #eee; padding-top: 20px;'>
                <p style='margin: 5px 0;'>Este e-mail foi enviado automaticamente pelo formulário de contato</p>
                <p style='margin: 5px 0;'>" . date('d/m/Y \à\s H:i') . "</p>
            </div>
        </div>
        ";

        return $mail->send(); // Retorna true/false

        /*         echo '<pre>';
        print_r($mail);
        echo '</pre>'; */
    } catch (Exception $e) {
        error_log("Erro PHPMailer: " . $e->getMessage());
        return false;
    }
}
