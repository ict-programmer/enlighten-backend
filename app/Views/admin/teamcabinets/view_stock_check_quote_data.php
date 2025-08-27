<style>
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.custom_order_product_description_cls{/*height: 292px;*/height: 60vh;overflow-y: scroll;}
.custom_hover_class{cursor:pointer;}
.custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
.custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
.order_comment_para_cls{
    word-wrap:break-word;
}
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
   .message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; font-size:20px; padding:10px;} 
   .note_charges{color:red; font-size:12px; } 
</style>
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content" style="padding-top:30px;">
	<?php  
	$db = \Config\Database::connect();
	$msg = session()->getTempdata('user_approve_stock_check'); 
		 if($msg){
		  ?>
		<div class="message">
			<?php echo $msg;?>
		</div>
		<?php } ?>
	   <div class="row"> 
		<div class="col-md-12">
			<div class="box box-primary" style="float:left;padding: 8px 0 8px 0;">		
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header" style="padding-left:0px !important;">
					  <h3 class="box-title"><b>Bill To :</b></h3>
					</div>
					<div class="form-group">
					  Name : <?php echo $quote_data['0']->bill_to_name;  ?>
					</div>
					<div class="form-group">
					  Address : <?php echo $quote_data['0']->bill_to_address.", ".$quote_data['0']->bill_to_city.", ".$quote_data['0']->bill_to_county.", ".$quote_data['0']->bill_to_state.", ".$quote_data['0']->bill_to_zipcode.", ".$quote_data['0']->bill_to_country;  ?>
					</div>
					<div class="form-group">
					  Email : <?php echo getFirstEmail($quote_data['0']->bill_to_email);  ?>
					</div>
					<div class="form-group">
					  Phone : <?php echo $quote_data['0']->bill_to_phone;  ?>
					</div>
				</div>
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header"  style="padding-left:0px !important;">
					  <h3 class="box-title"><b>Ship To :</b></h3>
					</div>
					<div class="form-group">
					  Name : <?php echo $quote_data['0']->ship_to_name;  ?>
					</div>
					<div class="form-group">
					  Address : <?php echo $quote_data['0']->ship_to_address.", ".$quote_data['0']->ship_to_city.", ".$quote_data['0']->ship_to_county.", ".$quote_data['0']->ship_to_state.", ".$quote_data['0']->ship_to_zipcode.", ".$quote_data['0']->ship_to_country;  ?>
					</div>
					<div class="form-group">
					  Email : <?php echo getFirstEmail($quote_data['0']->ship_to_email);  ?>
					</div>
					<div class="form-group">
					  Phone : <?php echo $quote_data['0']->ship_to_phone;  ?>
					</div>
				</div>
				<div class="col-md-4">
					<div class="box-header">
					  <h3 class="box-title"> </h3>
					</div>
					<div class="form-group">
					  
					</div>
				</div>
			</div>
		</div>	
		<div class="col-md-12">
			<div class="col-lg-12" style="padding-left:0px;padding-right:0px;">
			 <div class="box box-primary custom_order_product_description_cls" style="float:left;padding: 5px 5px 5px 5px;margin-bottom:0px;">
					<div class="job_name_cls" style="padding:5px 10px 5px 0 ;">
					 <b>Job Name</b> : <?php echo $quote_data['0']->job_name;  ?>
					</div>
					<table class="table table-bordered custom_cart_cls">
						<thead>
							<tr>
							  <th>Double Check Work</th>
							  <th>Cabinet Name</th>
							  <th>Cabinet Description</th>
							  <th>Weight</th>
							  <th>Unit Price</th>
							  <th>Total Price</th>
							  <th>Quantity</th>
							  <?php if($quote_data['0']->is_assemble == 1){ $extra_row ="<td></td>"; ?>
							  <th>Assemble Cost</th>
							  <?php } else { $extra_row =""; } ?>
							  <th>Item Notes</th>
							</tr>
						</thead>
						<tbody>
						<form action="<?php echo base_url(); ?>admin/insert_item_notes_data" id="add_items_comment_form" method="post">
							<input type="hidden" name="stock_check_id" value="<?php echo $quote_data['0']->id;  ?>">
							<?php
								$all_total = "0";
								$all_weight_total = "0";
								$total_assemble_price = 0;
								$disbale = "";
							    if($quote_data['0']->is_updated == 1){
									$disbale = "disabled";
                                }
								$inc =1;
								$room_data = json_decode($quote_data['0']->room_data);
								foreach($room_data as $key => $val)
								{
									?><tr><th colspan="7"><?php echo $key; ?></th></tr>
									<input type="hidden" name="roomlabel[]" value="<?php echo $key;  ?>">
									<input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="<?php echo $inc;?>">
									<?php
									$sku_val = $val->product_sku;
								    $weight_val = $val->product_weight;
									$cost_val = $val->product_cost;
									$product_ids = $val->product_ids;
									$cabinets_id_val = $val->product_cabinets_id;
									$checkbox_val1 = $val->checkbox_val1;
									$checkbox_val2 = $val->checkbox_val2;
									$cabinet_name = $val->product_name;
									$cabinet_quantity = $val->product_quantity;
									$cabinet_color = $val->product_cabinets_color;
									$cabinet_description = $val->product_cabinets_description; 
									$cabinet_tot_quantity = $val->product_tot_quantity; 
									$cabinet_tot_price = $val->product_tot_price; 
									$product_actual_price = $val->product_actual_price; 
									$product_details = $val->product_details;
									$add_pro_ids_room_wise = $val->add_pro_ids_room_wise;
									$parent_door_price = $val->parent_door_price;
									$parent_door_factor = $val->parent_door_factor;
									$representative_door_price = $val->representative_door_price;
									$representative_door_factor = $val->representative_door_factor;
									$user_door_factor = $val->user_door_factor;
									$sel_catalogue_name = $val->sel_catalogue_name;
									$product_assemble_cost = $val->product_assemble_cost;
									$product_note = $val->product_note;

									
									$count_sku = is_array($sku_val) ? count($sku_val) : 0;
									$cart_product = array();
									for($i=0;$i<$count_sku;$i++)
									{
										$cart_product[$i]['sku'] = $sku_val[$i];
									  $cart_product[$i]['weight'] = (float)$weight_val[$i];
									  $cart_product[$i]['cost'] = (float)$cost_val[$i];
									  $cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
									  $cart_product[$i]['cabinet_name'] = $cabinet_name[$i];
									  $cart_product[$i]['cabinet_quantity'] = (int)$cabinet_quantity[$i];
									  $cart_product[$i]['cabinet_color'] = $cabinet_color[$i];
									  $cart_product[$i]['cabinet_description'] = $cabinet_description[$i];
									  $cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
									  $cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
									  $cart_product[$i]['cabinet_tot_quantity'] = (int)$cabinet_tot_quantity[$i];
									  $cart_product[$i]['cabinet_tot_price'] = (float)$cabinet_tot_price[$i];
									  $cart_product[$i]['product_actual_price'] = (float)$product_actual_price[$i];
									  $cart_product[$i]['product_details'] = $product_details[$i];
									  $cart_product[$i]['add_pro_ids_room_wise'] = $add_pro_ids_room_wise[$i];
									  $cart_product[$i]['parent_door_price'] = (float)$parent_door_price[$i];
									  $cart_product[$i]['parent_door_factor'] = $parent_door_factor[$i];
									  $cart_product[$i]['representative_door_price'] = (float)$representative_door_price[$i];
									  $cart_product[$i]['representative_door_factor'] = $representative_door_factor[$i];
									  $cart_product[$i]['user_door_factor'] = $user_door_factor[$i];
									  $cart_product[$i]['sel_catalogue_name'] = $sel_catalogue_name[$i];
									  $cart_product[$i]['product_assemble_cost'] = (float)$product_assemble_cost[$i];
									  $cart_product[$i]['product_ids'] = $product_ids[$i];
									  $cart_product[$i]['product_note'] = $product_note[$i];
									}

									foreach($cart_product as $cart_product1)
									{
										$cart_product1['cabinet_description'] = str_replace("%39%","'",$cart_product1['cabinet_description']);
										$cart_product1['cabinet_description'] = str_replace('%34%','"',$cart_product1['cabinet_description']);
										$all_total = $all_total + $cart_product1['cost'] * $cart_product1['cabinet_quantity'];
										$all__assemble_cost_total = $all__assemble_cost_total + $cart_product1['product_assemble_cost'];
										$all_weight_total = $all_weight_total + $cart_product1['weight'] * $cart_product1['cabinet_quantity'];
										$q1 = "SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
										$query1 = $db->query($q1);
										$results = $query1->getResultArray();	
										$total_assemble_price = $total_assemble_price + $cart_product1['product_assemble_cost'];
										?>
											<tr>
											  <td>
											  	<label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span>
											  </td>
											  <td><?php echo $cart_product1['sku']; ?></td>
											  <td><?php echo $cart_product1['cabinet_description']; ?></td>
											  <td><?php echo $cart_product1['weight']." lbs"; ?></td>
											  <td><?php echo "$".$cart_product1['cost']; ?></td>
											  <td><?php echo "$".$cart_product1['cabinet_tot_price']; ?></td>
											  <td><?php echo $cart_product1['cabinet_quantity']; ?></td>
											   <?php if($quote_data['0']->is_assemble == 1){ ?>
											  <td><?php 
											  if($cart_product1['product_assemble_cost'] != ""){
													echo "$". number_format($cart_product1['product_assemble_cost'],2);
												} else {
													echo "N/A";
												} 
											  ?></td>
											  <?php } ?>
											   <td><textarea style="width:100%; min-width:100%;" <?php echo $disbale; ?> class="product_note" name="product_note<?php echo $inc;?>[]" ><?php echo $cart_product1['product_note'];?></textarea></td>
											</tr>
											<input type="hidden" name="checkbox_val1<?php echo $inc;?>[]" value="<?php echo $cart_product1['checkbox_val1'];  ?>">
											<input type="hidden" name="checkbox_val2<?php echo $inc;?>[]" value="<?php echo $cart_product1['checkbox_val2'];  ?>">
											<input type="hidden" name="product_sku<?php echo $inc;?>[]" value="<?php echo $cart_product1['sku'];  ?>">
											<input type="hidden" name="product_weight<?php echo $inc;?>[]" value="<?php echo $cart_product1['weight'];  ?>">
											<input type="hidden" name="product_cost<?php echo $inc;?>[]" value="<?php echo $cart_product1['cost'];  ?>">
											<input type="hidden" name="product_quantity<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinet_quantity'];  ?>">
											<input type="hidden" name="product_count_cost<?php echo $inc;?>[]" value="<?php echo $cart_product1['product_count_cost'];  ?>">
											<input type="hidden" name="product_cabinets_id<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinets_id'];  ?>">
											<input type="hidden" name="product_name<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinet_name'];  ?>">
											<input type="hidden" name="product_ids<?php echo $inc;?>[]" value="<?php echo $cart_product1['product_ids'];  ?>">
											<input type="hidden" name="product_cabinets_color<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinet_color'];  ?>">
											<input type="hidden" name="product_tot_quantity<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinet_tot_quantity'];  ?>">
											<input type="hidden" name="product_tot_price<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinet_tot_price'];  ?>">
											<input type="hidden" name="product_actual_price<?php echo $inc;?>[]" value="<?php echo $cart_product1['product_actual_price'];  ?>">
											<input type="hidden" name="product_details<?php echo $inc;?>[]" value="<?php echo $cart_product1['product_details'];  ?>">
											<input type="hidden" name="add_pro_ids_room_wise<?php echo $inc;?>[]" value="<?php echo $cart_product1['add_pro_ids_room_wise'];  ?>">
											<input type="hidden" name="parent_door_price<?php echo $inc;?>[]" value="<?php echo $cart_product1['parent_door_price'];  ?>">
											<input type="hidden" name="parent_door_factor<?php echo $inc;?>[]" value="<?php echo $cart_product1['parent_door_factor'];  ?>">
											<input type="hidden" name="representative_door_price<?php echo $inc;?>[]" value="<?php echo $cart_product1['representative_door_price'];  ?>">
											<input type="hidden" name="representative_door_factor<?php echo $inc;?>[]" value="<?php echo $cart_product1['representative_door_factor'];  ?>">
											<input type="hidden" name="user_door_factor<?php echo $inc;?>[]" value="<?php echo $cart_product1['user_door_factor'];  ?>">
											<input type="hidden" name="sel_catalogue_name<?php echo $inc;?>[]" value="<?php echo $cart_product1['sel_catalogue_name'];  ?>">
											<input type="hidden" name="product_cabinets_description<?php echo $inc;?>[]" value="<?php echo $cart_product1['cabinet_description'];  ?>">
											<input type="hidden" name="product_assemble_cost<?php echo $inc;?>[]" value="<?php echo $cart_product1['product_assemble_cost'];  ?>">
										<?php
									}
									$inc++;									
								}
								 ?>
						</form>
						</tbody>
						<tfoot>
						
						
							<tr>
								<th colspan="3">Sub Total</th>
								<td><?php echo number_format($all_weight_total,2)." lbs"; ?></td>
								<td></td>
								<td><?php echo "$".number_format($all_total,2); ?></td>
								<td></td>
								<?php
									if($cart_product1['product_assemble_cost'] != ""){								
										echo "<td> $".$all__assemble_cost_total."</td>";
									}	
								?>
								<td></td>
							</tr>
							
						    <tr>
								<?php
								$fuelCharges = getPaymentCharges('fuel_charges_value'); 
								$fuel_charges = ($all_total * $fuelCharges) / 100;
								?>
								<th colspan="5">Fuel Charges (<?php echo $fuelCharges ;?>%)</th>
								<td><?php echo "$".number_format($fuel_charges,2); ?></td>
								<td></td>
								<?php echo $extra_row; ?>
								<td></td>
							</tr>
							
							<?php if($quote_data['0']->is_assemble == 1){
				              $assemble_price_for_cabinetry = $total_assemble_price;
				            ?>
				              	<tr>
									<th colspan="5">Cabinetry Assembly Cost</th>
									<td><?php echo "$".number_format($assemble_price_for_cabinetry,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
									<td></td>
								</tr>
				            <?php 
				              	} else {
				              		$assemble_price_for_cabinetry = 0;
				              	} 
				            ?>
							
							
							<?php
							$is_shipping_required = 2;
							if($quote_data['0']->is_updated == 1){ 
							  
							 if($quote_data['0']->is_shipping_required == 1){ 
							 $is_shipping_required = 1;
							 ?>
								<tr>
									<th colspan="5">Shipping Charges</th>
									<td></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
								<?php $pallets =  $quote_data['0']->total_pallets; ?>
								<tr>
									<th colspan="5">Pallets Cost (Total Pallets = <?php echo $pallets; ?>)</th>
									<td><?php							
									$pallets_cost =  $pallets * PALLET_COST;
									echo "$".number_format($pallets_cost,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
								
								<?php if($quote_data['0']->delivery_type == 1){
										$del_type = "Commercial";
										$delivery_cost = $quote_data['0']->delivery_cost; 
									} else {
										$del_type = "Residential";
										$delivery_cost = $quote_data['0']->delivery_cost;
									} 
								?>
								
								<tr>
									<th colspan="5">Delivery Cost (<?php echo $del_type; ?>)</th>
									<td><?php echo "$".number_format($delivery_cost,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
								
								<?php if($quote_data['0']->is_liftgate_required == 1){
										$liftgate_cost = $quote_data['0']->liftgate_cost;
									} else {
										$liftgate_cost = $quote_data['0']->liftgate_cost;
									} 
								?>
								
								<tr>
									<th colspan="5">Liftgate Cost</th>
									<td><?php echo "$".number_format($liftgate_cost,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
								
								<?php if($quote_data['0']->unload_cost > 0){
										$unload_cost = $quote_data['0']->unload_cost; 
									} else {
										$unload_cost = 0;
									}
									
									if($quote_data['0']->unload_type == 1){
										$unload_type = "By Hand"; 
									} else {
										$unload_type = "By Forklift";
									}

										
								?>
								
								<tr>
									<th colspan="5">Unload Cost (<?php echo $unload_type; ?>)</th>
									<td><?php echo "$".number_format($unload_cost,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
								
								
					  
								<?php if($quote_data['0']->miscellneous_charges > 0){
										$miscellneous_charges = $quote_data['0']->miscellneous_charges;
									} else {
										$miscellneous_charges = 0;
									} 
								?>
								
								<tr>
									<th colspan="5">Miscellaneous Charges</th>
									<td><?php echo "$".number_format($miscellneous_charges,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
							<?php 
							
								$pallets_cost = $quote_data['0']->total_pallets * PALLET_COST;
								$shipping_cost = $quote_data['0']->order_shipping_cost + $quote_data['0']->delivery_cost + $quote_data['0']->liftgate_cost + $quote_data['0']->unload_cost + $quote_data['0']->miscellneous_charges + $pallets_cost;
								
								$charges_array = array(
								'Pallets(Total Pallets = '.$quote_data['0']->total_pallets.')'=> $quote_data['0']->total_pallets * PALLET_COST,
								'Liftgate Charges'=> $quote_data['0']->liftgate_cost,
								'Unload Charges('.$unload_type.')'=> $quote_data['0']->unload_cost,
								'Delivery Charges('.$del_type.')'=> $quote_data['0']->delivery_cost,
								'Miscellneous Charges'=> $quote_data['0']->miscellneous_charges,
								);
							
							} else {
								$is_shipping_required = 2;
								$shipping_cost = $quote_data['0']->shipping_cost;
								$charges_array = array();
							?>
								<tr>
									<th colspan="5">Shipping Charges</th>
									<td><?php									
									echo "$".number_format($shipping_cost,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
									<td></td>
								</tr>
							
							
							<?php 
							}
							} else {
								$shipping_cost =0;
								$charges_array = array();
							}	

							?>
							
							
							<tr>
								<?php $all_total = $all_total + $assemble_price_for_cabinetry + $shipping_cost + $fuel_charges; ?>
								<th colspan="2">Total (<span class="note_charges">Excluding Sales Tax And Payment Charges</span>)</th>
								<td></td>
								<td><?php echo $all_weight_total." lbs"; ?></td>
								<td></td>
								<td><?php echo "$".number_format($all_total,2); ?></td>
								<td></td>
								<td></td>
								<?php echo $extra_row; ?>
							</tr>
							
						</tfoot>
					</table>
					<div class="order_name_cls" style="padding:5px 55px 5px 0 ;">
					 	<b>Comment</b> : <p class="order_comment_para_cls"><?php echo $quote_data['0']->order_comment;  ?></p>
					</div>
					<?php if($quote_data['0']->is_updated == 1){ ?>
						<button  style="float:right; margin:5px;" class="btn  btn-primary approve_stock_check" onclick ="openApproveStockCheckModal();">Approve & Procced To Checkout</button>
					<?php } else { ?>
						<button  style="float:right; margin:5px;" class="btn  btn-primary approve_stock_check" onclick ="updateItemNotesRequest();">Update Item Notes</button>
						<button  style="float:right; margin:5px;" class="btn  btn-primary approve_stock_check" onclick ="editStockCheckRequest();">Edit Stock Check</button>
					<?php } ?>
					<div class="form_sub">
						<form action="<?php echo base_url(); ?>admin/insert_shipping_quote_data" id="view_ship_form" method="post">
											<input type="hidden" name="shipping_quote_id" value="<?php echo $quote_data['0']->id;  ?>">
											<input type="hidden" name="user_id" value="<?php echo $quote_data['0']->user_id;  ?>">
											<input type="hidden" name="bill_to_name" value="<?php echo $quote_data['0']->bill_to_name;  ?>">
											<input type="hidden" name="bill_to_address" value="<?php echo $quote_data['0']->bill_to_address;  ?>">
											<input type="hidden" name="bill_to_email" value="<?php echo $quote_data['0']->bill_to_email;  ?>">
											<input type="hidden" name="bill_to_phone" value="<?php echo $quote_data['0']->bill_to_phone;  ?>">
											<input type="hidden" name="ship_to_name" value="<?php echo $quote_data['0']->ship_to_name;  ?>">
											<input type="hidden" name="ship_to_address" value="<?php echo $quote_data['0']->ship_to_address;  ?>">
											<input type="hidden" name="ship_to_email" value="<?php echo $quote_data['0']->ship_to_email;  ?>">
											<input type="hidden" name="ship_to_phone" value="<?php echo $quote_data['0']->ship_to_phone;  ?>">
											<input type="hidden" name="product_img_src" value="<?php echo $quote_data['0']->product_img_src;  ?>">
											<input type="hidden" name="product_img_name" value="<?php echo $quote_data['0']->product_img_name;  ?>">
											<input type="hidden" name="product_description_val" value="<?php echo $quote_data['0']->product_description_val;  ?>">
											<input type="hidden" name="room_arry" value='<?php echo $quote_data['0']->room_data;  ?>'>
											<input type="hidden" name="cart_product_weight" value="<?php echo $quote_data['0']->cart_product_weight;  ?>">
											<input type="hidden" name="all_cart_total" value="<?php echo $quote_data['0']->all_cart_total;  ?>">
											<input type="hidden" name="job_name" value="<?php echo $quote_data['0']->job_name;  ?>">
											<input type="hidden" name="order_comment" value="<?php echo $quote_data['0']->order_comment;  ?>">
											<input type="hidden" name="affiliate_id" value="<?php echo $quote_data['0']->affiliate_id;  ?>">
											<input type="hidden" name="quote_name" value="<?php echo $quote_data['0']->quote_name;  ?>">
											<input type="hidden" name="last_cata_name" value="<?php echo $quote_data['0']->catalogue ;  ?>">
											<input type="hidden" name="ship_to_city" value="<?php echo $quote_data['0']->ship_to_city;  ?>">
											<input type="hidden" name="ship_to_county" value="<?php echo $quote_data['0']->ship_to_county;  ?>">
											<input type="hidden" name="ship_to_country" value="<?php echo $quote_data['0']->ship_to_country;  ?>">
											<input type="hidden" name="ship_to_zipcode" value="<?php echo $quote_data['0']->ship_to_zipcode;  ?>">
											<input type="hidden" name="ship_to_state" value="<?php echo $quote_data['0']->ship_to_state;  ?>">
											<input type="hidden" name="is_assemble" value="<?php echo $quote_data['0']->is_assemble;  ?>">
											<input type="hidden" name="rep_id" value="<?php echo $quote_data['0']->rep_id;  ?>">
											<input type="hidden" name="parent_id" value="<?php echo $quote_data['0']->parent_id;  ?>">
											<input type="hidden" name="is_shipping_quote" value="2">
											<input type="hidden" name="order_shipping_cost" value="<?php echo $shipping_cost;  ?>">
											<input type="hidden" name="last_cata_name" value="<?php echo $quote_data['0']->catalogue ;  ?>">
											<input type="hidden" id="is_edit_stock" name="is_edit_stock" value="">
											<input type="hidden" name="shipping_charges_arr" value='<?php echo json_encode($charges_array);  ?>'>
											<input type="hidden" name="stock_check_shipping_type" value='<?php echo $is_shipping_required; ?>'>
											
						</form>
					</div>	
			  </div>
			</div>  
		</div>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
	
</div>
<div class="modal fade" id="userStockCheckApproveModal" role="dialog"> 
	 <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<h4 class="modal-title">Stock Check Approved Confirmation</h4>
		  </div>
		  <div class="modal-body">
			   <?php
				$contentpop = getShipQuotePopUpData('manage_other_page_contents','page_content as content','stock_check_approve_pop_up');
				echo "<p>".$contentpop."</p>";
				?>
			 </div>
			 <div class="modal-footer">
				<button type="button" class="btn btn-success" onclick ="approvedStockCheckRequest()" data-dismiss="modal">Yes</button>
				<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
			 </div>
		</div>
	 </div>
  </div>
 <script> 
 function openApproveStockCheckModal(){
	  $('#userStockCheckApproveModal').modal('show');
 }	
 function approvedStockCheckRequest(id){
	 $('#is_edit_stock').val(1);
	 $('#view_ship_form').submit(); 
 }
 function editStockCheckRequest(){
	 $('#is_edit_stock').val(2);
	 $('#view_ship_form').submit(); 
 }
 function updateItemNotesRequest(){
	 $('#add_items_comment_form').submit();
 }
 </script>
