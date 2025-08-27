<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>AdminLTE 2 | Dashboard</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="<?php echo base_url(); ?>assets/new_design/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />    
    <!-- FontAwesome 4.3.0 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />    
    <!-- Theme style -->
    <link href="<?php echo base_url(); ?>assets/new_design/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
    <link href="<?php echo base_url(); ?>assets/new_design/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<!-- DATA TABLES -->
    <link href="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
  </head>
  
  <body class="skin-blue" onload="window.print();">
<style>
@page {
  size: A4;
  margin: 0;
}
@media print {
	  html, body {
		width: 210mm;
		height: 297mm;
	  }
      .col-md-4, .col-md-6
      , .col-md-12 {
           float: left;               
      }

      .col-md-12 {
           width: 100%;
      }

       .col-md-6 {
            width: 50%;
       }

       .col-md-4 {
            width: 33.33333333333333%;
       }          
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
   .container_chk_lbl, .container_chk_lbl_01{margin-bottom:0px; height:30px; width:25px;}
   .redesigned-checkbox {
  text-align: left !important;
}
.star-lines {
  display: flex;
  align-items: center;
}

.star-lines label {
  margin-right: 10px;
}

.star-lines input {
  height: 30px;
  font-size: 12px;
}
td {
font-size:14px !important;	
}	

</style>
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
?>

<div style="padding:15px;width:calc(100% - 20px); ">
<table style="width:100%;border-collapse:collapse;">
    <tr>
	   <td style="padding:0">
			<table style="width:100%;border-collapse:collapse;">
				 <tr>
					 <td><h2 style="margin-left:0; text-align:center; font-size:20px; margin-top:2px; margin-bottom:2px;">Warehouse Pick List</h2></td>
				 </tr>
			</table>
		</td>
	</tr>
	<tr>
		<td style="padding:0px;  padding-top:0px;">
			<table style="width:100%;border-collapse:collapse;">
				<tr>
					<td colspan="2"> 
						<div class="redesigned-checkbox" style="font-size:16px; text-align:center; padding-top:0px;">
							<label style="margin-bottom:1px; font-size:16px;">
							<input type="checkbox" id="artStar" <?php echo  ($full_order_data[0]['art_start'] == 'on') ? "checked" : "";?> name="artStar"> ARTSTART
							</label>
							<div class="star-lines">
								<label style="margin-bottom:1px; font-size:16px;">
									<input type="checkbox" name="others" <?php echo  ($full_order_data[0]['other'] == 'on') ? "checked" : "";?>> 
								</label>
							   <?php // if($full_order_data[0]['other'] == 'on'){?>
							   <!-- <label>Date: <?=$full_order_data[0]['date_pick']?> </label>
								<label>vendor: <?=$full_order_data[0]['vendor']?></label>
								<label>Quote#: <?=$full_order_data[0]['others_quote_number']?></label>
								<label>Quote$: <?=$full_order_data[0]['others_quote_amount']?></label>
								<label>Order#: <?=$full_order_data[0]['others_order_number']?></label>
								-->
								 <input type="date" name="others_date" value ="<?=$full_order_data[0]['date_pick']?>" placeholder="Date" />
								<input type="text" value ="<?=$full_order_data[0]['vendor']?>" name="others_vendor" placeholder="Vendor" />
								<input type="text" value ="<?=$full_order_data[0]['others_quote_number']?>" name="others_quote_number" placeholder="Quote #" />
								<input type="text" value ="<?=$full_order_data[0]['others_quote_amount']?>" name="others_quote_amount" placeholder="Quote $" />
								<input type="text" value ="<?=$full_order_data[0]['others_order_number']?>" name="others_order_number" placeholder="Order #" />
								<?php //} ?>
							</div>
						</div>
					</td>
				</tr>
				<tr>
		           <td style="width:10%;border:2px solid #000; padding:3px;"><h3 style="font-size:16px; margin-top:0px; white-space:nowrap;"><b> <b><?php echo $orderType; ?></b> <?php echo $orderStatus; ?></h3>
						<h3 style="font-size:16px; margin-top:0px; white-space:nowrap;">
						  <b>Order #: </b><?php echo $full_order_data[0]['id']; ?>
						</h3>
						<h3 style="font-size:16px; margin-top:0px;">
						  <b>Job Name</b> : <?php $job_name = json_decode($full_order_data['0']['job_name']); echo $job_name['0'];  ?>
						</h3>
		              
		            </td>
					<td style="width:40%;border:2px solid #000; padding:3px; white-space:nowrap;">
						<h4 style="font-size:16px; margin-top:0px; margin-bottom:2px;"><b>Bill To :</b> <?php $bill_name = json_decode($full_order_data['0']['bill_to_name']); echo $bill_name['0'];  ?></h4>
						<div class="form-group" style="font-size:16px;">
						</div>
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
						<div class="form-group" style="font-size:16px;">
							  Address : <?php echo $bill_address['0'].", ".$bill_city['0'].", ".$bill_county['0'].", ".$bill_state['0'].", ".$bill_zipcode['0'].", ".$bill_country['0'];  ?>					
						</div>
						<div class="form-group" style="font-size:16px;">
							  Email : <?php $bill_email = json_decode($full_order_data['0']['bill_to_email']); echo $bill_email['0'];  ?>					
						</div>
						<div class="form-group" style="font-size:16px;">
							  Phone : <?php $bill_phone = json_decode($full_order_data['0']['bill_to_phone']); echo $bill_phone['0'];  ?>					
						</div>
					</td>
					<td style="width:50%;border:2px solid #000;padding:3px; white-space:nowrap;">
						<h4 style="font-size:16px; margin-top:0px; margin-bottom:2px;"><b>Ship To :</b><?php $ship_to_name = json_decode($full_order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?></h4>
						 <!--<div class="form-group" style="font-size:16px;">
						  Name : <?php $ship_to_name = json_decode($full_order_data['0']['ship_to_name']); echo $ship_to_name['0'];  ?>					
						</div>-->
						<div class="form-group" style="font-size:16px;">
								  Address : <?php echo $ship_address['0'].", ".$ship_city['0'].", ".$ship_county['0'].", ".$ship_state['0'].", ".$ship_zipcode['0'].", ".$ship_country['0'];  ?>
						</div>
						<div class="form-group" style="font-size:16px;">
							  Email : <?php $ship_to_email = json_decode($full_order_data['0']['ship_to_email']); echo $ship_to_email['0'];  ?>					
						</div>
						<div class="form-group" style="font-size:16px;">
							  Phone : <?php $ship_to_phone = json_decode($full_order_data['0']['ship_to_phone']); echo $ship_to_phone['0'];  ?>					
						</div>
					</td>
			   </tr>
			</table>
		</td>
	</tr>
    <tr>	
		<td style="padding:0px 0px;">
				<table style="width:100%;border:0px solid #000; border-collapse:collapse; margin:0px;">
			   <tr>
					<td style="width:10%;border:2px solid #000; padding:2px;">
					</td>
					<td style="width:90%;border:2px solid #000; padding:2px;" colspan="2">
				<table style="width:100%; border-top:1px solid #000; border-bottom:1px solid #000; border-collapse:collapse;">
				<thead>
					<tr>
						<th style="font-size:16px;padding:2px 2px; border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Cabinet Name</th>
						<th style="font-size:16px;padding:2px 2px;border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Cabinet Description</th>
						<th style="font-size:16px;padding:2px 2px;border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Weight</th>
						<th style="font-size:16px;padding:2px 2px; border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Quantity</th>
						<th style="font-size:16px;padding:2px 2px; border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Pull</th>
						<th style="font-size:16px;padding:2px 2px; border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Assemble</th>
						<th style="font-size:16px;padding:2px 2px; border-top:2px solid #000; border-bottom:2px solid #000; border-collapse:collapse;">Deliver</th>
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
							?><tr><th colspan="8" style="font-size:16px; padding:5px; border-top:2px solid #000; border-bottom:2px solid #000;"><?php echo $key; ?></th></tr><?php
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
							}
                               $product_check_box_pulled=explode(',',$product__check_box_pulled); 
									  $product_check_box_assembled=explode(',',$product__check_box_assembled); 
									  $product_check_box_delivered=explode(',',$product__check_box_delivered); 
									  
									  $i=1;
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
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?php echo $cart_product1['sku']; ?></td>
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?php echo $cart_product1['product_description']; ?></td>
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?php echo $cart_product1['weight']." lbs"; ?></td>
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?php echo $cart_product1['product_quantity']; ?></td>
									    <?php $key_d=str_replace(' ', '', $key);
									   $sku=$cart_product1['sku'].'~~'.$key_d; 
									  ?>
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><input type="checkbox" <?php echo (in_array($sku,$product_check_box_pulled)) ? "checked" : "";?>></td>
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><input type="checkbox" <?php echo (in_array($sku,$product_check_box_assembled)) ? "checked" : "";?>></td>
									  <td style="font-size:16px;padding:2px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><input type="checkbox" <?php echo (in_array($sku,$product_check_box_delivered)) ? "checked" : "";?>></td>
									</tr>
								<?php
								$i++;
							}		
						}
					?>
				</tbody>
				</table>
			<table style="width:100%; border-collapse:collapse;">
			<tr> 
				<td>
					<table style="width:100%; margin-top:0px;">
							<thead>
							<tr>
							   <td style="font-size:16px;" colspan="2">
									<b>Note</b> : <?php $order_comment = json_decode($full_order_data['0']['order_comment']); echo $order_comment['0'];  ?>
							   </td>
							</tr>
							<tr>
								<th style="font-size:16px;padding:1px 0px;  border-bottom:2px solid #000; width:50%;">Issue Type</th>
								<th style="font-size:16px;padding:1px 0px;  border-bottom:2px solid #000; width:50%;">Details</th>
							</tr>
							</thead>
						<tbody>
							<tr>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;">Missing </td>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?=$full_order_data[0]['missing']?></td>
							</tr>	
							<tr>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;">Damaged </td>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?=$full_order_data[0]['damaged']?></td>
							</tr>
							<tr>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;">Undeliverable </td>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?=$full_order_data[0]['Undeliverable']?></td>
							</tr>
							 <tr>		
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;">Date Problems </td>
								<td style="font-size:16px;padding:1px 0px; border-top:2px solid #000; border-bottom:2px solid #000;"><?=$full_order_data[0]['date_problems']?></td>
							</tr>
						</tbody>
				   </table>
				</td>
			</tr>
			</table>
				</td>
				</tr>
		    </table>
		</td>
	</tr>
</table>	
<script>
window.onafterprint = function(event) {
	window.location.href = '<?php echo base_url(); ?>admin/order_list'
};
</script>
</div>
 </body>

</html>	



