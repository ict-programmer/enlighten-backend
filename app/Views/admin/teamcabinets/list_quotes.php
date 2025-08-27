
  <!-- Right side column. Contains the navbar and content of the page -->
<style>
.message{color:#155724; font-size: 20px; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}
</style>
  <div class="content-wrapper">

	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <!-- Main row -->
	  <div class="row">
	  	<?php  
	  	$msg = session()->getTempdata('quote_delete_msg'); 
	  	$msg_saved = session()->getTempdata('quote_saved_msg');
		 if($msg){
		  ?>
		<div class="message">
		    <?php echo $msg;?>
		</div>
		<?php } ?>
		<?php if($msg_saved){?>
		<div class="message">
		    <?php echo $msg_saved; ?>
		</div>
		<?php } ?>
		<div class="col-xs-12">
			<div class="box">
				<div class="box-header">
				  <h3 class="box-title">List Order</h3>
				</div><!-- /.box-header -->
				<div class="box-body">
				  <table id="example1" class="table table-bordered table-striped">
					<thead>
					  <tr>
						<th>Id</th>
						<th>Quote Name</th>
						<th>Bill Name</th>
						<th>Ship Name</th>
						<th>Job Name</th>
						<th>Inventory Val</th>
						<th>Date</th>
						<th>Action</th>
					  </tr>
					</thead>
					<tbody>
					  <?php
							if(!empty($all_quote_list))
							{	
								foreach($all_quote_list as $val)
								{
									$bill_to_name = $val['bill_to_name'];
									$ship_to_name = $val['ship_to_name'];
									$inventory_val = $val['inventory_val'];
									$quote_name = $val['quote_name'];
									$job_name = $val['job_name'];
					  ?>					  
						  <tr>
							<td><?php echo $val['id']; ?></td>
							<td><?php echo $quote_name; ?></td>
							<td><?php echo $bill_to_name; ?></td>
							<td><?php echo $ship_to_name; ?></td>
							<td><?php echo $job_name; ?></td>
							<td><?php echo $inventory_val; ?></td>
							<td><?php echo $val['created_at']; ?></td>
							<td><a href="<?php echo base_url(); ?>admin/view_full_quote_details/<?php echo $val['id']; ?>">View</a> || <a onclick="return confirm('Are you sure you want to delete this quote?')" href="<?php echo base_url(); ?>admin/delete_full_quote/<?php echo $val['id']; ?>">Delete</a></td>
						  </tr>
					  <?php } } ?>
					</tbody>
				  </table>
				</div><!-- /.box-body -->
			  </div><!-- /.box -->
		  </div>
	  </div><!-- /.row (main row) -->

	</section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  
</div><!-- ./wrapper -->
