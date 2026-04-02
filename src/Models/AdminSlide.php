<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Connection;
use PDO;

class AdminSlide extends Connection
{
    public function all(): array
    {
        $sql = "SELECT * FROM slides ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $titulo, string $descricao, string $imagem): bool
    {
        $sql = "INSERT INTO slides (titulo, descricao, imagem)
                VALUES (:titulo, :descricao, :imagem)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":titulo", $titulo);
        $stmt->bindValue(":descricao", $descricao);
        $stmt->bindValue(":imagem", $imagem);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM slides WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id", $id);
        return $stmt->execute();
    }
}