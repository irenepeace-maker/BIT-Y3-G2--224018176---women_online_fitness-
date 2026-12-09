<?php
require_once __DIR__ . '/Database.php';

class Admin {
    public static function statistics(): array {
        return Database::connect()->query(
            "SELECT
                (SELECT COUNT(*) FROM users) AS total_users,
                (SELECT COUNT(*) FROM users WHERE role='trainer') AS total_trainers,
                (SELECT COUNT(*) FROM users WHERE role='member') AS total_members,
                (SELECT COUNT(*) FROM programs) AS total_programs,
                (SELECT COUNT(*) FROM enrolments) AS total_enrolments"
        )->fetch();
    }

    public static function users(): array {
        return Database::connect()->query(
            'SELECT user_id, username, email, role, created_at FROM users ORDER BY created_at DESC, user_id DESC'
        )->fetchAll();
    }

    public static function findUser(int $id): ?array {
        $q = Database::connect()->prepare(
            "SELECT u.user_id, u.username, u.email, u.role, u.created_at,
                COUNT(DISTINCT p.program_id) AS program_count,
                COUNT(DISTINCT e.enrolment_id) AS enrolment_count
             FROM users u
             LEFT JOIN programs p ON p.trainer_id=u.user_id
             LEFT JOIN enrolments e ON e.user_id=u.user_id
             WHERE u.user_id=?
             GROUP BY u.user_id, u.username, u.email, u.role, u.created_at"
        );
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public static function trainers(): array {
        return Database::connect()->query(
            "SELECT u.user_id, u.username, u.email, COUNT(p.program_id) AS program_count
             FROM users u LEFT JOIN programs p ON p.trainer_id=u.user_id
             WHERE u.role='trainer'
             GROUP BY u.user_id, u.username, u.email
             ORDER BY u.username"
        )->fetchAll();
    }

    public static function programs(): array {
        return Database::connect()->query(
            'SELECT p.program_id, p.title, p.duration_weeks, p.price,
                u.user_id AS trainer_id, u.username AS trainer_name,
                (SELECT COUNT(*) FROM enrolments e WHERE e.program_id=p.program_id) AS enrolment_count
             FROM programs p JOIN users u ON u.user_id=p.trainer_id
             ORDER BY p.program_id DESC'
        )->fetchAll();
    }

    public static function enrolments(): array {
        return Database::connect()->query(
            'SELECT e.enrolment_id, e.enrolled_at, e.progress_pct,
                member.username AS member_name, member.email AS member_email,
                p.title AS program_title, trainer.username AS trainer_name
             FROM enrolments e
             JOIN users member ON member.user_id=e.user_id
             JOIN programs p ON p.program_id=e.program_id
             JOIN users trainer ON trainer.user_id=p.trainer_id
             ORDER BY e.enrolled_at DESC'
        )->fetchAll();
    }

    public static function countAdmins(): int {
        return (int)Database::connect()->query(
            "SELECT COUNT(*) FROM users WHERE role='admin'"
        )->fetchColumn();
    }

    public static function updateRole(int $id, string $role): void {
        $q = Database::connect()->prepare('UPDATE users SET role=? WHERE user_id=?');
        $q->execute([$role, $id]);
    }
}
