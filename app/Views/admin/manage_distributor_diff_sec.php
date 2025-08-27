<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>
/*.container form {    max-width: 100% !important;}
.form-group{margin-top: 20px;}
input[type="file"] {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 5px;}
input[type="text"] {  padding: 5px;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}
.error{color:red; font-size: 15px;}
.note{color:red; font-size:12px;}*/


.container form {    max-width: 100% !important;}
.form-group {    margin-bottom: 0px !important;}
input[type="file"] {  width: 100%;  border: 1px solid #ccc; border-radius:5px;   padding: 5px; background-color: #fff !important;}
input[type="text"] {  padding: 5px; border: 1px solid #ccc; background-color: #fff !important; border-radius:5px; width:100%;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
.note{color:red; font-size:12px;}
.col-sm-4 .form-back{background-color: #eee; padding: 15px; margin:15px 0px; }
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/home_page_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">

<?php  
$validation = \Config\Services::validation();
$msg = session()->getTempdata('distributor_diff_sec'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } 
$sec_heading = $distSecData->sec_head;
$image = $distSecData->image;
$description = $distSecData->description;
?>
   
    <form action="" id="changeTerms" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group" style="max-width: 50% !important;">
                    <label>Section Heading<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" name="update_sec_heading" class="update_sec_heading" value="<?php echo $sec_heading;?>">
                    <div class ="error">
					<?php if ($validation->hasError('update_sec_heading')): ?>
						<?= $validation->getError('update_sec_heading'); ?>
					<?php endif; ?>
					</div>
                </div>
            </div>

                <div class="col-sm-4">
                    <div class="form-back">
                        <div class="form-group">
                            <label>Icon 1 Image: </label>
                            <input type ="file" name="update_icon_1_image" class="update_icon_1_image" accept="image/jpg,image/jpeg,image/png">
                            <p class="note">NOTE: Recommended file size should be 123x113 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
                        </div>
                        <?php if(!empty($image->update_icon_1_image)){?>
                            <img src="<?php echo base_url().'assets/front_site_assets/images/'.$image->update_icon_1_image; ?>" alt="image" height="100px" width="100px">
                        <?php } ?>
                        <input type ="hidden" name="old_update_icon_1_image" class="old_update_icon_1_image" value="<?php echo $image->update_icon_1_image;?>">
                        <div class="form-group" style="margin-top:15px;">
                            <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
                            <textarea name="update_icon_1_description" class="update_icon_1_description"><?php echo $description->update_icon_1_description;?></textarea>
                            <div class ="error">
							<?php if ($validation->hasError('update_icon_1_description')): ?>
									<?= $validation->getError('update_icon_1_description'); ?>
							<?php endif; ?>
							</div>
                        </div>
                    </div>    
                    <script>
                                CKEDITOR.replace( 'update_icon_1_description' );
                    </script>
                </div> 
                <div class="col-sm-4">
                    <div class="form-back">
                        <div class="form-group">
                            <label>Icon 2 Image: </label>
                            <input type ="file" name="update_icon_2_image" class="update_icon_2_image" accept="image/jpg,image/jpeg,image/png">
                            <p class="note">NOTE: Recommended file size should be 123x113 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
                        </div>
                        <?php if(!empty($image->update_icon_2_image)){?>
                            <img src="<?php echo base_url().'assets/front_site_assets/images/'.$image->update_icon_2_image; ?>" alt="image" height="100px" width="100px">
                        <?php } ?>
                        <input type ="hidden" name="old_update_icon_2_image" class="old_update_icon_2_image" value="<?php echo $image->update_icon_2_image;?>">
                        <div class="form-group" style="margin-top:15px;">
                            <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
                            <textarea name="update_icon_2_description" class="update_icon_2_description"><?php echo $description->update_icon_2_description;?></textarea>
                            <div class ="error">
							<?php if ($validation->hasError('update_icon_2_description')): ?>
								<?= $validation->getError('update_icon_2_description'); ?>
							<?php endif; ?>
							</div>
                        </div>
                    </div>    
                    <script>
                                CKEDITOR.replace( 'update_icon_2_description' );
                    </script>
                </div>
                <div class="col-sm-4">
                    <div class="form-back">
                        <div class="form-group">
                            <label>Icon 3 Image: </label>
                            <input type ="file" name="update_icon_3_image" class="update_icon_3_image" accept="image/jpg,image/jpeg,image/png">
                            <p class="note">NOTE: Recommended file size should be 123x113 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
                        </div>
                        <?php if(!empty($image->update_icon_3_image)){?>
                            <img src="<?php echo base_url().'assets/front_site_assets/images/'.$image->update_icon_3_image; ?>" alt="image" height="100px" width="100px">
                        <?php } ?>
                        <input type ="hidden" name="old_update_icon_3_image" class="old_update_icon_3_image" value="<?php echo $image->update_icon_3_image;?>">
                        <div class="form-group" style="margin-top:15px;">
                            <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
                            <textarea name="update_icon_3_description" class="update_icon_3_description"><?php echo $description->update_icon_3_description;?></textarea>
                            <div class ="error">
							<?php if ($validation->hasError('update_icon_3_description')): ?>
								<?= $validation->getError('update_icon_3_description'); ?>
							<?php endif; ?>
							</div>
                        </div>
                    </div>    
                    <script>
                                CKEDITOR.replace( 'update_icon_3_description' );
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
$('.message').fadeOut(5000);

</script>
