<?php
    // CS20 Final Project: Barnum & Noble
    // db.php: connects to the MySQL database (used by eery page that needs data)
    include 'db_config.php';

    // make the connection
    $conn = new mysqli($server, $userid, $pw);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    // select the database
    $conn->select_db($db);
?>