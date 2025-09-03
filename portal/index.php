<?php
include 'dbsetting/vars_config.php';
include 'dbsetting/dbclass.php';
include 'include/functions/functions.php';
include 'include/functions/login_functions.php';
$dblms = new dbecom();
checkUserIsLogin();

// permission

include 'include/header.php';

include 'include/dashboard.php';

include 'include/footer.php';

?>