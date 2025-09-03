<?php
$condition = array ( 
                     'select'       =>  'blog_id, blog_title, blog_photo, blog_detail'                                        
                    ,'where' 	    =>  array( 
                                                 'is_deleted'     => 0
                                                ,'blog_status'     => 1
                                                ,'blog_href'       => ZONE
                                            )
                    ,'return_type'  =>  'single' 
                   );
$row = $dblms->getRows(BLOGS, $condition);
echo'
    <!-- Start blog details section -->
        <section class="blog__details--section section--padding">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class="blog__details--wrapper">
                            <div class="entry__blog">
                                <div class="blog__post--header mb-30">
                                    <h2 class="post__header--title mb-15">'.$row['blog_title'].'</h2>                                     
                                </div>
                                 <div class="blog__thumbnail mb-30">
                                     <img class="blog__thumbnail--img border-radius-10" src="'.ADMIN_URL.'uploads/images/blogs/'.$row['blog_photo'].'" alt="blog-img">
                                 </div>
                                
                                <div class="blog__details--content">
                                    '.html_entity_decode(html_entity_decode($row['blog_detail'])).'
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End blog details section -->
';

