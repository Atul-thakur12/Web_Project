<?php
session_start();
require_once '../classes/User.php';

$userClass = new User();

if(isset($_POST['user_id'])) {
    $id = $_POST['user_id'];
    $fullname = $_POST['fullname'];
    $age = $_POST['age'];
    $profile_pic = null;

    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != "") {
        $file = $_FILES['profile_pic'];
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)) {
            $profile_pic = uniqid().".".$ext;

            // Ensure folder exists
            if(!is_dir('../uploads/profile_pics')) {
                mkdir('../uploads/profile_pics', 0777, true);
            }

            if(!move_uploaded_file($file['tmp_name'], '../uploads/profile_pics/'.$profile_pic)) {
                $profile_pic = null; // fallback if upload fails
            }
        }
    }

    $userClass->updateProfile($id, $fullname, $age, $profile_pic);
    echo "Profile updated successfully.";
}
?>




