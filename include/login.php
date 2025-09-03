<?php
if(isset($_SESSION['login'])){
    header('location: home');
}
if(isset($_POST['login'])){
    login();
}
echo'
<main class="main__content_wrapper">
    <div class="login__section section--padding">
        <div class="container">
            <div class="login__section--inner">
                <div class="row">
                    <div class="col-lg-6 text-center">
                        <div class="guest__account">
                            <!-- Icon Section -->
                            <div class="guest__icon">
                                <i class="fas fa-user-circle" style="font-size: 100px; color:var(--secondary-color);"></i>
                            </div>
                            <!-- Text Section -->
                            <h2 class="guest__title">Welcome, Guest!</h2>
                            <p class="guest__description">
                                Enjoy browsing our website as a guest. For a personalized experience, consider creating an account.
                            </p>
                            <!-- Optional Explore Button -->
                            <a href="'.SITE_URL.'checkout?guest=withoutguest" class="account__login--btn primary__btn">Proceed to Checkout</a>
                        </div>
                    </div>
                    <div class="col-lg-6 mx-auto">
                        <div class="account__login">
                            <div class="account__login--header mb-25">
                                <h2 class="account__login--header__title h3 mb-10">Login</h2>
                                <p class="account__login--header__desc">Login if you area a returning customer.</p>
                            </div>
                            <div class="account__login--inner">
                                <form method="POST" autocomplete="off">
                                    <input class="account__login--input" placeholder="Username or Email Address" type="text" required name="email">
                                    <input class="account__login--input" placeholder="Password" type="password" required name="password">
                                    <div class="account__login--remember__forgot mb-15 d-flex justify-content-between align-items-center">
                                        <div class="account__login--remember position__relative">
                                            <input class="checkout__checkbox--input" id="check1" type="checkbox">
                                            <span class="checkout__checkbox--checkmark"></span>
                                            <label class="checkout__checkbox--label login__remember--label" for="check1"> Remember me</label>
                                        </div>
                                        <a class="account__login--forgot" href="'.SITE_URL.'forgot-password">Forgot Your Password?</a>
                                    </div>
                                    <button class="account__login--btn primary__btn" type="submit" name="login" id="login">Login</button>
                                </form>
                                <p class="mt-5 account__login--signup__text">Don\'t Have an Account? <a href="'.SITE_URL.'signup">Sign up now</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>      
        </div>     
    </div>
</main>';
?>