<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['name'];
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $module_title = trim($_POST['module_title'] ?? '');
    $message      = trim($_POST['message'] ?? '');
    $occupation   = trim($_POST['occupation'] ?? '');

    if ($module_title === '') {
        $error = 'Please enter the module title.';
    } elseif ($occupation === '') {
        $error = 'Please select your role.';
    } else {
        $chk = $conn->prepare("SELECT id FROM module_requests WHERE student_name=? AND module_title=? AND status='Pending'");
        $chk->bind_param("ss", $student_name, $module_title);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'You already have a pending request for this module.';
        } else {
            $stmt = $conn->prepare("INSERT INTO module_requests (student_name, module_title, message, occupation) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $student_name, $module_title, $message, $occupation);
            if ($stmt->execute()) {
                $success = 'Your request has been submitted! The admin will review it shortly.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}

$my_requests = $conn->prepare("SELECT * FROM module_requests WHERE student_name=? ORDER BY created_at DESC");
$my_requests->bind_param("s", $student_name);
$my_requests->execute();
$my_result = $my_requests->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Module</title>
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="request_book.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-logo">
       <a href="Vision&Mission.php"><img src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo"></a>
    </div>
    <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="Courses.php">Courses</a></li>
        <li><a href="resources.php">Modules</a></li>
        <li><a href="About.php">About</a></li>
    </ul>
    <a href="login.php" class="nav-logout" title="Logout">
        <svg viewBox="0 0 512 512"><path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/></svg>
    </a>
</nav>

<main class="page">

    <div class="page-header">
        <div>
            <h1>Request a Module</h1>
            <p>Can't find what you need? Ask the admin to add it.</p>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <ion-icon name="checkmark-circle-outline"></ion-icon>
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <ion-icon name="alert-circle-outline"></ion-icon>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Request form -->
    <div class="card">
        <div class="card-title">
            <ion-icon name="book-outline"></ion-icon>
            New Module Request
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Module Title <span style="color:#e05050">*</span></label>
                <input type="text" name="module_title" placeholder="Title of the module you want to request"
                       value="<?= htmlspecialchars($_POST['module_title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Message <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                <textarea name="message" placeholder="Why do you need this module? Any additional details..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                <p class="req-note"><ion-icon name="information-circle-outline"></ion-icon> This helps the admin prioritize your request.</p>
            </div>

            <!-- Role picker -->
            <div class="form-group">
                <label>Role <span style="color:#e05050">*</span></label>
                <div class="role-options">

                    <label class="role-option <?= (($_POST['occupation'] ?? '') === 'Student') ? 'selected' : '' ?>" id="role-student">
                        <input type="radio" name="occupation" value="Student"
                               <?= (($_POST['occupation'] ?? '') === 'Student') ? 'checked' : '' ?> required>
                        <div class="role-icon">
                            <ion-icon name="school-outline"></ion-icon>
                        </div>
                        <div>
                            <div class="role-label">Student</div>
                            <div class="role-desc">Currently enrolled</div>
                        </div>
                        <div class="role-check"></div>
                    </label>

                    <label class="role-option <?= (($_POST['occupation'] ?? '') === 'Teacher') ? 'selected' : '' ?>" id="role-teacher">
                        <input type="radio" name="occupation" value="Teacher"
                               <?= (($_POST['occupation'] ?? '') === 'Teacher') ? 'checked' : '' ?>>
                        <div class="role-icon">
                            <ion-icon name="person-outline"></ion-icon>
                        </div>
                        <div>
                            <div class="role-label">Teacher</div>
                            <div class="role-desc">Faculty member</div>
                        </div>
                        <div class="role-check"></div>
                    </label>

                    <label class="role-option <?= (($_POST['occupation'] ?? '') === 'Non-Student') ? 'selected' : '' ?>" id="role-nonstudent">
                        <input type="radio" name="occupation" value="Non-Student"
                               <?= (($_POST['occupation'] ?? '') === 'Non-Student') ? 'checked' : '' ?>>
                        <div class="role-icon">
                            <ion-icon name="people-outline"></ion-icon>
                        </div>
                        <div>
                            <div class="role-label">Non-Student</div>
                            <div class="role-desc">Guest / Visitor</div>
                        </div>
                        <div class="role-check"></div>
                    </label>

                </div>
            </div>

            <button type="submit" class="submit-btn">
                <ion-icon name="send-outline"></ion-icon>
                Submit Request
            </button>
        </form>
    </div>

    <!-- Request history -->
    <div class="card">
        <div class="card-title">
            <ion-icon name="time-outline"></ion-icon>
            Student and Teacher Requests History
        </div>

        <div class="history-list">
            <?php if ($my_result->num_rows === 0): ?>
                <div class="empty-hist">
                    <ion-icon name="document-outline"></ion-icon>
                    You haven't made any requests yet.
                </div>
            <?php else: ?>
                <?php while ($r = $my_result->fetch_assoc()): ?>
                <div class="hist-item">
                    <div class="hist-bar <?= strtolower($r['status']) ?>"></div>
                    <div class="hist-info">
                        <div class="hist-title"><?= htmlspecialchars($r['module_title']) ?></div>
                        <div class="hist-sub"><?= date('M j, Y', strtotime($r['created_at'])) ?></div>
                    </div>
                    <span class="hist-badge <?= strtolower($r['status']) ?>"><?= ucfirst(strtolower($r['status'])) ?></span>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

</main>

<script>
// Role card toggle highlight
document.querySelectorAll('.role-option input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.role-option').forEach(el => el.classList.remove('selected'));
        radio.closest('.role-option').classList.add('selected');
    });
    // Restore selected state on page reload (PHP checked)
    if (radio.checked) radio.closest('.role-option').classList.add('selected');
});
</script>

</body>
</html>