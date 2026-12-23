<?php
if (isset($_POST['upload'])) {
    $name = $_POST['name'];
    $id = $_POST['id'];
    $department = $_POST['department'];

    $file = $_FILES['image'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $tempName = $file['tmp_name'];
    $fileType = $file['type'];

    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (!in_array($extension, $allowed)) {
        echo "Only JPG, JPEG and PNG files are allowed.";
    } elseif ($fileSize > 2 * 1024 * 1024) {
        echo "File size must be less than 2 MB.";
    } elseif ($file['error'] != 0) {
        echo "File upload failed.";
    } else {
        $newName = time() . "." . $extension;

        move_uploaded_file($tempName, __DIR__ . "/uploads/" . $newName);

        echo "<h2>Image Uploaded Successfully</h2>";
        echo "Student Name: " . htmlspecialchars($name) . "<br>";
        echo "Student ID: " . htmlspecialchars($id) . "<br>";
        echo "Department: " . htmlspecialchars($department) . "<br>";
        echo "File Name: " . htmlspecialchars($fileName) . "<br>";
        echo "File Size: " . $fileSize . " bytes<br>";
        echo "Temporary Location: " . htmlspecialchars($tempName) . "<br>";
        echo "File Type: " . htmlspecialchars($fileType);
    }
}
?>

<h2>Student Image Upload</h2>

<form method="POST" enctype="multipart/form-data">
    Student Name:
    <input type="text" name="name" required><br><br>

    Student ID:
    <input type="text" name="id" required><br><br>

    Department:
    <input type="text" name="department" required><br><br>

    Profile Image:
    <input type="file" name="image" required><br><br>

    <button type="submit" name="upload">Upload</button>
</form>
