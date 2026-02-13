<?php
// Database configuration for InfinityFree
define('DB_HOST', 'sql306.infinityfree.com');
define('DB_USER', 'if0_41147029');
define('DB_PASS', '57ErjsY7y2Lh2');
define('DB_NAME', 'if0_41147029_event_portal');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");
?>