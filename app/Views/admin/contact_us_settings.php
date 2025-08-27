<?php
	$meta_title = isset($data['meta_title']) ? $data['meta_title'] : '';
	$meta_keywords = isset($data['meta_keywords']) ? $data['meta_keywords'] : '';
	$meta_description = isset($data['meta_description']) ? $data['meta_description'] : '';
?>
<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
}
</style>
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<div id="alertMsg"></div>
<form  method="post" id="addForm" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3>Contact Us Settings</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Meta Title<span class="asterisk"> *</span></label>
							<input class="form-control" name = "meta_title" id="meta_title" value="<?php echo $meta_title; ?>"/>
							<span class="err" id="meta_title_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Meta Keywords<span class="asterisk"> *</span></label>
							<textarea class="form-control" name = "meta_keywords" id="meta_keywords" ><?php echo $meta_keywords?></textarea>
							<span class="err" id="meta_keywords_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Meta Description<span class="asterisk"> *</span></label>
							<textarea class="form-control" name = "meta_description" id="meta_description"><?php echo $meta_description; ?></textarea>
							<span class="err" id="meta_description_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<input name="btn_submit" name="submit" type="submit" id="btnSave" class="btn btn-info" value="Submit">							
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
var base_url = "<?php echo base_url();?>";

	$("#addForm").on('submit', function(e){
		e.preventDefault();
		$(".err").html('');
		var url = base_url+"manage_settings/contact_us_settings_add";
		var redirect_url = "<?php echo base_url(); ?>manage_settings/contact_us_settings";
		$.ajax({
			type : 'POST',
			url : url ,
			data: new FormData(this),
			contentType: false,             
			processData:false,
			dataType: 'json',       
			success : function(response){                	
				$("#btnSave").html('Save').removeAttr('disabled');
				if(response.status==true){
					$('#alertMsg').html('<div class="alert alert-success" style="color:green">'+response.message+'</div>');
					$("html, body").animate({ scrollTop: 0 }, "slow");
					setTimeout(function(){
						window.location.href = redirect_url;    
					}, 2000);
				}else{
					$.each(response.errors, function(ind, val){
						$("#"+ind+"_err").html(val); 
					});
				}
			}
		});
	});
</script>


