<?php
// ADD RECORD
if(isset($_POST['submit_add'])) {
	$condition	=	array ( 
								'select' 	=> "id",
								'where' 	=> array( 
														 'type'			=>	cleanvars($_POST['type'])
														,'is_deleted'	=>	'0'
													),
								'return_type' 	=> 'count' 
							); 
	if($dblms->getRows(POLICIES, $condition)) {
		sessionMsg('Error','Record Already Exists.','danger');
		header("Location:".moduleName().".php", true, 301);
		exit();
	}else{
		$values = array(
							 'type'				=>	cleanvars($_POST['type'])
							,'href'				=>	to_seo_url(get_policies($_POST['type']))
							,'status'			=>	cleanvars($_POST['status'])
							,'description'		=>	htmlentities($_POST['description'])
							,'id_added'         =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
							,'date_added'		=>	date('Y-m-d G:i:s')
						); 
		$sqllms = $dblms->insert(POLICIES, $values);

		if($sqllms) { 
			$latestID =	$dblms->lastestid();
			sessionMsg('Success', 'Record Successfully Added.', 'success');
			header("Location:".moduleName().".php", true, 301);
			exit();
		}
	}
}

// EDIT RECORD
if(isset($_POST['submit_edit'])) {
	$condition	=	array ( 
								 'select' 		=>	'id'
								,'where' 		=>	array( 
														 'type'			=>	cleanvars($_POST['type'])
														,'is_deleted'	=>	'0'
													)
								,'not_equal' 	=>	array( 
														'id'			=>	cleanvars(LMS_EDIT_ID)
													)
								,'return_type' 	=> 'count' 
							); 
	if($dblms->getRows(POLICIES, $condition)) {
		sessionMsg('Error','Record Already Exists.','danger');
		header("Location:".moduleName().".php", true, 301);
		exit();
	}else{
		$values = array(
							 'type'				=>	cleanvars($_POST['type'])
							,'href'				=>	to_seo_url(get_policies($_POST['type']))
							,'status'			=>	cleanvars($_POST['status'])
							,'description'		=>	htmlentities($_POST['description'])
							,'id_modify'		=>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
							,'date_modify'		=>	date('Y-m-d G:i:s')
						); 
		$sqllms = $dblms->Update(POLICIES, $values, "WHERE id = '".LMS_EDIT_ID."'");

		if($sqllms) { 
			$latestID = LMS_EDIT_ID;
			sessionMsg('Successfully', 'Record Successfully Updated.', 'info');
			header("Location:".moduleName().".php", true, 301);
			exit();
		}
	}
}

// DELETE RECORD
if(isset($_GET['deleteid'])) {
	$latestID = $_GET['deleteid'];
	$values = array(
						 'id_deleted'	=>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'is_deleted'	=>	'1'
						,'ip_deleted'	=>	cleanvars(LMS_IP)
						,'date_deleted'	=>	date('Y-m-d G:i:s')
					);   
	$sqlDel = $dblms->Update(POLICIES , $values , "WHERE id  = '".cleanvars($latestID)."'");

	if($sqlDel) { 
		sessionMsg('Success', 'Record Successfully Deleted.', 'success');
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}
?>
