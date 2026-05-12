<?php //Updated Code 05/11/26
include '../db.php';

    if (isset($_POST['id'])) {

    $id = intval($_POST['id']);
    $query = "SELECT file_path FROM modules WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['file_path']) && file_exists("../" . $row['file_path'])) {
            unlink("../" . $row['file_path']);
        }
    }
     $deleteQuery = "DELETE FROM modules WHERE id = $id";
     mysqli_query($conn, $deleteQuery);
    }
        header("Location: dashboard.php");
        exit;
?>