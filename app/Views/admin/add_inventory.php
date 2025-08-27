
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
<form action="<?php echo base_url(); ?>admin/inventory_insert" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Inventory</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Title</label>
							<input name="inventory_title" type="text" class="form-control" />
						</div>
						<div class="form-group">
							<label>Description</label>
							<textarea name="inventory_description" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>Sku</label>
							<input name="inventory_sku" type="text" class="form-control" />
						</div>
						<div class="form-group">
							<label>Price</label>
							<input name="inventory_price" type="text" class="form-control" />
						</div>
						<div class="form-group">
							<label>Image</label>
							<input name="inventory_image" type="file" class="form-control" />
						</div>
						<div class="form-group">
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>