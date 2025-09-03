<?php
function register(){
    global $dblms;
    $_SESSION['register_date']  =           date('Y-m-d H:i:s');
    $userName                   =           (isset($_POST['username']) ? cleanvars($_POST['username']) : '');
    $userEmail                  =           (isset($_POST['useremail']) ? cleanvars($_POST['useremail']) : '');
    $userPassword               =           (isset($_POST['password']) ? cleanvars($_POST['password']) : '');

    // exit();

    if(empty($userName) || empty($userEmail) || empty($userPassword)){
        sessionMsg("Error","Something is Missing","error");
        header('location:'.SITE_URL.'signup'); // Redirect back to login page
        exit();
    }
    $query = $dblms->querylms('SELECT * FROM '.USER.' WHERE user_email = "'.$userEmail.'"');
    if(mysqli_num_rows($query) > 0){
        sessionMsg("Error","Account Already Exist","error");
        header('location:'.SITE_URL.'signup');
    }else{
        if(!empty($userName) && !empty($userEmail) && !empty($userPassword)){
            $passarray = get_PasswordVerify($userPassword);//Function call
            if ($userName != '' && $userEmail != '' && $userPassword != '') {
                $insertRecord = array(
                    'user_status'    => '1',
                    'user_type'      => '2',
                    'user_username'  => $userName,
                    'user_fullname'  => $_POST['fullname'],
                    'user_email'     => $userEmail,
                    'user_password'  => $passarray['hashPassword'],
                    'user_salt'      => $passarray['salt'],
                    'date_added'     => $_SESSION['register_date'],
                );
                $sqllms = $dblms->insert(USER, $insertRecord);

                if($sqllms){
                    $latestID = $dblms->lastestid();
                    /////////
                    $insertinfo = array(
                        
                        'user_status'   => '1',
                        'is_deleted'    => '0',
                        'email_user'    => $userEmail,
                        'id_user'       => $latestID,
                        'id_added'      => $latestID,
                        'date_added'    => date('Y-m-d G:i:s'),
                    );
                    $dblms->insert(CUSTOMER, $insertinfo);

                    sessionMsg("Success","Account Created Successfully","success");
                    header('location:'.SITE_URL.'login');
                }
            }
        }
    }
}
function login(){
    global $dblms;
    $errors = [];
    $userEmail = (isset($_POST['email']) ? cleanvars($_POST['email']) : '');
    $userPassword = (isset($_POST['password']) ? cleanvars($_POST['password']) : '');
    
	if(empty($userEmail) || empty($userPassword)){
        header('location:'.SITE_URL.'login'); // Redirect back to login page
        exit();
    }
    if(!empty($userEmail) && !empty($userPassword)){
        $query = $dblms->querylms('SELECT * FROM '.USER.' WHERE user_status = "1" AND is_deleted = "0" AND (user_email = "'.$_POST['email'].'" OR user_username = "'.$_POST['email'].'")');
        $USER = mysqli_fetch_array($query);
        if ($USER) { 
            if(get_PasswordVerify($userPassword , $USER['user_password'], $USER['user_salt'])){
                $userInfo = array(
                    'LOGIN_ID'          => $USER['user_id'],
                    'LOGIN_TYPE'          => $USER['user_type'],
                    'LOGIN_PHOTO'       => $USER['user_photo'],
                    'LOGIN_FULLNAME'    => $USER['user_fullname'],
                    'LOGIN_USERNAME'    => $USER['user_username'],
                    'LOGIN_EMAIL'       => $USER['user_email'],
                    'LOGIN_FDATE'       => $USER['date_added'],
                    'LOGIN_PASSWORD'    => $USER['user_password'],
                    'LOGIN_SALT'        => $USER['user_salt'],
                );
                $_SESSION['login'] = $userInfo;

				sessionMsg("success","Login Successfully","success");
                header('location:'.SITE_URL.'home');
            }else{
				sessionMsg("Error","Incorrect Password","error");
                header('location:'.SITE_URL.'login'); 
                exit();
            }
        }else {			
			sessionMsg("Error","Incorrect Email","error");
            header('location:'.SITE_URL.'login'); 
        }
    }
}
function logout(){
	if (isset($_SESSION['login']['LOGIN_ID'])) {
		unset($_SESSION['login']);
		session_destroy();
	}
	session_start();
	sessionMsg("Info","Your are Logout","info");
	header("Location: ".SITE_URL);
	exit;
}