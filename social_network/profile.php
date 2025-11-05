<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'classes/User.php';
require_once 'classes/Post.php';

$userClass = new User();
$postClass = new Post();

$user = $userClass->getUserById($_SESSION['user_id']);
$posts = $postClass->getPostsByUser($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($user['fullname']); ?></h2>
    <img src="uploads/profile_pics/<?php echo htmlspecialchars($user['profile_pic']); ?>" 
         width="100" 
         alt="Profile Picture">

    <!-- Update Profile -->
    <h3>Update Profile</h3>
    <form id="updateProfileForm" enctype="multipart/form-data">
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required><br>
        <input type="number" name="age" value="<?php echo htmlspecialchars($user['age']); ?>" required><br>
        <input type="file" name="profile_pic"><br>
        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
        <button type="submit">Update Profile</button>
    </form>

    <!-- Add Post -->
    <h3>Add Post</h3>
    <form id="postForm" enctype="multipart/form-data">
        <textarea name="description" placeholder="What's on your mind?" required></textarea><br>
        <input type="file" name="post_image"><br>
        <button type="submit">Post</button>
    </form>

    <!-- Posts Section -->
    <h3>Your Posts</h3>
    <div id="posts">
        <?php while($post = $posts->fetch_assoc()): ?>
            <div class="post" id="post-<?php echo $post['id']; ?>">
                <p><?php echo htmlspecialchars($post['description']); ?></p>
                <?php if($post['image']): ?>
                    <img src="uploads/post_images/<?php echo htmlspecialchars($post['image']); ?>" width="200" alt="Post Image">
                <?php endif; ?>
                <p>Likes: <span class="like-count"><?php echo $post['likes']; ?></span> 
                   Dislikes: <span class="dislike-count"><?php echo $post['dislikes']; ?></span></p>
                <button class="like-btn" data-id="<?php echo $post['id']; ?>">Like</button>
                <button class="dislike-btn" data-id="<?php echo $post['id']; ?>">Dislike</button>
                <button class="delete-btn" data-id="<?php echo $post['id']; ?>">Delete</button>
            </div>
        <?php endwhile; ?>
    </div>

    <a href="logout.php">Logout</a>
</div>

<script src="js/script.js"></script>
</body>
</html>
