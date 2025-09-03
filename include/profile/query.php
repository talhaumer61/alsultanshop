<?php
    if (isset($_GET['action']) && $_GET['action'] == 'logout') {
        // Perform the logout action
        session_destroy();  // Destroy the session
        header('Location:'.SITE_URL.'home');  // Redirect to login page after logout
        exit();
    }