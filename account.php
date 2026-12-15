<?php
/*
    Author: Eddy Hernandez
    CS20 Final Project: Barnum & Noble
    account.php - builds the My Account page 
*/
session_start();
require_once 'db.php'; 

$member = null;
$events = [];

if (isset($_SESSION['user_id'])) {
    $id = (int) $_SESSION['user_id'];

    // gets the user's info
    $result = mysqli_query($conn, "SELECT first_name, last_name, email FROM members WHERE member_id = $id");
    $member = mysqli_fetch_assoc($result);

    // gets the events that the user has RSVPd for
    if ($member) {
        $result = mysqli_query($conn, "SELECT e.title, e.event_date, e.description, e.location
                                       FROM event_rsvps r
                                       JOIN events e ON e.event_id = r.event_id
                                       WHERE r.member_id = $id
                                       ORDER BY e.event_date");
        while ($row = mysqli_fetch_assoc($result)) {
            $events[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Account</title>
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

    .signup-page {
      max-width: 800px;
      margin: 0 auto;
      padding: clamp(24px, 5vw, 56px) clamp(16px, 5vw, 48px) 64px;
    }

    .signup-page h1 {
      margin: 0 0 clamp(24px, 4vw, 40px);
      font-size: clamp(2rem, 6vw, 3rem);
      font-weight: 700;
      text-align: center;
      color: var(--dusty-taupe);
    }

    /* account card, same styling as signup and login pages*/
    .signup-card {
      max-width: 480px;
      margin: 0 auto 32px;
      padding: clamp(24px, 5vw, 40px);
      background-color: var(--off-white);
      border: 2px solid var(--dusty-taupe);
      border-radius: 12px;
      box-sizing: border-box;
    }

    .signup-card h2 {
      margin: 0 0 20px;
      font-size: 1.5rem;
      color: var(--dusty-taupe);
    }

    .account-info {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .account-field {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .account-label {
      font-size: 1rem;
      font-weight: 700;
      color: var(--dusty-taupe);
    }

    .account-value {
      padding: 12px 14px;
      font-size: 1rem;
      color: var(--dusty-taupe);
      background-color: #ffffff;
      border: 2px solid var(--dusty-taupe);
      border-radius: 8px;
      overflow-wrap: anywhere;
    }

    /* RSVPd events */
    .event {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px 24px;
      margin: 0 0 20px;
      padding: 22px 26px;
      text-align: left;
      background-color: #efe7df;
      border: 2px solid var(--dusty-taupe);
      border-radius: 12px;
    }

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

    .event-header h2 {
      margin: 0;
      padding: 0;
      font-family: "Times New Roman", Times, serif;
      font-size: clamp(1.4rem, 4vw, 1.9rem);
      color: var(--stone-brown);
    }

    .event p {
      margin: 0;
      font-family: "Times New Roman", Times, serif;
      font-size: 1.05rem;
      color: var(--stone-brown);
    }

    .event p:nth-of-type(1)::before {
      content: "When: ";
      font-weight: 700;
    }

    .event p:nth-of-type(2)::before {
      content: "Where: ";
      font-weight: 700;
    }

    .event h3 {
      grid-column: 1 / -1;
      margin: 8px 0 0;
      font-family: "Times New Roman", Times, serif;
      font-size: 1.1rem;
      font-weight: 400;
      font-style: italic;
      color: var(--stone-brown);
    }

    /* phones: one column */
    @media (max-width: 600px) {
      .event {
        grid-template-columns: 1fr;
        padding: 18px;
      }
    }

    .no-events {
      margin: 0;
      text-align: center;
    }

    .no-events a {
      color: var(--dusty-taupe);
      font-weight: 700;
    }

    /* shown when nobody is logged in */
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
    <p class="site-title"><a href="index.php">Barnum &amp; Noble</a></p>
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

  <?php if ($member): ?>
  <main class="signup-page">
    <h1>My Account</h1>

    <div class="signup-card">
      <h2>Your Info</h2>
      <div class="account-info">
        <div class="account-field">
          <span class="account-label">First name</span>
          <span class="account-value"><?= htmlspecialchars($member['first_name']) ?></span>
        </div>
        <div class="account-field">
          <span class="account-label">Last name</span>
          <span class="account-value"><?= htmlspecialchars($member['last_name']) ?></span>
        </div>
        <div class="account-field">
          <span class="account-label">Email</span>
          <span class="account-value"><?= htmlspecialchars($member['email']) ?></span>
        </div>
      </div>
    </div>

    <div class="signup-card">
      <h2>Your RSVPs</h2>
      <?php if (count($events) > 0): ?>
        <?php foreach ($events as $event): ?>
          <div class="event">
            <div class="event-header">
              <h2><?= htmlspecialchars($event['title']) ?></h2>
            </div>

            <p><?= date('l, F jS \a\t g:i a', strtotime($event['event_date'])) ?></p>
            <p><?= htmlspecialchars($event['location']) ?></p>

            <?php if (!empty($event['description'])): ?>
              <h3><?= htmlspecialchars($event['description']) ?></h3>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="no-events">You haven't RSVPd to any events yet. <a href="events.php">Browse events</a></p>
      <?php endif; ?>
    </div>
  </main>
  <?php else: ?>
  <main class="login-required">
    <p>Must be logged in to access this page.</p>
    <a href="signup.php"><button type="button" class="signup-button">Sign Up / Log In</button></a>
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
</body>
</html>
