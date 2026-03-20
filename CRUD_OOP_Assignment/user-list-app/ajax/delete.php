<?php
require_once '../classes/Database.php';
require_once '../classes/CandidateManager.php';

use App\Database\Database;
use App\Services\CandidateManager;

$conn = Database::getConnection();
$manager = new CandidateManager($conn);

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

$success = $manager->delete($id);
echo json_encode(['success' => $success]);
