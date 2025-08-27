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
<form id="update_county_tax" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
						   <label>State<span class="asterisk"> *</span></label>
						   <select id="state" name = "state" class="form-control" disabled="true" >
									<!--<option value="">--Select Your State--</option>-->
									<option value="9">Florida</option>
									<?php //foreach($states as $states_val){ ?>
									<!--<option value="<?php //echo $states_val['state']; ?>"><?php //echo $states_val['state']; ?></option>-->
									<?php //} ?>
							</select>
							<div class="err" style="color: red;"></div>
						</div>
						<div class="form-group">
						   <label>County<span class="asterisk"> *</span></label>
						   <select id="county" name = "county" class="form-control" disabled="true">
									<option value="">--Select Your County--</option>
									<?php foreach($counties as $counties_val){ ?>
									<option value="<?php echo $counties_val['id']; ?>" <?php if($county_data['id'] == $counties_val['id']) { echo "selected"; }?>><?php echo $counties_val['counties']; ?></option>
									<?php } ?>
							</select>
							<div class="err" style="color: red;"></div>
						</div>
						<div class="form-group">
							<label>Sales Tax Amount<span class="asterisk"> *</span></label>
							<input name="sales_tax_amount" id="sales_tax_amount" type="text" class="form-control" value="<?php echo $county_data['tax']; ?>"/>
							<span class="err" style="color: red;"></span>						
						</div>
						<input name="county" id="county" type="hidden" class="form-control" value="<?php echo $county_data['id']; ?>"/>
						<input name="state" id="state" type="hidden" class="form-control" value="9"/>
						<div class="form-group">
 							<input name="btn_submit" type="submit" class="btn btn-info" id="btn_submit" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>

		$(document).on('change', 'select#county', function() {
			var county = $(this).children("option:selected").val();
			var url = "<?php echo base_url(); ?>admin/getUserCountiesTax";
			$.ajax(
			{
				url: url,
				data :{county:county},
				method : "POST",
				success: function(result)
				{	
					$('#sales_tax_amount').val(result);
				}
			});
		});
		
        $("#update_county_tax").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn_submit").val('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/updateUserCountiesTax"; 
                var red_url = "<?php echo base_url(); ?>admin/sales_tax_management_admin"; 
                $.ajax({
                type : 'POST',
                url : url ,
                data : new FormData(this),
                contentType: false,             
				processData:false,
                dataType: 'json',
                success : function(data){
                    $("#btn_submit").val('Submit').removeAttr('disabled');
                    if(data == "success"){
						//alert("Your sales tax updated successfully.");
						window.location = red_url;
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>