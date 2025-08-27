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
.field-icon {
  position: absolute; 
  right: 180px; 
  top: 51px; 
  cursor: pointer; 
  margin-right:11px;
}
.message{margin:15px 15px 15px 34px;}
.title{margin:15px 15px 15px 34px;}
</style>
<h2 class="title"><?php echo $title; ?></h2>
<?php  $msg = session()->getTempdata('admin_config_settings'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
<div>
<form id="update_admin_config_settings" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<fieldset class="scheduler-border">
					<div class="control-group">
					<?php if($type=="fuel_charges_ettings"){
						$url ="fuel_charges_settings";
						?>
						<div class="form-group">
							<label>Fuel Charges(%)<span class="asterisk"> *</span></label>
							<input name="fuel_charges" id="fuel_charges" type="number" class="form-control" value="<?php echo $adminConfigValue; ?>"/>
							<span class="err" style="color: red;"></span>						
						</div>
					<?php } else {
						$url ="admin_config_settings";
						?>
						<div class="form-group">
							<label>Paytrace Password<span class="asterisk"> *</span></label>
							 <span  toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"> </span>
							<input name="paytrace_password" id="paytrace_password" type="password" class="form-control" value="<?php echo $adminConfigValue; ?>"/>
							<span class="err" style="color: red;"></span>						
						</div>	
					<?php } ?>
					<input name="setting_type" id="setting_type" type="hidden" class="form-control" value="<?php echo $type; ?>"/>					
						<div class="form-group">
 							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        $("#update_admin_config_settings").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/update_admin_config_settings";
                var red_url = "<?php echo base_url(); ?>admin/<?php echo $url?>"; 
                $.ajax({
                type : 'POST',
                url : url ,
                data : new FormData(this),
                contentType: false,             
				processData:false,
                dataType: 'json',
                success : function(data){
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
		
		$(".toggle-password").click(function() {
		  $(this).toggleClass("fa-eye fa-eye-slash");
		  var x = document.getElementById("paytrace_password");
		  if (x.type === "password") {
			x.type = "text";
		  } else {
			x.type = "password";
		  }
		});

</script>