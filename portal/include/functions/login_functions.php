<?php
function checkUserIsLogin() {
    if (!isset($_SESSION['USER_INFO'])) {
        header('location: login.php');
    }
}
function AdminpanelLogin() {
    $dblms = new dbecom();
    $userEmail = ((isset($_POST['email']) && !empty($_POST['email'])) ? cleanData($_POST['email']) : '');
    $userPassword = ((isset($_POST['password']) && !empty($_POST['password'])) ? cleanData($_POST['password']) : '');

    if ($userEmail == '') {
        $errorMessage = 'Please Enter Your Email!';
    } else if ($userPassword == '') {
        $errorMessage = 'Please Enter Your Password!';
    } else {
        $sqlQuery = $dblms->querylms('SELECT user_id, user_status, user_photo, user_fullname, user_username, user_email, user_salt, user_password FROM '.USER.' WHERE is_deleted = "0" AND ( user_username = "'.$userEmail.'" OR user_email = "'.$userEmail.'" )');
        $USER = mysqli_fetch_array($sqlQuery);
        if ($USER) { 
            if(get_PasswordVerify($userPassword, $USER['user_password'], $USER['user_salt'])){    
                $userInfo = array(
                    'LOGIN_ID'          => $USER['user_id'],
                    'LOGIN_PHOTO'       => $USER['user_photo'],
                    'LOGIN_FULLNAME'    => $USER['user_fullname'],
                    'LOGIN_USERNAME'    => $USER['user_username'],
                    'LOGIN_EMAIL'       => $USER['user_email'],
                );
                $_SESSION['USER_INFO'] = $userInfo;
                
                sessionMsg("Success","Login Successfully","success");
                header('location: index.php');
            } else {
				$errorMessage = 'Invalid User Password.';
            }
        } else {
			$errorMessage = 'Invalid User Name and Password.';
        }
    }    
	return $errorMessage;
}
