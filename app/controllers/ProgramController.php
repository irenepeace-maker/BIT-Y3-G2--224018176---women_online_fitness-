<?php
require_once __DIR__ . '/../models/Program.php';
class ProgramController {
    public function save(): void {
        require_role('trainer'); verify_csrf();
        $id=(int)($_POST['program_id'] ?? 0); $title=trim($_POST['title'] ?? '');
        $weeks=filter_var($_POST['duration_weeks'] ?? null,FILTER_VALIDATE_INT);
        $price=filter_var($_POST['price'] ?? null,FILTER_VALIDATE_FLOAT);
        if (strlen($title)<3 || !$weeks || $weeks<1 || $weeks>104 || $price===false || $price<0) {
            flash('Enter a title, duration from 1 to 104 weeks, and a non-negative price.','error'); redirect('?page=programs');
        }
        if ($id) Program::update($id,$_SESSION['user']['user_id'],$title,$weeks,$price);
        else Program::create($_SESSION['user']['user_id'],$title,$weeks,$price);
        flash('Program saved.'); redirect('?page=programs');
    }
    public function delete(): void {
        require_role('trainer'); verify_csrf();
        Program::delete((int)($_POST['program_id'] ?? 0),$_SESSION['user']['user_id']);
        flash('Program deleted.'); redirect('?page=programs');
    }
}
