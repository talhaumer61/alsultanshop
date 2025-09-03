<?php
// ADD RECORD
if(isset($_POST['submit_add'])) {
	$condition	=	array ( 
								'select' 	=> "id",
								'where' 	=> array( 
														 'heading'		=>	cleanvars($_POST['heading'])
														,'is_deleted'	=>	'0'
													),
								'return_type' 	=> 'count'
							); 
	if($dblms->getRows(SLIDERS, $condition)) {
		sessionMsg('Error','Record Already Exists.','danger');
		header("Location:".moduleName().".php", true, 301);
		exit();
	}else{
		$values = array(
							 'status'			=>	cleanvars($_POST['status'])
							,'heading'			=>	cleanvars($_POST['heading'])
							,'sub_heading'		=>	cleanvars($_POST['sub_heading'])
							,'id_added'         =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
							,'date_added'		=>	date('Y-m-d G:i:s')
						); 
		$sqllms = $dblms->insert(SLIDERS, $values);

		if($sqllms) { 
			$latestID =	$dblms->lastestid();

			// PHOTO
			if(!empty($_FILES['photo']['name'])) {
				$path_parts 	= pathinfo($_FILES["photo"]["name"]);
				$extension 		= strtolower($path_parts['extension']);
				if(in_array($extension , array('jpeg','jpg', 'png', 'gif'))) {
                    $img_dir        = 'uploads/images/sliders/';
					$img_fileName	= to_seo_url(cleanvars($_POST['heading'])).'-'.$latestID.".".($extension);
					$originalImage	= $img_dir.$img_fileName;
					$dataImage = array(
										'photo'		=> $img_fileName, 
									  );
					$sqllmsUpdateCNIC = $dblms->Update(SLIDERS, $dataImage, "WHERE id = '".$latestID."'");
					unset($sqllmsUpdateCNIC);
					$mode = '0644';
					move_uploaded_file($_FILES['photo']['tmp_name'],$originalImage);
					chmod ($originalImage, octdec($mode));
				}
			}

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
														 'heading'		=>	cleanvars($_POST['heading'])
														,'is_deleted'	=>	'0'
													)
								,'not_equal' 	=>	array( 
														'id'			=>	cleanvars(LMS_EDIT_ID)
													)
								,'return_type' 	=> 'count' 
							); 
	if($dblms->getRows(SLIDERS, $condition)) {
		sessionMsg('Error','Record Already Exists.','danger');
		header("Location:".moduleName().".php", true, 301);
		exit();
	}else{
		$values = array(
							 'status'			=>	cleanvars($_POST['status'])
							,'heading'			=>	cleanvars($_POST['heading'])
							,'sub_heading'		=>	cleanvars($_POST['sub_heading'])
							,'id_modify'		=>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
							,'date_modify'		=>	date('Y-m-d G:i:s')
						); 
		$sqllms = $dblms->Update(SLIDERS, $values, "WHERE id = '".LMS_EDIT_ID."'");

		if($sqllms) { 
			$latestID = LMS_EDIT_ID;

			// PHOTO
			if(!empty($_FILES['photo']['name'])) {
				$path_parts 	= pathinfo($_FILES["photo"]["name"]);
				$extension 		= strtolower($path_parts['extension']);
				if(in_array($extension , array('jpeg','jpg', 'png', 'gif'))) {
                    $img_dir        = 'uploads/images/sliders/';
					$img_fileName	= to_seo_url(cleanvars($_POST['heading'])).'-'.$latestID.".".($extension);
					$originalImage	= $img_dir.$img_fileName;
					$dataImage = array(
										'photo'		=> $img_fileName, 
									  );
					$sqllmsUpdateCNIC = $dblms->Update(SLIDERS, $dataImage, "WHERE id = '".$latestID."'");
					unset($sqllmsUpdateCNIC);
					$mode = '0644';
					move_uploaded_file($_FILES['photo']['tmp_name'],$originalImage);
					chmod ($originalImage, octdec($mode));
				}
			}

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
	$sqlDel = $dblms->Update(SLIDERS , $values , "WHERE id  = '".cleanvars($latestID)."'");

	if($sqlDel) { 
		sessionMsg('Success', 'Record Successfully Deleted.', 'success');
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}
?>
