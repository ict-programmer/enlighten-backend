<?php  
$msg = session()->getTempdata('payment_msg'); 
 if($msg){
  ?>
<div class="message_success">
    <?php echo $msg;?>
</div>
<?php } ?>
<div class="table-responsive">
	<div>
			<a href="<?php echo site_url('admin/payment_getway_save');?>" class="btn btn-info" style="float: right;margin: 20px 0px;">Add Payment Gateway</a>
		</div>
	<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
			<tr>
				<th>Payment Gatway Api</th>
				<th>Payment Gatway Login Id</th>
				<th>Payment Gatway Transaction Key</th>
				<th>Action</th>
			</tr>
			<?php
				if(!empty($payment_details))
				{
					foreach($payment_details as $val)
					{
			?>
			<tr>
				<td><?php echo $val->api_url; ?></td>
				<td><?php echo $val->api_login_id; ?></td>
				<td><?php echo $val->api_transaction_key; ?></td>
				<td><a href="<?php echo base_url(); ?>admin/edit_payment_details/<?php echo $val->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/delete_payment_details/<?php echo $val->id; ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a></td>
			</tr>
			<?php } } ?>
		</thead>
	</table>
</div>