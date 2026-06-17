<?php 
include "db.php";

session_start();
if (!isset($_SESSION['user_id'])){
  header("Location: login.php");
    exit();
}
  
?>
  <!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BSIT - Courses</title>
    <link rel="stylesheet" type="text/css" href="courses.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
</head>

<body>

  <nav class="navbar">
    <div class="nav-logo">
      <div class="nav-logo-img">
        <a href="Vision&Mission.php"><img  src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo"></a>
      </div>
     
    </div>
    <ul class="nav-links">
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="Courses.php" class="active">Courses</a></li>
      <li><a href="resources.php">Modules</a></li>
      <li><a href="About.php">About</a></li>
    </ul>
    <div class="nav-search">
      <ion-icon class="search-icon" name="search-outline"></ion-icon>
      <input type="text" placeholder="Search...">
    </div>
  </nav>

  <section class="hero">
    <div class="hero-badge"><span>BSIT Program</span></div>
    <h1 class="hero-title">
      Bachelor of Science in<br>
      <em>Information Technology</em>
    </h1>
    <p class="hero-desc">
      Build strong technical, analytical, and problem-solving skills. Design and develop
      websites, applications, and database systems that power the digital world.
    </p>
   <a href = "enroll.php"> <button class="hero-enroll">Enroll Now</button></a>
  </section>

  <div class="content">

    <div class="section-label">What You'll Learn</div>
    <h2 class="section-title">Core Specializations</h2>
    <p class="section-sub">
      Explore the three pillars of the BSIT curriculum — each track builds practical
      expertise for modern IT careers.
    </p>

    <div class="cards">

      <div class="card">
        <div class="card-top"></div>
        <div class="card-body">
          <div class="card-icon">🌐</div>
          <h3>Networking &amp; Systems</h3>
          <p>
            Set up, configure, and maintain computer networks essential for communication
            and data sharing. Troubleshoot hardware and software issues and simulate
            professional IT environments through real-world projects.
          </p>
        </div>
        <div class="card-footer">
          <a href="https://www.geeksforgeeks.org/computer-networks/basics-computer-networking/">Learn More <ion-icon name="arrow-forward-outline"></ion-icon></a>
        </div>
      </div>

      <div class="card">
        <div class="card-top alt1"></div>
        <div class="card-body">
          <div class="card-icon">🔐</div>
          <h3>Cybersecurity &amp; Analysis</h3>
          <p>
            Explore cybersecurity strategies to protect systems from threats, system
            analysis and design to plan effective IT solutions, and emerging technologies
            that shape the future of the digital world.
          </p>
        </div>
        <div class="card-footer">
          <a href="https://www.coursera.org/articles/cybersecurity-analyst-job-guide?msockid=0ec6e158762564d83827f799777d65f4">Learn More <ion-icon name="arrow-forward-outline"></ion-icon></a>
        </div>
      </div>

      <div class="card">
        <div class="card-top alt2"></div>
        <div class="card-body">
          <div class="card-icon">💻</div>
          <h3>Web &amp; App Development</h3>
          <p>
            Learn to design and develop websites and applications using modern programming
            languages and frameworks. Create functional, user-friendly digital systems
            and manage databases securely and efficiently.
          </p>
        </div>
        <div class="card-footer">
          <a href="https://fabbuilder.com/blogs/web-application-development-guide/">Learn More <ion-icon name="arrow-forward-outline"></ion-icon></a>
        </div>
      </div>

    </div>

    <div class="about-strip">
      <div class="about-strip-text">
        <h4>Ready to start your IT journey?</h4>
        <p>
          Join hundreds of students building careers in networking, cybersecurity,
          and development. Enroll today and take the first step.
        </p>
      </div>
      <button class="about-strip-btn">Get Started →</button>
    </div>

  </div>

  <a href="login.php" class="logout-btn" id="logOut">
    <div class="sign">
      <svg viewBox="0 0 512 512">
        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
      </svg>
    </div>
    <div class="text">Logout</div>
  </a>

  <script src="script.js"></script>

</body>
</html>