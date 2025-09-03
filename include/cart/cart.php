<?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['destroy_cart'])){
        unset($_SESSION['cart']);
        unset($_SESSION['total_price']);
        unset($_SESSION['count']);
        unset($_SESSION['checkout_val']);
    }
    if(isset($_POST['submit'])){
        if(isset($_SESSION['cart']) && isset($_SESSION['login'])){
            header('location:'.SITE_URL.'checkout');
        }else if(isset($_SESSION['cart'])){
            header('location:'.SITE_URL.'login');
        }else{
            header('location:'.SITE_URL.'home');
        }
    }
    
if(isset($_GET['order_id'])){
    unset($_SESSION['update']);
    $total_price = 0.00;
    echo'
    <main class="main__content_wrapper"> 
            <!-- Start breadcrumb section -->
            <section class="breadcrumb__section breadcrumb__bg">
                <div class="container">
                    <div class="row row-cols-1">
                        <div class="col">
                            <div class="breadcrumb__content text-center">
                                <h1 class="breadcrumb__content--title text-white mb-25">Shopping Cart</h1>
                                <ul class="breadcrumb__content--menu d-flex justify-content-center">
                                    <li class="breadcrumb__content--menu__items"><a class="text-white" href="home">Home</a></li>
                                    <li class="breadcrumb__content--menu__items"><span class="text-white">Shopping Cart</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
             <!-- End breadcrumb section -->
            <!-- cart section start -->
            <section class="cart__section section--padding">
                <div class="container-fluid">
                    <div class="cart__section--inner">
                        <form method="POST"> 
                            <h2 class="cart__title mb-40">Update Order</h2>
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="cart__table">';
                                    $query = $dblms->querylms('SELECT * FROM '.ORDERITEMS.' AS o 
                                                                INNER JOIN '.PRODUCT.' AS p on o.product_id = p.pdt_id AND p.pdt_status = 1 AND p.is_deleted = 0
                                                                LEFT JOIN '.PHOTO.' AS ph ON ph.id_pdt = p.pdt_id AND ph.photo_status = 1 AND ph.is_deleted = 0
                                                                WHERE o.order_id = '.$_GET['order_id'].'
                                                                GROUP BY p.pdt_id
                                                                ORDER BY p.pdt_id DESC
                                                                ');
                                        if(mysqli_num_rows($query) > 0){
                                            echo'
                                            <table class="cart__table--inner">
                                                <thead class="cart__table--header">
                                                    <tr class="cart__table--header__items">
                                                        <th class="cart__table--header__list">Product</th>
                                                        <th class="cart__table--header__list">Price</th>
                                                        <th class="cart__table--header__list">Quantity</th>
                                                        <th class="cart__table--header__list">Total</th>
                                                    </tr>
                                                </thead>';
                                                if(!isset($_SESSION['update'])){
                                                    $_SESSION['update'] = array();
                                                    while($row = mysqli_fetch_array($query)){
                                                        $pdt_photo  = ADMIN_URL.'uploads/images/default_product.png';
                                                        $file_url   = ADMIN_URL.'uploads/images/products/'.$row['photo'];
                                                        if(!empty($row['photo']) && check_file_exists($file_url)){
                                                            $pdt_photo = $file_url;
                                                        }

                                                        $arrayup = array(
                                                            'product_Id'        => $row['pdt_id'],
                                                            'order_id'          => $row['order_id'],
                                                            'product_photo'     => $pdt_photo,
                                                            'product_title'     => $row['pdt_title'],
                                                            'product_price'     => $row['price_per_unit'],
                                                            'product_quantity'  => $row['quantity']
                                                        );
                                                        $_SESSION['update'][] = $arrayup;
                                                    }
                                                }
                                                    foreach($_SESSION['update'] as $item => $values){
                                                        echo'
                                                        <tbody class="cart__table--body">
                                                            <input type="hidden" class="order-id" value="'.$values['order_id'].'">
                                                            <input type="hidden" class="product-id" value="'.$values['product_Id'].'">
                                                            <tr class="cart__table--body__items">
                                                                <td class="cart__table--body__list">
                                                                    <div class="cart__product d-flex align-items-center">
                                                                        <button class="cart__remove--btn cart__remove--btn_update" aria-label="search button" type="button">
                                                                            <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 24 24" width="16px" height="16px"><path d="M 4.7070312 3.2929688 L 3.2929688 4.7070312 L 10.585938 12 L 3.2929688 19.292969 L 4.7070312 20.707031 L 12 13.414062 L 19.292969 20.707031 L 20.707031 19.292969 L 13.414062 12 L 20.707031 4.7070312 L 19.292969 3.2929688 L 12 10.585938 L 4.7070312 3.2929688 z"/></svg>
                                                                        </button>
                                                                        <div class="cart__thumbnail">
                                                                            <img class="border-radius-5" src="'.$values['product_photo'].'" alt="cart-product"></a>
                                                                        </div>
                                                                        <div class="cart__content">
                                                                            <h4 class="cart__content--title"><a class="title">'.$values['product_title'].'</a></h4>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="cart__table--body__list">
                                                                    <span class="cart__price price">'.$values['product_price'].' PKR</span>
                                                                </td>
                                                                <td class="cart__table--body__list">
                                                                    <div class="quantity__box">
                                                                        <button type="button" class="quantity__value quickview__value--quantity decrease minus_btn minus_btn_update" id="" value="Decrease Value">-</button>
                                                                        <label>
                                                                            <input type="number" class="quantity__number quickview__value--number quantity" value="'.$values['product_quantity'].'" readonly />
                                                                        </label>
                                                                        <button type="button" class="quantity__value quickview__value--quantity increase plus_btn plus_btn_update" id="" value="Increase Value">+</button>
                                                                    </div>
                                                                </td>
                                                                <td class="cart__table--body__list">';
                                                                $product_price    = floatval($values['product_price']);
                                                                $product_quantity = intval($values['product_quantity']);
                                                                $price = $product_price * $product_quantity;
                                                                echo'<span class="cart__price end total_price" id="">'.$price.' PKR</span>
                                                                </td>
                                                            </tr>
                                                        </tbody>';
                                                        
                                                            $total_price += $price; 
                                                        
                                                    }
                                                echo'
                                            </table>';
                                        }
                                        echo'
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="cart__summary border-radius-10">
                                        <div class="cart__summary--total mb-20">
                                            <table class="cart__summary--total__table">
                                                <tbody>
                                                    <tr class="cart__summary--total__list">
                                                        <td class="cart__summary--total__title text-left">SUBTOTAL</td>        
                                                        <td class="cart__summary--amount text-right" id="subtotal">'.$total_price .' PKR</td>
                                                    </tr>
                                                    <tr class="cart__summary--total__list">
                                                        <td class="cart__summary--total__title text-left">GRAND TOTAL</td>
                                                        <td class="cart__summary--amount text-right" id="grandtotal">'.$total_price.' PKR</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="cart__summary--footer">
                                            <p class="cart__summary--footer__desc">Shipping & taxes calculated at checkout</p>
                                            <ul class="d-flex justify-content-between">
                                                <li><a href="'.SITE_URL.'checkout?order_id='.$_GET['order_id'].'" class="cart__summary--footer__btn primary__btn cart" role="button" name="submit"  id="checkout">Check Out</a></li>
                                            </ul>
                                        </div>
                                    </div> 
                                </div>
                            </div> 
                        </form> 
                    </div>
                </div>     
            </section>
        <!-- cart section end -->
    </main>';  
}
else{
        $_SESSION['total_price'] = 0.00;
echo'
    <main class="main__content_wrapper"> 
        <!-- Start breadcrumb section -->
        <section class="breadcrumb__section breadcrumb__bg">
            <div class="container">
                <div class="row row-cols-1">
                    <div class="col">
                        <div class="breadcrumb__content text-center">
                            <h1 class="breadcrumb__content--title text-white mb-25">Shopping Cart</h1>
                            <ul class="breadcrumb__content--menu d-flex justify-content-center">
                                <li class="breadcrumb__content--menu__items"><a class="text-white" href="home">Home</a></li>
                                <li class="breadcrumb__content--menu__items"><span class="text-white">Shopping Cart</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End breadcrumb section -->
        <!-- cart section start -->
        <section class="cart__section section--padding">
            <div class="container-fluid">
                <div class="cart__section--inner">
                    <form method="POST"> 
                        <h2 class="cart__title mb-40">Shopping Cart</h2>
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="cart__table">';
                                    if(isset($_SESSION['cart'])){
                                        echo'
                                        <table class="cart__table--inner">
                                            <thead class="cart__table--header">
                                                <tr class="cart__table--header__items">
                                                    <th class="cart__table--header__list">Product</th>
                                                    <th class="cart__table--header__list">Price</th>
                                                    <th class="cart__table--header__list">Quantity</th>
                                                    <th class="cart__table--header__list">Total</th>
                                                </tr>
                                            </thead>';
                                            foreach($_SESSION['cart'] as $item){                                                
                                                echo'
                                                <tbody class="cart__table--body">
                                                    <input type="hidden" class="cart_check" value="1">
                                                    <input type="hidden" class="product-id" value="'.$item['product_Id'].'">
                                                    <tr class="cart__table--body__items">
                                                        <td class="cart__table--body__list">
                                                            <div class="cart__product d-flex align-items-center">
                                                                <button class="cart__remove--btn cart__remove--btn_cart" aria-label="search button" type="button">
                                                                    <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 24 24" width="16px" height="16px"><path d="M 4.7070312 3.2929688 L 3.2929688 4.7070312 L 10.585938 12 L 3.2929688 19.292969 L 4.7070312 20.707031 L 12 13.414062 L 19.292969 20.707031 L 20.707031 19.292969 L 13.414062 12 L 20.707031 4.7070312 L 19.292969 3.2929688 L 12 10.585938 L 4.7070312 3.2929688 z"/></svg>
                                                                </button>
                                                                <div class="cart__thumbnail">
                                                                    <img class="border-radius-5" src="'.$item['product_photo'].'" alt="cart-product"></a>
                                                                </div>
                                                                <div class="cart__content">
                                                                    <h4 class="cart__content--title"><a class="title">'.$item['product_title'].'</a></h4>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="cart__table--body__list">
                                                            <span class="cart__price price">'.$item['product_price'].' PKR</span>
                                                        </td>
                                                        <td class="cart__table--body__list">
                                                            <div class="quantity__box">
                                                                <button type="button" class="quantity__value quickview__value--quantity decrease minus_btn minus_btn_cart" id="" value="Decrease Value">-</button>
                                                                <label>
                                                                    <input type="number" class="quantity__number quickview__value--number quantity" value="'.$item['product_quantity'].'" readonly />
                                                                </label>
                                                                <button type="button" class="quantity__value quickview__value--quantity increase plus_btn plus_btn_cart"  value="Increase Value">+</button>
                                                            </div>
                                                        </td>
                                                        <td class="cart__table--body__list">';
                                                        $product_price    = floatval($item['product_price']);
                                                        $product_quantity = intval($item['product_quantity']);
                                                        $price = $product_price * $product_quantity;
                                                        echo'<span class="cart__price end total_price" id="">'.$price.' PKR</span>
                                                        </td>
                                                    </tr>
                                                </tbody>';
                                                if(empty($price)){
                                                    $_SESSION['total_price'] += 0.00;
                                                }else{
                                                    $_SESSION['total_price'] += floatval($price);
                                                }
                                            }
                                            if(!isset($_SESSION['total_price'])){
                                                $_SESSION['total_price'] = 0.00;
                                            }
                                            echo'
                                        </table>';
                                    } else {
                                        echo'
                                        <div class="row">
                                            <div class="col-10">
                                                <div style="width:100%; padding: 50px !important; border:1px solid black;">
                                                    <h2>No Records In Cart!</h2>
                                                </div>
                                            </div>
                                        </div>';
                                    }
                                    echo'
                                    <div class="continue__shopping d-flex justify-content-between">
                                        <a class="continue__shopping--link" href="'.SITE_URL.'products">Continue shopping</a>
                                        <button class="continue__shopping--clear" type="submit" name="destroy_cart">Clear Cart</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="cart__summary border-radius-10">
                                    <div class="cart__summary--total mb-20">
                                        <table class="cart__summary--total__table">
                                            <tbody>
                                                <tr class="cart__summary--total__list">
                                                    <td class="cart__summary--total__title text-left">SUBTOTAL</td>        
                                                    <td class="cart__summary--amount text-right" id="subtotal">'.$_SESSION['total_price'].' PKR</td>
                                                </tr>
                                                <tr class="cart__summary--total__list">
                                                    <td class="cart__summary--total__title text-left">GRAND TOTAL</td>
                                                    <td class="cart__summary--amount text-right" id="grandtotal">'.$_SESSION['total_price'].' PKR</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="cart__summary--footer">
                                        <p class="cart__summary--footer__desc">Shipping & taxes calculated at checkout</p>
                                        <ul class="d-flex justify-content-between">
                                            <li><a href="'.SITE_URL.'products" class="cart__summary--footer__btn primary__btn cart" role="button">Update Cart</a></li>
                                            <li><a href="'.SITE_URL.'checkout" class="cart__summary--footer__btn primary__btn checkout" role="button" id="checkout">Check Out</a></li>
                                        </ul>
                                    </div>
                                </div> 
                            </div>
                        </div> 
                    </form> 
                </div>
            </div>     
        </section>
        <!-- cart section end -->
    </main>';
    }
   

?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    var previous_val = parseFloat($('#subtotal').text());
    var g_total = 0.00;

    function AddPrice(row) {
        var itemprice = parseFloat(row.find('.price').text());
        var subtotal_price = parseFloat($('#subtotal').text());
        g_total = itemprice + subtotal_price;
        var quantity = parseInt(row.find('.quantity').val());
        var items_price = itemprice * quantity;
        row.find('.total_price').text(items_price + ' PKR');
        $('#subtotal, #grandtotal').text(g_total + ' PKR');
    }

    function MinusPrice(row) {
        var itemprice      = parseFloat(row.find('.price').text());
        var subtotal_price = parseFloat($('#subtotal').text());

        var quantity = parseInt(row.find('.quantity').val());
        var items_price = itemprice * quantity;
        if (items_price > 0) {
            var set_items_price = items_price - itemprice;
        } else {
            set_items_price = 0;
        }
        console.log(set_items_price);

        if (items_price > 0) {
            g_total = subtotal_price - itemprice;
        } else {
            g_total = subtotal_price;
        }
        row.find('.total_price').text(set_items_price + ' PKR');
        $('#subtotal, #grandtotal').text(g_total + ' PKR');
    }

    $('.quantity').on('change', function() {
        var row = $(this).closest('tr');
        multply(row);
    });





    // Both cart have plus button operation

    $('.plus_btn').click(function() {
        var row = $(this).closest('tr');
        var quantityInput = row.find('.quantity');
        var currentQuantity = parseInt(quantityInput.val()) || 0;
        currentQuantity++;
        quantityInput.val(currentQuantity);
        AddPrice(row);
    });

    $('.plus_btn_cart').click(function(e) {
        var row = $(this).closest('tr');


        var qty      = row.find('.quantity').val();
        var title    = row.find('.title').text();

        console.log(g_total);

        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "POST",
            data: {
                cart_check      :  'cart',
                qty             :  qty,
                title           :  title,
            },
            success: function(response) {
                console.log('Completetd');
            }
        });
    });

    $('.plus_btn_update').click(function(e) {
        var row = $(this).closest('tr');


        var qty      = row.find('.quantity').val();
        var title    = row.find('.title').text();

        console.log(g_total);

        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "POST",
            data: {
                cart_update      :  'cart_update',
                qty              :  qty,
                title            :  title,
            },
            success: function(response) {
                console.log('Completetd');
            }
        });
    });
    //End both cart have plus button operation




    // Both cart have minus button operation
    $('.minus_btn').click(function() {
        var row = $(this).closest('tr');
        var quantityInput = row.find('.quantity');
        var currentQuantity = parseInt(quantityInput.val()) || 0;
        if (currentQuantity > 1) {
            currentQuantity--;
            MinusPrice(row);
        }
        quantityInput.val(currentQuantity);
    });

    $('.minus_btn_cart').click(function(e) {
        var row = $(this).closest('tr');
        
        var qty = row.find('.quantity').val();
        var title = row.find('.title').text();
        console.log(qty);
        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "POST",
            data: {
                cart_check      :  'cart',
                qty             : qty,
                title           : title
            },
            success: function(response) {
                console.log('Completetd');
            }
        });
    });

    $('.minus_btn_update').click(function(e) {
        var row = $(this).closest('tr');
        
        var qty = row.find('.quantity').val();
        var title = row.find('.title').text();
        console.log(qty);
        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "POST",
            data: {
                cart_update      :  'cart_update',
                qty              : qty,
                title            : title
            },
            success: function(response) {
                console.log('Completetd');
            }
        });
    });

    // End both cart have minus button operation


    // Both Remove Button
    $('.cart__remove--btn_cart').on('click', function() {
        var $button = $(this);

        var row = $(this).closest('.cart__table--body');
        var product_id = parseFloat(row.find('.product-id').val());
        var order_id = parseFloat(row.find('.order-id').val());
        var product_price = parseFloat(row.find('.total_price').text());
        var grandtotal = parseFloat($('#grandtotal').text());
            g_total = grandtotal - product_price;
        $('#subtotal, #grandtotal').text(g_total + ' PKR');

        row.remove();

        

        var exact_val = g_total;
        console.log(exact_val);
        
        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "GET",
            data: {
                exact_val: exact_val
            },
            success: function(response) {
                console.log('Checkout complete:');
            }
        });


        $.ajax({
            url: '<?php echo SITE_URL; ?>include/cart/cart_ajax.php',
            type: 'POST',
            data: {
                cart_check   : 'cart',
                product_id   : product_id,
                delete_record: 'key'
            },
            success: function(response){
                var res = JSON.parse(response);
                var check = res.key;
                if(check){
                        // Decrement the cart 
                    var countval = parseFloat($('#itemscount1').text());
                    var increment  = decount(countval);
                    $('#itemscount1 , #itemscount2').text(increment);
                }
            }
                    
        });
        function decount(countval){
            if(countval > 0){
                countval--;
                return countval;
            }else{
                return 0;
            }
        }
    });

    $('.cart__remove--btn_update').on('click', function() {
        var $button = $(this);

        var row = $(this).closest('.cart__table--body');
        var product_id = parseFloat(row.find('.product-id').val());
        var order_id = parseFloat(row.find('.order-id').val());
        var product_price = parseFloat(row.find('.total_price').text());
        var grandtotal = parseFloat($('#grandtotal').text());
            g_total = grandtotal - product_price;
        $('#subtotal, #grandtotal').text(g_total + ' PKR');

        row.remove();

        
        console.log(g_total);

            var exact_val = g_total;
            console.log(exact_val);
        
        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "GET",
            data: {
                exact_val: exact_val
            },
            success: function(response) {
                console.log('Checkout complete:');
            }
        });


        $.ajax({
            url: '<?php echo SITE_URL; ?>include/cart/cart_ajax.php',
            type: 'POST',
            data: {
                order_id     : order_id,
                product_id   : product_id,
                delete_record: 'key'
            },
            success: function(res){
                console.log(res);
            }          
        });
    });
    // END both Remove Button

    $('.plus_btn,#checkout').click(function(e) {

        if (g_total != 0) {

            exact_val = g_total;
        }else{
            exact_val = previous_val;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "GET",
            data: {
                exact_val: exact_val
            },
            success: function(response) {
                console.log('Checkout complete:');
            }
        });
    });

    $('.minus_btn,#checkout').click(function(e) {

        if (g_total != 0) {

            exact_val = g_total;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
            type: "GET",
            data: {
                exact_val: exact_val
            },
            success: function(response) {
                console.log('Checkout complete:');
            }
        });
    });
});
</script>