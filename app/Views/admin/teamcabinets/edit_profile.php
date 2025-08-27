<style>
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.asterisk{color:red;}
</style>
<?php 
$rep_head = "";
if($user_data[0]->user_type == "affiliate" || $user_data[0]->user_type == "sub-affiliate"){ 
	$rep_head = 'My Affiliation User';
} else {
	$rep_head = 'My Representative';
}
if($user_data[0]->user_type == "sub-affiliate"){	
	$user_type = "Customer";
} else {
	$user_type = $user_data[0]->parent_type;
}	
?>
<div class="content-wrapper">
	<section class="content" style="padding-top:40px;">
	  <div class="row">
		<form id="updateUserForm" method="post" enctype="multipart/form-data">
		
		<section class="col-lg-6 connectedSortable">
						<?php if($user_data[0]->user_type != "representatives"){ 
							if(!empty($user_data[0]->parent_name)){
								$user_rep = $user_data[0]->parent_name." (".$user_type.")";
							} else {
								$user_rep ="";
							}
							?>
						<div class="form-group">
							<label><?php echo $rep_head;?></label>
							<input name="your_rep_sel" id="your_rep_sel" readonly type="text" class="form-control" value="<?php echo ($user_rep) ? $user_rep : 'N/A'; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>
						<?php } ?>

						<div class="form-group">
							<label>User Name</label>
							<input name="update_username" id="update_username" readonly type="text" class="form-control" value="<?php echo @$user_data[0]->username; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>First Name<span class="asterisk"> *</span></label>
							<input name="update_fname" id="update_fname" type="text" value="<?php echo @$user_data[0]->first_name; ?>" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Last Name<span class="asterisk"> *</span></label>
							<input name="update_lname" id="update_lname" type="text" class="form-control" value="<?php echo @$user_data[0]->last_name; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Address<span class="asterisk"> *</span></label>
							<textarea name="update_address" id="update_address" rows="5" class="form-control"><?php echo @$user_data[0]->address; ?></textarea>
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>City<span class="asterisk"> *</span></label>
							<input name="update_city" id="update_city" type="text" class="form-control" value="<?php echo @$user_data[0]->city; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>

						<div class="form-group">
							<label>State<span class="asterisk"> *</span></label>
						   <select id="update_state" name = "update_state" class="form-control">
									<option value="">--Select Your State--</option>
									<?php foreach($states as $states_val){ ?>
									<option value="<?php echo $states_val['state']; ?>" <?php if(@$user_data['0']->state == $states_val['state']){ echo "selected"; } ?>><?php echo $states_val['state']; ?></option>
									<?php } ?>
							</select>
							<div class="err" style="color: red;"></div>
						</div>
						
						<div class="form-group">
							<label>County<span class="asterisk"> *</span></label>
								<div class="county_field">
									<?php if(@$user_data['0']->state == "Florida"){?>
										<select id="update_county" name = "update_county" class="form-control" >
											<?php foreach($counties as $counties_val){ ?>
											<option value="<?php echo $counties_val['counties']; ?>" <?php if(@$user_data['0']->county == $counties_val['counties']){ echo "selected"; } ?>><?php echo $counties_val['counties']; ?></option>
											<?php } ?>
										</select>
									<?php } else { ?>
										<input name="update_county" id="update_county" type="text" class="form-control" value="<?php echo @$user_data['0']->county; ?>"/>
									<?php } ?>
								</div>		
							<span class="err" style="color: red;"></span>
						</div>

						<div class="form-group">
							<label>Country<span class="asterisk"> *</span></label>
							<input name="update_country" id="update_country" type="text" class="form-control" value="<?php echo @$user_data[0]->country; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>

						
						<div class="form-group">
							<label>Zip<span class="asterisk"> *</span></label>
							<input name="update_zip" id="update_zip" type="text" class="form-control" value="<?php echo @$user_data[0]->zipcode; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>

						<div class="form-group">
							<label>Cell Phone<span class="asterisk"> *</span></label>
							<input name="update_cell_phone" id="update_cell_phone" type="text" class="form-control" value="<?php echo @$user_data[0]->cell_phone; ?>" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Email</label>
							<input name="update_email" id="update_email" type="text" readonly class="form-control" value="<?php echo @$user_data[0]->email; ?>"/>
							<span class="err" style="color: red;"></span>
						</div>
					
						  <div class="box box-solid box-info">
							<div class="box-header">
								  <h3 class="box-title">Upload Your Logo<span class="asterisk"> *</span></h3>
							</div>
							<div class="box-body">
								<div class="row">
									<div class="col-lg-12">

										<div class="form-group">

										 <!-- <label>Upload Your Logo:</label> -->
										  <?php
										  	$user_image = @$user_data[0]->image;

										  	if($user_image)
										  	{
										  		?><br /><img src="<?php echo site_url(); ?>/assets/user_img/<?php echo $user_image; ?>" style="width:250px; height:250px; border: 1px dashed #ccc; padding: 10px;" /><br /><br /><?php
										  	}
										  ?>

										  <input type="file" class="form-control" id="user_logo" name="user_logo" value="<?php echo @$user_data[0]->image; ?>" accept=".jpg, .jpeg, .png, .gif"/>
										  <span class="err" style="color: red;"></span>
										  <!-- <br />Image Dimention: 100 x 150 -->


										</div>

									</div>

								</div>

								<br />
						


					</div>
				<!-- 
				<div class="form-group" style="display: inline-block;width: 100%;">
					<button type="submit" id="update_btn_submit"  class="btn btn-primary">Save</button>
				</div> -->
			
			
		  </div>
	
				<div class="form-group" style="display: inline-block;width: 100%;">
					<button type="submit" id="update_btn_submit"  class="btn btn-primary">Save</button>
				</div>
		</section>
		</form>
	  </div>
	</section>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>

		$(document).on('change', 'select#update_state', function() {
			var state = $(this).children("option:selected").val();
			var url = "<?php echo base_url(); ?>admin/getUserCounties";
			var type = "update";
			$.ajax(
			{
				url: url,
				data :{state:state,type:type},
				method : "POST",
				success: function(result)
				{	
						$('.county_field').html(result);
						$('.county_div').css('display','block');
				}
			});
		});

        $("#updateUserForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#update_btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/update_edit_profile";
                var redirect_url = "<?php echo base_url(); ?>admin/edit_profile";
                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    $("#update_btn_submit").html('Save').removeAttr('disabled');
                    if(data=="success"){
                        //window.location.href=redirect_url;
                        alert('Your profile details are updated successfully.');
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>