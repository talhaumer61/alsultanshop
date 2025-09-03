<?php 
$query = $dblms->querylms('SELECT o.*, u.user_fullname, u.user_id
							FROM '.ORDER.' o
							LEFT JOIN '.USER.' u ON u.user_id = o.id_user AND u.user_status = 1 AND u.is_deleted = 0
							WHERE o.is_deleted	= 0
							AND o.order_id		= "'.LMS_EDIT_ID.'"
						');
$row = mysqli_fetch_array($query);

if($row){
	$sqlOrderItem = $dblms->querylms('SELECT oi.*, p.pdt_title, p.pdt_photo
										FROM '.ORDERITEMS.' oi
										INNER JOIN '.PRODUCT.' p ON p.pdt_id = oi.product_id
										WHERE oi.order_id	= "'.LMS_EDIT_ID.'"
									');
}

echo'
<table class="table table-bordered">
	<thead class="table-light">
		<tr>
			<th colspan="4" class="text-center">Order Detail</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<th>Order No</th>
			<td>'.$row['order_no'].'</td>
			<th>Status</th>
			<td>'.get_status($row['order_status']).'</td>
		</tr>
		<tr>
			<th>Customer</th>';
			if($row['user_id']){
						
				echo'<td>'.$row['user_fullname'].'</td>';

			}else{

				echo'<td>Guest</td>';
			}
			echo'
			<th>Amount</th>
			<td>PKR '.$row['total_amount'].'</td>
		</tr>
	</tbody>
</table>


<table class="table table-bordered">
	<thead class="table-light">
		<tr>
			<th colspan="6" class="text-center">Order Items</th>
		</tr>
	</thead>
	<tbody>';
		if(mysqli_num_rows($sqlOrderItem) > 0){
			echo'
			<tr>
				<th width="40" class="text-center">Sr.</th>
				<th width="50" class="text-center">Photo</th>
				<th>Title</th>
				<th width="100" class="text-center">Quantity</th>
				<th width="100" class="text-center">Unit Price</th>
				<th width="100" class="text-center">Total</th>
			</tr>';
			$sr=0;
			while ($valItem = mysqli_fetch_array($sqlOrderItem)) {
				$sr++;
				echo'
				<tr style="vertical-align: middle;">
					<td class="text-center">'.$sr.'</td>
					<td class="text-center"><img src="uploads/images/products/'.$valItem['pdt_photo'].'" width="40" height="40"></td>
					<td>'.$valItem['pdt_title'].'</td>
					<td class="text-center">'.$valItem['quantity'].'</td>
					<td class="text-center">PKR '.$valItem['price_per_unit'].'</td>
					<td class="text-center bg-primary">PKR '.$valItem['total_price'].'</td>
				</tr>';
			}
			echo'
			<tr style="vertical-align: middle;">
				<td colspan="5" class="text-end bg-primary">Grand Total</td>
				<td class="text-center bg-primary">PKR '.$row['total_amount'].'</td>
			</tr>';
		}
		echo'
	</tbody>
</table>

<table class="table table-bordered">
	<thead class="table-light">
		<tr>
			<th colspan="4" class="text-center">Shipping Detail</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<th>Name</th>
			<td>'.$row['user_fname'].' '.$row['user_lname'].'</td>
			<th>Phone</th>
			<td>'.$row['phone'].'</td>
		</tr>
		<tr>
			<th>Email</th>
			<td>'.$row['user_email'].'</td>
			<th>City</th>
			<td>'.$row['city'].'</td>
		</tr>
		<tr>
			<th>Country</th>
			<td>'.$row['country'].'</td>
			<th>Postal Code</th>
			<td>'.$row['postal_code'].'</td>
		</tr>
		<tr>
			<th>Card No</th>
			<td>'.$row['atm_no'].'</td>
			<th>Card Expiry</th>
			<td>'.date('F Y', strtotime($row['expiry_date'].'-01')).'</td>
		</tr>
		<tr>
			<th>Date</th>
			<td colspan="">'.$row['date_added'].'</td>
			<th>Address</th>
			<td colspan="">'.$row['shiping_address'].'</td>
		</tr>
	</tbody>
</table>';