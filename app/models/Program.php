<?php
require_once __DIR__ . '/Database.php';
class Program {
    public static function all(): array {
        return Database::connect()->query(
            "SELECT p.*, u.username AS trainer_name,
             (SELECT COUNT(*) FROM enrolments e WHERE e.program_id=p.program_id) AS enrolment_count
             FROM programs p JOIN users u ON u.user_id=p.trainer_id ORDER BY p.program_id DESC"
        )->fetchAll();
    }
    public static function find(int $id): ?array {
        $q=Database::connect()->prepare('SELECT * FROM programs WHERE program_id=?'); $q->execute([$id]); return $q->fetch() ?: null;
    }
    public static function create(int $trainer, string $title, int $weeks, float $price): void {
        $q=Database::connect()->prepare('INSERT INTO programs(trainer_id,title,duration_weeks,price) VALUES(?,?,?,?)');
        $q->execute([$trainer,$title,$weeks,$price]);
    }
    public static function update(int $id, int $trainer, string $title, int $weeks, float $price): void {
        $q=Database::connect()->prepare('UPDATE programs SET title=?,duration_weeks=?,price=? WHERE program_id=? AND trainer_id=?');
        $q->execute([$title,$weeks,$price,$id,$trainer]);
    }
    public static function delete(int $id, int $trainer): void {
        $q=Database::connect()->prepare('DELETE FROM programs WHERE program_id=? AND trainer_id=?'); $q->execute([$id,$trainer]);
    }
}
