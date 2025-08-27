<style>
.container form {    max-width: 100% !important;}
.form-group {    margin-bottom: 0px !important;}
input[type="file"] {  width: 100%;  border: 1px solid #ccc; border-radius:5px;   padding: 5px; background-color: #fff !important;}
input[type="text"] {  padding: 5px; border: 1px solid #ccc; background-color: #fff !important; border-radius:5px; width:100% !important;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%; display:none;}
.error{color:red; font-size: 15px;}
.err{color:red; font-size: 15px;}
.statusMsg{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px; width:50%; display:none;}
.note{color:red; font-size:12px;}
.col-sm-3 .form-back{background-color: #eee; padding: 15px; margin:15px 0px; }
.col-sm-3 {height: 415px;}
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'homepage_manage/home_page_management'; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
    <button onclick ="openDoorSectionModal()" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"> Add Door Section</button>
</div>
<div class="container">
<div class="message">  
</div>
<?php
$sec_heading = $doorSecData['sec_head'];
$door_sections = $doorSecData['door_data'];
?>
   
    <form id="addDoorSections" enctype="multipart/form-data">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group" style="max-width: 50% !important;">
                    <label>Section Heading<span class="asterisk" style='color:red;'>*</span>: </label>
                    <input type ="text" id="update_sec_heading" name="update_sec_heading" class="update_sec_heading" value="<?php echo $sec_heading; ?>">
                    <div class ="err"></div>
                </div>
            </div>
            <?php 
			foreach($door_sections as $key => $value) {  
			?>
				<div class="col-sm-3">
					<div class="form-back">
						<div class="form-group">
							<input type="checkbox" class="status" attr-id="<?php echo $key; ?>" value="<?php echo $value['status']; ?>" <?php echo ($value['status'] == 1) ? "checked" : "";?>>
							<label>Show On Homepage</label>
							<input type ="hidden" name="status[]" class="check_status_<?php echo $key;?>" value="<?php echo $value['status']; ?>">
						</div>
						<div class="form-group">
							<label>Label<span class="asterisk" style='color:red;'>*</span>: </label>
							<input type="text" name="label[]" id="door_label_<?php echo $key;?>" class="door_label" value="<?php echo $value['label']; ?>">
							<div class ="err"></div>
						</div>
						<div class="form-group">
							<label>Image: </label>
							<input type ="file" name="image[]" class="image" id="image_<?php echo $key;?>" accept="image/jpg,image/jpeg,image/png">
							<div class ="err"></div>
							<p class="note">NOTE: Recommended file size should be 263x256 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
						</div>
						<?php if(!empty($value['image'])){?>
								<img src="<?php echo base_url().'assets/front_site_assets/images/'.$value['image']; ?>" alt="image" height="100px" width="100px">
							<?php } ?>
						<input type ="hidden" name="old_image[]" class="old_image" value="<?php echo $value['old_image']; ?>">
					</div>
				</div> 
			<?php }  ?>         
        </div><br>
    </form>
	<div class="row">
	   <div class="col-sm-3 col-lg-12">
			<div class="form-group">      
			<button onclick ="submitMainAddDoorSection()" id="doors_section_btn_submit"  class="btn btn-success">Save</button>
			 </div>
		</div>
    </div>
        
</div>
<div id="myModalDoorSection" class="modal fade" role="dialog" >
    <!-- modal-dialog -->
    <div class="modal-dialog">
        <!-- modal-content -->    
        <div class="modal-content">
            <!-- modal-header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <h4 class="modal-title">Add Door Section To Homepage</h4>
            </div>
            <!-- end modal-header -->
            <!-- modal-body -->
            <div class="modal-body">
                 <div class="statusMsg"></div>
                 <div>
                  <form role="form" id= "addForm">
                      <div class="form-group">
							<input type="checkbox" name="status" class="status" id="status_mod" value="">
							<label>Show On Homepage</label>
						</div>
						<div class="form-group">
							<label>Label<span class="asterisk" style='color:red;'>*</span>: </label>
							<input type="text" name="label" id="label_mod" class="door_label" value="">
							<div class ="err"></div>
						</div>
						<div class="form-group">
							<label>Image<span class="asterisk" style='color:red;'>*</span>: </label>
							<input type ="file" name="image" id="image_mod" class="image" accept="image/jpg,image/jpeg,image/png">
							<div class ="err"></div>
							<p class="note">NOTE: Recommended file size should be 263x256 pixels. Only .jpg, .jpeg, .png files are allowed.</p>
						</div>
                  </form>
                </div>
            </div>
            <!-- end modal-body -->
            <!-- modal-footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" id="btnSave" class="btn btn-primary submitBtn" onclick="submitAddDoorSectionForm()">Submit</button>
            </div>
            <!-- end modal-footer -->
        </div>
    <!-- end modal-content -->
    </div>
    <!-- end modal-dialog -->
</div>
<!-- end modal -->
<script src="<?php echo base_url(); ?>assets/new_design/plugins/jQuery/jQuery-2.1.3.min.js"></script>
<script>
function openDoorSectionModal() {
	  $('#myModalDoorSection').modal('show'); // popup #myModal id modal
}
function submitAddDoorSectionForm() {
	  $('#addForm').submit(); // popup #myModal id modal
}
$("#addForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
            $(".statusMsg").html('');
                $("#btnSave").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>homepage_manage/add_door_section_homepage";
                var redirect_url = "<?php echo base_url(); ?>homepage_manage/manage_door_sec";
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
						$('#status_mod').removeAttr('checked');
						$('#label_mod').val('');
						$('#image_mod').val('');
						$(".statusMsg").show().html("Your data is submitted successfully.")
						setTimeout(function () { window.location.href=redirect_url; }, 2000);
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
      });
	  
$('.status').on('click',function(){
	var attVal = $(this).attr('attr-id');
	var val = $('.check_status_'+attVal).val();
	if(val == 0){
		$('.check_status_'+attVal).val(1);
	} else {
		$('.check_status_'+attVal).val(0);
	}	
});

function submitMainAddDoorSection() {
	  $('#addDoorSections').submit(); // popup #myModal id modal
}	

$("#addDoorSections").on('submit', function(e){
            e.preventDefault();
				$(".err").html('');
				$(".message").hide();
                $("#doors_section_btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>homepage_manage/update_door_section_data";
                var redirect_url = "<?php echo base_url(); ?>homepage_manage/manage_door_sec";
                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                    $("#doors_section_btn_submit").html('Save').removeAttr('disabled');
                    if(data=="success"){
						$(".message").show().html("Your data is submitted successfully.");
						window.scrollTo(0, 0);
						setTimeout(function () { window.location.href=redirect_url; }, 2500);
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                }
                }); 
        });
	
</script>

