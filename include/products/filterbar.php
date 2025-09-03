<?php
$sqlPro = $dblms->querylms('SELECT pdt_id, pdt_title, pdt_href, pdt_price, pdt_discount 
                            FROM '.PRODUCT.'
                            WHERE pdt_status    = 1
                            AND is_deleted      = 0
                            ORDER BY RAND() LIMIT 3
');
echo'
<div class="col-xl-3 col-lg-4">
    <div class="shop__sidebar--widget widget__area d-none d-lg-block">
        <div class="single__widget widget__search widget__bg">
            <h2 class="widget__title h3">Search</h2>
            <form class="widget__search--form" autocomplete="off">
                <label>
                    <input type="hidden" name="href" value="'.$href.'">
                    <input type="hidden" name="min_price" value="'.$min_price.'">
                    <input type="hidden" name="max_price" value="'.$max_price.'">
                    <input type="text" class="widget__search--form__input" placeholder="Search..." name="search_word" value="'.$search_word.'">
                </label>
                <button class="widget__search--form__btn" type="submit" name="search">
                    <svg class="product__items--action__btn--svg" xmlns="http://www.w3.org/2000/svg" width="22.51" height="20.443" viewBox="0 0 512 512"><path d="M221.09 64a157.09 157.09 0 10157.09 157.09A157.1 157.1 0 00221.09 64z" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"></path><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="M338.29 338.29L448 448"></path></svg>
                </button>
            </form>
        </div>
        <div class="single__widget price__filter widget__bg">
            <h2 class="widget__title h3">Filter By Price</h2>
            <form class="price__filter--form" action="'.SITE_URL.'products" method="GET" autocomplete="off">            
                <input type="hidden" name="href" value="'.$href.'">
                <input type="hidden" name="search_word" value="'.$search_word.'">
                <div class="price__filter--form__inner mb-15 d-flex align-items-center">
                    <div class="price__filter--group">
                        <label class="price__filter--label" for="Filter-Price-GTE2">From</label>
                        <div class="price__filter--input border-radius-5 d-flex align-items-center">
                            <span class="price__filter--currency">PKR</span>
                            <label>
                                <input class="price__filter--input__field border-0" name="min_price" type="number" placeholder="Min_Price" value="'.$min_price.'">
                            </label>
                        </div>
                    </div>
                    <div class="price__divider">
                        <span>-</span>
                    </div>
                    <div class="price__filter--group">
                        <label class="price__filter--label" for="Filter-Price-LTE2">To</label>
                        <div class="price__filter--input border-radius-5 d-flex align-items-center">
                            <span class="price__filter--currency">PKR</span>
                            <label>
                                <input class="price__filter--input__field border-0" name="max_price" type="number" placeholder="Max_Price" value="'.$max_price.'">
                            </label>
                        </div>
                    </div>
                </div>
                <button class="price__filter--btn primary__btn" type="submit" name="search">Filter</button>
            </form>
        </div>
        <div class="single__widget widget__bg">
            <h2 class="widget__title h3">Top Rated Product</h2>
            <div class="product__grid--inner">';
                while($valPro = mysqli_fetch_array($sqlPro)){
                    $discounted_price = $valPro['pdt_price'] - ($valPro['pdt_price'] * $valPro['pdt_discount'] / 100);
                    echo'
                    <div class="product__items product__items--grid d-flex align-items-center">
                        <div class="product__items--grid__thumbnail position__relative">
                            <a class="product__items--link" href="'.SITE_URL.'products/'.$valPro['pdt_href'].'">';
                                $imagequery = $dblms->querylms('SELECT ph.photo
                                                                FROM '.PHOTO.' ph
                                                                WHERE ph.is_deleted = 0
                                                                AND ph.photo_status = 1
                                                                AND ph.id_pdt       = '.$valPro['pdt_id'].'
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
                                echo'
                            </a>
                        </div>
                        <div class="product__items--grid__content">
                            <h3 class="product__items--content__title h4"><a href="'.SITE_URL.'products/'.$valPro['pdt_href'].'">'.$valPro['pdt_title'].'</a></h3>
                            <div class="product__items--price">
                                <span class="current__price">PKR. '.$discounted_price.'</span>';
                                if ($valPro['pdt_discount'] > 0) {
                                    echo'
                                    <span class="price__divided"></span>
                                    <span class="old__price">PKR. '.$valPro['pdt_price'].'</span>';
                                }
                            echo'
                            </div>';
                            // <div class="product__items--price">
                            //     <span class="current__price">PKR. '.$valPro['pdt_price'].'</span>
                            // </div>
                            echo'
                            <ul class="rating product__rating d-flex">
                                <li class="rating__list">
                                    <span class="rating__list--icon">
                                        <svg class="rating__list--icon__svg" xmlns="http://www.w3.org/2000/svg" width="14.105" height="14.732" viewBox="0 0 10.105 9.732">
                                            <path data-name="star - Copy" d="M9.837,3.5,6.73,3.039,5.338.179a.335.335,0,0,0-.571,0L3.375,3.039.268,3.5a.3.3,0,0,0-.178.514L2.347,6.242,1.813,9.4a.314.314,0,0,0,.464.316L5.052,8.232,7.827,9.712A.314.314,0,0,0,8.292,9.4L7.758,6.242l2.257-2.231A.3.3,0,0,0,9.837,3.5Z" transform="translate(0 -0.018)" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </li>
                                <li class="rating__list">
                                    <span class="rating__list--icon">
                                        <svg class="rating__list--icon__svg" xmlns="http://www.w3.org/2000/svg" width="14.105" height="14.732" viewBox="0 0 10.105 9.732">
                                            <path data-name="star - Copy" d="M9.837,3.5,6.73,3.039,5.338.179a.335.335,0,0,0-.571,0L3.375,3.039.268,3.5a.3.3,0,0,0-.178.514L2.347,6.242,1.813,9.4a.314.314,0,0,0,.464.316L5.052,8.232,7.827,9.712A.314.314,0,0,0,8.292,9.4L7.758,6.242l2.257-2.231A.3.3,0,0,0,9.837,3.5Z" transform="translate(0 -0.018)" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </li>
                                <li class="rating__list">
                                    <span class="rating__list--icon">
                                        <svg class="rating__list--icon__svg" xmlns="http://www.w3.org/2000/svg" width="14.105" height="14.732" viewBox="0 0 10.105 9.732">
                                            <path data-name="star - Copy" d="M9.837,3.5,6.73,3.039,5.338.179a.335.335,0,0,0-.571,0L3.375,3.039.268,3.5a.3.3,0,0,0-.178.514L2.347,6.242,1.813,9.4a.314.314,0,0,0,.464.316L5.052,8.232,7.827,9.712A.314.314,0,0,0,8.292,9.4L7.758,6.242l2.257-2.231A.3.3,0,0,0,9.837,3.5Z" transform="translate(0 -0.018)" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </li>
                                <li class="rating__list">
                                    <span class="rating__list--icon">
                                        <svg class="rating__list--icon__svg" xmlns="http://www.w3.org/2000/svg" width="14.105" height="14.732" viewBox="0 0 10.105 9.732">
                                            <path data-name="star - Copy" d="M9.837,3.5,6.73,3.039,5.338.179a.335.335,0,0,0-.571,0L3.375,3.039.268,3.5a.3.3,0,0,0-.178.514L2.347,6.242,1.813,9.4a.314.314,0,0,0,.464.316L5.052,8.232,7.827,9.712A.314.314,0,0,0,8.292,9.4L7.758,6.242l2.257-2.231A.3.3,0,0,0,9.837,3.5Z" transform="translate(0 -0.018)" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </li>
                                <li class="rating__list">
                                    <span class="rating__list--icon">
                                        <svg class="rating__list--icon__svg" xmlns="http://www.w3.org/2000/svg" width="14.105" height="14.732" viewBox="0 0 10.105 9.732">
                                            <path data-name="star - Copy" d="M9.837,3.5,6.73,3.039,5.338.179a.335.335,0,0,0-.571,0L3.375,3.039.268,3.5a.3.3,0,0,0-.178.514L2.347,6.242,1.813,9.4a.314.314,0,0,0,.464.316L5.052,8.232,7.827,9.712A.314.314,0,0,0,8.292,9.4L7.758,6.242l2.257-2.231A.3.3,0,0,0,9.837,3.5Z" transform="translate(0 -0.018)" fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>';
                }
                echo'
            </div>
        </div>
    </div>
</div>';
?>