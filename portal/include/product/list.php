<?php 
$query = $dblms->querylms('SELECT p.*, c.cat_title, sc.subcat_title
							FROM '.PRODUCT.' p
							INNER JOIN '.CATEGORY.' c ON c.cat_id = p.id_cat AND c.cat_status = 1 AND c.is_deleted = 0
							INNER JOIN '.SUBCATEGORY.' sc ON sc.subcat_id = p.id_subcat AND sc.subcat_status = 1 AND sc.is_deleted = 0
							WHERE p.is_deleted = 0
							ORDER BY p.pdt_id DESC
						');
if(mysqli_num_rows($query) > 0){
	$sr = 0;
	echo '
	<table class="table mb-0">
		<thead>
			<tr>
				<th width="40" class="text-center">Sr.</th>
				
				<th>Title</th>
				<th>Category</th>
				<th>Sub Category</th>
				<th width="100" class="text-center">Status</th>
				<th width="200" class="text-center">Action</th>
			</tr>
		</thead>
		<tbody>';
			while($row = mysqli_fetch_array($query)){
				$sr++;
				echo'
				<tr style="vertical-align: middle;">
					<td class="text-center">'.$sr.'</td>';
					//<td class="text-center"><img src="uploads/images/products/'.$row['pdt_photo'].'" width="50" height="50"></td>
					echo'
					<td>'.$row['pdt_title'].'</td>
					<td>'.$row['cat_title'].'</td>
					<td>'.$row['subcat_title'].'</td>
					<td class="text-center">'.get_status($row['pdt_status']).'</td>
					<td class="text-center">
						<a href="?view=photos&edit_id='.$row['pdt_id'].'" class="btn btn-sm btn-warning"><i class="fa fa-image text-white"></i></a>
						<a href="?view=edit&edit_id='.$row['pdt_id'].'" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Edit</a>
						<a onclick="confirm_modal(\'?deleteid='.$row['pdt_id'].'\');" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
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