<?php 
echo'
<!doctype html>
<html lang="en" data-bs-theme="blue-theme">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>'.(!empty(LMS_VIEW) ? moduleName(LMS_VIEW).' | ' : '').' '.moduleName(false).' | '.TITLE_HEADER.'</title>

  <link rel="icon" href="'.ADMIN_URL.'assets/images/favicon.ico" type="image/png">

  <link href="'.ADMIN_URL.'assets/css/pace.min.css" rel="stylesheet">
  <script src="'.ADMIN_URL.'assets/js/pace.min.js"></script>
  <link href="'.ADMIN_URL.'assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="'.ADMIN_URL.'assets/plugins/metismenu/metisMenu.min.css">
  <link rel="stylesheet" type="text/css" href="'.ADMIN_URL.'assets/plugins/metismenu/mm-vertical.css">
  <link rel="stylesheet" href="'.ADMIN_URL.'assets/plugins/notifications/css/lobibox.min.css">

  <link href="'.ADMIN_URL.'assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Material+Icons+Outlined" rel="stylesheet">
  <link href="'.ADMIN_URL.'assets/css/bootstrap-extended.css" rel="stylesheet">
  <link href="'.ADMIN_URL.'assets/sass/main.css" rel="stylesheet">
  <link href="'.ADMIN_URL.'assets/sass/dark-theme.css" rel="stylesheet">
  <link href="'.ADMIN_URL.'assets/sass/blue-theme.css" rel="stylesheet">
  <link href="'.ADMIN_URL.'assets/sass/responsive.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" referrerpolicy="no-referrer" />

  <!--main css-->
  <link href="'.ADMIN_URL.'assets/sass/semi-dark.css" rel="stylesheet">
  <link href="'.ADMIN_URL.'assets/sass/bordered-theme.css" rel="stylesheet">

  <!-- SWEETALERT JS/CSS -->
  <link rel="stylesheet" href="'.ADMIN_URL.'assets/sweetalert/sweetalert_custom.css">
  <script src="'.ADMIN_URL.'assets/sweetalert/sweetalert.min.js"></script>

  <!-- CKEDITOR -->
  <script src="'.ADMIN_URL.'assets/ckeditor/ckeditor.js"></script> 
  
</head>
<style>
  .cke_notification {
    display: none !important;
  }
</style>
<body>';
include ('sessionMsg.php');
?>