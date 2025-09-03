<?php 
    function SignUp(){
        $userName = ((isset($_POST['username']) && !empty($_POST['username'])) ? cleanData($_POST['username']) : '');
        $userEmail = ((isset($_POST['useremail']) && !empty($_POST['useremail'])) ? cleanData($_POST['useremail']) : '');
        $userPassword = ((isset($_POST['userpassword']) && !empty($_POST['userpassword'])) ? cleanData($_POST['userpassword']) : '');

        $passarray = get_PasswordVerify($userPassword);//Function call

        if ($userName != '' && $userEmail != '' && $userPassword != '') {

            $insertRecord = array(
                'user_status' => '1',
                'user_username' => $userName,
                'user_email' => $userEmail,
                'user_password' => $passarray['hashPassword'],
                'user_salt' => $passarray['salt'],
            );
            insertRow(USER, $insertRecord);
        }
    }
?>