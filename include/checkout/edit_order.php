<?php
$total_price = 0.00;
$mob_total_price = 0.00;
echo'
<div class="checkout__page--area">
    <div class="container">
        <div class="checkout__page--inner d-flex">
            <div class="main checkout__mian">
                <header class="main__header checkout__mian--header mb-30">
                    <h1 class="main__logo--title"><a class="logo logo__left mb-20" href="'.SITE_URL.'home"><img src="'.SITE_URL.'assets/img/logo/alsultan.png" alt="logo" style="max-width: 55%;"></a></h1>
                    <details class="order__summary--mobile__version">
                        <summary class="order__summary--toggle border-radius-5">
                            <span class="order__summary--toggle__inner">
                                <span class="order__summary--toggle__icon">
                                    <svg width="20" height="19" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.178 13.088H5.453c-.454 0-.91-.364-.91-.818L3.727 1.818H0V0h4.544c.455 0 .91.364.91.818l.09 1.272h13.45c.274 0 .547.09.73.364.18.182.27.454.18.727l-1.817 9.18c-.09.455-.455.728-.91.728zM6.27 11.27h10.09l1.454-7.362H5.634l.637 7.362zm.092 7.715c1.004 0 1.818-.813 1.818-1.817s-.814-1.818-1.818-1.818-1.818.814-1.818 1.818.814 1.817 1.818 1.817zm9.18 0c1.004 0 1.817-.813 1.817-1.817s-.814-1.818-1.818-1.818-1.818.814-1.818 1.818.814 1.817 1.818 1.817z" fill="currentColor"></path>
                                    </svg>
                                </span>
                                <span class="order__summary--toggle__text show">
                                    <span>Update order summary</span>
                                    <svg width="11" height="6" xmlns="http://www.w3.org/2000/svg" class="order-summary-toggle__dropdown" fill="currentColor"><path d="M.504 1.813l4.358 3.845.496.438.496-.438 4.642-4.096L9.504.438 4.862 4.534h.992L1.496.69.504 1.812z"></path></svg>
                                </span>
                            </span>
                        </summary>
                        <div class="order__summary--section">
                            <div class="cart__table checkout__product--table">
                                <table class="summary__table"> 
                                    <tbody class="summary__table--body">';
                                if(isset($_SESSION['update'])){
                                    foreach($_SESSION['update'] as $item => $values){
                                                $product_title    = $values['product_title'];
                                                $product_price    = floatval($values['product_price']);
                                                $product_photo    = $values['product_photo'];
                                                $product_quantity = intval($values['product_quantity']);
                                                $price = $product_price * $product_quantity;
                                        echo'
                                        <tr class=" summary__table--items">
                                            <td class=" summary__table--list">
                                                <div class="product__image two  d-flex align-items-center">
                                                    <div class="product__thumbnail border-radius-5">
                                                        <a><img class="border-radius-5" src="'.$product_photo.'" alt="cart-product"></a>
                                                        <span class="product__thumbnail--quantity">'.$product_quantity.'</span>
                                                    </div>
                                                    <div class="product__description">
                                                        <h3 class="product__description--name h4"><a href="product-details.html">'.$product_title.'</a></h3>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class=" summary__table--list">
                                                <span class="cart__price">'.$price.' PKR</span>
                                            </td>
                                        </tr>';
                                        $mob_total_price += $price; 
                                    }
                                }
                                    echo'
                                    </tbody>
                                </table> 
                            </div>
                            <div class="checkout__total">
                                <table class="checkout__total--table">
                                    <tbody class="checkout__total--body">
                                        <tr class="checkout__total--items">
                                            <td class="checkout__total--title text-left">Subtotal </td>
                                            <td class="checkout__total--amount text-right">'.$mob_total_price.' PKR</td>
                                        </tr>
                    
                                    </tbody>
                                    <tfoot class="checkout__total--footer">
                                        <tr class="checkout__total--footer__items">
                                            <td class="checkout__total--footer__title checkout__total--footer__list text-left">Total </td>
                                            <td class="checkout__total--footer__amount checkout__total--footer__list text-right">'.$mob_total_price.' PKR</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </details>
                </header>
                <main class="main__content_wrapper">';
                $query =$dblms->querylms('SELECT * FROM '.ORDER.' WHERE order_id = '.$_GET['order_id'].'');
                if(mysqli_num_rows($query)){
                    while($row = mysqli_fetch_array($query)){
                        $order_id    = $row['order_id'];
                        $fname       = $row['user_fname'];
                        $lname       = $row['user_lname'];
                        $adress      = $row['shiping_address'];
                        $city        =  $row['city'];
                        $country     = $row['country'];
                        $postalcode  = $row['postal_code'];
                        $cardname    = $row['card_name'];
                        $atm_no      = $row['atm_no'];
                        $date        = $row['expiry_date'];
                    }
                }
                    echo'
                    <form method="POST">
                        <input type="hidden" value="'.$order_id.'" name="order_id">
                        <div class="checkout__content--step section__shipping--address py-0">
                            <div class="section__header mb-25">
                                <h3 class="section__header--title">Shipping Address</h3>
                            </div>
                            <div class="section__shipping--address__content">
                                <div class="row">
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list ">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="First name"  type="text" name="fname" value="'.$fname.'" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="Last name"  type="text" name="lname" value="'.$lname.'" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12 customer__information">
                                        <div class="checkout__email--phone mb-12">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="Email"  type="email" value="'.$_SESSION['login']['LOGIN_EMAIL'].'" name="email" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="Address1"  type="text" name="address" value="'.$lname.'" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="City"  type="text" name="city" value="'.$city.'" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="Phone"  type="number" name="phone" value="'.$phone .'" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list checkout__input--select select">
                                            <label class="checkout__select--label" for="country">Country/region</label>
                                            <select class="checkout__input--select__field border-radius-5" id="country" name="country" value="'.$country.'" required>
                                                <option value="1">Pakistan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-12">
                                        <div class="checkout__input--list">
                                            <label>
                                                <input class="checkout__input--field border-radius-5" placeholder="Postal code"  type="number" name="postcode" value="'.$postalcode.'" required>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="section__header checkout__section--header d-flex align-items-center justify-content-between my-10">
                                        <h2 class="section__header--title h3">Payment Information</h2>
                                    </div>
                                    <div class="checkout-item-2 mb-4">';
                                        foreach(get_paymentMethod() as $key => $value){
                                            echo'
                                            <div class="form-check-2 d-flex align-items-center from-customradio-2">
                                                <input class="form-check-input" type="radio" name="paymentmethod" value="'.$key.'" '. ($paymentmethod == $key ? 'checked' : '') .' id="flexRadioDirect_'.$key.'" class="flexRadioDirect">
                                                <label class="form-check-label ms-2" for="flexRadioDirect">
                                                '.$value.'
                                                </label>
                                            </div>';
                                        }
                                    echo'
                                    </div>
                                    <div class="checkout__input--list bank-details mb-5" id="bankDetails" style="display: none;">
                                        <h3 class="section__header--title">Bank Account Details</h3>
                                        <div class="bank-info">
                                            <p><strong>Bank Name:</strong> Habib Bank Limited</p>
                                            <p><strong>Account Title:</strong> Waseem Anjum</p>
                                            <p><strong>Account Number:</strong> 02607901803003</p>
                                        </div>
                                    </div>                                    
                                    <div class="checkout__input--list bank-details mb-5">
                                        <h3 class="section__header--title">Contact Details</h3>
                                        <div class="bank-info">
                                            <p><strong>Email Address:</strong> sales@alsultansho.co.uk</p>
                                            <p><strong>Mobile Number:</strong> 03034352153</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="checkout__content--step__footer d-flex align-items-center">
                            <button class="continue__shipping--btn primary__btn border-radius-5" name="update_now">Update Order</button>
                            <a class="previous__link--content" href="'.SITE_URL.'cart?order_id='.$values['order_id'].'">Back</a>
                        </div>
                    </form>
                </main>
                <footer class="main__footer checkout__footer">
                     <p class="copyright__content">All rights reserved: <a href="'.COPY_RIGHTS_URL.'">'.COPY_RIGHTS.'</a></p>
                </footer>
            </div>
            <aside class="checkout__sidebar sidebar">
                <div class="cart__table checkout__product--table">
                    <table class="cart__table--inner">
                        <tbody class="cart__table--body">';
                    if(isset($_SESSION['update'])){
                        foreach($_SESSION['update'] as $item => $values){
                                    $product_title    = $values['product_title'];
                                    $product_price    = floatval($values['product_price']);
                                    $product_photo    = $values['product_photo'];
                                    $product_quantity = intval($values['product_quantity']);
                                    $price = $product_price * $product_quantity;
                            echo'
                            <tr class="cart__table--body__items">
                                <td class="cart__table--body__list">
                                    <div class="product__image two  d-flex align-items-center">
                                        <div class="product__thumbnail border-radius-5">
                                            <a><img class="border-radius-5" src="'.$product_photo.'" alt="cart-product"></a>
                                            <span class="product__thumbnail--quantity">'.$product_quantity.'</span>
                                        </div>
                                        <div class="product__description">
                                            <h3 class="product__description--name h4"><a>'.$product_title.'</a></h3>
                                            <span class="product__description--variant">COLOR: Blue</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="cart__table--body__list">
                                    <span class="cart__price">'.$price.' PKR</span>
                                </td>
                            </tr>';
                            $total_price += $price;
                        }
                    }
                            echo'
                        </tbody>
                    </table> 
                </div>
                <div class="checkout__total border-0">
                    <table class="checkout__total--table">
                        <tbody class="checkout__total--body">
                            <tr class="checkout__total--items">
                                <td class="checkout__total--title text-left">Subtotal </td>
                                <td class="checkout__total--amount text-right">'.$total_price.' PKR</td>
                            </tr>
                        </tbody>
                        <tfoot class="checkout__total--footer">
                            <tr class="checkout__total--footer__items">
                                <td class="checkout__total--footer__title checkout__total--footer__list text-left">Total </td>
                                <td class="checkout__total--footer__amount checkout__total--footer__list text-right">'.$total_price.' PKR</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </aside>
        </div>
    </div>
</div>';
?>
<script>
    const bankDetails = document.getElementById('bankDetails');

    const directBankTransfer = document.getElementById('flexRadioDirect_1'); 
    const cashOnDelivery = document.getElementById('flexRadioDirect_2');  

    directBankTransfer.addEventListener('change', () => {
        if (directBankTransfer.checked) {
            bankDetails.style.display = 'block';
        }
    });

    cashOnDelivery.addEventListener('change', () => {
        if (cashOnDelivery.checked) {
            bankDetails.style.display = 'none';
        }
    });
</script>