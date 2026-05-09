<?php 
include "db.php";


session_start();
if (isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

}else {
    header("Location: login.php");
    exit();
}



?>

<!DOCTYPE html>
<html>
<head >
 
    <p class="welcome">Welcome to the HomePage</p>
    <meta charset="utf-8";>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
   
    <title></title>
    <link rel ="stylesheet" type = "text/css" href="style.css">
    <!-- new icon web site -->
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    
    
</head>
  <div class="niggalogo2">
        <img src="image only/623413962_122274726614219360_4105992920009194675_n.jpg" alt="Library Logo">
    </div>
    
   
    <header class="navbarnigga">
        
    <!-- menu -->
    <nav class="menu">
        <a href="#" >Home</a>
        <a href="Courses.php">Courses ▼</a>
        <a href="#">Resources</a>
        <a href="About.php">About</a>
    </nav>
    <!-- for new icon -->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- Search Bar -->
   <div class="boxsearch2">
        <input type="text" placeholder="Search...">
        <span class="search-icon"><ion-icon  class="icon" name="search-outline" ></ion-icon></span>
    </div>
    
    

<body class="new" >
    
    
    <div class = "main">
    <div class ="child">
        <div style="box"></div>
          <div class="rating">
        <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
         <button class= "click" type="Download">Download</button>
        </div>
    <div class ="child" >
         <div style="box"></div>
          <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>\
        </div>
        <button class= "click" type="Download">Download</button>
     </div>
    <div class ="child">
         <div style="box"></div>
         <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
        <button class= "click" type="Download">Download</button>
</div>
    <div class ="child">
         <div style="box"></div>
         <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
        <button class= "click" type="Download">Download</button>
</div>
    <div class ="child">
         <div style="box"></div>
         <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
        <button class= "click" type="Download">Download</button>
    </div>
    <div class ="child" >
         <div style="box"></div>
         <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4" >Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
        <button class= "click" type="Download">Download</button>
    </div>
    <div class ="child">
         <div style="box"></div>
         <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
        <button class= "click" type="Download">Download</button>
</div>
    <div class ="child">
         <div style="box"></div>
          <div class="rating">
          <input type="radio" name="rate" id="rating-opt5" data-idx="0" hidden>
        <label for="rating-opt5"><span class="nigga4">Very Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt4" data-idx="1" hidden>
        <label for="rating-opt4"><span class="nigga4">Somewhat Satisfied</span></label>

        <input type="radio" name="rate" id="rating-opt3" data-idx="2" hidden>
        <label for="rating-opt3"><span class="nigga4">Neutral</span></label>

        <input type="radio" name="rate" id="rating-opt2" data-idx="3" hidden>
        <label for="rating-opt2"><span class="nigga4">Dissatisfied</span></label>

        <input type="radio" name="rate" id="rating-opt1" data-idx="4" hidden>
        <label for="rating-opt1"><span class="nigga4">Very Dissatisfied</span></label>
        </div>
        <button class= "click" type="Download">Download</button>
    </div>
    </div>

    <div class="child2"><button class="super-button" type="upload"><span>Request Now</span>
  <svg fill="none" viewBox="0 0 24 24" class="arrow">
    <path
      stroke-linejoin="round"
      stroke-linecap="round"
      stroke-width="2"
      stroke="currentColor"
      d="M5 12h14M13 6l6 6-6 6"
    ></path>
  </svg></button>
</div>

   
</body>


<a href="login.php" class ="logout" id="logOut">
    <div class="sign">
        <svg viewBox="0 0 512 512">
            <path
        d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"
      ></path>
        </svg>
    </div>
 <div class="text">Logout</div>
</a>
<script src="script.js">
</html>




