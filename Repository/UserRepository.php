<?php

declare(strict_types=1);

final class UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $sql = "SELECT id_user, username, created_at
                FROM tbl_users
                ORDER BY id_user DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT id_user, username, pwd
                FROM tbl_users
                WHERE username = :username
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insert(string $username, string $plainPassword, string $role): int
    {
        // Validasi role (biar aman dari input aneh)
        $role = strtoupper(trim($role));
        if (!in_array($role, ['ADMIN', 'CASHIER'], true)) {
            throw new InvalidArgumentException('Role tidak valid.');
        }

        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tbl_users (username, pwd, role)
                VALUES (:username, :pwd, :role)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':pwd'      => $hash,
            ':role'     => $role,
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function deleteById(int $id): void
    {
        $sql = "DELETE FROM tbl_users WHERE id_user = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function verifyLogin(string $username, string $plainPassword): ?array
    {
        $user = $this->findByUsername($username);
        if (!$user) return null;

        // kalau password di DB masih plain text, pakai ini dulu:
        if ($plainPassword !== $user['pwd']) {
            return null;
        }

        return [
            'id_user'  => (int)$user['id_user'],
            'username' => (string)$user['username'],
        ];
    }
}
