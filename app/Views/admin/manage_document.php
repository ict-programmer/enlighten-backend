<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
}
</style>

<form action="<?php echo base_url(); ?>admin/documents_insert" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Upload Documents</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Type<span class="asterisk"> *</span></label>
							<select name="select_user_type" class="form-control" required>
								<option value="">Select Type</option>
								<option value="all">ALL</option>
								<option value="representatives">Representatives</option>
								<option value="distributors">Distributors</option>
								<option value="dealers">Dealers</option>
								<option value="showrooms">Showrooms</option>
							</select>
						</div>
						<div class="form-group">
							<label>Select File<span class="asterisk"> *</span></label>
							<input name="manage_document" type="file" class="form-control" required/>
						</div>
						<div class="form-group">
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px;">
						</div>
					</div>
				</fieldset>
			</div>
		</div>
	</div>
</form>	