<?php
require_once 'breadcrumb.php';
echo '
        <!-- Start blog section -->
        <section class="blog__section section--padding">
            <div class="container">
                <div class="section__heading text-center mb-50">
                    <h2 class="section__heading--maintitle">From The Blog</h2>
                </div>
                <div class="blog__section--inner">
                    <div class="row row-cols-lg-3 row-cols-md-2 row-cols-sm-2 row-cols-sm-u-2 row-cols-1 mb--n30">';
                    foreach(blog() as $value){
                        echo'
                        <div class="col mb-30">
                            <div class="blog__items">
                                <div class="blog__thumbnail">
                                    <a class="blog__thumbnail--link" href="'.SITE_URL.''.$value['href'].'"><img class="blog__thumbnail--img" src="assets/img/blog/'.$value['photo'].'" alt="blog-img"></a>
                                </div>
                                <div class="blog__content">
                                    <h3 class="blog__content--title"><a href="'.SITE_URL.''.$value['href'].'">'.$value['title'].'</a></h3>
                                    <a class="blog__content--btn primary__btn" href="'.SITE_URL.''.$value['href'].'">Read more </a>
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