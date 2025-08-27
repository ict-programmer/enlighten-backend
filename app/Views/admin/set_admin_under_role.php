<style>
.container form 
{
    max-width: 100% ! important;
}
.error{color:red;}
.col-md-12 {margin-bottom: 15px;}
.form-container{
    border:none !important;
    background-color: #DDD !important;
}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; margin-bottom: 15px;}

/* This is what we are focused on */
.table-wrapper{
  overflow-y: auto;
  overflow-x: hidden;
  max-height: 350px;
}

.table-wrapper th{
    position: sticky;
    top: 0;
}


table{
  border-collapse: collapse;
  width: 99.9%;
  
}

th{
    background: #DDD;
}

td,th{
  padding: 7px;
  text-align: center;
  border: 1px solid #ccc;
}
tr:nth-child(even) {background-color: #f2f2f2;}

.my_table_custom_cls{
	border :1px solid #ccc !important;
}
</style>
<?php  
$validation = \Config\Services::validation();
$msg = session()->getTempdata('change_role'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
<div class="col-md-12" style="padding:0px !important;">
	<div class="col-md-6" ></div>
	<div class="col-md-6" style="padding:0px !important;">
		<div class="col-md-3" style="float:left; width:70% !important;"><h4><b>User's Connections Chart</b></h4></div>
		<div class="col-md-3" style="float:right; width:auto !important; padding:0px !important;">
			<a href="<?php echo site_url('admin/export_distributor_users_report'); ?>" class="btn btn-info">Export List</a>
		</div>	
	</div>
</div>	
<div class="row">
	<div class="col-md-6">
		<form action="<?php echo base_url(); ?>admin/insert_select_representatives" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
			<div class="col-md-12">
				<!-- <div class="col-md-6"> -->
					<div class="form-container">
						<h3 class="description_title">Connect Admin To Representative</h3>
						<fieldset class="scheduler-border">
							<div class="control-group">
								<div class="form-group">
									<label>Select Representative </label>
									<select name="user_name" class="form-control">
										<option value="">Select Representative</option>
										<?php
											foreach($all_under_user_list as $all_under_user_list1)
											{
										?>
											<option value="<?php echo $all_under_user_list1->id; ?>"><?php echo $all_under_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									 <?php if ($validation->hasError('user_name')): ?>
									 <?= $validation->getError('user_name'); ?>
									 <?php endif; ?>
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="admin_id" value="<?php echo $_SESSION['logged_in']['userid']; ?>" />
									<input type="hidden" name="role_name" value="<?php echo $_SESSION['logged_in']['role']; ?>" />
									<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px 15px 15px 0px;">
								</div>
							</div>
						</fieldset>	
					</div>
				<!-- </div> -->
			</div>
		</form>

		<form action="<?php echo base_url(); ?>admin/insert_select_showroom_user" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
			<div class="col-md-12">
				<!-- <div class="col-md-6"> -->
					<div class="form-container">
						<h3 class="description_title">Connect Showroom To Representative</h3>
						<fieldset class="scheduler-border">
							<div class="control-group">
								<div class="form-group">
									<label>Select Showroom</label>
									<select name="showroom_user_id" class="form-control">
										<option value="">Select Showroom</option>
										<?php
											foreach($all_showroom_user_list as $all_showroom_user_list1)
											{
										?>
											<option value="<?php echo $all_showroom_user_list1->id; ?>"><?php echo $all_showroom_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									<?php if ($validation->hasError('showroom_user_id')): ?>
									 <?= $validation->getError('showroom_user_id'); ?>
									 <?php endif; ?>
									</div>
								</div>
								<div class="form-group">
									<label>Select Representative</label>
									<select name="representatives_name" class="form-control">
										<option value="">Select Representative</option>
										<?php
											foreach($all_under_user_list as $all_under_user_list1)
											{
										?>
											<option value="<?php echo $all_under_user_list1->id; ?>"><?php echo $all_under_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									<?php if ($validation->hasError('representatives_name')): ?>
									 <?= $validation->getError('representatives_name'); ?>
									 <?php endif; ?>
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="role_name" value="<?php echo $_SESSION['logged_in']['role']; ?>" />
									<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px 15px 15px 0px;">
								</div>
							</div>
						</fieldset>	
					</div>
				<!-- </div> -->
			</div>
		</form>


		<form action="<?php echo base_url(); ?>admin/insert_select_dealer_user" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
			<div class="col-md-12">
				<!-- <div class="col-md-6"> -->
					<div class="form-container">
						<h3 class="description_title">Connect Dealer To Representative</h3>
						<fieldset class="scheduler-border">
							<div class="control-group">
								<div class="form-group">
									<label>Select Dealer</label>
									<select name="dealer_user_id" class="form-control">
										<option value="">Select Dealer</option>
										<?php
											foreach($all_dealers_user_list as $all_dealers_user_list1)
											{
										?>
											<option value="<?php echo $all_dealers_user_list1->id; ?>"><?php echo $all_dealers_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									<?php if ($validation->hasError('dealer_user_id')): ?>
									 <?= $validation->getError('dealer_user_id'); ?>
									 <?php endif; ?>
									</div>
								</div>
								<div class="form-group">
									<label>Select Representative</label>
									<select name="representatives_name_dealer" class="form-control">
										<option value="">Select Representative</option>
										<?php
											foreach($all_under_user_list as $all_under_user_list1)
											{
										?>
											<option value="<?php echo $all_under_user_list1->id; ?>"><?php echo $all_under_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									<?php if ($validation->hasError('representatives_name_dealer')): ?>
									 <?= $validation->getError('representatives_name_dealer'); ?>
									 <?php endif; ?>
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="role_name" value="<?php echo $_SESSION['logged_in']['role']; ?>" />
									<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px 15px 15px 0px;">
								</div>
							</div>
						</fieldset>	
					</div>
				<!-- </div> -->
				
			</div>
		</form>

		<form action="<?php echo base_url(); ?>admin/insert_select_distributor_to_rep" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
			<div class="col-md-12">
					<div class="form-container">
						<h3 class="description_title">Connect Distributor To Repersentative</h3>
						<fieldset class="scheduler-border">
							<div class="control-group">
								<div class="form-group">
									<label>Select Distributor</label>
									<select name="distributor_user_id" class="form-control">
										<option value="">Select Distributor</option>
										<?php
											foreach($all_distibutor_user_list as $all_distibutor_user_list1)
											{
										?>
											<option value="<?php echo $all_distibutor_user_list1->id; ?>"><?php echo $all_distibutor_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									<?php if ($validation->hasError('distributor_user_id')): ?>
									 <?= $validation->getError('distributor_user_id'); ?>
									 <?php endif; ?>
									</div>
								</div>
								<div class="form-group">
									<label>Select Repersentative</label>
									<select name="distributor_rep_name" class="form-control">
										<option value="">Select Repersentative</option>
										<?php
											foreach($all_under_user_list as $all_under_user_list1)
											{
										?>
											<option value="<?php echo $all_under_user_list1->id; ?>"><?php echo $all_under_user_list1->username; ?></option>
										<?php } ?>
									</select>
									<div class ="error">
									<?php if ($validation->hasError('distributor_rep_name')): ?>
									 <?= $validation->getError('distributor_rep_name'); ?>
									 <?php endif; ?>
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="role_name" value="<?php echo $_SESSION['logged_in']['role']; ?>" />
									<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px 15px 15px 0px;">
								</div>
							</div>
						</fieldset>	
					</div>
			</div>
		</form> 
	</div>
	<div class="col-md-6 ">
			<div class="table-wrapper">
			    <table class="my_table_custom_cls">
			        <thead>
			            <tr>
			                <tr>
								<th>Representative</th>
								<th>Distributor</th>
								<th>Affiliate</th>
							</tr>
			            </tr>
			        </thead>
			        <tbody>
			            <?php foreach($rep_distri_data as $key => $distri_rep){?>
									<tr>
										<td><?php echo $key; ?></td>
										<td></td>
										<td></td>
									</tr>
									
									<?php foreach($distri_rep as $key2 => $users){
										?>
										<tr>
									 		<td></td>
											<td><?php echo $key2; ?></td>
											<td></td>
										</tr>

										<?php foreach($users as $key3 => $val){
										?>
										<tr>
									 		<td></td>
											<td></td>
											<td><?php echo $val['distributors_affi_name']; ?></td>
										</tr>
								
									<?php  } } }   ?>
			        </tbody>
			        <tfoot>
						<?php
						if(empty($rep_distri_data)){
							echo "<tr><td colspan =3>No record(s) found.</td></tr>";
						}
						?>	
					</tfoot>
			    </table>
			</div>
			<div class="export_btn_showroom">
						<a href="<?php echo site_url('admin/export_showroom_connetced_users_report'); ?>" class="btn btn-info" style="float: right;margin: 20px 0px 10px 10px;">Export List</a>
			</div>
			<div class="table-wrapper" style="margin-top:80px;">
			    <table class="my_table_custom_cls">
			        <thead>
			            <tr>
			                <tr>
								<th>Representative</th>
								<th>Showroom</th>
								<th>Affiliate</th>
							</tr>
			            </tr>
			        </thead>
			        <tbody>
			            <?php foreach($rep_show_data as $key => $show_rep){?>
									<tr>
										<td><?php echo $key; ?></td>
										<td></td>
										<td></td>
									</tr>
									
									<?php foreach($show_rep as $key2 => $users){
										?>
										<tr>
									 		<td></td>
											<td><?php echo $key2; ?></td>
											<td></td>
										</tr>

										<?php foreach($users as $key3 => $val){
										?>
										<tr>
									 		<td></td>
											<td></td>
											<td><?php echo $val['showroom_affi_name']; ?></td>
										</tr>
								
									<?php  } } }   ?>
			        </tbody>
			        <tfoot>
						<?php
						if(empty($rep_show_data)){
							echo "<tr><td colspan =3>No record(s) found.</td></tr>";
						}
						?>	
					</tfoot>
			    </table>
			</div>
			<div class="export_btn_dealer">
						<a href="<?php echo site_url('admin/export_dealer_connetced_users_report'); ?>" class="btn btn-info" style="float: right;margin: 20px 0px 10px 10px;">Export List</a>
					</div>
			<div class="table-wrapper " style="margin-top:80px;">
			    <table class="my_table_custom_cls">
			        <thead>
			            <tr>
			                <tr>
								<th>Representative</th>
								<th>Dealer</th>
								<th>Affiliate</th>
							</tr>
			            </tr>
			        </thead>
			        <tbody>
			           <?php foreach($rep_dealer_data as $key => $deal_rep){?>
									<tr>
										<td><?php echo $key; ?></td>
										<td></td>
										<td></td>
									</tr>
									
									<?php foreach($deal_rep as $key2 => $users){
										?>
										<tr>
									 		<td></td>
											<td><?php echo $key2; ?></td>
											<td></td>
										</tr>

										<?php foreach($users as $key3 => $val){
										?>
										<tr>
									 		<td></td>
											<td></td>
											<td><?php echo $val['dealer_affi_name']; ?></td>
										</tr>
								
									<?php  } } }   ?>
			        </tbody>
			         <tfoot>
						<?php
						if(empty($rep_dealer_data)){
							echo "<tr><td colspan =3>No record(s) found.</td></tr>";
						}
						?>	
					</tfoot>
			    </table>
			</div>


		
</div>

<script>

$('.message').fadeOut(5000);
</script>  		
					