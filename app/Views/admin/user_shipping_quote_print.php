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
  
<?php
		$db = \Config\Database::connect();	
		$user_id ="";
		if($last_quote_data['0']['affiliate_id'] != 0)
		{
			$user_id = $last_quote_data['0']['affiliate_id'];
		} else {
			$user_id = $last_quote_data['0']['user_id'];
		}
		$user_name_query = $db->query("SELECT * FROM user_register WHERE id = ?", [$user_id]);
		$user_results = $user_name_query->getResultArray();
	?>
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
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
//.custom_order_product_description_cls{height: 292px;overflow-y: scroll;}
.custom_hover_class{cursor:pointer;}
.custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
.custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
.comm_cls b{margin-right: 50px;}
.les_space_cls, .form-group{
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
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content">
	   <div class="row"> 
	   	<div class="box" style="float:left;padding: 8px 0 8px 0;">	
		<div class="col-md-12" style="margin:7px 0px 0px 12px;">
			<h3><b>Shipping Quote Request</b></h3>
		</div>
		<div class="col-md-12">
			<!-- <div class="box box-primary" style="float:left;padding: 8px 0 8px 0;">	 -->	
				<div class="col-md-4 custom_order_bill_form_cls">
					<h4 style="margin-bottom:0px !important;"><b>Bill To :</b></h4>
					<div class="form-group">
					  Name : <?php echo $last_quote_data['0']['bill_to_name'];  ?>
					</div>
					<div class="form-group">	
					  Address : <?php echo $last_quote_data['0']['bill_to_address'].", ".$last_quote_data['0']['bill_to_city'].", ".$last_quote_data['0']['bill_to_county'].", ".$last_quote_data['0']['bill_to_state'].", ".$last_quote_data['0']['bill_to_zipcode'].", ".$last_quote_data['0']['bill_to_country'];  ?>
					</div>
					<div class="form-group">
					  Email : <?php echo $last_quote_data['0']['bill_to_email'];  ?>
					</div>
					<div class="form-group">
					  Phone : <?php echo $last_quote_data['0']['bill_to_phone'];  ?>
					</div>
				</div>
				<div class="col-md-4 custom_order_bill_form_cls">
					  <h4 style="margin-bottom:0px !important;"><b>Ship To :</b></h4>
					<div class="form-group">
					  Name : <?php echo $last_quote_data['0']['ship_to_name'];  ?>
					</div>
					<div class="form-group">
					
					  Address : <?php echo $last_quote_data['0']['ship_to_address'].", ".$last_quote_data['0']['ship_to_city'].", ".$last_quote_data['0']['ship_to_county'].", ".$last_quote_data['0']['ship_to_state'].", ".$last_quote_data['0']['ship_to_zipcode'].", ".$last_quote_data['0']['ship_to_country'];  ?>
					</div>
					<div class="form-group">
					  Email : <?php echo $last_quote_data['0']['ship_to_email'];  ?>	
					</div>
					<div class="form-group">
					  Phone : <?php echo $last_quote_data['0']['ship_to_phone'];  ?>
					</div>
				</div>
				
				<div class="col-md-4">
					<div class="box-header">
					  <!-- <h3 class="box-title"> </h3> -->
					</div>
					<div class="form-group" style="padding-top:4px;">
					  Shipping Quote #: <?php echo $last_quote_data['0']['id']; ?>
					</div>
					<div class="form-group">
					  Shipping Quote Name: <?php echo $last_quote_data['0']['quote_name']; ?>
					</div>
					<div class="form-group">
					  Date : <?php
					  $date = $last_quote_data['0']['created_at'];
					  $date=substr($date, 0, strrpos($date, ' '));
					  $newDate = date("m-d-Y", strtotime($date));  
					  echo $newDate;  
					  ?>
					</div>
					<div class="form-group">
					  Job Name: <?php echo $last_quote_data['0']['job_name']; ?>
					</div>
				</div>
			<!-- </div> -->
		</div>	
		
			<!-- <div class="job_name">
				<label><b>Job Name:- </b></label><?php //echo $last_quote_data['0']->job_name; ?>	
			</div> -->	
			<div class="col-md-12" style="padding:10px 0px 0px 5px; margin-top:5px !important;">
				<div class="col-md-10 custom_order_bill_form_cls">
			 <!-- <div class="box box-primary" style="float:left;padding: 5px 5px 5px 5px;"> -->
					<table class="table  custom_cart_cls">
						<thead style="background-color:#dedede;">
							<tr>
							  <th>Double Check Work</th>
							  <th>Product</th>
							  <th>Description</th>
							  <th>Weight</th>
							  <th style="text-align:right;">Quantity</th>
							  <th style="text-align:right;">Unit Price</th>
							  <th style="text-align:right;">Amount</th>
							  <?php if($last_quote_data['0']['is_assemble'] == 1){ ?>
							  <th style="text-align:right;">Assembly Cost</th>
							  <?php } ?>
							</tr>
						</thead>
						<tbody>
							<?php
								$all_weight_total =0;
								$all_total = "0";
								$replaceString = array('"',']','[','lbs');
								$finalCartWeight = str_replace($replaceString,'', $last_quote_data['0']['cart_product_weight']);
								$room_data = json_decode($last_quote_data['0']['room_data']);
								$assembly_charges = 0;

								foreach($room_data as $key => $val)
								{
									?><!--<tr><th colspan="5"><?php //echo $key; ?></th></tr>--><?php
									$sku_val = $val->product_sku;
									$weight_val = $val->product_weight;
									$cost_val = $val->product_cost;
									$cabinets_id_val = $val->product_cabinets_id;
									$quantity = $val->product_quantity;
									$product_description = $val->product_cabinets_description;
									$checkbox_val1 = $val->checkbox_val1;
									$checkbox_val2 = $val->checkbox_val2;
									$cabinet_tot_price = $val->product_tot_price;
									$product_actual_price = $val->product_actual_price;
									$product_details = $val->product_details;
									$product_cabinets_color = $val->product_cabinets_color;
									$product_assemble_cost = $val->product_assemble_cost;
									
									$count_sku = is_array($sku_val) ? count($sku_val) : 0;
									$cart_product = array();
									for($i=0;$i<$count_sku;$i++)
									{
										$cart_product[$i]['sku'] = $sku_val[$i];
										$cart_product[$i]['weight'] = $weight_val[$i];
										$cart_product[$i]['cost'] = $cost_val[$i];
										$cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
										$cart_product[$i]['quantity'] = $quantity[$i];
										$cart_product[$i]['product_description'] = $product_description[$i];
										$cart_product[$i]['cabinet_tot_price'] = $cabinet_tot_price[$i];
										$cart_product[$i]['product_actual_price'] = $product_actual_price[$i];
										$cart_product[$i]['product_details'] = $product_details[$i];
										$cart_product[$i]['product_cabinets_color'] = $product_cabinets_color[$i];
										$cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
										$cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
										$cart_product[$i]['product_assemble_cost'] = $product_assemble_cost[$i];

									}

									foreach($cart_product as $cart_product1)
									{
										$all_total = $all_total + $cart_product1['cost'] * $cart_product1['quantity'];
										$all_total_actual_cost = $all_total_actual_cost + $cart_product1['product_actual_price'] * $cart_product1['quantity'];
										$all_weight_total = $all_weight_total + $cart_product1['weight'] * $cart_product1['quantity'];
										$assembly_charges = $assembly_charges + $cart_product1['product_assemble_cost'];
										$q1 = $db->table('cabinets_product')
										   ->where('sku', $cart_product1['sku'])
										   ->get();
										$results = $q1->getRowArray();	
										
										$cab_name = $db->table('cabinets_name')
												   ->where('id', $results['0']['cabinets_name'])
												   ->get();
										$cab_results = $cab_name->getRowArray();
										?>
											<tr>
											  
											  <td><label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? "checked" : "";?> disabled><span class='checkmark'></span></td>
											  <td><?php echo $cart_product1['sku']." - ".$cart_product1['product_cabinets_color']; ?></td>
											  <td><?php echo $cart_product1['product_details']; ?></td>
											  <td><?php echo $cart_product1['weight']." lbs"; ?></td>
											  <td style="text-align:right;"><?php echo $cart_product1['quantity']; ?></td>
											  <td style="text-align:right;"><?php echo "$".$cart_product1['cost']; ?></td>
											  <td style="text-align:right;"><?php $total_amt = $cart_product1['cost'] * $cart_product1['quantity']; echo "$".number_format((float)$total_amt, 2, '.', ''); ?></td>
											  <?php if($last_quote_data['0']['is_assemble'] == 1) { ?>
											  <td style="text-align:right;"><?php  if($cart_product1['product_assemble_cost'] != ""){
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
						</tfoot>
					</table>
			  

			</div> 
			</div>
			<div class="col-md-10" style="padding-left:5px;">
				<div class="col-md-3">
					<p style="color:#D3D3D3; padding:15px 0px 0px 8px;">THANK YOU FOR YOUR BUSINESS!</p>
				</div>	
				<div class="col-md-2">

				</div>
				<div  class="col-md-5 custom_order_bill_form_cls" style="float:right;">
					<table class="table  custom_cart_cls">
						<tr>
							<td colspan="4"><b>TOTAL WEIGHT</b></td>
							<td style="text-align:right;"><?php echo $all_weight_total." lbs"; ?></td>
						</tr>
						<tr>
							<td colspan="4"><b>SUB TOTAL</b></td>
							<td style="text-align:right;"><?php echo "$".number_format((float)$all_total, 2, '.', ''); ?></td>
						</tr>

						<?php 
						if($last_quote_data['0']['is_assemble']== 1) 
						{	
						?>
							<tr> 
								<td colspan="4"><b>Cabinetry Assembly Cost</b></td>
								<td style="text-align:right;">
									<?php
									echo "$".number_format((float)$assembly_charges, 2, '.', '');
									?>
								</td>

							</tr>
						<?php 
							} else {
								$assembly_charges = 0;
							}
							$shippingCharges =0;
							if($last_quote_data['0']['is_shipping_updated'] == 1) 
							{
						?>
						
						<tr>	
							<td colspan="4"><b>SHIPPING CHARGES</b></td>
							<?php 
							  $totalPalletsCharges =  $last_quote_data['0']['total_pallets'] * PALLET_COST;
							  $shippingCharges =  $last_quote_data['0']['delivery_cost'] + $last_quote_data['0']['liftgate_cost'] + $last_quote_data['0']['unload_cost'] + $last_quote_data['0']['miscellneous_charges'] + $totalPalletsCharges;
							?>
							<td style="text-align:right;"><?php echo "$".number_format((float)$shippingCharges, 2, '.', ''); ?></td>
						</tr>
							<?php } ?>
						<tr>
							<td colspan="4"><b>TOTAL</b></td>
							<td style="text-align:right;"><?php 
									$grand_total = $all_total + $shippingCharges + $assembly_charges ;

									echo "$".number_format((float)$grand_total, 2, '.', '');
								?></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
</div>

	<!-- jQuery 2.1.3 -->
    <script src="<?php echo base_url(); ?>assets/new_design/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- jQuery UI 1.11.2 -->
    <script src="https://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="<?php echo base_url(); ?>assets/new_design/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>    
    <!-- AdminLTE App -->
    <script src="<?php echo base_url(); ?>assets/new_design/dist/js/app.min.js" type="text/javascript"></script>
	<!-- DATA TABES SCRIPT -->	
	<script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
	<script>
	window.onafterprint = function(event) {
		window.location.href = '<?php echo base_url(); ?>admin/list_shipping_quotes_for_admin'
	};
	</script>
 </body>
</html>