<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>
.form-group{margin-top: 20px;}
input[type="text"] {  padding: 5px; border: 1px solid #ccc; border-radius:5px; width:100%;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/home_page_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">

<?php  
$validation = \Config\Services::validation(); 
$msg = session()->getTempdata('second_video_sec_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg; ?>
</div>
<?php } ?>
   
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Enter Youtube Key<span class="asterisk" style='color:red;'>*</span>: </label>
                <input type ="text" name="update_youtube_second_vid_key" class="update_youtube_second_vid_key" value="<?php echo $secondVidSecData->key;?>">
                <div class ="error">
				<?php if ($validation->hasError('update_youtube_second_vid_key')): ?>
						<?= $validation->getError('update_youtube_second_vid_key'); ?>
				<?php endif; ?>
				</div>
            </div>
        </div>
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">
            <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
            <textarea name="update_second_vid_description" class="update_second_vid_description"><?php echo $secondVidSecData->description;?></textarea>
            <div class ="error">
			<?php if ($validation->hasError('update_second_vid_description')): ?>
						<?= $validation->getError('update_second_vid_description'); ?>
			<?php endif; ?>
			</div>
            </div>
            <script>
                        CKEDITOR.replace( 'update_second_vid_description' );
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