<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>

input[type="file"] {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 5px;}
input[type="text"] {  width: 100%;    border: 1px solid #ccc; border-radius:5px;   padding: 10px;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
.note{color:red; font-size:12px;}
</style>
<?php if(!empty($social_data)){?>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/social_media_section'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<?php } else { ?>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/home_page_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<?php } ?>
<div class="container">

<?php  
$validation = \Config\Services::validation(); 
$msg = session()->getTempdata('soc_media_sec_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg; ?>
</div>
<?php } ?>
<?php if(!empty($social_data)){?>

<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
     <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Social Media Icon: </label>
                <input type ="file" name="insert_social_icon_image" class="insert_social_icon_image" accept="image/jpg,image/jpeg,image/png">
                <div class="image" style="margin-top:15px;">
                    <img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $social_data['image']; ?>" alt ="icon" style= "height:100px; width:100px;">
                </div>    
                <!-- <p class="note">NOTE: Recommended file size should be 1841x691 pixels. Only .jpg, .jpeg, .png files are allowed.</p> -->
                <div class ="error">
				<?php if ($validation->hasError('insert_social_icon_image')): ?>
					<?= $validation->getError('insert_social_icon_image'); ?>
				<?php endif; ?>
				</div>
                <input type ="hidden" name="old_social_icon_image" class="old_social_icon_image" value="<?php echo $social_data['image']; ?>">
            </div>
        </div>    
    </div><br>
     <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Social Media URL<span style="color:red;">*</span>: </label>
                <input type ="text" name="social_media_url" class="social_media_url" value ="<?php echo $social_data['url']; ?>">
                <h6 style="color:red;">(Sample URL: https://www.instagram.com/teamcabinets/)</h6>
                <div class ="error">
				<?php if ($validation->hasError('social_media_url')): ?>
					<?= $validation->getError('social_media_url'); ?>
				<?php endif; ?>
				</div>
            </div>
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

<?php } else {?>   
<form action="" id="changeTerms" method="post" enctype="multipart/form-data">
     <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Social Media Icon<span style="color:red;">*</span>: </label>
                <input type ="file" name="insert_social_icon_image" class="insert_social_icon_image" accept="image/jpg,image/jpeg,image/png">
                <div class ="error">
				<?php if ($validation->hasError('insert_social_icon_image')): ?>
					<?= $validation->getError('insert_social_icon_image'); ?>
				<?php endif; ?>
				</div>
            </div>
        </div>    
    </div><br>
     <div class="row">
        <div class="col-sm-3 col-lg-12">
            <div class="form-group">
                <label>Social Media URL<span style="color:red;">*</span>: </label>
                <input type ="text" name="social_media_url" class="social_media_url">
                <h6 style="color:red;">(Sample URL: https://www.instagram.com/teamcabinets/)</h6>
                <div class ="error">
				<?php if ($validation->hasError('social_media_url')): ?>
					<?= $validation->getError('social_media_url'); ?>
				<?php endif; ?>
				
				</div>
            </div>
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
<br>    
<div class="tab-heading"><h3>Uploaded Icons List</h3>
    <h6 style="color:red;">(NOTE: Click on STATUS icon to enable/disable social media icons.)</h6></div>
<div class="table-responsive">
        <table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>ICON</th>
                    <th>URL</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($socialMediaData as $data){ ?>
                <tr>
                        <td><img src ="<?php echo FRONT_ASSSETS;?>images/<?php echo $data['image']; ?>" alt ="social_icon" style="height:50px; width:50px;" /></td>
                        <td><?php echo $data['url']; ?></td>
                        <td> 
                            <?php if ($data['status'] == 0){ ?>
                                 <a href="<?php echo site_url('homepage_manage/update_social_media_section')."/".$data['id']; ?>"><i class="fa fa-close" style="font-size:35px;color:red"></i></a> 
                            <?php } else { ?>
                                 <a href="<?php echo site_url('homepage_manage/update_social_media_section')."/". $data['id'];?>"><i class="fa fa-check" style="font-size:35px;color:green"></i></a> 
                            <?php } ?>
</td>
                        <td><a href="<?php echo site_url('homepage_manage/edit_social_media_section')."/".$data['id']; ?>"><i class="fa fa-edit"></i>Edit</a></td>
                </tr>
                <?php } ?>    
            </tbody>
                
                
            
        </table>

</div>
<?php } ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
$('.message').fadeOut(5000);

</script>
