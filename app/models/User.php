<?php
declare(strict_types=1);

namespace AppModels;

use AppCore\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): ?array
    {
		$stmt = $this->db->prepare('SELECT * FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
		$stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

	public function createAdmin(string $name, string $email, string $password): bool
	{
		try {
			$stmt = $this->db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
			return $stmt->execute([$name, $email, $password]);
		} catch (\PDOException $e) {
			return false;
		}
	}

	public function listAll(): array
	{
		$stmt = $this->db->query('SELECT id, name, email FROM users ORDER BY id DESC');
		return $stmt->fetchAll();
	}

	public function createUser(string $name, string $email, string $password): bool
	{
		return $this->createAdmin($name, $email, $password);
	}
}


