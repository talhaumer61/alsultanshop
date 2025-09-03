<?php
include "dbsetting/vars_config.php";
include "dbsetting/classdbconection.php";
include "functions/functions.php";
include "functions/login_func.php";
$dblms = new dblms();

$indexMenu = [
     'home'             =>  'home'
    ,'about'            =>  'about'
    ,'contact'          =>  'contact'
    ,'blog'             =>  'blog'
    ,'categories'       =>  'categories'
    ,'sub-categories'   =>  'sub_categories'
    ,'products'         =>  'products'
    ,'wishlist'         =>  'wishlist'
    ,'checkout'         =>  'checkout'
    ,'cart'             =>  'cart'
    ,'login'            =>  'login'
    ,'signup'           =>  'signup'
    ,'orderitems'       =>  'orderitems'
    ,'my-account'       =>  'my_account'
    ,'profile'          =>  'profile'
    ,'edit_profile'     =>  'edit_profile'
    ,'password'         =>  'password'
    ,'policies'         =>  'policies'
    ,'forgot-password'  =>  'forgot_password'
    ,'reset-password'   =>  'reset_password'
    ,'what-is-a-bi-fold-wallet'   =>  'what-is-a-bi-fold-wallet'
    ,'what-are-the-different-types-of-ladies-purses'     =>  'what-are-the-different-types-of-ladies-purses'
    ,'why-high-quality-office-stationery-matters-for-productivity' =>  'why-high-quality-office-stationery-matters-for-productivity'
];

if (array_key_exists(CONTROLER, $indexMenu)) {
    include 'include/header.php';    
    include 'include/'.$indexMenu[CONTROLER].'.php';
    include 'include/footer.php';
} else if (CONTROLER == 'logout') {
    logout();
} else if (CONTROLER == 'admin' || CONTROLER == 'portal') {
    header("Location: ".ADMIN_URL."index.php");
} else {
    header("Location: ".SITE_URL."home");
}