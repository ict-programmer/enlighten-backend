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
				<h3 class="description_title">Add Catalog</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Catalog Name<span class="asterisk"> *</span></label>
							<input name="catalogues_name_val" id="catalogues_name_val" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
                        <div class="form-group">
                            <label>Catalog Image<span class="asterisk"> *</span></label>
                            <input type="file" class="form-control" id="catalogue_image" name="catalogue_image" accept="image/jpg,image/jpeg,image/png"/>
                            <span class="err" style="color: red;"></span> 
                        </div>
                        <div class="form-group">
                            <label>Catalog PDF</label>
                            <input type="file" class="form-control" id="catalogue_pdf" name="catalogue_pdf" accept="application/pdf"/>
                            <span class="err" style="color: red;"></span> 
                        </div>
						<div class="form-group">
						    <label>Stock Check</label><br>
							<input name="is_stock_check" id="is_stock_check" type="checkbox" class="is_stock_check" />
							<label>Is Stock Check?</label>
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
                var url = "<?php echo base_url(); ?>admin/catalogues_insert";
                var red_url = "<?php echo base_url(); ?>admin/list_cabinets_catalogues"; 
                $.ajax({
                type : 'POST',
                url : url ,
                data: new FormData(this), 
                contentType: false,             
                processData:false,
                dataType: 'json',
                success : function(data){
                    $("#btnCabinet").html('Save').removeAttr('disabled');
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