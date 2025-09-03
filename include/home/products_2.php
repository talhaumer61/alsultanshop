<?php
$isLoggedIn = isset($_SESSION['login']) ;

if(isset($_SESSION['login'])){
    $arr = [];
    $wishlist = $dblms->querylms('SELECT * FROM '.WISHLIST.' WHERE  id_user = '.$_SESSION['login']['LOGIN_ID'].'' );
    while($row = mysqli_fetch_array($wishlist)){
        $arr[] = $row['pdt_id'];
    }
}

$query = $dblms->querylms('SELECT p.pdt_title, p.pdt_price, p.pdt_discount, p.pdt_id, p.pdt_href, p.id_cat, p.id_subcat, c.cat_title, sc.subcat_title
                            FROM '.PRODUCT.' AS p
                            INNER JOIN '.CATEGORY.' AS c ON c.cat_id = p.id_cat AND c.cat_status = 1 AND c.is_deleted = 0
                            INNER JOIN '.SUBCATEGORY.' AS sc ON sc.subcat_id = p.id_subcat AND sc.subcat_status = 1 AND sc.is_deleted = 0
                            WHERE p.pdt_status  = 1
                            AND p.is_deleted    = 0
                            ORDER BY RAND()
                            LIMIT 10
                        ');
echo'
<section class="product__section section--padding pt-0">
    <div class="container-fluid">
        <div class="section__heading text-center mb-50">
            <h2 class="section__heading--maintitle">Our Best Seller</h2>
        </div>
        <div class="product__section--inner product__swiper--activation swiper">
            <div class="swiper-wrapper">';
                $cartItems = (isset($_SESSION['cart']) ? $_SESSION['cart'] : []);                
                if(mysqli_num_rows($query) > 0){
                    while($row = mysqli_fetch_array($query)){
                        $isInCart = false;
                        if (array_key_exists($row['pdt_id'], $cartItems)) {
                            $isInCart = true;
                        }
                        echo'
                        <div class="swiper-slide">
                            <div class="product__items">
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
                                    </a>
                                    <div class="product__badge">
                                        <span class="product__badge--items sale">' . (($row['pdt_discount'] > 0) ? 'Flat ' . $row['pdt_discount'] . '% Off' : 'Sale') . '</span>
                                    </div>
                                </div>
                                <div class="product__items--content items">
                                    <span class="product__items--content__subtitle product-title">'.$row['cat_title'].','. $row['subcat_title'].'</span>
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
                                            <a class="product__items--action__btn add__to--cart cart_btn" style="'.($isInCart ? 'background-color:#f7911e; border-radius:5px; color:white' : 'color:grey !important;').'" id="btn-remove" data-id="'.$row['pdt_id'].'">
                                                <span class="add__to--cart__text" style="'.($isInCart ? 'color:white;' : '').'">'.($isInCart ? '<i class="fas fa-shopping-cart"></i> - Remove' : '<i class="fas fa-shopping-cart"></i> + Add to cart').'</span>
                                            </a>
                                        </li>
                                       <li class="product__items--action__list ">
                                            <a class="product__items--action__btn wish2 ' .($isLoggedIn ? ' addwishlist' : ' showMsg').'" style="'.($isLoggedIn ? (in_array($row['pdt_id'], $arr) ? 'background-color:#f7911e; border-radius:5px' : 'background-color:white; color:grey') : '').'">
                                                <span class="far fa-heart heart_icon" style="'.($isLoggedIn ? (in_array($row['pdt_id'], $arr) ? 'color:white;' : '') : '').'"></span>
                                            </a>
                                        </li>
                                        <li class="product__items--action__list">
                                            <a class="product__items--action__btn" href="'.SITE_URL.'products/'.$row['pdt_href'].'">
                                                <span class="fa fa-eye"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>';
                    }
                }
                echo'
            </div>
            <div class="swiper__nav--btn swiper-button-next"></div>
            <div class="swiper__nav--btn swiper-button-prev"></div>
        </div>
    </div>
</section>';
?>