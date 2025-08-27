
<style>
.form-group{margin-top: 20px;}
input[type="text"],input[type="number"],input[type="password"] {  padding: 8px; border: 1px solid #ccc; border-radius:5px; width:100%;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
.container form {
    max-width: 100% !important;
}
.macrr_dv_cls, .main_dv_cls{ background-color: #eee;}
.macrr_dv_cls{ width:48% !important; margin-left: 15px; padding-top:20px; height:538px;}
#email{margin-left:10px;}
.field-icon {
  position: absolute; 
  right: 0; 
  top: 59px; 
  cursor: pointer; 
  margin-right:25px;
}
</style>
<?php 
$validation = \Config\Services::validation();
?>
<div class="bck_btn">
    <a  href="<?php echo base_url().'emails_manage/smtp_details_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
    <div class="col-lg-6 main_dv_cls">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Host<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="update_smtp_host" class="update_smtp_host" value="<?php echo $smtp_data['smtp_host']; ?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_smtp_host')): ?>
						<?= $validation->getError('update_smtp_host'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Username<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="update_smtp_user" class="update_smtp_user" value="<?php echo $smtp_data['smtp_user']; ?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_smtp_user')): ?>
						<?= $validation->getError('update_smtp_user'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div> 
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Password<span class="asterisk" style='color:red;'>*</span>: </label>
                    <span  toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"> </span>
                    <input type ="password" name="update_smtp_pass" id="update_smtp_pass" class="update_smtp_pass" value="<?php echo base64_decode($smtp_data['smtp_pass']); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_smtp_pass')): ?>
						<?= $validation->getError('update_smtp_pass'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label>From Email<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="update_from_email" class="update_from_email" value="<?php echo $smtp_data['smtp_from_email']; ?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_from_email')): ?>
						<?= $validation->getError('update_from_email'); ?>
					<?php endif; ?>
					</div>
                </div>
                <div class="spl_note" style="margin-top:5px;">
                    <p style="color:red; font-size:14px; font-weight:600">NOTE: From Email should be same as SMTP Username.</p>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Port<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="number" min ="1" name="update_smtp_port" class="update_smtp_port" value="<?php echo $smtp_data['smtp_port']; ?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_smtp_port')): ?>
						<?= $validation->getError('update_smtp_port'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div> 
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Encryption<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="update_smtp_encryption" class="update_smtp_encryption" value="<?php echo $smtp_data['smtp_encryption']; ?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_smtp_encryption')): ?>
						<?= $validation->getError('update_smtp_encryption'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>  
        </div>
        <input type ="hidden" name="smtp_id" class="smtp_id" value="<?php echo $smtp_data['id']; ?>">
        <input type ="hidden" name="old_smtp_user" class="old_smtp_user" value="<?php echo $smtp_data['smtp_user']; ?>">
        <div class="row">
           <div class="col-lg-12">
                <div class="form-group">      
                <input type="submit" name="submitBtn" id="terms_btn_submit" value="Save" class="btn btn-success">
                 </div>
            </div>
        </div>
    </div>   
    
</form>
    
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
$(".toggle-password").click(function() {

  $(this).toggleClass("fa-eye fa-eye-slash");
  var x = document.getElementById("update_smtp_pass");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
});
</script>