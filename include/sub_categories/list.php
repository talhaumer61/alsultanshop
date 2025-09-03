<?php
$current_page   = CONTROLER;
$search_word    = '';
$search_by      = '';
$filters        = 'search';

if (!empty($_GET['href'])) {
    $href            = cleanvars($_GET['href']);
    $search_by      .= ' AND (c.cat_href = "'.$href.'")';
    $filters        .= '&href='.$href.'';
}

if (!empty($_GET['search_word'])) {
    $search_word     = cleanvars($_GET['search_word']);
    $search_by      .= ' AND (sc.subcat_title LIKE "%'.$search_word.'%")';
    $filters        .= '&search_word='.$search_word.'';
}
$condition = array ( 
                     'select'       =>  'sc.subcat_id, sc.subcat_title, sc.subcat_href, sc.subcat_photo, c.cat_title'
                    ,'join' 	    =>  'INNER JOIN '.CATEGORY.' c ON c.cat_id = sc.id_cat AND c.cat_status = 1 AND c.is_deleted = 0'
                    ,'where' 	    =>  array( 
                                                 'sc.is_deleted'    =>   0
                                                ,'sc.subcat_status' =>   1
                                            )
                    ,'search_by'    =>  ''.$search_by.''
                    ,'return_type'  =>  'count' 
                   ); 
$count = $dblms->getRows(SUBCATEGORY .' sc', $condition, $sql);
echo'
<section class="shop__section section--padding">
    <div class="container-fluid">
        <div class="product__view--mode d-flex align-items-center justify-content-between mb-5">
            <!-- Heading on the left -->
            <div class="product__view--mode__heading">
                <h4>Showing Sub Categories from <span class="text-danger">'.(!empty($_GET['href']) ? moduleName($_GET['href']) : 'All Categories').'</span></h4>
            </div>
            
            <!-- Search bar on the right -->
            <div class="product__view--mode__list product__view--search d-none d-lg-block">
                <form class="product__view--search__form" autocomplete="off">
                    <label>
                        <input type="hidden" name="href" value="'.$href.'">
                        <input type="text" class="product__view--search__input" placeholder="Search..." name="search_word" value="'.$search_word.'">
                    </label>
                    <button class="product__view--search__btn" type="submit" name="search">
                        <svg class="product__view--search__btn--svg" xmlns="http://www.w3.org/2000/svg" width="22.51" height="20.443" viewBox="0 0 512 512">
                            <path d="M221.09 64a157.09 157.09 0 10157.09 157.09A157.1 157.1 0 00221.09 64z" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"/>
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="32" d="M338.29 338.29L448 448"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>';

        if ($page == 0 || empty($page)) { $page = 1; }
        $prev       = $page - 1;
        $next       = $page + 1;
        $lastpage   = ceil($count / $Limit);   //lastpage = total pages // items per page, rounded up
        $lpm1       = $lastpage - 1;

        $condition['order_by'] = "sc.subcat_id DESC LIMIT ".($page - 1) * $Limit.",$Limit";
        $condition['return_type'] = 'all';

        $rowsList = $dblms->getRows(SUBCATEGORY.' sc', $condition, $sql);
        if($rowsList){
            echo'
            <div class="row blog__section--inner">';
                $srno = ($page == 1 ? 0 : ($page - 1) * $Limit);
                foreach ($rowsList as $row) {
                    $srno++;
                    $subcat_photo = ADMIN_URL.'uploads/images/default_product.png';
                    $file_url = ADMIN_URL.'uploads/images/subcategory/'.$row['subcat_photo'];
                    if (check_file_exists($file_url)) {
                        $subcat_photo = $file_url;
                    }
                    echo '                    
                    <div class="col-12 col-sm-6 col-md-3 mb-30">
                        <div class="blog__items border">
                            <div class="blog__thumbnail">
                                <a class="blog__thumbnail--link" href="'.SITE_URL.'products?href='.$row['subcat_href'].'">
                                    <img class="blog__thumbnail--img" src="'.$subcat_photo.'" alt="blog-img">
                                </a>
                            </div>
                            <div class="blog__content style2">
                                <h3 class="blog__content--title style2"><a href="'.SITE_URL.'products?href='.$row['subcat_href'].'">'.$row['subcat_title'].'</a></h3>
                                <a class="blog__content--btn style2 primary__btn" href="'.SITE_URL.'products?href='.$row['subcat_href'].'">Shop Now </a>
                            </div>
                        </div>
                    </div>';
                }
                echo'
            </div>';
            include_once('include/pagination.php');
        } else {            
            echo '<h3 align="center" class="p-5 mb-0 text-danger bg-white border rounded">No Record Found...!</h3>';
        }
        echo'
    </div>
</section>';