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
	<?php  $msg = session()->getTempdata('add_bul'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
	<div class="table-responsive">
		<div>
			<a href="<?php echo site_url('admin/save_bulletin_val'); ?>" class="btn btn-info" style="float: right;margin: 20px 0px;">Add New Bulletin</a>
		</div>
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>Title</th>
					<th>Description</th>
					<th>Select User Send Option</th>
					<th>Action</th>
				</tr>

				<?php
				if(!empty($bulletin_data_list))
				{
					foreach($bulletin_data_list as $data1)
					{
						if($data1->select_user_send_option == 'every_one')
						{ $val = "Every One";
						}else{ $val = "Specific User"; }
				?>
				<tr>
					<td><?php echo ucwords($data1->title); ?></td>
					<td><?php echo $data1->description; ?></td>
					<td><?php echo $val; ?></td>
					<td><a href="<?php echo base_url(); ?>admin/bulletin_edit/<?php echo $data1->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/bulletin_delete/<?php echo $data1->id; ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a></td>
				</tr>
				<?php } } ?>
				
			</thead>
		</table>
	</div>