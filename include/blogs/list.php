<?php
// require_once 'breadcrumb.php';
$condition = array ( 
                     'select'       =>  'blog_id, blog_title, blog_photo, blog_href'
                    ,'where' 	    =>  array( 
                                                 'is_deleted'    => 0
                                                ,'blog_status'    => 1
                                            )
                    ,'return_type'  =>  'all' 
                   );
$BLOGS = $dblms->getRows(BLOGS, $condition);

echo '
        <!-- Start blog section -->
        <section class="blog__section section--padding">
            <div class="container">
                <div class="section__heading text-center mb-50">
                    <h2 class="section__heading--maintitle">From The Blog</h2>
                </div>
                <div class="blog__section--inner">
                    <div class="row row-cols-lg-3 row-cols-md-2 row-cols-sm-2 row-cols-sm-u-2 row-cols-1 mb--n30">';
                    foreach($BLOGS as $key => $blog){
                        echo'
                        <div class="col mb-30">
                            <div class="blog__items">
                                <div class="blog__thumbnail">
                                    <a class="blog__thumbnail--link" href="'.SITE_URL.'blogs/'.$blog['blog_href'].'"><img class="blog__thumbnail--img" src="'.ADMIN_URL.'uploads/images/blogs/'.$blog['blog_photo'].'" alt="blog-img"></a>
                                </div>
                                <div class="blog__content">
                                    <h3 class="blog__content--title"><a href="'.SITE_URL.'blogs/'.$blog['blog_href'].'">'.$blog['blog_title'].'</a></h3>
                                    <a class="blog__content--btn primary__btn" href="'.SITE_URL.'blogs/'.$blog['blog_href'].'">Read more </a>
                                </div>
                            </div>
                        </div>';
                    }
                        echo'
                    </div>
                </div>
            </div>
        </section>
        <!-- End blog section -->
';
?>