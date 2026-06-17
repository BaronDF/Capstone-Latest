<!--04/20/26-->
<!DOCTYPE html>
<html>
<head>  
    <meta charset="utf-8";>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel ="stylesheet" type = "text/css" href="forgotnigga.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body class="forgot-body">
 
    <!-- decorative circles -->
    <div class="forgot-circle1"></div>
    <div class="forgot-circle2"></div>
 
    <div class="forgot-wrapper">
 
        <!-- icon -->
        <div class="forgot-icon">
            <i class="ti ti-lock-open"></i>
        </div>
 
        <h1 class="forgot-title">Forgot Password?</h1>
        <p class="forgot-sub">No worries! Enter your email and we'll send you a reset link.</p>
 
        <form class="nino" method="POST" action="send_reset.php">
 
            <div class="forgot-field">
                <i class="ti ti-mail"></i>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
 
            <button type="submit" class="forgot-btn">Send Reset Link</button>
 
            <a href="login.php" class="forgot-back">
                <i class="ti ti-arrow-left"></i> Back to Login
            </a>
 
        </form>
 
    </div>
 
</body>
</html>