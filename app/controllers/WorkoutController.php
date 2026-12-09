<?php
require_once __DIR__ . '/../models/Workout.php';
require_once __DIR__ . '/../models/Enrolment.php';
class WorkoutController {
    private function owned(int $id): array {
        $e=Enrolment::findForUser($id,$_SESSION['user']['user_id']);
        if (!$e) { http_response_code(403); exit('Not allowed'); } return $e;
    }
    public function add(): void {
        require_role('member'); verify_csrf();
        $eid=(int)($_POST['enrolment_id'] ?? 0); $this->owned($eid);
        $week=filter_var($_POST['week_no'] ?? null,FILTER_VALIDATE_INT); $desc=trim($_POST['description'] ?? '');
        if (!$week || $week<1 || strlen($desc)<3) { flash('Enter a valid week and workout description.','error'); redirect('?page=workouts&id='.$eid); }
        Workout::create($eid,$week,$desc); Enrolment::refreshProgress($eid);
        flash('Workout added.'); redirect('?page=workouts&id='.$eid);
    }
    public function toggle(): void {
        require_role('member'); verify_csrf();
        $eid=(int)($_POST['enrolment_id'] ?? 0); $this->owned($eid);
        $completed=isset($_POST['completed']);
        Workout::toggle((int)($_POST['workout_id'] ?? 0),$eid,$completed);
        Enrolment::refreshProgress($eid);
        flash($completed ? 'Workout marked as completed.' : 'Workout marked as incomplete.');
        redirect('?page=workouts&id='.$eid);
    }
    public function delete(): void {
        require_role('member'); verify_csrf();
        $eid=(int)($_POST['enrolment_id'] ?? 0); $this->owned($eid);
        Workout::delete((int)($_POST['workout_id'] ?? 0),$eid); Enrolment::refreshProgress($eid);
        flash('Workout deleted.'); redirect('?page=workouts&id='.$eid);
    }
}
