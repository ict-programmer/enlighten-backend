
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
<form id="addBulltinform" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Bulletin</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select User Send Option<span class="asterisk"> *</span></label>
							<select name="select_user_send_option" id="select_user_send_option" class="select_user_send_option form-control">
								<option value="">Select</option>
								<option value="every_one">Every One</option>
								<option value="specific_user">Specific User</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group custom_user_type_select_div_cls" style="display:none;">
							<label>Select User Type<span class="asterisk"> *</span></label>
							<select name="select_user_type" id="select_user_type" class="select_user_type form-control">
								<option value="">Select</option>
								<option value="representatives">Representatives</option>
								<option value="distributors">Distributors</option>
								<option value="dealers">Dealers</option>
								<option value="showrooms">Showrooms</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Title<span class="asterisk"> *</span></label>
							<input name="bulletin_title" id="bulletin_title" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Description<span class="asterisk"> *</span></label>
							<textarea name="bulletin_description" id="bulletin_description" class="form-control"></textarea>
							<span class="err" style="color: red;"></span>
						</div>
						<!-- <div class="form-group">
							<label>Select File Type</label>
							<select name="select_user_file_type" id="select_user_file_type" class="select_user_file_type form-control">
								<option value="">Select</option>
								<option value="image">Image</option>
								<option value="pdf">PDF</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div> -->
						<div class="form-group">
							<label>Select File<span class="asterisk"> *</span></label>
							<input name="bulletin_file" id="bulletin_file" type="file" class="form-control" accept=".jpg,.jpeg,.pdf,.doc,.docx"/>
							<span class="err" style="color: red;"></span>
						</div>
						<div style="color:red;font-size:14px;">
							<?php
								if(isset($_SESSION['bulletin_file_upload_err']))
								{
									echo $_SESSION['bulletin_file_upload_err'];
									unset($_SESSION['bulletin_file_upload_err']);
								}
							?>
						  </div>
						<div class="form-group">
							<input name="btn_submit" id="btnSubmit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        $("#addBulltinform").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btnSubmit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/bulletin_insert";
                var red_url = "<?php echo base_url(); ?>admin/list_bulletin_data";         

                $.ajax({
                type : 'POST',
                url : url ,
                dataType: 'json',
                data: new FormData(this), 
				contentType: false,             
				processData:false,
                success : function(data){console.log(data);
	                $("#btnSubmit").prop('disabled',false);
                	
                    $("#btnSave").html('Save').removeAttr('disabled');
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