<?php
header("Content-Type: application/json");
include "koneksi.php";

if (
    !isset($_GET['id']) ||
    !isset($_GET['title']) ||
    !isset($_GET['content'])
) {
    echo json_encode([
        "status" => "error",
        "message" => "id, title, dan content wajib diisi"
    ]);
    exit;
}

$id = $_GET['id'];
$title = $_GET['title'];
$content = $_GET['content'];

$query = "UPDATE notes SET title = ?, content = ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssi", $title, $content, $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "data berhasil diupdate"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "gagal update data"
    ]);
}

$stmt->close();
$conn->close();