<?php
echo '
    <div class="card rounded-4">
        <div class="card-body p-4">
            <div class="position-relative mb-5">
                <img src="assets/images/gallery/profile-cover.html" class="img-fluid rounded-4 shadow" alt="">
                <div class="profile-avatar position-absolute top-100 start-50 translate-middle">
                    <img src="uploads/images/user/'.$_SESSION['USER_INFO']['LOGIN_PHOTO'].'" class="img-fluid rounded-circle p-1 bg-grd-danger shadow" width="170" height="170" alt="">
                </div>
            </div>
            <div class="profile-info pt-5 d-flex align-items-center justify-content-between">
                <div class="">                
                    <h3> Welcome Back! '.$_SESSION['USER_INFO']['LOGIN_FULLNAME'].'</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-2">
        <div class="col-12 w-100">
            <h6 class="mb-0 text-uppercase">My Profile</h6>
            <hr>
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-danger" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#dangerprofile" role="tab" aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="bi bi-person me-1 fs-6"></i>
                                    </div>
                                    <div class="tab-title">Profile</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#dangercontact" role="tab" aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="fa fa-lock me-1 fs-6"></i>
                                    </div>
                                    <div class="tab-title">change Password</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="dangerprofile" role="tabpanel">
                            <div class="row">
                                <div class="col-12 col-xl-8 w-100">
                                    <div class="card rounded-4  border-4 border-primary border-gradient-1">
                                        <div class="card-body p-4" style="width:60%">
                                            <div class="d-flex align-items-start justify-content-between mb-3">
                                                <div class="">
                                                    <h4 class="fw-bold">Edit Profile</h4>
                                                </div>
                                            </div>
                                            <form class="row g-4" enctype="multipart/form-data" method="POST">
                                                <div class="col-md-12">
                                                    <label for="input1" class="form-label">Name</label>
                                                    <input type="text" class="form-control" id="input1" placeholder="Name" value="'.$_SESSION['USER_INFO']['LOGIN_FULLNAME'].'" name="username" required>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="mb-1">Photo</label>
                                                    <input class="form-control" type="file" id="formFile" name="pro_photo" accept=".jpeg, .jpg, .png, .gif">
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="d-md-flex d-grid align-items-center gap-3">
                                                        <button type="submit" class="btn btn-grd-primary px-4" name="profile_edit">Update Profile</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>  
                            </div><!--end row-->
                        </div>
                        <div class="tab-pane fade" id="dangercontact" role="tabpanel">
                            <div class="card rounded-4 mb-0 border-4 border-primary border-gradient-1">
                                <div class="card-body p-3 w-50">
                                    <h4 class="fw-bold">Genrate New Password</h4>
                                    <p class="mb-0">We received your reset password request. Please enter your new password!</p>
                                    <div class="form-body mt-4">
                                        <form class="row g-4" method="POST">
                                            <div class="col-12">
                                                <label class="form-label" for="NewPassword">Current Password<span class="text-danger">*</span></label>
                                                <div class="input-group show_hide_password">
                                                    <input type="password" class="form-control" id="curr_password"  placeholder="Enter new password" name="oldpassword">
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i class="bi bi-eye-slash-fill"></i></a>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <span style="font-size: normal; color:#ee2761" id="curr_password_ve">Enter Your Current Password!.</span>
                                                <span id="tick_icon" style="display:none; color:white;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2" style="font-size:small;" >Password Matched!</span></span>    
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="NewPassword">New Password<span class="text-danger">*</span></label>
                                                <div class="input-group show_hide_password">
                                                    <input type="password" class="form-control" id="new_password" placeholder="Enter new password" name="newpassword">
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i class="bi bi-eye-slash-fill"></i></a>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <span style="font-size: normal; color:#ee2761" id="new_password_ve">Your password must be at least 8 characters long!</span>
                                                <span id="new_tick_icon" style="display:none; color:white;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2" style="font-size:small;">Password Sufficient!</span></span>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label" for="ConfirmPassword">Confirm Password<span class="text-danger">*</span></label>
                                                <div class="input-group show_hide_password">
                                                    <input type="password" class="form-control" id="confirm_Password" placeholder="Confirm password" name="confirmnewpassword">
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i class="bi bi-eye-slash-fill"></i></a>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <span style="font-size: normal; color:#ee2761" id="confirm_Password_ve">Your password must be at least 8 characters long!</span>
                                                <span id="confirm_tick_icon" style="display:none; color:white;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2"m style="font-size:small;">Both Password are Same!</span></span>
                                            </div> 
                                            <div class="col-12">
                                                <div class="d-grid gap-2">
                                                    <button type="submit" class="btn btn-grd-info" name="changepassword" id="change_password">Change Password</button>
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
        </div>
    </div>
    <!--end row-->
';
?>
<script>
checkAllConditions();
var flag             = false;
var temp             = false;
var isValid          = false;
var new_password     = '';

// Current Password Field
var currpasswordField = document.getElementById('curr_password');
currpasswordField.addEventListener('input', function(){
    var curr_password = document.getElementById('curr_password').value;

    fetch('<?php echo ADMIN_URL; ?>include/ajax/passwordmatching.php',{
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

$(document).ready(function () {
  $(".show_hide_password a").on('click', function () {
        let inputField = $(this).closest('.show_hide_password').find('input');
        let icon = $(this).closest('.show_hide_password').find('i');

        if (inputField.attr("type") == "text") {
        inputField.attr('type', 'password');
        icon.addClass("bi-eye-slash-fill").removeClass("bi-eye-fill");
        } else if (inputField.attr("type") == "password") {
        inputField.attr('type', 'text');
        icon.removeClass("bi-eye-slash-fill").addClass("bi-eye-fill");
        }
    });
});

</script>
