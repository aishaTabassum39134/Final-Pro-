<?php
include 'db.php';
$input = getJsonInput();

if (isset($input['username']) && isset($input['email']) && isset($input['password'])) {
    $username = mysqli_real_escape_string($conn, $input['username']);
    $email = mysqli_real_escape_string($conn, $input['email']);
    $password = password_hash($input['password'], PASSWORD_DEFAULT);
    $role = 'user';

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered!"]);
    } else {
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Registration successful!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Something went wrong. Try again!"]);
        }
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
}
?>
