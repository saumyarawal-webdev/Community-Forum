<?php
session_start(); // Start the session (if not already started)

// Check if the user is logged in
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
    // Unset all session variables
    session_unset();

    // Destroy the session
    session_destroy();

    // Redirect to a login page or any other desired destination
    header("Location: /Forum/index.php"); // Change "login.php" to your actual login page
    exit();
} 

?>
