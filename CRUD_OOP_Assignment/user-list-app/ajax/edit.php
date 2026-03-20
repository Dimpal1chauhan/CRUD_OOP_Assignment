<?php
require_once '../classes/Database.php';
require_once '../classes/Candidate.php';
require_once '../classes/CandidateManager.php';

use App\Database\Database;
use App\Models\Candidate;
use App\Services\CandidateManager;

$conn = Database::getConnection();
$manager = new CandidateManager($conn);

$id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name   = trim($_POST['name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$age    = (int) ($_POST['age'] ?? 0);
$gender = trim($_POST['gender'] ?? '');

$errors = [];

if (!preg_match("/^[a-zA-Z\s]{2,100}$/", $name)) {
    $errors[] = "Name must contain only letters and spaces (2–100 characters).";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

if ($age < 1 || $age > 120) {
    $errors[] = "Age must be between 1 and 120.";
}

$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($gender, $allowedGenders)) {
    $errors[] = "Gender must be one of: Male, Female, Other.";
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

if ($manager->existsForOtherUser($email, $id)) {
    echo json_encode(['success' => false, 'message' => 'Email already exists for another user.']);
    exit;
}

$candidate = new Candidate($name, $email, $age, $gender);
$success = $manager->update($id, $candidate);

echo json_encode(['success' => $success]);
