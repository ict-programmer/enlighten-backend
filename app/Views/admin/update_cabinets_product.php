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
$id = service('request')->getPost('id'); 
/*print_r($id);
die('hii');*/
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
<div class="cab_msg">
   
</div>
<form method="post" id="update_cabinet_form" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Edit Cabinets Product</h3>
				
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="door_catalogue_update">
							<div class="form-group">
								<label>Select Catalog<span class="asterisk"> *</span></label>
								<select class="form-control update_select_catalogue" name="update_select_catalogue" id="update_select_catalogue">
									<option value="">Select</option>
									<?php
										foreach ($catalogues as $value) 
										{
									?>
										<option <?php if($edit_cabinets_product_val['0']->catalogue == $value['id']){ echo "selected"; } ?> value="<?php echo $value['id'];  ?>"><?php echo $value['name'];  ?></option>
									<?php } ?>
								</select>
								<span class="err" style="color: red;"></span>
							</div>
						</div>
						<div class="form-group">
							<label>Select Cabinet Section<span class="asterisk"> *</span></label>
							<select class="form-control" name="update_select_cabinet_val" id="update_select_cabinet_val">
								<option value="">Select</option>
								<?php
 									$sql = "SELECT * FROM cabinets_name";
									$query = $db->query($sql);
									$results = $query->getResultArray();

									foreach ($results as $value) 
									{

								?>
									<option <?php if($edit_cabinets_product_val['0']->cabinets_name == $value['id']){ echo "selected"; } ?> value="<?php echo $value['id'];  ?>"><?php echo $value['cabinets_name'];  ?></option>
								<?php } ?>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="door_color_no_req_1">
							<div class="form-group">
								<label>Select Cabinet Color<span class="asterisk"> *</span></label>
								<select class="form-control update_select_cabinet_color" name="update_select_cabinet_color" id="update_select_cabinet_color">
									<option value="<?php echo $edit_cabinets_product_val['0']->cabinet_color; ?>"><?php echo $edit_cabinets_product_val['0']->cabinet_color; ?></option>
								</select>
								<span class="err" style="color: red;"></span>
							</div>
						</div>	
						<input name="old_cabinet_color" id="old_cabinet_color" type="hidden" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->cabinet_color; ?>"/>
						<div class="form-group">
							<label>Cabinet Label<span class="asterisk"> *</span></label>
							<input name="update_cabinets_product_label" id="update_cabinets_product_label" type="text" class="form-control" value="<?php echo htmlentities($edit_cabinets_product_val['0']->label,ENT_QUOTES); ?>"/>
							<span class="err" style="color: red;"></span>
						</div>
						<input name="old_cabinet_label" id="old_cabinet_label" type="hidden" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->label; ?>"/>
						<div class="door_color_no_req_2">
							<div class="form-group">
								<label>SKU<span class="asterisk"> *</span></label>
								<input name="update_cabinets_product_sku" id="update_cabinets_product_sku" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->sku; ?>"/>
								<input type ="hidden" name ="old_sku" value ="<?php echo $edit_cabinets_product_val['0']->sku; ?>"
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Weight<span class="asterisk"> *</span></label>
								<input name="update_cabinets_product_weight" id="update_cabinets_product_weight"  type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->weight; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Cost<span class="asterisk"> *</span></label>
								<input name="update_cabinets_product_cost" id="update_cabinets_product_cost" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->cost; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Assemble Cost</label>
								<input name="update_assemble_cost" id="update_assemble_cost" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->assemble_cost; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Quantity<span class="asterisk"> *</span></label>
								<input name="update_cabinets_product_quantity" id="update_cabinets_product_quantity" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->quantity; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Details<span class="asterisk"> *</span></label>
								<textarea name="update_cabinets_product_description" id="update_cabinets_product_description" class="form-control"><?php echo $edit_cabinets_product_val['0']->description; ?></textarea>
								<span class="err" style="color: red;"></span>
							</div>
						</div>	

						<!-- <hr />

						<h2 class="description_title" style="font-size: 20px;">Dimensions</h2> -->
						<div class="form-group">
							<label>Select Manufacture Date<!-- <span class="asterisk"> *</span> --></label>
						 <input type="text" class="datepicker" id="datepicker" name="datepicker" value="<?php if ($edit_cabinets_product_val['0']->cabinets_name == 25){ echo ""; }else{ echo $edit_cabinets_product_val['0']->manufacture_date; }?>">
						 <!-- <span class="err" style="color: red;"></span> -->
						</div>

						<div class="form-group">
							<label>Schematic Image<!-- <span class="asterisk"> *</span> --></label>
							<input type="file" class="form-control" id="update_cabinet_image" value="<?php echo $edit_cabinets_product_val['0']->image; ?>" name="update_cabinet_image" accept="image/jpg,image/jpeg,image/png"/>
							<!-- <span class="err" style="color: red;"></span> -->
							<?php
								$image = @$edit_cabinets_product_val['0']->image;

								if($image != "no_image.jpg")
								{
									?><br /><img src="<?php echo base_url(); ?>assets/admin/cabinet_img/<?php echo $edit_cabinets_product_val['0']->image; ?>" width="80%"><?php 
								}
							?>
						</div>

						<?php

							for($i=1 ; $i <= 0 ; $i++)
							{
								$_label = @$edit_cabinets_product_val['0']->{'label_'.$i};

								$_value = @$edit_cabinets_product_val['0']->{'value_'.$i};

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
											<input type="text" name="dimensions_value[]" class="form-control" value="<?php echo $_value; ?>" />
										</div>
									</div>
									
								<?php
							}
						?>
						
						<div class="form-group">
							<input type="hidden" name="edit_id" value="<?php echo $edit_cabinets_product_val['0']->id; ?>" />
							<input type="hidden" name="cabinet_img_name" value="<?php echo $edit_cabinets_product_val['0']->image; ?>" />
							<input name="btn_submit" id="btn_sub" type="submit" class="btn btn-info" value="Submit" style="margin: 15px;">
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

        var selectedCatalogue = $("#update_select_catalogue option:selected").val();
  	  	var url = "<?php echo base_url(); ?>admin/get_door_colors";
      	$.ajax({
             url:url, 
             type:'POST',
             dataType:'json',
             data:{catalouge:selectedCatalogue}, 
             success: function (data) { 
             		//$('.update_select_cabinet_color').empty()
                    $.each(data,function(id,value){
                        var catalouge_label = value.label;
                        var catalouge_id = value.id; 
                       $('.update_select_cabinet_color').append('<option value="'+catalouge_label+'">'+catalouge_label+'</option>');
                    });
             },
             error:
                function (data) {
                    //display any unhandled error
             }
       });

    });

    $("select.update_select_catalogue").change(function(){
      var selectedCatalogue = $(this).children("option:selected").val();
  	  var url = "<?php echo base_url(); ?>admin/get_door_colors";
      $.ajax({
             url:url, 
             type:'POST',
             dataType:'json',
             data:{catalouge:selectedCatalogue}, 
             success: function (data) { 
             		$('.update_select_cabinet_color').empty()
                    $.each(data,function(id,value){
                        var catalouge_label = value.label;
                        var catalouge_id = value.id; 
                       $('.update_select_cabinet_color').append('<option value="'+catalouge_label+'">'+catalouge_label+'</option>');
                    });
             },
             error:
                function (data) {
                    //display any unhandled error
             }
       });
  });

        $("#update_cabinet_form").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn_sub").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/cabinets_product_update";
                var redirect_url = "<?php echo base_url(); ?>admin/list_cabinets_product_data";

                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    	alert("success");
                    $("#btn_sub").html('Save').removeAttr('disabled');
                    if(data=="success"){
                    	 window.location.href=redirect_url; 
                        
                    }else if(data=="Exists"){
                        alert("Selected color and SKU is already exist.");
                        window.location.reload();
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