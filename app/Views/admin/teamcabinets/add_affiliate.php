<style>
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.asterisk{color:red;}
.err{color:red;}
</style>
<div class="content-wrapper">
    <section class="content" style="padding-top:30px;">
        <h2><?php echo $title; ?></h2>
      <div class="row" style="padding-top:20px;">

        <form id="addAffiliateForm" method="post" enctype="multipart/form-data" name ="addAffiliateForm">       
        <section class="col-lg-6 connectedSortable">
        <?php 
        $user_type_heading ="";
        $alert_msg ="";
        if (session()->get('logged_in')['role'] == 'representatives') {
            $user_type_heading = "Select User's Representative";
            $alert_msg = "User has been added successfully. User's password has been sent to his/her email address.";
        ?>    
        <div class="form-group">
                <label>Select User Type<span class="asterisk"> *</span></label>
                <select id="usertype" name="usertype" class="form-control">
                    <option value="">--Select User Type--</option>
                    <option value="distributors">Distributor</option>
                    <option value="showrooms">Showroom</option>
                    <option value="dealers">Dealer</option>
                </select>
                <div class="err"></div>
        </div>
        <?php } else { 
            $user_type_heading = "Select Customer's Affiliation User";
            $alert_msg = "Affiliate has been added successfully. Affiliate's password has been sent to his/her email address.";
        ?>
        <div class="form-group">
                <label>Select User Type<span class="asterisk"> *</span></label>
                <select id="usertype" name="usertype" class="form-control">
                    <?php if (session()->get('logged_in')['role'] == 'affiliate' || session()->get('logged_in')['role'] == 'sub-affiliate') { ?>
                    <option value="sub-affiliate">Customer</option>
                    <?php } else {?>
                    <option value="affiliate">Customer</option>
                    <?php } ?>
                </select>
                <div class="err"></div>
        </div>
        <?php } ?>
            <div class="form-group">
                <label><?php echo $user_type_heading; ?><span class="asterisk"> *</span></label>
                <select id="user_rep_type" name="user_rep_type" class="form-control">
                    <!-- <option value="">--Select Your Representative--</option> -->
                    <option value="distributors"><?php echo $representatives['username']." (".$representatives['user_type'].")"; ?></option>
                </select>
                <div class="err"></div>
        </div>
        <div class="form-group">
            <label>Username<span class="asterisk"> *</span></label>
            <input type="text" name="username" id="username" size="50" value="" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>First Name<span class="asterisk"> *</span></label>
            <input type="text" name="firstname" id="firstname" size="50" value="" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>Last Name<span class="asterisk"> *</span></label>
            <input type="text" name="lastname" id="lastname" size="50" value="" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>Address<span class="asterisk"> *</span></label>
            <textarea name="address" id="address" size="50" class="form-control"></textarea>
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>City<span class="asterisk"> *</span></label>
            <input type="text" name="city" id="city" size="50" value="" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>State<span class="asterisk"> *</span></label>
           <select id="state" name = "state" class="form-control">
                    <option value="">--Select Your State--</option>
                    <?php foreach($states as $states_val){ ?>
                    <option value="<?php echo $states_val['state']; ?>"><?php echo $states_val['state']; ?></option>
                    <?php } ?>
            </select>
            <div class="err"></div>
        </div>
		
        <div class="county_div" style="display:none;">
			<div class="form-group">
				<label>County<span class='asterisk'> *</span></label>
				<div class="county_field"></div>
			</div>	
		</div>
        <div class="form-group">
            <label>Zip Code<span class="asterisk"> *</span></label>
            <input type="text" name="zipcode" id="zipcode" size="50" value="" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>Country<span class="asterisk"> *</span></label>
            <input type="text" name="country" id="country" size="50" value="USA" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>Phone<span class="asterisk"> *</span></label>
            <input type="text" name="cell_phone" id="cell_phone" size="50" value="" class="form-control">
            <div class="err"></div>
        </div>
        <div class="form-group">
            <label>Email Address<span class="asterisk"> *</span></label>
            <input type="text" name="useremail" id="useremail" size="50" value="" class="form-control">
            <div class="err"></div>
        </div> 
        <?php if (session()->get('logged_in')['role'] == 'representatives') { ?>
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
        <?php } ?>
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

        $("#addAffiliateForm").on('submit', function(e){
            e.preventDefault();
             var frm = document.getElementsByName('addAffiliateForm')[0];
             var user_msg = "<?php echo $alert_msg ?>";
            $(".err").html('');
                $("#update_btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/ajax_add_affiliate";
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
                        alert(user_msg);
                         frm.reset();  // Reset all form data
                        return false;
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>
