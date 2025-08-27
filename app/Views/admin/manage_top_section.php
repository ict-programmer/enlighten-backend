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
$msg = session()->getTempdata('top_sec_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>

<form action="" id="topSecForm" method="post" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Banner Image: </label>
                <input type ="file" name="update_top_banner_image" class="update_top_banner_image" accept="image/jpg,image/jpeg,image/png"/>
                <p class="note">NOTE: Recommended file size should be 1841x700 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
            </div>
            <?php if(!empty($topSecData->image)){?>
            <img src="<?php echo base_url().'assets/front_site_assets/images/'.$topSecData->image; ?>" alt="image" height="100px" width="100px">
            <?php } ?>
            <input type ="hidden" name="old_top_banner_image" class="old_top_banner_image" value="<?php echo $topSecData->image; ?>">
        </div>
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">
            <label>Description<span class="asterisk" style='color:red;'>*</span> (<span style='color:red; font-weight:100; font-size:12px;'>Recommended 150 characters in this field</span>): </label>
            <textarea name="update_top_banner_description" class="update_top_banner_description" id="update_top_banner_description" data-maxlen="255" id="charCount"><?php echo $topSecData->description; ?></textarea>
            <div class ="error">
				<?php if ($validation->hasError('update_top_banner_description')): ?>
					<?= $validation->getError('update_top_banner_description'); ?>
				<?php endif; ?>
			</div>
            </div>
           
        </div>    
    </div>
    <div class="row">
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">      
            <input type="submit" name="submitBtn" id="top_btn_submit" value="Save" class="btn btn-success">
             </div>
        </div>
    </div>
        </form>
    
</div>
 <script>
    CKEDITOR.replace( 'update_top_banner_description' );
</script>


