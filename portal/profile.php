<?php
include 'dbsetting/vars_config.php';
include 'dbsetting/dbclass.php';
include 'include/functions/functions.php';
include 'include/functions/login_functions.php';
require 'plugin/vendor/autoload.php';
use Picqer\Barcode\BarcodeGeneratorPNG;
checkUserIsLogin();
$dblms = new dbecom();
// login check 
// permission
include 'include/header.php';

include 'include/'.moduleName().'.php';

include 'include/footer.php';
?>
