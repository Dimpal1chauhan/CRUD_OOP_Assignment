<?php
require_once 'classes/Database.php';
require_once 'classes/CandidateManager.php';

use App\Database\Database;
use App\Services\CandidateManager;

$conn = Database::getConnection();
$manager = new CandidateManager($conn);
$users = $manager->getAll();

foreach ($users as $user) {
    $id = (int) $user['id'];
    $name = htmlspecialchars($user['name']);
    $email = htmlspecialchars($user['email']);
    $age = (int) $user['age'];
    $gender = htmlspecialchars($user['gender']);

    echo "<tr>
        <td>{$name}</td>
        <td>{$email}</td>
        <td>{$age}</td>
        <td>{$gender}</td>
        <td>
            <button class='edit-btn' onclick=\"editUser($id, '$name', '$email', $age, '$gender')\">Edit</button>
            <button class='delete-btn' onclick=\"deleteUser($id)\">Delete</button>
        </td>
    </tr>";
}
