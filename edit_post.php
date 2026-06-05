<?php
include 'db.php';
$input = getJsonInput();

if (isset($input['id']) && isset($input['title']) && isset($input['content'])) {
    $id = intval($input['id']);
    $title = mysqli_real_escape_string($conn, $input['title']);
    $content = mysqli_real_escape_string($conn, $input['content']);

    $update = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        echo json_encode(["status" => "success", "message" => "Post updated successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Something went wrong!"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
}
?>
