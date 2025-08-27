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
<form id="update_cabinet_name" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Update Cabinet Section</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Cabinet Section<span class="asterisk"> *</span></label>
							<input name="update_cabinets_name_val" id="update_cabinets_name_val" type="text" class="form-control" value="<?php echo $select_cabinets_data['0']->cabinets_name; ?>"/>
							<span class="err" style="color: red;"></span>						
						</div>
                        <div class="form-group">
                            <label>Cabinet Assemble Cost</label>
                            <input name="update_cabinets_assemble_val" id="update_cabinets_assemble_val" type="text" class="form-control" value="<?php echo ($select_cabinets_data['0']->assemble_price != 0) ? $select_cabinets_data['0']->assemble_price : ''; ?>"/>
                            <span class="err" style="color: red;"></span>                       
                        </div>
						<div class="form-group">
							<input type="hidden" name="edit_id" value="<?php echo $select_cabinets_data['0']->id; ?>" />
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
                var url = "<?php echo base_url(); ?>admin/cabinets_update";
                var red_url = "<?php echo base_url(); ?>admin/list_cabinets_data";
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