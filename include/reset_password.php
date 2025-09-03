<?php
if(isset($_GET['token']) && !empty($_GET['token'])){
    if(isset($_POST['change_password'])){
        $user_email = get_dataHashingOnlyExp($_GET['token'], false);
        
        $newPassword = (isset($_POST['cpass']) ? cleanvars($_POST['cpass']) : '');

        $passarray = get_PasswordVerify($newPassword);//Function call

        if ($newPassword != '') {
            $insertRecord = array(
                'user_password'  =>     $passarray['hashPassword'],
                'user_salt'      =>     $passarray['salt'],
                'date_modify'    =>     date('Y-m-d G:i:s')
            );
            $sqllms = $dblms->Update(USER, $insertRecord, "WHERE user_email = '".$user_email."'");

            if($sqllms){
                sessionMsg("success","Password Update Successfully","success");
                header('Location: '.SITE_URL.'login', true, 301);
                exit();
            } else {            
                sessionMsg("Error","Something went wrong.","danger");
                header('Location: '.SITE_URL.'home', true, 301);
                exit();
            }
        }
    }
    echo '
    <main class="main__content_wrapper">
        <div class="login__section section--padding">
            <div class="container">
                <div class="login__section--inner">
                    <div class="row">
                        <div class="col-6 mx-auto">
                            <div class="account__login">
                                <div class="account__login--header mb-25">
                                    <h2 class="account__login--header__title h3 mb-10">New Password</h2>
                                </div>
                                <div class="account__login--inner">
                                    <form method="POST" autocomplete="off">
                                        <div class="mb-3">
                                            <label for="password" class="form-label">New Password</label>
                                            <div class="input-group input-group-lg">
                                                <input type="password" class="form-control password p-3 fw-bolder" id="new_password"  placeholder="Enter your password" name="cpass" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text h-100">
                                                        <i class="fas fa-eye-slash eye-slash eye"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="">
                                                <span style="font-size: small; color:#ee2761" id="new_password_ve">Your password must be at least 8 characters long!</span>
                                                <span id="new_tick_icon" style="display:none; color:green;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2" style="font-size:small;">Password Sufficient!</span></span>
                                            </div> 
                                        </div>
                                        <div class="mb-3">
                                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                                            <div class="input-group input-group-lg">
                                                <input type="password" class="form-control password p-3 fw-bolder" id="confirm_Password"  placeholder="Enter your password" name="cnpass" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text h-100"><i class="fas fa-eye-slash eye-slash eye"></i></span>
                                                </div>
                                            </div>
                                            <div class="">
                                                <span style="font-size: small; color:#ee2761" id="confirm_Password_ve">Your password must be at least 8 characters long!</span>
                                                <span id="confirm_tick_icon" style="display:none; color:green;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2"m style="font-size:small;">Both Password are Same!</span></span>
                                            </div> 
                                        </div>
                                        <button class="account__login--btn primary__btn" id="change_password" name="change_password">Submit</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>      
            </div>     
        </div>
    </main>';
} else {    
    header("Location: ".SITE_URL."forgot-password");
}
?>

<script>
    var temp             = false;
    var isValid          = false;
    var new_password     = '';
    var confirm_Password = '';

    checkAllConditions();
//  New Password Field
var newpasswordFeild = document.getElementById('new_password');
    newpasswordFeild.addEventListener('input', function(){
        new_password = document.getElementById('new_password').value;

        if (new_password.length >= 8){

        document.getElementById('new_password_ve').style.display = "none";
        document.getElementById('new_tick_icon').style.display = "block";
        temp = true;
        console.log(temp);
        console.log(confirm_Password);
        }else{

        document.getElementById('new_password_ve').style.display = "block";
        document.getElementById('new_tick_icon').style.display = "none";
        temp = false;
        }
        checkAllConditions();
    });

//  Confirm Password Field
    var confirmpasswordField = document.getElementById('confirm_Password');
    confirmpasswordField.addEventListener('input', function(){
       var confirm_Password = document.getElementById('confirm_Password').value;

        if (confirm_Password.length >= 8 && confirm_Password == new_password){

            document.getElementById('confirm_Password_ve').style.display = "none";
            document.getElementById('confirm_tick_icon').style.display = "block";   
            isValid = true;
        }else{

            document.getElementById('confirm_Password_ve').style.display = "block";
            document.getElementById('confirm_Password_ve').textContent = "Both Password are not same! ";
            document.getElementById('confirm_tick_icon').style.display = "none";
            isValid = false;
        }
        checkAllConditions();
    });
    console.log(confirm_Password);
    // Check All Conditions
    function checkAllConditions() {
        
        if (temp && isValid) {
            document.getElementById('change_password').style.display = "block";
        } else {
            document.getElementById('change_password').style.display = "none";
        }

    }

    var buttons = document.querySelectorAll('.eye');
    Array.from(buttons).forEach(function(button) {
        button.addEventListener('click', function() {

            var passwordField = button.closest('.input-group').querySelector('.password');
            
            if (passwordField.type === 'password') {

                passwordField.type = 'text';
                button.classList.remove('fa-eye-slash'); 
                button.classList.add('fa-eye');

            } else {
                passwordField.type = 'password';
                button.classList.remove('fa-eye');
                button.classList.add('fa-eye-slash'); 
            }
        });
    });
</script>