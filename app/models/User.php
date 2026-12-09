<?php
require_once __DIR__ . '/Database.php';
class User {
    public static function findByEmail(string $email): ?array {
        $q = Database::connect()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $q->execute([$email]); return $q->fetch() ?: null;
    }
    public static function create(string $username, string $email, string $password, string $role): int {
        $q = Database::connect()->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,?)');
        $q->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return (int)Database::connect()->lastInsertId();
    }

    public static function verifyPassword(array $user, string $password): bool {
        $storedPassword = $user['password_hash'];
        if (password_verify($password, $storedPassword)) {
            return true;
        }

        $info = password_get_info($storedPassword);
        if (!empty($info['algo']) || !hash_equals($storedPassword, $password)) {
            return false;
        }

        $q = Database::connect()->prepare('UPDATE users SET password_hash=? WHERE user_id=?');
        $q->execute([password_hash($password, PASSWORD_DEFAULT), (int)$user['user_id']]);
        return true;
    }
}
