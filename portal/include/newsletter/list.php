<?php
$query = $dblms->querylms('SELECT id, email FROM '.NEWSLETTER.'
                            WHERE is_deleted = 0
');
if(mysqli_num_rows($query) > 0){
$sr = 0;
echo '
<table class="table mb-0">
    <thead>
        <tr>
            <th width="40" class="text-center">Sr.</th>
            <th>Email</th>
            <th width="150" class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>';
        while($row = mysqli_fetch_array($query)){
            $sr++;
            echo'
            <tr style="vertical-align: middle;">
                <td class="text-center">'.$sr.'</td>
                <td>'.$row["email"].'</td>
                </td>
                <td class="text-center">
                    <a class="btn btn-sm btn-primary" onclick="showAjaxModalZoom(\'include/newsletter/edit.php?edit_id='.$row['id'].'&email='.$row["email"].'\');"><i class="fa fa-edit"></i> Edit</a>
                    <a onclick="confirm_modal(\'?deleteid='.$row['id'].'\');" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>';
        }	
        echo'								
    </tbody>
</table>';
} else {
    echo'<h5 class="text-danger text-center mb-0">No record found...!</h5>';
}