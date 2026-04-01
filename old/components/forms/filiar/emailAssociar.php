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


function sendEmail($nomeCliente, $emailCliente, $trabalhoCliente, $camposFormulario = [])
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

        // Funções auxiliares dentro da função principal (com prefixo para evitar conflito)
        function emailFormatarCampo($valor)
        {
            if (empty($valor) || trim($valor) === '') {
                return '<span style="color: #999; font-style: italic;">Não Declarado</span>';
            }
            return htmlspecialchars($valor);
        }

        // Formatar datas
        function emailFormatarDataBR($data)
        {
            if (empty($data) || $data === '0000-00-00') {
                return 'Não Declarado';
            }
            $dataObj = DateTime::createFromFormat('Y-m-d', $data);
            return $dataObj ? $dataObj->format('d/m/Y') : 'Não Declarado';
        }

        // Formatar telefone
        function emailFormatarTelefone($telefone)
        {
            if (empty($telefone)) {
                return 'Não Declarado';
            }
            $telefone = preg_replace('/[^0-9]/', '', $telefone);
            if (strlen($telefone) === 11) {
                return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 5) . '-' . substr($telefone, 7);
            } elseif (strlen($telefone) === 10) {
                return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 4) . '-' . substr($telefone, 6);
            }
            return $telefone;
        }

        // Formatar CPF
        function emailFormatarCPF($cpf)
        {
            if (empty($cpf)) {
                return 'Não Declarado';
            }
            $cpf = preg_replace('/[^0-9]/', '', $cpf);
            if (strlen($cpf) === 11) {
                return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9);
            }
            return $cpf;
        }

        // Formatar CEP
        function emailFormatarCEP($cep)
        {
            if (empty($cep)) {
                return 'Não Declarado';
            }
            $cep = preg_replace('/[^0-9]/', '', $cep);
            if (strlen($cep) === 8) {
                return substr($cep, 0, 5) . '-' . substr($cep, 5);
            }
            return $cep;
        }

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
            <p style='font-size: 16px; color: #555;'>Seus dados cadastrais foram <strong>incluídos com sucesso</strong> na <strong>" . $empresa['nome'] . "</strong>.</p>
            <p style='font-size: 16px; color: #555;'>Abaixo estão os dados que foram registrados:</p>
            
            <div style='background-color: #fff; border: 1px solid #ddd; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                <h3 style='color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Dados Pessoais</h3>
                <p><strong>Nome:</strong> " . emailformatarCampo($nomeCliente) . "</p>
                <p><strong>Data de Nascimento:</strong> " . emailformatarDataBR($camposFormulario['nascimento'] ?? '') . "</p>
                <p><strong>CPF:</strong> " . emailformatarCPF($camposFormulario['cpf'] ?? '') . "</p>
                <p><strong>E-mail:</strong> " . emailformatarCampo($emailCliente) . "</p>
                <p><strong>Telefone Celular:</strong> " . emailformatarTelefone($camposFormulario['tel_celular'] ?? '') . "</p>
            </div>
            
            <div style='background-color: #fff; border: 1px solid #ddd; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                <h3 style='color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Endereço</h3>
                <p><strong>CEP:</strong> " . emailformatarCEP($camposFormulario['cep'] ?? '') . "</p>
                <p><strong>Endereço:</strong> " . emailformatarCampo($camposFormulario['rua'] ?? '') . "</p>
                <p><strong>Número:</strong> " . emailformatarCampo($camposFormulario['numero'] ?? '') . "</p>
                <p><strong>Complemento:</strong> " . emailformatarCampo($camposFormulario['complemento'] ?? '') . "</p>
                <p><strong>Bairro:</strong> " . emailformatarCampo($camposFormulario['bairro'] ?? '') . "</p>
                <p><strong>Cidade:</strong> " . emailformatarCampo($camposFormulario['cidade'] ?? '') . "</p>
                <p><strong>Estado:</strong> " . emailformatarCampo($camposFormulario['estado'] ?? '') . "</p>
            </div>
            
            <div style='background-color: #fff; border: 1px solid #ddd; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                <h3 style='color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Dados de Emprego</h3>
                <p><strong>Empresa:</strong> " . emailformatarCampo($trabalhoCliente) . "</p>
                <p><strong>Data de Admissão:</strong> " . emailformatarDataBR($camposFormulario['admissao'] ?? '') . "</p>
            </div>
            
            <br>
            <p style='font-size: 14px; color: #777;'>Se você identificou algum dado incorreto, por favor entre em contato conosco.</p>
            <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>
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
            <h2 style='color: #333;'>Cadastro de Associado</h2>
            <p style='font-size: 14px; color: #666;'>Data/Hora: " . date('d/m/Y H:i:s') . "</p>
            
            <div style='background-color: #fff; border: 1px solid #ddd; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                <h3 style='color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Dados Pessoais</h3>
                <p><strong>Nome:</strong> " . emailformatarCampo($nomeCliente) . "</p>
                <p><strong>Data de Nascimento:</strong> " . emailformatarDataBR($camposFormulario['nascimento'] ?? '') . "</p>
                <p><strong>CPF:</strong> " . emailformatarCPF($camposFormulario['cpf'] ?? '') . "</p>
                <p><strong>E-mail:</strong> " . emailformatarCampo($emailCliente) . "</p>
                <p><strong>Telefone Celular:</strong> " . emailformatarTelefone($camposFormulario['tel_celular'] ?? '') . "</p>
            </div>
            
            <div style='background-color: #fff; border: 1px solid #ddd; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                <h3 style='color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Endereço</h3>
                <p><strong>CEP:</strong> " . emailformatarCEP($camposFormulario['cep'] ?? '') . "</p>
                <p><strong>Endereço:</strong> " . emailformatarCampo($camposFormulario['rua'] ?? '') . "</p>
                <p><strong>Número:</strong> " . emailformatarCampo($camposFormulario['numero'] ?? '') . "</p>
                <p><strong>Complemento:</strong> " . emailformatarCampo($camposFormulario['complemento'] ?? '') . "</p>
                <p><strong>Bairro:</strong> " . emailformatarCampo($camposFormulario['bairro'] ?? '') . "</p>
                <p><strong>Cidade:</strong> " . emailformatarCampo($camposFormulario['cidade'] ?? '') . "</p>
                <p><strong>Estado:</strong> " . emailformatarCampo($camposFormulario['estado'] ?? '') . "</p>
            </div>
            
            <div style='background-color: #fff; border: 1px solid #ddd; padding: 15px; margin: 15px 0; border-radius: 5px;'>
                <h3 style='color: #444; border-bottom: 1px solid #eee; padding-bottom: 10px;'>Dados de Emprego</h3>
                <p><strong>Empresa:</strong> " . emailformatarCampo($trabalhoCliente) . "</p>
                <p><strong>Data de Admissão:</strong> " . emailformatarDataBR($camposFormulario['admissao'] ?? '') . "</p>
            </div>
            
            <hr style='border: 0; border-top: 1px solid #ccc; margin: 20px 0;'>
            <p style='font-size: 14px; color: #777;'>Este é um e-mail automático, por favor não responda.</p>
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
