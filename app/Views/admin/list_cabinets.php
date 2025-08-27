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
<?php  $msg = session()->getTempdata('cate_cab'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
	<div class="table-responsive">
		<div>
			<a href="<?php echo base_url(); ?>admin/save_cabinets_name_val" class="btn btn-info" style="float: right;margin: 20px 0px;">Add New</a>
		</div>
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>Cabinet Section</th>
					<th>Action</th>
				</tr>

				<?php
				if(!empty($cabinets_data))
				{
					foreach($cabinets_data as $data1)
					{
						// pr($data1);
						// var_dump($data1->id);
					//	$ckID= $data1->id;
				?>
				<tr>
					<td><?php echo $data1->cabinets_name; ?></td> 
					<?php //if($data1->id == $ckID) {?>
					<!-- <td><a href="<?php echo base_url(); ?>admin/cabinets_edit/<?php echo $data1->id; ?>">Edit</a></td> -->
					<?php //} ?>

					<?php if( $data1->id == 25){?>
					<td><a href="<?php echo base_url(); ?>admin/cabinets_edit/<?php echo $data1->id; ?>">Edit</a></td>
					<?php } else { ?>
					<td><a href="<?php echo base_url(); ?>admin/cabinets_edit/<?php echo $data1->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/cabinets_delete/<?php echo $data1->id; ?>"  onclick="return confirm('Are you sure you want to delete this record?')">Delete</a></td>
					<?php } ?>
				</tr>
				<?php } } ?>
				
			</thead>
		</table>
	</div>