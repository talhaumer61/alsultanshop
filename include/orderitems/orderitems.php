<?php
if(!isset($_SESSION['login'])){
    header('location: Login');
}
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
                    <h2 class="account__content--title h3 mb-20">Orders Items of  #'.$_GET['order_no'].'</h2>
                    
                    <div class="account__table--area">
                        
                        <table class="account__table">
                            <thead class="account__table--header">
                                <tr class="account__table--header__child">
                                    <th class="account__table--header__child--items">Sr.</th>
                                    <th class="account__table--header__child--items">Title</th>
                                    <th class="account__table--header__child--items">Product</th>
                                    <th class="account__table--header__child--items">Quantity</th>
                                    <th class="account__table--header__child--items">Product Price</th>
                                    <th class="account__table--header__child--items">Total Price</th>    	 	 	 	
                                </tr>
                            </thead>';
                        if(isset($_SESSION['login'])){
                                $query = $dblms->querylms('SELECT *
                                                            FROM '.ORDER.' AS o 
                                                            INNER JOIN '.ORDERITEMS.' AS i ON o.order_id = i.order_id 
                                                            INNER JOIN '.PRODUCT.' AS p ON p.pdt_id = i.product_id AND p.pdt_status = 1 AND p.is_deleted = 0
                                                            LEFT JOIN '.PHOTO.' AS ph ON ph.id_pdt = p.pdt_id AND ph.photo_status = 1 AND ph.is_deleted = 0
                                                            WHERE o.order_id = '.$_GET['order_id'].' 
                                                            GROUP BY i.product_id
                                                        ');
                            if(mysqli_num_rows($query) > 0) {
                                echo'
                                <tbody class="account__table--body mobile__none">';
                                    while($row = mysqli_fetch_array($query)) {
                                        $pdt_photo  = ADMIN_URL.'uploads/images/default_product.png';
                                        $file_url   = ADMIN_URL.'uploads/images/products/'.$row['photo'];
                                        if(!empty($row['photo']) && check_file_exists($file_url)){
                                            $pdt_photo = $file_url;
                                        }
                                        echo'
                                        <tr class="account__table--body__child">
                                            <td class="account__table--body__child--items">'.$c++.'</td>
                                            <td class="account__table--body__child--items">'.$row['pdt_title'].'</td>
                                            <td class="account__table--body__child--items"><img src="'.$pdt_photo.'" style="width:60px"></td>
                                            <td class="account__table--body__child--items">'.$row['quantity'].'</td>
                                            <td class="account__table--body__child--items">'.$row['price_per_unit'].' PKR</td>
                                            <td class="account__table--body__child--items">'.$row['total_price'].' PKR</td>
                                        </tr>';
                                }
                            }
                        }
                                echo'
                                </tbody>';
                            if(isset($_SESSION['login'])){
                                $query = $dblms->querylms('SELECT *
                                                            FROM '.ORDER.' AS o 
                                                            INNER JOIN '.ORDERITEMS.' AS i ON o.order_id = i.order_id 
                                                            INNER JOIN '.PRODUCT.' AS p ON p.pdt_id = i.product_id AND p.pdt_status = 1 AND p.is_deleted = 0
                                                            LEFT JOIN '.PHOTO.' AS ph ON ph.id_pdt = p.pdt_id AND ph.photo_status = 1 AND ph.is_deleted = 0
                                                            WHERE o.order_id = '.$_GET['order_id'].' 
                                                            GROUP BY i.product_id
                                                        ');
                                if(mysqli_num_rows($query) > 0) {
                                        echo'
                                    <tbody class="account__table--body mobile__block">';
                                            while($row = mysqli_fetch_array($query)) {
                                                $pdt_photo  = ADMIN_URL.'uploads/images/default_product.png';
                                                $file_url   = ADMIN_URL.'uploads/images/products/'.$row['photo'];
                                                if(!empty($row['photo']) && check_file_exists($file_url)){
                                                    $pdt_photo = $file_url;
                                                }
                                                echo'
                                                <tr class="account__table--body__child">
                                                    <td class="account__table--body__child--items">
                                                        <strong>Sr.</strong>
                                                        <span>#2014</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Title</strong>
                                                        <span>'.$row['pdt_title'].'</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Product</strong>
                                                        <span><img src="'.$pdt_photo.'" style="width:50px"></span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Quantity</strong>
                                                        <span>'.$row['quantity'].'</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Product Price</strong>
                                                        <span>'.$row['price_per_unit'].' PKR</span>
                                                    </td>
                                                    <td class="account__table--body__child--items">
                                                        <strong>Product Price</strong>
                                                        <span>'.$row['total_price'].' PKR</span>
                                                    </td>
                                                </tr>';
                                            }
                                    echo'
                                    </tbody>';
                                }
                            }
                            
                        echo'
                        </table>
                        <a href="'.SITE_URL.'my-account" class="btn btn-danger p-3 fs-4 mt-3" name="history">Order History</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>';
require_once 'home/shipping.php';