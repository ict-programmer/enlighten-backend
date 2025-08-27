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
<form id="cabinets_form" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Cabinet Section</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Cabinet Section<span class="asterisk"> *</span></label>
							<input name="cabinets_name_val" id="cabinets_name_val" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
                        <div class="form-group">
                            <label>Cabinet Assemble Cost</label>
                            <input name="cabinets_assemble_val" id="cabinets_assemble_val" type="text" class="form-control" />
                            <span class="err" style="color: red;"></span>
                        </div>
						<div class="form-group">
							<input name="btn_submit" id="btnCabinet" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        $("#cabinets_form").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btnCabinet").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/cabinets_insert";
                var red_url = "<?php echo base_url(); ?>admin/list_cabinets_data";
				data = $('#cabinets_form').serializeArray(); 
                $.ajax({
                type : 'POST',
                url : url ,
                data : data,
                dataType: 'json',
                success : function(data){
                    $("#btnCabinet").html('Save').removeAttr('disabled');
                    if(data == "success"){
                        window.location.href =red_url;
                    }else{
                        $.each(data.errors, function(ind, val){
                            console.log(ind);
                            console.log(val);
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>