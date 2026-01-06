<?php
include 'session.php'; // Start session

if(!isset($_SESSION['user_id'])){
    // If user is not logged in, redirect to login page
    header("Location: ../ui/login.php");
    exit;
}
?>
