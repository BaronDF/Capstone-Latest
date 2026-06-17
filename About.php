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
    <title>About Us – Library School Portal</title>
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
     <link rel="stylesheet" type="text/css" href="about.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    
</head>
<body>


<nav class="navbarnigga">
    <div class="niggalogo2">
        <a href="Vision&Mission.php"><img  src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo"></a>
    </div>
    <div class="menu">
        <a href="Dashboard.php">Home</a>
        <a href="Courses.php">Courses</a>
        <a href="resources.php">Modules</a>
        <a href="about.php" class="active">About</a>
    </div>
    <div class="boxsearch2">
        <input type="text" placeholder="Search...">
        <span class="search-icon"><ion-icon name="search-outline"></ion-icon></span>
    </div>
</nav>


<div class="hero">
    <div class="hero-eyebrow">Who We Are</div>
    <h1>Empowering Learners<br>Through <span>Knowledge</span></h1>
    <p class="hero-sub">A dedicated digital library portal built to bridge the gap between students and the academic resources they need to succeed.</p>
    <div class="hero-divider"></div>
</div>


<section>
    <div class="container">
        <div class="who-grid">
            <div class="who-text">
                <div class="section-label">Introduction</div>
                <h2 class="section-title">The Library School Portal</h2>
                <p class="section-body">The Library School Portal is a web-based academic platform designed to provide students and educators with seamless access to learning modules, course materials, and curated educational resources — all in one place.</p>
                <p class="section-body" style="margin-top:1rem;">We believe that every student deserves equal access to quality learning materials. Our platform was built to eliminate barriers, organize knowledge, and empower academic growth for every learner in our community.</p>
            </div>
            <div class="who-visual">
                <div class="frame">
                    <ion-icon name="library-outline"></ion-icon>
                </div>
                <div class="badge">
                    <strong>100+</strong>
                    Modules<br>Available
                </div>
            </div>
        </div>
    </div>
</section>


<section>
    <div class="container">
        <div class="section-label">Mission & Purpose</div>
        <h2 class="section-title">Why We Built This</h2>
        <p class="section-body">This platform was created to solve a real problem — students struggling to locate organized, accessible, and up-to-date academic materials in one centralized location.</p>
        <div class="mission-cards">
            <div class="mission-card">
                <div class="icon-wrap"><ion-icon name="bulb-outline"></ion-icon></div>
                <h3>The Problem</h3>
                <p>Students often waste valuable study time searching for scattered resources across multiple platforms with no central hub.</p>
            </div>
            <div class="mission-card">
                <div class="icon-wrap"><ion-icon name="rocket-outline"></ion-icon></div>
                <h3>Our Solution</h3>
                <p>A single, organized portal where all modules, materials, and downloadable resources are categorized and readily accessible.</p>
            </div>
            <div class="mission-card">
                <div class="icon-wrap"><ion-icon name="heart-outline"></ion-icon></div>
                <h3>Our Commitment</h3>
                <p>To continuously improve and expand the platform based on the needs of our students and educators.</p>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section>
    <div class="container">
        <div class="section-label">What We Offer</div>
        <h2 class="section-title">Services & Features</h2>
        <p class="section-body">Everything you need to support your academic journey, available anytime, anywhere.</p>
        <div class="services-list">
            <div class="service-item">
                <ion-icon name="book-outline"></ion-icon>
                <div>
                    <h4>Course Modules</h4>
                    <p>Structured learning modules uploaded and managed by educators, organized by subject and level.</p>
                </div>
            </div>
            <div class="service-item">
                <ion-icon name="download-outline"></ion-icon>
                <div>
                    <h4>Downloadable Materials</h4>
                    <p>Students can download resources and study materials for offline use at their convenience.</p>
                </div>
            </div>
            <div class="service-item">
                <ion-icon name="star-outline"></ion-icon>
                <div>
                    <h4>Rating System</h4>
                    <p>Provide feedback on modules to help educators improve the quality of learning materials.</p>
                </div>
            </div>
            <div class="service-item">
                <ion-icon name="search-outline"></ion-icon>
                <div>
                    <h4>Smart Search</h4>
                    <p>Quickly find courses, modules, and resources using our built-in search functionality.</p>
                </div>
            </div>
            <div class="service-item">
                <ion-icon name="people-outline"></ion-icon>
                <div>
                    <h4>Student Accounts</h4>
                    <p>Personalized access with secure login so students can manage their own learning experience.</p>
                </div>
            </div>
            <div class="service-item">
                <ion-icon name="send-outline"></ion-icon>
                <div>
                    <h4>Resource Requests</h4>
                    <p>Students can request specific materials or resources through the Request Now feature.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TEAM -->
<section>
    <div class="container">
        <div class="section-label">The People Behind It</div>
        <h2 class="section-title">Meet the Team</h2>
        <p class="section-body">Our platform was built and is maintained by a passionate team dedicated to improving the student learning experience.</p>
        <div class="team-grid">

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/513320974_4005345539779414_3547152075077399721_n.jpg" alt="Baron De la Fuente">
                </div>
                <h4>Baron De la Fuente</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/647759925_1263665122370207_3602633626749600837_n.jpg" alt="Dave Paborito">
                </div>
                <h4>Dave Paborito</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/658697867_2389224154928724_8810238729810476739_n.jpg" alt="Nino Pamintuan">
                </div>
                <h4>Nino Pamintuan</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/592739940_1932504483995738_57035505206620203_n.jpg" alt="Jeophro Hidocos">
                </div>
                <h4>Jeophro Hidocos</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/download.jpg" alt="John Paul Rosario">
                </div>
                <h4>John Paul Rosario</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/451751531_2795747663931675_4199427829842417165_n.jpg" alt="Frank Michael Briguez">
                </div>
                <h4>Frank Michael Briguez</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar team-avatar--icon">
                   <img src="image only/440474797_3825537914360318_3744688182112024127_n.jpg" alt="Victorino Lacbayen">
                </div>
                <h4>Victorino Lacbayen</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/639713633_2508730449544587_4540330766289548993_n.jpg" alt="Ar-j Bautista">
                </div>
                <h4>Ar-j Bautista</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/661684554_2869248820093795_3560518700304749320_n.jpg" alt="Genesis Jacobe">
                </div>
                <h4>Genesis Jacobe</h4>
            </div>

            <div class="team-card">
                <div class="team-avatar">
                    <img src="image only/664792706_2501720956933298_4575115053251900470_n.jpg" alt="Jaeze Nhoken Jocson">
                </div>
                <h4>Jaeze Nhoken Jocson</h4>
            </div>

        </div>
    </div>
</section>

<!-- Vision update may 5 2026 -->
<section>
    <div class="container">
        <div class="vision-box">
            <div>
                <div class="section-label">Goals & Vision</div>
                <h2 class="section-title">Where We're Headed</h2>
                <p class="section-body">We envision a future where every student has frictionless access to the resources they need — anytime, on any device, with zero barriers.</p>
            </div>
            <ul class="vision-goals">
                <li>Expand module library across all subject areas</li>
                <li>Launch a mobile-friendly version of the portal</li>
                <li>Introduce a student progress tracking system</li>
                <li>Enable real-time collaboration between students</li>
                <li>Integrate AI-powered resource recommendations</li>
                <li>Partner with more educators and institutions</li>
            </ul>
        </div>
    </div>
</section>

<!-- contact  may 5 2026 -->
<section>
    <div class="container">
        <div class="section-label">Get in Touch</div>
        <h2 class="section-title">Contact Information</h2>
        <p class="section-body">Have questions, suggestions, or need support? We'd love to hear from you.</p>
        <div class="contact-grid">
            <div class="contact-card">
                <ion-icon name="mail-outline"></ion-icon>
                <h4>Email</h4>
                <a href="mailto:IcasMacoy13@gmail.com">IcasMacoy13@gmail.com</a>
            </div>
            <div class="contact-card">
                <ion-icon name="logo-facebook"></ion-icon>
                <h4>Facebook</h4>
                <a href="https://www.facebook.com/icasmacoy.ph" target="_blank">ICAS Philippines – Marcos Highway</a>
            </div>
            <div class="contact-card">
                <ion-icon name="location-outline"></ion-icon>
                <h4>Location</h4>
                <a href="https://www.google.com/maps/place/ICAS+Philippines/@14.6206372,121.1028228,19.96z/data=!4m6!3m5!1s0x3397b9d00b7e6e9b:0x62f33939e87bf876!8m2!3d14.6206385!4d121.1026778!16s%2Fg%2F11gh9pz822?entry=ttu&g_ep=EgoyMDI2MDYwMS4wIKXMDSoASAFQAw%3D%3D">Marikina City, Philippines</a>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<div class="about-footer">
    &copy; <?php echo date('Y'); ?> Library School Portal. All rights reserved.
</div>

<!-- LOGOUT -->
<a href="login.php" class="logout" id="logOut">
    <svg viewBox="0 0 512 512">
        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
    </svg>
    Logout
</a>
 
<script src="script.js"></script>
</body>
</html>