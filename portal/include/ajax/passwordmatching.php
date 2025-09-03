<?php
include ('../../../dbsetting/vars_config.php');
include ('../../../dbsetting/classdbconection.php');
include ('../../../functions/functions.php');
$dblms = new dblms();

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['curr_password'])){
    $curr_password = $data['curr_password'];
        $query = $dblms->querylms('SELECT user_password, user_salt
                                    FROM '.USER.'
                                    WHERE user_status   = "1" 
                                    AND is_deleted      = "0" 
                                    AND user_id         = "'.$_SESSION['USER_INFO']['LOGIN_ID'].'"
                                ');
    $USER = mysqli_fetch_array($query);

    if(get_PasswordVerify($curr_password , $USER['user_password'], $USER['user_salt'])){
        echo json_encode(['status' => 1]);
    }else{
        echo json_encode(['status' => 0]);
    }
}