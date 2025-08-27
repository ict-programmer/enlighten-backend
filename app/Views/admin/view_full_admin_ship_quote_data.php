<style>
.content{ margin: 0px 15px; }
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.custom_order_product_description_cls{/*height: 292px;*/height: 60vh; /*overflow-y: scroll;*/}
.custom_hover_class{cursor:pointer;}
.custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
.custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
.order_comment_para_cls{
    word-wrap:break-word;
}
.form-group {
    margin-bottom: 2px !important;
}
.box{width:100%;}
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
   .container form{max-width:100% !important;}
   .form-control{width:100% !important;}
   
   @media (max-width: 768px){
	   .form-inline .form-group{width:100%;}
   }
   
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'admin/list_shipping_quotes_for_admin'; ?>" class="btn btn-info" style="float: right;margin-top: -39px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content" style="padding-top:30px;">
	   <div class="row" style="border: 1px solid #000;"> 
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
				<?php
				 $db = \Config\Database::connect();	
				 $orderStatus ="N/A";
				 $table	= "my_shipping_quotes";				
				 $field	= "orders_id";				
				 $where	= array('id' => $quote_data['0']->id);				
				 $orderID = commonQueryForgetData($table,$field,$where);
				 if(!empty($orderID) && $orderID > 0){
					 $orderStatus = $orderID;
				 }  
				$userCompanyName = !empty(getUserCompanyName($quote_data['0']->user_id)) ? getUserCompanyName($quote_data['0']->user_id) : "N/A";				 
				?>
				<div class="col-md-4">
					<div class="box-header">
					  <h3 class="box-title"> </h3>
					</div>
					<div class="form-group">
					  Shipping Quote # : <?php echo $quote_data['0']->id;  ?>
					</div>
					<div class="form-group">
					  Shipping Quote Name : <?php echo $quote_data['0']->quote_name;  ?>
					</div>
					<div class="form-group">
						Order # : <?php echo $orderStatus;?>
					</div>
					
				</div>
			</div>
		</div>	
		<div class="col-md-12" style="border-top: 1px solid #000;">
			
			<div class="col-lg-12" style="padding-left:0px;padding-right:0px;">
			 <div class="box box-primary custom_order_product_description_cls" style="float:left;padding: 5px 5px 5px 5px;margin-bottom:0px; height: auto !important;">
			        <div class="company_name_cls" style="padding:5px 10px 5px 0 ;">
					 <b>Company Name</b> : <?php echo $userCompanyName;  ?>
					</div>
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
							  <?php if($quote_data['0']->is_assemble == 1){ 
							  $extra_row ="<td></td>";
							  ?>
							  <th>Assemble Cost</th>
							  <?php } else { $extra_row =""; }?>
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
										$all_total = $all_total + (float)$cart_product1['cost'] * (float)$cart_product1['product_quantity'];
										$all_weight_total = $all_weight_total + (float)$cart_product1['weight'] * (float)$cart_product1['product_quantity'];
										$q1 = $db->table('cabinets_product')
										   ->where('sku', $cart_product1['sku'])
										   ->get();
										$results = $q1->getRowArray();

                    					$total_assemble_price = (float)$total_assemble_price + (float)$cart_product1['product_assemble_cost'];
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
						
							<tr>
								<th colspan="3">Sub Total</th>
								<td>
								<?php echo number_format((float)$all_weight_total, 2, '.', '')." lbs"; ?>
								</td>
								<td></td>
								<td>
								<?php echo "$".number_format((float)$all_total, 2, '.', ''); ?>
								</td>
								<td></td>
								
								<?php 
									if($quote_data['0']->is_assemble == 1){ 
										echo "<td>$".number_format((float)$total_assemble_price, 2, '.', '')."</td>";
									}	
								?>
								
							</tr>
						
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
							
							<tr>
								<th colspan="5">Shipping Charges</th>
								<td></td>
								<td></td>
								<?php echo $extra_row; ?>
							</tr>
							
							<?php $pallets =  ceil($all_weight_total / 800); ?>
							<tr>
								<th colspan="5">Pallets Cost (Total Pallets = <?php echo $pallets; ?>)</th>
								<td><?php
								
								if($quote_data['0']->is_shipping_updated == 1)
								{ 
									$pallets = $quote_data['0']->total_pallets;
                                }							
								$pallets_cost =  $pallets * PALLET_COST;
								echo "$".number_format($pallets_cost,2); ?></td>
								<td></td>
								<?php echo $extra_row; ?>
							</tr>
							
							<?php if($quote_data['0']->delivery_type == 1){
									$type = "Commercial";
									$delivery_cost = $quote_data['0']->delivery_cost; 
				              	} else {
									$type = "Residential";
				              		$delivery_cost = $quote_data['0']->delivery_cost;
				              	} 
				            ?>
							
							<tr>
								<th colspan="5">Delivery Cost (<?php echo $type; ?>)</th>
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
							$total_shipping_charges = $pallets_cost + $delivery_cost + $liftgate_cost + $unload_cost + $miscellneous_charges;
							$all_total = $all_total + $assemble_price_for_cabinetry + $pallets_cost + $delivery_cost + $liftgate_cost + $unload_cost + $miscellneous_charges; ?>
							<tr>
								<th colspan="2">Order Total</th>
								<td></td>
								<td><?php echo $all_weight_total." lbs"; ?></td>
								<td></td>
								<td><?php echo "$".number_format($all_total,2); ?></td>
								<td></td>
								<?php echo $extra_row; ?>
							</tr>
						</tfoot>
					</table>
					<div class="order_name_cls" style="padding:0;">
					 	<b>Comment</b> : <p class="order_comment_para_cls"><?php echo $quote_data['0']->order_comment;  ?></p>
					</div>
                    <?php if($quote_data['0']->is_quote_purchased != 1){ ?>
						<div class="order_shipping_cost" style="padding:0;">
						 	<form class="form-inline" id ="shipping_cost_form" method="post">
								<input type="hidden" name="shipping_quote_id" value="<?php echo $quote_data['0']->id; ?>">
								<div class="row">
								<div class="col-lg-1 col-md-2 col-12">
								<div class="form-group">
									<label>Total Pallets:</label><br/>		
									<input type="text" name="total_pallets_for_order" id="total_pallets_for_order" value="<?php echo $pallets; ?>" class="form-control">
									<span class="err" style="color:red; font-size:15px;"></span>
								</div>
								</div>
								<div class="col-lg-1 col-md-2 col-12">
								<div class="form-group">
									<label>Delivery Cost:</label><br/>		
									<input type="text" name="delivery_cost_for_order"  id="delivery_cost_for_order" value="<?php echo $delivery_cost; ?>" class="form-control">
									<span class="err" style="color:red; font-size:15px;"></span>
								</div>
								</div>
								<div class="col-lg-1 col-md-2 col-12">
								<div class="form-group">
									<label>Liftgate Cost:</label><br/>		
									<input type="text" name="liftgate_cost_for_order"  id="liftgate_cost_for_order" value="<?php echo $liftgate_cost; ?>" class="form-control">
									<span class="err" style="color:red; font-size:15px;"></span>
								</div>
								</div>
								<div class="col-lg-1 col-md-2 col-12">
								<div class="form-group">
									<label>Unload Cost:</label><br/>		
									<input type="text" name="unload_cost_for_order" id="unload_cost_for_order" value="<?php echo $unload_cost; ?>" class="form-control">
									<span class="err" style="color:red; font-size:15px;"></span>
								</div>
								</div>
								<div class="col-lg-2 col-md-3 col-12">
								<div class="form-group">
									<label>Miscellaneous Charges:</label>		
									<input type="text" name="miscellaneous_charges" id="miscellaneous_charges" value="<?php echo $quote_data['0']->miscellneous_charges; ?>" class="form-control">
									<span class="err" style="color:red; font-size:15px;"></span>
								</div>
								</div>
								<div class="col-lg-1 col-md-2 col-12">
								<label>&nbsp;</label><br/> 
								<div class="form-group">
									<input type="submit" class="btn  btn-primary" id="btnShipQuote" value="Submit" >
								</div>	
								</div>
								
									<div class="col-md-5">
									  <h4 style="margin-top:30px;"><b>Total Shipping Charges: </b><?php echo "$". $total_shipping_charges; ?></h4>
									</div>
								
								</div>					
							</form>
						</div>
					<?php } else { ?>
					 <p style="font-size:15px; color:red;">Order has been placed by user against this Shipping Quote.</p>
					<?php } ?>
					
			  </div>
			</div>  
		</div>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
</div>

<script>
        $("#shipping_cost_form").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btnShipQuote").val('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/update_shipping_cost_for_user_quote";
                var red_url = "<?php echo base_url(); ?>admin/list_shipping_quotes_for_admin";
				data = $('#shipping_cost_form').serializeArray(); 
                $.ajax({
                type : 'POST',
                url : url ,
                data : data,
                dataType: 'json',
                success : function(data){
                    $("#btnShipQuote").val('Save').removeAttr('disabled');
                    if(data == "success"){
						window.location.href = red_url;
                    }else{
                        $.each(data.errors, function(ind, val){
						   $("#"+ind).next('.err').html(val);
                        });
                    }
                }
                }); 
        });

</script>