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
<?php  $msg = session()->getTempdata('credit_card_update'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
<div>
<form id="update_cabinet_name" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<!-- <h3 class="description_title">Credit Card Charges</h3> -->
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Credit Card Charges(%)<span class="asterisk"> *</span></label>
							<input name="credit_card_charges" id="credit_card_charges" type="text" class="form-control" value="<?php echo $credit_data['option_value']; ?>"/>
							<span class="err" style="color: red;"></span>						
						</div>
						<div class="form-group">
							<label>ACH Charges<span class="asterisk"> *</span></label>
							<input name="ach_pay_charges" id="ach_pay_charges" type="text" class="form-control" value="<?php echo $ach_charges['option_value']; ?>"/>
							<span class="err" style="color: red;"></span>						
						</div>
						<div class="form-group">
							<label>Debit Card Charges<span class="asterisk"> *</span></label>
							<input name="debit_card_charges" id="debit_card_charges" type="text" class="form-control" value="<?php echo $debit_data['option_value']; ?>"/>
							<span class="err" style="color: red;"></span>						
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        $("#update_cabinet_name").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/update_credit_card_charges";
                var red_url = "<?php echo base_url(); ?>admin/credit_card_charges";
				//data = $('#cabinets_form').serializeArray(); 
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

</script>