<?php
include ('../../dbsetting/vars_config.php');
include ('../../dbsetting/classdbconection.php');
include ('../../functions/functions.php');
$dblms = new dblms();

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['forgot_email'])){
    $user_email = $data['forgot_email'];
        $query = $dblms->querylms('SELECT user_email
                                    FROM '.USER.'
                                    WHERE user_status   = "1" 
                                    AND is_deleted      = "0" 
                                    AND user_email         = "'.$user_email.'"
                                ');
    if(mysqli_num_rows($query) > 0){

        echo json_encode(['status' => 1]);
    }else{
        
        echo json_encode(['status' => 0]);
    }
}