
<style type="text/css">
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
<form action="<?php echo base_url(); ?>admin/point_factor_update" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<input type="hidden" name="point_factor_id" value="<?php echo $edit_point_factor_details['0']->id; ?>" />
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Update Point Factor</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Type</label>
							<select name="update_user_type" class="form-control">
								<option value="">Select Type</option>
								<option <?php if($edit_point_factor_details['0']->user_type == "representatives"){ echo "selected"; } ?> value="representatives">Representatives</option>
								<option <?php if($edit_point_factor_details['0']->user_type == "distributors"){ echo "selected"; } ?> value="distributors">Distributors</option>
								<option <?php if($edit_point_factor_details['0']->user_type == "dealers"){ echo "selected"; } ?> value="dealers">Dealers</option>
								<option <?php if($edit_point_factor_details['0']->user_type == "showrooms"){ echo "selected"; } ?> value="showrooms">Showrooms</option>
							</select>
						</div>
						<div class="form-group">
							<label>Percentage %</label>
							<input name="update_point_factor_name" type="number" class="form-control" value="<?php echo $edit_point_factor_details['0']->point_factor_percentage; ?>"/>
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