<style type="text/css">
	.asterisk{color:red;}
	.container form 
	{
    max-width: 100% ! important;
	}
</style>
<?php $user_type =  $edit_user_details['0']->user_type; ?>
<form id="updateUserForm" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<input type="hidden" name="update_user_id" value="<?php echo $edit_user_details['0']->id; ?>" />
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Update User</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<?php if($user_type != "admin"){ ?>
							<div class="form-group">
								<label>User Type<span class="asterisk"> *</span></label>
								<?php if($edit_user_details['0']->status == "approval"){ ?>
									<select name="update_user_type" id="update_user_type" class="form-control user_select_rep_cls" disabled>
										<?php if($user_type == "affiliate" || $user_type == "sub-affiliate"){ ?>
											<option value="<?php echo $edit_user_details['0']->user_type; ?>" selected >Customer</option>
											<?php } else { ?>	
											<option value="">Select Type</option>
											<option <?php if($edit_user_details['0']->user_type == 'representatives'){ echo "selected"; } ?> value="representatives">Representatives</option>
											<option <?php if($edit_user_details['0']->user_type == 'distributors'){ echo "selected"; } ?> value="distributors">Distributors</option>
											<option <?php if($edit_user_details['0']->user_type == 'showrooms'){ echo "selected"; } ?> value="showrooms">Showrooms</option>
											<option <?php if($edit_user_details['0']->user_type == 'dealers'){ echo "selected"; } ?> value="dealers">Dealers</option>
										<?php } ?>	
									</select>
									<?php } else { ?>
									<select name="update_user_type" id="update_user_type" class="form-control user_select_rep_cls">
										<?php if($user_type == "affiliate" || $user_type == "sub-affiliate"){ ?>
											<option value="<?php echo $edit_user_details['0']->user_type; ?>" selected >Customer</option>
											<?php } else { ?>	
											<option value="">Select Type</option>
											<option <?php if($edit_user_details['0']->user_type == 'representatives'){ echo "selected"; } ?> value="representatives">Representatives</option>
											<option <?php if($edit_user_details['0']->user_type == 'distributors'){ echo "selected"; } ?> value="distributors">Distributors</option>
											<option <?php if($edit_user_details['0']->user_type == 'showrooms'){ echo "selected"; } ?> value="showrooms">Showrooms</option>
											<option <?php if($edit_user_details['0']->user_type == 'dealers'){ echo "selected"; } ?> value="dealers">Dealers</option>
										<?php } ?>	
									</select>
								<?php } ?>	
								<span class="err" style="color: red;"></span>
							</div>
							<?php if($user_type != "affiliate" && $user_type != "sub-affiliate"){ ?>
								<div class="sel_your_reps">
									<div class="form-group">
										<label>Select User's Representative</label>
										<select class="form-control" id="user_select_rep" name = "user_select_rep">
											<?php if($edit_user_details['0']->parent_type != "admin" && !empty($edit_user_details['0']->parent_type)){?>
												<option value="<?php echo $edit_user_details['0']->parent_id; ?>" ><?php echo $edit_user_details['0']->parent_name." (".$edit_user_details['0']->parent_type.")"; ?></option>
												<?php } else { ?>
												<option value="">--Select User's Representative--</option>
											<?php } ?>
											<?php foreach($representatives as $rep){ 
												if($edit_user_details['0']->parent_id != $rep->id){
												?>
												<option value="<?php echo $rep->id; ?>"<?php echo set_select('user_select_rep',  $rep->id); ?>><?php echo $rep->username." (".ucfirst($rep->user_type).")"; ?></option>
											<?php } } ?>
										</select>
										<span class="err" style="color: red;"></span>
									</div> 
								</div>
							<?php } } ?>	
							<input name="old_user_type" id="old_user_type" type="hidden" class="form-control" value="<?php echo $edit_user_details['0']->user_type; ?>"/>
							<input name="aff_parent_id" id="aff_parent_id" type="hidden" class="form-control" value="<?php echo $edit_user_details['0']->parent_id; ?>"/>
							<div class="form-group">
								<label>User Name<span class="asterisk"> *</span></label>
								<input name="update_username" id="update_username" type="text" class="form-control" readonly value="<?php echo $edit_user_details['0']->username; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>First Name<span class="asterisk"> *</span></label>
								<input name="update_fname" id="update_fname" type="text" value="<?php echo $edit_user_details['0']->first_name; ?>" class="form-control" />
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Last Name<span class="asterisk"> *</span></label>
								<input name="update_lname" id="update_lname" type="text" class="form-control" value="<?php echo $edit_user_details['0']->last_name; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Address<span class="asterisk"> *</span></label>
								<textarea name="update_address" id="update_address" rows="5" class="form-control"><?php echo $edit_user_details['0']->address; ?></textarea>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>City<span class="asterisk"> *</span></label>
								<input name="update_city" id="update_city" type="text" class="form-control" value="<?php echo $edit_user_details['0']->city; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>State<span class="asterisk"> *</span></label>
								<select id="update_state" name = "update_state" class="form-control">
									<option value="">--Select Your State--</option>
									<?php foreach($states as $states_val){ ?>
										<option value="<?php echo $states_val['state']; ?>" <?php if($edit_user_details['0']->state == $states_val['state']){ echo "selected"; } ?>><?php echo $states_val['state']; ?></option>
									<?php } ?>
								</select>
								<div class="err" style="color: red;"></div>
							</div>
							<div class="form-group">
								<label>County<span class="asterisk"> *</span></label>
								<div class="county_field">
									<?php if($edit_user_details['0']->state == "Florida"){?>
										<select id="update_county" name = "update_county" class="form-control" >
											<?php foreach($counties as $counties_val){ ?>
												<option value="<?php echo $counties_val['counties']; ?>" <?php if($edit_user_details['0']->county == $counties_val['counties']){ echo "selected"; } ?>><?php echo $counties_val['counties']; ?></option>
											<?php } ?>
										</select>
										<?php } else { ?>
										<input name="update_county" id="update_county" type="text" class="form-control" value="<?php echo $edit_user_details['0']->county; ?>"/>
									<?php } ?>
								</div>		
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Country<span class="asterisk"> *</span></label>
								<input name="update_country" id="update_country" type="text" class="form-control" value="<?php echo $edit_user_details['0']->country; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Zip<span class="asterisk"> *</span></label>
								<input name="update_zip" id="update_zip" type="text" class="form-control" value="<?php echo $edit_user_details['0']->zipcode; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Cell Phone<span class="asterisk"> *</span></label>
								<input name="update_cell_phone" id="update_cell_phone" type="text" class="form-control" value="<?php echo $edit_user_details['0']->cell_phone; ?>" />
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Email<span class="asterisk"> *</span></label>
								<input name="update_email" id="update_email" type="text" class="form-control" value="<?php echo $edit_user_details['0']->email; ?>"/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Password<span class="asterisk"> *</span></label>
								<input name="update_pwd" id="update_pwd" type="password" class="form-control" placeholder= "••••••••••••••••••" value=""/>
								<span class="err" style="color: red;"></span>
							</div>
							<div class="form-group">
								<label>Tax Exemption</label><br>
							  	<input type="checkbox" id="checkbox_user_tax" <?php echo ($edit_user_details['0']->is_taxable_user == 1) ? "checked" : " "; ?> name="checkbox_user_tax" value="<?php echo $edit_user_details['0']->is_taxable_user; ?>">
  							  	<label>Is Exempted?</label> 
							</div>
							<div class="form-group">
								<label>Catalog Visibility To User</label><br>

	<?php 
		$saved_catalogs = json_decode($edit_user_details['0']->catalog_visibility, true) ?? [];
		foreach($catalogues_data as $key => $value){
		?>
		<input type="checkbox" data-type="<?php echo $value['name'] ?>" <?php echo (is_array($saved_catalogs) && in_array($value['id'], $saved_catalogs)) ? "checked" : ""; ?> name="checkbox_catalog[]" value="<?php echo $value['id']; ?>">
		<label ><?php echo $value['name']; ?></label>
	<?php } ?>  

				</div>






<?php if($user_type != "admin"){ ?>
    <div class="form-group">
        <label style="color: green;">Doors Point Factor</label><br>
        <?php 
        // Map catalog IDs to names for easy lookup and filter only allowed ones
        // $allowed_catalog_names = array_filter(array_map(function($catalog) use ($saved_catalogs) {
        //     return in_array($catalog['id'], $saved_catalogs) ? $catalog['name'] : null;
        // }, $catalogues_data));

        foreach($doorImage as $catalogKey => $cabinets) { 
            // Get the catalog name by replacing underscores with spaces
            $catalogName = str_replace('_', ' ', $catalogKey);

            // Skip if the catalog is not in the allowed list
            // if (!in_array($catalogName, $allowed_catalog_names)) {
            //     continue;
            // }

            // Assign a unique class based on catalog ID for easy toggling
            $catalogClass = 'catalog_' . str_replace(' ', '_', $catalogName);

            foreach($cabinets as $door) {
                $doorLabel = $door['label']; 
                $doorName  = str_replace(' ', '_', $doorLabel);
                $catalogKeyUnderscore = str_replace(' ', '_', $catalogName);

                // Retrieve the point factor for this door from the database (adjust logic as needed)
                // $result = search($decode_data[$catalogKeyUnderscore], $doorName);

                // If the result is null, it means there is no point factor yet, and we need to allow input
                // $pointFactor = ($result !== null) ? $result : ''; // Empty field if no result
				$pointFactor = $decode_data[$catalogKeyUnderscore][$doorName] ?? '';
                ?>
                <!-- Display catalog and door colors -->
                <div class="<?php echo $catalogClass; ?>" style="display: none;"> 
                    <br>
                    <label><?php echo $doorLabel . " (" . $catalogName . ")"; ?></label>
                    <input 
                        name="<?php echo $catalogKeyUnderscore . "_" . $doorName; ?>" 
                        id="door_<?php echo $door['id']; ?>" 
                        type="text" 
                        class="form-control" 
                        value="<?php echo $pointFactor; ?>" 
						placeholder="Enter Point Factor"
                    />
                    <span class="err" style="color: red;"></span><br>
                </div>
                <?php 
            } //end doors loop
        } //end doorImage loop 
        }
        ?>
    </div>

<?php ?>


							






							<?php if($user_type != "admin"){ ?>
								<div class="form-group">
									<label>Business Name</label>
									<input name="update_business_name" id="update_business_name" type="text" class="form-control" value="<?php echo $edit_user_details['0']->business_name; ?>"/>
									<!-- <span class="err" style="color: red;"></span> -->
								</div>
							<?php } ?>
							<!-- <div class="form-group">
								<label>Website URL<span class="asterisk"> *</span></label>
								<input name="update_website_url" id="update_website_url" type="text" class="form-control" value="<?php //echo $edit_user_details['0']->website_url; ?>"/>
								<span class="err" style="color: red;"></span>
							</div> -->
							<!-- <div class="form-group">
								<label>User Point Factor<span class="asterisk"> *</span></label>
								<?php /* ?><select name="update_point_factor" class="form-control">
									<option value="">Select Point Factor</option>
									<?php
									$q1="SELECT * from point_factor";
									$query1 =$this->db->query($q1);
									$results = $query1->result_array();
									foreach ($results as $value) 
									{ 
									if($value['user_type'] == $edit_user_details['0']->user_type)
									{
									?>
									<option <?php if($edit_user_details['0']->point_factor == $value['id']){ echo "selected"; } ?> value="<?php echo $value['id']?>"><?php echo $value['point_factor_percentage']?></option>
									<?php } } ?>
								</select><?php */ ?>
								<input type="text" name="update_point_factor" id="update_point_factor" class="form-control" value="<?php //echo $edit_user_details['0']->point_factor; ?>" />
							</div> -->
							<!-- <div class="form-group">
								<label>Status<span class="asterisk"> *</span></label>
								<select name="update_status" id="update_status" class="form-control">
								<option value="">Select Status</option>
								<option <?php //if($edit_user_details['0']->status == 'approval'){ echo "selected"; } ?> value="approval">Approved</option>
								<option <?php //if($edit_user_details['0']->status == 'not_approval'){ echo "selected"; } ?> value="not_approval">Un-Approved</option>
								</select>
								<span class="err" style="color: red;"></span>
							</div> -->
							<?php if($user_type != "admin"){ ?>
								<div class="form-group">
									<label>Gross Sales</label>
									<?php
										$db = \Config\Database::connect();
										$query = $db->query("SELECT * FROM manage_commissions WHERE user_id = " . $edit_user_details[0]->id);
										$results = $query->getResultArray();
										$value = !empty($results) ? $results[0]['gross_sales'] : '';
									?>
									<input name="update_gross_sales" id="update_gross_sales" type="text" class="form-control" value="<?php echo $value; ?>"/>
									<!-- <span class="err" style="color: red;"></span> -->
								</div>
							<?php } ?>
							<div class="form-group">
								<input name="update_btn_submit" id="update_btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
							</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
	$("select.user_select_rep_cls").change(function(){
		var selectedUserType = $(this).children("option:selected").val();
		if(selectedUserType == "representatives")
		{
	        $('.sel_your_reps').hide();
		} 
		else 
		{
	        $('.sel_your_reps').show();
		}
	});
	var hasEmpty = false;
	$(document).ready(function() {
		// Function to handle checkbox change
		$('input[name="checkbox_catalog[]"]').change(function() {
			toggleDoorFields();
		});

		// Function to show/hide door fields based on selected catalogs
		function toggleDoorFields() {
			$('input[name="checkbox_catalog[]"]').each(function() {
				const $checkbox = $(this);
				const catalogName = $checkbox.attr('data-type').replace(/\s+/g, '_'); 
				const catalogClass = 'catalog_' + catalogName;
				
				// Check if the checkbox is checked
				if ($(this).is(':checked')) {
					// console.log('Showing catalog: ' + catalogClass); // Debugging line
					$("." + catalogClass).show(); // Show the catalog's doors
					var isExist = $("." + catalogClass).length;
console.log(isExist)
					 // Check if catalog exists before running input check
					if ($("." + catalogClass).length > 0) {
						hasEmpty = false;
					} else {
						hasEmpty = true;
					}

					if (hasEmpty) {
						alert(`Some door colors in the "${catalogName.replace(/_/g, ' ')}" catalog have no point factor. Please assign them.`);
						$(this).prop('checked', false);
					}

				} else {
					$("." + catalogClass).hide(); // Hide the catalog's doors
				}
			});
		}

		// Run once on page load to set initial visibility based on checked boxes
		toggleDoorFields();
	});


	$(document).ready(function () {
	    var selectedUserType = $("select.user_select_rep_cls").children("option:selected").val();
	    if(selectedUserType == "representatives" || selectedUserType == "")
		{
	        $('.sel_your_reps').hide();
		} 
		else 
		{
	        $('.sel_your_reps').show();
		}
	});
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
		e.preventDefault(); // Prevent form submission

		var formData = new FormData(this); 
		$(".err").html('');
		$("#update_btn_submit").html('Saving...').attr('disabled', 'disabled');
		var url = "<?php echo base_url(); ?>admin/update_user_data";
		var redirect_url = "<?php echo base_url(); ?>admin/user_listing";
		$.ajax({
			type : 'POST', // ?
			url : url, //Adjust URL for your form processubg script
			data: formData, 
			contentType: false,             
			processData:false,
			dataType: 'json',       
			success : function(data){
				$("#update_btn_submit").html('Save').removeAttr('disabled');

				//Handle the response from the backend, e.g., show success emessage
				// alert('Point factors updated successfully!')

				if (data === 'success') {
					alert('Point factors updated successfully!');
					window.location.href = redirect_url;
				} else {
					// Show errors
					$.each(data.errors, function(ind, val){
						$("#"+ind).next('.err').html(val); 
					});
				}
				// if(data=="success"){
				// 	window.location.href=redirect_url;
                //     }else{
				// 	$.each(data.errors, function(ind, val){
				// 		$("#"+ind).next('.err').html(val); 
				// 	});
				// }
			},
			error: function () {
				
				// Handle error
				alert('There was an error updating the point factors')
			}
		}); 
	});
</script>