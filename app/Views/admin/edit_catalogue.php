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
<?php 
$checked = ($catalogue_data['is_stock_check'] == 1) ? "checked" : "";
?>
<form id="cabinets_form" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Edit Catalog</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Catalog Name<span class="asterisk"> *</span></label>
                            <input name="update_catalogues_name_val" id="update_catalogues_name_val" value="<?php echo $catalogue_data['name']; ?>" type="text" class="form-control" />
                            <span class="err" style="color: red;"></span>
                        </div>
						<input name="update_catalogues_id" id="update_catalogues_id" value="<?php echo $catalogue_data['id']; ?>" type="hidden" class="form-control" />

                        <div class="form-group">
                            <label>Catalog Image<span class="asterisk"> *</span></label>
                            <input type="file" class="form-control" id="update_catalogue_image" value="<?php echo $catalogue_data['image']; ?>" name="update_catalogue_image" accept="image/jpg,image/jpeg,image/png"/>
                            <span class="err" style="color: red;"></span> 
                        </div>
                        <?php
                            if($catalogue_data['image']){
                        ?>
                                <img src="<?php echo base_url()."/assets/admin/catalogue_img/".$catalogue_data['image']; ?>" height ="500px" width="500px" />
                        <?php
                            }
                        ?>
                        <input type="hidden" class="form-control" id="old_catalogue_image" value="<?php echo $catalogue_data['image']; ?>" name="old_catalogue_image" />
                        <input name="old_update_catalogues_name_val" id="old_update_catalogues_name_val" value="<?php echo $catalogue_data['name']; ?>" type="hidden" class="form-control" />
                        <div class="form-group">
                            <label>Catalog PDF</label>
                            <input type="file" class="form-control" id="update_catalogue_pdf" value="<?php echo $catalogue_data['cata_pdf']; ?>" name="update_catalogue_pdf" accept="application/pdf"/>
                            <span class="err" style="color: red;"></span> 
                        </div>
                        <div class="pdf_name" style="margin-top:-8px !important;">
                            <?php echo $catalogue_data['cata_pdf']; ?>
                        </div> 
                        <input type="hidden" class="form-control" id="old_catalogue_pdf" value="<?php echo $catalogue_data['cata_pdf']; ?>" name="old_catalogue_pdf" />
						<div class="form-group">
						    <label>Stock Check</label><br>
							<input name="is_stock_check" id="is_stock_check" <?php echo $checked; ?> type="checkbox" class="is_stock_check" />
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
                var url = "<?php echo base_url(); ?>admin/catalogues_update";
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