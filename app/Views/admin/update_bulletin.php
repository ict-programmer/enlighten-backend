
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
<form id="update_bulltin_form" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Bulletin</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Send Option<span class="asterisk"> *</span></label>
							<select name="update_select_user_send_option" id="update_select_user_send_option" class="select_user_send_option form-control">
								<option value="">Select</option>
								<option <?php if($bulletin_data['0']->select_user_send_option == 'every_one'){ echo "Selected"; } ?> value="every_one">Every One</option>
								<option <?php if($bulletin_data['0']->select_user_send_option == 'specific_user'){ echo "Selected"; } ?> value="specific_user">Specific User</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group custom_user_type_select_div_cls" <?php if($bulletin_data['0']->select_user_send_option != 'specific_user'){ ?>style="display:none;"<?php } ?>>
							<label>Select User Type<span class="asterisk"> *</span></label>
							<select name="update_select_user_type" id="update_select_user_type" class="select_user_type form-control">
								<option value="">Select</option>
								<option <?php if($bulletin_data['0']->select_user_type == 'representatives'){ echo "Selected"; } ?> value="representatives">Representatives</option>
								<option <?php if($bulletin_data['0']->select_user_type == 'distributors'){ echo "Selected"; } ?> value="distributors">Distributors</option>
								<option <?php if($bulletin_data['0']->select_user_type == 'dealers'){ echo "Selected"; } ?> value="dealers">Dealers</option>
								<option <?php if($bulletin_data['0']->select_user_type == 'showrooms'){ echo "Selected"; } ?> value="showrooms">Showrooms</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Title<span class="asterisk"> *</span></label>
							<input name="update_bulletin_title" id="update_bulletin_title" type="text" class="form-control" value="<?php echo $bulletin_data['0']->title; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Description<span class="asterisk"> *</span></label>
							<textarea name="update_bulletin_description" id="update_bulletin_description" class="form-control"><?php echo $bulletin_data['0']->description; ?></textarea>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Select File<span class="asterisk"> *</span></label>
							<input name="update_bulletin_file" id="update_bulletin_file"type="file" class="form-control" accept=".jpg,.jpeg,.pdf,.doc,.docx"/>  <?php echo $bulletin_data['0']->file_name; ?>
							<span class="err" style="color: red;"></span>
							<input type="hidden" name="edit_select_file" value="<?php echo $bulletin_data['0']->file_name; ?>"/>
						</div>
						<div style="color:red;font-size:14px;">
							<?php
								$session = session(); 

								if ($session->has('bulletin_file_upload_err')) { 
									echo $session->get('bulletin_file_upload_err'); 
									$session->remove('bulletin_file_upload_err'); 
								}
							?>

						  </div>
						<div class="form-group">
							<input type="hidden" name="edit_id" value="<?php echo $bulletin_data['0']->id; ?>" />
							<input type="hidden" name="update_select_user_file_type" value="<?php echo $bulletin_data['0']->file_type; ?>" />
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        $("#update_bulltin_form").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/bulletin_update";
                var red_url = "<?php echo base_url(); ?>admin/list_bulletin_data";

                $.ajax({
                type : 'POST',
                url : url ,
            /*    data : data,*/
                dataType: 'json',
                data: new FormData(this), 
				contentType: false,             
				processData:false,
                success : function(data){
                	console.log(data);
                    $("#btn_submit").html('Save').removeAttr('disabled');
                    if(data == "success"){
                        window.location.href =red_url;
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>