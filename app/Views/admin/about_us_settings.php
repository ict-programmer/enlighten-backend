<?php
	$title = isset($data['title']) ? $data['title'] : '';
	$description = isset($data['description']) ? $data['description'] : '';
	$meta_title = isset($data['meta_title']) ? $data['meta_title'] : '';
	$meta_keywords = isset($data['meta_keywords']) ? $data['meta_keywords'] : '';
	$meta_description = isset($data['meta_description']) ? $data['meta_description'] : '';
?>
<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
	
}
.section-remove{

}
.team-member-container {
    position: relative;
    padding: 10px 0;
    margin: 10px 0;
}

.form-group.section-remove {
    position: absolute;
    right: 0;
}
span.recommendation-text {
    font-size: 12px !important;
    color: #3e3e3e;
    font-style: italic;
}
.border-bottom {
    padding-bottom: 30px;
    border-bottom: 1px solid #e1e1e1;
}
.mt-3{margin-top: 20px !important;}
.no-bym-space{margin-bottom: 0px;}
</style>
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<div id="alertMsg"></div>
<form  method="post" id="addForm" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3>About Us Settings</h3>
				<fieldset class="scheduler-border">
				<input type="hidden" value="<?php echo $member_count; ?>" name="member_count" id="member_count">
					<div class="control-group">
						<div class="form-group">
							<label>Title<span class="asterisk"> *</span></label>
							<input type="text" class="form-control" name="title" id="title" value="<?php echo $title; ?>"/>
							<span class="err" id="title_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Description<span class="asterisk"> *</span></label>
							<textarea class="form-control" name = "description" id="description"><?php echo $description;?></textarea>
							<span class="err" id="description_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Meta Title<span class="asterisk"> *</span></label>
							<input class="form-control" name = "meta_title" id="meta_title" value="<?php echo $meta_title; ?>"/>
							<span class="err" id="meta_title_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Meta Keywords<span class="asterisk"> *</span></label>
							<textarea class="form-control" name = "meta_keywords" id="meta_keywords" ><?php echo $meta_keywords?></textarea>
							<span class="err" id="meta_keywords_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Meta Description<span class="asterisk"> *</span></label>
							<textarea class="form-control no-bym-space" name = "meta_description" id="meta_description"><?php echo $meta_description; ?></textarea>
							<span class="err" id="meta_description_err" style="color: red;"></span>
						</div>
						<div class="clearfix border-bottom"></div>
						<div id="team_members_section" class="mt-3">
						<?php if(!empty($team_members)){							
							foreach($team_members as $member_key => $member){
						?>
							<div class="team-member-container" id="team_member_row_<?php echo $member_key+1?>">
								<div class="form-group section-remove">
									<a href="javascript:;" data-toggle="tooltip" title="remove">
										<i class="fa fa-minus-circle fa-2x gal-rem" aria-hidden="true" onclick="remove_row(<?php echo $member_key+1; ?>,false)"></i>
									</a>	
								</div>
								<div class="form-group">
									<label>Title<span class="asterisk"> *</span></label>
									<input class="form-control" name = "member_title_<?php echo $member_key+1?>" id="member_title_<?php echo $member_key+1?>" value="<?php echo $member['member_title'];?>"/>
									<span class="err" id="member_title_<?php echo $member_key+1?>_err" style="color: red;"></span>
								</div>
								<div class="form-group">
									<label>Description<span class="asterisk"> * </span> <span class="recommendation-text">(Maximum 200 characters allowed.)</span></label>
									<textarea class="form-control" name = "member_description_<?php echo $member_key+1?>" id="member_description_<?php echo $member_key+1?>" ><?php echo $member['member_description'];?></textarea>
									<span class="err" id="member_description_<?php echo $member_key+1?>_err" style="color: red;"></span>
								</div>
								<div class="form-group">
									<label>File Upload<span class="asterisk"> *</span> <span class="recommendation-text">(Recommended Image Size - 360px X 240px)</span></label>
									<input type="file" class="form-control" id="file_<?php echo $member_key+1?>" name="file_<?php echo $member_key+1?>" accept="image/jpg,image/jpeg,image/png,image/gif"/>
									<input type="hidden" class="form-control" id="old_file_<?php echo $member_key+1?>" name="old_file_<?php echo $member_key+1?>" value="<?php echo $member['member_image'];?>" />
									<span class="err" id="file_<?php echo $member_key+1?>_err" style="color: red;"></span>
									<div class="col-sm-2" style="padding-left:0px;"><img src="<?php echo base_url()?>assets/admin/team_members/<?php echo $member['member_image']; ?>" height = "80px" width="80px">
									</div>
								</div>
								<input type="hidden" id="member_flag_<?php echo $member_key+1; ?>" value="1" name="member_flag_<?php echo $member_key+1; ?>">
								<input type="hidden" id="member_id_<?php echo $member_key+1; ?>" name="member_id_<?php echo $member_key+1; ?>" value="<?php echo $member['id']; ?>">
								<div class="clearfix border-bottom"></div>			
							</div>
						<?php	}
						}
						?>
						</div>
						<button class="btn btn-success" type="button" id="add_members" > +Add Members</button>
						<div class="form-group">
							<input name="btn_submit" name="submit" type="submit" id="btnSave" class="btn btn-info" value="Submit" style="margin: 15px 15px 15px 0px;">							
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
var base_url = "<?php echo base_url(); ?>";	
	$(document).ready(function () {
		CKEDITOR.replace( 'description' );
    });

	$(document).on('click','#add_members', function(e){
		var row_count = $('#member_count').val();
		var row_id = (parseInt(row_count)+1);
		var html = `<div class="team-member-container" id="team_member_row_`+row_id+`">
						<div class="form-group section-remove">
							<a href="javascript:;" data-toggle="tooltip" title="remove">
								<i class="fa fa-minus-circle fa-2x gal-rem" aria-hidden="true" onclick="remove_row(`+row_id+`)"></i>
							</a>
						</div>
						<div class="form-group">
							<label>Title<span class="asterisk"> *</span></label>
							<input class="form-control" name = "member_title_`+row_id+`" id="member_title_`+row_id+`"/>
							<span class="err" id="member_title_`+row_id+`_err" style="color: red;"></span>
						</div>
						<div class="form-group">
							<label>Description<span class="asterisk"> *</span> <span class="recommendation-text">Maximum 200 characters allowed.</span></label>
							<textarea class="form-control" name = "member_description_`+row_id+`" id="member_description_`+row_id+`" ></textarea>
							<span class="err" id="member_description_`+row_id+`_err" style="color: red;"></span>
						</div>
						<div class="form-group">
						<label>File Upload<span class="asterisk"> *</span> <span class="recommendation-text">(Recommended Image Size - 360px X 240px)</span></label>
						<input type="file" class="form-control" id="file" name="file_`+row_id+`" accept="image/jpg,image/jpeg,image/png,image/gif"/>
						<span class="err" id="file_`+row_id+`_err" style="color: red;"></span>
						</div>
						
						<div class="clearfix border-bottom"></div>
					</div>`;
		var new_count = row_id;
		$('#member_count').val(new_count);
		$('#team_members_section').append(html);
	});

	$("#addForm").on('submit', function(e){
		e.preventDefault();
		$(".err").html('');
		$('#description').val(CKEDITOR.instances['description'].getData());
		var url = base_url+"manage_settings/about_us_settings_add";
		var redirect_url = "<?php echo base_url(); ?>manage_settings/about_us_settings";
		$.ajax({
			type : 'POST',
			url : url ,
			data: new FormData(this), 
			contentType: false,             
			processData:false,
			dataType: 'json',       
			success : function(response){                	
				$("#btnSave").html('Save').removeAttr('disabled');
				$('#select_order_id').prop('disabled',true);
				if(response.status==true){
					$('#alertMsg').html('<div class="alert alert-success" style="color:green">'+response.message+'</div>');
					$("html, body").animate({ scrollTop: 0 }, "slow");
					setTimeout(function(){
						window.location.href = redirect_url;    
					}, 2000);
				}else{
					$.each(response.errors, function(ind, val){
						$("#"+ind+"_err").html(val); 
					});
				}
			}
		});
	});

	function remove_row(id, flag = true){
		if(flag == true){
			$('#team_member_row_'+id).remove();
		}else{
			$('#team_member_row_'+id).hide();
			$('#member_flag_'+id).val(-1);
		}		
	}
</script>


