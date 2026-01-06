<?php
// Only set session settings if session not started yet
if(session_status() == PHP_SESSION_NONE){
    // Set session lifetime (1 hour)
    ini_set('session.gc_maxlifetime', 3600);
    session_set_cookie_params(3600);

    // Start session
    session_start();
}

// Optional: enforce 1 hour expiration
if(isset($_SESSION['created']) && (time() - $_SESSION['created'] > 3600)){
    session_unset();
    session_destroy();
}
if(!isset($_SESSION['created'])){
    $_SESSION['created'] = time();
}
?>
