<?php
include 'db.php';

$sql = "SELECT posts.*, users.username 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.id 
        ORDER BY posts.id DESC";

$result = mysqli_query($conn, $sql);
$posts = [];

if ($result) {
    while($row = mysqli_fetch_assoc($result)){
        $posts[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $posts]);
?>
