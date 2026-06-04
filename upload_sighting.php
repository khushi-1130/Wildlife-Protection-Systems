<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $location = htmlspecialchars($_POST['location']);
    $animal = htmlspecialchars($_POST['animal']);

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = basename($_FILES['image']['name']);
        $imageExt = pathinfo($imageName, PATHINFO_EXTENSION);
        $newImageName = uniqid('animal_', true) . '.' . $imageExt;

        $uploadDir = 'uploads/';
        $imagePath = $uploadDir . $newImageName;

        // Create upload directory if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Move uploaded file to the uploads folder
        if (move_uploaded_file($imageTmpPath, $imagePath)) {
            $conn = getConnection();
            $stmt = $conn->prepare("INSERT INTO animal_sightings (name, location, animal, image_path) VALUES (?, ?, ?, ?)");
            
            try {
                $stmt->execute([$name, $location, $animal, $imagePath]);
                header("Location: animal_rescue.php?success=1");
                exit();
            } catch(PDOException $e) {
                header("Location: animal_rescue.php?error=1");
                exit();
            }
        } else {
            header("Location: animal_rescue.php?error=2");
            exit();
        }
    } else {
        header("Location: animal_rescue.php?error=3");
        exit();
    }
}

header("Location: animal_rescue.php");
exit();
?>