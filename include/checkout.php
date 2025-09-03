<?php
if(!isset($_SESSION['login'])){
    require_once 'checkout/query.php';
    require_once 'checkout/add_order.php';
}else {    
    require_once 'checkout/query.php';
    if(isset($_GET['order_id'])){
        require_once 'checkout/edit_order.php';
    } else {
        require_once 'checkout/add_order.php';
    }
}