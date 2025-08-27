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
<form action="<?php echo base_url(); ?>admin/cabinets_product_update" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">Add Cabinets Product</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Select Cabinet Name</label>
							<select class="form-control" name="update_select_cabinet_val">
								<option value="">Select</option>
								<?php
									$q1="SELECT * from cabinets_name";
									$query1 =$this->db->query($q1);
									$results = $query1->result_array();

									foreach ($results as $value) 
									{
								?>
									<option <?php if($edit_cabinets_product_val['0']->cabinets_name == $value['id']){ echo "selected"; } ?> value="<?php echo $value['id'];  ?>"><?php echo $value['cabinets_name'];  ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="form-group">
							<label>Label</label>
							<input name="update_cabinets_product_label" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->label; ?>"/>
						</div>
						<div class="form-group">
							<label>SKU</label>
							<input name="update_cabinets_product_sku" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->sku; ?>"/>
						</div>
						<div class="form-group">
							<label>Weight</label>
							<input name="update_cabinets_product_weight" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->weight; ?>"/>
						</div>
						<div class="form-group">
							<label>Cost</label>
							<input name="update_cabinets_product_cost" type="text" class="form-control" value="<?php echo $edit_cabinets_product_val['0']->cost; ?>"/>
						</div>
						<div class="form-group">
							<label>Description</label>
							<textarea name="update_cabinets_product_description" class="form-control"><?php echo $edit_cabinets_product_val['0']->description; ?></textarea>
						</div>
						<div class="form-group">
							<input type="hidden" name="edit_id" value="<?php echo $edit_cabinets_product_val['0']->id; ?>" />
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>