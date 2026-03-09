<?php
require "../db_connection.php";
header("Content-Type: application/json");

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id > 0) {
    $sql = "SELECT id, name, email FROM users WHERE id = $user_id";
} else {
    $sql = "SELECT id, name, email FROM users";
}

$result = $con->query($sql);

if ($result && $result->num_rows > 0) {
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    echo json_encode([
        "status" => "success",
        "data" => $users
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
}
?>