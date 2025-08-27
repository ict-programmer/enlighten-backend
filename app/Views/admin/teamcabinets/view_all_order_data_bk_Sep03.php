<style>
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.custom_order_product_description_cls{height: 292px;overflow-y: scroll;}
.custom_hover_class{cursor:pointer;}
.custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
.custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
</style>
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content">
	   <div class="row"> 
		<div class="col-md-12">
			<div class="box box-primary" style="float:left;padding: 8px 0 8px 0;">		
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header">
					  <h3 class="box-title">Bill To :</h3>
					</div>
					<div class="form-group">
					  Name : <?php $bill_name = json_decode($order_data['0']['bill_to_name']); echo $bill_name['0'];  ?>
					</div>
					<div class="form-group">
					  Address : <?php $bill_address = json_decode($order_data['0']['bill_to_address']); echo $bill_address['0'];  ?>
					</div>
					<div class="form-group">
					  Email : <?php $bill_email = json_decode($order_data['0']['bill_to_email']); echo $bill_email['0'];  ?>
					</div>
					<div class="form-group">
					  Phone : <?php $bill_phone = json_decode($order_data['0']['bill_to_phone']); echo $bill_phone['0'];  ?>
					</div>
				</div>
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header">
					  <h3 class="box-title">Ship To :</h3>
					</div>
					<div class="form-group">
					  Name : <?php $ship_to_name = json_decode($order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?>
					</div>
					<div class="form-group">
					  Address : <?php $ship_to_address = json_decode($order_data['0']['ship_to_address']); echo $ship_to_address['0'];  ?>
					</div>
					<div class="form-group">
					  Email : <?php $ship_to_email = json_decode($order_data['0']['ship_to_email']); echo $ship_to_email['0'];  ?>
					</div>
					<div class="form-group">
					  Phone : <?php $ship_to_phone = json_decode($order_data['0']['ship_to_phone']); echo $ship_to_phone['0'];  ?>
					</div>
				</div>
				<div class="col-md-4">
					<div class="box-header">
					  <h3 class="box-title"> </h3>
					</div>
					<div class="form-group">
					  Purchase Order Name : <?php $purchase_order_name = json_decode($order_data['0']['purchase_order_name']); echo $purchase_order_name['0'];  ?>
					</div>
					<div class="form-group">
					  Invoice Number : <?php $invoice_number = json_decode($order_data['0']['invoice_number']); echo $invoice_number['0'];  ?>
					</div>
				</div>
			</div>
		</div>	
		<div class="col-md-12">
			<div class="col-md-6" style="padding-left: 0;">
				<div class="box box-primary custom_order_product_description_cls" style="float:left;padding: 20px 0;">
					<div class="col-md-12" style="margin-bottom:20px;">
						<div class="col-md-6" style="padding: 0;">
							<h4 style="text-align:center" class="custom_img_name_cls"><?php $product_img_name = json_decode($order_data['0']['product_img_name']); echo $product_img_name['0'];  ?></h4>
							<img src="<?php $product_img_src = json_decode($order_data['0']['product_img_src']); echo $product_img_src['0'];  ?>" class="custom_img_url_cls custom_img_size_cls">
							
						</div>
						<div class="col-md-6" style="padding-right: 0;">
							<div class="box-header">
							  <h3 class="box-title">Inventory Form</h3>
							</div>
							  <div class="box-body">
								<div class="form-group">
								  <label for="exampleInputEmail1">Inventory : </label>
								  <?php $inventory_val = json_decode($order_data['0']['inventory_val']); echo $inventory_val['0'];  ?>
								</div>
							  </div><!-- /.box-body -->
							
						</div>
					</div>
					<div class="col-md-12">
						<div class="col-md-6" style="padding: 0;">
							<img class="custom_hover_class custom_img_size_cls" src="<?php $product_img_src = json_decode($order_data['0']['product_img_src']); echo $product_img_src['0'];  ?>">
						</div>
						<div class="col-md-6" style="padding-right: 0;">
							<div class="box-header">
							  <h3 class="box-title">Product Details</h3>
							</div>
							<div class="item" style="padding: 10px;">
								  <a href="#" class="name">
										<?php $product_img_name = json_decode($order_data['0']['product_img_name']); echo $product_img_name['0'];  ?>
								  </a>
								  <br/>
								 <?php $product_description_val = json_decode($order_data['0']['product_description_val']); echo $product_description_val['0'];  ?>
						   </div>
						   <input type="hidden" name="product_description_val" value="There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour">
						</div>
					</div>
				</div>	
			</diV>
			<div class="col-lg-6" style="padding-left:0px;">
			 <div class="box box-primary" style="float:left;padding: 5px 5px 5px 5px;">
					<table class="table table-bordered custom_cart_cls">
						<thead>
							<tr>
							  <th>SKU</th>
							  <th>Weight</th>
							  <th>Cost</th>
							  <th>Cabinets Name</th>
							</tr>
						</thead>
						<tbody>
							<?php
								$all_total = "0";
								$product_sku = json_decode($order_data['0']['product_sku']);
								$sku = explode(',',$product_sku['0']);
								$product_weight = json_decode($order_data['0']['product_weight']);
								$weight = explode(',',$product_weight['0']);
								$product_cost = json_decode($order_data['0']['product_cost']);
								$cost = explode(',',$product_cost['0']);
								$product_cabinets_id = json_decode($order_data['0']['product_cabinets_id']);
								$cabinets_id = explode(',',$product_cabinets_id['0']);
								$count_sku = count($sku);
								$cart_product = array();
								for($i=0;$i<$count_sku;$i++)
								{
									$cart_product[$i]['sku'] = $sku[$i];
									$cart_product[$i]['weight'] = $weight[$i];
									$cart_product[$i]['cost'] = $cost[$i];
									$cart_product[$i]['cabinets_id'] = $cabinets_id[$i];
								}
								foreach($cart_product as $cart_product1)
								{
									$all_total = $all_total + $cart_product1['cost'];
									$q1="SELECT * from cabinets_name where id = '".$cart_product1['cabinets_id']."'";
									$query1 =$this->db->query($q1);
									$results = $query1->result_array();
							?>
							<tr>
							  <td><?php echo $cart_product1['sku']; ?></td>
							  <td><?php echo $cart_product1['weight']; ?></td>
							  <td><?php echo $cart_product1['cost']; ?></td>
							  <td><?php echo $results['0']['cabinets_name']; ?></td>
							</tr>
							<?php } ?>
						</tbody>
						<tfoot>
							<tr>
								<th colspan="2"></th>
								<th>Total</th>
								<th><?php echo $all_total; ?></th>
							</tr>
							<!--<tr>
								<th colspan="2" rowspan="3"></th>
								<th>S/H</th>
								<th></th>
							</tr>
							<tr>
								<th>Tx</th>
								<th></th>
							</tr>
							<tr>
								<th>Th</th>
								<th></th>
							</tr>-->
						</tfoot>
					</table>
			  </div>
			</div>  
		</div>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
</div>