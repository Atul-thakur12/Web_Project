<?php
session_start();
require_once '../classes/Post.php';

$postClass = new Post();

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $postClass->deletePost($id);
}
?>
