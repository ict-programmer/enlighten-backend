<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
}
.description_title
{
	margin: 0 ! important;
    margin-bottom: 10px ! important;
    color: blue ! important;
}
</style>
<?php
if(!empty($all_user_commission))
{
?>
	<div class="table-responsive">
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>User Name</th>
					<th>Point Factor</th>
					<th>Gross Sales</th>
					<th>Commission Amount</th>
				</tr>

				<?php
					foreach($all_user_commission as $data1)
					{
				?>
				<tr>
					<td><?php echo $data1['user_name']; ?></td>
					<td><?php echo $data1['point_factor']; ?></td>
					<td><?php echo $data1['gross_sales']; ?></td>
					<td><?php echo $data1['commission_amount']; ?></td>
				</tr>
				<?php } ?>
				
			</thead>
		</table>
	</div>
<?php }else{ ?>	
<form action="<?php echo base_url(); ?>admin/get_select_user_type_commissions" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">List User Type</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Type<span class="asterisk"> *</span></label>
							<select name="user_type" class="form-control">
								<option value="">Select Type</option>
								<option value="representatives">Representatives</option>
								<option value="distributors">Distributors</option>
								<option value="dealers">Dealers</option>
								<option value="showrooms">Showrooms</option>
							</select>
						</div>

						<div class="form-group">
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>
<?php } ?>