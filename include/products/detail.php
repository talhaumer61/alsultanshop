<?php
$condition = array ( 
                     'select'       =>  'p.*, c.cat_title, sc.subcat_title'                                        
                    ,'join' 	    =>  'INNER JOIN '.CATEGORY.' c ON c.cat_id = p.id_cat AND c.cat_status = 1 AND c.is_deleted = 0
                                         INNER JOIN '.SUBCATEGORY.' sc ON sc.subcat_id = p.id_subcat AND sc.subcat_status = 1 AND sc.is_deleted = 0'
                    ,'where' 	    =>  array( 
                                                 'p.is_deleted'     => 0
                                                ,'p.pdt_status'     => 1
                                                ,'p.pdt_href'       => ZONE
                                            )
                    ,'return_type'  =>  'single' 
                   );
$row = $dblms->getRows(PRODUCT.' p', $condition);

if(!isset($_SESSION['count'])){
    $_SESSION['count'] = 0;
}
$cartItems = (isset($_SESSION['cart']) ? $_SESSION['cart'] : []);


    $photoCondition = array(
                            'select'        => 'photo, photo_color_id',
                            'where'         => array(
                                                        'id_pdt'        => $row['pdt_id'],
                                                        'is_deleted'    => 0,
                                                        'photo_status'  => 1
                                                    ),
                            'return_type'   => 'all',
    );
    $photos = $dblms->getRows(PHOTO, $photoCondition);

    $isInCart = false;
    if (array_key_exists($row['pdt_id'], $cartItems)) {
    $isInCart = true;
    }
    $arrayPhotos      =  [];
    $matchingColorId = null;
    // $redPhotos     =  [];
    // $greenPhotos   =  [];
    // $bluePhotos    =  [];
    // $darkredPhotos =  [];
    // $yellowPhotos  =  [];

echo'
<main class="main__content_wrapper my-5"
    <section class="product__details--section section--padding">
        <div class="container">
            <div class="row row-cols-lg-2 row-cols-md-2">
                <div class="col" id="slider_image">                        
                    <div class="exzoom" id="exzoom">
                        <!-- Images -->
                        <div class="exzoom_img_box">
                            <ul class="exzoom_img_ul">';
                                if($photos){
                                    foreach ($photos as $valPhoto) {
                                        if ($matchingColorId === null) {

                                            $matchingColorId = $valPhoto['photo_color_id']; 

                                        }
                                        if ($valPhoto['photo_color_id'] == $matchingColorId) {

                                            $pdt_photo = ADMIN_URL.'uploads/images/default_product.png';
                                            $file_url = ADMIN_URL.'uploads/images/products/'.$valPhoto['photo'];
                                            if(check_file_exists($file_url)){
                                                $pdt_photo = $file_url;
                                            }
                                            $arrayPhotos[] = $pdt_photo;
                                            
                                        }
                                    } 
                                    if(!empty($arrayPhotos)){
                                        foreach ($arrayPhotos as $arrayPhoto) {
                                            echo '<li><img src="' . $arrayPhoto . '" style="width:100%; margin-top:0px !important;"></li>';
                                        }                                    
                                    }
                                } else {
                                    $pdt_photo = ADMIN_URL.'uploads/images/default_product.png';
                                    echo'<li><img src="'.$pdt_photo.'" style="width:100%; margin-top:0px !important;"></li>';
                                }
                                $discounted_price = $row['pdt_price'] - ($row['pdt_price'] * $row['pdt_discount'] / 100);
                                echo'
                            </ul>
                        </div>
                        <div class="exzoom_nav"></div>
                        <!-- Nav Buttons -->
                    </div>
                </div>  
                <div class="col">
                    <div class="product__details--info">
                        <form action="#">
                            <input type="hidden" value="'.$row['pdt_id'].'" id="product-id">
                            <img class="product__media--preview__items--img" src="'. ADMIN_URL.'uploads/images/products/'. $row['photo'].'" style="display:none" id="pdtphoto">
                            <h2 class="product__details--info__title mb-15" id="product-title">'.html_entity_decode($row['pdt_title']).'</h2>
                            <div class="product__details--info__price mb-10">
                                <span class="current__price" id="product-price">PKR '.$discounted_price.'</span>';
                               if ($row['pdt_discount'] > 0) {
                                    echo '<span class="price__divided"></span>
                                         <span class="old__price">PKR ' . $row['pdt_price'] . '</span>';
                                }
                            echo'
                            </div>
                            <div class="product__details--info__rating d-flex align-items-center mb-15">
                                <ul class="rating d-flex justify-content-center">                                
                                    <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                    <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                    <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                    <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                    <li class="rating__list"><span class="fa fa-star text-warning"></span></li>
                                </ul>
                                <span class="product__items--rating__count--number">(24)</span>
                            </div>
                            <p class="product__details--info__desc mb-15">'.html_entity_decode(html_entity_decode($row['pdt_short_desc'])).'</p>
                            <div class="product__variant">
                                <div class="product__variant--list mb-10">
                                    <fieldset class="variant__input--fieldset">
                                        <legend class="product__variant--title mb-8">Color :</legend>';
                                        $colors = get_color();
                                        $first = true;
                                        foreach ($colors as $color) {
                                            if(isset($valPhoto['photo_color_id'])){
                                                foreach ($photos as $valPhoto) {
                                                    if($color['id'] == $valPhoto['photo_color_id']){

                                                        $id = $color['id'];
                                                        $for = $color['for'];
                                                        $input_id = $color['input_id'];
                                                        $colorCode = $color['color_code'];
                                                        $colorTitle = $color['title'];
                                                        $checked = $first ? 'checked' : ''; 
                                                        $first = false; 

                                                        echo'
                                                        <input id="'.$input_id.'" name="color" value="'.$id.'" type="radio" '.$checked.' data-pdt-id="'.$row['pdt_id'].'">
                                                        <label class="variant__color--value red" for="'.$for.'" title="'.$colorTitle.'" style="background-color:'.$colorCode.';"></label>';
                                                        break;
                                                    }
                                                }
                                            }
                                            
                                        }
                                    echo'
                                    </fieldset>
                                 </div>
                                <div class="product__variant--list quantity d-flex align-items-center mb-20">
                                    <div class="quantity__box" id="qty_box">
                                        <button type="button" class="quantity__value quickview__value--quantity decrease" id="minus_btn" value="Decrease Value">-</button>
                                        <label>
                                            <input type="number" class="quantity__number quickview__value--number" value="1" id="quantity" readonly />
                                        </label>
                                        <button type="button" class="quantity__value quickview__value--quantity increase" id="plus_btn" value="Increase Value">+</button>
                                    </div>
                                    <a href="'.SITE_URL.'product/'.$row['pdt_href'].'?para='.$row['pdt_href'].'" class="quickview__cart--btn primary__btn" role="button" id="btn" style="'.($isInCart ? 'background-color:#061738; color:white;' : '').'">'.($isInCart ? 'Remove' : 'Add to Cart').'</a> 
                                </div>
                                <div class="product__variant--list mb-15">
                                    <a href="'.SITE_URL.'cart" class="variant__buy--now__btn primary__btn text-center" type="submit" role="button">Buy it now</a>
                                </div>
                                <div class="product__details--info__meta">
                                    <p class="product__details--info__meta--list"><strong>Barcode:</strong>  <span id="product-barcode">'.$row['pdt_barcode'].'</span> </p>
                                </div>
                            </div>
                        </form>                  
                    </div>
                </div>
            </div>
        </div>
    </section>
            <!-- Start product details tab section -->
        <section class="product__details--tab__section section--padding">
            <div class="container">
                <div class="row row-cols-1">
                    <div class="col">
                        <ul class="product__details--tab d-flex mb-30">
                            <li class="product__details--tab__list active" data-toggle="tab" data-target="#description">Description</li>
                            <li class="product__details--tab__list" data-toggle="tab" data-target="#reviews">Privacy Policy</li>
                            <li class="product__details--tab__list" data-toggle="tab" data-target="#information">Shipping Policy</li>
                            <li class="product__details--tab__list" data-toggle="tab" data-target="#custom">Refund and Exchange Policy</li>
                            <li class="product__details--tab__list" data-toggle="tab" data-target="#custom1">Terms and Services</li>
                        </ul>
                        <div class="product__details--tab__inner border-radius-10">
                            <div class="tab_content">
                                <div id="description" class="tab_pane active show">
                                    <div class="product__tab--content">
                                        <div class="product__tab--content__step mb-30">
                                            <p class="product__tab--content__desc">'.html_entity_decode(html_entity_decode($row['pdt_long_desc'])).'</p>
                                        </div>
                                    </div> 
                                </div>
                                <div id="reviews" class="tab_pane">
                                    <div class="product__reviews">';
                                            $condition = array ( 
                                                                'select'       =>  'type, description'
                                                                ,'where' 	    =>  array( 
                                                                                            'is_deleted'   => 0
                                                                                            ,'status'       => 1
                                                                                            ,'href'         =>'privacy-policy'
                                                                                        )
                                                                ,'return_type'  =>  'single' 
                                                            );
                                            $row = $dblms->getRows(POLICIES, $condition);
                                            if ($row) {
                                                $policy = get_policies($row['type']);
                                                echo'
                                                <section class="contact__section section--padding">
                                                    <div class="container">
                                                        <div class="main__contact--area position__relative">
                                                            <p>'.html_entity_decode(html_entity_decode($row['description'])).'</p>
                                                        </div>
                                                    </div>
                                                </section>';
                                            }             
                                    echo'
                                    </div>    
                                </div>
                                <div id="information" class="tab_pane">
                                    <div class="product__tab--conten">';
                                        $condition = array ( 
                                                                'select'       =>  'type, description'
                                                                ,'where' 	    =>  array( 
                                                                                            'is_deleted'   => 0
                                                                                            ,'status'       => 1
                                                                                            ,'href'         =>'shipping-policy'
                                                                                        )
                                                                ,'return_type'  =>  'single' 
                                                            );
                                        $row = $dblms->getRows(POLICIES, $condition);
                                        if ($row) {
                                            $policy = get_policies($row['type']);
                                            echo'
                                            <section class="contact__section section--padding">
                                                <div class="container">
                                                    <div class="main__contact--area position__relative">
                                                        <p>'.html_entity_decode(html_entity_decode($row['description'])).'</p>
                                                    </div>
                                                </div>
                                            </section>';
                                        }             
                                    echo'
                                    </div> 
                                </div>
                                <div id="custom" class="tab_pane">
                                    <div class="product__tab--content">';
                                    $condition = array ( 
                                        'select'       =>  'type, description'
                                        ,'where' 	    =>  array( 
                                                                    'is_deleted'   => 0
                                                                    ,'status'       => 1
                                                                    ,'href'         =>'refund-and-exchange-policy'
                                                                )
                                        ,'return_type'  =>  'single' 
                                    );
                                    $row = $dblms->getRows(POLICIES, $condition);
                                    if ($row) {
                                        $policy = get_policies($row['type']);
                                        echo'
                                        <section class="contact__section section--padding">
                                            <div class="container">
                                                <div class="main__contact--area position__relative">
                                                    <p>'.html_entity_decode(html_entity_decode($row['description'])).'</p>
                                                </div>
                                            </div>
                                        </section>';
                                    } 
                                    echo'
                                    </div> 
                                </div>
                                <div id="custom1" class="tab_pane">
                                    <div class="product__tab--content">';
                                    $condition = array ( 
                                        'select'       =>  'type, description'
                                        ,'where' 	    =>  array( 
                                                                    'is_deleted'   => 0
                                                                    ,'status'       => 1
                                                                    ,'href'         =>'terms-of-service'
                                                                )
                                        ,'return_type'  =>  'single' 
                                    );
                                    $row = $dblms->getRows(POLICIES, $condition);
                                    if ($row) {
                                        $policy = get_policies($row['type']);
                                        echo'
                                        <section class="contact__section section--padding">
                                            <div class="container">
                                                <div class="main__contact--area position__relative">
                                                    <p>'.html_entity_decode(html_entity_decode($row['description'])).'</p>
                                                </div>
                                            </div>
                                        </section>';
                                    } 
                                    echo'
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End product details tab section -->
</main>';

?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){


        var c = 0;
        $('#plus_btn').click(function() {
            c=c+1;
            $('#quantity').val(c);
        });
        $('#minus_btn').click(function() {
            c = c-1;
            if(c < 1){
                c = 1;
                $('#quantity').val(c);
            }else{
                $('#quantity').val(c);
            }
        });
        $('#btn').click(function(e) {
            e.preventDefault();
            var productId       =  $('#product-id').val();

            var productQuantity =  $('#quantity').val();


            if($(this).text().includes('Remove')) {
                    $(this).html('Add to cart');
                    $(this).css({
                        'background-color': '#ee2761',
                        'color': 'white'
                });
                $('#qty_box').removeAttr('style');
                showToast('Success', 'Item remove from your cart!', 'danger');  
            } else {
                $(this).html('Remove');
                $(this).css({
                    'background-color': '#061738',
                    'color': 'white'
                });
                $('#qty_box').hide();
                showToast('Success', 'Item added to your cart!', 'success');
            }
            
            {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>include/ajax/get_AddInCart.php",
                    type: 'POST',
                    data: { 
                            product_id         :    productId,
                            product_qty        :    productQuantity,
                        },
                    success: function(data){
                        var response = JSON.parse(data);
                        var check = response.key;
                        
                        console.log(check);
                        if(check){
                            // Increment the cart 
                            var countval = parseFloat($('#itemscount1').text());
                            var increment  = count(countval);
                            $('#itemscount1 , #itemscount2').text(increment);

                        }else{

                            // Decrement the cart 
                            var countval = parseFloat($('#itemscount1').text());
                            var increment  = decount(countval);
                            $('#itemscount1 , #itemscount2').text(increment);

                        }
                    }
                });
            }
        }); 

        $('input[name="color"]').on('click', function() {
            var selectedColorId = $(this).val();
            var productId = $(this).data('pdt-id');

            console.log(productId);

            $.ajax({
                    url:"<?php echo SITE_URL; ?>include/ajax/get_photo_id.php",
                    type:"POST",
                    data:{
                        selectedColorId : selectedColorId,
                        productId : productId
                    },
                    success: function(response){

                        $('#slider_image').html(response);
                        
                        $('.exzoom').exzoom({
                            autoPlay: true,
                            autoPlayTimeout: 3000
                        });
                        
                    }
            });
        
        });

    });

</script>