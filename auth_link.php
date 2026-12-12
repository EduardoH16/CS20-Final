<?php
// shows "Log Out" when someone is logged in, otherwise "Register/Login" in the menu
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="logout.php">Log Out</a></li>
<?php else: ?>
      <li><a href="signup.php">Register/Login</a></li>
<?php endif; ?>