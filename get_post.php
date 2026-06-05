<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT posts.*, users.username FROM posts LEFT JOIN users ON posts.user_id = users.id WHERE posts.id=$id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $post = mysqli_fetch_assoc($result);
        echo json_encode(["status" => "success", "data" => $post]);
    } else {
        echo json_encode(["status" => "error", "message" => "Post not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No ID provided"]);
}
?>
