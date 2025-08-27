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
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/pages_content_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">

<?php  
$validation = \Config\Services::validation(); 
$msg = session()->getTempdata('oth_page_content_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg; ?>
</div>
<?php } ?> 
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
    <h2 class="email-heading"><?php echo $others_pages_content_data['title']; ?></h2>
    <div class="col-lg-6 main_dv_cls">
        <div class="row">
            <input type ="hidden" name="page_id" class="page_id" value="<?php echo $others_pages_content_data['id']; ?>">
            <div class="col-lg-12">
                <div class="form-group">
                <label>Description<span class="asterisk" style='color:red;'>*</span>: </label>
                <textarea name="other_page_description" class="other_page_description"><?php echo $others_pages_content_data['page_content']; ?></textarea>
                <div class ="error desc_err">
				<?php if ($validation->hasError('other_page_description')): ?>
					<?= $validation->getError('other_page_description'); ?>
				<?php endif; ?>
				</div>
                </div>
                <script>
                            CKEDITOR.replace('other_page_description');
                </script>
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
$('.message').fadeOut(5000);

</script>