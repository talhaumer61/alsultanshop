<?php 
$query = $dblms->querylms('SELECT sc.*, c.cat_title 
							FROM '.SUBCATEGORY.' sc
							INNER JOIN '.CATEGORY.' c ON c.cat_id = sc.id_cat AND c.cat_status = 1 AND c.is_deleted = 0
							WHERE sc.is_deleted = 0
							ORDER BY sc.subcat_id DESC
						');
if(mysqli_num_rows($query) > 0){
	$sr = 0;
	echo'
	<table class="table mb-0">
		<thead>
			<tr>
				<th width="40" class="text-center">Sr.</th>
				<th width="50" class="text-center">Photo</th>
				<th>Title</th>
				<th>Category</th>
				<th width="70" class="text-center">Status</th>
				<th width="150" class="text-center">Action</th>
			</tr>
		</thead>
		<tbody>';
			while($row = mysqli_fetch_array($query)){
				$sr++;
				echo'
				<tr style="vertical-align: middle;">
					<td class="text-center">'.$sr.'</td>
					<td class="text-center"><img src="uploads/images/subcategory/'.$row['subcat_photo'].'" width="50" height="50"></td>
					<td>'.$row['subcat_title'].'</td>
					<td>'.$row['cat_title'].'</td>
					<td class="text-center">'.get_status($row['subcat_status']).'</td>
					<td class="text-center">
						<a href="?edit_id='.$row['subcat_id'].'" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Edit</a>
						<a onclick="confirm_modal(\'?deleteid='.$row['subcat_id'].'\');" class="btn btn-sm btn-danger mx-2"><i class="fa fa-trash"></i></a>
					</td>
				</tr>';
			}	
			echo'
		</tbody>
	</table>';
} else {
	echo'<h5 class="text-danger text-center mb-0">No record found...!</h5>';
}
?>