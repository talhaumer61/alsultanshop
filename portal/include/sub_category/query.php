<?php
// ADD RECORD
if(isset($_POST['submit_add'])) {
	$condition	=	array ( 
							'select' 	=> "subcat_id",
							'where' 	=> array( 
													 'subcat_title'		=>	cleanvars($_POST['subcat_title'])
													,'is_deleted'	=>	'0'	
												),
							'return_type' 	=> 'count' 
						  ); 
	if($dblms->getRows(SUBCATEGORY, $condition)) {
		sessionMsg("Error", "Record Already Exist.", "error");
		header("Location:".moduleName().".php", true, 301);
		exit();
	} else {
		$values = array(
						 'subcat_status'    =>	cleanvars($_POST['subcat_status'])
						,'subcat_href'      =>	cleanvars(to_seo_url($_POST['subcat_title']))
						,'subcat_title'     =>	cleanvars($_POST['subcat_title'])
						,'subcat_desc'      =>	cleanvars($_POST['subcat_desc'])
						,'id_cat'           =>	cleanvars($_POST['id_cat'])
						,'id_added'         =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'date_added'       =>	date('Y-m-d G:i:s')
					   ); 
		$sqllms = $dblms->insert(SUBCATEGORY, $values);

		if($sqllms) { 
			$latestID = $dblms->lastestid();

			// PHOTO
			if(!empty($_FILES['subcat_photo']['name'])) {

				$path_parts 	= pathinfo($_FILES["subcat_photo"]["name"]);
				$extension 		= strtolower($path_parts['extension']);
				if(in_array($extension , array('jpeg','jpg', 'png', 'gif'))) {
                    $img_dir        = 'uploads/images/subcategory/';
					$img_fileName	= to_seo_url(cleanvars($_POST['subcat_title'])).'-'.$latestID.".".($extension);
					$originalImage	= $img_dir.$img_fileName;
					$dataImage = array(
										'subcat_photo'		=> $img_fileName, 
									  );
					$sqllmsUpdateCNIC = $dblms->Update(SUBCATEGORY, $dataImage, "WHERE subcat_id = '".$latestID."'");
					unset($sqllmsUpdateCNIC);
					$mode = '0644';
					move_uploaded_file($_FILES['subcat_photo']['tmp_name'],$originalImage);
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
							'select' 	    => "subcat_id",
							'where' 	    => array( 
													 'subcat_title'		=>	cleanvars($_POST['subcat_title'])
													,'is_deleted'	=>	'0'	
												),
							'not_equal' 	=> array( 
													 'subcat_id'		=>	cleanvars(LMS_EDIT_ID)
												),
							'return_type' 	=> 'count' 
						  ); 
	if($dblms->getRows(SUBCATEGORY, $condition)) {
		sessionMsg("Error", "Record Already Exist.", "error");
		header("Location:".moduleName().".php", true, 301);
		exit();
	} else {
		$values = array(
						 'subcat_status'    =>	cleanvars($_POST['subcat_status'])
						,'subcat_href'      =>	cleanvars(to_seo_url($_POST['subcat_title']))
						,'subcat_title'     =>	cleanvars($_POST['subcat_title'])
						,'subcat_desc'      =>	cleanvars($_POST['subcat_desc'])
						,'id_cat'           =>	cleanvars($_POST['id_cat'])
						,'id_modify'        =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'date_modify'      =>	date('Y-m-d G:i:s')
					   );
        $sqllms = $dblms->Update(SUBCATEGORY, $values, "WHERE subcat_id = '".LMS_EDIT_ID."'");

		if($sqllms) { 
			$latestID = LMS_EDIT_ID;
            
			// PHOTO
			if(!empty($_FILES['subcat_photo']['name'])) {
				$path_parts 	= pathinfo($_FILES["subcat_photo"]["name"]);
				$extension 		= strtolower($path_parts['extension']);
				if(in_array($extension , array('jpeg','jpg', 'png', 'gif'))) {
                    $img_dir        = 'uploads/images/subcategory/';
					$img_fileName	= to_seo_url(cleanvars($_POST['subcat_title'])).'-'.$latestID.".".($extension);
					$originalImage	= $img_dir.$img_fileName;
					$dataImage = array(
										'subcat_photo'		=> $img_fileName, 
									  );
					$sqllmsUpdateCNIC = $dblms->Update(SUBCATEGORY, $dataImage, "WHERE subcat_id = '".$latestID."'");
					unset($sqllmsUpdateCNIC);
					$mode = '0644';
					move_uploaded_file($_FILES['subcat_photo']['tmp_name'],$originalImage);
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
	$sqlDel = $dblms->Update(SUBCATEGORY , $values , "WHERE subcat_id  = '".cleanvars($_GET['deleteid'])."'");

	if($sqlDel) {
		sessionMsg("Warning", "Record Successfully Deleted.", "warning");
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}
?>
