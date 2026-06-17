<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $title  = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $driveLink = $_POST['drive_link'] ?? '';

    if (empty($title) || empty($author) || empty($driveLink)) {
        die("All fields are required.");
    }

    // Validate Google Drive link
    if (!str_contains($driveLink, "drive.google.com")) {
        die("Invalid Google Drive link.");
    }

    // Normalize link (convert share link to view link if needed)
    if (str_contains($driveLink, "/file/d/")) {
        preg_match('/\/d\/(.*?)\//', $driveLink, $matches);
        $fileId = $matches[1] ?? '';

        if ($fileId) {
            $driveLink = "https://drive.google.com/file/d/$fileId/view";
        }
    }

    $stmt = $conn->prepare("
        INSERT INTO modules (title, author, file_path)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param("sss", $title, $author, $driveLink);

    if ($stmt->execute()) {
        echo "Module added successfully";
    } else {
        echo "DB Error: " . $stmt->error;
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
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
</head>

<body>

<nav class="admin-navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="add_modules.php">Add Modules</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="#" id="logOut" class="logout">Log out</a>
</nav>

<div class="admin_add_modules">

    <form action="" method="post">

        <input class="pabss" type="text" name="title" placeholder="Title:" required><br>

        <input class="pabss" type="text" name="author" placeholder="Author:" required><br>

        <input class="pabss" type="text" name="drive_link" placeholder="Google Drive Link:" required><br>

        <button type="submit">Add Module</button>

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
</div>

</body>

<script src="script.js"></script>
</html>
