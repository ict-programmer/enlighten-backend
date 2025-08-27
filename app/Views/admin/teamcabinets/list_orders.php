	
  <!-- Right side column. Contains the navbar and content of the page -->
  <div class="content-wrapper">

	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <!-- Main row -->
	  <div class="row">
		<div class="col-xs-12">
			<div class="box">
				<div class="box-header">
				 <h3 class="box-title" style="float:left;">List Order</h3>
				  <a href="<?php echo base_url();?>admin/order_list_csv_download_for_user" style="float:right;" class="btn btn-info">Download All Orders CSV</a>
				</div><!-- /.box-header -->
				<div class="box-body">
				  <table id="example1" class="table table-bordered table-striped">
					<thead>
					  <tr>
						<th>Order ID</th>
						<th>Bill Name</th>
						<th>Ship Name</th>
						<th>Job Name</th>
						<th>Inventory Val</th>
						<th>Order Weight</th>
						<th>Order Amount</th>
						<th>Order Status</th>
						<th>Transaction ID</th>
						<th>Date</th>
						<th>Action</th>
					  </tr>
					</thead>
					<tbody>
					  <?php
							if(!empty($all_orders_list))
							{	
								foreach($all_orders_list as $val)
								{
									$bill_to_name = json_decode($val->bill_to_name);
									$ship_to_name = json_decode($val->ship_to_name);
									$job_name = json_decode($val->job_name);
									$inventory_val = json_decode($val->inventory_val);
									$weight = json_decode($val->cart_product_weight);
					  ?>					  
						  <tr>
							<td><?php echo $val->id; ?></td>
							<td><?php echo ucwords($bill_to_name['0']); ?></td>
							<td><?php echo $ship_to_name['0']; ?></td>
							<td><?php echo $job_name[0]; ?></td>
							<td><?php echo $weight['0']; ?></td>
							<td><?php echo $inventory_val['0']; ?></td>
							<td><?php echo "$".number_format($val->order_amount,2); ?></td>
							<td><?php echo $val->status; ?></td>
							<td><?php echo $val->transaction_pro_id; ?></td>
							<td><?php echo formatted_date($val->created_at); ?></td>
							<td>
								<a href="<?php echo base_url(); ?>admin/view_full_order_details/<?php echo $val->id; ?>">View

</a>
 </td>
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

