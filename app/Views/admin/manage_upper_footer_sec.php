<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>
.form-group{margin-top: 20px;}
input[type="file"] {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 5px;}
input[type="text"] {  padding: 5px;}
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
$msg = session()->getTempdata('up_foot_sec_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg; ?>
</div>
<?php }?>
   
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Background Image: </label>
                <input type ="file" name="update_upper_footer_banner_image" class="update_upper_footer_banner_image" accept="image/jpg,image/jpeg,image/png">
                <p class="note">NOTE: Recommended file size should be 1841x540 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
            </div>
            <?php if(!empty($upFooterSecData->image)){?>
                        <img src="<?php echo base_url().'assets/front_site_assets/images/'.$upFooterSecData->image; ?>" alt="image" height="100px" width="100px">
                    <?php } ?>
                <input type ="hidden" name="old_update_upper_footer_banner_image" class="old_update_upper_footer_banner_image" value="<?php echo $upFooterSecData->image; ?>">
        </div><br>
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">
            <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
            <textarea name="update_upper_footer_description" class="update_upper_footer_description"><?php echo $upFooterSecData->description; ?></textarea>
            <div class ="error">
			<?php if ($validation->hasError('update_upper_footer_description')): ?>
					<?= $validation->getError('update_upper_footer_description'); ?>
			<?php endif; ?>
			</div>
            </div>
            <script>
                        CKEDITOR.replace( 'update_upper_footer_description' );
            </script>
        </div>    
    </div>
    <div class="row">
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">      
            <input type="submit" name="submitBtn" id="terms_btn_submit" value="Save" class="btn btn-success">
             </div>
        </div>
    </div>
        </form>
    
</div>

