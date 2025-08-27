<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
}

</style>
<form action="<?php echo base_url(); ?>admin/edit_select_documents" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Upload Documents</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Type<span class="asterisk"> *</span></label>
							<select name="edit_select_user_type" class="form-control">
								<option value="">Select Type</option>
								<option <?php if($get_select_document_list['0']->user_type == 'all'){ echo "selected"; } ?> value="all">ALL</option>
								<option <?php if($get_select_document_list['0']->user_type == 'representatives'){ echo "selected"; } ?> value="representatives">Representatives</option>
								<option <?php if($get_select_document_list['0']->user_type == 'distributors'){ echo "selected"; } ?> value="distributors">Distributors</option>
								<option <?php if($get_select_document_list['0']->user_type == 'dealers'){ echo "selected"; } ?> value="dealers">Dealers</option>
								<option <?php if($get_select_document_list['0']->user_type == 'showrooms'){ echo "selected"; } ?> value="showrooms">Showrooms</option>
							</select>
						</div>
						<div class="form-group">
							<label>Select File<span class="asterisk"> *</span></label>
							<input name="edit_manage_document" type="file" class="form-control" />
							<span style="font-weight: bold;"><?php echo $get_select_document_list['0']->document_name; ?></span>
						</div>
						<div class="form-group">
							<input type="hidden" name="old_file_name" value="<?php echo $get_select_document_list['0']->document_name; ?>" />
							<input type="hidden" name="user_id" value="<?php echo service('request')->getUri()->getSegment(3);  ?>" />
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px;">
						</div>
					</div>
				</fieldset>
			</div>
		</div>
	</div>
</form>	