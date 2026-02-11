<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "notes_db";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("Koneksi gagal");
}
?>
