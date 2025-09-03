<?php 
if(isset($_POST['pay_now'])){
    do{
        $randomNum = rand(1000000, 9999999);
        $randomNumSql = $dblms->querylms('SELECT order_no FROM '.ORDER.' WHERE order_no = '.$randomNum.'');
    }while(mysqli_num_rows($randomNumSql) > 0);

    $values = array(
         'order_status'      => '2'
        ,'order_no'          => cleanvars($randomNum)
        ,'id_user'           => cleanvars($_SESSION['login']['LOGIN_ID'])
        ,'user_email'        => cleanvars($_POST['email'])
        ,'user_fname'        => cleanvars($_POST['fname'])
        ,'user_lname'        => cleanvars($_POST['lname'])
        ,'city'              => cleanvars($_POST['city'])
        ,'country'           => cleanvars($_POST['country'])
        ,'postal_code'       => cleanvars($_POST['postcode'])
        ,'card_name'         => cleanvars($_POST['cname'])
        ,'atm_no'            => cleanvars($_POST['ccno'])
        ,'phone'             => cleanvars($_POST['phone'])
        ,'expiry_date'       => cleanvars($_POST['expdate'])
        ,'shiping_address'   => cleanvars($_POST['address'])
        ,'total_amount'      => cleanvars($_SESSION['checkout_val'])
        ,'id_added'          => cleanvars($_SESSION['login']['LOGIN_ID'])
        ,'date_added'        => date('Y-m-d G:i:s')
    );
    $sqllms = $dblms->insert(ORDER, $values);

    if($sqllms){
        $latestID = $dblms->lastestid();

        foreach($_SESSION['cart'] as $key => $item){            
            $values = array(
                                 'order_id'           => cleanvars($latestID)
                                ,'product_id'        => cleanvars($item['product_Id'])
                                ,'quantity'          => cleanvars($item['product_quantity'])
                                ,'price_per_unit'    => cleanvars($item['product_price'])
                                ,'total_price'       => cleanvars($item['product_quantity'] * $item['product_price'])
                            );
            $sqllms = $dblms->insert(ORDERITEMS, $values);
        }
        unset($_SESSION['Checkout_val']);
        unset($_SESSION['cart']);
        unset($_SESSION['count']);
        
        sessionMsg('Success', 'Order Place Successfully!', 'success');
        if(isset($_SESSION['login']['LOGIN_ID'])){
            header('location:'.SITE_URL.'my-account');
        }else{
            header('location:'.SITE_URL.'home');
        }
    } else {        
        sessionMsg('Error', 'Something went wrong!', 'error');
        header('location:'.SITE_URL.'cart');
    }
}
if(isset($_POST['update_now'])){
    $values = array(
                         'user_email'        => cleanvars($_POST['email'])
                        ,'user_fname'        => cleanvars($_POST['fname'])
                        ,'user_lname'        => cleanvars($_POST['lname'])
                        ,'city'              => cleanvars($_POST['city'])
                        ,'country'           => cleanvars($_POST['country'])
                        ,'postal_code'       => cleanvars($_POST['postcode'])
                        ,'card_name'         => cleanvars($_POST['cname'])
                        ,'atm_no'            => cleanvars($_POST['ccno'])
                        ,'phone'             => cleanvars($_POST['phone'])
                        ,'expiry_date'       => cleanvars($_POST['expdate'])
                        ,'shiping_address'   => cleanvars($_POST['address'])
                        ,'total_amount'      => cleanvars($_SESSION['checkout_val'])
                        ,'id_modify'         => cleanvars($_SESSION['login']['LOGIN_ID'])
                        ,'date_modify'       => date('Y-m-d G:i:s')
                    );
    $sqllms = $dblms->Update(ORDER, $values, "WHERE order_id = '".$_POST['order_id']."' ");

    if($sqllms){
        $latestID = $_POST['order_id'];

        $sqlDel = $dblms->querylms('DELETE FROM '.ORDERITEMS.' WHERE order_id = '.$latestID.'');

        foreach($_SESSION['update'] as $key => $item){
            $values = array(
                                 'order_id'           => cleanvars($latestID)
                                ,'product_id'        => cleanvars($item['product_Id'])
                                ,'quantity'          => cleanvars($item['product_quantity'])
                                ,'price_per_unit'    => cleanvars($item['product_price'])
                                ,'total_price'       => cleanvars($item['product_quantity'] * $item['product_price'])
                            );
            $sqllms = $dblms->insert(ORDERITEMS, $values);
        }
        unset($_SESSION['Checkout_val']);
        unset($_SESSION['update']);
        unset($_SESSION['count']);
        
        sessionMsg('Success', 'Order Updatd Successfully!', 'info');
        header('location:'.SITE_URL.'my-account');
    } else {        
        sessionMsg('Error', 'Something went wrong!', 'error');
        header('location:'.SITE_URL.'cart');
    }
}