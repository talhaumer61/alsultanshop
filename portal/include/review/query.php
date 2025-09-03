<?php
// Add Review
if(isset($_POST['submit_add']) && $_SERVER["REQUEST_METHOD"] == "POST"){
    $addArray = [
            
            'rev_name'         => cleanvars($_POST['rev_name'])
            ,'rev_description' => cleanvars($_POST['rev_desc'])
            ,'rev_stars'       => cleanvars($_POST['rating'])
            ,'id_added'        => cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
            ,'date_added'      => date('Y-m-d G:i:s')
    ];
    $sqllms = $dblms->insert(REVIEW, $addArray);

    if($sqllms){
        $latestID = $dblms->lastestid();

        if (!empty($_FILES['rev_photo'])) { 
            $img_dir        = 'uploads/images/reviews/';
            $fileName       = basename($_FILES['rev_photo']['name']);
            $path_parts     = pathinfo($fileName); 
            $extension      = strtolower($path_parts['extension']);
            if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
                $img_fileName = to_seo_url(cleanvars($_POST['rev_name'])) . '-' . $latestID . '-' . "." . $extension; // Unique filename
                $originalImage = $img_dir . $img_fileName;
                $dataImage = array(

                    'rev_photo'         => $img_fileName

                );
                $sqlUpdate = $dblms->Update(REVIEW, $dataImage, "WHERE rev_id  = '".$latestID."'");
                unset($sqlUpdate);
                if (move_uploaded_file($_FILES['rev_photo']['tmp_name'], $originalImage)) {
                    chmod($originalImage, 0644); 
                } 
            } 
        }
        sessionMsg("Success", "Record Successfully Added.", "success");
        header("Location: " .moduleName().".php", true, 301);
        exit();
    }
}

// Edit Review
if(isset($_POST['submit_update'])){
    $values = array(
         'rev_name'         =>	cleanvars($_POST['rev_name'])
        ,'rev_description'  =>	cleanvars($_POST['rev_desc'])
        ,'rev_stars'        =>	cleanvars($_POST['rating'])
        ,'id_modify'        =>	cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])
        ,'date_modify'      =>	date('Y-m-d G:i:s')
      ); 
    $sqllms = $dblms->Update(REVIEW, $values, "WHERE rev_id = '".$_POST['rev_id']."'");

    if($sqllms) { 
        // $latestID = $dblms->lastestid();
            echo '1';
            if (!empty($_FILES['rev_photo'])) { 
                $fileName   = basename($_FILES['rev_photo']['name']);
                $img_dir    = 'uploads/images/reviews/';
                $path_parts = pathinfo($fileName); 
                $extension  = strtolower($path_parts['extension']);
                if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
                    $img_fileName = to_seo_url(cleanvars($_POST['rev_name'])) . '-' . $_POST['rev_id'] . '-' . "." . $extension; // Unique filename
                    $originalImage = $img_dir . $img_fileName;
                    echo $originalImage;
                    $dataImage = array(

                        'rev_photo'         => $img_fileName
                    );
                    $sqllmsUpdateCNIC = $dblms->Update(REVIEW, $dataImage, "WHERE rev_id = '".$_POST['rev_id']."'");
                    unset($sqllmsUpdateCNIC);
                    if (move_uploaded_file($_FILES['rev_photo']['tmp_name'], $originalImage)) {
                        chmod($originalImage, 0644); 
                    } 
                }   
            }
        //REMARK
    }
    sessionMsg("Success", "Record Successfully Added.", "success");
    header("Location:".moduleName().".php", true, 301);
    exit();
}

// Delete Review
if(isset($_GET['deleteid'])){
    $latestID = $_GET['deleteid'];
	
	$values = array(
					 'id_deleted'	=>	cleanvars($_SESSION['userlogininfo']['LOGINIDA'])
					,'is_deleted'	=>	'1'
					,'ip_deleted'	=>	cleanvars($ip)
					,'date_deleted'	=>	date('Y-m-d G:i:s')
                );
	$sqlDel = $dblms->Update(REVIEW , $values , "WHERE rev_id  = '".cleanvars($_GET['deleteid'])."'");

	if($sqlDel) {
		sessionMsg("Warning", "Record Successfully Deleted.", "warning");
		header("Location:".moduleName().".php", true, 301);
		exit();
	}
}