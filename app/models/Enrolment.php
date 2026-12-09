<?php
require_once __DIR__ . '/Database.php';
class Enrolment {
    public static function forMember(int $userId): array {
        $q=Database::connect()->prepare(
            "SELECT e.*,p.title,p.duration_weeks,p.price,u.username AS trainer_name
             FROM enrolments e JOIN programs p ON p.program_id=e.program_id
             JOIN users u ON u.user_id=p.trainer_id WHERE e.user_id=? ORDER BY e.enrolled_at DESC"
        ); $q->execute([$userId]); return $q->fetchAll();
    }
    public static function create(int $programId, int $userId): void {
        $q=Database::connect()->prepare('INSERT INTO enrolments(program_id,user_id) VALUES(?,?)'); $q->execute([$programId,$userId]);
    }
    public static function findForUser(int $id, int $userId): ?array {
        $q=Database::connect()->prepare('SELECT * FROM enrolments WHERE enrolment_id=? AND user_id=?');
        $q->execute([$id,$userId]); return $q->fetch() ?: null;
    }
    public static function delete(int $id, int $userId): void {
        $q=Database::connect()->prepare('DELETE FROM enrolments WHERE enrolment_id=? AND user_id=?'); $q->execute([$id,$userId]);
    }
    public static function refreshProgress(int $id): void {
        $pdo=Database::connect();
        $q=$pdo->prepare('SELECT COUNT(*) total, COALESCE(SUM(completed=1),0) done FROM workouts WHERE enrolment_id=?');
        $q->execute([$id]); $r=$q->fetch();
        $pct=(int)$r['total'] ? round(100*$r['done']/$r['total'],2) : 0;
        $u=$pdo->prepare('UPDATE enrolments SET progress_pct=? WHERE enrolment_id=?'); $u->execute([$pct,$id]);
    }
}
