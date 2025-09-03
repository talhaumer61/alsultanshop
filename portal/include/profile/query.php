<?php
if(isset($_POST['profile_edit'])) {

        $query = $dblms->querylms('UPDATE '.USER.' 
                                    SET 
                                        user_fullname     = "'.$_POST['username'].'",
                                        id_modify         = "'.$_SESSION['USER_INFO']['LOGIN_ID'].'",
                                        date_modify       = "'.date('Y-m-d G:i:s').'"
                                        
                                    WHERE user_id = "'.$_SESSION['USER_INFO']['LOGIN_ID'].'"
                                ');
        if($query){
            $_SESSION['USER_INFO']['LOGIN_FULLNAME'] = $_POST['username'];
        }

        // PHOTO
        if (($_FILES['pro_photo'])) {
            
            $path_parts  = pathinfo($_FILES["pro_photo"]['name']);
            $extension   = strtolower($path_parts['extension']);
            echo '1';
            if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
                $img_dir      = 'uploads/images/user/';
                $img_fileName = to_seo_url(cleanvars($_POST['username'])) . '-' .'.' . $extension;
                $originalImage = $img_dir . $img_fileName;
    
                $dataImage = array(
                    'user_photo' => $img_fileName
                );
    
                // Update the user photo in the database
                $sqllmsUpdateCNIC = $dblms->Update(USER, $dataImage, "WHERE user_id = '" . $_SESSION['USER_INFO']['LOGIN_ID'] . "'");
                
                $_SESSION['USER_INFO']['LOGIN_PHOTO'] = $img_fileName;
                unset($sqllmsUpdateCNIC);
    
                // Set file permissions and move the file
                if (move_uploaded_file($_FILES['pro_photo']['tmp_name'], $originalImage)) {
                    chmod($originalImage, 0644);
                } else {
                    sessionMsg("Error", "Failed to upload image.", "danger");
                    header("Location:" . moduleName() . ".php", true, 301);
                    exit();
                }
            }
        }
    
        //REMARKS
        sessionMsg("Success", "Record Successfully Updated.", "info");
        header("Location:" . moduleName() . ".php", true, 301);
        exit();
    }

//Password Change

if(isset($_POST['changepassword'])) {

    $newPassword           = (isset($_POST['newpassword']) ? cleanvars($_POST['newpassword']) : '');
    $confirmnewpassword    = (isset($_POST['confirmnewpassword']) ? cleanvars($_POST['confirmnewpassword']) : '');

    if($newPassword != $confirmnewpassword){
        sessionMsg("Error","Please Enter Same Password","error");
        header("Location:" . moduleName() . ".php", true, 301);
         
    } else {
        $passarray = get_PasswordVerify($newPassword);

        $values = array(                        
                                'user_password' => cleanvars($passarray['hashPassword']),
                                'user_salt'     => cleanvars($passarray['salt']),
                                'id_modify'     => cleanvars($_SESSION['USER_INFO']['LOGIN_ID']),
                                'date_modify'   => date('Y-m-d G:i:s'),
                            );
        $sqllms = $dblms->Update(USER, $values, "WHERE user_id = '".cleanvars($_SESSION['USER_INFO']['LOGIN_ID'])."'");
        sessionMsg("Success","Password Changed Successfully!","success");
        header("Location:" . moduleName() . ".php", true, 301);
    }
}
    

