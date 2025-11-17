<?php
$servername = "localhost";
$username = "root"; // default Laragon
$password = "";
$dbname = "user_behavior"; // ubah sesuai DB kamu

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
