<?php 
$query = $dblms->querylms('SELECT o.*, u.user_fullname, o.user_email, u.user_id
							FROM '.ORDER.' o
							LEFT JOIN '.USER.' u ON u.user_id = o.id_user AND u.user_status = 1 AND u.is_deleted = 0
							WHERE o.is_deleted = 0
							ORDER BY o.order_id DESC
						');


if(mysqli_num_rows($query) > 0) {
	echo'
	<table class="table mb-0">
		<thead>
			<tr>
				<th>Sr.</th>
				<th>Order No</th>
				<th>User Name</th>
				<th>Email</th>
				<th>Shipment Address</th>
				<th>Total Amount</th>
				<th width="150" class="text-center">Actions</th>
			</tr>
		</thead>
		<tbody>';
			$sr = 0;
			while($row = mysqli_fetch_array($query)) {
				$sr++;				
				echo'
				<tr>
					<td>'.$sr.'</td>
					<td>'.$row['order_no'].'</td>
					<td>'.($row['user_id'] ? $row['user_fullname'] : 'Guest').'</td>
					<td>'.$row['user_email'].'</td>
					<td>'.$row['shiping_address'].'</td>
					<td>PKR '.$row['total_amount'].'</td>
					<td class="text-center">
						<a href="?view=detail&edit_id='.$row['order_id'].'" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Detail</a>
						<a onclick="confirm_modal(\'?deleteid='.$row['order_id'].'\');" class="btn btn-sm btn-danger mx-2"><i class="fa fa-trash"></i></a>
					</td>
				</tr>';
			}
			echo'
		</tbody>
	</table>';
} else {
	echo'<h5 class="text-danger text-center mb-0">No record found...!</h5>';
}