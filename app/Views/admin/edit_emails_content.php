<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>
.form-group{margin-top: 20px;}
input[type="text"] {  padding: 5px; border: 1px solid #ccc; border-radius:5px; width:100%;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
.container form {
    max-width: 100% !important;
}
.macrr_dv_cls, .main_dv_cls{ background-color: #eee;}
.macrr_dv_cls{ width:48% !important; margin-left: 15px; padding-top:20px; height:538px;}
#email{margin-left:10px;}
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'emails_manage/email_content_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">

<?php  
$validation = \Config\Services::validation();
$msg = session()->getTempdata('reg_email_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } //pr($email_details);?> 
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
    <h2 class="email-heading"><?php echo $email_data['email_type']; ?></h2>
    <div class="col-lg-6 main_dv_cls">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group">
                    <label>Subject<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="email_subject" class="email_subject" value="<?php echo $email_data['email_subject']; ?>">
                    <div class ="error">
					<?php if ($validation->hasError('email_subject')): ?>
						<?= $validation->getError('email_subject'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>
            <input type ="hidden" name="email_id" class="email_id" value="<?php echo $email_data['id']; ?>">
            <div class="col-lg-12">
                <div class="form-group">
                <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
                <textarea name="email_description" class="email_description"><?php echo $email_data['email_content']; ?></textarea>
                <div class ="error desc_err">
				<?php if ($validation->hasError('email_description')): ?>
						<?= $validation->getError('email_description'); ?>
				<?php endif; ?>
				</div>
                </div>
                <script>
                            CKEDITOR.replace('email_description');
                </script>
            </div>    
        </div>
        <div class="col-lg-12">
                <div class="form-group">
                <label>From Email<span class="asterisk" style='color:red;'>*</span>: </label><br>
                    <?php foreach($email_details as $email_d){?>
                        <input type="radio" id="email_from" <?php echo ($email_d['id']==$email_data['email_from']) ? 'checked' : '' ;?> name="email_from" value="<?php echo $email_d['id']; ?>">
                        <label for="email"><?php echo $email_d['smtp_user']; ?></label><br>
                    <?php } ?>
                <div class ="error desc_err">
				<?php if ($validation->hasError('email_from')): ?>
						<?= $validation->getError('email_from'); ?>
				<?php endif; ?>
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
    
    <?php
        $macro = explode (",", $email_data['macro']); 
        $count = count($macro); 
        if(!empty($macro)){
            echo "<div class='col-lg-6 macrr_dv_cls'>";
            foreach($macro as $key => $value){ 
                if($key == 0 && !empty($value)){
                    echo "<p style='color:red; font-size:15px; font-weight:600;'>NOTE: Please do not change following macro's:</p>";
                }
                echo "<p><b>".$value."<br></b></p>";
            } 
            echo "</div>";
        }
    ?>  
    
</form>
    
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
$('.message').fadeOut(5000);

</script>