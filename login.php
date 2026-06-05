<?php
include 'db.php';
$input = getJsonInput();

if (isset($input['email']) && isset($input['password'])) {
    $email = mysqli_real_escape_string($conn, $input['email']);
    $password = $input['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            // For a static site, we return the user data to be stored in localStorage
            // In a real prod app, use JWT tokens.
            echo json_encode([
                "status" => "success",
                "user" => [
                    "id" => $user['id'],
                    "username" => $user['username'],
                    "role" => $user['role']
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing credentials"]);
}
?>
