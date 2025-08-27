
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
<form action="<?php echo base_url(); ?>admin/point_factor_insert" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Point Factor</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Type</label>
							<select name="user_type" class="form-control">
								<option value="">Select Type</option>
								<option value="representatives">Representatives</option>
								<option value="distributors">Distributors</option>
								<option value="dealers">Dealers</option>
								<option value="showrooms">Showrooms</option>
							</select>
						</div>
						<div class="form-group">
							<?php /* <label>Percentage %</label>*/?>
							<label>Point Factor</label>
							<input name="point_factor_percentage" type="number" class="form-control" />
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