<?php
include 'db.php';

$posts_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts");
$posts_count = mysqli_fetch_assoc($posts_result)['total'];

$users_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$users_count = mysqli_fetch_assoc($users_result)['total'];

$comments_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM comments");
$comments_count = mysqli_fetch_assoc($comments_result)['total'];

echo json_encode([
    "status" => "success",
    "data" => [
        "posts" => $posts_count,
        "users" => $users_count,
        "comments" => $comments_count
    ]
]);
?>
