<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>
.form-group{margin-top: 20px;}
input[type="file"] {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 5px;}
input[type="text"] {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 5px;}
.update_footer_address {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 5px;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
.note{color:red; font-size:12px;}
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/home_page_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">

<?php  
$validation = \Config\Services::validation(); 
$msg = session()->getTempdata('footer_banner_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
   
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Footer Heading<span style="color:red;">*</span>: </label>
                <input type ="text" name="update_footer_heading_text" class="update_footer_heading_text" value="<?php echo $footerBannerData->head_text; ?>">
                <div class ="error">
					<?php if ($validation->hasError('update_footer_heading_text')): ?>
						<?= $validation->getError('update_footer_heading_text'); ?>
					<?php endif; ?>
				</div>
            </div>
        </div>    
    </div>
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Address<span style="color:red;">*</span>: </label>
                <textarea name="update_footer_address" class="update_footer_address"><?php echo $footerBannerData->address; ?></textarea>
                <div class ="error">
				<?php if ($validation->hasError('update_footer_address')): ?>
						<?= $validation->getError('update_footer_address'); ?>
				<?php endif; ?>
				</div>
            </div>
        </div>    
    </div>
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Email<span style="color:red;">*</span>: </label>
                <input type ="text" name="update_footer_email" class="update_footer_email" value="<?php echo $footerBannerData->email; ?>">
                <div class ="error">
				<?php if ($validation->hasError('update_footer_email')): ?>
						<?= $validation->getError('update_footer_email'); ?>
				<?php endif; ?>
				</div>
            </div>
        </div>    
    </div>
     <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Copyright Text<span style="color:red;">*</span>: </label>
                <input type ="text" name="update_footer_copy_right_text" class="update_footer_copy_right_text" value="<?php echo $footerBannerData->copy_right_text; ?>">
                <div class ="error">
				<?php if ($validation->hasError('update_footer_copy_right_text')): ?>
						<?= $validation->getError('update_footer_copy_right_text'); ?>
				<?php endif; ?>
				</div>
            </div>
        </div>    
    </div>
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Contact Form Heading<span style="color:red;">*</span>: </label>
                <input type ="text" name="update_footer_contact_frm_label" class="update_footer_contact_frm_label" value="<?php echo $footerBannerData->form_label; ?>">
                <div class ="error">
				<?php if ($validation->hasError('update_footer_contact_frm_label')): ?>
						<?= $validation->getError('update_footer_contact_frm_label'); ?>
				<?php endif; ?>
				</div>
            </div>
        </div>    
    </div>
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Background Image: </label>
                <input type ="file" name="update_footer_banner_image" class="update_footer_banner_image" accept="image/jpg,image/jpeg,image/png">
                <p class="note">NOTE: Recommended file size should be 1841x691 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
            </div>
            <?php if(!empty($footerBannerData)){?>
                        <img src="<?php echo base_url().'assets/front_site_assets/images/'.$footerBannerData->footer_banner; ?>" alt="image" height="100px" width="100px">
                    <?php } ?>
                <input type ="hidden" name="old_update_footer_banner_image" class="old_update_footer_banner_image" value="<?php echo $footerBannerData->footer_banner; ?>">
        </div>    
    </div><br>
    <div class="row">
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">      
            <input type="submit" name="submitBtn" id="terms_btn_submit" value="Save" class="btn btn-success">
             </div>
        </div>
    </div>
        </form>
    
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
               
<script>
$('.message').fadeOut(5000);

CKEDITOR.replace( 'update_footer_address' );

</script>
