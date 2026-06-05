<?php
include 'db.php';
$input = getJsonInput();

if (isset($input['title']) && isset($input['content']) && isset($input['user_id'])) {
    $title = mysqli_real_escape_string($conn, $input['title']);
    $content = mysqli_real_escape_string($conn, $input['content']);
    $user_id = intval($input['user_id']);

    $sql = "INSERT INTO posts (title, content, user_id) VALUES ('$title', '$content', '$user_id')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Post added successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Something went wrong. Try again!"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
}
?>
