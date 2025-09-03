<?php
if(isset($_POST['submit'])){
    $query = $dblms->querylms('UPDATE '.CUSTOMER.' 
        SET 
            Adress     = "'.$_POST['address'].'",
            city        = "'.$_POST['city'].'",
            mobile_no   = "'.$_POST['phone'].'",
            dob         = "'.$_POST['dob'].'",
            gender      = "'.$_POST['gender'].'",
            postalcode  = "'.$_POST['postalCode'].'",
            bio         = "'.$_POST['bio'].'",
            country     = "'.$_POST['country'].'"
            
        WHERE email_user = "'.$_SESSION['login']['LOGIN_EMAIL'].'"
    ');
    if($query){
        sessionMsg("success","Profile Info Added Successfully","success");
    }
}