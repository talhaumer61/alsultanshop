<?php
$query = $dblms->querylms('SELECT rev_id, rev_name, rev_description, rev_photo, rev_stars
                            FROM '.REVIEW.' 
                            WHERE is_deleted = 0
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
                <th>Discription</th>
                <th width="100" class="text-center">Rating</th>
                <th width="150" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>';
            while($row = mysqli_fetch_array($query)){
                $sr++;
                echo'
                <tr style="vertical-align: middle;">
                    <td class="text-center">'.$sr.'</td>
                    <td class="text-center"><img src="uploads/images/reviews/'.$row["rev_photo"].'" width="50" height="50"></td>
                    <td>'.$row["rev_name"].'</td>
                    <td>'.$row["rev_description"].'</td>
                    <td class="text-center">';
                        $i = 1;
                        for($i=1; $i<= $row['rev_stars']; $i++){
                            echo'<span class="fa fa-star checked" style="color:gold;"></span>';
                        }
                    echo'
                    </td>
                    <td class="text-center">
                        <a href="?view=edit&edit_id='.$row['rev_id'].'" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Edit</a>
                        <a onclick="confirm_modal(\'?deleteid='.$row['rev_id'].'\');" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>';
            }	
            echo'								
        </tbody>
    </table>';
} else {
    echo'<h5 class="text-danger text-center mb-0">No record found...!</h5>';
}