<?php
include "db.php";

session_start();
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header("Location: login.php");
    exit();
}

// Fetch all modules
$modules = [];
$result = $conn->query("SELECT * FROM modules ORDER BY title ASC");
while ($row = $result->fetch_assoc()) {
    $modules[] = $row;
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['module_image']) && isset($_POST['module_id'])) {
    $mod_id = intval($_POST['module_id']);
    $file   = $_FILES['module_image'];
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (in_array($file['type'], $allowed) && $file['error'] === 0) {
        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'uploads/module_img_' . $mod_id . '_' . time() . '.' . $ext;
        if (!is_dir('uploads')) mkdir('uploads', 0755, true);
        if (move_uploaded_file($file['tmp_name'], $filename)) {
            $stmt = $conn->prepare("UPDATE modules SET image=? WHERE id=?");
            $stmt->bind_param("si", $filename, $mod_id);
            $stmt->execute();
        }
    }
    header("Location: resources.php?id=$mod_id");
    exit();
}

// Get selected module by ID
$selected = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM modules WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $selected = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources – Library Portal</title>
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="resources.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
</head>
<body>

<!-- NAV -->
<nav class="navbarnigga">
    <div class="niggalogo2">
        <img src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo">
    </div>
    <div class="menu">
        <a href="dashboard.php">Home</a>
        <a href="Courses.php">Courses</a>
        <a href="resources.php" class="active">Modules</a>
        <a href="about.php">About</a>
    </div>
    <div class="boxsearch2">
        <input type="text" placeholder="Search...">
        <span class="search-icon"><ion-icon name="search-outline"></ion-icon></span>
    </div>
</nav>

<div class="resources-wrap">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>All Modules</h2>
            <p><?= count($modules) ?> module<?= count($modules) !== 1 ? 's' : '' ?> available</p>
        </div>
        <div class="sidebar-search">
            <input type="text" id="sidebarSearch" placeholder="Search modules..." oninput="filterModules(this.value)">
        </div>
        <div class="module-list" id="moduleList">
            <?php if (empty($modules)): ?>
                <div class="no-modules">No modules uploaded yet.</div>
            <?php else: ?>
                <?php foreach ($modules as $mod): ?>
                    <a href="resources.php?id=<?= $mod['id'] ?>"
                       class="module-item <?= (isset($selected) && $selected['id'] == $mod['id']) ? 'active' : '' ?>">
                        <div class="icon-box">
                            <ion-icon name="document-text-outline"></ion-icon>
                        </div>
                        <div class="info">
                            <strong><?= htmlspecialchars($mod['title']) ?></strong>
                            <span><?= htmlspecialchars($mod['author']) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <?php if (!$selected): ?>
            <div class="empty-state">
                <ion-icon name="book-outline"></ion-icon>
                <h3>Select a Module</h3>
                <p>Click any module on the left to view its details.</p>
            </div>
        <?php else: ?>
            <div class="module-card">
                <div class="tag">
                    <ion-icon name="document-text-outline"></ion-icon>
                    Module
                </div>
                <h2><?= htmlspecialchars($selected['title']) ?></h2>
                <div class="author">
                    <ion-icon name="person-outline"></ion-icon>
                    <?= htmlspecialchars($selected['author']) ?>
                </div>

                <!-- IMAGE (clickable to upload) -->
                <form method="POST" enctype="multipart/form-data" id="imgForm">
                    <input type="hidden" name="module_id" value="<?= $selected['id'] ?>">
                    <input type="file" name="module_image" id="imgInput" accept="image/*" style="display:none" onchange="document.getElementById('imgForm').submit()">
                    <div class="module-img-wrap <?= !empty($selected['image']) && file_exists($selected['image']) ? 'has-img' : '' ?>"
                         onclick="document.getElementById('imgInput').click()">
                        <?php if (!empty($selected['image']) && file_exists($selected['image'])): ?>
                            <img src="<?= htmlspecialchars($selected['image']) ?>" alt="Module cover">
                            <div class="img-overlay">
                                <ion-icon name="camera-outline"></ion-icon>
                                Change Image
                            </div>
                        <?php else: ?>
                            <div class="no-img">
                                <ion-icon name="image-outline"></ion-icon>
                                <span>Click to upload an image</span>
                                <small>JPG, PNG, GIF, WEBP supported</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- DESCRIPTION -->
                <?php if (!empty($selected['description'])): ?>
                    <p class="description"><?= nl2br(htmlspecialchars($selected['description'])) ?></p>
                <?php endif; ?>

                <!-- BUTTONS -->
                <div class="btn-row">
                    <a href="<?= htmlspecialchars($selected['file_path']) ?>" download class="btn-download">
                        <ion-icon name="download-outline"></ion-icon>
                        Download
                    </a>
                    <a href="<?= htmlspecialchars($selected['file_path']) ?>" target="_blank" class="btn-read">
                        <ion-icon name="book-outline"></ion-icon>
                        Read
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </main>

</div>

<!-- LOGOUT -->
<a href="login.php" class="logout" id="logOut">
    <svg viewBox="0 0 512 512">
        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
    </svg>
    Logout
</a>

<script>
function filterModules(query) {
    const items = document.querySelectorAll('.module-item');
    query = query.toLowerCase();
    items.forEach(item => {
        const title = item.querySelector('strong').textContent.toLowerCase();
        const author = item.querySelector('span').textContent.toLowerCase();
        item.style.display = (title.includes(query) || author.includes(query)) ? 'flex' : 'none';
    });
}
</script>

</body>
</html>