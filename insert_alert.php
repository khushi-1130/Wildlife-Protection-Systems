<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $location = $_POST['location'];
    $message = $_POST['message'];
    $alert_type = $_POST['alert_type'];

    $stmt = $pdo->prepare("INSERT INTO alerts (location, message, alert_type) VALUES (?, ?, ?)");
    $stmt->execute([$location, $message, $alert_type]);

    echo json_encode(["status" => "success", "message" => "Alert created"]);
}
?>
