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
.dimensions_options
{
	border: 2px dashed #ccc; 
	margin-bottom: 20px; 
	padding: 10px; 
}
</style>

<?php
	$db = \Config\Database::connect();
	$dimensionsOptions = array();

	$dimensionsOptions[] = 'Cabinet Dimension';
	$dimensionsOptions[] = 'Door Dimension';
	$dimensionsOptions[] = 'Drawer Front';
	$dimensionsOptions[] = 'Door Opening';
	$dimensionsOptions[] = 'Drawer Box';
	$dimensionsOptions[] = 'Top Drawer Front';
	$dimensionsOptions[] = 'Top Drawer Box';
	$dimensionsOptions[] = 'Bottom Drawer Front';
	$dimensionsOptions[] = 'Bottom Drawer Box';

?>
<div id="alertMsg"></div>
<form  method="post" id="addForm" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Cabinets Product</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="door_catalogue">
							<div class="form-group">
								<label>Select Catalog<span class="asterisk"> *</span></label>
								<select class="form-control select_catalogue" name="select_catalogue" id="select_catalogue">
									<option value="">--Select--</option>
									<?php
										foreach ($catalogues as $value) 
										{
									?>
										<option value="<?php echo $value['id'];  ?>"><?php echo $value['name'];  ?></option>
									<?php } ?>
								</select>
								<span class="err" style="color: red;"></span>
							</div>
						</div>
						<div class="form-group">
							<label>Select Cabinet Section<span class="asterisk"> *</span></label>
							<select class="form-control " name="select_cabinet_val" id="select_cabinet_val">
								<option value="">--Select--</option>
								<?php
									$q1 = "SELECT * FROM cabinets_name";
									$query1 = $db->query($q1);
									$results = $query1->getResultArray();

									foreach ($results as $value) 
									{
								?>
									<option value="<?php echo $value['id'];  ?>"><?php echo $value['cabinets_name'];  ?></option>
								<?php } ?>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="door_color_no_req_1">
							<div class="form-group">
								<label>Select Cabinet Color<span class="asterisk"> *</span></label>
								<select class="form-control cabinets_color" name="select_cabinet_color" id="select_cabinet_color">
									<option value="">--Select--</option>
								<!-- 	<?php
										//foreach ($door_colors as $colors) 
										{
									?>
										<option value="<?php //echo $colors['label'];  ?>"><?php //echo $colors['label'];  ?></option>
									<?php } ?> -->
								</select>
								<span class="err" style="color: red;"></span>
							</div>
						</div>
						<div class="form-group">
							<label>Cabinet Label<span class="asterisk"> *</span></label>
							<input name="cabinets_product_label" id="cabinets_product_label" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						<div class="door_color_no_req_2">	
							<div class="form-group">
								<label>SKU<span class="asterisk"> *</span></label>
								<input name="cabinets_product_sku" id="cabinets_product_sku" type="text" class="form-control" />
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Weight<span class="asterisk"> *</span></label>
								<input name="cabinets_product_weight" id="cabinets_product_weight" type="text" class="form-control" />
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Cost<span class="asterisk"> *</span></label>
								<input name="cabinets_product_cost" id="cabinets_product_cost" type="text" class="form-control" />
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Assemble Cost</label>
								<input name="cabinets_product_assemble_cost" id="cabinets_product_assemble_cost" type="text" class="form-control" />
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Quantity<span class="asterisk"> *</span></label>
								<input name="cabinets_quantity" id="cabinets_quantity" type="text" class="form-control" />
								<span class="err" style="color: red;"></span>
							</div>

							<div class="form-group">
								<label>Details<span class="asterisk"> *</span></label>
								<textarea name="cabinets_product_description" id="cabinets_product_description" class="form-control"></textarea>
								<span class="err" style="color: red;"></span>
							</div>
						</div>	



						<!-- <hr />

						<h2 class="description_title" style="font-size: 20px;">Dimensions</h2> -->	

						<div class="form-group">
							<label>Schematic Image<!-- <span class="asterisk"> *</span> --></label>
							<input type="file" class="form-control" id="cabinet_image" name="cabinet_image" accept="image/jpg,image/jpeg,image/png"/>
							<!-- <span class="err" style="color: red;"></span> -->
						</div>

						<div class="form-group">
							<label>Select Manufacture Date<!-- <span class="asterisk"> *</span> --></label>
						 <input type="text" class="datepicker" id="datepicker" name="datepicker">
						 <!-- <span class="err" style="color: red;"></span> -->
						</div>

						<?php

							for($i=1 ; $i <= 0 ; $i++)
							{
								$_label = '';

								$_value = '';

								?>
									<div class="dimensions_options">
										<div class="form-group">
											<label>Label <?php echo $i; ?></label>
											<select name="dimensions_label[]" class="form-control">
												<option value=''>- Select -</option>
												<?php
													foreach($dimensionsOptions as $do)
													{
														?><option value="<?php echo $do; ?>" <?php if($_label == $do){ echo ' selected '; } ?>><?php echo $do; ?></option><?php
													}

												?>
											</select>
										</div>
										<div class="form-group">
											<label>Value <?php echo $i; ?></label>
											<input type="text" name="dimensions_value[]" id="dimensions_value" class="form-control" value="<?php echo $_value; ?>" />
											
										</div>
									</div>
									
								<?php
							}
						?>

						<div class="form-group">
							<input name="btn_submit" type="submit" id="btnSave" class="btn btn-info" value="Submit" style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
	$(document).ready(function () {
        var today = new Date();
        today.setDate(today.getDate() - 1);
        $('.datepicker').datepicker({
            format: 'mm-dd-yyyy',
            autoclose:true,
            endDate: "today",
            maxDate: today
        }).on('changeDate', function (ev) {
                $(this).datepicker('hide');
            });


        $('.datepicker').keyup(function () {
            if (this.value.match(/[^0-9]/g)) {
                this.value = this.value.replace(/[^0-9^-]/g, '');
            }
        });
    });

    $("select.select_catalogue").change(function(){
      var selectedCatalogue = $(this).children("option:selected").val();
  	  var url = "<?php echo base_url(); ?>admin/get_door_colors";
      $.ajax({
             url:url,
             type:'POST',
             dataType:'json',
             data:{catalouge:selectedCatalogue},
             success: function (data) { 
             	$('.cabinets_color').empty()
                    $.each(data,function(id,value){
                        var catalouge_label = value.label;
                        var catalouge_id = value.id; 
                       $('.cabinets_color').append('<option value="'+catalouge_label+'">'+catalouge_label+'</option>');
                    });
             },
             error:
                function (data) {
                    //display any unhandled error
             }
       });

    });

        $("#addForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btnSave").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/cabinets_product_insert";
                var redirect_url = "<?php echo base_url(); ?>admin/list_cabinets_product_data";
                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    $("#btnSave").html('Save').removeAttr('disabled');
                    if(data=="success"){
                    	
                    	 window.location.href=redirect_url; 
                        
                    }else if(data=="Exists"){
                        alert("Selected color and SKU is already exist.");
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
