<?php 
$query = $dblms->querylms('SELECT p.id, p.status, p.type, p.description 
							FROM '.POLICIES.' p
							WHERE p.is_deleted = 0
							ORDER BY p.id DESC
						');
if(mysqli_num_rows($query) > 0) {
	$sr = 0;	
	echo'
	<table class="table mb-0">
		<thead>
			<tr style="vertical-align: middle;">
				<th width="20" class="text-center">Sr.</th>
				<th>Type</th>
				<th width="50" class="text-center">Status</th>
				<th width="120" class="text-center">Actions</th>
			</tr>
		</thead>
		<tbody>';
			while($row = mysqli_fetch_array($query)) {
				$sr++;
				echo'
				<tr style="vertical-align: middle;">
					<td class="text-center">'.$sr.'</td>
					<td>'.get_policies($row['type']).' Policy</td>
					<td class="text-center">'.get_status($row['status']).'</td>
					<td class="text-center">
						<a href="?view=edit&edit_id='.$row['id'].'" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Edit</a>
						<a class="btn btn-danger btn-sm" onclick="confirm_modal(\'?deleteid='.$row['id'].'\');"><i class="fa fa-trash"></i></a>
					</td>
				</tr>';
			}
			echo'
		</tbody>
	</table>';
} else {
	echo'<h5 class="text-danger text-center mb-0">No record found...!</h5>';
}