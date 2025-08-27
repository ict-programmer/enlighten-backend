
<style type="text/css">
.container form 
{
    max-width: 100% ! important;
}
.message{
	color:green;
	font-size: 20px;
}
.error{
	color:red;
	font-size: 20px;
}
</style>
<?php 
$msg = session()->getTempdata('site_config');

if($msg){
?>
<div class="message">
	<?php echo $msg; ?>
</div>
<?php } ?>
<div class="error">
	<?= service('validation')->getErrors() ?>
</div>
<form action="<?php echo base_url(); ?>admin/update_site_config" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<!-- <h3 class="description_title">Site Configuration</h3> -->
				<fieldset class="scheduler-border">
					<div class="control-group">

						<?php

							foreach($fields_data as $_data)
							{
								if($_data->field_label == "Sales Tax (percentage)"){
								?>
									<div class="form-group">
										<!-- <label><?php //echo $_data->field_label; ?></label> -->
										<label>Enter Shipping Rate(%)</label>
										<input name="<?php echo $_data->option_key; ?>" type="text" class="form-control" value="<?php echo $_data->option_value; ?>" />
										
									</div>
									
								<?php
							    }
							}
						?>
						
						
						
						<div class="form-group">
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>
<script>
//$('.message').fadeOut(5000);
$('.error').fadeOut(10000);
</script>