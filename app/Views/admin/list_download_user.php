<style type="text/css">
.container form 
{
    max-width: 100% ! important;
}
.description_title
{
	margin: 0 ! important;
    margin-bottom: 10px ! important;
    color: blue ! important;
}
</style>
<?php  $msg = session()->getTempdata('upload_file_delete'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
	<div class="table-responsive">
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>ID</th>
					<th>User Name</th>
					<th>User Type</th>
					<th>File Name</th>
					<th>Description</th>
					<th>Upload Date</th>					
					<th>Action</th>
				</tr>
				<?php
				if(!empty($list_select_user_file))
				{
					foreach($list_select_user_file as $val)
					{
					?>
					<tr>
						<td><?php echo $val['id']; ?></td>
						<td><?php echo ucwords($val['name']); ?></td>
						<td><?php echo ucwords($val['user_type']); ?></td>
						<td><?php echo $val['file_name']; ?></td>
						<td><?php echo $val['description']; ?></td>
						<td><?php echo date('M, d Y',strtotime($val['created_at'])); ?></td>
						<td><a href="<?php echo base_url('assets/user_uploads/'.$val['file_name']);?>" download="<?php echo $data1->file_name; ?>"> Download </a> || <a onclick="return confirm('Are you sure you want to delete this record?');" href="<?php echo base_url('admin/delete_user_uploads/'.$val['id']);?>" > Delete </a></td>
					</tr>
				<?php } 
				}else{ ?>
					<tr>
						<td colspan="3">No Data Found.</td>
					</tr>	
				<?php }	
				?>
				
			</thead>
		</table>
	</div>