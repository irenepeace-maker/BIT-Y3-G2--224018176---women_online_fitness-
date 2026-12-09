<?php
require_once __DIR__ . '/../models/Enrolment.php';
class EnrolmentController {
    public function enrol(): void {
        require_role('member'); verify_csrf();
        try { Enrolment::create((int)($_POST['program_id'] ?? 0),$_SESSION['user']['user_id']); flash('You have enrolled successfully.'); }
        catch (PDOException $e) { flash('You may already be enrolled, or the selected program is unavailable.','error'); }
        redirect('?page=programs');
    }
    public function cancel(): void {
        require_role('member'); verify_csrf();
        Enrolment::delete((int)($_POST['enrolment_id'] ?? 0),$_SESSION['user']['user_id']);
        flash('Enrolment cancelled.'); redirect('?page=enrolments');
    }
}
