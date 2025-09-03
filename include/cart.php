<?php
require_once 'cart/cart.php';
    // if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['destroy_cart'])){
    //     unset($_SESSION['cart']);
    //     unset($_SESSION['total_price']);
    //     unset($_SESSION['count']);
    // }
    // if(isset($_POST['submit'])){
    //     if(isset($_SESSION['cart']) && isset($_SESSION['login'])){
    //         header('location:'.SITE_URL.'checkout');
    //     }else if(isset($_SESSION['cart'])){
    //         header('location:'.SITE_URL.'login');
    //     }else{
    //         header('location:'.SITE_URL.'home');
    //     }
    // }
    // $_SESSION['total_price'] = 0.00;
// <main class="main__content_wrapper"> 
//         <!-- Start breadcrumb section -->
//         <section class="breadcrumb__section breadcrumb__bg">
//             <div class="container">
//                 <div class="row row-cols-1">
//                     <div class="col">
//                         <div class="breadcrumb__content text-center">
//                             <h1 class="breadcrumb__content--title text-white mb-25">Shopping Cart</h1>
//                             <ul class="breadcrumb__content--menu d-flex justify-content-center">
//                                 <li class="breadcrumb__content--menu__items"><a class="text-white" href="home">Home</a></li>
//                                 <li class="breadcrumb__content--menu__items"><span class="text-white">Shopping Cart</span></li>
//                             </ul>
//                         </div>
//                     </div>
//                 </div>
//             </div>
//         </section>
//         <!-- End breadcrumb section -->
//         <!-- cart section start -->
//         <section class="cart__section section--padding">
//             <div class="container-fluid">
//                 <div class="cart__section--inner">
//                     <form method="POST"> 
//                         <h2 class="cart__title mb-40">Shopping Cart</h2>
//                         <div class="row">
//                             <div class="col-lg-8">
//                                 <div class="cart__table">';
//                                     if(isset($_SESSION['cart'])){
//                                         echo'
//                                         <table class="cart__table--inner">
//                                             <thead class="cart__table--header">
//                                                 <tr class="cart__table--header__items">
//                                                     <th class="cart__table--header__list">Product</th>
//                                                     <th class="cart__table--header__list">Price</th>
//                                                     <th class="cart__table--header__list">Quantity</th>
//                                                     <th class="cart__table--header__list">Total</th>
//                                                 </tr>
//                                             </thead>';
//                                             foreach($_SESSION['cart'] as $item){
//                                                 echo'
//                                                 <tbody class="cart__table--body">
//                                                     <input type="hidden" class="product-id" value="'.$item['product_Id'].'">
//                                                     <tr class="cart__table--body__items">
//                                                         <td class="cart__table--body__list">
//                                                             <div class="cart__product d-flex align-items-center">
//                                                                 <button class="cart__remove--btn" aria-label="search button" type="button">
//                                                                     <svg fill="currentColor" xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 24 24" width="16px" height="16px"><path d="M 4.7070312 3.2929688 L 3.2929688 4.7070312 L 10.585938 12 L 3.2929688 19.292969 L 4.7070312 20.707031 L 12 13.414062 L 19.292969 20.707031 L 20.707031 19.292969 L 13.414062 12 L 20.707031 4.7070312 L 19.292969 3.2929688 L 12 10.585938 L 4.7070312 3.2929688 z"/></svg>
//                                                                 </button>
//                                                                 <div class="cart__thumbnail">
//                                                                     <img class="border-radius-5" src="'.ADMIN_URL.'uploads/images/products/'.$item['product_photo'].'" alt="cart-product"></a>
//                                                                 </div>
//                                                                 <div class="cart__content">
//                                                                     <h4 class="cart__content--title"><a class="title">'.$item['product_title'].'</a></h4>
//                                                                 </div>
//                                                             </div>
//                                                         </td>
//                                                         <td class="cart__table--body__list">
//                                                             <span class="cart__price price">'.$item['product_price'].'</span>
//                                                         </td>
//                                                         <td class="cart__table--body__list">
//                                                             <div class="quantity__box">
//                                                                 <button type="button" class="quantity__value quickview__value--quantity decrease minus_btn" id="" value="Decrease Value">-</button>
//                                                                 <label>
//                                                                     <input type="number" class="quantity__number quickview__value--number quantity" value="'.$item['product_quantity'].'" id="" />
//                                                                 </label>
//                                                                 <button type="button" class="quantity__value quickview__value--quantity increase plus_btn" id="" value="Increase Value">+</button>
//                                                             </div>
//                                                         </td>
//                                                         <td class="cart__table--body__list">';
//                                                         $product_price    = floatval($item['product_price']);
//                                                         $product_quantity = intval($item['product_quantity']);
//                                                         $price = $product_price * $product_quantity;
//                                                         echo'<span class="cart__price end total_price" id="">'.$price.'$</span>
//                                                         </td>
//                                                     </tr>
//                                                 </tbody>';
//                                                 if(empty($price)){
//                                                     $_SESSION['total_price'] += 0.00;
//                                                 }else{
//                                                     $_SESSION['total_price'] += floatval($price);
//                                                 }
//                                             }
//                                             if(!isset($_SESSION['total_price'])){
//                                                 $_SESSION['total_price'] = 0.00;
//                                             }
//                                             echo'
//                                         </table>';
//                                     } else {
//                                         echo'
//                                         <div class="row">
//                                             <div class="col-10">
//                                                 <div style="width:100%; padding: 50px !important; border:1px solid black;">
//                                                     <h2>No Records In Cart!</h2>
//                                                 </div>
//                                             </div>
//                                         </div>';
//                                     }
//                                     echo'
//                                     <div class="continue__shopping d-flex justify-content-between">
//                                         <a class="continue__shopping--link" href="'.SITE_URL.'products">Continue shopping</a>
//                                         <button class="continue__shopping--clear" type="submit" name="destroy_cart">Clear Cart</button>
//                                     </div>
//                                 </div>
//                             </div>
//                             <div class="col-lg-4">
//                                 <div class="cart__summary border-radius-10">
//                                     <div class="cart__summary--total mb-20">
//                                         <table class="cart__summary--total__table">
//                                             <tbody>
//                                                 <tr class="cart__summary--total__list">
//                                                     <td class="cart__summary--total__title text-left">SUBTOTAL</td>        
//                                                     <td class="cart__summary--amount text-right" id="subtotal">'.$_SESSION['total_price'] .'$</td>
//                                                 </tr>
//                                                 <tr class="cart__summary--total__list">
//                                                     <td class="cart__summary--total__title text-left">GRAND TOTAL</td>
//                                                     <td class="cart__summary--amount text-right" id="grandtotal">'.$_SESSION['total_price'].'$</td>
//                                                 </tr>
//                                             </tbody>
//                                         </table>
//                                     </div>
//                                     <div class="cart__summary--footer">
//                                         <p class="cart__summary--footer__desc">Shipping & taxes calculated at checkout</p>
//                                         <ul class="d-flex justify-content-between">
//                                             <li><a href="'.SITE_URL.'products" class="cart__summary--footer__btn primary__btn cart" role="button">Update Cart</a></li>
//                                             <button class="cart__summary--footer__btn primary__btn checkout" name="submit"  id="checkout">Check Out</button>
//                                         </ul>
//                                     </div>
//                                 </div> 
//                             </div>
//                         </div> 
//                     </form> 
//                 </div>
//             </div>     
//         </section>
//         <!-- cart section end -->
//     </main>
?>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

// $(document).ready(function() {

//     var previous_val = parseFloat($('#subtotal').text());
//     var g_total = 0;

//     function AddPrice(row) {
//         var price = parseFloat(row.find('.price').text());
//         var total_price = parseFloat($('#subtotal').text());
//         g_total = price + total_price;
//         var quantity = parseInt(row.find('.quantity').val());
//         var items_price = price * quantity;
//         row.find('.total_price').text(items_price + '$');
//         $('#subtotal, #grandtotal').text(g_total + '$');
//     }

//     function MinusPrice(row) {
//         var price = parseFloat(row.find('.price').text());
//         var sub_total = parseFloat($('#subtotal').text());

//         var quantity = parseInt(row.find('.quantity').val());
//         console.log(quantity);
//         var items_price = price * quantity;
//         if (items_price > 0) {
//             var set_items_price = items_price - price;
//         } else {
//             set_items_price = 0;
//         }
//         console.log(set_items_price);

//         if (items_price > 0) {
//             g_total = sub_total - price;
//         } else {
//             g_total = sub_total;
//         }
//         row.find('.total_price').text(set_items_price + '$');
//         $('#subtotal, #grandtotal').text(g_total + '$');
//     }

//     $('.quantity').on('change', function() {
//         var row = $(this).closest('tr');
//         multply(row);
//     });

//     $('.plus_btn').click(function() {
//         var row = $(this).closest('tr');
//         var quantityInput = row.find('.quantity');
//         var currentQuantity = parseInt(quantityInput.val()) || 0;
//         currentQuantity++;
//         quantityInput.val(currentQuantity);
//         AddPrice(row);
//     });
//     $('.minus_btn').click(function() {
//         var row = $(this).closest('tr');
//         var quantityInput = row.find('.quantity');
//         var currentQuantity = parseInt(quantityInput.val()) || 0;
//         MinusPrice(row);
//         if (currentQuantity > 0) {
//             currentQuantity--;
//         }
//         quantityInput.val(currentQuantity);
//     });
//     $('.plus_btn,#checkout').click(function(e) {

//         if (g_total == 0) {
//             var exact_val = previous_val;
//         } else {
//             exact_val = g_total;
//         }
//         $.ajax({
//             url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
//             type: "GET",
//             data: {
//                 exact_val: exact_val
//             },
//             success: function(response) {
//                 console.log('Checkout complete:');
//             }
//         });
//     });
//     $('.plus_btn').click(function(e) {
//         var row = $(this).closest('tr');
//         // var price_total = row.find($('.price').text());
//         var qty = row.find('.quantity').val();
//         var title = row.find('.title').text();

//         $.ajax({
//             url: "<?php echo SITE_URL; ?>include/cart/cart_ajax.php",
//             type: "POST",
//             data: {
//                 qty: qty,
//                 title: title
//             },
//             success: function(response) {
//                 console.log('Completetd');
//             }
//         });
//     });

//     $('.cart__remove--btn').on('click', function() {
//         var $button = $(this);

//         var row = $(this).closest('.cart__table--body');
//         var product_id = parseFloat(row.find('.product-id').val());
//         var product_price = parseFloat(row.find('.total_price').text());
//         var grandtotal = parseFloat($('#grandtotal').text());
//         var set_total = grandtotal - product_price;
//         $('#subtotal, #grandtotal').text(set_total + '$');

//         row.remove();


//         $.ajax({
//             url: '<?php //echo SITE_URL; ?>include/cart/cart_ajax.php',
//             type: 'POST',
//             data: {
//                 product_id: product_id,
//                 delete_record: 'key'
//             },
//         });
//     });
// });
<!-- </script> -->