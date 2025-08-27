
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
<form action="<?php echo base_url(); ?>admin/inventory_update" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Edit Inventory</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Title</label>
							<input name="update_inventory_title" type="text" class="form-control" value="<?php echo $select_inventory_data['0']->name; ?>"/>
						</div>
						<div class="form-group">
							<label>Description</label>
							<textarea name="update_inventory_description" class="form-control"><?php echo $select_inventory_data['0']->description; ?></textarea>
						</div>
						<div class="form-group">
							<label>Sku</label>
							<input name="update_inventory_sku" type="text" class="form-control" value="<?php echo $select_inventory_data['0']->sku; ?>"/>
						</div>
						<div class="form-group">
							<label>Price</label>
							<input name="update_inventory_price" type="text" class="form-control" value="<?php echo $select_inventory_data['0']->price; ?>"/>
						</div>
						<div class="form-group">
							<label>Image</label>
							<input name="update_inventory_image" type="file" class="form-control"/><img src="<?php echo base_url(); ?>assets/admin/inventory_img/<?php echo $select_inventory_data['0']->image; ?>" style="width:50px;">
							<input type="hidden" name="old_img" value="<?php echo $select_inventory_data['0']->image; ?>" />
						</div>
						<div class="form-group">
							<input type="hidden" name="edit_id" value="<?php echo $select_inventory_data['0']->id; ?>" />
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>