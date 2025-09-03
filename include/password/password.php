<?php
require_once 'query.php';
echo'
<section class="my__account--section section--padding">
    <div class="container">
        <div class="my__account--section__inner border-radius-10 d-flex">
            <div class="account__left--sidebar">
                <h2 class="account__content--title h3 mb-20">My Profile</h2>
                <ul class="account__menu">
                    <li class="account__menu--list"><a href="'.SITE_URL.'my-account">Dashboard</a></li>
                    <li class="account__menu--list"><a href="'.SITE_URL.'wishlist">Wishlist</a></li>
                    <li class="account__menu--list"><a href="'.SITE_URL.'profile">Profile</a></li>
                    <li class="account__menu--list active"><a href="'.SITE_URL.'password">Change Password</a></li>
                    <li class="account__menu--list"><a href="'.SITE_URL.'logout" role="button">Log Out</a></li>
                </ul>
            </div>
            <div style="width:33%">
                <form method="POST">
                    <div class="mb-3">
                        <label for="password" class="form-label">Current Password</label>
                        <div class="input-group input-group-lg">
                            <input type="password" class="form-control fw-normal p-3 password" id="curr_password"  placeholder="Enter your password" name="cpass" required>
                            <div class="input-group-append">
                                <span class="input-group-text h-100">
                                    <i class="fas fa-eye-slash eye-slash eye"></i>
                                </span>
                            </div>
                        </div>
                        <div class="">
                            <span style="font-size: small; color:#ee2761" id="curr_password_ve">Enter Your Current Password!.</span>
                            <span id="tick_icon" style="display:none; color:green;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2" style="font-size:small;" >Password Matched!</span></span>    
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <div class="input-group input-group-lg">
                            <input type="password" class="form-control password p-3" id="new_password"  placeholder="Enter your password" name="npass" required>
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
                            <input type="password" class="form-control password p-3" id="confirm_Password"  placeholder="Enter your password" name="cnpass" required>
                            <div class="input-group-append">
                                <span class="input-group-text h-100"><i class="fas fa-eye-slash eye-slash eye"></i></span>
                            </div>
                        </div>
                        <div class="">
                            <span style="font-size: small; color:#ee2761" id="confirm_Password_ve">Your password must be at least 8 characters long!</span>
                            <span id="confirm_tick_icon" style="display:none; color:green;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2"m style="font-size:small;">Both Password are Same!</span></span>
                        </div> 
                    </div>
                    <button class="btn btn-danger p-2 fs-4" name="submit" id="change_password" style="display:none">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</section>
';
?>
<script>

    var flag             = false;
    var temp             = false;
    var isValid          = false;
    var new_password     = '';

// Current Password Field
    var currpasswordField = document.getElementById('curr_password');
    currpasswordField.addEventListener('input', function(){
        var curr_password = document.getElementById('curr_password').value;

        fetch('<?php echo SITE_URL; ?>include/ajax/password_match.php',{
            method:'POST',
            headers:{
                'Content-Type': 'application/json',
            },
            body:JSON.stringify({curr_password : curr_password}),
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 1) {
                document.getElementById('curr_password_ve').style.display = "none";
                document.getElementById('tick_icon').style.display = "block";
                flag = true;
            } else {
                document.getElementById('curr_password_ve').style.display = "block";
                document.getElementById('curr_password_ve').textContent = "Enter Your Correct Password!";
                document.getElementById('tick_icon').style.display = "none";
                flag = false;
            }
            checkAllConditions();
        })   
    });

//  New Password Field
    var newpasswordFeild = document.getElementById('new_password');
    newpasswordFeild.addEventListener('input', function(){
        new_password = document.getElementById('new_password').value;

        if (new_password.length >= 8){

        document.getElementById('new_password_ve').style.display = "none";
        document.getElementById('new_tick_icon').style.display = "block";
        temp = true;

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
// Check All Conditions
    function checkAllConditions() {
        
        if (flag && temp && isValid) {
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