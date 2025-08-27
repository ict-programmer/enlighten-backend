<style>
.container form {
  max-width:none;
}
.box-title{margin: 10px 0;}
.custom_cart_cls{margin: 0;}
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #ccc;}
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
   .warehouse-pick-box {
  display: flex;
  flex-wrap: wrap;
}
   .container_chk_lbl, .container_chk_lbl_01{margin-bottom:0px; height:30px; width:25px;}
   
.redesigned-checkbox {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
}

.redesigned-checkbox label input {
  margin-top: 0px;
  margin-right: 10px;
  width:auto;
  height:auto;
}

.redesigned-checkbox input {
border-radius: 0;
  border: 1px solid #ddd;
  width: 18%;
  padding: 0px 10px;
  height: 40px;
  margin-bottom: 0;
}
.redesigned-checkbox label {
  margin-bottom: 0;
}

   
</style>
<div class="bck_btn">
    <a  href="<?php echo base_url().'admin/order_list'; ?>" class="btn btn-info" style="float: right;margin: 10px 10px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
</div>
<form action="<?php echo base_url()."admin/warehouse_pick_list_print/".$full_order_data[0]['id'];?>" method="post">
<div class="container-checkbox">
    <!-- Art Star Checkbox (Already OK) -->
    <label>
        <input type="checkbox" id="artStar" <?php echo  ($full_order_data[0]['art_start'] == 'on') ? "checked" : "";?> name="artStar"> ARTSTART
    </label>
    <br>
    
    <!-- Redesigned Checkbox Section -->
    <div class="redesigned-checkbox">
        <label>
            <input type="checkbox" name="others" <?php echo  ($full_order_data[0]['other'] == 'on') ? "checked" : "";?>> 
        </label>
        <input type="date" name="others_date" value ="<?=$full_order_data[0]['date_pick']?>" placeholder="Date" />
        <input type="text" value ="<?=$full_order_data[0]['vendor']?>" name="others_vendor" placeholder="Vendor" />
        <input type="text" value ="<?=$full_order_data[0]['others_quote_number']?>" name="others_quote_number" placeholder="Quote #" />
        <input type="text" value ="<?=$full_order_data[0]['others_quote_amount']?>" name="others_quote_amount" placeholder="Quote $" />
        <input type="text" value ="<?=$full_order_data[0]['others_order_number']?>" name="others_order_number" placeholder="Order #" />
    </div>
    <br>
</div>

<h2>Warehouse Pick List</h2>
<div class="table-responsive">
<?php
 $db = \Config\Database::connect();
 $orderStatus ="";
 $orderType ="";
 $where	= array('orders_id' => $full_order_data[0]['id']);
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
	 $orderType = "Stock Check #:";
 }
 if(!empty($orderIDShippingQuote) && $orderIDShippingQuote > 0){
	 $orderStatus = $orderIDShippingQuote;
	 $orderType = "Shipping Quote #:";
 }
 if(!empty($orderIDQuote) && $orderIDQuote > 0){
	 $orderStatus = $orderIDQuote;
	 $orderType = "Q #:";
 }
 $userCompanyName = !empty(getUserCompanyName($full_order_data['0']['user_id'])) ? getUserCompanyName($full_order_data['0']['user_id']) : "N/A";
			 
?>
<div>
	<div class="col-md-12 warehouse-pick-box" style="border: 1px solid #000;">
		<div class="col-md-2">
			<div class="box-header">
			   <!-- <h3 style="font-size:20px;"><b>Stock Check #: </b></h3>-->
			<div class="box-header" style="font-size:20px;">
			  <h3 class="box-title" style="font-size:20px;"><b><?php echo $orderType; ?></b> <?php echo $orderStatus; ?></h3>
			</div>
			  <h3 class="box-title" style="font-size:20px;"><b>Order #: </b><?php echo $full_order_data[0]['id']; ?></h3>
			  <h3 style="font-size:20px;">
		              <b>Job Name</b> : <?php $job_name = json_decode($full_order_data['0']['job_name']); echo $job_name['0'];  ?>
		              </h3>
			</div>
		</div>
		<div class="col-md-5" style="border-left: 1px solid #000;">
			<div class="box-header">
			  <h3 class="box-title" style="font-size:18px;"><b>Bill To : </b> <?php $bill_name = json_decode($full_order_data['0']['bill_to_name']); echo $bill_name['0'];  ?></h3>
			</div>
			<!--<div class="form-group">
				  Name : <?php $bill_name = json_decode($full_order_data['0']['bill_to_name']); echo $bill_name['0'];  ?>					
			</div>-->
			<?php 
				$bill_address = json_decode($full_order_data['0']['bill_to_address']);
				$bill_city = json_decode($full_order_data['0']['bill_to_city']); 
				$bill_county = json_decode($full_order_data['0']['bill_to_county']); 
				$bill_state = json_decode($full_order_data['0']['bill_to_state']); 
				$bill_zipcode = json_decode($full_order_data['0']['bill_to_zipcode']); 
				$bill_country = json_decode($full_order_data['0']['bill_to_country']); 
				$ship_address = json_decode($full_order_data['0']['ship_to_address']);
				$ship_city = json_decode($full_order_data['0']['ship_to_city']); 
				$ship_county = json_decode($full_order_data['0']['ship_to_county']); 
				$ship_state = json_decode($full_order_data['0']['ship_to_state']); 
				$ship_zipcode = json_decode($full_order_data['0']['ship_to_zipcode']); 
				$ship_country = json_decode($full_order_data['0']['ship_to_country']); 
			?>
			<div class="form-group">
				  Address : <?php echo $bill_address['0'].", ".$bill_city['0'].", ".$bill_county['0'].", ".$bill_state['0'].", ".$bill_zipcode['0'].", ".$bill_country['0'];  ?>					
			</div>
			<div class="form-group">
				  Email : <?php $bill_email = json_decode($full_order_data['0']['bill_to_email']);
					  echo getFirstEmail($bill_email['0']);  ?>					
			</div>
			<div class="form-group">
				  Phone : <?php $bill_phone = json_decode($full_order_data['0']['bill_to_phone']); echo $bill_phone['0'];  ?>					
			</div>
		</div>
		<div class="col-md-5" style="border-left: 1px solid #000;">
			<div class="box-header">
			  <h3 class="box-title" style="font-size:18px;"><b>Ship To :</b> <?php $ship_to_name = json_decode($full_order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?></h3>
			</div>
			<!--<div class="form-group">
				  Name : <?php $ship_to_name = json_decode($full_order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?>					
			</div>-->
			<div class="form-group">
					  Address : <?php echo $ship_address['0'].", ".$ship_city['0'].", ".$ship_county['0'].", ".$ship_state['0'].", ".$ship_zipcode['0'].", ".$ship_country['0'];  ?>
			</div>
			<div class="form-group">
				  Email : <?php $ship_to_email = json_decode($full_order_data['0']['ship_to_email']); 
						echo getFirstEmail($ship_to_email['0']);  ?>					
			</div>
			<div class="form-group">
				  Phone : <?php $ship_to_phone = json_decode($full_order_data['0']['ship_to_phone']); echo $ship_to_phone['0'];  ?>					
			</div>
		</div>
	</div>
	</div>
	<!-- <div class="col-md-12" style="border-left: 1px solid #000;border-right: 1px solid #000;padding: 0 0px 0 13px;">
		<div class="col-md-2">
			<div class="box-header">
			  <h3 class="box-title"></h3>
			</div>
		</div>
		<div class="col-md-10" style="border-left: 1px solid #000;border-bottom: 1px solid #000;">
			<div class="box-header">
			  <h3 class="box-title">Special Instructions</h3>
			</div>
		</div>
	</div>
	<div class="col-md-12" style="border-left: 1px solid #000;border-right: 1px solid #000;padding: 0 0px 0 13px;">
		<div class="col-md-2">
			<div class="box-header">
			  <h3 class="box-title"></h3>
			</div>
		</div>
		<div class="col-md-10" style="border-left: 1px solid #000;border-bottom: 1px solid #000;">
			<div class="box-header">
			  <h3 class="box-title">Bol Generated API : #1FX205</h3>
			</div>
		</div>
	</div> -->
	<div class="col-md-12" style="border-bottom: 1px solid #000;border-left: 1px solid #000;border-right: 1px solid #000;">
		<div class="col-md-2">
			<div class="box-header">
			  <h3 class="box-title"></h3>
			</div>
		</div>

		<div class="col-md-10" style="border-left: 1px solid #000;padding: 20px 20px;">
		<div class="company_name_cls" style="padding: 2px 4px;">
 			<b>Compnay Name</b> : <?php  echo $userCompanyName;  ?>
	 	</div>
		<!--<div class="job_name_cls" style="padding: 2px 4px;">
 			<b>Job Name</b> : <?php $job_name = json_decode($full_order_data['0']['job_name']); echo $job_name['0'];  ?>
	 	</div>-->
 			<table class="table table-bordered custom_cart_cls">
				<thead>
					<tr>
					  <!-- <th>Double Check Work</th>	
					  <th>Cabinet Section</th> -->
					  <th>Cabinet Name</th>
					   <th>Cabinet Description</th>
					  <!-- <th>Cabinets Color</th>
					  <th>SKU</th> -->
					  <th>Weight</th>
					 <!--  <th>Unit Price</th>
					  <th>Total Price</th> -->
					  <th>Quantity</th>
					  <th>Pull</th>
					  <th>Assemble</th>
					  <th>Deliver</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$all_total = "0";
							
						$replaceString = array('"',']','[','lbs');
						$finalCartWeight = str_replace($replaceString,'', $full_order_data['0']['cart_product_weight']);
						$room_data = json_decode($full_order_data['0']['room_data']);
						foreach($room_data as $key => $val)
						{
							?><tr><th colspan="8"><?php echo $key; ?></th></tr><?php
							$sku_val = $val->product_sku;
							$weight_val = $val->product_weight;
							$cost_val = $val->product_cost;
							$cabinets_id_val = $val->product_cabinets_id;
							$checkbox_val1 = $val->checkbox_val1;
							$checkbox_val2 = $val->checkbox_val2;
							$product_ids = $val->product_ids;
							$product_name = $val->product_name;
							$cabinet_quantity = $val->product_quantity;
							$product_color = $val->product_cabinets_color;
							$product_description = $val->product_cabinets_description;
							$cabinet_tot_price = $val->product_tot_price;
							$product__check_box_pulled = $val->product_check_box_pulled;
							$product__check_box_assembled = $val->product_check_box_assembled;
							
							$product__check_box_delivered = $val->product_check_box_delivered;
							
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
								$cart_product[$i]['product_ids'] = $product_ids[$i];
								$cart_product[$i]['product_check_box_pulled'] = $product__check_box_pulled;
								$cart_product[$i]['product_check_box_assembled'] = $product__check_box_assembled;
								$cart_product[$i]['product_check_box_delivered'] = $product__check_box_delivered;
							}
                             $i=1;
                             
                             $product_check_box_delivered=$product_check_box_assembled=$product_check_box_pulled=array();
									if (!empty($product__check_box_pulled)){
									  $product_check_box_pulled=explode(',',$product__check_box_pulled); 
									}
									if (!empty($product__check_box_assembled)){
									  $product_check_box_assembled=explode(',',$product__check_box_assembled); 
									}
									if (!empty($product__check_box_delivered)){
									  $product_check_box_delivered=explode(',',$product__check_box_delivered); 
									}
									    //echo count($product_check_box_pulled);
								
							foreach($cart_product as $cart_product1)
							{
								$all_total = $all_total + $cart_product1['cost'] * $cart_product1['product_quantity'];
								$q1 = $db->table('cabinets_product')
								   ->where('sku', $cart_product1['sku'])
								   ->get();
								$results = $q1->getRowArray();
								
								$cab_name = $db->table('cabinets_name')
										   ->where('id', $results['0']['cabinets_name'])
										   ->get();
								$cab_results = $cab_name->getRowArray();
								$cart_product1['product_description'] = str_replace("%39%","'",$cart_product1['product_description']);
								$cart_product1['product_description'] = str_replace('%34%','"',$cart_product1['product_description']);
								?>
									<tr>
									  <!-- <td>
									    <label class='container_chk_lbl'><input type='checkbox' <?php //echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php //echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span>
									  </td>	 -->	
									  <!-- <td><?php //echo $cab_results['0']['cabinets_name']; ?></td> -->
									  <td><?php echo $cart_product1['sku']; ?></td>
									 <!--  <td><?php //echo $cart_product1['product_color']; ?></td>
									  <td><?php //echo $cart_product1['sku']; ?></td> -->
									  <td><?php echo $cart_product1['product_description']; ?></td>
									  <td><?php echo $cart_product1['weight']." lbs"; ?></td>
									  <!-- <td><?php //echo "$".$cart_product1['cost']; ?></td>
									  <td><?php //echo "$".$cart_product1['cabinet_tot_price']; ?></td> -->
									  <td><?php echo $cart_product1['product_quantity']; ?></td>
									  <?php $key_d=str_replace(' ', '', $key);
									   $sku=$cart_product1['sku'].'~~'.$key_d; 
									  ?>
									 <td><input type="checkbox" <?php echo (in_array($sku,$product_check_box_pulled)) ? "checked" : "";?>  value="<?= $cart_product1['sku'].'~~'.$key_d?>" name="pulled<?=$key_d?>[]"></td>
                          <td><input type="checkbox" <?php echo (in_array($sku,$product_check_box_assembled)) ? "checked" : "";?>  name="assembled<?=$key_d?>[]" value="<?= $cart_product1['sku'].'~~'.$key_d?>"></td>
                          <td><input type="checkbox" <?php echo (in_array($sku,$product_check_box_delivered)) ? "checked" : "";?>  name="delivered<?=$key_d?>[]" value="<?= $cart_product1['sku'].'~~'.$key_d?>"></td>
									</tr>
									
								<?php  $i++;
							}		
						}
					?>
				</tbody>
				<tfoot>
					<?php 
						//$sales_tax_percentage = $full_order_data['0']['sales_tax'];
					?>
					<!-- <tr>
						<th colspan="3">Sub Total</th>
						<td></td>
						<td><?php //echo $finalCartWeight." lbs";?></td>
						<td></td>
						<td colspan="1"><?php //echo "$".number_format($all_total,2); ?></td>
						<td></td>
					</tr>
					
					<tr>
						<th colspan="3">Sales Tax (<?php //echo $sales_tax_percentage; ?>%)</th>
						<td></td>
						<th>-</th>
						<td></td>
						<td colspan="1">
							<?php
								//$sales_tax =  ( ($all_total * $sales_tax_percentage) / 100);

								//$sales_tax = number_format((float)$sales_tax, 2, '.', '');

								//echo "$".$sales_tax;
							?>
						</td>
						<td></td>
					</tr>

					<tr>
						<th colspan="3">Shipping</th>
						<td></td>
						<th>-</th>
						<td></td>
						<td colspan="1"><?php //if($full_order_data['0']['shipping_cost'] == "Provide me with shipping amount via email/phone") { echo "<b>TBD</b>"; }else{ echo $full_order_data['0']['shipping_cost']; } ?></td>
						<th></th>
					</tr>

					<tr>
						<th colspan="3">Grand Total</th>
						<td></td>
						<td><?php //echo $finalCartWeight." lbs";?></td>
						<td></td>
						<td colspan="1">
							<?php 
								//$grand_total = $all_total + $sales_tax + $full_order_data['0']['shipping_cost'];

								//echo "$".number_format($grand_total,2);
							?>
						</td>
						<td></td>
					</tr> -->
				</tfoot>
			</table>
			<div class="order_comment_cls" style="padding: 10px 4px;">
	 			<b>Note</b> : <?php $order_comment = json_decode($full_order_data['0']['order_comment']); echo $order_comment['0'];  ?>
	 		<table class="table table-bordered custom_cart_cls">
    <thead>
        <tr>
            <th>Issue Type</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Missing</td>
            <td><textarea name="missing_details" placeholder="Enter details here" /><?=$full_order_data[0]['missing']?></textarea>
        </tr>
        <tr>
            <td>Damaged</td>
            <td><textarea name="damaged_details" placeholder="Enter details here" /><?=$full_order_data[0]['damaged']?></textarea>
        </tr>
        <tr>
            <td>Undeliverable</td>
            <td><textarea name="undeliverable_details" placeholder="Enter details here" /><?=$full_order_data[0]['Undeliverable']?></textarea>
        </tr>
        <tr>
            <td>Date Problems</td>
            <td><textarea name="date_problems_details" placeholder="Enter details here" /><?=$full_order_data[0]['date_problems']?></textarea>
        </tr>
    </tbody>
</table>

		 	</div>
			<div class="print_btn_picklist" style="float:right; padding: 10px 4px;">
				<!--a class="btn btn-primary" href="<?php //echo base_url()."admin/warehouse_pick_list_print/".$full_order_data[0]['id'];?>">Save and Print Picklist</a-->
				
				<button type="submit">Save and Print Picklist</button>
			</div>
		</div>
	</div>
</div>	</form>