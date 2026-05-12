<?php
session_start();
include "../db.php";

//Authentication Check 04/20/26
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== "admin") {
    header("Location: ../dashboard.php");
    exit();
}

//Shows Admin Credentials 04/20/26
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_user = $stmt->get_result();
$user = $result_user->fetch_assoc();

$username = $user['name'] ?? 'Admin';

//04/20/26
$sql = "SELECT * FROM modules";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href = "adminhome.css">
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
   
</head><style>

 
    </style>

<body>


<h2 class="Usernamenigga">Welcome, <?php echo htmlspecialchars($username); ?></h2>




 
  </head>
  <body>
    <div class="area2"></div>
    <nav class="main-menu">
<ul>
    <li>
        <a href="add_modules.php">
            <i class="fa fa-home fa-2x"></i>
            <span class="nav-text">
                 Add Modules
            </span>
        </a>
                  
    </li>
     <li class="has-subnav">
        <a href="manage_users.php">
                        <i class="fa fa-globe fa-2x"></i>
                        <span class="nav-text">
                            Manage Users
                        </span>
                    </a>
                    
                </li>
               

            <ul class="logoutnigga">
                <li>
                   <a href="login.php" id="logOut">
                         <i class="fa fa-power-off fa-2x"></i>
                        <span class="nav-text">
                            Logout
                        </span>
                    </a>
                </li>  
            </ul>
        </nav>

<hr>

<!-- Module Section 04/20/26 -->
<?php if (mysqli_num_rows($result) == 0): ?>
    <p>No modules uploaded yet.</p>
<?php endif; ?>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div style="margin: 100px 100px 0px 100px ; padding:50px; border:1px solid #ccc;">

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars($row['author']); ?></p>

        <?php if (!empty($row['file_path'])): ?>
            <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">
                View File
            </a>
        <?php else: ?>
            <p>No file uploaded</p>
        <?php endif; ?>

        <!--Delete Button 05/11/26-->
        <form action="delete_modules.php" method="POST" style="margin-top:20px;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <button 
                type="submit" 
                onclick="return confirm('Are you sure you want to delete this module?');"
                style="background:red; color:white; border:none; padding:10px 15px; cursor:pointer;"
            >
                Delete
            </button>
        </form>

    </div>
<?php endwhile; ?>

<script src="script.js"></script>
</body>
</html>