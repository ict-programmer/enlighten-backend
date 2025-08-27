<style>
.link_dis{cursor: not-allowed}
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.form-group{    margin-bottom: 8px;}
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

 .loading {
  position: fixed;
  z-index: 999;
  height: 2em;
  width: 2em;
  overflow: show;
  margin: auto;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
}

/* Transparent Overlay */
.loading:before {
  content: '';
  display: block;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
    background: radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0, .8));
  background: -webkit-radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0,.8));
}


/* :not(:required) hides these rules from IE9 and below */
.loading:not(:required) {
  /* hide "loading..." text */
   color: transparent;
  text-shadow: none;
  background-color: transparent;
  border: 0;
}

.loading:not(:required):after {
  content: '';
  display: block;
  font-size: 30px;
  width: 1em;
  height: 1em;
  margin-top: -0.5em;
  -webkit-animation: spinner 150ms infinite linear;
  -moz-animation: spinner 150ms infinite linear;
  -ms-animation: spinner 150ms infinite linear;
  -o-animation: spinner 150ms infinite linear;
  animation: spinner 150ms infinite linear;
  border-radius: 0.5em;
  -webkit-box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;
box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;
}

.loading span{position: absolute; color:#fff; bottom: -70px; left: -85px; width:220px; display: inline-block;}


/* Animation */

@-webkit-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@-moz-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@-o-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}

/*****radio***********/

[type="radio"]:checked,
[type="radio"]:not(:checked) {
    position: absolute;
    left: -9999px;
}
[type="radio"]:checked + label,
[type="radio"]:not(:checked) + label
{
    position: relative;
    padding-left: 28px;
    cursor: pointer;
    line-height: 20px;
    display: inline-block;
    margin-bottom:0;
}
[type="radio"]:checked + label:before,
[type="radio"]:not(:checked) + label:before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 18px;
    height: 18px;
    border: 1px solid #ddd;
    border-radius: 100%;
    background: #fff;
}
[type="radio"]:checked + label:after,
[type="radio"]:not(:checked) + label:after {
    content: '';
    width: 12px;
    height: 12px;
    background: #000;
    position: absolute;
    top: 3px;
    left:3px;
    border-radius: 100%;
    -webkit-transition: all 0.2s ease;
    transition: all 0.2s ease;
}
[type="radio"]:not(:checked) + label:after {
    opacity: 0;
    -webkit-transform: scale(0);
    transform: scale(0);
}

/*****radio***********/

</style>
<?php
$db = \Config\Database::connect();
$affiliate_id = 0;
if(service('request')->getUri()->getSegment(3))
{
	$affiliate_id = service('request')->getUri()->getSegment(3);
}else {
	$affiliate_id ="";
}
/* tax exemption code on behalf order */
/*if($this->uri->segment(3))
{
	$tax_user_id =$this->uri->segment(3);
} else if(!empty($_SESSION['cart_data']['affiliate_id']) && isset($_SESSION['cart_data']['affiliate_id'])) {
	$tax_user_id =$_SESSION['cart_data']['affiliate_id'];
} else {
	$tax_user_id = $_SESSION['logged_in']['userid'];
}*/
/* tax exemption code on behalf order */
$tax_user_id = session()->get('logged_in')['userid'];
$userDetails = getUserDetail($tax_user_id);
if($userDetails[0]->is_taxable_user ==1){	
 $sales_tax_percentage =0;	
}
?>
<div class="content-wrapper">
	<section class="content">

	  <div class="row">
		<form action="<?php echo base_url(); ?>admin/order_data_insert" id="myform" method="post">
		<section class="col-lg-6 connectedSortable">
		 <div class="box box-solid box-info">
			<div class="box-header">
				  <h3 class="box-title">Cart</h3>
          <h3 class="box-title back-t-cart" style="float:right;">
          <?php  if (session()->get('cart_data.is_shipping_quote') == 1 || session()->get('cart_data.is_shipping_quote') == 2) { ?>
            <a class="link_dis"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back To Cart</a>
          <?php  } else {   ?>
				  <a  href="<?php echo base_url(); ?>admin/insert_new_order/<?php echo session()->get('cart_data.catalogue') . '/' . $affiliate_id; ?>"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back To Cart</a>
          <?php } ?>
          </h3>
			</div>
			<div class="box-body">
 				<table class="table table-bordered custom_cart_cls">
 					 <b>Job Name</b> : <span class=""><?php	echo session()->get('cart_data.job_name'); ?></span>
					<thead>
						<tr>
							<!-- <th>Qty</th> -->
							<!-- <th>Item</th> -->
							<th>Double Check Work</th>
							<th>Cabinet Name</th>
							<th>Cabinet Description</th>
							<th>Weight</th>
 							<th>Unit Price</th>
 							<th>Total Price</th>
 							<th>Quantity</th>
							<?php if(session()->get('cart_data.is_assemble') == 1){ $extra_row ="<td></td>" ?>
 							<th>Assemble Cost</th>
							<?php } else { $extra_row =""; } ?>
						</tr>
					</thead>
					<tbody>
						<?php
							$replaceString = array('"',']','[','lbs');
							$finalCartWeight = str_replace($replaceString,'', $_SESSION['cart_data']['cart_product_weight']);
							$all_total = "0";
							$allCartWeight = 0;
							$total_assemble_price = 0;
							if(!empty($_SESSION['cart_data'])){
								$room_data = json_decode($_SESSION['cart_data']['room_data']);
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
										if($cart_product1['product_quantity'] == 0 || $cart_product1['product_quantity'] < 0){
						                    $cart_product1['product_quantity'] = 1;
						                }
										$all_total = $all_total + $cart_product1['cost'] * $cart_product1['product_quantity'];
										$allCartWeight = $allCartWeight + $cart_product1['weight'] * $cart_product1['product_quantity'];
										$q1 = "SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
										$query1 = $db->query($q1);
										$results = $query1->getResultArray();	

										$cart_product1['cabinet_description'] = str_replace("%39%","'",$cart_product1['cabinet_description']);
										$cart_product1['cabinet_description'] = str_replace('%34%','"',$cart_product1['cabinet_description']);
               
										$total_assemble_price = (float)$total_assemble_price + (float)$cart_product1['product_assemble_cost'];

										?>
											<tr>
												<!-- <th>1</th> -->
												<!-- <th><?php //echo $cart_product1['sku']; ?></th> -->
												<th><label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span></th>
												<td><?php echo $cart_product1['sku']; ?></td>
												<!-- <th><?php //echo $cart_product1['cabinet_color']; ?></th> -->
												<td><?php echo $cart_product1['cabinet_description']; ?></td>
												<td><?php echo $cart_product1['weight']." lbs"; ?></td>
 												<td><?php echo "$".$cart_product1['cost']; ?></td>
 												<td><?php $product_act_tot = (float)$cart_product1['cost'] * (float)$cart_product1['product_quantity']; echo "$".number_format($product_act_tot,2); ?></td>
 												<td><?php echo $cart_product1['product_quantity']; ?></td>
												<?php if (session()->get('cart_data.is_assemble') == 1) { ?>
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
								<input type="hidden" name="bill_to_name[]" value="<?php echo session()->get('cart_data.bill_to_name'); ?>" />
								<input type="hidden" name="bill_to_address[]" value="<?php echo session()->get('cart_data.bill_to_address'); ?>" />
								<input type="hidden" name="bill_to_email[]" value="<?php echo session()->get('cart_data.bill_to_email'); ?>" />
								<input type="hidden" name="bill_to_phone[]" value="<?php echo session()->get('cart_data.bill_to_phone'); ?>" />
								
								<input type="hidden" name="ship_to_name[]" value="<?php echo session()->get('cart_data.ship_to_name'); ?>" />
								<input type="hidden" name="ship_to_address[]]" value="<?php echo session()->get('cart_data.ship_to_address'); ?>" />
								<input type="hidden" name="ship_to_email[]" value="<?php echo session()->get('cart_data.ship_to_email'); ?>" />
								<input type="hidden" name="ship_to_phone[]" value="<?php echo session()->get('cart_data.ship_to_phone'); ?>" />
								
								<!--<input type="hidden" name="purchase_order_name[]" value="<?php echo $_SESSION['cart_data']['purchase_order_name']; ?>" />
								<input type="hidden" name="invoice_number[]" value="<?php echo $_SESSION['cart_data']['invoice_number']; ?>" />-->
								
								<input type="hidden" name="product_img_src[]" value="<?php echo session()->get('cart_data.product_img_src'); ?>" />
								<input type="hidden" name="product_img_name[]" value="<?php echo session()->get('cart_data.product_img_name'); ?>" />
								<input type="hidden" name="inventory_val[]" value="<?php echo session()->get('cart_data.inventory_val'); ?>" />
								<input type="hidden" name="product_description_val[]" value="<?php echo session()->get('cart_data.product_description_val'); ?>" />
								<input type="hidden" name="job_name[]" value="<?php echo session()->get('cart_data.job_name'); ?>" />
								<input type="hidden" name="order_comment[]" value="<?php echo session()->get('cart_data.order_comment'); ?>" />
								
								
								<input type="hidden" name="room_data" value='<?php echo session()->get('cart_data.room_data'); ?>' />
                <?php if (session()->get('cart_data.is_shipping_quote') == 1 || session()->get('cart_data.is_shipping_quote') == 2) { ?>
                    <input type="hidden" name="is_shipping_quote" value='<?php echo session()->get('cart_data.is_shipping_quote'); ?>' />
                    <input type="hidden" name="order_shipping_cost" value='<?php echo session()->get('cart_data.order_shipping_cost'); ?>' />
                <?php } ?>

								<input type="hidden" name="affiliate_id" value='<?php echo $affiliate_id; ?>' />

								<?php }
 						?>
					</tbody>
					<tfoot>
						<tr>
							
							<th colspan="2">Sub Total</th>
							<td></td>
							<td><?php echo $allCartWeight." lbs"; ?></td>
							<td></td>
							<td class="all_cart_pro_total"><?php echo "$".number_format($all_total,2); ?></td>
							<td colspan="1"></td>
							<?php if (session()->get('cart_data.is_assemble') == 1) { ?>
							<td><?php echo "$". number_format((float)$total_assemble_price, 2, '.', ''); ?></td>
							<?php } ?>
						</tr>
						<tr>
							<?php $fuelCharges = getPaymentCharges('fuel_charges_value');?>
							<td colspan="2"><b>Fuel Charges<span class="fuel_charges">(<?php echo $fuelCharges."%"; ?>)</b></span></td>
							<td></td>
							<td>-</td>
							<td></td>
							
							<td class="full_cart_fuel_charges">
								<?php
									$fuelChargesOrder =  ( ($all_total * $fuelCharges) / 100);
									$totalFuelCharges = number_format((float)$fuelChargesOrder, 2, '.', '');
									echo "$".$totalFuelCharges;
								?>
							</td>
							<td colspan="1"></td> 
							<?php echo $extra_row;?>
						</tr>
						<?php if($_SESSION['cart_data']['is_assemble'] == 1){
						  $assemble_price_for_cabinetry = $total_assemble_price;
						  ?>
						  <tr>
							<th colspan="2">Cabinetry Assembly Cost</th>
							<td></td>
							<td>-</td>
							<td></td>
							<td class="assemble_cost_cabinets">
								<?php echo "$".number_format((float)$total_assemble_price, 2, '.', ''); ?>
							</td> 
							<td></td>
							<?php echo $extra_row;?>
						  </tr>
						  <?php } else {
							$assemble_price_for_cabinetry = 0;
						  } 
						  ?>
						
						
			  		
              <?php if(isset($_SESSION['cart_data']['is_shipping_quote']) && $_SESSION['cart_data']['is_shipping_quote'] == 1 || isset($_SESSION['cart_data']['is_shipping_quote']) && $_SESSION['cart_data']['is_shipping_quote'] == 2 &&$_SESSION['cart_data']['stock_check_shipping_type'] == 1){
                $shipping_cost = $_SESSION['cart_data']['order_shipping_cost'];
                $shipping_charges_arr = $_SESSION['cart_data']['shipping_charges_arr'];
                $shipping_charges_arr_decode = json_decode($_SESSION['cart_data']['shipping_charges_arr']);
              ?>
              <tr>
				  <th colspan="8">Shipping Charges</th>

			  </tr>
			  <?php 
				foreach($shipping_charges_arr_decode as $kk => $vv){
					if($vv > 0){
			  ?>
				  <tr>
					  <th colspan="2"><?php echo $kk;?></th>
					  <td></td>
					  <td></td>
					  <td></td>
					  <td><?php echo "$".number_format((float)$vv, 2, '.', ''); ?></td>
					  <td></td>
					  <?php echo $extra_row;?>
				  </tr>
				<?php } } ?>
			  
              <?php 
			  } else if(isset($_SESSION['cart_data']['is_shipping_quote']) && $_SESSION['cart_data']['is_shipping_quote'] == 2 && $_SESSION['cart_data']['stock_check_shipping_type'] == 2){
				$shipping_cost = $_SESSION['cart_data']['order_shipping_cost'];
                $shipping_charges_arr = 0;
			  ?>
			  <tr>
				  <th colspan="2">Shipping Charges</th>
				  <td></td>
				  <td></td>
				  <td></td>
				  <td><?php echo "$".number_format((float)$shipping_cost, 2, '.', ''); ?></td>
				  <td></td>
				  <?php echo $extra_row;?>
			  </tr>
			  
			  
			  <?php
			  } else { 
				$shipping_cost = 0;
				$shipping_charges_arr = 0;
			  ?>
			  <tr>
				  <th colspan="2">Shipping Charges</th>
				  <td class="shipping_cost" colspan="5">
					<input type="radio" id="self_ship" name="self_ship" class="shipp_radio_sel" value="I will pick up my order">
					<label for="self_ship" style="font-size: 14px; font-weight:normal;">I will pick up my order</label> <br>
					<input type="radio" id="pro_ship" name="self_ship" class="shipp_radio_sel" checked value="Provide me with shipping amount via email/phone">
					<label for="pro_ship" style="font-size: 14px; font-weight:normal;">Provide me with shipping amount via email/phone</label>
					<p style="color:red;">NOTE: Shipping charges are independently from this order.</p>   
				  </td>   
			  </tr>
            <?php } ?>   
			
			<tr>
				<td colspan="2"><b>Sales Tax <span class="tax_percent">(<?php echo $sales_tax_percentage."%"; ?>)</b></span><p style="color:red;">NOTE: 'Sales Tax' will be calculated as per your Ship To 'County'.</p></td>
				<td></td>
				<td>-</td>
				<td></td>
				<td class="full_cart_tax">
					<?php
						//$tot_for_sale_tax = $all_total + $shipping_cost + $assemble_price_for_cabinetry + $totalFuelCharges;
            $tot_for_sale_tax = $all_total;
						//pr($tot_for_sale_tax);
						$sales_tax =  ( ($tot_for_sale_tax * $sales_tax_percentage) / 100);
						$sales_tax = number_format((float)$sales_tax, 2, '.', '');
						echo "$".$sales_tax;

					?>
				</td>
				<td colspan="1"></td> 
				<?php echo $extra_row;?>
			</tr>
			
			<tr class="credit_card_charges_row" <?php echo (isset($_SESSION['authorize_payment_err']['type']) && $_SESSION['authorize_payment_err']['type'] != "credit_card") ? "style='display:none'" : "";?>>
                <?php 
                $credit_charges = getCreditCardCharges();
                $credit_card_charges = $credit_charges['option_value']/100;
                ?>
                <th colspan="2">Credit Card Charges(<span class="credit_card_percent_show_cls"><?php echo $credit_charges['option_value']; ?></span>%)</th>
                <td></td>
                <td>-</td>
                <td></td>

                <td class="credit_card_charges">
                    <?php
                    $g_total = $all_total + $sales_tax + $ship_charge + $shipping_cost + $assemble_price_for_cabinetry + $fuelChargesOrder;
                    $credit_charges_amount = $g_total * $credit_card_charges;
                    $credit_charges_amount = number_format((float)$credit_charges_amount, 2, '.', '');
					if($_SESSION['authorize_payment_err']['type'] == "ach_paym" || $_SESSION['authorize_payment_err']['type'] == "debit_card") {
						$credit_charges_amount = 0.00;
					}
                    echo "$".number_format((float)$credit_charges_amount, 2, '.', '');
                     ?>
                </td> 
                <td></td>
				<?php echo $extra_row;?>
              </tr>
			<tr class="ach_charges_row" <?php echo ($_SESSION['authorize_payment_err']['type'] == "ach_paym") ? "" : "style='display:none'";?>>
                <th colspan="2">ACH Charges</th>
                <td></td>
                <td>-</td>
                <td></td>

                <td class="ach_charges">
                    <?php
					$ach_charges_amount =0;
					if($_SESSION['authorize_payment_err']['type'] == "ach_paym") {
						$ach_charges_amount = getPaymentCharges('ach_pay_charges');
					}
                    echo "$".number_format((float)$ach_charges_amount, 2, '.', '');
                     ?>
                </td> 
                <td></td>
				<?php echo $extra_row;?>
            </tr>
			  
			<tr class="debit_card_charges_row" <?php echo ($_SESSION['authorize_payment_err']['type'] == "debit_card") ?  "" : "style='display:none'";?>>
                <th colspan="2">Debit Card Charges</th>
                <td></td>
                <td>-</td>
                <td></td>

                <td class="debit_card_charges">
                    <?php
					$debit_card_charges =0;
					if($_SESSION['authorize_payment_err']['type'] == "debit_card") {
						$debit_card_charges = getPaymentCharges('debit_card_charges');
					}
		            
                    echo "$".number_format((float)$debit_card_charges, 2, '.', '');
                     ?>
                </td> 
                <td></td>
				<?php echo $extra_row;?>
              </tr>
						
						<tr>
 								<th colspan="2">Grand Total</th>
 								<td></td>
 								<td><?php echo $allCartWeight." lbs"; ?></td>
 								<td></td>
							<td class="full_cart_tot_inc_all">
								<?php 
									$grand_total = $all_total + $sales_tax + $shipping_cost + $ship_charge + $assemble_price_for_cabinetry + $credit_charges_amount + $ach_charges_amount + $debit_card_charges + $fuelChargesOrder;
									echo "$".number_format($grand_total,2);
								?>
								<?php
								 $tot_pro_cost1 = number_format((float)$all_total, 2, '.', '');
								 $tot_pro_cost = $tot_pro_cost1 + $assemble_price_for_cabinetry;
								 $deafault_ach_charge = getPaymentCharges('ach_pay_charges');
								 $deafault_debit_card_charges = getPaymentCharges('debit_card_charges');
								 $ach_payment_saving = number_format((float)($credit_charges_amount - $deafault_ach_charge), 2, '.', '');
								 $debit_card_payment_saving = number_format((float)($credit_charges_amount - $deafault_debit_card_charges), 2, '.', '');
								?>
								<td class="full_cart_credit_charges" style="display:none;"><?php echo $credit_card_charges; ?></td> 
								<td class="full_cart_total_amount" style="display:none;"><?php echo $tot_pro_cost; ?></td>
								<td class="all_cart_total_only" style="display:none;"><?php echo $tot_pro_cost1; ?></td>
								<td class="shipping_quote_charges" style="display:none;"><?php echo $shipping_cost; ?></td>
								<td class="credit_card_percent_val_cls" style="display:none;"><?php echo $credit_charges[0]['option_value']; ?></td>
								<td class="saving_credit_card_charges" style="display:none;"><?php echo $credit_charges_amount; ?></td>
								<td class="fuel_charges_for_cart" style="display:none;"><?php echo $totalFuelCharges; ?></td>

							</td>
							<td></td>
							<?php echo $extra_row;?>
							<!-- <td></td> --> 
						</tr>
					</tfoot>
	
 				</table>
 					<div class="order_comment_cls" style="padding:6px;">
 						<b>Comment</b> : <?php	echo $_SESSION['cart_data']['order_comment']; ?>
 					</div>	
			</div>
		  </div>



		<!--   <div class="col-md-12 custom_product_select_val_cls">
			<div class="col-md-4" style="padding: 0px;"> -->
				
					<div class="box box-primary custom_order_bill_form_cls">
					<div class="row">
					<?php
					$user_id = session()->get('logged_in')['userid'];
					$q2 = "SELECT * FROM user_register WHERE id = $user_id";
					$query2 = $db->query($q2);
					$results2 = $query2->getResultArray();
						
					?>
					
					<div class="col-md-6">
					<div class="box-header">
					  <h3 class="box-title"><b>Bill To:</b></h3>
					</div>
					<div class="box-body">
					<div class="form-group">
					  Name<span class="asterisk">*</span>  : <input type="text" class="form-control bill_to_name" name="bill_to_name" value="<?php echo @$results2['0']['first_name']." ".$results2['0']['last_name']; ?>">
					  <div class="err_bill_to_name"></div>
					</div>
					<div class="form-group">
					  Address<span class="asterisk">*</span>  : <textarea class="form-control bill_to_address" rows="2" placeholder="Enter ..." name="bill_to_address"><?php echo @$results2['0']['address']; ?></textarea>
					  <div class="err_bill_to_address"></div>
					</div>
					<div class="form-group">
					  City<span class="asterisk">*</span>  : <input name="bill_to_city" id="bill_to_city" type="text" class="form-control" value="<?php echo @$results2['0']['city']; ?>"/>
						<div class="err_bill_to_city"></div>
					</div>
					<div class="form-group">
					  State<span class="asterisk">*</span>  : <select class="form-control" name="bill_to_state" id="bill_to_state">
									<?php
										foreach ($states as $val) 
										{
									?>
										<option value="<?php echo $val['state'];  ?>" <?php if(@$results2['0']['state'] == $val['state']){ echo "selected"; } ?>><?php echo $val['state'];  ?></option>
									<?php } ?>
								</select>
						<div class="err_bill_to_state"></div>
					</div>
					<div class="form-group">
							County<span class="asterisk">*</span>  : 
								<div class="county_field_bill_to">
									<?php if(@$results2['0']['state'] == "Florida"){?>
										<select class="form-control" name="bill_to_county" id="bill_to_county">
											<?php
												foreach ($counties as $value) 
												{
											?>
												<option value="<?php echo $value['counties'];  ?>" <?php if(@$results2['0']['county'] == $value['counties']){ echo "selected"; } ?>><?php echo $value['counties'];  ?></option>
											<?php } ?>
										</select>
									<?php } else { ?>
										<input name="bill_to_county" id="bill_to_county" type="text" class="form-control" value="<?php echo @$results2['0']['county']; ?>"/>
									<?php } ?>
								</div>		
							<div class="err_bill_to_county"></div>
					</div>
					<div class="form-group">
					  Country<span class="asterisk">*</span>  : <input name="bill_to_country" id="bill_to_country" type="text" class="form-control" value="<?php echo @$results2['0']['country']; ?>"/>
						<div class="err_bill_to_country"></div>
					</div>
					<div class="form-group">
					  Zip<span class="asterisk">*</span>  : <input name="bill_to_zip" id="bill_to_zip" type="text" class="form-control" value="<?php echo @$results2['0']['zipcode']; ?>"/>
						<div class="err_bill_to_zip"></div>
					</div>
					<div class="form-group">
					  Email<span class="asterisk">*</span>  : <input type="text" class="form-control bill_to_email" name="bill_to_email" value="<?php echo @$results2['0']['email']; ?>">
					  <div class="err_bill_to_email"></div>
					</div>
					<div class="form-group">
					  Phone<span class="asterisk">*</span>  : <input type="text" class="form-control bill_to_phone" name="bill_to_phone" value="<?php echo @$results2['0']['cell_phone']; ?>">
					  <div class="err_bill_to_phone"></div>
					</div>	
						</div>							
					</div>

					<?php

					if (!empty(session()->get('affiliate_id'))) {
						$affiliate_id = session()->get('affiliate_id'); 
						$query1 = $db->query("SELECT * FROM user_register WHERE id = ?", [$affiliate_id]);
						$results = $query1->getResultArray();
					?>
					
					

					<div class="col-md-6 ship_to_div_con">
						<div class="box-header">
						  <h3 class="box-title"><b>Ship To:</b></h3>
						</div>
						<div class="box-body">

					<?php if (!empty(session()->get('cart_data')['ship_to_email'])) { ?>

					<div class="form-group">
					  Name<span class="asterisk">*</span>  : <input type="text" value="<?php echo $_SESSION['cart_data']['ship_to_name']; ?>" class="form-control ship_to_name" name="ship_to_name" value="">
					  <div class="err_ship_to_name"></div>
					</div>
					<div class="form-group">
					  Address<span class="asterisk">*</span>  : <textarea class="form-control ship_to_address" rows="2" placeholder="Enter ..." name="ship_to_address"><?php echo $_SESSION['cart_data']['ship_to_address']; ?></textarea>
					  <div class="err_ship_to_address"></div>
					</div>
					<div class="form-group">
					  City<span class="asterisk">*</span>  : <input name="ship_city" id="ship_city" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_city']; ?>"/>
						<div class="err_ship_to_city"></div>
					</div>
					<div class="form-group">
					  State<span class="asterisk">*</span>  : <select class="form-control" name="ship_state" id="ship_state">
									<?php
										foreach ($states as $val) 
										{
									?>
										<option value="<?php echo $val['state'];  ?>" <?php if($_SESSION['cart_data']['ship_to_state'] == $val['state']){ echo "selected"; } ?>><?php echo $val['state'];  ?></option>
									<?php } ?>
								</select>
						<div class="err_ship_to_state"></div>
					</div>
					<div class="form-group">
							County<span class="asterisk">*</span>  : 
								<div class="county_field">
									<?php if($_SESSION['cart_data']['ship_to_state'] == "Florida"){?>
										<select class="form-control" name="ship_county" id="ship_county">
											<?php
												foreach ($counties as $value) 
												{
											?>
												<option value="<?php echo $value['counties'];  ?>" <?php if($_SESSION['cart_data']['ship_to_county'] == $value['counties']){ echo "selected"; } ?>><?php echo $value['counties'];  ?></option>
											<?php } ?>
										</select>
									<?php } else { ?>
										<input name="ship_county" id="ship_county" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_county']; ?>"/>
									<?php } ?>
								</div>		
							<div class="err_ship_to_county"></div>
					</div>
					<div class="form-group">
					  Country<span class="asterisk">*</span>  : <input name="ship_country" id="ship_country" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_country']; ?>"/>
						<div class="err_ship_to_country"></div>
					</div>
					<div class="form-group">
					  Zip<span class="asterisk">*</span>  : <input name="ship_zip" id="ship_zip" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_zipcode']; ?>"/>
						<div class="err_ship_to_zip"></div>
					</div>
					<div class="form-group">
					  Email<span class="asterisk">*</span>  : <input type="text" value="<?php echo $_SESSION['cart_data']['ship_to_email']; ?>" class="form-control ship_to_email" name="ship_to_email" value="">
					  <div class="err_ship_to_email"></div>
					</div>
					<div class="form-group">
					  Phone<span class="asterisk">*</span>  : <input type="text" value="<?php echo $_SESSION['cart_data']['ship_to_phone']; ?>" class="form-control ship_to_phone" name="ship_to_phone" value="">
					  <div class="err_ship_to_phone"></div>
					</div>

					<?php } else { ?>

					<div class="form-group">
					  Name<span class="asterisk">*</span>  : <input type="text" value="<?php echo @$results['0']['first_name']." ".$results['0']['last_name']; ?>" class="form-control ship_to_name" name="ship_to_name" value="">
					  <div class="err_ship_to_name"></div>
					</div>
					<div class="form-group">
					  Address<span class="asterisk">*</span>  : <textarea class="form-control ship_to_address" rows="2" placeholder="Enter ..." name="ship_to_address"><?php echo @$results['0']['address']; ?></textarea>
					  <div class="err_ship_to_address"></div>
					</div>
					<div class="form-group">
					  City<span class="asterisk">*</span>  : <input name="ship_city" id="ship_city" type="text" class="form-control" value="<?php echo @$results['0']['city']; ?>"/>
						<div class="err_ship_to_city"></div>
					</div>
					<div class="form-group">
					  State<span class="asterisk">*</span>  : <select class="form-control" name="ship_state" id="ship_state">
									<?php
										foreach ($states as $val) 
										{
									?>
										<option value="<?php echo $val['state'];  ?>" <?php if(@$results['0']['state'] == $val['state']){ echo "selected"; } ?>><?php echo $val['state'];  ?></option>
									<?php } ?>
								</select>
						<div class="err_ship_to_state"></div>
					</div>
					<div class="form-group">
							County<span class="asterisk">*</span>  : 
								<div class="county_field">
									<?php if(@$results['0']['state'] == "Florida"){?>
										<select class="form-control" name="ship_county" id="ship_county">
											<?php
												foreach ($counties as $value) 
												{
											?>
												<option value="<?php echo $value['counties'];  ?>" <?php if(@$results['0']['county'] == $value['counties']){ echo "selected"; } ?>><?php echo $value['counties'];  ?></option>
											<?php } ?>
										</select>
									<?php } else { ?>
										<input name="ship_county" id="ship_county" type="text" class="form-control" value="<?php echo @$results['0']['county']; ?>"/>
									<?php } ?>
								</div>		
							<div class="err_ship_to_county"></div>
					</div>
					<div class="form-group">
					  Country<span class="asterisk">*</span>  : <input name="ship_country" id="ship_country" type="text" class="form-control" value="<?php echo @$results['0']['country']; ?>"/>
						<div class="err_ship_to_country"></div>
					</div>
					<div class="form-group">
					  Zip<span class="asterisk">*</span>  : <input name="ship_zip" id="ship_zip" type="text" class="form-control" value="<?php echo @$results['0']['zipcode']; ?>"/>
						<div class="err_ship_to_zip"></div>
					</div>
					<div class="form-group">
					  Email<span class="asterisk">*</span>  : <input type="text" value="<?php echo @$results['0']['email']; ?>" class="form-control ship_to_email" name="ship_to_email" value="">
					  <div class="err_ship_to_email"></div>
					</div>
					<div class="form-group">
					  Phone<span class="asterisk">*</span>  : <input type="text" value="<?php echo @$results['0']['cell_phone']; ?>" class="form-control ship_to_phone" name="ship_to_phone" value="">
					  <div class="err_ship_to_phone"></div>
					</div>

					<?php } ?>

						</div>
					</div>

			 <?php } else { ?>

					
					<div class="col-md-6 ship_to_div_con">
						<div class="box-header">
						  <h3 class="box-title"><b>Ship To:</b></h3>
						</div>
						<div class="box-body">


					<?php if (!empty(session()->get('cart_data')['ship_to_email'])) { ?>

					<div class="form-group">
					  Name<span class="asterisk">*</span> : <input type="text" value="<?php echo $_SESSION['cart_data']['ship_to_name']; ?>" class="form-control ship_to_name" name="ship_to_name" value="">
					  <div class="err_ship_to_name"></div>
					</div>
					<div class="form-group">
					  Address<span class="asterisk">*</span> : <textarea class="form-control ship_to_address" rows="2" placeholder="Enter ..." name="ship_to_address"><?php echo $_SESSION['cart_data']['ship_to_address']; ?></textarea>
					  <div class="err_ship_to_address"></div>
					</div>
					<div class="form-group">
					  City<span class="asterisk">*</span> : <input name="ship_city" id="ship_city" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_city']; ?>"/>
						<div class="err_ship_to_city"></div>
					</div>
					<div class="form-group">
					  State<span class="asterisk">*</span> : <select class="form-control" name="ship_state" id="ship_state">
									<?php
										foreach ($states as $val) 
										{
									?>
										<option value="<?php echo $val['state'];  ?>" <?php if($_SESSION['cart_data']['ship_to_state'] == $val['state']){ echo "selected"; } ?>><?php echo $val['state'];  ?></option>
									<?php } ?>
								</select>
						<div class="err_ship_to_state"></div>
					</div>
					<div class="form-group">
							County<span class="asterisk">*</span>  : 
								<div class="county_field">
									<?php if($_SESSION['cart_data']['ship_to_state'] == "Florida"){?>
										<select class="form-control" name="ship_county" id="ship_county">
											<?php
												foreach ($counties as $value) 
												{
											?>
												<option value="<?php echo $value['counties'];  ?>" <?php if($_SESSION['cart_data']['ship_to_county'] == $value['counties']){ echo "selected"; } ?>><?php echo $value['counties'];  ?></option>
											<?php } ?>
										</select>
									<?php } else { ?>
										<input name="ship_county" id="ship_county" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_county']; ?>"/>
									<?php } ?>
								</div>		
							<div class="err_ship_to_county"></div>
					</div>
					<div class="form-group">
					  Country<span class="asterisk">*</span> : <input name="ship_country" id="ship_country" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_country']; ?>"/>
						<div class="err_ship_to_country"></div>
					</div>
					<div class="form-group">
					  Zip<span class="asterisk">*</span> : <input name="ship_zip" id="ship_zip" type="text" class="form-control" value="<?php echo $_SESSION['cart_data']['ship_to_zipcode']; ?>"/>
						<div class="err_ship_to_zip"></div>
					</div>
					<div class="form-group">
					  Email<span class="asterisk">*</span> : <input type="text" value="<?php echo $_SESSION['cart_data']['ship_to_email']; ?>" class="form-control ship_to_email" name="ship_to_email" value="">
					  <div class="err_ship_to_email"></div>
					</div>
					<div class="form-group">
					  Phone<span class="asterisk">*</span> : <input type="text" value="<?php echo $_SESSION['cart_data']['ship_to_phone']; ?>" class="form-control ship_to_phone" name="ship_to_phone" value="">
					  <div class="err_ship_to_phone"></div>
					</div>

					<?php } else { ?>

					<div class="form-group">
					  Name<span class="asterisk">*</span> : <input type="text" value="<?php echo @$results2['0']['first_name']." ".$results2['0']['last_name']; ?>" class="form-control ship_to_name" name="ship_to_name" value="">
					  <div class="err_ship_to_name"></div>
					</div>
					<div class="form-group">
					  Address<span class="asterisk">*</span> : <textarea class="form-control ship_to_address" rows="2" placeholder="Enter ..." name="ship_to_address"><?php echo @$results2['0']['address']; ?></textarea>
					  <div class="err_ship_to_address"></div>
					</div>
					<div class="form-group">
					  City<span class="asterisk">*</span> : <input name="ship_city" id="ship_city" type="text" class="form-control" value="<?php echo @$results2['0']['city']; ?>"/>
						<div class="err_ship_to_city"></div>
					</div>
					<div class="form-group">
					  State<span class="asterisk">*</span> : <select class="form-control" name="ship_state" id="ship_state">
									<?php
										foreach ($states as $val) 
										{
									?>
										<option value="<?php echo $val['state'];  ?>" <?php if(@$results2['0']['state'] == $val['state']){ echo "selected"; } ?>><?php echo $val['state'];  ?></option>
									<?php } ?>
								</select>
						<div class="err_ship_to_state"></div>
					</div>
					<div class="form-group">
							County<span class="asterisk">*</span>  : 
								<div class="county_field">
									<?php if(@$results2['0']['state'] == "Florida"){ ?>
										<select class="form-control" name="ship_county" id="ship_county">
											<?php
												foreach ($counties as $value) 
												{
											?>
												<option value="<?php echo $value['counties'];  ?>" <?php if(@$results2['0']['county'] == $value['counties']){ echo "selected"; } ?>><?php echo $value['counties'];  ?></option>
											<?php } ?>
										</select>
									<?php } else { ?>
										<input name="ship_county" id="ship_county" type="text" class="form-control" value="<?php echo @$results2['0']['county']; ?>"/>
									<?php } ?>
								</div>		
							<div class="err_ship_to_county"></div>
					</div>
					<div class="form-group">
					  Country<span class="asterisk">*</span> : <input name="ship_country" id="ship_country" type="text" class="form-control" value="<?php echo @$results2['0']['country']; ?>"/>
						<div class="err_ship_to_country"></div>
					</div>
					<div class="form-group">
					  Zip<span class="asterisk">*</span> : <input name="ship_zip" id="ship_zip" type="text" class="form-control" value="<?php echo @$results2['0']['zipcode']; ?>"/>
						<div class="err_ship_to_zip"></div>
					</div>
					<div class="form-group">
					  Email<span class="asterisk">*</span> : <input type="text" value="<?php echo @$results2['0']['email']; ?>" class="form-control ship_to_email" name="ship_to_email" value="">
					  <div class="err_ship_to_email"></div>
					</div>
					<div class="form-group">
					  Phone<span class="asterisk">*</span> : <input type="text" value="<?php echo @$results2['0']['cell_phone']; ?>" class="form-control ship_to_phone" name="ship_to_phone" value="">
					  <div class="err_ship_to_phone"></div>
					</div>

					<?php } ?>

		
					
						
					</div>
			<?php } ?>
					
					</div>

			</div>
				
		</section>
			
		<section class="col-lg-6">
		  <div class="box box-solid box-info">
			<div class="box-header">
				  <input type="radio" class="credit_or_not_credit_card" id="by_cre_card" name="credit_or_not_credit_card" checked value="by_credit_card">
				  <label for="by_cre_card" style="font-size: 18px; font-weight:normal;">I Will Pay Using Credit Card</label>
				  <span style="float:right;">(You save nothing.)</span>
			</div>
			<div class="box-body credit_card_div">
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							First Name<span class="asterisk">*</span> : <input type="text" class="form-control checkout_fname" name="checkout_fname" value="" />
							<div class="err_checkout_fname"></div>
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							Last Name<span class="asterisk">*</span> : <input type="text" class="form-control checkout_lname" name="checkout_lname" value="" />
							<div class="err_checkout_lname"></div>
						</div>	
					</div>	
				</div>
				<div class="row">
				<div class="col-lg-12">
				<div class="form-group">
				  Address<span class="asterisk">*</span> : <textarea class="form-control checkout_address" rows="2" name="checkout_address"><?php echo $_SESSION['cart_data']['bill_to_address']; ?></textarea>
				  <div class="err_checkout_address"></div>
				</div>
				</div>
				</div>
				<div class="row">
					<div class="col-lg-4">
						<div class="form-group"> 
							City<span class="asterisk">*</span> : <input type="text" class="form-control checkout_city" name="checkout_city" value="" />
							<div class="err_checkout_city"></div>
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							State<span class="asterisk">*</span> : <input type="text" class="form-control checkout_state" name="checkout_state" value="" />
							<div class="err_checkout_state"></div>
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							Zip Code<span class="asterisk">*</span> : <input type="text" class="form-control checkout_zipcode" name="checkout_zipcode" value="" />
							<div class="err_checkout_zipcode"></div>
						</div>	
					</div>
				</div>
					<div class="row">
				<div class="col-lg-12">				
				<div class="form-group">
				  Card Number<span class="asterisk">*</span> : <input type="text" class="form-control pt-encrypt card_number" name="card_number" value="" />
				  <div class="err_card_number"></div>
				</div>
				</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							Expiration Date<span class="asterisk">*</span> : <input type="text" class="form-control expiry_date" name="expiry_date" value="" />
							<span><strong>Format:</strong> MM/YY i.e 09/25</span>
							<div class="err_expiry_date"></div>
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							CVV Number<span class="asterisk">*</span> : <input type="text" class="form-control pt-encrypt cvv_number" name="cvv_number" value="" />
							<div class="err_cvv_number"></div>
						</div>	
					</div>	
				</div>
				<div class="row">
				<div class="col-lg-12">	
				<div class="form-group">
					<div class="checkbox">
						<label>
							<input type="checkbox" class="mem_chk_cls" /> 
							As The Account Holder I Agree To The Membership Terms And Conditions.
						</label>
					</div>
					<div class="err_mem_chk_cls"></div>
				</div>
				</div>
				</div>
				<div style="color:red;font-size:14px;">
					<?php
						if (session()->has('authorize_payment_err')['credit_card']) {
							echo session()->get('authorize_payment_err')['credit_card'];
							session()->remove('authorize_payment_err')['credit_card'];
						}
					?>
				</div>	
				<div class="row">

				<input type="hidden" name="custom_all_cart_total" id="cart_grand_total" value="<?php echo $grand_total; ?>">
			    <input type="hidden" name="updated_sales_tax" id="new_sales_tax" value="<?php echo $sales_tax_percentage; ?>"> 
				<input type="hidden" name="total_shipping_charges" id="total_shipping_charges" value="<?php echo $ship_charge; ?>">	
				<input type="hidden" name="representative_id" id="representative_id" value="<?php echo $_SESSION['cart_data']['rep_id']; ?>">
				<input type="hidden" name="parent_id" id="parent_id" value="<?php echo $_SESSION['cart_data']['parent_id']; ?>">
				<input type="hidden" name="ach_charges_order" id="ach_charges_order" value="<?php echo $ach_charges_amount; ?>">
				<input type="hidden" name="debit_card_charges" id="debit_card_charges" value="<?php echo $debit_card_charges; ?>">
				<input type="hidden" name="credit_card_charges_for_shopping" id="credit_card_charges_for_shopping" value="<?php echo $credit_charges_amount; ?>">
				<input type="hidden" name="assembly_charges_for_shopping" value="<?php echo $assemble_price_for_cabinetry; ?>">
				<input type="hidden" name="cart_product_weight[]" value="<?php echo $allCartWeight." lbs"; ?>" />
				<input type="hidden" name="all_cart_total[]" value="<?php echo $all_total; ?>" />
				<input type="hidden" name="shipping_charges_arr" value='<?php echo $shipping_charges_arr; ?>' />
				<input type="hidden" name="total_fuel_charges_for_order" value='<?php echo $totalFuelCharges; ?>' />				
				<div class="col-lg-12">	
				<div class="form-group" style="display: inline-block;width: 100%;">
					<!--<button type="submit" onclick="checkvalidation_checkout(event)" id ="final_frm_sub_btn" style="float: right;" class="btn btn-primary">Submit</button>-->
					<input type="submit" onclick="checkvalidation_checkout(event,'credit_card')" id ="final_frm_sub_btn" style="float: right;" name ="payment_btn" class="btn btn-primary final_frm_sub_btn" value="Submit">
				</div>
				</div>
				</div>
			</div>
			<!--<div class="box-footer">
				 <button type="submit" onclick="checkvalidation_checkout" class="btn btn-primary">Print / Email Receipt</button>
				<button type="submit" onclick="checkvalidation_checkout" class="btn btn-primary">Print</button>
				<button type="submit" onclick="checkvalidation_checkout" class="btn btn-primary">Return Email Buyer Confirm Agrees</button> 
			</div>-->
		  </div>
		  <div class="loading" style="display:none;"> <span>Please Wait Updating Infomration...</span> </div>
		</section>
		
		<section class="col-lg-6">
		  <div class="box box-solid box-info">
			<div class="box-header">
				  <input type="radio" class="credit_or_not_credit_card" id="by_debit_card" name="credit_or_not_credit_card" <?php echo ($_SESSION['authorize_payment_err']['type'] == "debit_card") ? "checked" : ""; ?> value="by_debit_card">
				  <label for="by_debit_card" style="font-size: 18px; font-weight:normal;">I Will Pay Using Debit Card</label>
				  <span style="float:right;" class="debit_card_saving_amount" >(<?php echo "You save $".$debit_card_payment_saving;?>)</span>
			</div>
			<div class="box-body debit_card_div" style="display:none;">
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							First Name<span class="asterisk">*</span> : <input type="text" class="form-control debit_checkout_fname" name="debit_checkout_fname" value="" />
							<div class="err_debit_checkout_fname"></div>
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							Last Name<span class="asterisk">*</span> : <input type="text" class="form-control debit_checkout_lname" name="debit_checkout_lname" value="" />
							<div class="err_debit_checkout_lname"></div>
						</div>	
					</div>	
				</div>
				<div class="row">
				<div class="col-lg-12">
				<div class="form-group">
				  Address<span class="asterisk">*</span> : <textarea class="form-control debit_checkout_address" rows="2" name="debit_checkout_address"><?php //echo $_SESSION['cart_data']['bill_to_address']; ?></textarea>
				  <div class="err_debit_checkout_address"></div>
				</div>
				</div>
				</div>
				<div class="row">
					<div class="col-lg-4">
						<div class="form-group"> 
							City<span class="asterisk">*</span> : <input type="text" class="form-control debit_checkout_city" name="debit_checkout_city" value="" />
							<div class="err_debit_checkout_city"></div>
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							State<span class="asterisk">*</span> : <input type="text" class="form-control debit_checkout_state" name="debit_checkout_state" value="" />
							<div class="err_debit_checkout_state"></div>
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							Zip Code<span class="asterisk">*</span> : <input type="text" class="form-control debit_checkout_zipcode" name="debit_checkout_zipcode" value="" />
							<div class="err_debit_checkout_zipcode"></div>
						</div>	
					</div>
				</div>
				<div class="row">
				<div class="col-lg-12">				
				<div class="form-group">
				  Card Number<span class="asterisk">*</span> : <input type="text" class="form-control pt-encrypt debit_card_number" name="debit_card_number" value="" />
				  <div class="err_debit_card_number"></div>
				</div>
				</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							Expiration Date<span class="asterisk">*</span> : <input type="text" class="form-control debit_expiry_date" name="debit_expiry_date" value="" />
							<span><strong>Format:</strong> MM/YY i.e 09/25</span>
							<div class="err_debit_expiry_date"></div>
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							CVV Number<span class="asterisk">*</span> : <input type="text" class="form-control pt-encrypt debit_cvv_number" name="debit_cvv_number" value="" />
							<div class="err_debit_cvv_number"></div>
						</div>	
					</div>	
				</div>
				<div style="color:red;font-size:14px;">
					<?php
						if (session()->has('authorize_payment_err')['debit_card']) {
							echo session()->get('authorize_payment_err')['debit_card'];
							session()->remove('authorize_payment_err')['debit_card'];
						}
					?>
				</div>	
				<div class="row">

				<div class="col-lg-12">	
				<div class="form-group" style="display: inline-block;width: 100%;">
					<input type="submit" onclick="checkvalidation_checkout(event,'debit_card')" id ="final_frm_sub_btn" style="float: right;" name ="payment_btn" class="btn btn-primary final_frm_sub_btn" value="Submit">
				</div>
				</div>
				</div>
			</div>
		  </div>
		</section>
		
		<section class="col-lg-6 ">
		  <div class="box box-solid box-info">
			<div class="box-header">
				  <input type="radio" class="credit_or_not_credit_card" id="n_cre_card" name="credit_or_not_credit_card" <?php echo ($_SESSION['authorize_payment_err']['type'] == "ach_paym") ? "checked" : ""; ?> value="pay_ach">
				  <label for="n_cre_card" style="font-size: 18px; font-weight:normal;">I Will Pay Using ACH</label>
				  <span style="float:right;" class="ach_saving_amount">(<?php echo "You save $".$ach_payment_saving;?>)</span>
			</div>
			<div class="box-body ach_div" style="display:none;">
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							First Name<span class="asterisk">*</span> : <input type="text" class="form-control ach_checkout_fname" name="ach_checkout_fname" value="" />
							<div class="err_ach_checkout_fname"></div>
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							Last Name<span class="asterisk">*</span> : <input type="text" class="form-control ach_checkout_lname" name="ach_checkout_lname" value="" />
							<div class="err_ach_checkout_lname"></div>
						</div>	
					</div>	
				</div>
				<div class="row">
				<div class="col-lg-12">
				<div class="form-group">
				  Address<span class="asterisk">*</span> : <textarea class="form-control ach_checkout_address" rows="2" name="ach_checkout_address"></textarea>
				  <div class="err_ach_checkout_address"></div>
				</div>
				</div>
				</div>
				<div class="row">
					<div class="col-lg-4">
						<div class="form-group"> 
							City<span class="asterisk">*</span> : <input type="text" class="form-control ach_checkout_city" name="ach_checkout_city" value="" />
							<div class="err_ach_checkout_city"></div>
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							State<span class="asterisk">*</span> : <input type="text" class="form-control ach_checkout_state" name="ach_checkout_state" value="" />
							<div class="err_ach_checkout_state"></div>
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							Zip Code<span class="asterisk">*</span> : <input type="text" class="form-control ach_checkout_zipcode" name="ach_checkout_zipcode" value="" />
							<div class="err_ach_checkout_zipcode"></div>
						</div>	
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							Account Number<span class="asterisk">*</span> : <input type="text" class="form-control account_number" name="account_number" value="" />
							<div class="err_account_number"></div>
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							Route Number<span class="asterisk">*</span> : <input type="text" class="form-control route_number" name="route_number" value="" />
							<div class="err_route_number"></div>
						</div>	
					</div>	
				</div>
				<div style="color:red;font-size:14px;">
					<?php
						if (session()->has('authorize_payment_err')['ach']) {
							echo session()->get('authorize_payment_err')['ach'];
							session()->remove('authorize_payment_err')['ach'];
						}
					?>
				</div>
			
				<div class="row">

					<div class="col-lg-12">	
						<div class="form-group" style="display: inline-block;width: 100%;">
							<input type="submit" onclick="checkvalidation_checkout(event,'ach')" id ="final_frm_sub_btn" style="float: right;" name ="payment_btn" class="btn btn-primary final_frm_sub_btn" value="Submit">
						</div>
					</div>
				</div>
			</div>
			
		  </div>
		</section>
		
		<section class="col-lg-6 ">
		  <div class="box box-solid box-info">
			<div class="box-header">
				  <input type="radio" class="credit_or_not_credit_card" id="n_cre_cardn_ach" name="credit_or_not_credit_card" value="not_credit_card_and_ach">
				  <label for="n_cre_cardn_ach" style="font-size: 18px; font-weight:normal;">I Will Pay By Cash/Wire Transfer</label>
				   <span style="float:right;" class="cash_saving_amount">(<?php echo "You save $".$credit_charges_amount;?>)</span>
			</div>
			<div class="box-body non_credit_card_div" style="display:none;">
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							<input type="radio" id="by_cash" name="payment_method" checked value="cash">
							<label for="by_cash">Cash</label>
							
							<!--<input type="radio" id="by_cheque" name="payment_method" value="cheque">
							<label for="for_cheque">Cheque</label>-->
				  
							<input type="radio" id="by_wire_transfer" name="payment_method" value="wire transfer">
							<label for="by_wire_transfer">Wire Transfer</label>
							
						</div>	
					</div>	
				</div>
			
				<div class="row">

					<div class="col-lg-12">	
						<div class="form-group" style="display: inline-block;width: 100%;">
							<input type="submit" onclick="checkvalidation_checkout(event,'cash')" id ="final_frm_sub_btn" style="float: right;" name ="payment_btn" class="btn btn-primary final_frm_sub_btn" value="Submit">
						</div>
					</div>
				</div>
			</div>
			
		  </div>
		</section>
		
		</form>
	  </div>
	</section>
</div>
 


 <script src="https://api.paytrace.com/assets/e2ee/paytrace-e2ee.js"></script>
 <script>
 		var url = "<?php echo base_url().'public_key.pem'; ?>";
        // This binds the form's submit event
        $(document).ready(function() {
        // do this first, or wrap in a try/catch to ensure the form is never un-hooked
        //paytrace.hookFormSubmit('#myform');
        //alert('hii');
        // set the key from an AJAX call (in this case via a relative URL)
        //paytrace.setKeyAjax(url);
        });
</script>
