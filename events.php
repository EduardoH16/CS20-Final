<?php
    session_start();
    include 'db.php';

    $loggedIn = isset($_SESSION['user_id']);
    $needLogin = false;

    // the Register button links to events.php?register=<event id>
    if (isset($_GET['register'])) {
        if (!$loggedIn) {
            // not logged in: show the "must be logged in" screen instead of the events
            $needLogin = true;
        } else {
            $memberId = intval($_SESSION['user_id']);
            $registerId = intval($_GET['register']);

            $check = $conn->query("SELECT title, spots_left FROM events WHERE event_id = $registerId");
            $target = $check ? $check->fetch_assoc() : null;

            if (!$target) {
                $_SESSION['flash'] = "Sorry, we couldn't find that event.";
            } else {
                $already = $conn->query("SELECT 1 FROM event_rsvps WHERE member_id = $memberId AND event_id = $registerId");

                if ($already && $already->num_rows > 0) {
                    $_SESSION['flash'] = "You're already registered for " . $target['title'] . ".";
                } else if (intval($target['spots_left']) <= 0) {
                    $_SESSION['flash'] = "Sorry, " . $target['title'] . " is full.";
                } else {
                    // add the RSVP (shows up on My Account) and use up one spot
                    $conn->query("INSERT INTO event_rsvps (member_id, event_id) VALUES ($memberId, $registerId)");
                    $conn->query("UPDATE events SET spots_left = spots_left - 1 WHERE event_id = $registerId");
                    $_SESSION['flash'] = "You're registered for " . $target['title'] . "!";
                }
            }

            // go back to the events page so refreshing doesn't register again
            header('Location: events.php');
            exit;
        }
    }

    // message for the alert() popup (set above, shown after the redirect)
    $flash = null;
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
    }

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
    /* centers caads */
    .section4 {
      max-width: 820px;
      min-height: 0;
      margin: 0 auto 48px;
      background-color: transparent;
    }
    /* light brown cards */
    .event {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px 24px;
      margin: 0 0 20px;
      padding: 22px 26px;
      text-align: left;
      background-color: #efe7df;           /* a light version of the dusty taupe */
      border: 2px solid var(--dusty-taupe);
      border-radius: 12px;
    }
    /* title and register buttons */
    .event-header {
      grid-column: 1 / -1;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      padding: 0 0 10px;
      margin-bottom: 4px;
      border-bottom: 1px solid var(--dusty-taupe);
    }
    .section4 .event-header h2 {
      margin: 0;
      padding: 0;
      font-family: "Times New Roman", Times, serif;
      font-size: clamp(1.4rem, 4vw, 1.9rem);
      color: var(--stone-brown);
    }
    /* date, location, capacity, spots */
    .section4 .event p {
      margin: 0;
      font-family: "Times New Roman", Times, serif;
      font-size: 1.05rem;
      color: var(--stone-brown);
    }
    /* labels in front of the date and location */
    .section4 .event p:nth-of-type(1)::before {
      content: "When: ";
      font-weight: 700;
    }
    .section4 .event p:nth-of-type(2)::before {
      content: "Where: ";
      font-weight: 700;
    }
    /* description across the bottom */
    .section4 .event h3 {
      grid-column: 1 / -1;
      margin: 8px 0 0;
      font-family: "Times New Roman", Times, serif;
      font-size: 1.1rem;
      font-weight: 400;
      font-style: italic;
      color: var(--stone-brown);
    }
    .event-header .More {
      margin: 0;   
      padding: 8px 18px;
      font-size: 1.05rem;
      white-space: nowrap;
    }
    /* phones: one column */
    @media (max-width: 600px) {
      .event {
        grid-template-columns: 1fr;
        padding: 18px;
      }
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
    /* shown when someone who isn't logged in clicks Register */
    .login-required {
      min-height: 50vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 24px;
      padding: 0 16px;
      text-align: center;
    }

    .login-required p {
      margin: 0;
      font-size: clamp(1.25rem, 3.5vw, 1.75rem);
      font-weight: 700;
      color: var(--dusty-taupe);
    }

    .signup-button {
      padding: 14px 28px;
      font-family: inherit;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--dusty-taupe);
      background-color: var(--celadon);
      border: 2px solid var(--dusty-taupe);
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .signup-button:hover,
    .signup-button:focus-visible {
      background-color: var(--light-blue);
    }
  </style>
</head>

<body>
  <!-- header -->
  <header class="site-header">
    <p class="site-title"><a href="index.php">Barnum & Noble</a></p>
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
      <li><a href="index.php">Home</a></li>
      <li><a href="browse.php">Browse Books</a></li>
      <li><a href="events.php">Events</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a href="account.php">My Account</a></li>
      <?php include 'auth_link.php'; ?>
    </ul>
  </nav>

  <?php if ($needLogin): ?>
  <main class="login-required">
    <p>Must be logged in to register for an event.</p>
    <a href="signup.php"><button type="button" class="signup-button">Sign Up / Log In</button></a>
  </main>
  <?php else: ?>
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
            <a href="events.php?register=<?= $eventId ?>" class="More">Register</a>
        </div>

        <p><?= date('l, F jS \a\t g:i a', strtotime($eventDate)) ?></p>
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
  <?php endif; ?>

  <!-- footer (same on every page) -->
    <footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col">
            <a href="index.php" class="logo" style="font-family: 'Poppins', 'Arial Black', sans-serif; font-weight: 900;">Barnum &amp; Noble</a>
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

  <?php if ($flash !== null): ?>
  <script>
    alert(<?= json_encode($flash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
  </script>
  <?php endif; ?>
</body>
</html>