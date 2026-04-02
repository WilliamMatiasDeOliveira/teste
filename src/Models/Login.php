<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Connection;
use PDO;

class Login extends Connection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login(string $email, string $senha)
    {
        // busca tudo do ususario que tem o email digitado
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":email", $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if (password_verify($senha, $user['senha'])) {
            return $user;
        }
        return false;
    }
}
