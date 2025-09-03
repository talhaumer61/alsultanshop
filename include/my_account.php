<?php
if(!isset($_SESSION['login'])){
    header('location: Login');
}else{
    require_once 'my_account/query.php';
    $c = 1;
    echo'
    <section class="my__account--section section--padding">
        <div class="container">
            <div class="my__account--section__inner border-radius-10 d-flex">
                <div class="account__left--sidebar">
                    <h2 class="account__content--title h3 mb-20">My Profile</h2>
                    <ul class="account__menu">
                        <li class="account__menu--list active"><a href="'.SITE_URL.'my-account">Dashboard</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'wishlist">Wishlist</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'profile">Profile</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'password">Change Password</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'logout" role="button">Log Out</a></li>
                    </ul>
                </div>
                <div class="account__wrapper">
                    <div class="account__content">
                        <h2 class="account__content--title h3 mb-20">Orders History</h2>
                        <div class="account__table--area">
                            <table class="account__table">
                                <thead class="account__table--header">
                                    <tr class="account__table--header__child">
                                        <th class="account__table--header__child--items">Sr.</th>
                                        <th class="account__table--header__child--items">Order No</th>
                                        <th class="account__table--header__child--items">Date</th>
                                        <th class="account__table--header__child--items">Payment Status</th>
                                        <th class="account__table--header__child--items">Total Amount</th>
                                        <th class="account__table--header__child--items" style="text-align: center;">Action</th>	 	 	 	
                                    </tr>
                                </thead>';
                                if(isset($_SESSION['login'])){
                                    $query = $dblms->querylms('SELECT order_no, order_id, user_email, date_added, total_amount
                                                                FROM '.ORDER.' 
                                                                WHERE id_user   = "'.$_SESSION['login']['LOGIN_ID'].'" 
                                                                AND is_deleted  = 0
                                                            ');
                                        if(mysqli_num_rows($query) > 0) {	
                                            echo'
                                            <tbody class="account__table--body mobile__none">';
                                            while($row = mysqli_fetch_array($query)) {
                                                echo'
                                                <tr class="account__table--body__child">
                                                    <td class="account__table--body__child--items">'.$c++.'</td>
                                                    <td class="account__table--body__child--items">'.$row['order_no'].'</td>
                                                    <td class="account__table--body__child--items">'.$row['date_added'].'</td>
                                                    <td class="account__table--body__child--items">Pending</td>
                                                    <td class="account__table--body__child--items">'.$row['total_amount'].' PKR</td>
                                                    <td class="account__table--body__child--items">
                                                        <a href="'.SITE_URL.'orderitems?order_no='.$row['order_no'].'&order_id='.$row['order_id'].'" class="btn btn-xs btn-primary" data-toggle="tooltip" title="View Order"><i class="fa fa-eye"></i></a>
                                                        <a href="'.SITE_URL.'cart?order_no='.$row['order_no'].'&order_id='.$row['order_id'].'" class="btn btn-xs btn-info" data-toggle="tooltip" title="Edit Order"><i class="fa fa-edit"></i></a>
                                                        <a class="btn btn-danger btn-xs" onclick="confirm_modal(\''.SITE_URL.CONTROLER.'?deleteid='.$row['order_id'].'\');"><i class="fa fa-trash"></i></a>
                                                </tr>';
                                            }
                                        }
                                        echo'
                                        </tbody>';}
                                if(isset($_SESSION['login'])){
                                    $query = $dblms->querylms('SELECT order_no, order_id, user_email, date_added, total_amount
                                                                FROM '.ORDER.' 
                                                                WHERE id_user   = "'.$_SESSION['login']['LOGIN_ID'].'" 
                                                                AND is_deleted  = 0
                                                            ');
                                        if(mysqli_num_rows($query) > 0) {
                                            echo'
                                            <tbody class="account__table--body mobile__block">';
                                            while($row = mysqli_fetch_array($query)) {     
                                                echo'
                                                <tr class="account__table--body__child">
                                                    <td class="account__table--body__child--items">
                                                        <strong>Sr.</strong>
                                                        <span>'.$c++.'</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Order No</strong>
                                                        <span>'.$row['order_no'].'</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Date</strong>
                                                        <span>'.$row['date_added'].'</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Payment Status</strong>
                                                        <span>Pending</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Total Amount</strong>
                                                        <span>'.$row['total_amount'].' PKR</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Action</strong>
                                                        <span>
                                                            <a href="'.SITE_URL.'include/orderitems?order_no='.$row['order_no'].'&order_id='.$row['order_id'].'" class="btn btn-xs btn-primary" data-toggle="tooltip" title="View Order"><i class="fa fa-eye"></i></a>
                                                            <a href="'.SITE_URL.'include/cart?order_no='.$row['order_no'].'&order_id='.$row['order_id'].'" class="btn btn-xs btn-info" data-toggle="tooltip" title="Edit Order"><i class="fa fa-edit mx-2"></i></a>
                                                            <a class="btn btn-danger btn-xs" onclick="confirm_modal(\''.SITE_URL.CONTROLER.'?deleteid='.$row['order_id'].'\');"><i class="fa fa-trash"></i></a>
                                                        </span>
                                                    </td>
                                                </tr>';
                                            }
                                            echo'
                                            </tbody>';
                                        }
                                    }
                                echo'
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </section>';
    require_once 'home/shipping.php';
}