<?php
// ADD RECORD
if(isset($_POST['submit_add'])) {
	$condition	=	array ( 
							'select' 	=> "cat_id",
							'where' 	=> array( 
													 'cat_title'		=>	cleanvars($_POST['cat_title'])
													,'is_deleted'	=>	'0'	
												),
							'return_type' 	=> 'count' 
						  ); 
	if($dblms->getRows(CATEGORY, $condition)) {
		sessionMsg("Error", "Record Already Exist.", "error");
		header("Location:".moduleName().".php", true, 301);
		exit();
	} else {
		$values = array(
						 'cat_status'       =>	cleanvars($_POST['cat_status'])
						,'cat_href'			=>	cleanvars(to_seo_url($_POST['cat_title']))
						,'cat_title'        =>	cleanvars($_POST['cat_title'])
						,'cat_desc'			=>	cleanvars($_POST['cat_desc'])
						,'id_added'         =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'date_added'       =>	date('Y-m-d G:i:s')
					   ); 
		$sqllms = $dblms->insert(CATEGORY, $values);

		if($sqllms) { 
			$latestID = $dblms->lastestid();

			// PHOTO
			if(!empty($_FILES['cat_photo']['name'])) {

				$path_parts 	= pathinfo($_FILES["cat_photo"]["name"]);
				$extension 		= strtolower($path_parts['extension']);
				if(in_array($extension , array('jpeg','jpg', 'png', 'gif'))) {
                    $img_dir        = 'uploads/images/category/';
					$img_fileName	= to_seo_url(cleanvars($_POST['cat_title'])).'-'.$latestID.".".($extension);
					$originalImage	= $img_dir.$img_fileName;
					$dataImage = array(
										'cat_photo'		=> $img_fileName, 
									  );
					$sqllmsUpdateCNIC = $dblms->Update(CATEGORY, $dataImage, "WHERE cat_id = '".$latestID."'");
					unset($sqllmsUpdateCNIC);
					$mode = '0644';
					move_uploaded_file($_FILES['cat_photo']['tmp_name'],$originalImage);
					chmod ($originalImage, octdec($mode));
				}

			}
			// REMARKS
			sessionMsg("Success", "Record Successfully Added.", "success");
			header("Location:".moduleName().".php", true, 301);
			exit();
		}
	}
}

// EDIT RECORD
if(isset($_POST['submit_edit'])) {
	$condition	=	array ( 
							'select' 	    => "cat_id",
							'where' 	    => array( 
													 'cat_title'		=>	cleanvars($_POST['cat_title'])
													,'is_deleted'	=>	'0'	
												),
							'not_equal' 	=> array( 
													 'cat_id'		=>	cleanvars(LMS_EDIT_ID)
												),
							'return_type' 	=> 'count' 
						  );
	if($dblms->getRows(CATEGORY, $condition)) {
		sessionMsg("Error", "Record Already Exist.", "error");
		header("Location:".moduleName().".php", true, 301);
		exit();
	} else {
		$values = array(
						 'cat_status'       =>	cleanvars($_POST['cat_status'])
						,'cat_href'			=>	cleanvars(to_seo_url($_POST['cat_title']))
						,'cat_title'        =>	cleanvars($_POST['cat_title'])
						,'cat_desc'			=>	cleanvars($_POST['cat_desc'])
						,'id_modify'        =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'date_modify'      =>	date('Y-m-d G:i:s')
					   );
        $sqllms = $dblms->Update(CATEGORY, $values, "WHERE cat_id = '".LMS_EDIT_ID."'");

		if($sqllms) { 
			$latestID = LMS_EDIT_ID;
            
			// PHOTO
			if(!empty($_FILES['cat_photo']['name'])) {

				$path_parts 	= pathinfo($_FILES["cat_photo"]["name"]);
				$extension 		= strtolower($path_parts['extension']);
				if(in_array($extension , array('jpeg','jpg', 'png', 'gif'))) {
                    $img_dir        = 'uploads/images/category/';
					$img_fileName	= to_seo_url(cleanvars($_POST['cat_title'])).'-'.$latestID.".".($extension);
					$originalImage	= $img_dir.$img_fileName;
					$dataImage = array(
										'cat_photo'		=> $img_fileName, 
									  );
					$sqllmsUpdateCNIC = $dblms->Update(CATEGORY, $dataImage, "WHERE cat_id = '".$latestID."'");
					unset($sqllmsUpdateCNIC);
					$mode = '0644';
					move_uploaded_file($_FILES['cat_photo']['tmp_name'],$originalImage);
					chmod ($originalImage, octdec($mode));
				}
			}
			// REMARKS
			sessionMsg("Success", "Record Successfully Updated.", "info");
			header("Location:".moduleName().".php", true, 301);
			exit();
		}
	}
}

// DELETE RECORD
if(isset($_GET['deleteid'])) {
	$latestID = $_GET['deleteid'];
	
	$values = array(
					 'id_deleted'	=>	cleanvars($_SESSION['userlogininfo']['LOGINIDA'])
					,'is_deleted'	=>	'1'
					,'ip_deleted'	=>	cleanvars($ip)
					,'date_deleted'	=>	date('Y-m-d G:i:s')
                );
	$sqlDel = $dblms->Update(CATEGORY , $values , "WHERE cat_id  = '".cleanvars($_GET['deleteid'])."'");

	if($sqlDel) {
		sessionMsg("Warning", "Record Successfully Deleted.", "warning");
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}
?>
