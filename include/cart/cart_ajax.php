<?php
include ('../../dbsetting/vars_config.php');
include ('../../dbsetting/classdbconection.php');
include ('../../functions/functions.php');
$dblms = new dblms();


if(isset($_GET['exact_val'])){
    $_SESSION['checkout_val'] = $_GET['exact_val'];
    echo $_SESSION['checkout_val'];
}

if(isset($_POST['qty']) && isset($_POST['title']) && isset($_POST['cart_check'])){  //cart Qauntity update
    echo'yes';
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    foreach($_SESSION['cart'] as $key => &$values ){
        if($values['product_title'] === $_POST['title']){
            $values['product_quantity'] = $_POST['qty'];
        }
    }
    unset($values);
}

if(isset($_POST['product_id']) && isset($_POST['delete_record']) && $_POST['cart_check']){ //cart item remove
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $product) {
            if ($product['product_Id'] == $_POST['product_id']) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); 
            }
        }
       
        $_SESSION['count'] -= 1;
    }
    echo json_encode(['key' => true]);
}



if(isset($_POST['qty']) && isset($_POST['title']) && isset($_POST['cart_update'])){ //update Qauntity update
    if (!isset($_SESSION['update'])) {
        $_SESSION['update'] = [];
    }
    echo 'yes';
    foreach($_SESSION['update'] as $key => &$values ){
        if($values['product_title'] === $_POST['title']){
            $values['product_quantity'] = $_POST['qty'];
        }
    }
    unset($values);
}

if(isset($_POST['product_id']) && isset($_POST['delete_record']) && isset($_POST['order_id'])){ //update item remove
    if (isset($_SESSION['update']) && is_array($_SESSION['update'])) {
        echo 'ok';
        foreach ($_SESSION['update'] as $key => $values) {
            if ($values['product_Id'] == $_POST['product_id']) {
                unset($_SESSION['update'][$key]);
                $_SESSION['update'] = array_values($_SESSION['update']);
            }
        }
    }
}