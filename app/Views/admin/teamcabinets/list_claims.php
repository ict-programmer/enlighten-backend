
  <!-- Right side column. Contains the navbar and content of the page -->
  <div class="content-wrapper">

	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <!-- Main row -->
	  <div class="row">
		<div class="col-xs-12">
			<div class="box">
				<div class="box-header">
				  <h3 class="box-title">List Claims</h3>
				</div><!-- /.box-header -->
				<div class="box-body">
				  <table id="example1" class="table table-bordered table-striped">
					<thead>
					  <tr>
						<th>Id</th>
						<th>Representative Name</th>
						<th>Order Id</th>
						<th>Claims Message</th>
						<th>Action</th>
					  </tr>
					</thead>
					<tbody>
					  <?php
							if(!empty($claims_data))
							{	
								foreach($claims_data as $val)
								{
					  ?>					  
						  <tr>
							<td><?php echo $val->id; ?></td>
							<td><?php echo ucwords($repName)?></td>
							<td><?php echo $val->claims_order_id; ?></td>
							<td><?php echo $val->claims_order_message; ?></td>
							<td><a href="<?php echo base_url(); ?>admin/view_full_claim_details/<?php echo $val->id; ?>">View</a></td>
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
