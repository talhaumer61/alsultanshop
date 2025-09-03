<?php
$current_page   = CONTROLER;
$search_word    = '';
$search_by      = '';
$filters        = 'search';
$min_price      = '';
$max_price      = '';
$href           = '';

if (!empty($_GET['href'])) {
    $href            = cleanvars($_GET['href']);
    $search_by      .= 'AND (sc.subcat_href = "'.$href.'")';
    $filters        .= '&href='.$href.'';
}

if (!empty($_GET['search_word'])) {
    $search_word     = cleanvars($_GET['search_word']);
    $search_by      .= 'AND (p.pdt_title LIKE "%'.$search_word.'%")';
    $filters        .= '&search_word='.$search_word.'';
}

if (!empty($_GET['min_price']) && !empty($_GET['max_price'])) {
    $min_price = cleanvars($_GET['min_price']);
    $max_price = cleanvars($_GET['max_price']);
    $search_by .= ' AND (p.pdt_price BETWEEN '.$min_price.' AND '.$max_price.')';
    $filters   .= '&min_price='.$min_price.'&max_price='.$max_price;
    
} elseif (!empty($_GET['min_price'])) {

    $min_price = cleanvars($_GET['min_price']);
    $search_by .= ' AND (p.pdt_price >= '.$min_price.')';
    $filters   .= '&min_price='.$min_price;

} elseif (!empty($_GET['max_price'])) {

    $max_price = cleanvars($_GET['max_price']);
    $search_by .= ' AND (p.pdt_price <= '.$max_price.')';
    $filters   .= '&max_price='.$max_price;
}

$condition = array ( 
                     'select'       =>  'p.*, sc.subcat_title'
                    ,'join' 	    =>  'INNER JOIN '.CATEGORY.' c ON c.cat_id = p.id_cat AND c.cat_status = 1 AND c.is_deleted = 0
                                         INNER JOIN '.SUBCATEGORY.' sc ON sc.subcat_id = p.id_subcat AND sc.subcat_status = 1 AND sc.is_deleted = 0'
                    ,'where' 	    =>  array( 
                                                 'p.is_deleted'    => 0
                                                ,'p.pdt_status'    => 1
                                            )
                    ,'search_by'    =>  ''.$search_by.''
                    ,'group_by'     =>  'p.pdt_id'
                    ,'order_by'     =>  'p.pdt_id DESC'
                    ,'return_type'  =>  'count' 
                   );
$count = $dblms->getRows(PRODUCT.' p', $condition);
echo'
<div class="col-xl-9 col-lg-8">';
    if ($page == 0 || empty($page)) { $page = 1; }
    $prev       = $page - 1;
    $next       = $page + 1;
    $lastpage   = ceil($count / $Limit);   //lastpage = total pages // items per page, rounded up
    $lpm1       = $lastpage - 1;

    $condition['order_by'] = "p.pdt_id DESC LIMIT ".($page - 1) * $Limit.",$Limit";
    $condition['return_type'] = 'all';

    $rowsList = $dblms->getRows(PRODUCT.' p', $condition, $sql);
    //////
    $isLoggedIn = isset($_SESSION['login']) ;

    if(isset($_SESSION['login'])){
        $arr = [];
        $wishlist = $dblms->querylms('SELECT * FROM '.WISHLIST.' WHERE  id_user = '.$_SESSION['login']['LOGIN_ID'].'' );
        while($row = mysqli_fetch_array($wishlist)){
            $arr[] = $row['pdt_id'];
        }
    }
    ///////
    if($rowsList){
        echo'
        <div class="product__view--mode__heading mb-5">
            <h4>
                Showing Products from <span class="text-danger">'.(!empty($_GET['href']) ? moduleName($_GET['href']) : 'All Sub Categories').'</span>
                '.(!empty($search_word) ? 'with title <span class="text-danger">'.$search_word.'</span>' : '').'
            </h4>
        </div>
        <div class="shop__product--wrapper">
            <div class="product__section--inner product__grid--inner">
                <div class="row row-cols-xl-4 row-cols-lg-3 row-cols-md-3 row-cols-2 mb--n30">';
                    $cartItems = (isset($_SESSION['cart']) ? $_SESSION['cart'] : []);
                    $srno = ($page == 1 ? 0 : ($page - 1) * $Limit);
                    foreach ($rowsList as $row) {
                        $isInCart = false;
                        if (array_key_exists($row['pdt_id'], $cartItems)) {
                            $isInCart = true;
                        }
                        $srno++;
                        echo ' 
                        <div class="col mb-30">
                            <div class="product__items ">
                                <input type="hidden" value="'.$row['pdt_id'].'" class="pdt_id">
                                <input type="hidden" value="1" class="pdt_qty">
                                <div class="product__items--thumbnail">
                                    <a class="product__items--link" href="'.SITE_URL.'products/'.$row['pdt_href'].'">';
                                        $imagequery = $dblms->querylms('SELECT ph.photo
                                                                        FROM '.PHOTO.' ph
                                                                        WHERE ph.is_deleted = 0
                                                                        AND ph.photo_status = 1
                                                                        AND ph.id_pdt       = '.$row['pdt_id'].'
                                                                        LIMIT 2
                                                                    ');
                                        if(mysqli_num_rows($imagequery) > 0){
                                            $i=0;
                                            while ($valImg = mysqli_fetch_array($imagequery)) {                                                
                                                $i++;
                                                $pdt_photo = ADMIN_URL.'uploads/images/default_product.png';
                                                $file_url = ADMIN_URL.'uploads/images/products/'.$valImg['photo'];
                                                if (check_file_exists($file_url)) {
                                                    $pdt_photo = $file_url;
                                                }
                                                echo'<img class="product__items--img product__'.($i==1 ? 'primary' : 'secondary').'--img pdt_img" src="'.$pdt_photo.'" alt="product-img" style="width:100%">';
                                            }
                                        } else {
                                            echo'<img class="product__items--img product__primary--img pdt_img" src="'.ADMIN_URL.'uploads/images/default_product.png" alt="product-img" style="width:100%">';
                                        }
                                        $discounted_price = $row['pdt_price'] - ($row['pdt_price'] * $row['pdt_discount'] / 100);
                                        echo'
                                    <div class="product__badge">
                                        <span class="product__badge--items sale">' . (($row['pdt_discount'] > 0) ? 'Flat ' . $row['pdt_discount'] . '% Off' : 'Sale') . '</span>
                                    </div>
                                </div>
                                <div class="product__items--content">
                                    <span class="product__items--content__subtitle">'.$row['subcat_title'].'</span>
                                    <h3 class="product__items--content__title h4"><a href="'.SITE_URL.'products/'.$row['pdt_href'].'">'.$row['pdt_title'].'</a></h3>
                                    <div class="product__items--price">
                                        <span class="current__price">PKR '.$discounted_price.'</span>';
                                        if ($row['pdt_discount'] > 0) {
                                                echo '<span class="price__divided"></span>
                                                    <span class="old__price">PKR ' . $row['pdt_price'] . '</span>';
                                            }
                                    echo'
                                    </div>
                                    <ul class="rating product__rating d-flex">
                                        <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                        <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                        <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                        <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                        <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                    </ul>

                                    <ul class="product__items--action d-flex">
                                        <li class="product__items--action__list clr" style="">
                                            <a class="product__items--action__btn add__to--cart cart_btn" style="'.($isInCart ? 'background-color:#ee2761; border-radius:5px; color:white' : 'color:grey !important;').'" id="btn-remove" data-id="'.$row['pdt_id'].'">
                                                <span class="add__to--cart__text" style="'.($isInCart ? 'color:white;' : '').'">'.($isInCart ? '<i class="fas fa-shopping-cart"></i> - Remove' : '<i class="fas fa-shopping-cart"></i> + Add to cart').'</span>
                                            </a>
                                        </li>
                                       <li class="product__items--action__list ">
                                            <a class="product__items--action__btn wish2 ' .($isLoggedIn ? ' addwishlist' : ' showMsg').'" style="'.($isLoggedIn ? (in_array($row['pdt_id'], $arr) ? 'background-color:#ee2761; border-radius:5px' : 'background-color:white; color:grey') : '').'">
                                                <span class="far fa-heart heart_icon" style="'.($isLoggedIn ? (in_array($row['pdt_id'], $arr) ? 'color:white;' : '') : '').'"></span>
                                            </a>
                                        </li>
                                        <li class="product__items--action__list">
                                            <a class="product__items--action__btn" data-open="modal1" href="'.SITE_URL.'products/'.$row['pdt_href'].'">
                                                <svg class="product__items--action__btn--svg" xmlns="http://www.w3.org/2000/svg"  width="25.51" height="23.443" viewBox="0 0 512 512"><path d="M255.66 112c-77.94 0-157.89 45.11-220.83 135.33a16 16 0 00-.27 17.77C82.92 340.8 161.8 400 255.66 400c92.84 0 173.34-59.38 221.79-135.25a16.14 16.14 0 000-17.47C428.89 172.28 347.8 112 255.66 112z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"/><circle cx="256" cy="256" r="80" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"/></svg>
                                                <span class="visually-hidden">Quick View</span>
                                            </a>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>';
                    }
                    echo'
                </div>
            </div>
        </div>';
        include_once('include/pagination.php');
    } else {            
        echo '<h3 align="center" class="p-5 mb-0 text-danger bg-white border rounded">No Record Found...!</h3>';
    }
    echo'
</div>';