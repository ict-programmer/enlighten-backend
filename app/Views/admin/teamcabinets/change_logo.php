<style>
.title{margin-left:10px;}
.asterisk{color:red;}
.error{color:red;}
.info-image{color:red;}
</style>
<div class="content-wrapper">
	<section class="content" style="">
         <h2><?php echo $title; ?></h2>
	  <div class="row" style="padding-top:40px;">
		<form id="changeLogoForm" method="post" enctype="multipart/form-data">		
		<section class="col-lg-6 connectedSortable">
 		<div class="box-body">
                                <div class="row">
                                    <div class="col-lg-12">

                                        <div class="form-group">

                                         <!-- <label>Upload Your Logo:</label> -->
                                          <?php
                                            $user_image = @$user_data[0]->image;

                                            if($user_image)
                                            {
                                                ?><br /><img src="<?php echo site_url(); ?>/assets/user_img/<?php echo $user_image; ?>" style="width:250px; height:250px; border: 1px dashed #ccc; padding: 10px;" /><br /><br /><?php
                                            }
                                          ?>

                                          <input type="file" class="form-control" id="user_logo" name="user_logo" value="<?php echo @$user_data[0]->image; ?>" accept=".jpg,.jpeg,.png,.gif" />
                                          <span class="err" style="color: red;"></span>
                                           <br /><span class="info-image">*Please upload image having dimentions: 300 x 150</span>


                                        </div>

                                    </div>

                                </div>

                                <br />
                        


                    </div>
		<div class="form-group" style="display: inline-block;width: 100%;">
			<button type="submit" id="update_btn_submit"  class="btn btn-primary">Save</button>
		</div>
		</section>
		</form>
	  </div> 
	</section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>

        $("#changeLogoForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#update_btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/ajax_change_logo";
                 $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    $("#update_btn_submit").html('Save').removeAttr('disabled');
                    if(data=="success"){
                        
                        alert('Logo changed successfully.');
                        location.reload(); 
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.error').html(val); 
                        });
                    }
                }
                }); 
        });

</script>