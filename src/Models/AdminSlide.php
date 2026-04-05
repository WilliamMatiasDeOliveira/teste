<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Connection;
use PDO;

class AdminSlide extends Connection
{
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

    public function all(): array
    {
        $sql = "SELECT * FROM slides ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function edit($id)
    {
        $sql = "SELECT * FROM slides WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $titulo, $descricao, $imagem = null)
    {
        if ($imagem) {
            $sql = "UPDATE slides 
                SET titulo = ?, descricao = ?, imagem = ?
                WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$titulo, $descricao, $imagem, $id]);
        } else {
            $sql = "UPDATE slides 
                SET titulo = ?, descricao = ?
                WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$titulo, $descricao, $id]);
        }
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM slides WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function contSlides()
    {
        // Busca apenas o número, muito mais rápido
        $sql = "SELECT COUNT(*) FROM slides";
        $stmt = $this->pdo->query($sql);
        return (int) $stmt->fetchColumn();
    }

    public function find(int $id)
    {
        $sql = "SELECT * FROM slides WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
