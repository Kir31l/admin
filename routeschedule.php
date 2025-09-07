<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>Dimple Star Transport</title>
<link rel="stylesheet" type="text/css" href="style.css" />
<link rel="icon" href="images/icon.ico" type="image/x-con">
</head>
<body>
<div id="wrapper">
    <div id="header"></div>

    <!-- Navigation menu -->
    <ul id="mainnav">
        <li class="nav-logo">
            <a href="index.php"><img src="images/logo.png" class="logo" alt="Dimple Star Transport" /></a>
        </li>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="terminal.php">Terminals</a></li>
        <li class="current"><a href="routeschedule.php">Routes / Schedules</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="book.php">Book Now</a></li>
        <li class="nav-login">
            <?php
                // Start session to check login
                session_start();
                if(isset($_SESSION['email'])){
                    // Show user welcome + logout
                    echo "Welcome, " . $_SESSION['email'] . "! <a href='logout.php'>Logout</a>";
                } else {
                    // If not logged in → show signup/login link
                    echo "<a href='signlog.php'>SignUp / Login</a>";
                }
            ?>
        </li>
    </ul>

    <!-- Main content -->
    <div id="content">
        <div id="gallerycontainer">
            <div style="margin:0 auto; padding:30px 20px 20px 20px; width:820px;">
                <div class="login">
                    <div id="right">
                        <!-- Placeholder: login info not needed here since it’s handled in nav -->
                    </div>
                </div>

                <!-- Show current date/time -->
                <div id="right">
                    <h3><?php include_once("php_includes/date_time.php"); ?></h3>
                </div>

                <!-- Routes image -->
                <img src="images/route.png" / width="820">
                <h2>(All trips are vice versa)</h2><hr>

                <!-- Schedule table -->
                <table style="width:70%">
                  <tr>
                    <br>
                    <td><h3>Origin</h3></td>
                    <td><h3>Regular Schedule</h3></td>        
                    <td><h3>Destination</h3></td>
                  </tr>
                  <tr>
                    <td>Ali Mall Cubao Terminal</td>
                    <td>9:00 am / 10:00 am / 1:00 pm / 4:00pm</td>        
                    <td>San Jose</td>
                  </tr>
                  <tr>
                    <td>Alabang Terminal</td>
                    <td>6:00 am / 7:00 am / 2:00 pm / 6:00 pm / 10:00 pm</td>    
                    <td>San Jose</td>
                  </tr>
                  <tr>
                    <td>Cabuyao Terminal</td>
                    <td>8:00 am / 9:00 am / 4:00 pm / 8:00 pm</td>        
                    <td>San Jose</td>
                  </tr>
                  <tr>
                    <td>Espana Terminal</td>
                    <td>7:00 am / 8:00 am / 2:00 pm / 5:00 pm</td>    
                    <td>San Jose</td>
                  </tr>
                  <!-- More rows can be added for other terminals -->
                </table>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
</body>
</html>
