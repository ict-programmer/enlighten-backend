<h2>Dashboard</h2>

<div class="table-responsive">

	<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
		    <tr>
		        <th>ID</th>
				<th>User Type</th>
				<th>User Name</th>
		        <th>First Name</th>
				<th>Email</th>
				<th>Point Factor</th>
				<th>Status</th>
				<th>Created On</th>
				<th>Action</th>
		    </tr>

			<?php
			if(!empty($user_data))
			{
				foreach($user_data as $data)
				{
			?>
			<tr>
				<td><?php echo $data->id; ?></td>
				<td><?php echo $data->user_type; ?></td>
				<td><?php echo $data->username; ?></td>
				<td><?php echo $data->first_name; ?></td>
				<td><?php echo $data->email; ?></td>
				<td>
					<?php
						$q1="SELECT * from point_factor where id=".$data->point_factor;
						$query1 =$this->db->query($q1);
						$results = $query1->result_array();
						echo $results['0']['point_factor_percentage'];
					?>
				</td>
				<td><?php echo $data->status; ?></td>
				<td><?php echo $data->create_at_date; ?></td>
				<td><a href="<?php echo base_url(); ?>admin/edit_user_name/<?php echo $data->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/view_full_user_data/<?php echo $data->id; ?>">View</a> || <a href="<?php echo base_url(); ?>admin/approve_user_status/<?php echo $data->id; ?>">APPROVE</a></td>
			</tr>
			<?php } } ?>
		    
		</thead>
	</table>

</div>