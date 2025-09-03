<?php
// ADD RECORD
if(isset($_POST['submit_add'])) {
	$condition	=	array ( 
							'select' 	=> "pdt_id",
							'where' 	=> array( 
													 'pdt_title'    =>	cleanvars($_POST['pdt_title'])
													,'is_deleted'	=>	'0'	
												),
							'return_type' 	=> 'count' 
						  ); 
	if($dblms->getRows(PRODUCT, $condition)) {
		sessionMsg("Error", "Record Already Exist.", "error");
		header("Location:".moduleName().".php", true, 301);
		// exit();
	} else {
        $unique_id = strtoupper(uniqid());
        $pdt_barcode = to_seo_url($_POST['pdt_title'].'-'.$unique_id);

		$values = array(
						 'pdt_status'       =>	cleanvars($_POST['pdt_status'])
						,'pdt_href'         =>	cleanvars(to_seo_url($_POST['pdt_title']))
						,'pdt_title'        =>	cleanvars($_POST['pdt_title'])
						,'pdt_short_desc'   =>	cleanvars($_POST['pdt_short_desc'])
						,'meta_title'       =>	cleanvars($_POST['meta_title'])
						,'meta_desc'   		=>	cleanvars($_POST['meta_desc'])
						,'pdt_long_desc'	=>	htmlentities($_POST['pdt_long_desc'])
						,'pdt_rating'		=>	cleanvars($_POST['pdt_rating'])
						,'pdt_price'        =>	cleanvars($_POST['pdt_price'])
						,'pdt_discount'     =>	cleanvars($_POST['pdt_discount'])
						,'pdt_barcode'      =>	cleanvars($pdt_barcode)
						,'id_cat'           =>	cleanvars($_POST['id_cat'])
						,'id_subcat'        =>	cleanvars($_POST['id_subcat'])
						,'id_added'         =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'date_added'       =>	date('Y-m-d G:i:s')
					   ); 
		$sqllms = $dblms->insert(PRODUCT, $values);

		if($sqllms) { 
			$latestID = $dblms->lastestid();
			//REMARKS
			sessionMsg("Success", "Record Successfully Added.", "success");
			header("Location:".moduleName().".php", true, 301);
			exit();
		}
	}
}

// EDIT RECORD
if(isset($_POST['submit_edit'])) {
	$condition	=	array ( 
							'select' 	    => "pdt_id",
							'where' 	    => array( 
													 'pdt_title'    =>	cleanvars($_POST['pdt_title'])
													,'is_deleted'	=>	'0'	
												),
							'not_equal' 	=> array( 
													 'pdt_id'    =>	cleanvars(LMS_EDIT_ID)
												),
							'return_type' 	=> 'count' 
						  ); 
	if($dblms->getRows(PRODUCT, $condition)) {
		sessionMsg("Error", "Record Already Exist.", "error");
		header("Location:".moduleName().".php", true, 301);
		exit();
	} else {
        $unique_id = strtoupper(uniqid());
        $pdt_barcode = to_seo_url($_POST['pdt_title'].'-'.$unique_id);

		$values = array(
						 'pdt_status'       =>	cleanvars($_POST['pdt_status'])
						,'pdt_href'         =>	cleanvars(to_seo_url($_POST['pdt_title']))
						,'pdt_title'        =>	cleanvars($_POST['pdt_title'])
						,'pdt_short_desc'   =>	cleanvars($_POST['pdt_short_desc'])
						,'meta_title'       =>	cleanvars($_POST['meta_title'])
						,'meta_desc'   		=>	cleanvars($_POST['meta_desc'])
						,'pdt_long_desc'	=>	htmlentities($_POST['pdt_long_desc'])
						,'pdt_rating'		=>	cleanvars($_POST['pdt_rating'])
						,'pdt_price'        =>	cleanvars($_POST['pdt_price'])
						,'pdt_discount'     =>	cleanvars($_POST['pdt_discount'])
						,'pdt_barcode'      =>	cleanvars($pdt_barcode)
						,'id_cat'           =>	cleanvars($_POST['id_cat'])
						,'id_subcat'        =>	cleanvars($_POST['id_subcat'])
						,'id_modify'        =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
						,'date_modify'      =>	date('Y-m-d G:i:s')
					   ); 
		$sqllms = $dblms->Update(PRODUCT, $values, "WHERE pdt_id = '".LMS_EDIT_ID."'");

		if($sqllms) { 
			$latestID = LMS_EDIT_ID;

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
	$sqlDel = $dblms->Update(PRODUCT , $values , "WHERE pdt_id  = '".cleanvars($_GET['deleteid'])."'");

	if($sqlDel) {
		sessionMsg("Warning", "Record Successfully Deleted.", "warning");
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}

// ADD PHOTO
if(isset($_POST['add_photo'])){
	$totalcount = 0;
	$query = $dblms->querylms('SELECT COUNT(id) as count FROM '.PHOTO.' WHERE id_pdt = '.$_POST['id'].'');
	if(mysqli_num_rows($query) > 0){
		$countResult = $query->fetch_assoc();
		$count = $countResult['count'];
		$totalcount = $count +1;
	}else{
		$totalcount = 1;
	}

	if (!empty($_FILES['pdt_photo'])) { 
		$img_dir        = 'uploads/images/products/';
		foreach ($_FILES['pdt_photo']['name'] as $index => $fileName) {
			$path_parts = pathinfo($fileName); 
			$extension = strtolower($path_parts['extension']);
			if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
				$img_fileName = to_seo_url(cleanvars($_POST['pdt_title'])) . '-' .$_POST['id'] . '-' . $totalcount . "." . $extension; // Unique filename
				$originalImage = $img_dir . $img_fileName;
				echo $originalImage;
				$dataImage = array(
					'id_pdt'          => $_POST['id'],
					'id_added'        => cleanvars($_SESSION['USER_INFO']['LOGIN_ID']),
					'photo'           => $img_fileName,
					'photo_status' 	  => $_POST['photo_status'],
					'photo_color_id'  => $_POST['photo_color_id'],
					'date_added'      => date('Y-m-d G:i:s')
				);
				$sqllmsUpdateCNIC = $dblms->insert(PHOTO, $dataImage);
				unset($sqllmsUpdateCNIC);
				if (move_uploaded_file($_FILES['pdt_photo']['tmp_name'][$index], $originalImage)) {
					chmod($originalImage, 0644); 
				} 
				$totalcount = $totalcount + 1;
			} 
		}
		sessionMsg("Success", "Record Successfully Added.", "success");
		header("Location:".moduleName().".php?view=photos&edit_id=".$_POST['id']."", true, 301);
		exit();
	}








}

// EDIT PHOTO
if(isset($_POST['edit_photo'])){

	$dataImage = array(
		'photo_status' 		=> $_POST['photo_status'],
		'photo_color_id' 	=> $_POST['photo_color_id'],
		'id_modify'   		=> cleanvars($_SESSION['USER_INFO']['LOGIN_ID']),
		'date_modify' 		=> date('Y-m-d G:i:s')
	);
	$sqllmsUpdateCNIC = $dblms->Update(PHOTO, $dataImage, "WHERE id = '".$_POST['photo_id']."'");

	if (!empty($_FILES['pdt_photo'])) { 
		$img_dir = 'uploads/images/products/';
			$originalImage = $img_dir.$_POST['photo_name'];
			$dataImage = array(
				'photo'		  => $_POST['photo_name'],
			);
			$sqllmsUpdateCNIC = $dblms->Update(PHOTO, $dataImage, "WHERE id = '".$_POST['photo_id']."'");
			unset($sqllmsUpdateCNIC);
			
			if (move_uploaded_file($_FILES['pdt_photo']['tmp_name'], $originalImage)) {
				chmod($originalImage, 0644); 
			}
			sessionMsg("Success", "Record Successfully Updated.", "info");
			header("Location:".moduleName().".php?view=photos&edit_id=".$_POST['id']."", true, 301);
			exit(); 
		
	}
}

// DELETE PHOTO
if(isset($_GET['deleteid_photo'])) {
	$latestID = $_GET['deleteid_photo'];
	
	$values = array(
					 'id_deleted'	=>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
					,'is_deleted'	=>	'1'
					,'ip_deleted'	=>	cleanvars($ip)
					,'date_deleted'	=>	date('Y-m-d G:i:s')
                );
	$sqlDel = $dblms->Update(PHOTO , $values , "WHERE id = '".cleanvars($latestID)."'");

	if($sqlDel) {
		sessionMsg("Warning", "Photo Successfully Deleted.", "warning");
		header("Location:".moduleName().".php?view=photos&edit_id=".$_POST['id']."", true, 301);
		exit();
	}
}
?>