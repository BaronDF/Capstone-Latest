<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../db.php";
include "cloudinary_config.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';

    // File Validation
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        die("File upload error occurred.");
    }

    $fileName = basename($_FILES['file']['name']);
    $tmpName = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];

    // File Extension
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Allowed Types
    $allowedTypes = ['pdf', 'docx', 'pptx'];

    if (!in_array($fileExt, $allowedTypes)) {
        die("Invalid file type.");
    }

    // Max File Size = 5MB
    $maxSize = 5 * 1024 * 1024;

    if ($fileSize > $maxSize) {
        die("File is too large.");
    }

    // Upload to Cloudinary
    try {

        $uploadResult = $cloudinary->uploadApi()->upload(
            $tmpName,
            [
                'resource_type' => 'raw',
                'folder' => 'modules'
            ]
        );

        // Cloudinary File URL
        $fileUrl = $uploadResult['secure_url'];

        // Save to Database
        $stmt = $conn->prepare("
            INSERT INTO modules (title, author, file_path)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $title, $author, $fileUrl);

        if ($stmt->execute()) {

            echo "Upload successful!";

        } else {

            echo "Database Error: " . $conn->error;
        }

    } catch (Exception $e) {

        echo "Cloudinary Upload Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Module</title>
    <link rel="stylesheet" href="new.css">
     <!-- new icon web site -->
    <link rel= "icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg"type="image/x-icon">
</head>


<body>
    <!--Added a navbar for easy edit-->
<nav class="admin-navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="add_modules.php">Add Modules</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="#" id="logOut" class="logout">Log out</a>
</nav>

<div class="admin_add_modules">

    <form  action="" method="post" enctype="multipart/form-data">
        <img src="" alt="" id="img">
        <input class="pabss" type="text" name="title" placeholder="Title:" required><br>
        <input class="pabss" type="text" name="author" placeholder="Author:" required><br>
        <input  type="file"  id="file" name="file" required><br>
       

        <button onclick="file.click()" type="submit">Add Book</button>
    <script>
        file.onchange = () => {
            img.src = URL.createObjectURL(file.files[0]);
            img.style.display = "block";
            }
    </script>
    </form>

</div>
<div class="starfall">
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
  <div class="falling-star"></div>
</div>
</body>
<script src="script.js"></script>
</html>
