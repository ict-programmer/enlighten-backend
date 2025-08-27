<h2>Point Factor List</h2>

<div class="table-responsive">

	<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
		    <tr>
		        <th>ID</th>
				<th>User Type</th>
				<?php /*<th>Percentage %</th> */?>
				<th>Point Factor</th>
				<th>Action</th>
		    </tr>

			<?php				if(!empty($point_factor_data))				{
				foreach($point_factor_data as $data)
				{
			?>
			<tr>
				<td><?php echo $data->id; ?></td>
				<td><?php echo $data->user_type; ?></td>
				<td><?php echo $data->point_factor_percentage; ?></td>
				<td><a href="<?php echo base_url(); ?>admin/point_factor_edit/<?php echo $data->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/point_factor_delete/<?php echo $data->id; ?>">Delete</a></td>
			</tr>
			<?php } } ?>
		    
		</thead>
	</table>

</div>