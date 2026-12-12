<?php
/*
    Author: Eddy Hernandez
    CS20 Final Project: Barnum & Noble
    login.php - builds the login page and logs existing users in
*/
session_start();
require_once 'db.php'; 

$email = '';
$message = '';

// get field inputs 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    // get the user from the db
    $e = mysqli_real_escape_string($conn, $email);
    $result = mysqli_query($conn, "SELECT member_id, first_name, password_hash FROM members WHERE email = '$e'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_hash'])) {
        // correct email + password, log in and redirect to home page 
        $_SESSION['user_id'] = $user['member_id'];
        $_SESSION['first_name'] = $user['first_name'];
        header('Location: index.html');
        exit;
    } else {
        $message = 'Incorrect email or password.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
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

    /* login card (same style as the sign-up card) */
    .signup-card {
      max-width: 480px;
      margin: 0 auto;
      padding: clamp(24px, 5vw, 40px);
      background-color: var(--off-white);
      border: 2px solid var(--dusty-taupe);
      border-radius: 12px;
      box-sizing: border-box;
    }

    .signup-form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-field label {
      font-size: 1rem;
      font-weight: 700;
      color: var(--dusty-taupe);
    }

    .form-field input {
      width: 100%;
      padding: 12px 14px;
      font-family: inherit;
      font-size: 1rem;
      color: var(--dusty-taupe);
      background-color: #ffffff;
      border: 2px solid var(--dusty-taupe);
      border-radius: 8px;
      box-sizing: border-box;
    }

    .form-field input:focus {
      outline: none;
      border-color: var(--light-blue);
      box-shadow: 0 0 0 3px var(--light-blue);
    }

    .signup-button {
      margin-top: 8px;
      padding: 14px;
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

    /* message under the button (wrong email or password) */
    .form-message {
      margin: 0;
      padding: 12px 14px;
      text-align: center;
      color: var(--dusty-taupe);
      background-color: var(--light-blue);
      border: 2px solid var(--dusty-taupe);
      border-radius: 8px;
    }

    .signup-login-link {
      margin: 20px 0 0;
      text-align: center;
    }

    .signup-login-link a {
      color: var(--dusty-taupe);
      font-weight: 700;
    }
  </style>
</head>

<body>
  <!-- header -->
  <header class="site-header">
    <p class="site-title"><a href="index.html">Barnum &amp; Noble</a></p>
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
      <li><a href="events.html">Events</a></li>
      <li><a href="cart.html">Cart</a></li>
      <li><a href="account.html">My Account</a></li>
      <?php include 'auth_link.php'; ?>
    </ul>
  </nav>

  <main class="signup-page">
    <h1>Login</h1>

    <div class="signup-card">
      <form class="signup-form" method="post" action="login.php">
        <div class="form-field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" autocomplete="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="form-field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="signup-button">Log In</button>

        <?php if ($message !== ''): ?>
          <p class="form-message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
      </form>

      <p class="signup-login-link">Don't have an account? <a href="signup.php">Sign up</a></p>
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