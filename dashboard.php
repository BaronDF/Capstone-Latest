<?php 
include "db.php";

session_start();
if (!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home — Dashboard</title>
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <link rel="stylesheet" href="home.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-logo">
        <a href="Vision&Mission.php">
            <img src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo">
        </a>
        <span class="navbar-brand">ICASLibrary</span>
    </div>

    <ul class="nav-links">
        <li><a href="dashboard.php" class="active">Home</a></li>
        <li><a href="Courses.php">Courses</a></li>
        <li><a href="resources.php">Modules</a></li>
        <li><a href="About.php">About</a></li>
    </ul>

    <div class="nav-right">
        <div class="search-wrap">
            <ion-icon name="search-outline"></ion-icon>
            <input type="text" placeholder="Search...">
        </div>
        <a href="login.php" class="logout-btn" id="logOut" title="Log out">
            <svg viewBox="0 0 512 512">
                <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
            </svg>
        </a>
    </div>
</nav>

<!-- Page -->
<main class="page">

    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h1>
        <p class="page-subtitle">Here's what's happening with your schedule today.</p>
    </div>

    <!-- User info chips -->
    <div class="user-strip">
        <span class="user-chip">
            <ion-icon name="id-card-outline"></ion-icon>
            ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?>
        </span>
        <span class="user-chip">
            <ion-icon name="person-outline"></ion-icon>
            <?php echo htmlspecialchars($_SESSION['name']); ?>
        </span>
        <span class="user-chip">
            <ion-icon name="shield-checkmark-outline"></ion-icon>
            <?php echo htmlspecialchars($_SESSION['role']); ?>
        </span>
    </div>

    <div class="grid">

        <!-- Schedule card -->
        <div class="card grid-full">
            <div class="card-header">
                <span class="card-title">
                    <ion-icon name="calendar-outline"></ion-icon>
                    Class Schedule
                </span>
                <div class="schedule-tabs">
                    <button class="tab-btn active" onclick="switchTab(this,'today')">Today</button>
                    <button class="tab-btn" onclick="switchTab(this,'tomorrow')">Tomorrow</button>
                    <button class="tab-btn" onclick="switchTab(this,'week')">This Week</button>
                </div>
            </div>
            <div class="schedule-list" id="scheduleList"></div>
        </div>

        <!-- Rating card -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <ion-icon name="star-outline"></ion-icon>
                    Rate Your Experience
                </span>
            </div>
            <p class="rating-label">How satisfied are you with today's schedule?</p>
            <div class="rating-group">
                <div class="rating-row">
                    <input type="radio" name="rate" id="r5" value="5">
                    <label for="r5"><div class="radio-dot"></div><span class="emoji">😄</span><span class="rating-text">Very Satisfied</span></label>
                </div>
                <div class="rating-row">
                    <input type="radio" name="rate" id="r4" value="4">
                    <label for="r4"><div class="radio-dot"></div><span class="emoji">🙂</span><span class="rating-text">Somewhat Satisfied</span></label>
                </div>
                <div class="rating-row">
                    <input type="radio" name="rate" id="r3" value="3">
                    <label for="r3"><div class="radio-dot"></div><span class="emoji">😐</span><span class="rating-text">Neutral</span></label>
                </div>
                <div class="rating-row">
                    <input type="radio" name="rate" id="r2" value="2">
                    <label for="r2"><div class="radio-dot"></div><span class="emoji">😕</span><span class="rating-text">Dissatisfied</span></label>
                </div>
                <div class="rating-row">
                    <input type="radio" name="rate" id="r1" value="1">
                    <label for="r1"><div class="radio-dot"></div><span class="emoji">😞</span><span class="rating-text">Very Dissatisfied</span></label>
                </div>
            </div>
            <button class="submit-rating" onclick="submitRating()">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
                Submit Rating
            </button>
        </div>

        <!-- Request card -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <ion-icon name="document-text-outline"></ion-icon>
                    Request a Module
                </span>
            </div>
            <p class="request-body">
                Can't find what you need? Submit a request and our librarians will source it for you as soon as possible.
            </p>
            <a href="request_book.php" class="request-btn">
                Request Now
                <svg viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </a>
        </div>

    </div><!-- /grid -->
</main>

<script>
const scheduleData = {
    today: [
        { time: '7:30\nAM',  subject: 'Non-academic', room: 'none · none',  color: 'green', status: 'done' },
        { time: '9:00\nAM',  subject: 'Non-academic', room: 'none · none',  color: '',      status: 'done' },
        { time: '11:00\nAM', subject: 'Non-academic', room: 'none · none',  color: 'blue',  status: 'done' },
        { time: '1:00\nPM',  subject: 'Non-academic', room: 'none',         color: 'green', status: 'done' },
        { time: '3:00\nPM',  subject: 'Non-academic', room: 'none',         color: 'red',   status: 'done' },
    ],
    tomorrow: [
        { time: '7:30\nAM',            subject: 'Non-academic',       room: 'none',                    color: 'blue',  status: 'ongoing'  },
        { time: '9:00\nAM',            subject: 'Non-academic',       room: 'none',                    color: '',      status: 'upcoming' },
        { time: '1:00 PM\n– 4:00 PM',  subject: 'Technopreneurship', room: '203 · Mr. Jaypee Cahapay', color: 'green', status: 'upcoming' },
    ],
    week: [
        { time: 'Mon', subject: 'Technopreneurship',                      room: '203 classes', color: '',      status: 'upcoming' },
        { time: 'Tue', subject: 'Web Development — Event Driven',         room: 'Comlab',      color: 'blue',  status: 'upcoming' },
        { time: 'Wed', subject: 'Computer Graphics Programming',          room: 'Comlab',      color: 'green', status: 'upcoming' },
        { time: 'Thu', subject: 'General Psychology',                     room: 'Zoom',        color: 'red',   status: 'upcoming' },
        { time: 'Fri', subject: 'No Class',                               room: '—',           color: 'blue',  status: 'Noclass'  },
        { time: 'Sat', subject: 'Rizal Life & Works',                     room: '203',         color: '',      status: 'upcoming' },
        { time: 'Sat', subject: 'IT Capstone Project 1',                  room: '202',         color: '',      status: 'upcoming' },
        { time: 'Sun', subject: 'No Class',                               room: '—',           color: 'blue',  status: 'NoCLASS'  },
    ],
};

const badgeMap = {
    ongoing:  '<span class="sched-badge badge-ongoing">Ongoing</span>',
    upcoming: '<span class="sched-badge badge-upcoming">Upcoming</span>',
    done:     '<span class="sched-badge badge-done">Done</span>',
    Noclass:  '<span class="sched-badge badge-Noclass">No Class</span>',
    NoCLASS:  '<span class="sched-badge badge-NoCLASS">No Class</span>',
};

function renderSchedule(tab) {
    const items = scheduleData[tab];
    if (!items.length) {
        document.getElementById('scheduleList').innerHTML =
            '<div class="empty-state"><ion-icon name="calendar-outline"></ion-icon>No schedule for this period.</div>';
        return;
    }
    document.getElementById('scheduleList').innerHTML = items.map(item => `
        <div class="schedule-item">
            <div class="sched-time">${item.time}</div>
            <div class="sched-bar ${item.color}"></div>
            <div class="sched-info">
                <div class="sched-subject">${item.subject}</div>
                <div class="sched-sub"><ion-icon name="location-outline"></ion-icon>${item.room || '—'}</div>
            </div>
            ${badgeMap[item.status] || ''}
        </div>
    `).join('');
}

function switchTab(btn, tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderSchedule(tab);
}

function submitRating() {
    const selected = document.querySelector('input[name="rate"]:checked');
    if (!selected) { alert('Please select a rating first.'); return; }
    alert('Thank you for your feedback! (' + selected.value + '/5)');
}

renderSchedule('today');
</script>

<script src="script.js"></script>
</body>
</html>