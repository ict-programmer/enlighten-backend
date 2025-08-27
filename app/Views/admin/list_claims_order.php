<style>
.alert_cls{background-color:#FFFF99 !important;}
</style>
<h2>Claims</h2>

<div class="table-responsive">

	<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
		    <tr>
		        <th>Id</th>
				<th>Representative Name</th>
				<th>Order Id</th>
				<th>Claims Message</th>
				<th>User Name</th>
				<th>Action</th>
		    </tr>

			<?php
				if(!empty($claims_data))
				{	
					foreach($claims_data as $val)
					{
					$row_class= "";
					if($val->is_viewed == 0){
						$row_class= "alert_cls";
					}
			?>					  
				<tr class="<?php echo $row_class; ?>">
					<td><?php echo $val->id; ?></td>
					<td><?php echo getParentDetail($val->claims_order_user_id);?></td> 
					<td><?php echo $val->claims_order_id; ?></td>
					<td><?php echo $val->claims_order_message; ?></td>
					<td>
					<?php
					$db = \Config\Database::connect();	
					$user_name_query = $db->table('user_register')
                                    ->select('username')
                                    ->where('id', $val->claims_order_user_id)
                                    ->get();
					$user_results = $user_name_query->getResultArray();
						if (!empty($user_results)) {
							echo $user_results[0]['username'];
						} 	
					?>
					</td>
					<td><a href="<?php echo base_url(); ?>admin/view_admin_full_claim_details/<?php echo $val->id; ?>">View</a></td>
				</tr>
			<?php } } ?>
		    
		</thead>
	</table>

</div>