<?php
session_start();
require_once '../classes/Post.php';

$postClass = new Post();

if(isset($_POST['id']) && isset($_POST['type'])) {
    $id = intval($_POST['id']);
    $type = $_POST['type'];

    // Use the getter to access private connection
    $conn = $postClass->getConnection();

    // Fetch current likes/dislikes
    $stmt = $conn->prepare("SELECT likes, dislikes FROM posts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if(!$result) {
        echo json_encode(['error' => 'Post not found']);
        exit;
    }

    $likes = $result['likes'];
    $dislikes = $result['dislikes'];

    // Update counts
    if($type === 'like') $likes++;
    if($type === 'dislike') $dislikes++;

    // Update database
    $postClass->updateLikes($id, $likes, $dislikes);

    // Return new counts
    echo json_encode(['likes'=>$likes,'dislikes'=>$dislikes]);
}
?>
