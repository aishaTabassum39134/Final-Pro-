<?php
include 'db.php';
$input = getJsonInput();

if (isset($input['id'])) {
    $id = intval($input['id']);
    $sql = "DELETE FROM posts WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Post deleted successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error deleting post!"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No ID provided"]);
}
?>
