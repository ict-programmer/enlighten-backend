<style type="text/css">
.container form 
{
    max-width: 100% ! important;
}
</style>
<?php  $msg = session()->getTempdata('edit_msg'); 
 if($msg){
  ?>
<div class="message_success">
    <?php echo $msg;?>
</div>
<?php } ?>
<div class="table-responsive">
	<div>
			<a href="<?php echo site_url('admin/insert_manage_document');?>" class="btn btn-info" style="float: right;margin: 20px 0px;">Add New Document</a>
		</div>
	<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
			<tr>
				<th>Id</th>
				<th>User Type</th>
				<th>Document Name</th>
				<th>Action</th>
			</tr>

			<?php
				if(!empty($all_manage_document))
				{
					foreach($all_manage_document as $val)
					{
			?>
			<tr>
				<td><?php echo $val->id; ?></td>
				<td><?php echo ucwords($val->user_type); ?></td>
				<td><?php echo $val->document_name; ?></td>
				<td> <a href="<?php echo ADMIN_DOC.$val->document_name;?>" target="_blank">View</a> || <a href="<?php echo base_url(); ?>admin/edit_manage_document/<?php echo $val->id; ?>">Edit </a> || <a href="<?php echo base_url(); ?>admin/delete_manage_document/<?php echo $val->id; ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a></td>
			</tr>
			<?php } } ?>
		</thead>
	</table>
</div>
