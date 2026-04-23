<?php
namespace App\Controllers;
use App\Models\StudentModel;

class MainController {
    private $studentModel;

    public function __construct(\mysqli $conn) {
        $this->studentModel = new StudentModel($conn);
    }

    public function home() {
        if (isset($_SESSION['logged_in'])) {
            if ($_SESSION['user_role'] === 'admin') {
                header("Location: index.php?action=admin_dashboard");
            } else {
                header("Location: index.php?action=dashboard");
            }
            exit;
        }
        require_once __DIR__ . '/../views/home.php';
    }

    public function login() {
        $error = null;
        if (isset($_SESSION['logged_in'])) {
            if ($_SESSION['user_role'] === 'admin') {
                header("Location: index.php?action=admin_dashboard");
            } else {
                header("Location: index.php?action=dashboard");
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nric = trim($_POST['username']);
            $password = $_POST['password'];

            $user = $this->studentModel->loginUser($nric, $password);

            if ($user) {
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_nric'] = $user['nric'];
                $_SESSION['user_program'] = $user['program'];
                $_SESSION['user_role'] = $user['role'];
                
                // NEW: Store profile picture in session
                $_SESSION['user_profile_pic'] = $user['profile_picture']; 
                
                if ($_SESSION['user_role'] === 'admin') {
                    header("Location: index.php?action=admin_dashboard");
                } else {
                    header("Location: index.php?action=dashboard");
                }
                exit;
            } else {
                $error = "Invalid credentials!";
            }
        }
        require_once __DIR__ . '/../views/login.php';
    }

    public function register() {
        $error = null;
        if (isset($_SESSION['logged_in'])) {
            if ($_SESSION['user_role'] === 'admin') {
                header("Location: index.php?action=admin_dashboard");
            } else {
                header("Location: index.php?action=dashboard");
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = htmlspecialchars(trim($_POST['name']));
            $nric = htmlspecialchars(trim($_POST['ic']));
            $program = htmlspecialchars(trim($_POST['program']));
            $password = $_POST['password'];

            $success = $this->studentModel->registerUser($name, $nric, $program, $password);

            if ($success) {
                header("Location: index.php?action=login&status=registered");
                exit();
            } else {
                $error = "Registration failed. That IC might already exist.";
            }
        }
        require_once __DIR__ . '/../views/register.php';
    }

    public function dashboard() {
        if (!isset($_SESSION['logged_in'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['user_role'] === 'admin') {
            header("Location: index.php?action=admin_dashboard");
            exit;
        }
        require_once __DIR__ . '/../views/dashboard.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }

    public function manageUsers() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit;
        }
        $users = $this->studentModel->getAllUsers();
        $totalStudents = count($users);
        require_once __DIR__ . '/../views/admin_dashboard.php';
    }

    public function editUser() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit;
        }
        
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=admin_dashboard");
            exit();
        }
        
        $id = $_GET['id'];
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = htmlspecialchars(trim($_POST['name']));
            $nric = htmlspecialchars(trim($_POST['ic']));
            $program = htmlspecialchars(trim($_POST['program']));
            $role = $_POST['role'];
            $marks = filter_var($_POST['marks'], FILTER_SANITIZE_NUMBER_INT);
            
            if ($this->studentModel->updateUser($id, $name, $nric, $program, $role, $marks)) {
                header("Location: index.php?action=admin_dashboard&status=updated");
                exit();
            } else {
                $error = "Failed to update user.";
            }
        }
        
        $student = $this->studentModel->getUserById($id);
        if (!$student) {
            die("Student not found!");
        }
        require_once __DIR__ . '/../views/edit_user.php';
    }

    public function handleDelete() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit;
        }

        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
            if ($this->studentModel->deleteStudent($id)) {
                header("Location: index.php?action=admin_dashboard");
                exit();
            } else {
                die("Error: Could not delete the student from the database.");
            }
        } else {
            header("Location: index.php?action=admin_dashboard");
            exit();
        }
    }

    public function changePassword() {
        if (!isset($_SESSION['logged_in'])) {
            header("Location: index.php?action=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $oldPassword = $_POST['old_password'];
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];
            $userId = $_SESSION['user_id'];

            if ($newPassword !== $confirmPassword) {
                header("Location: index.php?action=dashboard&error=passwords_do_not_match");
                exit;
            }

            if ($this->studentModel->verifyOldPassword($userId, $oldPassword)) {
                if ($this->studentModel->updatePassword($userId, $newPassword)) {
                    header("Location: index.php?action=dashboard&success=password_updated");
                    exit;
                }
            } else {
                header("Location: index.php?action=dashboard&error=incorrect_old_password");
                exit;
            }
        }
    }

    public function addStudent() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = htmlspecialchars(trim($_POST['name']));
            $nric = htmlspecialchars(trim($_POST['ic']));
            $program = htmlspecialchars(trim($_POST['program']));
            $role = $_POST['role'];
            $marks = filter_var($_POST['marks'], FILTER_SANITIZE_NUMBER_INT);
            $password = $_POST['password'];

            if ($this->studentModel->addStudentAdmin($name, $nric, $program, $role, $marks, $password)) {
                header("Location: index.php?action=admin_dashboard&status=added");
                exit();
            } else {
                header("Location: index.php?action=admin_dashboard&error=add_failed");
                exit();
            }
        }
    }

    // NEW: Handle Profile Picture Upload Logic
    public function uploadProfilePicture() {
        if (!isset($_SESSION['logged_in'])) {
            header("Location: index.php?action=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_pic'])) {
            $userId = $_SESSION['user_id'];
            
            $fileName = $_FILES['profile_pic']['name'];
            $fileSize = $_FILES['profile_pic']['size'];
            $fileTmp  = $_FILES['profile_pic']['tmp_name'];
            $fileError = $_FILES['profile_pic']['error'];
            
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExt = ['jpg', 'jpeg', 'png'];

            // Validate File Type
            if (!in_array($fileExt, $allowedExt)) {
                header("Location: index.php?action=dashboard&error=invalid_file_type");
                exit;
            }

            // Validate File Size (Max 2MB)
            if ($fileSize > 2097152) {
                header("Location: index.php?action=dashboard&error=file_too_large");
                exit;
            }

            // Secure Renaming & Upload
            if ($fileError === 0) {
                $newFileName = uniqid("profile_", true) . '.' . $fileExt;
                $uploadDir = 'uploads/'; 
                
                // Create directory if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $targetFile = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmp, $targetFile)) {
                    if ($this->studentModel->updateProfilePicture($userId, $newFileName)) {
                        $_SESSION['user_profile_pic'] = $newFileName; 
                        header("Location: index.php?action=dashboard&success=profile_pic_updated");
                        exit;
                    }
                } else {
                    header("Location: index.php?action=dashboard&error=upload_failed");
                    exit;
                }
            }
        }
    }
}