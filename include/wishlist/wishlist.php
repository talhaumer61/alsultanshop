<?php
$query = $dblms->querylms('SELECT p.pdt_id, p.pdt_title, p.pdt_price, ph.photo
                            FROM '.WISHLIST.' AS w
                            INNER JOIN '.PRODUCT.' AS p ON p.pdt_id = w.pdt_id AND p.is_deleted = 0 AND p.pdt_status = 1 
                            LEFT JOIN '.PHOTO.' AS ph ON ph.id_pdt = p.pdt_id AND ph.is_deleted = 0 AND ph.photo_status = 1 
                            WHERE w.id_user = '.$_SESSION['login']['LOGIN_ID'].'
                            GROUP BY w.pdt_id
');

echo '
<main class="main__content_wrapper">  
    <!-- Start breadcrumb section -->
    <section class="breadcrumb__section breadcrumb__bg">
        <div class="container">
            <div class="row row-cols-1">
                <div class="col">
                    <div class="breadcrumb__content text-center">
                        <h1 class="breadcrumb__content--title text-white mb-25">Wishlist</h1>
                        <ul class="breadcrumb__content--menu d-flex justify-content-center">
                            <li class="breadcrumb__content--menu__items"><a class="text-white" href="'.SITE_URL.'home">Home</a></li>
                            <li class="breadcrumb__content--menu__items"><span class="text-white">Wishlist</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End breadcrumb section -->

    <!-- cart section start -->
    <section class="cart__section section--padding">
        <div class="container">
            <div class="cart__section--inner">
                <form action="#"> 
                    <h2 class="cart__title mb-40">Wishlist</h2>
                    <div class="cart__table">
                        <table class="cart__table--inner">
                            <thead class="cart__table--header">
                                <tr class="cart__table--header__items">
                                    <th class="cart__table--header__list">Product</th>
                                    <th class="cart__table--header__list">Price</th>
                                    <th class="cart__table--header__list text-center">STOCK STATUS</th>
                                    <th class="cart__table--header__list text-right">ADD TO CART</th>
                                </tr>
                            </thead> 
                            <tbody class="cart__table--body">';
                            $cartItems = (isset($_SESSION['cart']) ? $_SESSION['cart'] : []);
                            if(mysqli_num_rows($query) > 0){
                                while($row = mysqli_fetch_array($query)){
                                    $isInCart = false;
                                    if (array_key_exists($row['pdt_id'], $cartItems)) {
                                        $isInCart = true;
                                    }

                                    $pdt_photo  = ADMIN_URL.'uploads/images/default_product.png';
                                    $file_url   = ADMIN_URL.'uploads/images/products/'.$row['photo'];
                                    if(!empty($row['photo']) && check_file_exists($file_url)){
                                        $pdt_photo = $file_url;
                                    }
                                    echo'
                                    <tr class="cart__table--body__items cart-row">
                                        <input type="hidden" class="pdt_id" value="'.$row['pdt_id'].'">
                                        <input type="hidden" class="pdt_qty" value="1">
                                        <td class="cart__table--body__list">
                                            <div class="cart__product d-flex align-items-center">
                                                <button class="cart__remove--btn wishlist-remove-btn" aria-label="search button" type="button">
                                                    <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 24 24" width="16px" height="16px"><path d="M 4.7070312 3.2929688 L 3.2929688 4.7070312 L 10.585938 12 L 3.2929688 19.292969 L 4.7070312 20.707031 L 12 13.414062 L 19.292969 20.707031 L 20.707031 19.292969 L 13.414062 12 L 20.707031 4.7070312 L 19.292969 3.2929688 L 12 10.585938 L 4.7070312 3.2929688 z"/></svg>
                                                </button>
                                                <div class="cart__thumbnail">
                                                    <a href="product-details.html"><img class="border-radius-5 pdt_img" src="'.$pdt_photo.'" alt="cart-product"></a>
                                                </div>
                                                <div class="cart__content">
                                                    <h4 class="cart__content--title"><a  role="button" class="pdt_title">'.$row['pdt_title'].'</a></h4>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="cart__table--body__list">
                                            <span class="cart__price pdt_price">'.$row['pdt_price'].' PKR</span>
                                        </td>
                                        <td class="cart__table--body__list text-center">
                                            <span class="in__stock text__secondary">in stock</span>
                                        </td>
                                        <td class="cart__table--body__list text-right">
                                            <a class="wishlist__cart--btn primary__btn" role="button" style="'.($isInCart ? 'background-color:#061738; color:white;' : '').'">'.($isInCart ? 'Remove' : 'Add to Cart').'</a>
                                        </td>
                                    </tr>';
                                }
                            }
                            echo'
                            </tbody>
                        </table> 
                        <div class="continue__shopping d-flex justify-content-between">
                            <a class="continue__shopping--link" href="'.SITE_URL.'home">Continue shopping</a>
                            <a class="continue__shopping--clear" href="'.SITE_URL.'products">View All Products</a>
                        </div>
                    </div> 
                </form> 
            </div>
        </div>     
    </section>
    <!-- cart section end -->
</main>

';
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
        $(document).ready(function(){
            $('.wishlist-remove-btn').on('click', function(){
                var con    = $(this).closest('.cart-row');
                var product_id = parseFloat(con.find('.pdt_id').val());
                var product_qty = parseFloat(con.find('.pdt_qty').val());
                $.ajax({
                    url:'<?php echo SITE_URL; ?>include/ajax/wishlist_ajax.php',
                    type:'POST',
                    data:{
                        product_id    : product_id,
                    }
                });
                con.remove();

                        // decrement the wishlist
                    var countval = parseFloat($('#witemscount1').text());
                    var increment  = decount(countval);
                    $('#witemscount1 , #witemscount2').text(increment);
            });


            $('.wishlist__cart--btn').on('click', function(){
                var $button = $(this);

                
                if($(this).text().includes('Remove')) {
                    $(this).html('Add to cart');
                    $(this).css({
                        'background-color': '#ee2761',
                        'color': 'white'
                    });

                    // Decrement the cart 
                    var countval = parseFloat($('#itemscount1').text());
                    var increment  = decount(countval);
                    $('#itemscount1 , #itemscount2').text(increment);

                } else {
                    $(this).html('Remove');
                    $(this).css({
                        'background-color': '#061738',
                        'color': 'white'
                    });

                    // Increment the cart 
                    var countval = parseFloat($('#itemscount1').text());
                    var increment  = count(countval);
                    $('#itemscount1 , #itemscount2').text(increment);
                    
                }

                var con    = $(this).closest('.cart-row');
                var product_id = parseFloat(con.find('.pdt_id').val());
                var product_qty = parseFloat(con.find('.pdt_qty').val());

                $.ajax({
                    url:'<?php echo SITE_URL; ?>include/ajax/get_AddInCart.php',
                    type:'POST',
                    data:{
                        product_id     : product_id,
                        product_qty    : product_qty
                    },
                    success: function(data){
                        var response = JSON.parse(data);
                        var check = response.key;
                        
                        console.log(check);
                        if(check){
                            showToast('Success', 'Item added to your cart!', 'success');

                        }else{
                            showToast('Success', 'Item remove from your cart!', 'danger');
                        }
                    },
                });
            });
        });   
</script>
