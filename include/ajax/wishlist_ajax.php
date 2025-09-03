<?php
include ('../../dbsetting/vars_config.php');
include ('../../dbsetting/classdbconection.php');
include ('../../functions/functions.php');
$dblms = new dblms();

if(isset($_POST['product_id'])){

    $query =$dblms->querylms('SELECT * FROM '.WISHLIST.' WHERE pdt_id = '.$_POST['product_id'].'');

    if(mysqli_num_rows($query) > 0){

        $delquery =$dblms->querylms('Delete FROM '.WISHLIST.' WHERE pdt_id = '.$_POST['product_id'].'');
        $key = 0;
        echo json_encode(['key' => $key]); 

    }else{

        $sqlProduct =$dblms->querylms('SELECT * FROM '.PRODUCT.' WHERE pdt_id = '.$_POST['product_id'].' AND pdt_status = 1');
        $row = mysqli_fetch_array($sqlProduct);
        
        if($row){
            $product_Id      = $row['pdt_id'];
            $inserProduct = $dblms->querylms('INSERT INTO '.WISHLIST.' (id_user, pdt_id, id_added, date_added) 
            VALUES(
            "'.$_SESSION['login']['LOGIN_ID'].'",
            "'.$product_Id.'",
            "'.$_SESSION['login']['LOGIN_ID'].'",
            "'.date('y:m:d G:i:s').'"
            )');
            $key = 1;
            echo json_encode(['key' => $key]);
        }
    }
}