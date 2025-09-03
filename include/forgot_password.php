<?php
if(isset($_POST['submit_email'])){

        $query = $dblms->querylms('SELECT user_email
                FROM '.USER.'
                WHERE user_status   = "1" 
                AND is_deleted      = "0" 
                AND user_email      = "'.$_POST['sender_email'].'"
        ');

    if(mysqli_num_rows($query) > 0){
        $user_email = cleanvars($_POST['sender_email']);        
        $user_email = get_dataHashingOnlyExp($user_email, true);
        $reset_link = SITE_URL.'reset-password?token='.$user_email;

        $emailBody = '<p>You requested a password reset. Please click the link below to reset your password:</p>
                    <p><a href="'.$reset_link.'">Reset Password</a></p>
                    <p>If you did not request this, please ignore this email.</p>';


   
        if(!empty($_POST['sender_email'])){
            $response = get_SendMail([
				'sender'        => SMTP_EMAIL,
				'senderName'    => SITE_NAME,
				'receiver'      => cleanvars($_POST['sender_email']),
				'receiverName'  => 'Customer',
				'subject'       => "Password Reset Request",
				'body'          => $emailBody,
				'tokken'        => SMTP_TOKEN,
			], 'send-mail');
    
            if($response['is_sent'] == true){
                sessionMsg('Success', 'Mail Sent Successfully!', 'success');
                header("Location:".SITE_URL.CONTROLER."", true, 301);
                exit();
            }else {
                sessionMsg('Error', 'Mail not sent!', 'error');
                header("Location:".SITE_URL.CONTROLER."", true, 301);
                exit();
            }
        } else {
            sessionMsg('Error', 'Something went wrong!', 'error');
            header("Location:".SITE_URL.CONTROLER."", true, 301);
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
                                <h2 class="account__login--header__title h3 mb-10">Forgot Password</h2>
                            </div>
                            <div class="account__login--inner">
                                <form method="POST" autocomplete="off">
                                    <input class="account__login--input mb-0" placeholder="Enter Email Address" type="text" required name="sender_email" id="forgott_password">
                                    <div class="">
                                        <span style="font-size: small; color:#ee2761" id="curr_password_ve"></span>
                                        <span id="tick_icon" style="display:none; color:green;"><i class="fa fa-check" style="font-size:small; word-spacing:5px;"></i><span class="ms-2" style="font-size:small;" >Email Matched!</span></span>    
                                    </div>
                                    <button class="account__login--btn primary__btn" name="submit_email" id="login">Continue</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>      
        </div>     
    </div>
</main>
';
?>
<script>
    // Current Password Field
    var emailField = document.getElementById('forgott_password');
    emailField.addEventListener('input', function(){
        var forgot_email = document.getElementById('forgott_password').value;

        fetch('<?php echo SITE_URL; ?>include/ajax/forgott_password_ajax.php',{
            method:'POST',
            headers:{
                'Content-Type': 'application/json',
            },
            body:JSON.stringify({forgot_email : forgot_email}),
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 1) {
                document.getElementById('curr_password_ve').style.display = "none";
                document.getElementById('tick_icon').style.display = "block";
                flag = true;
            } else {
                document.getElementById('curr_password_ve').style.display = "block";
                document.getElementById('curr_password_ve').textContent = "Enter Your Correct Email!";
                document.getElementById('tick_icon').style.display = "none";
                flag = false;
            }
        })   
    });
</script>
