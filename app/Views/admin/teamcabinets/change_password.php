<style>
.title{margin-left:10px;}
.asterisk{color:red;}
.error{color:red;}
.field-icon {
  position: absolute; 
  right: 0; 
  top: 35px; 
  cursor: pointer; 
  margin-right:25px;
}
.field-icon_1 {
  position: absolute; 
  right: 0; 
  margin-top: 34px; 
  cursor: pointer; 
  margin-right:25px;
}
</style>
<div class="content-wrapper">
	<section class="content" style="">
         <h2><?php echo $title; ?></h2>
	  <div class="row" style="padding-top:40px;">
		<form id="changePasswordForm" method="post" enctype="multipart/form-data">		
		<section class="col-lg-6 connectedSortable">
 		<div class="form-group">
			<label>New Password<span class="asterisk"> *</span></label>
            <span  toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"> </span>
            <input type="password" name="new_password" id="new_password" size="50" value="" class="form-control">
            <div class="error"></div>
        </div>
        <div class="form-group">
            <label>Confirm New Password<span class="asterisk"> *</span></label>
            <span  toggle="#password-field" class="fa fa-fw fa-eye field-icon_1 toggle-password_1"> </span>
            <input type="password" name="confirm_new_password" id="confirm_new_password" size="50" value="" class="form-control">
            <div class="error"></div>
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


        /* code start by rs for password show by eye icon on change password(27-05-20)*/
        $(".toggle-password").click(function() {

          $(this).toggleClass("fa-eye fa-eye-slash");
          var x = document.getElementById("new_password");
          if (x.type === "password") {
            x.type = "text";
          } else {
            x.type = "password";
          }
        });

        $(".toggle-password_1").click(function() {

          $(this).toggleClass("fa-eye fa-eye-slash");
          var x = document.getElementById("confirm_new_password");
          if (x.type === "password") {
            x.type = "text";
          } else {
            x.type = "password";
          }
        });
        /* code end by rs for password show by eye icon on change password(27-05-20)*/




        $("#changePasswordForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#update_btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/ajax_change_password";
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
                        
                        alert('Password changed successfully.');
                        location.reload(); 
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.error').html(val); 
                        });
                    }
                }
                }); 
        });

</script>