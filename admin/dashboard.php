<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] !== "admin") {
    header("Location: ../dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$username = $user['name'] ?? 'Admin';

// ── Approve / Reject ──
if (isset($_GET['approve'])) {
    $s = $conn->prepare("UPDATE module_requests SET status='Approved' WHERE id=?");
    $s->bind_param("i", $_GET['approve']);
    $s->execute();
    header("Location: ../admin/dashboard.php");
    exit();
}
if (isset($_GET['reject'])) {
    $s = $conn->prepare("UPDATE module_requests SET status='Rejected' WHERE id=?");
    $s->bind_param("i", $_GET['reject']);
    $s->execute();
    header("Location: ../admin/dashboard.php");
    exit();
}

// Modules (NOW USING GOOGLE DRIVE LINKS FROM DATABASE)
$sql = "SELECT * FROM modules ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) die("Query failed: " . mysqli_error($conn));

$req_result = mysqli_query($conn, "SELECT * FROM module_requests ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="adminhome.css">
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
</head>
<body>

<h2 class="Usernamenigga">Welcome, <?php echo htmlspecialchars($username); ?></h2>

<div class="area2"></div>
<nav class="main-menu">
    <ul>
        <li>
            <a href="add_modules.php">
                <i class="fa fa-home fa-2x"></i>
                <span class="nav-text">Add Modules</span>
            </a>
        </li>
        <li class="has-subnav">
            <a href="manage_users.php">
                <i class="fa fa-globe fa-2x"></i>
                <span class="nav-text">Manage Users</span>
            </a>
        </li>
        <ul class="logoutnigga">
            <li>
                <a href="login.php" id="logOut">
                    <i class="fa fa-power-off fa-2x"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </ul>
</nav>

<hr>

<!-- ── Module Requests (TOP) ── -->
<div class="requests-section">
    <h2>Module Requests</h2>

    <?php if (mysqli_num_rows($req_result) == 0): ?>
        <p>No requests yet.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Module Title</th>
                <th>Requested By</th>
                <th>Role</th>
                <th>Message</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($rq = mysqli_fetch_assoc($req_result)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($rq['module_title']); ?></strong></td>
                <td><?php echo htmlspecialchars($rq['student_name']); ?></td>
                <td><?php echo htmlspecialchars($rq['occupation']); ?></td>
                <td><?php echo htmlspecialchars($rq['message'] ?? '—'); ?></td>
                <td><?php echo date('M j, Y', strtotime($rq['created_at'])); ?></td>
                <td><span class="badge <?php echo $rq['status']; ?>"><?php echo $rq['status']; ?></span></td>
                <td>
                    <?php if ($rq['status'] === 'Pending'): ?>
                        <a href="?approve=<?php echo $rq['id']; ?>" class="btn-approve">✓ Approve</a>
                        <a href="?reject=<?php echo $rq['id']; ?>" class="btn-reject">✗ Reject</a>
                    <?php else: ?>
                        <span style="font-size:12px; color:#888;">Done</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- ── Uploaded Modules (BOTTOM) ── -->
<div class="modules-section">
    <h2>Uploaded Modules</h2>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <p class="empty-modules">No modules uploaded yet.</p>
    <?php endif; ?>

    <div class="modules-grid">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="module-card">
            <div class="module-tag">Module</div>
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p><?php echo htmlspecialchars($row['author']); ?></p>

            <?php if (!empty($row['file_path'])): ?>
                <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">
                    View File
                </a>
            <?php else: ?>
                <p class="no-file">No file uploaded</p>
            <?php endif; ?>

            <form action="delete_modules.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this module?');">
                    Delete
                </button>
            </form>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>