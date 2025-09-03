<?php
if(!isset($_SESSION['login'])){
    header('location:'.SITE_URL.'login');
}

$query = $dblms->querylms('SELECT * FROM '.USER.' AS U INNER JOIN '.CUSTOMER.' AS C ON U.user_email = C.email_user');
if(mysqli_num_rows($query) > 0){
    while($row = mysqli_fetch_array($query)){
        $username = $row['user_fullname'];
        $useremail = $row['email_user'];
        
    }
}
require_once 'query.php';
echo '
    <!-- my account section start -->
    <section class="my__account--section section--padding">
        <div class="container">
            <div class="my__account--section__inner border-radius-10 d-flex">
                <div class="account__left--sidebar">
                    <h2 class="account__content--title h3 mb-20">My Profile</h2>
                    <ul class="account__menu">
                        <li class="account__menu--list"><a href="'.SITE_URL.'logout">Dashboard</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'wishlist">Wishlist</a></li>
                        <li class="account__menu--list active"><a href="'.SITE_URL.'profile">Profile</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'password">Change Password</a></li>
                        <li class="account__menu--list"><a href="?action=logout" role="button">Log Out</a></li>
                    </ul>
                </div>
                <div class="container mt-0">
                    <h2>Personal Information</h2>
                    <form id="personalInfoForm" method="POST">
                        <div class="mb-3">
                            <label for="firstName" class="form-label">Name:</label>
                            <input type="text" class="form-control form-control-lg p-3 fs-4" id="name" name="name" value="'.$_SESSION['login']['LOGIN_FULLNAME'].'" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number:</label>
                            <input type="tel" class="form-control form-control-lg p-3 fs-4" id="phone" name="phone">
                        </div>

                        <div class="mb-3">
                            <label for="dob" class="form-label">Date of Birth:</label>
                            <input type="date" class="form-control form-control-lg p-3 fs-4" id="dob" name="dob" required>
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender:</label>
                            <select class="form-select form-select-lg p-3 fs-4" id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address:</label>
                            <input type="text" class="form-control form-control-lg p-3 fs-4" id="address" name="address" required>
                        </div>

                        <div class="mb-3">
                            <label for="city" class="form-label">City:</label>
                            <input type="text" class="form-control form-control-lg p-3 fs-4" id="city" name="city" required>
                        </div>

                        <div class="mb-3">
                            <label for="postalCode" class="form-label">Postal Code:</label>
                            <input type="text" class="form-control form-control-lg p-3 fs-4" id="postalCode" name="postalCode" required>
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country:</label>
                            <select class="form-select form-select-lg p-3 fs-4" id="country" name="country" required>
                                <option value="">Select Country</option>
                                <option value="us">United States</option>
                                <option value="ca">Canada</option>
                                <option value="gb">United Kingdom</option>
                                <option value="au">Australia</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio:</label>
                            <textarea class="form-control form-control-lg p-3 fs-4" id="bio" name="bio" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger p-3 fs-4" name="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>              
    </section>
    <!-- my account section end -->

    <!-- Start shipping section -->
    <section class="shipping__section2 shipping__style3 section--padding pt-0">
        <div class="container">
            <div class="shipping__section2--inner shipping__style3--inner d-flex justify-content-between">
                <div class="shipping__items2 d-flex align-items-center">
                    <div class="shipping__items2--icon">
                        <img src="assets/img/other/shipping1.png" alt="">
                    </div>
                    <div class="shipping__items2--content">
                        <h2 class="shipping__items2--content__title h3">Shipping</h2>
                        <p class="shipping__items2--content__desc">From handpicked sellers</p>
                    </div>
                </div>
                <div class="shipping__items2 d-flex align-items-center">
                    <div class="shipping__items2--icon">
                        <img src="assets/img/other/shipping2.png" alt="">
                    </div>
                    <div class="shipping__items2--content">
                        <h2 class="shipping__items2--content__title h3">Payment</h2>
                        <p class="shipping__items2--content__desc">From handpicked sellers</p>
                    </div>
                </div>
                <div class="shipping__items2 d-flex align-items-center">
                    <div class="shipping__items2--icon">
                        <img src="assets/img/other/shipping3.png" alt="">
                    </div>
                    <div class="shipping__items2--content">
                        <h2 class="shipping__items2--content__title h3">Return</h2>
                        <p class="shipping__items2--content__desc">From handpicked sellers</p>
                    </div>
                </div>
                <div class="shipping__items2 d-flex align-items-center">
                    <div class="shipping__items2--icon">
                        <img src="assets/img/other/shipping4.png" alt="">
                    </div>
                    <div class="shipping__items2--content">
                        <h2 class="shipping__items2--content__title h3">Support</h2>
                        <p class="shipping__items2--content__desc">From handpicked sellers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End shipping section -->
';