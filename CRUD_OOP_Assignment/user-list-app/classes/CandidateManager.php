<?php
namespace App\Services;

use App\Models\Candidate;
use mysqli;

class CandidateManager {
    private mysqli $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function add($candidate)
    {
        $name = $this->conn->real_escape_string($candidate->name);
        $email = $this->conn->real_escape_string($candidate->email);
        $age = (int) $candidate->age;
        $gender = $this->conn->real_escape_string($candidate->gender);

        $query = "INSERT INTO users (name, email, age, gender)
                VALUES ('$name', '$email', $age, '$gender')";
        
        return $this->conn->query($query);
    }

    public function update($id, $candidate)
    {
        $name = $this->conn->real_escape_string($candidate->name);
        $email = $this->conn->real_escape_string($candidate->email);
        $age = (int) $candidate->age;
        $gender = $this->conn->real_escape_string($candidate->gender);
        $id = (int) $id;

        $query = "UPDATE users 
                SET name = '$name', email = '$email', age = $age, gender = '$gender' 
                WHERE id = $id";

        return $this->conn->query($query);
    }

    public function delete($id)
    {
        $id = (int) $id;
        $query = "DELETE FROM users WHERE id = $id";
        return $this->conn->query($query);
    }

    public function getAll()
    {
        $result = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function exists($email)
    {
        $email = $this->conn->real_escape_string($email);
        $query = "SELECT COUNT(*) as count FROM users WHERE email = '$email'";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    public function existsForOtherUser($email, $id): bool
    {
        $email = $this->conn->real_escape_string($email);
        $id = (int) $id;

        $query = "SELECT COUNT(*) as count FROM users WHERE email = '$email' AND id != $id";
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();

        return $row['count'] > 0;
    }

}
