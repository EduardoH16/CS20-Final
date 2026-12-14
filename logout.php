<?php
// logout.php - logs out the user
session_start();
session_unset();
session_destroy();
header('Location: index.html');
exit;