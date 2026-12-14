<?php
    include 'db.php';

// Outputs e.g. 2026-12-13
    

    $result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");

    if (!$result) {
        die("Database query failed: " . $conn->error);
    }

    $conn->close();
?>

<!--
    Author: Ishaan Srivastava
    CS20 Final Project: Barnum & Noble
    events.php - builds the Events page
-->

<!DOCTYPE html>
<html>
<head>
  <title>Events</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="barnum&noble, bookstore, books, shopping">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="header.css">
  <script src="script.js" defer></script>

  <style>
    body {
      font-family: "Times New Roman", Times, serif;
      color: var(--dusty-taupe);
      background-color: #ffffff;
    }
    .event {
      background-color: var(--dusty-taupe);
      padding-left: 10px;
      padding-right: 10px;
      padding-bottom: 15px;
      height: 80%;
      padding-bottom: 10px;
      border-radius: 20px;
      margin-bottom: 20px;
      margin-top: 20px;
    }
    .event-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 25px;
    }

    .event-header h2 {
      margin: 0;
      padding-top: 15px;
    }

    .event-header .More {
      margin-top: 15px;
    }
    /* @media (max-width: 738px) {
      .event {
        display: flex;
        flex-direction: column;
      }
      .event-header .More {
        flex-order: 1;
      }
    } */
  </style>
</head>

<body>
  <!-- header -->
  <header class="site-header">
    <p class="site-title"><a href="index.html">Barnum & Noble</a></p>
    <button class="menu-toggle" type="button">
      <span class="menu-toggle__bar"></span>
      <span class="menu-toggle__bar"></span>
      <span class="menu-toggle__bar"></span>
    </button>
  </header>

  <div class="menu-overlay"></div>

  <!-- hamburger menu -->
  <nav class="menu-panel" id="menu-panel">
    <div class="menu-panel__top">
      <button class="menu-close" type="button">&times;</button>
    </div>
    <ul class="menu-list">
      <li><a href="index.html">Home</a></li>
      <li><a href="browse.html">Browse Books</a></li>
      <li><a href="events.php">Events</a></li>
      <li><a href="cart.html">Cart</a></li>
      <li><a href="account.html">My Account</a></li>
      <li><a href="signup.html">Register/Login</a></li>
    </ul>
  </nav>

  <main class="signup-page">
    <div class="wrapper">
    <h1>Events</h1>
    <h2>Check out some of our awesome upcoming events below!</h2>
    <div class="section4">
    <?php
    if ($result->num_rows > 0) {
        while ($event = $result->fetch_assoc()) {

            $title = htmlspecialchars($event["title"], ENT_QUOTES, 'UTF-8');
            $eventDate = htmlspecialchars($event["event_date"], ENT_QUOTES, 'UTF-8');
            $description = htmlspecialchars($event["description"], ENT_QUOTES, 'UTF-8');
            $capacity = intval($event["capacity"]);
            $spotsLeft = intval($event["spots_left"]);
            $location = htmlspecialchars($event["location"], ENT_QUOTES, 'UTF-8');
            $eventId = intval($event["event_id"]);
            $curr_date = date('Y-m-d H:i:s');
            $eventDateString = strtotime($eventDate);
            $curr_stamp = strtotime($curr_date);
            if ($eventDateString < $curr_stamp) {
              continue;
            }
?>

    <div class="event">
        <div class="event-header">
            <h2><?= $title ?></h2>
            <a href="events.php?id=<?= $eventId ?>" class="More">Register</a>
        </div>

        <p><?= $eventDate ?></p>
        <p><?= $location ?></p>
        <p>Capacity: <?= $capacity ?></p>
        <p>Spots Remaining: <?= $spotsLeft ?></p>

        <h3><?= $description ?></h3>
    </div>

<?php
        }
    } else {
        echo "<p>No upcoming events currently available.</p>";
    }
?>
      
    </div>
    </div>
    
  </main>

  <!-- footer (same on every page) -->
    <footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col">
            <a href="index.html" class="logo" style="font-family: 'Poppins', 'Arial Black', sans-serif; font-weight: 900;">Barnum &amp; Noble</a>
            <p>An independent neighborhood bookstore in Medford with hand-picked new and used books, staff recommendations, and quiet corners to read in.</p>
        </div>
        <div class="footer-col">
            <h2>Visit</h2>
            <p>145 Main Street<br>Medford, MA 02155</p>
            <p>Mon - Sat: 10 am - 8 pm<br>Sun: 11 am - 6 pm</p>
        </div>
        <div class="footer-col">
            <h2>Get in touch</h2>
            <p>(123) 456-7890<br><a href="mailto:hello@barnumandnoble.com">hello@barnumandnoble.com</a></p>
        </div>
    </div>
    <p class="copyright">&copy; <span id="year">2026</span> Barnum &amp; Noble</p>
    </footer>
</body>
</html>