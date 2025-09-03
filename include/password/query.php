<?php
if(isset($_POST['submit'])){
    $currentPassword = (isset($_POST['cpass']) ? cleanvars($_POST['cpass']) : '');
    $newPassword     = (isset($_POST['npass']) ? cleanvars($_POST['npass']) : '');
    $cnewPassword    = (isset($_POST['cnpass']) ? cleanvars($_POST['cnpass']) : '');
   
    if($newPassword != $cnewPassword){
        echo'not match';
        exit;
        sessionMsg("Error","Please Enter Same Password","error");
        header('Location: ' . SITE_URL . CONTROLER, true, 301);
        exit();    
    } else {
        $query = $dblms->querylms('SELECT user_password, user_salt
                                    FROM '.USER.'
                                    WHERE user_status   = "1" 
                                    AND is_deleted      = "0" 
                                    AND user_id         = "'.$_SESSION['login']['LOGIN_ID'].'"
                                ');    
        $USER = mysqli_fetch_array($query);
    
        if(get_PasswordVerify($currentPassword , $USER['user_password'], $USER['user_salt'])){
    
            $passarray = get_PasswordVerify($newPassword);

            $values = array(                        
                                    'user_password' => cleanvars($passarray['hashPassword']),
                                    'user_salt'     => cleanvars($passarray['salt']),
                                    'id_modify'     => cleanvars($_SESSION['login']['LOGIN_ID']),
                                    'date_modify'   => date('Y-m-d G:i:s'),
                                );
            $sqllms = $dblms->Update(USER, $values, "WHERE user_id = '".cleanvars($_SESSION['login']['LOGIN_ID'])."'");
    
            if($sqllms){
                sessionMsg("success","Password Changed Successfully","success");
                header('Location: ' . SITE_URL . CONTROLER, true, 301);
                exit();
            } else {
                sessionMsg("Error","Something went wrong!","error");
                header('Location: ' . SITE_URL . CONTROLER, true, 301);
                exit();
            }            
        } else {
            sessionMsg("Error","Please Enter Correct Current Password!","error");
            header('Location: ' . SITE_URL . CONTROLER, true, 301);
            exit();
        }
    }
}