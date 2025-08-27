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
<?php  
$msg_insert = session()->getTempdata('catalouge_insert'); 
$msg_delete = session()->getTempdata('catalouge_delete'); 
$msg_update = session()->getTempdata('catalouge_update');
if($msg_insert){?>
<div class="message">
    <?php echo $msg_insert;?>
</div>
<?php }

if($msg_delete){?>
<div class="message">
    <?php echo $msg_delete;?>
</div>
<?php }

if($msg_update){?>
<div class="message">
    <?php echo $msg_update;?>
</div>
<?php } ?>

	<div class="table-responsive">
		<div>
			<a href="<?php echo base_url(); ?>admin/save_catalogue" class="btn btn-info" style="float: right;margin: 20px 0px;">Add New</a>
		</div>
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>Catalog Name</th>
					<th>Image</th>
					<th>Catalog PDF</th>
					<th>Action</th>
				</tr>

				<?php
				$total = count($catalogues_data);
				if(!empty($catalogues_data))
				{
					foreach($catalogues_data as $data1)
					{

				?>
				<tr>
					<td><?php echo $data1['name']; ?></td> 
					<td>
						<?php
                            if($data1['image']){
                        ?>
                                <img src="<?php echo base_url()."/assets/admin/catalogue_img/".$data1['image'];?>" height ="100px" width="100px" />
                        <?php
                            }
                        ?>
					</td> 
					<td><a href="<?php echo base_url()."admin/view_catalog_pdf_admin/".$data1['id'];?>"><?php echo $data1['cata_pdf']; ?></a></td>
					<?php if($total == 1 || $total < 1) { ?>
						<td><a href="<?php echo base_url(); ?>admin/catalogue_edit/<?php echo $data1['id']; ?>">Edit</a></td>
					<?php } else { ?>
						<td><a href="<?php echo base_url(); ?>admin/catalogue_edit/<?php echo $data1['id']; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/catalogue_delete/<?php echo $data1['id']; ?>"  onclick="return confirm('Are you sure you want to delete this catalog?')">Delete</a></td>
					<?php } ?>	
				</tr>
				<?php } } ?>
				
			</thead>
		</table>
	</div>