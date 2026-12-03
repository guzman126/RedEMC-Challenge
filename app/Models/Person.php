<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Person
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(
        string $name,
        string $email,
        ?string $phone
    ): int {
        $sql = 'INSERT INTO persons (name, email, phone)
                VALUES (:name, :email, :phone)';

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(
            ':phone',
            $phone,
            $phone === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }

    public function emailExists(string $email): bool
    {
        $sql = 'SELECT 1 FROM persons
                WHERE email = :email
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetchColumn() !== false;
    }

    public function phoneExists(string $phone): bool
    {
        $sql = 'SELECT 1 FROM persons
                WHERE phone = :phone
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['phone' => $phone]);

        return $stmt->fetchColumn() !== false;
    }

    public function findPage(int $limit, int $offset): array
    {
        $sql = 'SELECT id, name, email, phone, created_at
                FROM persons
                ORDER BY created_at DESC, id DESC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = $this->pdo->query('SELECT COUNT(*) FROM persons');

        return (int) $stmt->fetchColumn();
    }
}
