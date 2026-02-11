<?php
header("Content-Type: application/json");
include "koneksi.php";

if (!isset($_GET['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "id wajib diisi"
    ]);
    exit;
}

$id = $_GET['id'];

$query = "DELETE FROM notes WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "data berhasil dihapus"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "gagal menghapus data"
    ]);
}

$stmt->close();
$conn->close();