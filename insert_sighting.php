<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $species_name = $_POST['species_name'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $image_url = $_POST['image_url'];
    $reported_by = $_POST['reported_by'];

    $stmt = $pdo->prepare("INSERT INTO wildlife_sightings (species_name, location, description, image_url, reported_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$species_name, $location, $description, $image_url, $reported_by]);

    echo json_encode(["status" => "success", "message" => "Sighting submitted"]);
}
?>
