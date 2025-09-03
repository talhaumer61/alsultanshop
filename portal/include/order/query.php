<?php
	// DELETE RECORD
	if(isset($_GET['deleteid'])) {
		$latestID = $_GET['deleteid'];
		
		$values = array(
						'id_deleted'	=>	cleanvars($_SESSION['userlogininfo']['LOGINIDA'])
						,'is_deleted'	=>	'1'
						,'ip_deleted'	=>	cleanvars($ip)
						,'date_deleted'	=>	date('Y-m-d G:i:s')
					);
		$sqlDel = $dblms->Update(ORDER , $values , "WHERE order_id  = '".cleanvars($_GET['deleteid'])."'");

		if($sqlDel) {
			sessionMsg("Warning", "Record Successfully Deleted.", "warning");
			header("Location:".moduleName().".php", true, 301);
			exit();
		}
	}
?>
