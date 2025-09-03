<?php 
$condition = array ( 
                     'select'       =>  "heading, sub_heading, photo"
                    ,'where' 	    =>  array( 
                                                 'status'       => 1
                                                ,'is_deleted'   => 0
                                            )
                    ,'return_type'  =>  'all' 
                   ); 
$SLIDERS = $dblms->getRows(SLIDERS, $condition);
echo'
<section class="hero__slider--section">
    <div class="hero__slider--inner hero__slider--activation swiper">
        <div class="hero__slider--wrapper swiper-wrapper">';
            foreach ($SLIDERS as $key => $value) {
                echo'
                <div class="swiper-slide ">
                    <div class="hero__slider--items home1__slider--bg" style="background: url('.ADMIN_URL.'uploads/images/sliders/'.$value['photo'].'); height: 650px !important">
                        <div class="container-fluid">
                            <div class="hero__slider--items__inner">
                                <div class="row row-cols-1">
                                    <div class="col-xxl-4 col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                        <div class="slider__content">
                                            <p class="slider__content--desc desc1 mb-15"><img class="slider__text--shape__icon" src="'.SITE_URL.'assets/img/icon/text-shape-icon.png" alt="text-shape-icon"> New Collection</p> 
                                            <h2 class="slider__content--maintitle h1">'.$value['heading'].'</h2>
                                            <p class="slider__content--desc desc2 d-sm-2-none mb-40">'.$value['sub_heading'].'</p>
                                            <a class="slider__btn primary__btn" href="'.SITE_URL.'categories">
                                                Shop Now
                                                <span class="fa fa-arrow-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
            }
            echo'
        </div>
        <div class="swiper__nav--btn swiper-button-next"></div>
        <div class="swiper__nav--btn swiper-button-prev"></div>
    </div>
</section>';
?>