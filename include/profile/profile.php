<?php
if(!isset($_SESSION['login'])){
    header('location: Login');
}else{
    $_SESSION['current_date'] = date('Y-m-d H:i:s');

    
echo '
    <!-- my account section start -->
    <section class="my__account--section section--padding">
        <div class="container">
            <div class="my__account--section__inner border-radius-10 d-flex">
                <div class="account__left--sidebar">
                    <h2 class="account__content--title h3 mb-20">My Profile</h2>
                    <ul class="account__menu">
                        <li class="account__menu--list active"><a href="'.SITE_URL.'my-account">Dashboard</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'wishlist">Wishlist</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'profile">Profile</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'password">Change Password</a></li>
                        <li class="account__menu--list"><a href="'.SITE_URL.'logout" role="button">Log Out</a></li>
                    </ul>
                </div>';
                $mobile = '';
                $address = '';
                $postalcode = '';
                $query = $dblms->querylms('SELECT * FROM '.CUSTOMER.' where email_user = "'.$_SESSION['login']['LOGIN_EMAIL'].'"');
                    if(mysqli_num_rows($query) > 0){
                        while($row = mysqli_fetch_array($query)){
                            $mobile = $row['mobile_no'];
                            $address = $row['Adress'];
                            $postalcode = $row['postalcode'];
                        }
                    }
                echo'
                <div class="account__wrapper">
                    <!-- Profile Information Table -->
                    <table class="table table-bordered">
                        <thead class="table-light">
                        <tr>
                            <th colspan="2">Profile Information</th>
                        </tr>
                        </thead>';

                        echo'
                        <tbody>
                        <tr>
                            <th>User Name</th>
                            <td>'.$_SESSION['login']['LOGIN_FULLNAME'].'</td>
                        </tr>
                        <tr>
                            <th>User Email</th>
                            <td>'.$_SESSION['login']['LOGIN_EMAIL'].'</td>
                        </tr>
                        <tr>
                            <th>Phone No:</th>
                            <td>'.$mobile.'</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>'.$address.'</td>
                        </tr>
                        <tr>
                            <th>Postal Code</th>
                            <td>'.$postalcode.'</td>
                        </tr>
                        </tbody>
                    </table>
                    <a href="'.SITE_URL.'edit_profile" class="btn btn-danger p-3 fs-4 mt-3" name="history">Edit Profile</a>
                </div>
            </div>
        </div>
    </section>
    <!-- my account section end -->

';
}