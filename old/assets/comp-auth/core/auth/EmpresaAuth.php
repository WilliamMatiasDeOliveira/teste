<?php

namespace SindicatoAuth;

class EmpresaAuth
{
    private $conn;
    private $config;

    public function __construct(\PDO $connectionAuth, array $config = [])
    {
        $this->conn = $connectionAuth;
        $this->config = array_merge([
            'tabela' => 'empresas',
            'campo_cnpj' => 'CNPJ',
            'campo_senha' => 'senha',
            'campo_ativo' => 'ativo',
            'valor_ativo' => 'S',
            'campo_id' => 'CODIGO',
            'campo_razao' => 'RAZAO',
            'nome_sessao' => 'empresa_auth',
            'cookie_nome' => 'empresa_session',
            'cookie_expiracao' => 1800 //30min
        ], $config);
    }

    public function login($cnpj, $senha)
    {
        $cnpj_limpo = $this->limparCNPJ($cnpj);

        if (!$this->validarCNPJ($cnpj_limpo)) {
            return $this->respostaErro('CNPJ inválido');
        }

        try {
            $stmt = $this->conn->prepare(
                "SELECT {$this->config['campo_id']}, 
                        {$this->config['campo_razao']}, 
                        {$this->config['campo_senha']}
                FROM {$this->config['tabela']}
                WHERE REPLACE(REPLACE(REPLACE({$this->config['campo_cnpj']}, '.', ''), '/', ''), '-', '') = :cnpj
                AND {$this->config['campo_ativo']} = :ativo"
            );

            $stmt->execute([
                ':cnpj' => $cnpj_limpo,
                ':ativo' => $this->config['valor_ativo']
            ]);

            $empresa = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$empresa) {
                return $this->respostaErro('CNPJ não encontrado ou conta inativa');
            }

            if ($empresa[$this->config['campo_senha']] !== $senha) {
                return $this->respostaErro('Senha incorreta');
            }

            $this->criarSessao($empresa);

            return [
                'error' => false,
                'message' => 'Login realizado com sucesso',
                'empresa' => [
                    'id' => $empresa[$this->config['campo_id']],
                    'razao' => $empresa[$this->config['campo_razao']]
                ]
            ];
        } catch (\PDOException $e) {
            return $this->respostaErro('Erro no sistema: ' . $e->getMessage());
        }
    }

    public function isLogged()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION[$this->config['nome_sessao']])) {
            return false;
        }

        $sessao = $_SESSION[$this->config['nome_sessao']];

        // Verifica tempo de expiração (se existir)
        if (
            isset($sessao['last_activity']) &&
            (time() - $sessao['last_activity'] > $this->config['cookie_expiracao'])
        ) {
            $this->logout();
            return false;
        }

        return true;
    }

    public function getCurrentUser()
    {
        if (!$this->isLogged()) {
            return null;
        }

        return $_SESSION[$this->config['nome_sessao']];
    }

    public function logout()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        unset($_SESSION[$this->config['nome_sessao']]);

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                $this->config['cookie_nome'],
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
    }

    private function limparCNPJ($cnpj)
    {
        return preg_replace('/[^0-9]/', '', $cnpj);
    }

    private function validarCNPJ($cnpj)
    {
        return strlen($cnpj) === 14;
    }

    private function criarSessao($empresa)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION[$this->config['nome_sessao']] = [
            'id' => $empresa[$this->config['campo_id']],
            'razao' => $empresa[$this->config['campo_razao']],
            'logged_in' => true,
            'last_activity' => time()
        ];

        setcookie(
            $this->config['cookie_nome'],
            session_id(),
            time() + $this->config['cookie_expiracao'],
            "/",
            "",
            false,
            true
        );
    }

    private function respostaErro($mensagem)
    {
        return [
            'error' => true,
            'message' => $mensagem
        ];
    }
}
