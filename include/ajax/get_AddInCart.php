<?php
include ('../../dbsetting/vars_config.php');
include ('../../dbsetting/classdbconection.php');
include ('../../functions/functions.php');
$dblms = new dblms();

if(!isset($_SESSION['count'])){
    $_SESSION['count'] = 0;
}

if(isset($_POST['product_id']) && isset($_POST['product_qty'])){
    $sqlProduct = $dblms->querylms('SELECT p.pdt_id, p.pdt_title, p.pdt_href, p.pdt_price,p.pdt_discount, p.pdt_barcode, ph.photo 
                                    FROM '.PRODUCT.' p
                                    LEFT JOIN '.PHOTO.' ph ON ph.id_pdt = p.pdt_id AND ph.photo_status = 1 AND ph.is_deleted = 0
                                    WHERE p.pdt_status  = 1
                                    AND p.is_deleted    = 0
                                    AND p.pdt_id        = "'.cleanvars($_POST['product_id']).'"
                                    GROUP BY p.pdt_id
                                ');
    $row = mysqli_fetch_array($sqlProduct);

    $pdt_photo = ADMIN_URL.'uploads/images/default_product.png';
    $file_url = ADMIN_URL.'uploads/images/products/'.$row['photo'];
    if (check_file_exists($file_url)) {
        $pdt_photo = $file_url;
    }    

    $product_Id      = $row['pdt_id'];
    $product_title   = $row['pdt_title'];
    $discounted_price = $row['pdt_price'] - ($row['pdt_price'] * $row['pdt_discount'] / 100);
    $product_price   = $discounted_price;
    $product_photo   = $pdt_photo;
    $product_barcode = $row['pdt_barcode'];
    

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $exist = false;
    $product_ids = array_column($_SESSION['cart'], 'product_Id');
    $found_key = array_search($product_Id, $product_ids);
    if ($found_key !== false) {
        unset($_SESSION['cart'][$product_Id]);
        $_SESSION['count'] -= 1;
        $key = 0;
        echo json_encode(['key' => $key]);
        $exist = true;
        exit();
    }

    if(!$exist){
        $_SESSION['cart'][$product_Id] = [
            'product_Id'        =>  $product_Id,
            'product_title'     =>  $product_title,
            'product_price'     =>  $product_price,
            'product_quantity'  =>  $_POST['product_qty'],
            'product_barcode'   =>  $product_barcode,
            'product_photo'     =>  $product_photo,
            'product_status'     => 1
        ];
            $key = 1;
            echo json_encode(['key' => $key]);
            $_SESSION['count'] += 1;
    }
}

if(isset($_POST['order_no'])){
   $query = $dblms->querylms('UPDATE '.ORDER.' 
                                SET
                                   is_deleted = 1
                                 
                                WHERE order_no = '.$_POST['order_no'].'');

   if($query){
        $key = 1;
        echo json_encode(['key' => $key]);
   }
}