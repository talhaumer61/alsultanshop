<?php
$query = $dblms->querylms('SELECT ph.photo, ph.id, ph.photo_status, ph.photo_color_id
                            FROM '.PHOTO.' ph
                            INNER JOIN '.PRODUCT.' p ON p.pdt_id = ph.id_pdt
                            WHERE ph.is_deleted = 0 AND ph.id_pdt = '.LMS_EDIT_ID.'
');
if(mysqli_num_rows($query) > 0){
    $sr = 0;
    echo '
    <table class="table mb-0">
        <thead>
            <tr>
                <th width="40" class="text-center">Sr.</th>
                <th width="50" class="text-center">Photo</th>
                <th>Name</th>
                <th width="100">Color</th>
                <th width="100" class="text-center">Status</th>
                <th width="120" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>';
        while($row = mysqli_fetch_array($query)){
            $color = get_color($row['photo_color_id']);

            $sr++;
            echo'
            <tr style="vertical-align: middle;">
                <td class="text-center">'.$sr.'</td>
                <td class="text-center"><img src="uploads/images/products/'.$row['photo'].'" width="50" height="50"></td>
                <td>'.$row['photo'].'</td>
                <td>'.$color['title'].'</td>
                <td class="text-center">'.get_status($row['photo_status']).'</td>
                <td class="text-center">
                    <a class="btn btn-sm btn-primary" onclick="showAjaxModalZoom(\'include/product/edit_photos.php?edit_id='.LMS_EDIT_ID.'&photo_id='.$row['id'].'&photo_status='.$row['photo_status'].'&photo_name='.$row['photo'].'&photo_color_id='.$row['photo_color_id'].'\');"><i class="fa fa-edit"></i></a>
                    <a onclick="confirm_modal(\'?deleteid_photo='.$row['id'].'&edit_id='.LMS_EDIT_ID.'\');" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>';
        }	
        echo'								
        </tbody>
    </table>';
} else {
	echo'<h5 class="text-danger text-center mb-0">No record found...!</h5>';
}