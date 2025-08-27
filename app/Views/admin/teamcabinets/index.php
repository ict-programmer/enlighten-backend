<style>
.custom_bulleting_heading_cls{padding: 6px 15px;}
.custom_bulleting_heading_cls .panel-title a{font-size: 14px;}
.custom_bulleting_heading_cls .panel-title a i{font-size: 12px;}
.custom_user_list_clas,.custom_append_user_info_cls li{padding: 7px 10px !important;}

.custom_section_one_cls{position: absolute;height: 90%;width: 25%;}
/*.custom_section_one_box_one{height: 48%;position: absolute;}
.custom_section_one_box_two{height: 47%;position: absolute;bottom: 0;}*/
.custom_section_two_cls{position: absolute;right: 3%;height: 90%; width: 55%;}
/*.custom_section_two_box_one{position: absolute;height: 48%;}
.custom_section_two_box_two{position: absolute;height: 47%;bottom: 0;*/
/*.welcome-name{font-size: 22px;  display: inline-block;}*/
.pen-order{font-size: 18px;  display: inline-block;}
/*.space-1{padding: 0 20px;}*/
/*.alertm {    position: relative;    padding: .75rem 1rem;    margin-bottom: 3rem;    border: 1px solid transparent;    border-radius: .25rem;
 width: 100%; display: inline-block;  }
.alertm-primary {    color: #fff;    background: #00c0ef;    background-color: #00c0ef;}*/
/*.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}*/
.message{font-size: 23px; color:#155724; border:1px solid #c3e6cb; background:#9defb0;; padding:.75rem 1rem;}


.my-1st{height: 31%;position: absolute;top: 0;}
.my-2nd{height: 31%;position: absolute;top: 33%;}
.my-3rd{height: 31%;position: absolute;bottom: 0;}
.right-1st{height: 97%;position: absolute;top: 0;}

@media (max-width: 2600px) {
	.custom_section_one_cls {
		width: 26%;
	}
	.custom_section_two_cls {
		width: 60%;
	}
	
}	
@media (max-width: 2100px) {
	.custom_section_one_cls {
		width: 24%;
	}
}	
@media (max-width: 1800px) {
	.custom_section_two_cls {
		width: 58%;
	}
}
@media (max-width: 1500px) {
	.custom_section_two_cls {
		width: 56%;
	}
}
@media (max-width: 1400px) {
	.custom_section_two_cls {
		width: 54%;
	}
}
@media (max-width: 1200px) {
	.custom_section_two_cls {
		width: 52%;
	}
}
@media (max-width: 1100px) {
	.custom_section_two_cls {
		width: 50%;
	}
}
@media (max-width: 1000px) {
	.custom_section_one_cls {
		width: 22%;
	}
}
@media (max-width: 950px) {
	.custom_section_one_cls
	{
		position: unset;
		height: unset;	
		width:100%;
	}	
	.custom_section_one_box_one
	{
		position: unset;
		height: unset;
	}
	.custom_section_one_box_two	
	{
		position: unset;
		height: unset;
		bottom:unset;
	}	
	.my-1st{position: unset;
		height: unset;}
.my-2nd{position: unset;
		height: unset;}
.my-3rd{position: unset;
		height: unset;}
.right-1st{position: unset;
		height: unset;}
	.custom_section_two_cls
	{
		position: unset;
		right:unset;
		height: unset;
		width: 100%;	
	}	
	.custom_section_two_box_one
	{
		position: unset;
		height: unset;
	}
	.custom_section_two_box_two
	{
		position: unset;
		height: unset;
		bottom:unset;
	}	
}	
</style>
<!-- Right side column. Contains the navbar and content of the page -->
<div class="content-wrapper">
<?php  //print_r($_SESSION['logged_in']['role']); die;?>
<!-- Main content -->
 <?php  $msg = session()->getFlashdata('order_msg'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg; ?>
</div>
<?php } ?>
<section class="content" style="padding-top:10px;">
<!-- 	<div class="alertm alertm-primary">
	<span class="col-lg-12 welcome-name"> <?php //echo "Welcome " . $login_user_data[0]->first_name .' '. $login_user_data[0]->last_name .' (' .ucwords($login_user_data[0]->user_type) .')';?>
		
		<?php //if(!empty($lastOrder)){?><span class="space-1"> | </span>
	 	  <?php //echo "Your last order status is : ". $lastOrder[0]['status'];?> </span>
	 	  <?php //} ?>
	 </div> -->


  <!-- Main row -->
  <div class="row">
  	
	<!-- Left col -->
	<section class="col-lg-4 connectedSortable custom_section_one_cls">
	
	 <div class="box box-solid box-info custom_section_box_left my-1st">

	  	<div class="box-header">
		  <!-- tools box -->
		  <div class="pull-right box-tools">
			<button class="btn btn-primary btn-sm pull-right" data-widget='collapse' data-toggle="tooltip" title="Collapse" style="margin-right: 5px;"><i class="fa fa-minus"></i></button>
		  </div><!-- /. tools -->

		  <h3 class="box-title">
			Account #22155
		  </h3>
		</div>
		<div class="box-body">
			<ul class="todo-list ui-sortable custom_append_user_info_cls" style="/*height: 165px;*/height: 165px;height: 20vh;">
				<?php
					if(!empty($login_user_data))
					{
				?>		
				<li><label><b>User name :</b></label><span class="text"><?php echo $login_user_data->username; ?></span></li>
				<li><label><b>Address :</b></label><span class="text"><?php echo $login_user_data->address; ?></span></li>
				<li><label><b>State :</b></label><span class="text"><?php echo $login_user_data->state; ?></span></li>
				<li><label><b>City :</b></label><span class="text"><?php echo $login_user_data->city; ?></span></li>
				<li><label><b>Zipcode :</b></label><span class="text"><?php echo $login_user_data->zipcode; ?></span></li>
				<li><label><b>Phone number :</b></label><span class="text"><?php echo $login_user_data->cell_phone; ?></span></li>
				<li><label><b>Email :</b></label><span class="text"><?php echo $login_user_data->email; ?></span></li>
				<?php } ?>
			</ul>
		</div>
		
	  </div>
	
	
	  <!-- /.box -->
	  
	<div class="box box-solid box-info custom_section_two_box_two my-2nd">
	<div class="box-header">
		<?php 
		   $head_text = "";
		   $btn_text = "";
		   if (session()->get('logged_in.role') == 'representatives') {
			  $head_text = "My Users";
			  $btn_text = "Add User";
		   } else { 
			  $head_text = "My Affiliates";
			  $btn_text = "Add Affiliate";
		   } 
		   if (session()->get('logged_in.role') != 'affiliate' && session()->get('logged_in.role') != 'sub-affiliate') { 
		   ?>  
		  <div class="pull-right box-tools">
						<a class="btn btn-primary btn-sm pull-right" href="<?php echo base_url('admin/add_affiliate');?>" style = "margin:10% 61%"><?php echo $btn_text; ?>
						</a>
		  </div><!-- /. tools -->
		<?php } ?>
		  <!-- tools box -->
			<button class="btn btn-primary btn-sm pull-right" data-widget='collapse' data-toggle="tooltip" title="Collapse" style="margin-right: 5px;"><i class="fa fa-minus"></i></button>&nbsp;&nbsp; 
		  
		  <h3 class="box-title">
			<?php echo $head_text; ?>
		  </h3>
		</div>
		<div class="box-body">
			<ul class="todo-list ui-sortable" style="/*height: 165px;*/height: 20vh;">
				<?php
					if(!empty($type_wise_user_data))
					{
						foreach($type_wise_user_data as $user_data)
						{
							/*if($user_data->user_type == $_SESSION['logged_in']['role'])
							{*/
				?>
				<li  data-attr="<?php echo $user_data->id; ?>"><a href="<?php echo site_url('admin/select_catalogue/');echo $user_data->id; ?>" class="dropdown-toggle"><span class="text"><?php echo $user_data->username; ?></span></a></li>
				<?php /*}*/	} } ?>
			 </ul>
		</div>
	  </div>
	
	 <div class="box box-solid box-info custom_section_one_box_one my-3rd">
		<div class="box-header">
		  <!-- tools box -->
		  <div class="pull-right box-tools">
			<button class="btn btn-primary btn-sm pull-right" data-widget='collapse' data-toggle="tooltip" title="Collapse" style="margin-right: 5px;"><i class="fa fa-minus"></i></button>
		  </div><!-- /. tools -->

		  <h3 class="box-title">
			Past Bulletins
		  </h3>
		</div>
		<div class="box-body" style="/*height: 185px;*/height: 20vh;overflow-y: scroll;">
			<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
				<?php
					if(!empty($bulletin_data1))
					{
						$a=1;
						foreach($bulletin_data1 as $bulletin_data2)
						{
							if($bulletin_data2->select_user_send_option == 'every_one' || $bulletin_data2->select_user_type == $login_user_data->user_type)
							{
								/*if($bulletin_data1->select_user_type == $_SESSION['logged_in']['role'])
								{*/
				?>
				<div class="panel panel-default">
					<div class="panel-heading custom_bulleting_heading_cls" role="tab" id="heading<?php echo $a; ?>">
						<h4 class="panel-title">
							<a role="button" href="<?php echo base_url('admin/teamcabinets_dashboard/'); echo $bulletin_data2->id; ?>" style="display:inline-block;width:100%;">
								<!-- <i class="more-less glyphicon glyphicon-plus" style="float: right;"></i> -->
								<?php echo $bulletin_data2->title; ?>  (<?php echo date('m/d/Y',strtotime($bulletin_data2->created_date)); ?>)
							</a>
						</h4>
					</div>
					<!-- <div id="collapse<?php //echo $a; ?>" class="panel-collapse collapse " role="tabpanel" aria-labelledby="heading<?php //echo $a; ?>">
						<div class="panel-body">
						<?php 
						 	/*$file_type = $bulletin_data1->file_type;
							 if($file_type == 'jpeg'|| $file_type == 'jpg' || $file_type == 'png')
							 {	
							 	$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name;
								?>
							 	<img src="<?php echo $path; ?>" style="width:100%;">
								<?php }elseif($file_type == 'doc' || $file_type == 'docx'){
									$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name; 
									?>

								<iframe src="https://docs.google.com/viewer?url=<?php echo $path; ?>&embedded=true" style="width:100%; height:500px;" frameborder="0"></iframe> 
								<?php }elseif($file_type == 'pdf' ){
								$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name;
								 ?>
								<object type="text/html" data="<?php echo $path; ?>" style="width:100%; height:500px"></object>
							<?php }



							 echo $bulletin_data1->description; */?> 
						</div>
					</div> -->
				</div>
				<?php /*}*/	} $a++; } } ?>
			</div><!-- panel-group -->
		</div>

		
	  </div>
	  
	 
	  
	</section><!-- /.Left col -->
	<!-- right col (We are only adding the ID to make the widgets sortable)-->
	<section class="col-lg-8 connectedSortable custom_section_two_cls">
	  <!-- Map box -->
	  <div class="box box-solid box-info custom_section_two_box_one right-1st">

		<div class="box-header">
		  <!-- tools box -->
		  <div class="pull-right box-tools">
			<button class="btn btn-primary btn-sm pull-right" data-widget='collapse' data-toggle="tooltip" title="Collapse" style="margin-right: 5px;"><i class="fa fa-minus"></i></button>
		  </div><!-- /. tools -->

		  <h3 class="box-title">
			Team Cabinets Bulletins
		  </h3>
		</div>
		<div class="box-body" style="/*height: 185px;*/height: 80vh; ">
			<?php   ?><div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
				<?php
					if(!empty($bulletin_data))
					{
						$a1=1;
						foreach($bulletin_data as $bulletin_data1)
						{
							if($bulletin_data1->select_user_send_option == 'every_one'  || $bulletin_data1->select_user_type == $login_user_data->user_type )
							{
				?>
				<div class="panel panel-default">
					<div class="panel-heading custom_bulleting_heading_cls" role="tab" id="heading1<?php echo $a1; ?>">
						<h4 class="panel-title">
							<a role="button" class="auto_bulletin_opn_cls" data-toggle="collapse" data-parent="#accordion" href="#collapse_2<?php echo $a1; ?>" aria-expanded="true" aria-controls="collapse<?php echo $a1; ?>" style="display:inline-block;width:100%;">
								<i class="more-less glyphicon glyphicon-plus" style="float: right;"></i>
								<?php echo $bulletin_data1->title; ?>
							</a>
						</h4>
					</div>
					<div id="collapse_2<?php echo $a1; ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading1<?php echo $a1; ?>">
						<div class="panel-body">
							 <?php
							 $file_types = $bulletin_data1->file_type; 
							 if($file_types == 'jpeg'|| $file_types == 'jpg' || $file_types == 'png' || $file_types == 'JPEG'|| $file_types == 'JPG' || $file_types == 'PNG')
							 {
							 	$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name;
								?>
							 	<img src="<?php echo $path; ?>" style="max-width:100%; display:flex; margin-bottom:10px;">
								<?php }elseif($file_types == 'doc' || $file_types == 'docx' || $file_types == 'DOC'|| $file_types == 'DOCX'){ 
									$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name; 
									?>
								<!--  <iframe src="http://docs.google.com/gview?url=<?php //echo $path; ?>&embedded=true" height="500px" width="100%" frameborder="0"></iframe> -->    	
								 <iframe src="https://docs.google.com/viewerng/viewer?url=<?php echo $path; ?>&embedded=true" height="500px" width="100%" frameborder="0"></iframe> 

								<?php }elseif($file_types == 'pdf'|| $file_types == 'PDF'){
								$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name; 
									?>
								<object type="text/html" data="<?php echo $path; ?>" style="width:100%; height:70vh"></object>
							<?php }


							 echo $bulletin_data1->description; ?> 
						</div>
					</div>
				</div>
				<?php } else { 
						foreach($bulletin_last_data_everyone as $bulletin_data1)
						{
					?>
					<div class="panel panel-default">
					<div class="panel-heading custom_bulleting_heading_cls" role="tab" id="heading1<?php echo $a1; ?>">
						<h4 class="panel-title">
							<a role="button" class="auto_bulletin_opn_cls" data-toggle="collapse" data-parent="#accordion" href="#collapse_2<?php echo $a1; ?>" aria-expanded="true" aria-controls="collapse<?php echo $a1; ?>" style="display:inline-block;width:100%;">
								<i class="more-less glyphicon glyphicon-plus" style="float: right;"></i>
								<?php echo $bulletin_data1->title; ?>
							</a>
						</h4>
					</div>
					<div id="collapse_2<?php echo $a1; ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading1<?php echo $a1; ?>">
						<div class="panel-body">
							 <?php
							 $file_types = $bulletin_data1->file_type; 
							 if($file_types == 'jpeg'|| $file_types == 'jpg' || $file_types == 'png' || $file_types == 'JPEG'|| $file_types == 'JPG' || $file_types == 'PNG')
							 {
							 	$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name;
								?>
							 	<img src="<?php echo $path; ?>" style="max-width:100%; display:flex; margin-bottom:10px;">
								<?php }elseif($file_types == 'doc' || $file_types == 'docx' || $file_types == 'DOC'|| $file_types == 'DOCX'){ 
									$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name; 
									?>
								<!--  <iframe src="http://docs.google.com/gview?url=<?php //echo $path; ?>&embedded=true" height="500px" width="100%" frameborder="0"></iframe> -->    	
								 <iframe src="https://docs.google.com/viewerng/viewer?url=<?php echo $path; ?>&embedded=true" height="500px" width="100%" frameborder="0"></iframe> 

								<?php }elseif($file_types == 'pdf' || $file_types == 'PDF'){
								$path =  base_url()."assets/bulletin_img/".$bulletin_data1->file_name; 
									?>
								<object type="text/html" data="<?php echo $path; ?>" style="width:100%; height:70vh"></object>
							<?php }


							 echo $bulletin_data1->description; ?> 
						</div>
					</div>
				</div>
				<?php } } $a1++; } } ?>
				
			</div><?php  ?>

		</div>
	
	  </div>
	

	</section><!-- right col -->
  </div><!-- /.row (main row) -->

</section><!-- /.content -->
</div><!-- /.content-wrapper -->

</div><!-- ./wrapper -->
<script>

    //$('.message').fadeOut(5000);
</script>