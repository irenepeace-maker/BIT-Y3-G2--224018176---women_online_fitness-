<?php
// Optional standalone API route. The main app also exposes ?page=api_search.
session_start();
require_once __DIR__ . '/../../app/models/Program.php';
header('Content-Type: application/json; charset=utf-8');
$term=trim($_GET['q'] ?? '');
$q=Database::connect()->prepare("SELECT p.program_id,p.title,p.duration_weeks,p.price,u.username trainer_name FROM programs p JOIN users u ON u.user_id=p.trainer_id WHERE p.title LIKE ? ORDER BY p.title LIMIT 10");
$q->execute(['%'.$term.'%']);
echo json_encode($q->fetchAll());
