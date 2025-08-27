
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
<form action="<?php echo base_url(); ?>admin/payment_gatway_info_update" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Edit Payment Gatway Api Details</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Payment Gatway Api<span class="asterisk"> *</span></label>
							<input name="update_payment_gatway_api" type="text" class="form-control" value="<?php echo $edit_payment_details['0']->api_url; ?>"/>
						</div>
						<div class="form-group">
							<label>Payment Gatway Login Id<span class="asterisk"> *</span></label>
							<input name="update_payment_gatway_login_id" type="text" class="form-control" value="<?php echo $edit_payment_details['0']->api_login_id; ?>"/>
						</div>
						<div class="form-group">
							<label>Payment Gatway Transaction Key<span class="asterisk"> *</span></label>
							<input name="update_payment_gatway_transaction_key" type="text" class="form-control" value="<?php echo $edit_payment_details['0']->api_transaction_key; ?>"/>
						</div>
						<div class="form-group">
							<input type="hidden" name="edit_id" value="<?php echo $edit_payment_details['0']->id; ?>" />
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>