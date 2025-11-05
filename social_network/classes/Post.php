<?php
require_once __DIR__ . '/../config/Database.php';

class Post {
    private mysqli $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Getter for connection
    public function getConnection(): mysqli {
        return $this->conn;
    }

    // Add post returns bool
    public function addPost(int $user_id, string $description, ?string $image = null): bool {
        $stmt = $this->conn->prepare("INSERT INTO posts (user_id, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $description, $image);
        return $stmt->execute();
    }

    // Get posts by user returns mysqli_result
    public function getPostsByUser(int $user_id): mysqli_result {
        $stmt = $this->conn->prepare("SELECT * FROM posts WHERE user_id=? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Delete post returns bool
    public function deletePost(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM posts WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Update likes/dislikes returns bool
    public function updateLikes(int $id, int $likes, int $dislikes): bool {
        $stmt = $this->conn->prepare("UPDATE posts SET likes=?, dislikes=? WHERE id=?");
        $stmt->bind_param("iii", $likes, $dislikes, $id);
        return $stmt->execute();
    }
}
?>
