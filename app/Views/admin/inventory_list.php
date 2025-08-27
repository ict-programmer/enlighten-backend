<style>
#form1{width: 100%;float: right;}
#inventory_pagination_search{width: 100% !important;}
</style>
<h2>Inventory List</h2>

<div class="table-responsive">
	<div class="row">
        <div class="col-md-12">
        <?php 
		$search_val = service('request')->getUri()->getSegment(3);
        $attr = array("class" => "form-horizontal", "role" => "form", "id" => "form1", "name" => "form1");
        echo form_open("admin/manage_inventory_list", $attr);?>
            <div class="form-group">
                <div class="col-md-2" style="float: right;"> 
                    <input id="btn_search" name="btn_search" type="submit" class="btn btn-danger" value="Search" />
                </div>
				<div class="col-md-6" style="float: right;">
                    <input class="form-control" id="inventory_pagination_search" name="inventory_pagination_search" placeholder="Search for Book Name..." type="text" value="<?php if($search_val != "" and  $search_val != "NIL"){ echo $search_val; }else{ echo $search; } ?>" style="width: 100% !important;" />
                </div>
            </div>
        <?php echo form_close(); ?>
        </div>
    </div>
	
	<div class="row">
        <div class="col-md-12">
			<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th>ID</th>
						<th>Title</th>
						<th>Description</th>
						<th>Sku</th>
						<th>Price</th>
						<th>Image</th>
						<th>Action</th>
					</tr>

					<?php
					if(!empty($inventorylist))	
					{
						foreach($inventorylist as $data)
							{ 
							?>
							<tr>
								<td><?php echo $data->id; ?></td>
								<td><?php echo $data->name; ?></td>
								<td><?php echo $data->description; ?></td>
								<td><?php echo $data->sku; ?></td>
								<td><?php echo $data->price; ?></td>
								<td><img style="width:50px;" src="<?php echo base_url(); ?>assets/admin/inventory_img/<?php echo $data->image; ?>" /></td>
								<td><a href="<?php echo base_url(); ?>admin/inventory_edit/<?php echo $data->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/inventory_delete/<?php echo $data->id; ?>">Delete</a></td>
							</tr>
						<?php }
					}else{
						if(!empty($data_inventory))				
						{
							foreach($data_inventory as $data)
							{ ?>
								<tr>
									<td><?php echo $data->id; ?></td>
									<td><?php echo $data->name; ?></td>
									<td><?php echo $data->description; ?></td>
									<td><?php echo $data->sku; ?></td>
									<td><?php echo $data->price; ?></td>
									<td><img style="width:50px;" src="<?php echo base_url(); ?>assets/admin/inventory_img/<?php echo $data->image; ?>" /></td>
									<td><a href="<?php echo base_url(); ?>admin/inventory_edit/<?php echo $data->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/inventory_delete/<?php echo $data->id; ?>">Delete</a></td>
								</tr>
							<?php }
						}		
					}	
					?>
				</thead>
			</table>
		</div>
	</div>	
	
	<div class="row">
        <div class="col-md-12">
            <?php 
				if(!empty($pagination))
				{
					echo $pagination; 
				}	
			?>
        </div>
    </div>
</div>