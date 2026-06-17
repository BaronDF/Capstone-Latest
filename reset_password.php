<?php
include "db.php";
session_start();

date_default_timezone_set('Asia/Manila');

// Syncing MYSQL Timezone 04-22-26
$conn->query("SET time_zone = '+08:00'");

// ✅ Validate token
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid request.");
}

$rawToken = $_GET['token'];
$hashedToken = hash("sha256", $rawToken);

// Validate token and Expiry directly in SQL  04-22-26
$stmt = $conn->prepare("
    SELECT id 
    FROM users 
    WHERE reset_token = ? 
    AND reset_expires > NOW() 
    LIMIT 1
");
$stmt->bind_param("s", $hashedToken);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Invalid or expired token.");
}

$user = $result->fetch_assoc();

$error = "";

// ✅ Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // ✅ Validation
    if (empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ✅ Update password + invalidate token
        $stmt = $conn->prepare("
            UPDATE users 
            SET password = ?, reset_token = NULL, reset_expires = NULL 
            WHERE id = ?
        ");
        $stmt->bind_param("si", $hashedPassword, $user['id']);
        $stmt->execute();

        // Optional: destroy session
        session_destroy();

        echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Password Reset</title>
    <link rel='stylesheet' type='text/css' href='style.css'>
    <link href='https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap' rel='stylesheet'>
    <style>
        body { background: #eef5ee; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }
        .success-card { background: #fff; border-radius: 14px; padding: 48px 40px; text-align: center; box-shadow: 0 4px 24px rgba(26,77,46,0.10); border: 1px solid rgba(26,77,46,0.08); max-width: 380px; width: 90%; }
        .success-icon { width: 64px; height: 64px; background: #eef5ee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 28px; }
        .success-card h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #1a3320; margin-bottom: 10px; }
        .success-card p { font-size: 13px; color: #5a7a64; line-height: 1.7; margin-bottom: 28px; }
        .success-card a { display: inline-block; background: #1a4d2e; color: #fff; text-decoration: none; border-radius: 7px; padding: 12px 28px; font-size: 13px; font-weight: 600; letter-spacing: 0.06em; transition: background 0.2s; }
        .success-card a:hover { background: #235e38; }
    </style>
</head>
<body>
    <div class='success-card'>
        <div class='success-icon'>✅</div>
        <h2>Password Reset!</h2>
        <p>Your password has been successfully updated. You can now log in with your new password.</p>
        <a href='login.php'>Go to Login</a>
    </div>
</body>
</html>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link rel="stylesheet" type="text/css" href="reset_password.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
</head>
<body>

<div class="reset-card">

    <div class="card-icon">🔐</div>
    <h2>Reset Password</h2>
    <p class="subtitle">Enter your new password below.<br>Must be at least 6 characters.</p>

    <?php if (!empty($error)): ?>
        <div class="error-msg">⚠ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="field-group">
            <label for="password">New Password</label>
            <div class="field-wrap">
                <input type="password" id="password" name="password" placeholder="Enter new password" required>
                <span class="toggle-pw" onclick="togglePw('password', this)">👁</span>
            </div>
            <p class="hint">Minimum 6 characters</p>
        </div>

        <div class="field-group">
            <label for="confirm_password">Confirm Password</label>
            <div class="field-wrap">
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                <span class="toggle-pw" onclick="togglePw('confirm_password', this)">👁</span>
            </div>
        </div>

        <div class="divider"></div>

        <button type="submit" class="submit-btn">Update Password</button>

    </form>

    <div class="back-link">
        <a href="login.php">← Back to Login</a>
    </div>

</div>

<script>
    function togglePw(fieldId, icon) {
        const input = document.getElementById(fieldId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = '🙈';
        } else {
            input.type = 'password';
            icon.textContent = '👁';
        }
    }
</script>

</body>
</html>