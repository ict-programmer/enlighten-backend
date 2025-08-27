<style>
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.custom_order_product_description_cls{/*height: 292px;*/height: 60vh;overflow-y: scroll;}
.custom_hover_class{cursor:pointer;}
.custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
.custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
.form-group {
    margin-bottom: 2px !important;
}
.gift-wrap-option {
    background: #ffffff none repeat scroll 0 0;
    border-radius: 12px;
    box-shadow: 0 0 19px #474747;
    display: none;
    font: 400 14px/24px Helvetica,sans-serif;
    left: 15.5%;
    margin: 0;
    min-height: 500px;
    padding: 0;
    position: fixed;
	top: 12% !important;
    width: 69%;
    z-index: 999999999;
}

.shield-engraving{
    background: none repeat scroll 0 0 #333333;
    height: 100%;
    left:0;
    top:0;
    width: 100%;
    z-index: 1000;
}

.close-popup{ 
    color: #fff !important;
    float: right !important;
    font-size: 21px !important;
    font-weight: 700 !important;
    line-height: 1 !important;
	background: unset;
    border: unset;
    text-shadow: 0 1px 0 #fff; cursor: pointer !important;
    padding: 1px 9px !important;
	margin:0px !important;
	box-sizing: border-box !important;
	font: 400 14px/24px Helvetica,sans-serif !important;
}
#ModalTitle, .ModalTitle{
	font:400 14px/24px Helvetica,sans-serif;
	min-height: 48px;
	width: 100%;
	background: #367fa9;
    border-bottom: 1px solid #fff;
    border-radius: 7px 7px 0 0;
    color: #fff;
    padding: 1%;
    text-align: left;
    width: 100%;
}

#ModalButtonRow, .ModalButtonRow {
  background: #fff none repeat scroll 0 0;
  border-radius: 0 0 7px 7px;
  border-top: 1px solid #e5e5e5;
  min-height: 12.43px;
  padding: 1%;
  text-align: right;
  width: 98%;
  position:absolute;
  bottom:0;
}
#ModalButtonRow .Button {
  background: #57ad68 none repeat scroll 0 0;
  border: 1px solid #439f55;
  border-radius: 2px;
  box-shadow: 0 1px 1px rgba(255, 255, 255, 0.2) inset;
  color: #fff !important;
  cursor: pointer;
  display: inline-block;
  font-size: 14px;
  line-height: 24px !important;
  margin: 0 5px 0 0;
  opacity: 1 !important;
  padding: 4px 12px !important;
  position: relative;
  text-align: center;
  text-decoration: none;
  text-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
  text-transform: lowercase;
  white-space: nowrap;
  width: 70px;
}
.cleardiv {
    clear: both;
}
.container_chk_lbl {
   display: block;
   position: relative;
   padding-left: 35px;
   margin-bottom: 12px;
   cursor: not-allowed;
   font-size: 22px;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   user-select: none;
   }
   .container_chk_lbl input {
   position: absolute;
   opacity: 0;
   cursor: not-allowed;
   height: 0;
   width: 0;
   }
   .checkmark {
   position: absolute;
   top: 0;
   left: 0;
   height: 25px;
   width: 25px;
   background-color: yellow;
   }
   .container_chk_lbl:hover input ~ .checkmark {
   background-color: yellow;
   }
   .container_chk_lbl input:checked ~ .checkmark {
   background-color: yellow;
   }
   .checkmark:after {
   content: "";
   position: absolute;
   display: none;
   }
   .container_chk_lbl input:checked ~ .checkmark:after {
   display: block;
   }
   .container_chk_lbl .checkmark:after {
   left: 9px;
   top: 5px;
   width: 5px;
   height: 10px;
   border: solid #000;
   border-width: 0 3px 3px 0;
   -webkit-transform: rotate(45deg);
   -ms-transform: rotate(45deg);
   transform: rotate(45deg);
   }
   .container_chk_lbl {
   display: block;
   position: relative;
   padding-left: 35px;
   margin-bottom: 12px;
   cursor: not-allowed;
   font-size: 22px;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   user-select: none;
   }
   /*yellow check box*/
   .container_chk_lbl_01 {
   display: block;
   position: relative;
   padding-left: 35px;
   margin-bottom: 12px;
   cursor: not-allowed;
   font-size: 22px;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   user-select: none;
   }
   .container_chk_lbl_01 input {
   position: absolute;
   opacity: 0;
   cursor: not-allowed;
   height: 0;
   width: 0;
   }
   .container_chk_lbl_01 .checkmark {
   position: absolute;
   top: 0;
   left: 0;
   height: 25px;
   width: 25px;
   background-color: green;
   }
   .container_chk_lbl_01:hover input ~ .checkmark {
   background-color: green;
   }
   .container_chk_lbl_01 input:checked ~ .checkmark {
   background-color: green;
   }
   .container_chk_lbl_01 .checkmark:after {
   content: "";
   position: absolute;
   display: none;
   }
   .container_chk_lbl_01 input:checked ~ .checkmark:after {
   display: block;
   }
   .container_chk_lbl_01 .checkmark:after {
   left: 9px;
   top: 5px;
   width: 5px;
   height: 10px;
   border: solid #000;
   border-width: 0 3px 3px 0;
   -webkit-transform: rotate(45deg);
   -ms-transform: rotate(45deg);
   transform: rotate(45deg);
   }
   .container_chk_lbl, .container_chk_lbl_01{margin-bottom:0px; height:30px; width:25px;}
</style>
<?php
$db = \Config\Database::connect();
$this->Admin_Model = model('App\Models\Admin_Model');
?>
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content" style="padding-top:30px;">
	   <div class="row"> 
		<div class="col-md-12">
			<div class="box box-primary" style="float:left;padding: 8px 0 8px 0;    margin-bottom: 6px;">		
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header" style="padding-left:0px !important;">
					  <h3 class="box-title"><b>Bill To :</b></h3>
					</div>
					<div class="form-group">
					  Name : <?php $bill_name = json_decode($order_data['0']['bill_to_name']); echo $bill_name['0'];  ?>
					</div>
					<?php 
						$bill_address = json_decode($order_data['0']['bill_to_address']);
						$bill_city = json_decode($order_data['0']['bill_to_city']); 
						$bill_county = json_decode($order_data['0']['bill_to_county']); 
						$bill_state = json_decode($order_data['0']['bill_to_state']); 
						$bill_zipcode = json_decode($order_data['0']['bill_to_zipcode']); 
						$bill_country = json_decode($order_data['0']['bill_to_country']); 
						$ship_address = json_decode($order_data['0']['ship_to_address']);
						$ship_city = json_decode($order_data['0']['ship_to_city']); 
						$ship_county = json_decode($order_data['0']['ship_to_county']); 
						$ship_state = json_decode($order_data['0']['ship_to_state']); 
						$ship_zipcode = json_decode($order_data['0']['ship_to_zipcode']); 
						$ship_country = json_decode($order_data['0']['ship_to_country']); 
					?>
					<div class="form-group">
					  Address : <?php echo $bill_address['0'].", ".$bill_city['0'].", ".$bill_county['0'].", ".$bill_state['0'].", ".$bill_zipcode['0'].", ".$bill_country['0'];  ?>
					</div>
					<div class="form-group">
					  Email : <?php $bill_email = json_decode($order_data['0']['bill_to_email']); echo getFirstEmail($bill_email['0']);  ?>
					</div>
					<div class="form-group">
					  Phone : <?php $bill_phone = json_decode($order_data['0']['bill_to_phone']); echo $bill_phone['0'];  ?>
					</div>
				</div>
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header"  style="padding-left:0px !important;">
					  <h3 class="box-title"><b>Ship To :</b></h3>
					</div>
					<div class="form-group">
					  Name : <?php $ship_to_name = json_decode($order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?>
					</div>
					<div class="form-group">
					  Address : <?php echo $ship_address['0'].", ".$ship_city['0'].", ".$ship_county['0'].", ".$ship_state['0'].", ".$ship_zipcode['0'].", ".$ship_country['0'];  ?>
					</div>
				
					<div class="form-group">
					  Email : <?php $ship_to_email = json_decode($order_data['0']['ship_to_email']); echo getFirstEmail($ship_to_email['0']);  ?>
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
					  Order # : <?php $invoice_number = $order_data['0']['id']; echo $invoice_number;  ?>
					</div>
					<!-- <div class="form-group">
					  Purchase Order Name : <?php //$purchase_order_name = json_decode($order_data['0']['purchase_order_name']); echo $purchase_order_name['0'];  ?>
					</div> -->
						
				</div>
			</div>
		</div>	
		<div class="col-md-12">
			<div class="col-md-6" style="padding-left: 0;display:none;">
				<div class="box box-primary custom_order_product_description_cls" style="float:left;padding: 20px 0;margin-bottom:0px;">
					<div class="col-md-12" style="margin-bottom:20px;">
						<div class="col-md-6" style="padding: 0;">
							<h4 style="text-align:center" class="custom_img_name_cls"><?php $product_img_name = json_decode($order_data['0']['product_img_name']); echo $product_img_name['0'];  ?></h4>
							<img src="<?php $product_img_src = json_decode($order_data['0']['product_img_src']); echo $product_img_src['0'];  ?>" class="custom_img_url_cls custom_img_size_cls">
							
						</div>
						<div class="col-md-12" style="padding-right: 0;">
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
					<?php
					
						$replaceString = array('"',']','[','lbs');
						$finalCartWeight = str_replace($replaceString,'', $order_data['0']['cart_product_weight']);
						$product_sku = json_decode($order_data['0']['product_sku']);
						$sku = explode(',',$product_sku['0']);
						$product_weight = json_decode($order_data['0']['product_weight']);
						$weight = explode(',',$product_weight['0']);
						$product_cost = json_decode($order_data['0']['product_cost']);
						$cost = explode(',',$product_cost['0']);
						$product_cabinets_id = json_decode($order_data['0']['product_cabinets_id']);
						$cabinets_id = explode(',',$product_cabinets_id['0']);
						$count_sku = is_array($sku_val) ? count($sku_val) : 0;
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
							$cabinetInfo = $this->Admin_Model->getCabinetDetailsBySKU($cart_product1['sku']);

							if($cabinetInfo)
							{	
								$cabinetImage = @$cabinetInfo[0]->image;

								$_label = $cabinetInfo[0]->cabinet_category_name.':<br />'. $cabinetInfo[0]->label;

								if($cabinetImage)
								{
									$cabinetImage = site_url() . 'assets/admin/cabinet_img/'.$cabinetImage;
								}
								else
								{
									$cabinetImage = site_url() . 'assets/admin/cabinet_img/no-image.png';
								}

								?>
									<div class="col-md-12">
									<div class="col-md-6" style="padding: 0;">
										<img class="custom_hover_class custom_img_size_cls" src="<?php echo $cabinetImage; ?>">
									</div>
									<div class="col-md-6" style="padding-right: 0;">
										<div class="box-header">
										  <h3 class="box-title">Product Details</h3>
										</div>
										<div class="item" style="padding: 10px;">
											  <strong><?php echo $_label; ?></strong>
											  <br/>
											  <br/>
											  <p><strong>SKU:</strong> <?php echo $cart_product1['sku']; ?></p
											  <p><strong>Weight:</strong> <?php echo $cart_product1['weight']; ?></p>
											  <p><strong>Cost:</strong> <?php echo $cart_product1['cost']; ?></p>

											  <?php echo @$cabinetInfo->description; ?>
									   </div>
									</div>
								</div>
								<?php
							}
						}
					?>

					<div class="col-md-12" style="display: none;">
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
			<div class="col-lg-12" style="padding-left:0px;padding-right:0px;">

			 <div class="box box-primary custom_order_product_description_cls" style="float:left;padding: 5px 5px 5px 5px;margin-bottom:0px;">
			 	<div class="form-group">
			 	<b>Job Name</b> : <span class ="job_name"><?php  $job_name = json_decode($order_data['0']['job_name']); echo $job_name['0'];  ?></span> 
					</div>

					<table class="table table-bordered custom_cart_cls">
						<thead>
							<tr>
							  <th>Double Check Work</th>
							  <th>Cabinet Section</th>
							  <th>Cabinet Name</th>
							  <!-- <th>Cabinets Color</th>
							  <th>SKU</th> -->
							  <th>Cabinet Description</th>
							  <th>Weight</th>
							  <th>Unit Price</th>
							  <th>Total Price</th>
							  <th>Quantity</th>
							  <?php if($order_data['0']['assemble_cabinetry_charged'] > 0) 
							  { $extra_row = "<td></td>";?>
							  <th>Assemble Cost</th>
							  <?php } else { $extra_row = ""; } ?>
							</tr>
						</thead>
						<tbody>
							<?php
								$all_total = "0";
								
								$room_data = json_decode($order_data['0']['room_data']);
								foreach($room_data as $key => $val)
								{
									?><tr><th colspan="8"><?php echo $key; ?></th></tr><?php
									$sku_val = $val->product_sku;
									$weight_val = $val->product_weight;
									$cost_val = $val->product_cost;
									$cabinets_id_val = $val->product_cabinets_id;
									$checkbox_val1 = $val->checkbox_val1;
									$checkbox_val2 = $val->checkbox_val2;
									$product_name = $val->product_name;
									$cabinet_quantity = $val->product_quantity;
									$product_color = $val->product_cabinets_color;
									$product_description = $val->product_cabinets_description;
									$cabinet_tot_price = $val->product_tot_price;
									$product_assemble_cost = $val->product_assemble_cost;
									
									$count_sku = is_array($sku_val) ? count($sku_val) : 0;
									$cart_product = array();
									for($i=0;$i<$count_sku;$i++)
									{
										$cart_product[$i]['sku'] = $sku_val[$i];
										$cart_product[$i]['weight'] = $weight_val[$i];
										$cart_product[$i]['cost'] = $cost_val[$i];
										$cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
										$cart_product[$i]['product_name'] = $product_name[$i];
										$cart_product[$i]['product_quantity'] = $cabinet_quantity[$i];
										$cart_product[$i]['product_color'] = $product_color[$i];
										$cart_product[$i]['product_description'] = $product_description[$i];
										$cart_product[$i]['cabinet_tot_price'] = $cabinet_tot_price[$i];
										$cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
										$cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
										$cart_product[$i]['product_assemble_cost'] = $product_assemble_cost[$i];
									}

									foreach($cart_product as $cart_product1)
									{
										$cart_product1['product_description'] = str_replace("%39%","'",$cart_product1['product_description']);
										$cart_product1['product_description'] = str_replace('%34%','"',$cart_product1['product_description']);
										$all_total = $all_total + $cart_product1['cost'] * $cart_product1['product_quantity'];
										$q1 = "SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
										$query1 = $db->query($q1);
										$results = $query1->getResultArray();
										
										$cab_name = "SELECT * FROM cabinets_name WHERE id = '" . $results[0]['cabinets_name'] . "'";
										$cab_name_query = $db->query($cab_name);
										$cab_results = $cab_name_query->getResultArray();
										?>
											<tr>
											  <td>
											  	<label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span>
											  </td>
											  <td><?php echo $cab_results['0']['cabinets_name']; ?></td>
											  <td><?php echo $cart_product1['sku']; ?></td>
											  <td><?php echo $cart_product1['product_description']; ?></td>
											  <!-- <td><?php //echo $cart_product1['product_color']; ?></td>
											  <td><?php //echo $cart_product1['sku']; ?></td> -->
											  <td><?php echo $cart_product1['weight']." lbs"; ?></td>
											  <td><?php echo "$".$cart_product1['cost']; ?></td>
											  <td><?php echo "$".$cart_product1['cabinet_tot_price']; ?></td>
											  <td><?php echo $cart_product1['product_quantity']; ?></td>
											  <?php if($order_data['0']['assemble_cabinetry_charged'] > 0) 
											  { ?>
												<td>
												<?php 
												if($cart_product1['product_assemble_cost'] != ""){
													echo "$". number_format($cart_product1['product_assemble_cost'],2);
												} else {
													echo "N/A";
												} 
												?></td>
											  <?php } ?>	
											</tr>
										<?php
									}		
								}
								?>
						</tbody>
						<tfoot>
							<?php 
									$sales_tax_percentage = $order_data['0']['sales_tax'];
							 ?>
							<tr>
 								<th colspan="3">Sub Total</th>
 								<td></td>
								<td colspan="1"><?php echo $finalCartWeight." lbs"; ?></td>
								<td></td>
								<td colspan="1"><?php echo "$".number_format($all_total,2); ?></td>
								<td></td>
								<?php if($order_data['0']['assemble_cabinetry_charged'] > 0) 
								{ ?>
								<td colspan="1"><?php echo "$".number_format($order_data['0']['assemble_cabinetry_charged'],2); ?></td>
								<td></td>
								<?php } ?>
							</tr>
							
							<tr> 
								<th colspan="3">Fuel Charges (<?php echo $order_data['0']['fuel_charges_pertcentage']; ?>%)</th>
								<td></td>
								<td>-</td>
								<td></td>
								<td>
									<?php
										
										$fuel_charges = $order_data['0']['fuel_charges'];

										if($fuel_charges > 0){
											echo "$".$fuel_charges;
										} else {
											echo "N/A";
										}
									?>
								</td>
								<td></td>
								<td></td>
								<?php echo $extra_row;?>
							</tr>
							
							<?php 
								if($order_data['0']['assemble_cabinetry_charged'] > 0) 
								{
									$assembly_charges = $order_data['0']['assemble_cabinetry_charged'];	
							?>
								<tr> 
									<th colspan="3">Cabinetry Assembly Cost</th>
									<td></td>
									<td>-</td>
									<td></td>
									<td>
										<?php
										echo "$".number_format((float)$assembly_charges, 2, '.', '');
										?>
									</td>
									<td></td>
									<?php echo $extra_row;?>
								</tr>
							<?php 
								} else {
									$assembly_charges = 0;
								}	
							?>

							<tr> 
								<th colspan="3">Sales Tax (<?php echo $sales_tax_percentage; ?>%)</th>
								<td></td>
								<td>-</td>
								<td></td>
								<td>
									<?php
										/* if($order_data['0']['id'] > 751){
											$sales_tax_tot = $all_total + $order_data['0']['shipping_cost']  + $assembly_charges + $fuel_charges;
										} else {
											$sales_tax_tot = $all_total;	
										}
										$sales_tax =  ( ( $sales_tax_tot * $sales_tax_percentage) / 100); */

										$sales_tax = number_format((float)$order_data['0']['tax'], 2, '.', '');

										echo "$".$sales_tax;
									?>
								</td>
								<td></td>
								<?php echo $extra_row;?>
							</tr>

							<?php if($order_data['0']['is_shipping_quote']==1){?>
									<tr> 
										<th colspan="8">Shipping Charges</th>
										
									</tr>
							<?php
								$shipping_charges_arr = json_decode($order_data['0']['shipping_charges_arr']);
								foreach($shipping_charges_arr as $kk => $vv){
									if($vv > 0){
							?>	
								<tr> 
									<th colspan="3"><?php echo $kk; ?></th>
									<td></td>
									<td colspan="1">-</td>
									<td></td>
									<td colspan="1"><?php echo "$".number_format((float)$vv, 2, '.', ''); ?></td>
									<td></td>
									<?php echo $extra_row;?>
								</tr>
							<?php } }  ?>		
							
							<?php } else {?>
									<tr> 
										<th colspan="3">Shipping Charges</th>
										<td></td>
										<td colspan="1">-</td>
										<td></td>
										<td colspan="1"><?php if($order_data['0']['shipping_cost'] == "Provide me with shipping amount via email/phone") { echo "<b>TBD</b>"; }else{ echo '$'.$order_data['0']['shipping_cost']; } ?></td>
										<td></td>
										<?php echo $extra_row;?>
									</tr>
							<?php } ?>
							<?php 
								$credit_charges = getCreditCardCharges(); 
								if($order_data['0']['order_payment_type'] == "Credit Card"){
							?>
							<tr> 
								<th colspan="3">Credit Card Charges(<?php echo $credit_charges['option_value']."%"; ?>)</th>
								<td></td>
								<td>-</td>
								<td></td>
								<td>
									<?php
										echo "$".number_format((float)$order_data['0']['credit_card_charges'], 2, '.', '');
									?>
								</td>
								<td></td>
								<?php echo $extra_row;?>
							</tr>
							<?php } ?>
							
							<?php 
								if($order_data['0']['order_payment_type'] == "ACH"){
							?>
							<tr> 
								<th colspan="3">ACH Charges</th>
								<td></td>
								<td>-</td>
								<td></td>
								<td>
									<?php
										echo "$".number_format((float)$order_data['0']['ach_charges'], 2, '.', '');
									?>
								</td>
								<td></td>
								<?php echo $extra_row;?>
							</tr>
							<?php } ?>
							
							<?php 
								if($order_data['0']['order_payment_type'] == "Debit Card"){
							?>
							<tr> 
								<th colspan="3">Debit Card Charges</th>
								<td></td>
								<td>-</td>
								<td></td>
								<td>
									<?php
										echo "$".number_format((float)$order_data['0']['debit_card_charges'], 2, '.', '');
									?>
								</td>
								<td></td>
								<?php echo $extra_row;?>
							</tr>
							<?php } ?>
							
							<tr> 
								<th colspan="3">Grand Total</th>
								<td></td>
								<td colspan="1"><?php echo $finalCartWeight."lbs"; ?></td>
								<td></td>
								<td>
									<?php 
										$grand_total = (float)$all_total + (float)$sales_tax + (float)$order_data['0']['shipping_cost'] + (float)$assembly_charges + (float)$order_data['0']['credit_card_charges'] + (float)$order_data['0']['ach_charges'] + (float)$order_data['0']['debit_card_charges'] + (float)$fuel_charges;

										echo "$".number_format($grand_total,2);
									?>
								</td>
								<td></td>
								<?php echo $extra_row;?>
							</tr>
							 
							 
						</tfoot>
					</table>
					<div class="form-group">
			 			<b>Comment</b> : <span class ="order_comment_cls"><?php  $order_comment = json_decode($order_data['0']['order_comment']); echo $order_comment['0'];  ?></span> 
					</div>
					<div class="form-group">
			 			<b>Payment Method</b> : <?php echo ucwords($order_data['0']['order_payment_type']); ?> 
					</div>
					<div style="float: right">
					<?php if($order_data['0']['status'] == "COMPLETED"){?>
									<input type="button" class="btn btn-primary" onclick="claims_order()" value="Claim" >
						<?php } else { ?>
									<input type="button" class="btn" value="Claim" style = "cursor: default;" >
						<?php } ?>
 					</div>		 
			  </div>
			</div>  
		</div>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
</div>
<div id="gift-wrap-option" class="gift-wrap-option" style="display:none;">
	<form action="<?php echo base_url(); ?>admin/insert_claims_order" method="post" enctype="multipart/form-data">
		<div id="ModalTitle">
			<div class="title" style="width:30%; float: left;">Claims Order</div>
			<button id="popupBoxCloseengraving" class="close-popup" type="button"><span aria-hidden="true">&times;</span></button>
		</div>
		<div class="job_name" style="margin:10px 15px;">
			<b>Job Name</b> : <?php  $job_name = json_decode($order_data['0']['job_name']); echo $job_name['0'];  ?>
		</div>
		<div class="file-addon-wrap" style="padding:10px;height: 400px;overflow-y: scroll;">
			<?php	
				$id = service('request')->getUri()->getSegment(3); 
				$q1 = "SELECT * FROM my_orders WHERE id = " . $id;
				$query1 = $db->query($q1);
				$results = $query1->getResultArray();
			?>
			<table class="table table-bordered custom_cart_cls">
				<thead>
					<tr>
					  <th>Select Product</th>
					  <th>Double Check Work</th>	 
					  <th>Cabinet Section</th>
					  <th>Cabinet Name</th>
					  <!-- <th>Cabinets Color</th>
					  <th>SKU</th> -->
					  <th>Cabinet Description</th>
					  <th>Weight</th>
					  <th>Price</th>
					  <th>Image</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$all_total = "0";
						
						$room_data = json_decode($results['0']['room_data']);
						foreach($room_data as $key => $val)
						{
							?><tr><th colspan="7"><?php echo $key; ?></th></tr><?php
							$sku_val = $val->product_sku;
							$weight_val = $val->product_weight;
							$cost_val = $val->product_cost;
							$cabinets_id_val = $val->product_cabinets_id;
							$checkbox_val1 = $val->checkbox_val1;
							$checkbox_val2 = $val->checkbox_val2;
 							$product_name = $val->product_name;
 							$product_color = $val->product_cabinets_color;
 							$product_description = $val->product_cabinets_description;

							$count_sku = is_array($sku_val) ? count($sku_val) : 0;
							$cart_product = array();
							for($i=0;$i<$count_sku;$i++)
							{
								$cart_product[$i]['room'] = $key;
								$cart_product[$i]['sku'] = $sku_val[$i];
								$cart_product[$i]['weight'] = $weight_val[$i];
								$cart_product[$i]['cost'] = $cost_val[$i];
								$cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
								$cart_product[$i]['product_name'] = $product_name[$i];
								$cart_product[$i]['product_color'] = $product_color[$i];
								$cart_product[$i]['product_description'] = $product_description[$i];
								$cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
								$cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
							}
							$a=0;
							foreach($cart_product as $cart_product1)
							{
								$cart_product1['product_description'] = str_replace("%39%","'",$cart_product1['product_description']);
								$cart_product1['product_description'] = str_replace('%34%','"',$cart_product1['product_description']);
								$all_total = $all_total + $cart_product1['cost'];
								$q1 = "SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
								$query1 = $db->query($q1);
								$results = $query1->getResultArray();
								
								$cab_name = "SELECT * FROM cabinets_name WHERE id = '" . $results[0]['cabinets_name'] . "'";
								$cab_name_query = $db->query($cab_name);
								$cab_results = $cab_name_query->getResultArray();
								
								?>
									<tr>
										<td><input type="checkbox" name="get_select_checkbox_val[]" value='<?php echo json_encode($cart_product[$a]); ?>' /></td>	 
										<td><label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span></td>	 
										<td><?php echo $cab_results['0']['cabinets_name']; ?></td>
										<td><?php echo $cart_product1['sku']; ?></td>
										<td><?php echo $cart_product1['product_description']; ?></td> 
										<!-- <td><?php //echo $cart_product1['product_color']; ?></td>
										<td><?php //echo $cart_product1['sku']; ?></td> -->
										<td><?php echo $cart_product1['weight']." lbs"; ?></td>
										<td><?php echo "$".$cart_product1['cost']; ?></td>
										<td>
											<i class="fa fa-camera custom_camera_cls" data-attr="select_claim_product_img_<?php echo $cart_product1['sku']; ?>"></i>
											<input type="file" multiple name="claims_order_image_<?php echo $cart_product1['sku']; ?>[]" style="display:none;" id="select_claim_product_img_<?php echo $cart_product1['sku']; ?>" accept=".jpg, .jpeg, .png, .gif">
										</td>
									</tr>
								<?php
							$a++; }		
						}	
					?>
				</tbody>
			</table>
			<div class="form-group"> 
				Message : <textarea class="form-control" rows="2" placeholder="" name="claims_order_message"></textarea>
			</div>
			<!--<div class="form-group"> 
				Image : <input type="file" name="claims_order_image[]" class="form-control" multiple/>
			</div>-->
		</div>
		<div id="ModalButtonRow" style="background-color: rgb(255, 255, 255);">  
			<input type="hidden" name="claims_order_id" value="<?php echo $id; ?>" />
			<input type="hidden" name="claims_order_user_id" value="<?php echo session()->get('logged_in')['userid']; ?>" />
			<input value="Submit" class="Button" style="background-color: #367fa9;" type="submit">
			<div class="cleardiv"></div>
		</div>
	</form>	
</div>
<div class="shield-engraving"></div>