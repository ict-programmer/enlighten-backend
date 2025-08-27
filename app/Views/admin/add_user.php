
<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
}
</style>
<form id="addUserForm" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add User</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>User Type<span class="asterisk"> *</span></label>
							<select name="user_type" id="user_type" class="form-control user_select_rep_cls">
								<option value="empty">Select Type</option>
								<option value="representatives">Representatives</option>
								<option value="distributors">Distributors</option>
								<option value="showrooms">Showrooms</option>
								<option value="dealers">Dealers</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div>

						<div class="sel_your_reps">
							<div class="form-group">
				               <label>Select User's Representative</label>
				                <select class="form-control" id="user_select_rep" name = "user_select_rep">
				                    <option value="">--Select User's Representative--</option>
				                    <?php foreach($representatives as $rep){ ?>
				                    <option value="<?php echo $rep->id; ?>"<?php echo old('user_select_rep',  $rep->id); ?>><?php echo $rep->username." (".ucfirst($rep->user_type).")"; ?></option>
				                    <?php } ?>
				                </select>
				                <span class="err" style="color: red;"></span>
			                </div> 
			            </div>
                        
                        <div class="form-group">
							<label>User Name<span class="asterisk"> *</span></label>
							<input name="username" id="username" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
                        
						<div class="form-group">
							<label>First Name<span class="asterisk"> *</span></label>
							<input name="fname" id="fname" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Last Name<span class="asterisk"> *</span></label>
							<input name="lname" id="lname" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Address<span class="asterisk"> *</span></label>
							<textarea name="address" id="address" rows="5" class="form-control"></textarea>
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>City<span class="asterisk"> *</span></label>
							<input name="city" id="city" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>

						<div class="form-group">
							<label>State<span class="asterisk"> *</span></label>
						   <select id="state" name = "state" class="form-control">
									<option value="">--Select Your State--</option>
									<?php foreach($states as $states_val){ ?>
									<option value="<?php echo $states_val['state']; ?>"><?php echo $states_val['state']; ?></option>
									<?php } ?>
							</select>
							<div class="err" style="color: red;"></div>
						</div>
						
						<div class="county_div" style="display:none;">
							<div class="form-group">
								<label>County<span class='asterisk'> *</span></label>
								<div class="county_field"></div>
							</div>	
						</div>

						<div class="form-group">
							<label>Country<span class="asterisk"> *</span></label>
							<input name="country" id="country" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Zip<span class="asterisk"> *</span></label>
							<input name="zip" id="zip" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Cell Phone<span class="asterisk"> *</span></label>
							<input name="cell_phone" id="cell_phone" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Email<span class="asterisk"> *</span></label>
							<input name="email" id="email" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Password<span class="asterisk"> *</span></label>
							<input name="password" id="password" type="password" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Tax Exemption</label><br>
							  	<input type="checkbox" id="checkbox_user_tax" name="checkbox_user_tax" value="">
  							  	<label for="checkbox_user_tax_display">Is Exempted?</label> 
						</div>

						<div class="form-group">
							<label>Catalog Visibility To User</label><br>
							<?php 
							foreach($catalogues_data as $key => $value){
							?>
							  	<input type="checkbox" id="checkbox_catalog" name="checkbox_catalog[]" value="<?php echo $value['id']; ?>">
  							  	<label for="catalogs_user_display"><?php echo $value['name']; ?></label>
  							<?php } ?>  
				
						</div>

						<div class="form-group">
							<label>Doors Point Factor<!-- <span class="asterisk"> *</span> --></label><br>
						<?php foreach($cabinets_catalogue as $key => $cabinets){ 
								foreach($cabinets as $doors){
							$door_name = $doors['label']; $door_name = str_replace(' ', '_', $door_name);
							$cata = str_replace('_', ' ', $key);
							$key = str_replace(' ', '_', $key);
							?>
							<br><label><?php echo $doors['label']."(".$cata.")"; ?><!-- <span class="asterisk"> *</span> --></label>
							<input name="<?php echo $key."_".$door_name; ?>" id="door_<?php echo $doors['id']; ?>" type="text" class="form-control" value=""/>
							<span class="err" style="color: red;"></span><br>
						
						<?php }
						} ?>
						</div>
						
						<!-- <div class="form-group">
							<label>Office Phone<span class="asterisk"> *</span></label>
							<input name="office_phone" id="office_phone" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div> -->
						
						<div class="form-group">
							<label>Business Name</label>
							<input name="business_name" id="business_name" type="text" class="form-control" />
							<!-- <span class="err" style="color: red;"></span> -->
						</div>
						
						<!-- <div class="form-group">
							<label>Website URL<span class="asterisk"> *</span></label>
							<input name="website_url" id="website_url" type="text" class="form-control" />
							<span class="err" style="color: red;"></span>
						</div> -->
						
						<?php /* ?><div class="form-group">
							<label>Point Factor</label>
							<select name="point_factor" class="form-control">
								<option value="">Select Point Factor</option>
								<?php
								$q1="SELECT * from point_factor";
								$query1 =$this->db->query($q1);
								$results = $query1->result_array();

								foreach ($results as $value) 
								{ 
								?>
								<option value="<?php echo $value['id']?>"><?php echo $value['point_factor_percentage']?></option>
								<?php } ?>
							</select>
						</div><?php */ ?>
						
						<div class="form-group">
							<label>Status<span class="asterisk"> *</span></label>
							<select name="status" id="status" class="form-control">
								<option value="">Select Status</option>
								<option value="approval">Approval</option>
								<option value="not_approval">Not Approval</option>
							</select>
							<span class="err" style="color: red;"></span>
						</div>
						
						<div class="form-group">
							<label>Gross Sales</label>
							<input name="gross_sales" id="gross_sales" type="text" class="form-control" />
							<!-- <span class="err" style="color: red;"></span> -->
						</div>
						
						<div class="form-group">
							<input name="btn_submit" id="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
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
	      if(selectedUserType == "representatives" || selectedUserType == "empty")
	      {
	        $('.sel_your_reps').hide();
	      } 
	      else 
	      {
	        $('.sel_your_reps').show();
	      }
	    });
	    $(document).ready(function () {
	    var selectedUserType = $("select.user_select_rep_cls").children("option:selected").val();
	    if(selectedUserType == "representatives" || selectedUserType == "empty")
	      {
	        $('.sel_your_reps').hide();
	      } 
	      else 
	      {
	        $('.sel_your_reps').show();
	      }
	    });
		
		$(document).on('change', 'select#state', function() {
			var state = $(this).children("option:selected").val();
			var url = "<?php echo base_url(); ?>admin/getUserCounties";
			$.ajax(
			{
				url: url,
				data :{state:state},
				method : "POST",
				success: function(result)
				{	
						$('.county_field').html(result);
						$('.county_div').css('display','block');
				}
			});
		});

        $("#addUserForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/insert_user_data";
                var redirect_url = "<?php echo base_url(); ?>admin/user_listing";
                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    $("#btn_submit").html('Save').removeAttr('disabled');
                    if(data=="success"){
                        window.location.href=redirect_url;
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>