<?php
include 'dbsetting/vars_config.php';
include 'dbsetting/dbclass.php';
include 'include/functions/functions.php';
include 'include/functions/login_functions.php';
checkUserIsLogin();
$dblms = new dbecom();
include 'include/header.php';

include 'include/'.moduleName().'.php';

include 'include/footer.php';
?>