<?php
require_once 'classes/User.php';
$user = new User();

if(isset($_POST['signup'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $age = $_POST['age'];

    // Profile picture is mandatory
    if(!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['name'] == "") {
        $error = "Please upload a profile picture.";
    } else {
        $file = $_FILES['profile_pic'];
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if(!in_array($ext, $allowed)){
            $error = "Only JPG, PNG, GIF files are allowed.";
        } else {
            $profile_pic = uniqid().".".$ext;

            // Ensure folder exists
            $upload_dir = 'uploads/profile_pics/';
            if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            if(move_uploaded_file($file['tmp_name'], $upload_dir.$profile_pic)) {
                // Signup
                if($user->signup($fullname, $email, $password, $age, $profile_pic)) {
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Signup failed. Email may already exist.";
                }
            } else {
                $error = "Failed to upload profile picture.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Sign Up</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="fullname" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="number" name="age" placeholder="Age" required><br>
        <input type="file" name="profile_pic" required><br>
        <button type="submit" name="signup">Sign Up</button>
    </form>
    <p>Already have an account? <a href="index.php">Login</a></p>
</div>
</body>
</html>
