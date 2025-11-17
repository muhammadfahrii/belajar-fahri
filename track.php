<?php
include 'koneksi.php';

$data = json_decode(file_get_contents('php://input'), true);

$user_id = $data['user_id'] ?? '';
$page_visited = $data['page_visited'] ?? '';
$button_clicked = $data['button_clicked'] ?? null;
$duration = $data['duration'] ?? 0;

if ($user_id && ($page_visited || $button_clicked || $duration)) {
    $stmt = $conn->prepare("INSERT INTO user_behavior (user_id, page_visited, button_clicked, duration) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $user_id, $page_visited, $button_clicked, $duration);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
echo "Data tracked";
?>
