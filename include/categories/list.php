<?php
$sqlCat = $dblms->querylms('SELECT cat_id, cat_title, cat_href, cat_photo 
                            FROM '.CATEGORY.'
                            WHERE cat_status  = 1
                            AND is_deleted    = 0
                        ');
echo'
<section class="blog__section section--padding">
    <div class="container">
        <div class="section__heading text-center mb-50">
            <h2 class="section__heading--maintitle">All we have in Categories</h2>
        </div>
        <div class="blog__section--inner">
            <div class="row row-cols-lg-3 row-cols-md-2 row-cols-sm-2 row-cols-sm-u-2 row-cols-1 mb--n30">';
                while($valCat = mysqli_fetch_array($sqlCat)){
                    $cat_photo = ADMIN_URL.'uploads/images/default_product.png';
                    $file_url = ADMIN_URL.'uploads/images/category/'.$valCat['cat_photo'];
                    if (check_file_exists($file_url)) {
                        $cat_photo = $file_url;
                    }
                    echo'
                    <div class="col mb-30">
                        <div class="blog__items">
                            <div class="blog__thumbnail">
                                <a class="blog__thumbnail--link" href="'.SITE_URL.'sub-categories?href='.$valCat['cat_href'].'">
                                    <img class="blog__thumbnail--img" src="'.$cat_photo.'" alt="blog-img">
                                </a>
                            </div>
                            <div class="blog__content">
                                <h3 class="blog__content--title">
                                    <a href="'.SITE_URL.'sub-categories?href='.$valCat['cat_href'].'">'.$valCat['cat_title'].'</a>
                                </h3>
                                <a class="blog__content--btn primary__btn" href="'.SITE_URL.'sub-categories?href='.$valCat['cat_href'].'">View Products </a>
                            </div>
                        </div>
                    </div>';
                }
                echo'
            </div>
        </div>
    </div>
</section>';