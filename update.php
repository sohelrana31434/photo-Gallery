<?php
include 'db.php';

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$old_image = $_POST['old_image'];

if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        if (file_exists($old_image)) {
            unlink($old_image); // delete old file
        }
        $imagePath = $targetFilePath;
    }
} else {
    $imagePath = $old_image;
}

$sql = "UPDATE images SET title='$title', description='$description', image_path='$imagePath' WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
