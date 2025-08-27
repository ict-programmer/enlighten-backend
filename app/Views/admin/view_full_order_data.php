
<h2>View Order Details</h2>
<?php
	$db = \Config\Database::connect();
	$product_cabinets_id = json_decode($order_data['0']['product_cabinets_id']);
	$explode_val = explode(',',$product_cabinets_id['0']);
	$val = array();
	foreach($explode_val as $explode_val1)
	{
		$query = $db->table('cabinets_name')
                ->select('cabinets_name')
                ->where('id', $explode_val1)
                ->get();
		$result = $query->getRowArray();
		    if ($result) {
				$val[] = $result['cabinets_name'];
			}
	}
?>
<style>
#data-listing tr th{width:32%;}
.form-group {
    margin-bottom: 2px !important;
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
<div class="bck_btn">
    <a  href="<?php echo base_url().'admin/'.$url_back; ?>" class="btn btn-info" style="float: right;margin: -39px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<?php /* ?><div class="col-xs-12">
	<div class="col-xs-6">
		<div class="table-responsive">
			<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
				<thead>
					<tr>
						<th>Bill Name</th>
						<td><?php $bill_name = json_decode($order_data['0']['bill_to_name']); echo $bill_name['0'];  ?></td>
					</tr>
					<tr>
						<th>Bill Address</th>
						<td><?php $bill_address = json_decode($order_data['0']['bill_to_address']); echo $bill_address['0'];  ?></td>
					</tr>
					<tr>
						<th>Bill Email</th>
						<td><?php $bill_email = json_decode($order_data['0']['bill_to_email']); echo $bill_email['0'];  ?></td>
					</tr>
					<tr>
						<th>Bill Phone</th>
						<td><?php $bill_phone = json_decode($order_data['0']['bill_to_phone']); echo $bill_phone['0'];  ?></td>
					</tr>
					<tr>
						<th>Ship Name</th>
						<td><?php $ship_to_name = json_decode($order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?></td>
					</tr>
					<tr>
						<th>Ship Address</th>
						<td><?php $ship_to_address = json_decode($order_data['0']['ship_to_address']); echo $ship_to_address['0'];  ?></td>
					</tr>
					<tr>
						<th>Ship Email</th>
						<td><?php $ship_to_email = json_decode($order_data['0']['ship_to_email']); echo $ship_to_email['0'];  ?></td>
					</tr>
					<tr>
						<th>Ship Phone</th>
						<td><?php $ship_to_phone = json_decode($order_data['0']['ship_to_phone']); echo $ship_to_phone['0'];  ?></td>
					</tr>
					<tr>
						<th>Purchase Order Name</th>
						<td><?php $purchase_order_name = json_decode($order_data['0']['purchase_order_name']); echo $purchase_order_name['0'];  ?></td>
					</tr>
					<tr>
						<th>Invoice Number</th>
						<td><?php $invoice_number = json_decode($order_data['0']['invoice_number']); echo $invoice_number['0'];  ?></td>
					</tr>
					<tr>
						<th>Product Name</th>
						<td><?php $product_img_name = json_decode($order_data['0']['product_img_name']); echo $product_img_name['0'];  ?></td>
					</tr>
					<tr>
						<th>Prouct Image</th>
						<td><img src="<?php $product_img_src = json_decode($order_data['0']['product_img_src']); echo $product_img_src['0'];  ?>" style="width:auto;height:75px;"></td>
					</tr>
					<tr>
						<th>Inventory</th>
						<td><?php $inventory_val = json_decode($order_data['0']['inventory_val']); echo $inventory_val['0'];  ?></td>
					</tr>
					<tr>
						<th>Product Details</th>
						<td><?php $product_description_val = json_decode($order_data['0']['product_description_val']); echo $product_description_val['0'];  ?></td>
					</tr>
					<tr>
						<th>Cart Product Sku</th>
						<td><?php $product_sku = json_decode($order_data['0']['product_sku']); echo $product_sku['0'];  ?></td>
					</tr>
					<tr>
						<th>Cart Product Weight</th>
						<td><?php $product_weight = json_decode($order_data['0']['product_weight']); echo $product_weight['0'];  ?></td>
					</tr>
					<tr>
						<th>Cart Product Cost</th>
						<td><?php $product_cost = json_decode($order_data['0']['product_cost']); echo $product_cost['0'];  ?></td>
					</tr>
					<tr>
						<th>Cart Product Cabinets Name</th>
						<td><?php echo implode(",",$val);  ?></td>
					</tr>
					<tr>
						<th>Cart Total</th>
						<td><?php $all_cart_total = json_decode($order_data['0']['all_cart_total']); echo $all_cart_total['0'];  ?></td>
					</tr>
				</thead>
			</table>

		</div>
	</div>
</div><?php */ ?>	

<div class="table-responsive">
	<div class="col-md-12" style="border: 1px solid #000;">
		<div class="col-md-6">
			<div class="box-header">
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
				  Email : <?php 
				  $bill_email = json_decode($order_data['0']['bill_to_email']); 
					  echo getFirstEmail($bill_email['0']);  ?>					
			</div>
			<div class="form-group">
				  Phone : <?php 
				  $bill_phone = json_decode($order_data['0']['bill_to_phone']); 
					  echo $bill_phone['0'];  ?>					
			</div>
		</div>
		<div class="col-md-6" style="border-left: 1px solid #000;">
		  <div class="col-md-12">
			  <div class="col-md-9">
				<div class="box-header">
				  <h3 class="box-title"><b>Ship To :</b></h3>
				</div>
				<div class="form-group">
					  Name : <?php $ship_to_name = json_decode($order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?>					
				</div>
				<div class="form-group">
						  Address : <?php echo $ship_address['0'].", ".$ship_city['0'].", ".$ship_county['0'].", ".$ship_state['0'].", ".$ship_zipcode['0'].", ".$ship_country['0'];  ?>
				</div>
				<div class="form-group">
					  Email : <?php $ship_to_email = json_decode($order_data['0']['ship_to_email']); 
							echo getFirstEmail($ship_to_email['0']);  ?>					
				</div>
				<div class="form-group">
					  Phone : <?php $ship_to_phone = json_decode($order_data['0']['ship_to_phone']); echo $ship_to_phone['0'];  ?>					
				</div>
			</div>
			<div class="col-md-3">
				<div class="box-header">
				  <h3 class="box-title"><b>Order #:</b> <?php echo $order_data['0']['id']; ?></h3>
				</div>
			</div>
			<?php
			 $orderStatus ="";
			 $orderType ="";
			 $where	= array('orders_id' => $order_data['0']['id']);
			 $field	= "id";
			 // check is stock check order
			 $tableStock = "is_stock_check";							
			 $orderIDStock = commonQueryForgetData($tableStock,$field,$where);
			 
			 // check is shipping quote order
			 $tableShippingQuote= "my_shipping_quotes";										
			 $orderIDShippingQuote = commonQueryForgetData($tableShippingQuote,$field,$where);
			 
			 // check is quote order
			 $tableQuote = "my_quote";												
			 $orderIDQuote = commonQueryForgetData($tableQuote,$field,$where);
			 
			 if(!empty($orderIDStock) && $orderIDStock > 0){
				 $orderStatus = $orderIDStock;
				 $orderType = "SC #:";
			 }
			 if(!empty($orderIDShippingQuote) && $orderIDShippingQuote > 0){
				 $orderStatus = $orderIDShippingQuote;
				 $orderType = "SQ #:";
			 }
			 if(!empty($orderIDQuote) && $orderIDQuote > 0){
				 $orderStatus = $orderIDQuote;
				 $orderType = "Q #:";
			 }
			 $userCompanyName = !empty(getUserCompanyName($order_data['0']['user_id'])) ? getUserCompanyName($order_data['0']['user_id']) : "N/A";

             //if(!empty($orderStatus) && !empty($orderType)){			 
			?>
			<div class="col-md-3">
				<div class="box-header">
				  <h3 class="box-title"><b><?php echo $orderType; ?></b> <?php echo $orderStatus; ?></h3>
				</div>
			</div>
			 <?php //} ?>
		 </div>
		</div>
	</div>
	<div class="col-md-12" style="border-bottom: 1px solid #000;border-left: 1px solid #000;border-right: 1px solid #000;">
		<div class="company_name_cls" style="padding: 8px 20px;">
 			<b>Company Name</b> : <?php echo $userCompanyName;  ?>
	 	</div>
		<div class="job_name_cls" style="padding: 8px 20px;">
 			<b>Job Name</b> : <?php $job_name = json_decode($order_data['0']['job_name']); echo $job_name['0'];  ?>
	 	</div>
 		<div class="col-md-12" style="padding: 10px 20px;">
			<table class="table table-bordered custom_cart_cls">
				<thead>
					<tr>
					  <th>Double Check Work</th>	
					  <th>Cabinet Section</th>
					  <th>Cabinet Name</th>
					  <th>Cabinet Description</th>
					  <!-- <th>Cabinets Color</th>
					  <th>SKU</th> -->	
					  <th>Weight</th>
					  <th>Unit Price</th>
					  <th>Total Price</th>
					  <th>Quantity</th>
					  <?php if($order_data['0']['assemble_cabinetry_charged'] > 0) 
						{ $extra_row ="<td></td>";?>
					  <th>Assemble Cost</th>
					  <?php } else { $extra_row = ""; } ?>
					</tr>
				</thead>
				<tbody>
					<?php
						$all_total = "0";
						
						$replaceString = array('"',']','[','lbs');
						$finalCartWeight = str_replace($replaceString,'', $order_data['0']['cart_product_weight']);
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
								$all_total = $all_total + $cart_product1['cost'] * $cart_product1['product_quantity'];
								$q1=$db->table('cabinets_product')
								   ->where('sku', $cart_product1['sku'])
								   ->get();
								$results = $q1->getRowArray();
								
								$cab_name=$db->table('cabinets_name')
										   ->where('id', $results['0']['cabinets_name'])
										   ->get();
								$cab_results =$cab_name->getRowArray();
								$cart_product1['product_description'] = str_replace("%39%","'",$cart_product1['product_description']);
								$cart_product1['product_description'] = str_replace('%34%','"',$cart_product1['product_description']);
								?>
									<tr>
									  <td>
									    <label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span>
									  </td>	
									  <td><?php echo $cab_results['0']['cabinets_name']; ?></td>
									  <td><?php echo $cart_product1['sku']; ?></td>
									  <td><?php echo $cart_product1['product_description']; ?></td>
  									 <!--  <td><?php //echo $cart_product1['product_color']; ?></td>
									  <td><?php //echo $cart_product1['sku']; ?></td> -->
									  <td><?php echo $cart_product1['weight']." lbs"; ?></td>
									  <td><?php echo "$".$cart_product1['cost']; ?></td>
									  <td><?php echo "$".$cart_product1['cabinet_tot_price']; ?></td>
									  <td><?php echo $cart_product1['product_quantity']; ?></td>
									  <?php if($order_data['0']['assemble_cabinetry_charged'] > 0) { ?>
									  <td><?php  
									    if($cart_product1['product_assemble_cost'] != "")
										{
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
						<td><?php echo $finalCartWeight." lbs";?></td>
						<td></td>
						<td colspan="1"><?php echo "$".number_format($all_total,2); ?></td>
						<td></td>
						<?php if($order_data['0']['assemble_cabinetry_charged'] > 0) { ?>
						<td><?php echo "$".number_format($order_data['0']['assemble_cabinetry_charged'],2);?></td>
						<?php } ?>
					</tr>
					
					<tr>
						<th colspan="3">Fuel Charges (<?php echo $order_data['0']['fuel_charges_pertcentage']; ?>%)
						<td></td>
						<th>-</th>
						<td></td>
						<td colspan="1">
							<?php

								$fuel_charges = number_format((float)$order_data['0']['fuel_charges'], 2, '.', '');

								if($fuel_charges > 0){
									echo "$".$fuel_charges;
								} else {
									echo "N/A";
								}
									
							?>
						</td>
						<td></td>
						<td></td>
						<?php echo $extra_row; ?>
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
							<?php echo $extra_row; ?>
						</tr>
					<?php 
						} else {
							$assembly_charges = 0;
						}	
					?>

					<tr>
						<th colspan="3">Sales Tax (<?php echo $sales_tax_percentage; ?>%)</th>
						<td></td>
						<th>-</th>
						<td></td>
						<td colspan="1">
							<?php
							
							    /* if($order_data['0']['id'] > 751){
									$sales_tax_tot = $all_total + $order_data['0']['shipping_cost']  + $assembly_charges + $fuel_charges;
								} else {
									$sales_tax_tot = $all_total;	
								}
								
								$sales_tax =  ( ($sales_tax_tot * $sales_tax_percentage) / 100); */

								$sales_tax = number_format((float)$order_data['0']['tax'], 2, '.', '');

								echo "$".$sales_tax;
							?>
						</td>
						<td></td>
						<?php echo $extra_row; ?>
					</tr>

					<?php if($order_data['0']['is_shipping_quote']==1){?>
						<tr> 
							<th colspan="8">Shipping Charges</th>
							<?php echo $extra_row; ?>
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
							<?php echo $extra_row; ?>
						</tr>
					<?php } }  ?>		
					
					<?php } else {?>
							<tr> 
								<th colspan="3">Shipping Charges</th>
								<td></td>
								<td colspan="1">-</td>
								<td></td>
								<td colspan="1"><?php if($order_data['0']['shipping_cost'] == "Provide me with shipping amount via email/phone") { echo "<b>TBD</b>"; }else{ echo "$".$order_data['0']['shipping_cost']; } ?></td>
								<td></td>
								<?php echo $extra_row; ?>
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
						<?php echo $extra_row; ?>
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
						<?php echo $extra_row; ?>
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
						<?php echo $extra_row; ?>
					</tr>
					<?php } ?>

					<tr>
						<th colspan="3">Grand Total</th>
						<td></td>
						<td><?php echo $finalCartWeight." lbs";?></td>
						<td></td>
						<td colspan="">
							<?php 
								$grand_total = (float)$all_total + (float)$sales_tax + (float)$order_data['0']['shipping_cost']  + (float)$assembly_charges + (float)$order_data['0']['credit_card_charges'] + (float)$order_data['0']['ach_charges'] + (float)$order_data['0']['debit_card_charges']  + (float)$fuel_charges;

								echo "$".number_format($grand_total,2);
							?>
						</td>
						<td></td>
						<?php echo $extra_row; ?>
					</tr>
				</tfoot>
			</table>
		</div>
		<div class="order_comment_cls" style="padding: 8px 25px;">
 			<b>Comment</b> : <?php $order_comment = json_decode($order_data['0']['order_comment']); echo $order_comment['0'];  ?>
	 	</div>
		<div class="order_comment_cls" style="padding: 8px 25px;">
 			<b>Payment Method</b> : <?php echo  ($order_data['0']['order_payment_type'] == "") ? "Credit Card" :ucwords($order_data['0']['order_payment_type']);  ?>
	 	</div>
	</div>
</div>