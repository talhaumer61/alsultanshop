<?php
// DELETE RECORD
if(isset($_GET['deleteid'])) {
	$latestID = $_GET['deleteid'];
	$values = array(
						 'id_deleted'	=>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'is_deleted'	=>	'1'
						,'ip_deleted'	=>	cleanvars(LMS_IP)
						,'date_deleted'	=>	date('Y-m-d G:i:s')
					);
	$sqlDel = $dblms->Update(ORDER , $values , "WHERE order_id  = '".cleanvars($latestID)."'");
	if($sqlDel) { 
		sessionMsg('Success', 'Record Successfully Deleted.', 'success');
		header("Location:".SITE_URL.CONTROLER."", true, 301);
		exit();
	}
}