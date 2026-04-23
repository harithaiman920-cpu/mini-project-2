<?php
namespace App\Models;

class StudentModel {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    public function registerUser($name, $nric, $program, $password, $role = 'student') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, nric, program, password, role, marks) VALUES (?, ?, ?, ?, ?, 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $nric, $program, $hashed_password, $role);
        
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }

    public function loginUser($nric, $password) {
        // UPDATED: Added profile_picture to the selection
        $sql = "SELECT id, name, nric, program, password, role, profile_picture FROM users WHERE nric = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $nric);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $stmt->close();
                return $user; 
            }
        }
        $stmt->close();
        return false; 
    }

    public function getAllUsers() {
        $sql = "SELECT id, name, nric, program, role, marks FROM users WHERE role = 'student'";
        $result = $this->conn->query($sql);
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return []; 
    }

    public function getUserById($id) {
        $sql = "SELECT id, name, nric, program, role, marks FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            return $result->fetch_assoc();
        }
        return false;
    }

    public function updateUser($id, $name, $nric, $program, $role, $marks) {
        $sql = "UPDATE users SET name=?, nric=?, program=?, role=?, marks=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssii", $name, $nric, $program, $role, $marks, $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function deleteStudent($id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }

    public function verifyOldPassword($id, $oldPassword) {
        $sql = "SELECT password FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            return password_verify($oldPassword, $user['password']);
        }
        return false;
    }

    public function updatePassword($id, $newPassword) {
        $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $hashed_password, $id);
        return $stmt->execute();
    }

    public function addStudentAdmin($name, $nric, $program, $role, $marks, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, nric, program, password, role, marks) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $nric, $program, $hashed_password, $role, $marks);
        
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }

    // NEW: Update Profile Picture
    public function updateProfilePicture($id, $fileName) {
        $sql = "UPDATE users SET profile_picture = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $fileName, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }
}