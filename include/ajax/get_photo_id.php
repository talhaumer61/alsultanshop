<?php
include ('../../dbsetting/vars_config.php');
include ('../../dbsetting/classdbconection.php');
include ('../../functions/functions.php');
include ('footer.php');
$dblms = new dblms();


if(isset($_POST['productId']) && isset($_POST['selectedColorId'])){

    $photoCondition = array(
        'select'        => 'photo, photo_color_id',
        'where'         => array(
                                    'id_pdt'         => $_POST['productId'],
                                    'photo_color_id' => $_POST['selectedColorId'],
                                    'is_deleted'     => 0,
                                    'photo_status'   => 1
                                ),
        'return_type'   => 'all',
    );
    $photos = $dblms->getRows(PHOTO, $photoCondition);
    
    $arrayPhotos     =  [];
 
    $output = '';
    
    if($photos){
        foreach ($photos as $valPhoto) {
            $pdt_photo = ADMIN_URL.'uploads/images/default_product.png';
            $file_url = ADMIN_URL.'uploads/images/products/'.$valPhoto['photo'];
            if(check_file_exists($file_url)){
                $pdt_photo = $file_url;
            }
            
            $arrayPhotos[] = $pdt_photo;
        }


        if(!empty($arrayPhotos)){
            foreach ($arrayPhotos as $arrayPhoto) {
                $output .= '<li><img src="' . $arrayPhoto . '" style="width:100%; margin-top:0px !important;"></li>';
            }                                    
        }
    } else {
        $pdt_photo = ADMIN_URL.'uploads/images/default_product.png';
        $output .= '<li><img src="'.$pdt_photo.'" style="width:100%; margin-top:0px !important;"></li>';
    }
 
    echo '
    <div class="exzoom" id="exzoom">
        <div class="exzoom_img_box">
            <ul class="exzoom_img_ul">' . $output . '</ul>
        </div>
        <div class="exzoom_nav"></div>
    </div>';
}


