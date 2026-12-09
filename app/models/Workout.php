<?php
require_once __DIR__ . '/Database.php';
class Workout {
    public static function forEnrolment(int $id): array {
        $q=Database::connect()->prepare('SELECT * FROM workouts WHERE enrolment_id=? ORDER BY week_no,workout_id');
        $q->execute([$id]); return $q->fetchAll();
    }
    public static function create(int $enrolmentId, int $week, string $description): void {
        $q=Database::connect()->prepare('INSERT INTO workouts(enrolment_id,week_no,description) VALUES(?,?,?)');
        $q->execute([$enrolmentId,$week,$description]);
    }
    public static function toggle(int $id, int $enrolmentId, bool $done): void {
        $q=Database::connect()->prepare('UPDATE workouts SET completed=? WHERE workout_id=? AND enrolment_id=?');
        $q->execute([$done ? 1 : 0,$id,$enrolmentId]);
    }
    public static function delete(int $id, int $enrolmentId): void {
        $q=Database::connect()->prepare('DELETE FROM workouts WHERE workout_id=? AND enrolment_id=?');
        $q->execute([$id,$enrolmentId]);
    }
}
