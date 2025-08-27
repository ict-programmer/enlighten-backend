<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <div class="row">
		<!-- left column -->
		<div class="col-md-6">
		  <!-- general form elements -->
		  <div class="box box-primary">
			<div class="box-header">
			  <h3 class="box-title">Upload File</h3>
			</div><!-- /.box-header -->
			<!-- form start -->
			<form role="form" id="update_file_upload" method="post" enctype="multipart/form-data">
			  <div class="box-body">
				<div class="form-group">
				  <label for="InputFile">File input</label>
				  <input type="file" id="update_custom_file_upload" name="update_custom_file_upload" accept=".jpg, .jpeg, .png, .doc, .docx, .pdf"> <?php echo $user_select_data['0']->file_name; ?>
				  <span class="err" style="color: red;"></span>
				  <input type="hidden" name="edit_select_file" value="<?php echo $user_select_data['0']->file_name; ?>"/>
				  <input type="hidden" name="edit_id" value="<?php echo $user_select_data['0']->id; ?>"/>
				</div>
			  </div><!-- /.box-body -->

			  <div class="form-group">
							<label>Description</label>
							<textarea name="custom_file_description" id="custom_file_description" class="form-control" ><?php if(!empty($user_select_data['0']->description)){ echo $user_select_data['0']->description; }?></textarea>
							<span class="err" style="color: red;"></span>
					</div>
			  <div style="color:red;font-size:14px;">
				<?php
					if (session()->has('file_upload_err')) {
						echo session()->get('file_upload_err');
						session()->remove('file_upload_err');
					}
				?>
			  </div>
			  <div class="box-footer">
				<button type="submit" id="add_upload_btn" class="btn btn-primary">Submit</button>
			  </div>
			</form>
		  </div><!-- /.box -->
		</div>
	 </div>
   </section>
</div>	

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
        $("#update_file_upload").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#add_upload_btn").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/upload_file_edit";
                var red_url = "<?php echo base_url(); ?>admin/list_upload_file";
                $.ajax({
                type : 'POST',
                url : url ,
                data: new FormData(this), 
				contentType: false,             
				processData:false, 
                dataType: 'json',
                success : function(data){
                    $("#add_upload_btn").html('Save').removeAttr('disabled');
                  
                    if(data == "success"){
                        window.location.href =red_url;
                   
                   		 
                    }else{
                        $.each(data.errors, function(ind, val){

                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });

</script>