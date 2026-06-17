<?php
include "db.php";

session_start();
if (isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
} else {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vision & Mission – Library Portal</title>
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
     <link rel="stylesheet" type="text/css" href="visionandmission.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-logo-img">
        <img src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Logo">
    </div>
    <ul class="nav-links">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="Courses.php">Courses</a></li>
        <li><a href="resources.php">Modules</a></li>
        <li><a href="about.php" >About</a></li>
    </ul>
    <div class="nav-search">
        <ion-icon name="search-outline"></ion-icon>
        <input type="text" placeholder="Search...">
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-label">
        <ion-icon name="school-outline"></ion-icon>
        BSIT Department
    </div>
    <h1>Our <em>Vision</em> &amp; Mission</h1>
    <p>The guiding principles that shape how we educate, inspire, and prepare the next generation of IT professionals.</p>
</section>

<!-- TABS -->
<div class="tabs-wrap">

    <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab('vision', this)">
            <ion-icon name="eye-outline"></ion-icon> Vision
        </button>
        <button class="tab-btn" onclick="switchTab('mission', this)">
            <ion-icon name="flag-outline"></ion-icon> Mission
        </button>
        <button class="tab-btn" onclick="switchTab('both', this)">
            <ion-icon name="grid-outline"></ion-icon> Both
        </button>
    </div>

    <!-- VISION -->
    <div class="tab-panel active" id="tab-vision">
        <div class="vision-card">
            <div class="vision-card-top">
                <div class="vision-icon-wrap">
                    <ion-icon name="eye-outline"></ion-icon>
                </div>
                <h2>Our Vision</h2>
                <p class="subtitle">Where we aspire to be</p>
            </div>
            <div class="vision-card-body">
                <p class="vision-statement">
                    "To be a leading center of excellence in Information Technology education,
                    producing graduates who are technically competent, innovative, and ethically
                    grounded — ready to contribute meaningfully to the digital society."
                </p>
                <div class="vision-points">
                    <div class="vision-point">
                        <div class="point-icon"><ion-icon name="star-outline"></ion-icon></div>
                        <strong>Excellence</strong>
                        <p>Upholding the highest standards in IT education and practice.</p>
                    </div>
                    <div class="vision-point">
                        <div class="point-icon"><ion-icon name="bulb-outline"></ion-icon></div>
                        <strong>Innovation</strong>
                        <p>Encouraging creative thinking and cutting-edge solutions.</p>
                    </div>
                    <div class="vision-point">
                        <div class="point-icon"><ion-icon name="shield-checkmark-outline"></ion-icon></div>
                        <strong>Integrity</strong>
                        <p>Building ethical, responsible technology professionals.</p>
                    </div>
                    <div class="vision-point">
                        <div class="point-icon"><ion-icon name="globe-outline"></ion-icon></div>
                        <strong>Global Readiness</strong>
                        <p>Preparing graduates for careers in a connected world.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MISSION -->
    <div class="tab-panel" id="tab-mission">
        <div class="mission-header">
            <div class="mission-icon-wrap">
                <ion-icon name="flag-outline"></ion-icon>
            </div>
            <div>
                <h2>Our Mission</h2>
                <p>What we commit to doing every day</p>
            </div>
        </div>
        <p class="mission-intro">
            The BSIT program is committed to delivering quality, relevant, and transformative
            technology education. We nurture students to become well-rounded IT professionals
            who serve communities, industries, and the nation.
        </p>
        <div class="mission-list">
            <div class="mission-item">
                <div class="mission-num">01</div>
                <div class="mission-item-text">
                    <strong>Provide Quality Education</strong>
                    <p>Deliver rigorous, up-to-date curriculum aligned with industry standards and emerging technologies.</p>
                </div>
            </div>
            <div class="mission-item">
                <div class="mission-num">02</div>
                <div class="mission-item-text">
                    <strong>Foster Critical Thinking</strong>
                    <p>Develop analytical and problem-solving abilities to tackle real-world IT challenges effectively.</p>
                </div>
            </div>
            <div class="mission-item">
                <div class="mission-num">03</div>
                <div class="mission-item-text">
                    <strong>Cultivate Professional Values</strong>
                    <p>Instill ethics, teamwork, and social responsibility in every student and future professional.</p>
                </div>
            </div>
            <div class="mission-item">
                <div class="mission-num">04</div>
                <div class="mission-item-text">
                    <strong>Engage Industry &amp; Community</strong>
                    <p>Build partnerships with industry and community organizations to provide practical experience and service.</p>
                </div>
            </div>
            <div class="mission-item">
                <div class="mission-num">05</div>
                <div class="mission-item-text">
                    <strong>Advance Research &amp; Innovation</strong>
                    <p>Encourage scholarly research, creative projects, and technology-driven contributions to society.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTH -->
    <div class="tab-panel" id="tab-both">
        <div class="both-grid">
            <div class="both-card">
                <div class="both-card-head">
                    <ion-icon name="eye-outline"></ion-icon>
                    <h3>Vision</h3>
                </div>
                <div class="both-card-body">
                    <p>"To be a leading center of excellence in IT education, producing graduates who are technically competent, innovative, and ethically grounded."</p>
                    <ul>
                        <li>Center of excellence in IT education</li>
                        <li>Technically competent graduates</li>
                        <li>Innovation and ethical grounding</li>
                        <li>Meaningful digital contribution</li>
                    </ul>
                </div>
            </div>
            <div class="both-card">
                <div class="both-card-head">
                    <ion-icon name="flag-outline"></ion-icon>
                    <h3>Mission</h3>
                </div>
                <div class="both-card-body">
                    <p>"Committed to delivering quality, relevant, and transformative technology education that nurtures well-rounded IT professionals."</p>
                    <ul>
                        <li>Provide quality, updated curriculum</li>
                        <li>Foster critical and analytical thinking</li>
                        <li>Cultivate professional values and ethics</li>
                        <li>Engage industry and community partners</li>
                        <li>Advance research and innovation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- LOGOUT -->
<a href="login.php" class="logout-btn" id="logOut">
    <svg viewBox="0 0 512 512">
        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
    </svg>
    Logout
</a>

<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}
</script>
<script src='script.js'></script>
</body>
</html>