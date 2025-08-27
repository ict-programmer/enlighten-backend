
<style>
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%;}
.error{color:red; font-size: 15px;}
.form-container{background:#eee; border:none;}
.col-md-12{padding:0px;}
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/home_page_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="container">

<?php  
$validation = \Config\Services::validation();
$msg = session()->getTempdata('phn_num_saved'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php }?>
    <form action ="" id="addForm" method="post" enctype="multipart/form-data">
    	<div class="col-md-12">
    		<div class="col-md-12">
    			<div class="form-container">
    				<fieldset class="scheduler-border">
                        <div class="control-group">
                            <div class="form-group">
                                <label>Logo<span class="asterisk" style='color:red;'>*</span> :</label>
                                <input name="update_site_logo" id="update_site_logo" type="file" class="form-control" value="" accept="image/jpg,image/jpeg,image/png,image/gif" />
                                <div class ="logo_image" style="margin-top:15px;"> 
                                     <img src="<?php echo base_url().'assets/front_site_assets/images/'.$header_sec_data->logo; ?>" style="height:100px; width:100px;"> 
                                </div>
                                <input name="old_update_site_logo" id="old_update_site_logo" type="hidden" class="form-control" value="<?php echo $header_sec_data->logo; ?>" />
                            </div>
                        </div>
                        <div class="control-group">
                            <div class="form-group">
                                <label>Header Text<span class="asterisk" style='color:red;'>*</span> :</label>
                                <input name="update_header_text" id="update_header_text" type="text" class="form-control" value="<?php echo $header_sec_data->header_text; ?>" />
                                <div class ="error">
								<?php if ($validation->hasError('update_header_text')): ?>
									 <?= $validation->getError('update_header_text'); ?>
								<?php endif; ?>
								</div>
                            </div>
                        </div>
    					<div class="control-group">
    						<div class="form-group">
    							<label>Phone No.<span class="asterisk" style='color:red;'>*</span> :</label>
    							<input name="update_phn_number" id="update_phn_number" type="text" class="form-control" value="<?php echo $header_sec_data->phone_num; ?>" />
    							<div class ="error">
								<?php if ($validation->hasError('update_phn_number')): ?>
									 <?= $validation->getError('update_phn_number'); ?>
								<?php endif; ?>
								</div>
    						</div>
    						<div class="form-group">
    							<input name="btn_submit" id="btnSave" type="submit" class="btn btn-success" value="Save" style="margin-top: 15px;">
    						</div>
    					</div>
    				</fieldset>	
    			</div>
    		</div>
    	</div>
    </form>	
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        /*$("#addForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btnSave").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>homepage_manage/save_phone_number";
                var redirect_url = "<?php echo base_url(); ?>homepage_manage/manage_phone_number";
                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    $("#btnSave").html('Save').removeAttr('disabled');
                    if(data=="success"){
                        alert("Your phone number updated successfully.");
                        window.location.href=redirect_url;   
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });*/
</script>
