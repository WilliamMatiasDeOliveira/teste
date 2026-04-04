<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Connection
{
    protected PDO $pdo;
    public function __construct()
    {
        $config = require __DIR__ . "/../../config/config_db.php";
        $dsn = "mysql:dbname={$config['db']};host={$config['host']};charset={$config['charset']}";
        $this->pdo = new PDO(
            $dsn,
            $config['user'],
            $config['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
