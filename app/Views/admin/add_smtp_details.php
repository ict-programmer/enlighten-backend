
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
                    <input type ="text" name="smtp_host" class="smtp_host" value="<?php echo set_value('smtp_host'); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('smtp_host')): ?>
						<?= $validation->getError('smtp_host'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Username<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="smtp_user" class="smtp_user" value="<?php echo set_value('smtp_user'); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('smtp_user')): ?>
						<?= $validation->getError('smtp_user'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div> 
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Password<span class="asterisk" style='color:red;'>*</span>: </label>
                    <span  toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"> </span>
                    <input type ="password" name="smtp_pass" id="smtp_pass" class="smtp_pass" value="<?php echo set_value('smtp_pass'); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('smtp_pass')): ?>
						<?= $validation->getError('smtp_pass'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-group">
                    <label>From Email<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="from_email" class="from_email" value="<?php echo set_value('from_email'); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('from_email')): ?>
						<?= $validation->getError('from_email'); ?>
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
                    <input type ="number" min ="1" name="smtp_port" class="smtp_port" value="<?php echo set_value('smtp_port'); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('smtp_port')): ?>
						<?= $validation->getError('smtp_port'); ?>
					<?php endif; ?>
					
					</div>
                </div>
            </div> 
            <div class="col-lg-12">
                <div class="form-group">
                    <label>SMTP Encryption<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="smtp_encrypt" class="smtp_encrypt" value="<?php echo set_value('smtp_encrypt'); ?>">
                    <div class ="error">
					<?php if ($validation->hasError('smtp_encrypt')): ?>
						<?= $validation->getError('smtp_encrypt'); ?>
					<?php endif; ?>
					
					</div>
                </div>
            </div>  
        </div>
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
  var x = document.getElementById("smtp_pass");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
});
</script>
