<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private mysqli $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Signup returns bool
    public function signup(string $fullname, string $email, string $password, int $age, string $profile_pic): bool {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO users (fullname,email,password,age,profile_pic) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $fullname, $email, $password_hash, $age, $profile_pic);
        return $stmt->execute();
    }

    // Login returns bool
    public function login(string $email, string $password): bool {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if($result && password_verify($password, $result['password'])) {
            session_start();
            $_SESSION['user_id'] = $result['id'];
            return true;
        }
        return false;
    }

    // Get user by id returns array|null
    public function getUserById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        return $user ?: null;
    }

    // Update profile returns bool
    public function updateProfile(int $id, string $fullname, int $age, ?string $profile_pic = null): bool {
        if($profile_pic) {
            $stmt = $this->conn->prepare("UPDATE users SET fullname=?, age=?, profile_pic=? WHERE id=?");
            $stmt->bind_param("sisi", $fullname, $age, $profile_pic, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE users SET fullname=?, age=? WHERE id=?");
            $stmt->bind_param("sii", $fullname, $age, $id);
        }
        return $stmt->execute();
    }

    // Getter for connection (optional if needed)
    public function getConnection(): mysqli {
        return $this->conn;
    }
}
?>
