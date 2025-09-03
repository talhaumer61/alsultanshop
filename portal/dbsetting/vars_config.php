<?php
error_reporting(0);
ob_start();
ob_clean();
session_start();
date_default_timezone_set("Asia/Karachi");

define('ECOM_HOSTNAME'		, 'localhost');
define('ECOM_NAME'			, 'swohgequ_alsultanshop');
define('ECOM_USERNAME'		, 'root');
define('ECOM_USERPASS'		, '');

// define('ECOM_HOSTNAME'		, 'localhost');
// define('ECOM_NAME'			, 'swohgequ_alsultanshop');
// define('ECOM_USERNAME'		, 'swohgequ_alsultan');
// define('ECOM_USERPASS'		, 'A6^dbcnEYD(S');

// DB Tables
define('CATEGORY'			, 'econ_categories');
define('SUBCATEGORY'		, 'econ_sub_categories');
define('PRODUCT'			, 'econ_products');
define('ORDER'			    , 'econ_order');
define('ORDERITEMS'			, 'econ_orderitems');
define('LOGIN'			    , 'login');
define('USER'				, 'econ_user');
define('CUSTOMER'			, 'econ_customer');
define('WISHLIST'			, 'econ_wishpdt');
define('POLICIES'           , 'econ_policies');
define('SLIDERS'            , 'econ_sliders');
define('PHOTO'              , 'econ_product_photos');
define('REVIEW'             , 'econ_review');
define('NEWSLETTER'         , 'ecom_newsletter');
define('BLOGS'              , 'econ_blogs');


define('VIEW'			    , (!empty($_REQUEST['view'])            ? $_REQUEST['view']      : ''));
define('EDIT_ID'            , (!empty($_REQUEST['edit_id'])         ? $_REQUEST['edit_id']   : ''));
// define("SITE_PATH"          , $_SERVER['DOCUMENT_ROOT'] . '/GPT/ecom/');


$ip	  		                = (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] != '') ? $_SERVER['REMOTE_ADDR'] : '';
$control 	                = (isset($_REQUEST['control']) && $_REQUEST['control'] != '') ? $_REQUEST['control'] : '';
$zone 	 	                = (isset($_REQUEST['zone']) && $_REQUEST['zone'] != '') ? $_REQUEST['zone'] : '';
$view 		                = (isset($_REQUEST['view']) && $_REQUEST['view'] != '') ? $_REQUEST['view'] : '';
$slug 		                = (isset($_REQUEST['slug']) && $_REQUEST['slug'] != '') ? $_REQUEST['slug'] : '';
$flag 		                = (isset($_REQUEST['flag']) && $_REQUEST['flag'] != '') ? $_REQUEST['flag'] : '';
$pg    		                = (isset($_REQUEST['pg']) && $_REQUEST['pg'] != '') ? $_REQUEST['pg'] : '1';
$wrds    	                = (isset($_REQUEST['wrds']) && $_REQUEST['wrds'] != '') ? $_REQUEST['wrds'] : '';
$control                    = (isset($_REQUEST['control']) && $_REQUEST['control'] != '') ? $_REQUEST['control'] : '';
$zone                       = (isset($_REQUEST['zone']) && $_REQUEST['zone'] != '') ? $_REQUEST['zone'] : '';
$ip	  			            = (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] != '') ? $_SERVER['REMOTE_ADDR'] : '';
$do	  			            = (isset($_REQUEST['do']) && $_REQUEST['do'] != '') ? $_REQUEST['do'] : '';
$view 			            = (isset($_REQUEST['view']) && $_REQUEST['view'] != '') ? $_REQUEST['view'] : '';
$edit_id                    = (isset($_REQUEST['edit_id']) && $_REQUEST['edit_id'] != '') ? $_REQUEST['edit_id'] : '';
$page			            = (isset($_REQUEST['page']) && $_REQUEST['page'] != '') ? $_REQUEST['page'] : '';
$current_page	            = (isset($_REQUEST['page']) && $_REQUEST['page'] != '') ? $_REQUEST['page'] : 1;
$Limit			            = (isset($_REQUEST['Limit']) && $_REQUEST['Limit'] != '') ? $_REQUEST['Limit'] : '';
$do                         = '';
$redirection                = '';

define('LMS_IP'			    , $ip);
define('ZONE'			    , $zone);
define('CONTROLER'			, $control);
define('LMS_DO'			    , $do);
define('LMS_VIEW'		    , $view);
define('LMS_EDIT_ID'        , $edit_id);
define('LMS_EPOCH'		    , date("U"));

define('TITLE_HEADER'		, 'Al-Sultan Cyber Store');
define("SITE_NAME"			, "Al Sultan Enterprises");
define("SITE_PHONE"			, "+92 325 6122832");
define("SITE_EMAIL"			, "info@alsultanshop.co.uk");
define("SITE_EMAIL_SUPPORT" , "support@alsultanshop.co.uk");
define("SITE_EMAIL_SALES"   , "sales@alsultanshop.co.uk");
define("SITE_URL"			, "http://localhost/GPT/alsultanshop.co.uk/");
define("ADMIN_URL"			, "http://localhost/GPT/alsultanshop.co.uk/portal/");
define("SITE_ADDRESS"		, "Office # 483 first Floor, Block 2 Sector B-II, Civil Defence Road near Chandni Chowk, Township Lahore.");
define("SITE_BIO"			, "Empowering society, reducing dependency & improving lives");

// COPYRIGHT
define("COPY_RIGHTS"		, "Green Professional Technologies.");
define("COPY_RIGHTS_ORG"	, "Copyright &copy; ".date("Y")." - All Rights Reserved.");
define("COPY_RIGHTS_URL"	, "https://gptech.pk/");

// SOCIAL LINKS
define("SITE_WHATSAPP"		, "https://wa.me/message/WTP5JS6GGP5QM1");
define("SITE_FACEBOOK"		, "https://www.facebook.com/profile.php?id=61566608025836");
define("SITE_TWITTER"		, "https://www.twitter.com/");
define("SITE_INSTAGRAM"		, "https://www.instagram.com/");
define("SITE_YOUTUBE"		, "https://www.youtube.com/");

// SMTP MAIL VARS
define('SMTP_EMAIL'         , 'info@alsultanshop.co.uk');
define('SMTP_TOKEN'         , 'b08a9b259dc86a5fa2ab8f409614b38dbef1768edbab1d2a7281c2c963d5b5ed');
?>