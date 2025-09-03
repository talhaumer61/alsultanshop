<?php
    if(isset($_POST['logout'])){
        session_destroy();
        header('location:'.SITE_URL.'login');
    }