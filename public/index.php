<?php
session_start();
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/models/Database.php';
require_once __DIR__ . '/../app/models/Program.php';
require_once __DIR__ . '/../app/models/Enrolment.php';
require_once __DIR__ . '/../app/models/Workout.php';
require_once __DIR__ . '/../app/models/Admin.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ProgramController.php';
require_once __DIR__ . '/../app/controllers/EnrolmentController.php';
require_once __DIR__ . '/../app/controllers/WorkoutController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$page=$_GET['page'] ?? 'home';
$formErrors = $_SESSION['form_errors'][$page] ?? [];
$formValues = $_SESSION['form_values'][$page] ?? [];
unset($_SESSION['form_errors'][$page], $_SESSION['form_values'][$page]);
$auth=new AuthController(); $programs=new ProgramController(); $enrolments=new EnrolmentController(); $workouts=new WorkoutController(); $admin=new AdminController();

$actions=['register_post'=>[$auth,'register'],'login_post'=>[$auth,'login'],'logout'=>[$auth,'logout'],
'program_save'=>[$programs,'save'],'program_delete'=>[$programs,'delete'],
'enrol'=>[$enrolments,'enrol'],'cancel_enrolment'=>[$enrolments,'cancel'],'admin_user_role'=>[$admin,'updateUserRole'],
'workout_add'=>[$workouts,'add'],'workout_toggle'=>[$workouts,'toggle'],'workout_delete'=>[$workouts,'delete']];
if (isset($actions[$page])) { $actions[$page](); exit; }

if ($page==='api_search') {
    header('Content-Type: application/json; charset=utf-8');
    $term=trim($_GET['q'] ?? '');
    $q=Database::connect()->prepare("SELECT p.program_id,p.title,p.duration_weeks,p.price,u.username trainer_name FROM programs p JOIN users u ON u.user_id=p.trainer_id WHERE p.title LIKE ? ORDER BY p.title LIMIT 10");
    $q->execute(['%'.$term.'%']); echo json_encode($q->fetchAll()); exit;
}

$title='Home';
ob_start();
switch ($page) {
case 'home':
    $title="Online Women's Fitness Program System"; ?>
    <section class="home-hero">
    <div class="home-hero-content"><p class="eyebrow">STRONGER EVERY DAY</p><h1>Your fitness journey<br>starts here.</h1></div>
    <div class="home-gallery">
        <img src="images/fitness-running.jpeg" alt="Women running together in a fitness class">
        <img src="images/fitness-class.jpeg?v=2" alt="Women stretching during a group fitness class">
    </div>
    <a class="button home-cta" href="?page=programs">Explore programs</a></section>
<?php break;
case 'register':
$title='Create account'; ?>
<div class="form-card"><h1>Create your account</h1><p>Join as a trainer or a member.</p><form method="post" action="?page=register_post"><?=csrf_field()?>
<label>Username<input name="username" required minlength="2" maxlength="100" placeholder="Please enter your username" autocomplete="off" value="<?=e($formValues['username'] ?? '')?>" <?=isset($formErrors['username']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="username-error"' : ''?>><?php if(isset($formErrors['username'])): ?><span class="field-error" id="username-error"><?=e($formErrors['username'])?></span><?php endif; ?></label>
<label>Email<input type="email" name="email" required maxlength="150" placeholder="Please type your email" autocomplete="off" value="<?=e($formValues['email'] ?? '')?>" <?=isset($formErrors['email']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="email-error"' : ''?>><?php if(isset($formErrors['email'])): ?><span class="field-error" id="email-error"><?=e($formErrors['email'])?></span><?php endif; ?></label>
<label>Password<input type="password" name="password" required minlength="8" placeholder="Please enter your password (at least 8 characters)" autocomplete="new-password" <?=isset($formErrors['password']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="password-error"' : ''?>><?php if(isset($formErrors['password'])): ?><span class="field-error" id="password-error"><?=e($formErrors['password'])?></span><?php endif; ?></label>
<label>Confirm password<input type="password" name="confirm_password" required minlength="8" placeholder="Please re-enter your password" autocomplete="new-password" <?=isset($formErrors['confirm_password']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="confirm-password-error"' : ''?>><?php if(isset($formErrors['confirm_password'])): ?><span class="field-error" id="confirm-password-error"><?=e($formErrors['confirm_password'])?></span><?php endif; ?></label>
<label>Account type<select name="role" <?=isset($formErrors['role']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="role-error"' : ''?>><option value="member" <?=($formValues['role'] ?? 'member') === 'member' ? 'selected' : ''?>>Woman / Member</option><option value="trainer" <?=($formValues['role'] ?? 'member') === 'trainer' ? 'selected' : ''?>>Trainer</option></select><?php if(isset($formErrors['role'])): ?><span class="field-error" id="role-error"><?=e($formErrors['role'])?></span><?php endif; ?></label>
<button class="button">Register</button></form><p>Already registered? <a href="?page=login">Log in</a></p></div>
<?php break;
case 'login':
$title='Log in'; ?>
<div class="form-card"><h1>Welcome back</h1><form method="post" action="?page=login_post" autocomplete="off"><?=csrf_field()?>
<label>Email<input type="email" name="login_email" required placeholder="Enter your registered email" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')" <?=isset($formErrors['email']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="login-email-error"' : ''?>><?php if(isset($formErrors['email'])): ?><span class="field-error" id="login-email-error"><?=e($formErrors['email'])?></span><?php endif; ?></label>
<label>Password<input type="password" name="login_password" required placeholder="Enter your password" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')" <?=isset($formErrors['password']) ? 'class="invalid-field" aria-invalid="true" aria-describedby="login-password-error"' : ''?>><?php if(isset($formErrors['password'])): ?><span class="field-error" id="login-password-error"><?=e($formErrors['password'])?></span><?php endif; ?></label>
<button class="button">Log in</button></form><p>New here? <a href="?page=register">Create an account</a></p></div>
<?php break;
case 'edit_program':
    require_role('trainer'); $title='Edit program'; $pid=(int)($_GET['id'] ?? 0); $editing=Program::find($pid);
    if (!$editing || (int)$editing['trainer_id'] !== (int)$_SESSION['user']['user_id']) { http_response_code(404); echo '<h1>Program not found</h1>'; break; } ?>
    <div class="form-card wide"><h1>Edit fitness program</h1><form method="post" action="?page=program_save" onsubmit="return confirm('Are you sure you want to update this program?')"><?=csrf_field()?>
    <input type="hidden" name="program_id" value="<?=e($editing['program_id'])?>">
    <label>Program title<input name="title" required minlength="3" value="<?=e($editing['title'])?>"></label>
    <label>Duration (weeks)<input type="number" name="duration_weeks" min="1" max="104" required value="<?=e($editing['duration_weeks'])?>"></label>
    <label>Price (RWF)<input type="number" name="price" min="0" step="0.01" required value="<?=e($editing['price'])?>"></label>
    <button class="button">Update program</button></form></div>
<?php break;
case 'programs':
$title='Fitness programs'; $all=Program::all(); ?>
<div class="section-heading"><div><p class="eyebrow">FIND YOUR NEXT CHALLENGE</p><h1>Fitness programs</h1></div></div>
<?php if(!empty($_SESSION['user']) && $_SESSION['user']['role']==='trainer'): ?>
<div class="form-card wide report-form"><h2>Add a fitness program</h2><form method="post" action="?page=program_save"><?=csrf_field()?><label>Program title<input name="title" required minlength="3"></label><label>Duration (weeks)<input type="number" name="duration_weeks" min="1" max="104" required></label><label>Price (RWF)<input type="number" name="price" min="0" step="0.01" required></label><button class="button">Save program</button></form></div><?php endif; ?>
<div class="search-box"><input id="programSearch" type="search" placeholder="Search programs..." aria-label="Search programs"></div>
<?php if(!empty($_SESSION['user']) && $_SESSION['user']['role']==='trainer'): ?><h2>Program report</h2><?php endif; ?>
<div id="programResults" class="table-wrap"><table class="data-table"><thead><tr><th>Program</th><th>Trainer</th><th>Duration</th><th>Price</th><th>Enrolments</th><th>Actions</th></tr></thead><tbody>
<?php foreach($all as $p): ?><tr><td><strong><?=e($p['title'])?></strong></td><td><?=e($p['trainer_name'])?></td><td><?=e($p['duration_weeks'])?> weeks</td><td><?=number_format((float)$p['price'],2)?> RWF</td><td><?=e($p['enrolment_count'])?></td><td class="table-actions">
<?php if(!empty($_SESSION['user']) && $_SESSION['user']['role']==='member'): ?><form method="post" action="?page=enrol" onsubmit="return confirm('Are you sure you want to enrol in this program?')"><?=csrf_field()?><input type="hidden" name="program_id" value="<?=e($p['program_id'])?>"><button class="button">Enrol now</button></form><?php elseif(empty($_SESSION['user'])): ?><a class="button" href="?page=login">Log in to enrol</a><?php endif; ?>
<?php if(!empty($_SESSION['user']) && $_SESSION['user']['role']==='trainer' && (int)$_SESSION['user']['user_id']===(int)$p['trainer_id']): ?><table class="action-table"><tbody><tr><td><form method="post" action="?page=program_delete" onsubmit="return confirm('Are you sure you want to delete this program? All related enrolments and workouts may also be removed.')"><?=csrf_field()?><input type="hidden" name="program_id" value="<?=e($p['program_id'])?>"><button class="button danger">Delete</button></form></td><td><a class="button" href="?page=edit_program&id=<?=e($p['program_id'])?>">Update</a></td></tr></tbody></table><?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$all): ?><tr><td colspan="6" class="empty-table">No programs yet. A trainer can add the first program.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
case 'dashboard':
require_login(); if($_SESSION['user']['role']==='admin') redirect('?page=admin_dashboard'); $title='Dashboard'; ?>
<section class="section-heading"><div><p class="eyebrow">YOUR SPACE</p><h1>Hello, <?=e($_SESSION['user']['username'])?>!</h1><p>You are signed in as <?=e($_SESSION['user']['role'])?>.</p></div></section>
<div class="feature-grid"><article><h3>Browse programs</h3><p>Find a fitness program that suits your goals.</p><a href="?page=programs">View programs →</a></article>
<?php if($_SESSION['user']['role']==='member'): ?><article><h3>My enrolments</h3><p>View your programs and track workouts.</p><a href="?page=enrolments">My enrolments →</a></article><?php else: ?><article><h3>Manage programs</h3><p>Create and manage your fitness programs.</p><a href="?page=programs">Manage programs →</a></article><?php endif; ?></div>
<?php break;
case 'admin_dashboard':
require_role('admin'); $title='Admin dashboard'; $stats=Admin::statistics(); ?>
<section class="section-heading"><div><p class="eyebrow">SYSTEM OVERVIEW</p><h1>Admin dashboard</h1><p>Welcome, <?=e($_SESSION['user']['username'])?>. Here is the current system activity.</p></div></section>
<div class="admin-stats">
<article class="stat-card"><span>Total users</span><strong><?=e($stats['total_users'])?></strong></article>
<article class="stat-card"><span>Total trainers</span><strong><?=e($stats['total_trainers'])?></strong></article>
<article class="stat-card"><span>Total members</span><strong><?=e($stats['total_members'])?></strong></article>
<article class="stat-card"><span>Total programs</span><strong><?=e($stats['total_programs'])?></strong></article>
<article class="stat-card"><span>Total enrolments</span><strong><?=e($stats['total_enrolments'])?></strong></article>
</div>
<h2>Manage system</h2>
<div class="feature-grid admin-links">
<article><h3>Users</h3><p>View accounts and update user roles.</p><a class="button" href="?page=admin_users">Manage users</a></article>
<article><h3>Trainers</h3><p>See trainers and how many programs they have created.</p><a class="button" href="?page=admin_trainers">View trainers</a></article>
<article><h3>Programs</h3><p>Review every fitness program in the system.</p><a class="button" href="?page=admin_programs">View programs</a></article>
<article><h3>Enrolments</h3><p>Follow member enrolments and their progress.</p><a class="button" href="?page=admin_enrolments">View enrolments</a></article>
</div>
<?php break;
case 'admin_users':
require_role('admin'); $title='Manage users'; $users=Admin::users(); ?>
<div class="section-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Manage users</h1><p>Review accounts and change their roles.</p></div></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead><tbody>
<?php foreach($users as $user): ?><tr><td><?=e($user['username'])?></td><td><?=e($user['email'])?></td><td><?=e(ucfirst($user['role']))?></td><td class="table-actions"><div class="admin-user-actions"><a class="button" href="?page=admin_user&id=<?=e($user['user_id'])?>">View</a>
<?php if((int)$user['user_id']===(int)$_SESSION['user']['user_id']): ?><span class="muted-note">Your admin account</span><?php else: ?><form method="post" action="?page=admin_user_role"><?=csrf_field()?><input type="hidden" name="user_id" value="<?=e($user['user_id'])?>"><select name="role" aria-label="Role for <?=e($user['username'])?>"><option value="member" <?=$user['role']==='member'?'selected':''?>>Member</option><option value="trainer" <?=$user['role']==='trainer'?'selected':''?>>Trainer</option><option value="admin" <?=$user['role']==='admin'?'selected':''?>>Admin</option></select><button class="button">Save role</button></form><?php endif; ?></div></td></tr><?php endforeach; ?>
<?php if(!$users): ?><tr><td colspan="4" class="empty-table">No users found.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
case 'admin_user':
require_role('admin'); $title='User details'; $user=Admin::findUser((int)($_GET['id'] ?? 0)); if(!$user){http_response_code(404);echo '<h1>User not found</h1>';break;} ?>
<div class="section-heading"><div><p class="eyebrow">USER PROFILE</p><h1><?=e($user['username'])?></h1></div><a class="button" href="?page=admin_users">Back to users</a></div>
<div class="admin-detail-grid">
<article><span>Email</span><strong><?=e($user['email'])?></strong></article>
<article><span>Role</span><strong><?=e(ucfirst($user['role']))?></strong></article>
<article><span>Joined</span><strong><?=e(date('d/m/Y', strtotime($user['created_at'])))?></strong></article>
<article><span>Programs created</span><strong><?=e($user['program_count'])?></strong></article>
<article><span>Enrolments</span><strong><?=e($user['enrolment_count'])?></strong></article>
</div>
<?php break;
case 'admin_trainers':
require_role('admin'); $title='Manage trainers'; $trainers=Admin::trainers(); ?>
<div class="section-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Trainers</h1><p><?=count($trainers)?> trainers registered.</p></div></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Programs</th><th>Actions</th></tr></thead><tbody>
<?php foreach($trainers as $trainer): ?><tr><td><?=e($trainer['username'])?></td><td><?=e($trainer['email'])?></td><td><?=e($trainer['program_count'])?></td><td><a class="button" href="?page=admin_user&id=<?=e($trainer['user_id'])?>">View trainer</a></td></tr><?php endforeach; ?>
<?php if(!$trainers): ?><tr><td colspan="4" class="empty-table">No trainers found.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
case 'admin_programs':
require_role('admin'); $title='Manage programs'; $adminPrograms=Admin::programs(); ?>
<div class="section-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Fitness programs</h1></div></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Program</th><th>Trainer</th><th>Duration</th><th>Price</th><th>Enrolments</th></tr></thead><tbody>
<?php foreach($adminPrograms as $program): ?><tr><td><?=e($program['title'])?></td><td><a href="?page=admin_user&id=<?=e($program['trainer_id'])?>"><?=e($program['trainer_name'])?></a></td><td><?=e($program['duration_weeks'])?> weeks</td><td><?=number_format((float)$program['price'],2)?> RWF</td><td><?=e($program['enrolment_count'])?></td></tr><?php endforeach; ?>
<?php if(!$adminPrograms): ?><tr><td colspan="5" class="empty-table">No programs found.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
case 'admin_enrolments':
require_role('admin'); $title='View enrolments'; $adminEnrolments=Admin::enrolments(); ?>
<div class="section-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Member enrolments</h1></div></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Member</th><th>Program</th><th>Trainer</th><th>Enrolled</th><th>Progress</th></tr></thead><tbody>
<?php foreach($adminEnrolments as $enrolment): ?><tr><td><strong><?=e($enrolment['member_name'])?></strong><br><?=e($enrolment['member_email'])?></td><td><?=e($enrolment['program_title'])?></td><td><?=e($enrolment['trainer_name'])?></td><td><?=e(date('d/m/Y', strtotime($enrolment['enrolled_at'])))?></td><td><div class="progress"><span style="width:<?=min(100,max(0,(float)$enrolment['progress_pct']))?>%"></span></div><?=e($enrolment['progress_pct'])?>%</td></tr><?php endforeach; ?>
<?php if(!$adminEnrolments): ?><tr><td colspan="5" class="empty-table">No enrolments found.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
case 'enrolments':
require_role('member'); $title='My enrolments'; $rows=Enrolment::forMember($_SESSION['user']['user_id']); ?>
<div class="section-heading"><div><p class="eyebrow">YOUR PROGRAMS</p><h1>My enrolments</h1></div></div>
<h2>Member report</h2>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Program</th><th>Trainer</th><th>Progress</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><strong><?=e($r['title'])?></strong></td><td><?=e($r['trainer_name'])?></td><td><div class="progress"><span style="width:<?=min(100,(float)$r['progress_pct'])?>%"></span></div><span><?=e($r['progress_pct'])?>% complete</span></td><td><span class="status-pill <?=((float)$r['progress_pct']>=100?'complete':'active')?>"><?=((float)$r['progress_pct']>=100?'Completed':'In progress')?></span></td><td class="table-actions"><div class="action-group"><a class="button" href="?page=workouts&id=<?=e($r['enrolment_id'])?>">View workouts</a><form method="post" action="?page=cancel_enrolment" onsubmit="return confirm('Are you sure you want to cancel this enrolment?')"><?=csrf_field()?><input type="hidden" name="enrolment_id" value="<?=e($r['enrolment_id'])?>"><button class="button danger">Cancel enrolment</button></form></div></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="empty-table">You have not enrolled in a program yet.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
case 'workouts':
require_role('member'); $title='Workout tracker'; $eid=(int)($_GET['id'] ?? 0); $en=Enrolment::findForUser($eid,$_SESSION['user']['user_id']); if(!$en){http_response_code(404);echo '<h1>Enrolment not found</h1>';break;} $list=Workout::forEnrolment($eid); ?>
<div class="section-heading"><div><p class="eyebrow">WORKOUT PLAN</p><h1>Workout tracker</h1></div><div class="progress-summary"><strong><?=e($en['progress_pct'])?>%</strong><span>complete</span></div></div>
<div class="form-card wide report-form"><h2>Add a workout</h2><form method="post" action="?page=workout_add"><?=csrf_field()?><input type="hidden" name="enrolment_id" value="<?=e($eid)?>"><label>Week number<input type="number" name="week_no" min="1" required></label><label>Workout description<textarea name="description" required minlength="3"></textarea></label><button class="button">Add workout</button></form></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Week</th><th>Workout</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($list as $w): ?><tr><td>Week <?=e($w['week_no'])?></td><td><strong><?=e($w['description'])?></strong></td><td><form method="post" action="?page=workout_toggle" class="completion-form"><?=csrf_field()?><input type="hidden" name="enrolment_id" value="<?=e($eid)?>"><input type="hidden" name="workout_id" value="<?=e($w['workout_id'])?>"><label class="inline"><input type="checkbox" name="completed" value="1" onchange="this.form.submit()" <?=$w['completed']?'checked':''?>> <?= $w['completed']?'Completed':'Mark completed' ?></label></form></td><td><form method="post" action="?page=workout_delete" onsubmit="return confirm('Are you sure you want to delete this workout?')"><?=csrf_field()?><input type="hidden" name="enrolment_id" value="<?=e($eid)?>"><input type="hidden" name="workout_id" value="<?=e($w['workout_id'])?>"><button class="button danger">Delete</button></form></td></tr><?php endforeach; ?>
<?php if(!$list): ?><tr><td colspan="4" class="empty-table">No workouts added yet. Use the form above to add your first workout.</td></tr><?php endif; ?></tbody></table></div>
<?php break;
default: http_response_code(404); $title='Not found'; echo '<h1>Page not found</h1>';
}
$content=ob_get_clean();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($title)?> | FitHer</title><link rel="stylesheet" href="css/style.css?v=20261208-responsive-2"></head><body class="<?=$page==='home'?'home-page':''?>">
<header class="site-header"><a class="brand" href="?page=home"><span class="brand-mark">F</span> FitHer</a><nav><a href="?page=home">Home</a><a href="?page=programs">Programs</a><?php if(!empty($_SESSION['user'])): ?><?php if($_SESSION['user']['role']==='admin'): ?><a href="?page=admin_dashboard">Admin dashboard</a><a href="?page=admin_users">Users</a><a href="?page=admin_trainers">Trainers</a><a href="?page=admin_programs">Programs</a><a href="?page=admin_enrolments">Enrolments</a><?php else: ?><a href="?page=dashboard">Dashboard</a><?php if($_SESSION['user']['role']==='member'): ?><a href="?page=enrolments">My enrolments</a><?php endif; ?><?php endif; ?><form class="nav-form" method="post" action="?page=logout"><?=csrf_field()?><button>Log out</button></form><?php else: ?><a href="?page=login">Log in</a><a class="nav-cta" href="?page=register">Join us</a><?php endif; ?></nav></header>
<main class="container"><?php show_flash(); echo $content; ?></main><script src="js/script.js"></script></body></html>
