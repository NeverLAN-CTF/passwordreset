<?php
    $db_username = getenv('DB_USER') ?: "blog";
    $db_password = getenv('DB_PASSWORD') ?: "blog_password";
    $db_database = getenv('DB_NAME') ?: "blog";
    $db_hostname = getenv('DB_HOST') ?: "127.0.0.1";

    $conn = mysqli_connect($db_hostname, $db_username, $db_password, $db_database);
    
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>
