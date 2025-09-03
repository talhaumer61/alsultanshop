<?php
if(isset($_POST['add_email'])){
	$query = $dblms->querylms('SELECT email FROM  '.NEWSLETTER.' WHERE email = "'.$_POST['email'].'"');
    if(mysqli_num_rows($query) > 0){
        sessionMsg("error","Email Already Exist!","error");
        header("Location:".moduleName().".php", true, 301);
    }else{
        $array = array(

            'email'         => cleanvars($_POST['email'])
			,'id_added'     => cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
            ,'date_added'   => date('Y-m-d G:i:s')

        );
        $dblms->insert(NEWSLETTER, $array);
		sessionMsg("success", "Email Added Successfully!.", "success");
		header("Location:".moduleName().".php", true, 301);
    }
}

if(isset($_POST['edit_email'])) {

	$array = array(

		'email'         => cleanvars($_POST['email'])
		,'date_modify'   => date('Y-m-d G:i:s')

	);
	$dblms->Update(NEWSLETTER, $array, "WHERE id = '".$_POST['id']."'");
	sessionMsg("success", "Email Updated Successfully!.", "success");
	header("Location:".moduleName().".php", true, 301);
}


if(isset($_GET['deleteid'])){
    $latestID = $_GET['deleteid'];
	
	$values = array(
					 'id_deleted'	=>	cleanvars($_SESSION['userlogininfo']['LOGINIDA'])
					,'is_deleted'	=>	'1'
					,'ip_deleted'	=>	cleanvars($ip)
					,'date_deleted'	=>	date('Y-m-d H:i:s')
                );
	$sqlDel = $dblms->Update(NEWSLETTER, $values , "WHERE id  = '".cleanvars($_GET['deleteid'])."'");

	if($sqlDel) {
		sessionMsg("Warning", "Record Successfully Deleted.", "warning");
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}
?>