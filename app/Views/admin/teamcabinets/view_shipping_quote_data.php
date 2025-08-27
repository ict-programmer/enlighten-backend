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
</style>
<?php
$db = \Config\Database::connect();
?>
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content" style="padding-top:30px;">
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
					  Email : <?php echo $quote_data['0']->bill_to_email;  ?>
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
					  Email : <?php echo $quote_data['0']->ship_to_email;  ?>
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
					  Shipping Quote Name : <?php echo $quote_data['0']->quote_name;  ?>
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
							</tr>
						</thead>
						<tbody>
							<?php
								$all_total = "0";
								$all_weight_total = "0";
								$total_assemble_price = 0;
								
								$room_data = json_decode($quote_data['0']->room_data);
								foreach($room_data as $key => $val)
								{
									?><tr><th colspan="7"><?php echo $key; ?></th></tr><?php
									$sku_val = $val->product_sku;
									$weight_val = $val->product_weight;
									$cost_val = $val->product_cost;
									$cabinets_id_val = $val->product_cabinets_id;
									$checkbox_val1 = $val->checkbox_val1;
									$checkbox_val2 = $val->checkbox_val2;
									$cabinet_name = $val->product_name;
									$cabinet_quantity = $val->product_quantity;
									$cabinet_color = $val->product_cabinets_color;
									$cabinet_description = $val->product_cabinets_description;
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
										$cart_product[$i]['cabinet_name'] = $cabinet_name[$i];
										$cart_product[$i]['product_quantity'] = $cabinet_quantity[$i];
										$cart_product[$i]['cabinet_color'] = $cabinet_color[$i];
										$cart_product[$i]['cabinet_description'] = $cabinet_description[$i];
										$cart_product[$i]['cabinet_tot_price'] = $cabinet_tot_price[$i];
										$cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
										$cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
										$cart_product[$i]['product_assemble_cost'] = $product_assemble_cost[$i];
									}

									foreach($cart_product as $cart_product1)
									{
										$cart_product1['cabinet_description'] = str_replace("%39%","'",$cart_product1['cabinet_description']);
										$cart_product1['cabinet_description'] = str_replace('%34%','"',$cart_product1['cabinet_description']);
										
										$cost = (float)$cart_product1['cost'];
										$quantity = (int)$cart_product1['product_quantity'];
										$all_total = $all_total + $cost * $quantity;
								// 		$all_total = $all_total + $cart_product1['cost'] * $cart_product1['product_quantity'];
								// 		$all_weight_total = $all_weight_total + $cart_product1['weight'] * $cart_product1['product_quantity'];
								        $weight = (float) $cart_product1['weight'];
										$quantity = (int) $cart_product1['product_quantity'];
										$all_weight_total += $weight * $quantity;
										
										$q1 = "SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
										$query1 = $db->query($q1);

                    				// 	$total_assemble_price = $total_assemble_price + $cart_product1['product_assemble_cost'];
                    				    $assemble_cost = (float)$cart_product1['product_assemble_cost'];
										$total_assemble_price += $assemble_cost;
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
											  <td><?php echo $cart_product1['product_quantity']; ?></td>
											  <?php if($quote_data['0']->is_assemble == 1){ ?>
											  <td><?php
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
							
							<?php if($quote_data['0']->is_assemble == 1){
				              $assemble_price_for_cabinetry = $total_assemble_price;
				            ?>
				              	<tr>
									<th colspan="5">Cabinetry Assembly Cost</th>
									<td><?php echo "$".number_format($assemble_price_for_cabinetry,2); ?></td>
									<td></td>
									<?php echo $extra_row; ?>
								</tr>
				            <?php 
				              	} else {
				              		$assemble_price_for_cabinetry = 0;
				              	} 
				            ?>
							<?php if($quote_data['0']->is_shipping_updated == 1){ ?>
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
							<?php } ?>	
							<?php
								if($quote_data['0']->is_shipping_updated == 1){
									$pallets_cost = $quote_data['0']->total_pallets * PALLET_COST;
									$total_ship_cost = $quote_data['0']->order_shipping_cost + $quote_data['0']->delivery_cost + $quote_data['0']->liftgate_cost + $quote_data['0']->unload_cost + $quote_data['0']->miscellneous_charges + $pallets_cost;
								} else {
									$total_ship_cost = 0;
								}
								$charges_array = array(
								'Pallets(Total Pallets = '.$quote_data['0']->total_pallets.')'=> $quote_data['0']->total_pallets * PALLET_COST,
								'Liftgate Charges'=> $quote_data['0']->liftgate_cost,
								'Unload Charges('.$unload_type.')'=> $quote_data['0']->unload_cost,
								'Delivery Charges('.$del_type.')'=> $quote_data['0']->delivery_cost,
								'Miscellneous Charges'=> $quote_data['0']->miscellneous_charges,
								);
								
							?>
							
							<tr>
								<?php $all_total = $all_total + $assemble_price_for_cabinetry + $total_ship_cost; ?>
								<th colspan="2">Total</th>
								<td></td>
								<td><?php echo $all_weight_total." lbs"; ?></td>
								<td></td>
								<td><?php echo "$".number_format($all_total,2); ?></td>
								<td></td>
								<?php echo $extra_row; ?>
							</tr>
							
						</tfoot>
					</table>
					<div class="order_name_cls" style="padding:5px 55px 5px 0 ;">
					 	<b>Comment</b> : <p class="order_comment_para_cls"><?php echo $quote_data['0']->order_comment;  ?></p>
					</div>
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
											<input type="hidden" name="is_shipping_quote" value="1">
											<input type="hidden" id="is_edit_stock" name="is_edit_stock" value="1">
											<?php if($quote_data['0']->is_shipping_updated == 1){ ?>
												<input type="hidden" name="order_shipping_cost" value="<?php echo $total_ship_cost;  ?>">
												<input type="hidden" name="shipping_charges_arr" value='<?php echo json_encode($charges_array);  ?>'>
												<input type="submit" style="float:right;" class="btn  btn-primary" value="Procced To Checkout" >
											<?php } ?>
						</form>
					</div>	
			  </div>
			</div>  
		</div>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
	
</div>
