<?php
header("Content-Type: application/json");
include "database.php";

$title = isset($_GET['title']) ? trim($_GET['title']) : '';
$content = isset($_GET['content']) ? trim($_GET['content']) : '';

if ($title == '' || $content == '') {
    echo json_encode([
        "status" => "error",
        "message" => "title dan content wajib diisi"
    ]);
    exit;
}

$query = "INSERT INTO notes (title, content) VALUES ('$title', '$content')";
$result = mysqli_query($conn, $query);

if ($result) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}