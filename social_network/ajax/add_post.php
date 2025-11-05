<?php
session_start();
if(!isset($_SESSION['user_id'])) exit;

require_once '../classes/Post.php';
$postClass = new Post();

$user_id = $_SESSION['user_id'];
$description = $_POST['description'] ?? '';
$image_name = null;

// Handle image upload
if(isset($_FILES['post_image']) && $_FILES['post_image']['name'] != "") {
    $file = $_FILES['post_image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];
    if(in_array($ext, $allowed)){
        $image_name = uniqid().".".$ext;
        $upload_dir = '../uploads/post_images/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        move_uploaded_file($file['tmp_name'], $upload_dir.$image_name);
    }
}

// Insert post
if($postClass->addPost($user_id, $description, $image_name)) {
    // Fetch last inserted post to return HTML
    $conn = $postClass->getConnection();
    $post_id = $conn->insert_id;

    echo '<div class="post" id="post-'.$post_id.'">';
    echo '<p>'.htmlspecialchars($description).'</p>';
    if($image_name) echo '<img src="uploads/post_images/'.$image_name.'" width="200" alt="Post Image">';
    echo '<p>Likes: <span class="like-count">0</span> Dislikes: <span class="dislike-count">0</span></p>';
    echo '<button class="like-btn" data-id="'.$post_id.'">Like</button>';
    echo '<button class="dislike-btn" data-id="'.$post_id.'">Dislike</button>';
    echo '<button class="delete-btn" data-id="'.$post_id.'">Delete</button>';
    echo '</div>';
}
?>
