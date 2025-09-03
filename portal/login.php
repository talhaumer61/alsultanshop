<?php
require_once 'dbsetting/vars_config.php';
require_once 'dbsetting/dbclass.php';
require_once 'include/functions/login_functions.php';
require_once 'include/functions/functions.php';
require_once "include/header_links.php";


if(isset($_POST['login_Btn'])){
    AdminpanelLogin();
}

$email = (isset($_POST['email']) && $_POST['email'] != '') ? $_POST['email'] : '';	
$errorMessage = '';
if (isset($_POST['email'])) {
    $result = AdminpanelLogin();
    if ($result != '') {
        $errorMessage = $result;
    }
}
echo'
    <div class="auth-basic-wrapper d-flex align-items-center justify-content-center">
        <div class="container-fluid my-5 my-lg-0">
            <div class="row">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5 col-xxl-4 mx-auto">
                    <div class="card rounded-4 mb-0 border-top border-4 border-primary border-gradient-1">
                        <div class="card-body p-5">
                            <img src="'.ADMIN_URL.'assets/images/logo1.png" class="mb-4" width="145" alt="">
                            <h4 class="fw-bold">Get Started Now</h4>
                                <p class="mb-0">Enter your credentials to login your account</p>
                                <p class="text-danger">'.(($errorMessage)?$errorMessage:'').'</p>
                                <div class="form-body">
									<form class="row g-3" method="post" autocomplete="off">
										<div class="col-12">
											<label for="inputEmailAddress" class="form-label">Username or Email Address</label>
											<input type="text" class="form-control" placeholder="example@domain.com" value="'.$email.'" name="email">
										</div>
										<div class="col-12">
											<label for="inputChoosePassword" class="form-label">Password</label>
											<div class="input-group" id="show_hide_password">
												<input type="password" class="form-control border-end-0" id="inputChoosePassword" placeholder="Enter Password" name="password">
                                                <a href="javascript:;" class="input-group-text bg-transparent"><i class="bi bi-eye-slash-fill"></i></a>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-check form-switch">
												<input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked">
												<label class="form-check-label" for="flexSwitchCheckChecked">Remember Me</label>
											</div>
										</div>
										<div class="col-md-6 text-end">	<a href="'.ADMIN_URL.'">Forgot Password ?</a></div>
										<div class="col-12">
											<div class="d-grid">
												<button type="submit" class="btn btn-grd-primary" name="login_Btn">Login</button>
											</div>
										</div>
									</form>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="'.ADMIN_URL.'assets/js/jquery.min.js"></script>
        <script>
            $(document).ready(function () {
                $("#show_hide_password a").on("click", function (event) {
                    event.preventDefault();
                    if ($("#show_hide_password input").attr("type") == "text") {
                        $("#show_hide_password input").attr("type", "password");
                        $("#show_hide_password i").addClass("bi-eye-slash-fill");
                        $("#show_hide_password i").removeClass("bi-eye-fill");
                    } else if ($("#show_hide_password input").attr("type") == "password") {
                               $("#show_hide_password input").attr("type", "text");
                               $("#show_hide_password i").removeClass("bi-eye-slash-fill");
                               $("#show_hide_password i").addClass("bi-eye-fill");
                    }
                });
            });
        </script>
    </div>    
</body>
</html>';
