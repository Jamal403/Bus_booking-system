<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=booking_system", "root", "");
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die(); // Stop the script from executing if the connection fails
}
?>