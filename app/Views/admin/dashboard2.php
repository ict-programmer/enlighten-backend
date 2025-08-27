<style type="text/css">
   .small-box {
   border-radius: .25rem;
   box-shadow: 0 0 1px rgba(0,0,0,.125),0 1px 3px rgba(0,0,0,.2);
   display: block;
   margin-bottom: 20px;
   position: relative;
   }
   .small-box h3, .small-box p {
   z-index: 5;
   }
   .small-box > .inner {
   padding: 10px;
   }
   .small-box .icon {
   color: rgba(0,0,0,.15);
   z-index: 0;
   }
   .small-box .icon > i {
   position: absolute;
   right: 15px;
   transition: all .3s linear;
   }
   .small-box .icon > i {
   font-size: 55px;
   top: 20px;
   }
   .inner {color:#000;text-decoration:none}
    a:hover{color:#000;text-decoration:none}
	
div#example02_length {
    float: left !important;
    margin-top: 18px;
    background: none !important;
    border: 1px solid #bbb;
    box-shadow: none;
}	
.dataTables_paginate > span > a{
position: relative;
float: left;
padding: 7px 12px;
line-height: 1.42857143;
text-decoration: none;
color: #428bca;
background-color: #fff;
border: 1px solid #ddd;
    border-top-color: rgb(221, 221, 221);
    border-right-color: rgb(221, 221, 221);
    border-bottom-color: rgb(221, 221, 221);
    border-left-color: rgb(221, 221, 221);
margin-left: 2px;
}
.dataTables_paginate > a{
position: relative;
float: left;
padding: 6px 12px;
line-height: 1.42857143;
text-decoration: none;
color: #428bca;
background-color: #fff;
border: 1px solid #ddd;
    border-top-color: rgb(221, 221, 221);
    border-right-color: rgb(221, 221, 221);
    border-bottom-color: rgb(221, 221, 221);
    border-left-color: rgb(221, 221, 221);
margin-left: -1px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button{
	color:#428bca !important;
	border-color: #428bca !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_active{
	color:#fff !important;
	border-color: #428bca !important;
	background:#428bca !important 
}
.paging_full_numbers{
 padding-top: 15px !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
	background:#428bca !important;
}
.paginate_button_disabled{
	cursor:not-allowed !important;
	opacity:0.3;
	
}
.paginate_button_disabled:hover{
	background: none !important;
}
table.dataTable thead .sorting { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_both.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_asc { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_asc.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_desc { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_desc.png"; ?>') no-repeat center right !important; }

table.dataTable thead .sorting_asc_disabled { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_asc_disabled.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_desc_disabled { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_desc_disabled.png"; ?>') no-repeat center right !important; }
table.dataTable thead th, table.dataTable thead td{border-bottom: none !important;}
.dataTables_filter input{width: 580px !important;}
table.dataTable tbody tr{background-color:none;}
.loader {
    border: 4px solid #f3f3f3; /* Light grey */
    border-top: 4px solid #3498db; /* Blue */
    border-radius: 50%;
    width: 20px;
    height: 20px;
    animation: spin 2s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
table th, table td {
white-space: nowrap;	
}


td:has(.child-background-color-green) {
  color:white; 
  background-color:green;
}
td:has(.child-background-color-red) {
  color:white; 
  background-color:red;
}
</style>
<h2>Dashboard</h2>
<!-- order enhanced list 12-10-2022 -->
<h4 class="title-dashboard">Order Tracker Details </h4>
<div class="table-responsive ">
	<table id="example02" class="table table-bordered" cellspacing="0" width="100%">
		<thead>
			<tr>
				<th>Notes Title</th>
				<th>DOS Check</th>
				<th>Customer Name</th>
				<th>Job Name</th>
				<th>SC#</th>
				<th>Order #</th>
				<th>Quickbook Invoice</th>
				<th>Vendor SC Quotes</th>
				<th>Vendor</th>
				<th>Customer Paid Team</th>
				<th>Team has paid Vendor</th>
				<th>Vendor Sale Order Number</th>
				<th>Vendor Price</th>
				<th>Customer Paid</th>
				<th>Subtotal</th>
				<th>Discount</th>
				<th>Fuel </th>
				<th>ASBL </th>
				<th>Tax</th>
				<th>Miscellaneous </th>
				<th>Ship </th>
				<th>Delivery </th>
				<th>cc charge</th>
				<th>Margin </th>
			</tr>
		</thead>
		<tbody>
         <?php 
		 //echo '<pre>'; print_r($lastFiveEnhancedDetails);die;
        /*foreach($lastFiveEnhancedDetails as $value)
		{	
            $shipping = $value['shipping'];
            if(!empty($value['shipping'])){
               $value['shipping'] = "$".number_format($value['shipping'],2);
            }else{
               $value['shipping'] = '-';
            }
			if(!empty ($value['tax_updated'])){
				$tax = number_format($value['tax_updated'],2);	
			} elseif($value['tax']!= "Exempted"){	
				$tax = number_format($value['tax'],2);
			} else {
				$tax=0;	
			}	
            //if($value['tax']!= "Exempted"){
            //   $tax = "$".number_format($value['tax'],2);
           // }
            if($value['sc_id'] == ""){
               $value['sc_id'] = "N/A";
            }

			if (!empty($value['sub_total']) && is_numeric($value['sub_total'])) {
				$sub_total = (float)$value['sub_total'];
			} elseif (!empty($value['all_cart_total'])) {
				$sub_total = (float)str_replace(['[', ']', '"'], '', $value['all_cart_total']);
			} else {
				$sub_total = 0.0; 
			}



			?>
			<tr>
				<input type="hidden" class="order_id" name="order_id" value="<?php echo $value['order_number']; ?>">
				<input type="hidden" class="sc_id" name="sc_id" value="<?php echo $value['sc_id']; ?>">
				<input type="hidden" class="mq_id" name="mq_id" value="<?php echo $value['mq_id']; ?>">
				<td>
					<select name="stock_check_status" onchange="setHint(this)">   
						<option <?php echo ($value['stock_check_status'] == '7')?'selected': ''; ?> value="7">Stock check</option>
						<option <?php echo ($value['stock_check_status'] == '8')?'selected': ''; ?> value="8">All in stock</option>
						<option <?php echo ($value['stock_check_status'] == '9')?'selected': ''; ?> value="9">Missing items</option>
						<option <?php echo ($value['stock_check_status'] == '10')?'selected': ''; ?> value="10">Trans#</option>
						<option <?php echo ($value['stock_check_status'] == '11')?'selected': ''; ?> value="11" >QBPO#</option>
						<option <?php echo ($value['stock_check_status'] == '12')?'selected': ''; ?> value="12" >Conf Client Pay</option>
						<option <?php echo ($value['stock_check_status'] == '13')?'selected': ''; ?> value="13" >Q#</option>
						<option <?php echo ($value['stock_check_status'] == '14')?'selected': ''; ?> value="14" >PaySL</option>
						<option <?php echo ($value['stock_check_status'] == '15')?'selected': ''; ?> value="15" >Pay Artstar</option>
						<option <?php echo ($value['stock_check_status'] == '16')?'selected': ''; ?> value="16" >SO#</option>
						<option <?php echo ($value['stock_check_status'] == '2')?'selected': ''; ?> value="2" >Assemble</option>
						<option <?php echo ($value['stock_check_status'] == '17')?'selected': ''; ?> value="17" >PU Date</option>
						<option <?php echo ($value['stock_check_status'] == '6')?'selected': ''; ?> value="6" >BOL</option>
						<option <?php echo ($value['stock_check_status'] == '3')?'selected': ''; ?> value="3" >Deliver</option>
						<option <?php echo ($value['stock_check_status'] == '1')?'selected': ''; ?> value="1" >Pending</option>
						<option <?php echo ($value['stock_check_status'] == '4')?'selected': ''; ?> value="4" >Complete</option>
						<option <?php echo ($value['stock_check_status'] == '5')?'selected': ''; ?> value="5" >Cancel</option>
					</select>
				</td>
				<td>
					<?php echo $value['created_at']; ?>
				</td>
				<td><?php echo $value['customer']; ?></td>
				<td>
					<?php
						$job_name = json_decode($value['job_name'], true);
						if (is_array($job_name)) {
							echo isset($job_name[0]) ? $job_name[0] : $value['job_name'];
						} else {
							echo $value['job_name'];
						}
					?>
				</td>
		
				<td>
					<a href="<?php echo base_url() ?>admin/order_enhanced_details_edit/<?php echo $value['sc_id']; ?>"><?php echo $value['sc_id']; ?></a>
				</td>
				<td>
					<?php if($value['order_number'] != 'N/A')
					{?>
					 <a href="<?php echo base_url() ?>admin/main_admin_view_full_order_details/<?php echo $value['order_number']; ?>"><?php echo $value['order_number']; ?></a>
					<?php 
					}
					else
					{
						echo $value['order_number'];
						
					} ?>
				</td>
				<td><?php echo $value['quickbooks_number']; ?></td>
				<td>
					<input name="vendor_sc_q" type="text" value="<?php echo isset($value['vendor_sc_q']) ? $value['vendor_sc_q'] : ''; ?>" onblur="saveWriteOffData(this)">
				</td>
				<td>
				<input name="vendor" type="text" value="<?php echo isset($value['vendor']) ? $value['vendor'] : ''; ?>" onblur="saveWriteOffData(this)">
				</td>
				<td>
					YES&nbsp;&nbsp;<input type="radio" <?php echo ($value['customer_paid'] == 'Yes')?'checked': ''; ?>  name="customer_paid-<?php echo $value['order_number']; ?>" value="Yes">&nbsp;&nbsp;| &nbsp;&nbsp;
					NO&nbsp;&nbsp;<input type="radio" <?php echo ($value['customer_paid'] == 'No')?'checked': ''; ?> name="customer_paid-<?php echo $value['order_number']; ?>" value="No">   
				</td>
				<td>
					YES&nbsp;&nbsp;<input type="radio" name="team_paid-<?php echo $value['order_number']; ?>" <?php echo ($value['team_paid'] == 'Yes')?'checked': ''; ?> value="Yes">&nbsp;&nbsp;| &nbsp;&nbsp;
					NO&nbsp;&nbsp;<input type="radio" <?php echo ($value['team_paid'] == 'No')?'checked': ''; ?> name="team_paid-<?php echo $value['order_number']; ?>" value="No">
				</td>
				<td><input type="text" name="vendor_sale_order" value="<?php echo isset($value['vendor_sale_order']) ? $value['vendor_sale_order'] : ''; ?>" onblur="saveWriteOffData(this)"></td>
				<td>
				<?php $vendor_amount = is_numeric($value['vendor_amount']) ? $value['vendor_amount'] : '';?>
				<input class="vendor_amount" type="text" name="vendor_amount" value="<?php echo $vendor_amount;?>" onblur="saveWriteOffDataVendor(this)">
				</td>
				<td>
				<?php
				$customer_paid_amount = is_numeric($value['order_amount']) ? (float) $value['order_amount'] : 0;

				echo number_format($customer_paid_amount, 2);
				?>
				<input class="customer_paid_amount" type="hidden" value="<?php echo number_format($customer_paid_amount, 2, '.', ''); ?>"></td>
				<td>
				<input class="sub_total" type="hidden" name="sub_total" value="<?php echo $sub_total;?>" >
				<span class="sub_total_updated"><?php echo $sub_total; ?></span>
				</td>
				<td></td>
				
				<td>
				<?php 
				$fuel_charges_value = getPaymentCharges('fuel_charges_value'); 
					if (!empty($value['fuel_charges_updated']) && is_numeric($value['fuel_charges_updated'])) {
						$fuel_charges = number_format((float)$value['fuel_charges_updated'], 2, '.', '');
					} elseif (!empty($value['fuel_charges']) && is_numeric($value['fuel_charges'])) {
						$fuel_charges = number_format((float)$value['fuel_charges'], 2, '.', '');
					} else {
						$fuel_charges = number_format(0, 2, '.', '');
					}
				?>
				<input class="fuel_charges_value" type="hidden" value="<?php echo $fuel_charges_value; ?>">
				<input class="fuel_charges" type="hidden" name="fuel_charges" value="<?php echo $fuel_charges;?>">
				<span class="fuel_charges_updated"><?php echo $fuel_charges; ?><span>
				</td>
				<td><?php echo "$".number_format($value['assemble_cabinetry_charged'],2);?>
				<input class="assemble_cabinetry_charged" type="hidden" value="<?php echo number_format($value['assemble_cabinetry_charged'],2);?>">
				</td>
				<td>
				<input class="sales_tax" type="hidden" value="<?php echo is_numeric($value['sales_tax']) ? $value['sales_tax'] : 0; ?>">
				<input class="tax" type="hidden" name="tax" value="<?php echo $tax; ?>">
				<span class="tax_updated"><?php echo $tax; ?></span>
				</td>
				<td><input class="miscellaneous" type="text" name="miscellaneous" value="<?php echo is_numeric($value['miscellaneous']) ? $value['miscellaneous'] : ''; ?>" onblur="saveWriteOffDataVendor(this)"></td>
				<td><input class="shipping" type="text" name="shipping" value="<?php echo is_numeric($value['shipping_updated']) ? $value['shipping_updated'] : ''; ?>" onblur="saveWriteOffDataVendor(this)"></td>
				<td><input class="delivery" type="text" name="delivery" value="<?php echo is_numeric($value['delivery']) ? $value['delivery'] : ''; ?>" onblur="saveWriteOffDataVendor(this)"></td>
				<td><?php echo $value['credit_card_charges']; ?>
				<input class="credit_card_charges" type="hidden" value="<?php echo $value['credit_card_charges'];?>">
				</td>
				<?php $margin = 0;
				$color = 'red';
				
					//$sub_total = str_replace(['[', ']', '"'], '',$value['all_cart_total']);
					//$tax = is_numeric($value['tax']) ? $value['tax'] : 0;
					$assembly = is_numeric($value['assemble_cabinetry_charged']) ? (float) $value['assemble_cabinetry_charged'] : 0;
					$shipping = is_numeric($value['shipping_updated']) ? $value['shipping_updated'] : 0;
					$miscellaneous = is_numeric($value['miscellaneous']) ? $value['miscellaneous'] : 0;
					$delivery = is_numeric($value['delivery']) ? $value['delivery'] : 0;
					$profit = $sub_total - ($tax + $shipping + $value['credit_card_charges'] + $fuel_charges + $assembly + $miscellaneous + $delivery);
					if (floatval($sub_total) != 0) {
					$profit_percentage = (floatval($profit) / floatval($sub_total)) * 100;
						} else {
						$profit_percentage = 0; 
					}

					$margin = $profit;
					if($profit_percentage >= 20){
						$color = 'green';
					}
			
			   ?>
				<td style="color:white;background-color:<?php echo $color;?>" class="margin">
					<?php echo "$".number_format($margin,2); ?>
				</td>
			</tr>
         <?php 
		}*/ 
		
		?>
		</tbody>
	</table>
</div>
<!-- order enhanced list 12-10-2022 -->
<div class="row">
   <div class="col-lg-3 col-6">
      <!-- small box -->
<a href="<?php echo base_url('admin/user_listing?type=un-approved');?>">
      <div class="small-box bg-warning">
         <div class="inner">
            <h3 ><b><?php echo isset($nonApproved) ? $nonApproved : '0'; ?></b></h3>
            <p><b>Un-Approved User</b></p>
         </div>
         <div class="icon">
            <i class="fa fa-address-book-o" aria-hidden="true"></i>
         </div>
         <!-- <a href="" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
      </div>
</a>
   </div>
   <!-- ./col -->
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <a href="<?php echo base_url('admin/user_listing?type=approved');?>">

      <div class="small-box bg-danger">
         <div class="inner">
            <h3><b><?php echo isset($approvedUser) ? $approvedUser : "0";?></b></h3>
            <p><b>Approved User </b></p>
         </div>
         <div class="icon">
            <i class="fa fa-user" aria-hidden="true"></i>
         </div>
         <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
      </div>
   </a>
   </div>
   <div class="clearfix"></div>
	  <!-- ./col -->
	  <?php /* ?>
   <h2 style='margin-left: 15px;'>Total Sale</h2>
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <a href="<?php echo base_url('admin/order_list');?>">
      <div class="small-box bg-warning">
         <div class="inner">
            <h3><b><?php echo isset($totalSell) ? "$".$totalSell : "$0";?></b></h3>
            <p><b>Total Sale</b></p>
         </div>
         <div class="icon">
            <i class="fa fa-money" aria-hidden="true"></i>
         </div>
         <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
      </div>
   </a>

   </div>  
   <!-- ./col -->
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <a href="<?php echo base_url('admin/order_list');?>">
      <div class="small-box bg-danger">
         <div class="inner">
            <h3><b><?php echo isset($quarterlySell) ? "$".$quarterlySell : "$0";?></b> &nbsp;</h3>
            <p><b>Last Quarter Sale</b></p>
         </div>
         <div class="icon">
            <i class="fa fa-money" aria-hidden="true"></i>
         </div>
         <!--  <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
      </div>
   </a>
   </div>
     <!-- ./col -->
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <a href="<?php echo base_url('admin/order_list');?>">
      <div class="small-box bg-info">
         <div class="inner">
            <h3><b><?php echo isset($monthlySell) ? "$".$monthlySell : "$0";?></b> &nbsp;</h3>
            <p><b>Last Month Sale</b></p>
         </div>
         <div class="icon">
            <i class="fa fa-money" aria-hidden="true"></i>
         </div>
         <!--  <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
      </div>
   </a>
   </div>
   <!-- ./col -->
     
   <div class="col-lg-3 col-6">
      <!-- small box -->
      <a href="<?php echo base_url('admin/order_list');?>">
      <div class="small-box bg-success">
         <div class="inner">
            <h3><b><?php echo isset($weeklySell) ? "$".$weeklySell : "$0";?></b> &nbsp;</h3>
            <p><b>Last Week Sale</b></p>
         </div>
         <div class="icon">
            <i class="fa fa-money" aria-hidden="true"></i>
         </div>
         <!--  <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
      </div>
   </a>
   </div>
   
   <!-- ./col -->

   <div class="clearfix"></div>
   
   <!-- ./col -->
   <?php 
    $i =1;
	$className ="";
	$CatalgueWiseSaleSorted = array();
	foreach($CatalgueWiseSale as $ky => $vl){  // Loop for sorting sale types
		if(!array_key_exists('Total Sale', $vl)){
			$CatalgueWiseSaleSorted[$ky][$ky.' Total Sale'] = 0;
		} else {
			$CatalgueWiseSaleSorted[$ky][$ky.' Total Sale'] = $vl['Total Sale'];
		}	
		if(!array_key_exists('Last Quarter Sale', $vl)){
			$CatalgueWiseSaleSorted[$ky][$ky.' Last Quarter Sale'] = 0;
		} else {
			$CatalgueWiseSaleSorted[$ky][$ky.' Last Quarter Sale'] = $vl['Last Quarter Sale'];
		}
		if(!array_key_exists('Last Month Sale', $vl)){
			$CatalgueWiseSaleSorted[$ky][$ky.' Last Month Sale'] = 0;
		} else {
			$CatalgueWiseSaleSorted[$ky][$ky.' Last Month Sale'] = $vl['Last Month Sale'];
		}
		if(!array_key_exists('Last Week Sale', $vl)){
			$CatalgueWiseSaleSorted[$ky][$ky.' Last Week Sale'] = 0;
		} else {
			$CatalgueWiseSaleSorted[$ky][$ky.' Last Week Sale'] = $vl['Last Week Sale'];
		}
	}	
	
	$catalogDataOthers = $CatalgueWiseSaleSorted['Others'];
	unset($CatalgueWiseSaleSorted['Others']);
	$CatalgueWiseSaleSorted['Others'] = $catalogDataOthers;
	
	foreach($CatalgueWiseSaleSorted as $key => $val){
	  $i =1;
	  echo "<div class='clearfix'></div>";
	  foreach($val as $k => $v){
		  if($i == 1){
			  $className ="bg-warning";
		  } else if($i == 2){
			  $className ="bg-danger";
		  }	else if($i == 3){
			  $className ="bg-info";
		  }	else {
			  $className ="bg-success";
		  }
          $price = isset($v) ? $v : "0";
   ?>
	   <div class="col-lg-3 col-6">
		  <!-- small box -->
		  <a href="<?php echo base_url('admin/order_list');?>">
		  <div class="small-box <?php echo $className;?>">
			 <div class="inner">
				<h3><b><?php echo "$". number_format($price,2);?></b>&nbsp;</h3>
				<p class="sale_heading"><b><?php echo $k; ?></b></p>
			 </div>
			 <div class="icon">
				<i class="fa fa-money" aria-hidden="true"></i>
			 </div>
		  </div>
	   </a>

	   </div>
	<?php  $i++; } } ?>
	<?php */ ?>
   <!-- ./col -->
</div>
<!--<h4>Last Five Orders </h4>-->
<div class="table-responsive ">
   <table class="table table-bordered table-hover table-striped">
      <thead>
         <tr>
            <th>Order ID</th>
            <th>Transaction ID</th>
            <th>Customer Name</th>
            <th>Customer Type</th>
            <th>Customer Email</th>
            <th>Order Weight</th>
            <th>Order Amount</th>
            <th>Order Status</th>
            <th>Order Date</th>
         </tr>
      </thead>
      <tbody>
         <?php 

         foreach($lastFiveOrder as $val){
                  $replaceString = array('"',']','[');
                  $orderRes = getOrderDetail($val['id']);
                  $name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);   
                  $email =  str_replace($replaceString,"",$orderRes[0]['bill_to_email']);

                  if($val['affiliate_id'] > 0){
                     $userDetails = getUserDetail($val['affiliate_id']);
                     $user_type = $userDetails[0]->user_type;
                  }
                  else
                  {
                     $user_type = $val['user_type'];
                  }

                  if($user_type == "affiliate" || $user_type == "sub-affiliate"){
                     $user_type = "Customer";
                  }
 ?>
         <tr>
            <td><?php echo $val['id'];?></td>
            <td><?php echo $val['transaction_pro_id'];?></td>
            <td><?php echo ucwords($name);?></td>
            <td><?php echo ucwords($user_type);?></td>
            <td><?php echo $email;?></td>
            <td><?php echo str_replace('LBL',"lbs",str_replace($replaceString,'', $val['cart_product_weight']));?></td>
            <td><?php echo "$".number_format($val['order_amount'], 2);?></td>
            <td><?php echo $val['status'];?></td>
            <td><?php echo formatted_date($val['created_at']);?></td>
         </tr>
         <?php } ?>
      </tbody>
   </table>
</div>

<script src="<?php echo base_url(); ?>assets/new_design/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- Bootstrap 3.3.2 JS -->
  <script src="<?php echo base_url(); ?>assets/new_design/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>    
    <!-- AdminLTE App -->
  <script src="<?php echo base_url(); ?>assets/new_design/dist/js/app.min.js" type="text/javascript"></script>
  <!-- DATA TABES SCRIPT -->  
  <!--<script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>-->
  <!--<script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>-->
  <!--<script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/natural.js"></script>-->
  
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/new_design/plugins/datatables/v2/dataTables.dataTables.css" />
   <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/v2/jquery.dataTables.js" type="text/javascript"></script>
   <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/v2/natural.js"></script>
	
<script>
	function setHint(element) {
		
		var row = $(element).closest('tr');
		
		// Get the selected value of the dropdown
		var selectedValue = $(element).val();
		
		// Get the order ID from the hidden input in the same row
		var orderId = row.find('.order_id').val();
		var sc_id	= row.find('.sc_id').val();
		var mq_id	= row.find('.mq_id').val();
		var td = $(element).closest('td');

		// Show loader (e.g., simple text or spinner) in the same <td>
		var loader = '<span class="loader" style="display:block"></span>';
		td.append(loader);
		// Perform the AJAX request to save the data in CodeIgniter
		$.ajax({
			url: '/admin/updateSet',  // URL to your CodeIgniter controller
			type: 'POST',
			data: { stock_check_status: selectedValue, order_id: orderId, sc_id: sc_id, mq_id: mq_id },  // Send selected value and order ID
			success: function(response) {
				// Handle successful response
				console.log('Order status updated successfully!');
			},
			error: function(error) {
				// Handle error
				console.log('Error updating order status.');
			},
			complete: function() {
				// Remove loader once the request is complete
				td.find('.loader').remove();
			}
		});
	}
	/*document.addEventListener("DOMContentLoaded", function() {
		document.querySelectorAll('input[type="radio"]').forEach((radio) => {
			radio.addEventListener('change', (event) => {
				const target = event.target;
				var row = target.closest('tr');
				const selectedOption = target.value;
				var td = $(target).closest('td');
				let radioName = target.getAttribute('name').split('-')[0];
				var orderId = $(row).find('.order_id').val();
				var sc_id = $(row).find('.sc_id').val();
				var mq_id = $(row).find('.mq_id').val();
				var loader = '<span class="loader" style="display:block"></span>';
				td.append(loader);
				
				sendDataToServer(radioName, selectedOption, orderId, sc_id, mq_id);
				
				td.find('.loader').remove();
			});
		});
	});*/
	
	document.addEventListener("DOMContentLoaded", function() {
		document.body.addEventListener('change', function(event) {
			if (event.target && event.target.type === 'radio') {
			const target = event.target;
			var row = target.closest('tr');
			const selectedOption = target.value;
			var td = $(target).closest('td');
			let radioName = target.getAttribute('name').split('-')[0];
			var orderId = $(row).find('.order_id').val();
			var scId = $(row).find('.sc_id').val();
			var mqId = $(row).find('.mq_id').val();
			var loader = '<span class="loader" style="display:block"></span>';
			td.append(loader);
			
			sendDataToServer(radioName, selectedOption, orderId, scId, mqId, function() {
				td.find('.loader').remove();
			});
			}
		});
	});

// Example function to send data to the server
function sendDataToServer(radioName, selectedOption, orderId, sc_id, mq_id) {
	let dataToSend = {};
    dataToSend[radioName] = selectedOption;
    dataToSend['order_id'] = orderId;
    dataToSend['sc_id'] = sc_id;
    dataToSend['mq_id'] = mq_id;
    // Example AJAX call using jQuery
    $.ajax({
        url: '/admin/updateSet', // Update this URL to your actual server endpoint
        method: 'POST',
        data: dataToSend,
        success: function(response) {
            console.log('Success:', response);
            // Remove the loader after success
            $('.loader').remove();
        },
        error: function(error) {
            console.error('Error:', error);
            // Remove the loader if an error occurs
            $('.loader').remove();
        }
    });
}

function saveWriteOffData(inputElement) {
	
	var row = $(inputElement).closest('tr');
    // Get the selected value of the dropdown
    var selectedValue = $(inputElement).val();
    if (!selectedValue) {
        return; // Exit the function if the value is empty
    }
    // Get the order ID from the hidden input in the same row
    var orderId = row.find('.order_id').val(); 
	var sc_id = row.find('.sc_id').val(); 
	var mq_id = row.find('.mq_id').val(); 
	var td = $(inputElement).closest('td');
	const inputName = inputElement.getAttribute('name');
    // Show loader (e.g., simple text or spinner) in the same <td>
    var loader = '<span class="loader" style="display:block"></span>';
    td.append(loader);
	
	let dataToSend = {};
    dataToSend[inputName] = selectedValue; // Dynamic key for radio name
    dataToSend['order_id'] = orderId;
	dataToSend['sc_id'] = sc_id;
	dataToSend['mq_id'] = mq_id;
    $.ajax({
        url: '/admin/updateSet',  // URL to your CodeIgniter controller
        type: 'POST',
        data: dataToSend,  // Send selected value and order ID
        success: function(response) {
            // Handle successful response
            console.log('Order status updated successfully!');
        },
        error: function(error) {
            // Handle error
            console.log('Error updating order status.');
        },
        complete: function() {
            // Remove loader once the request is complete
            td.find('.loader').remove();
        }
    });
}

function saveWriteOffDataVendor(inputElement) {	
	var row = $(inputElement).closest('tr');
	var td = $(inputElement).closest('td');
	//var vendorAmount = parseFloat($(inputElement).val()) || 0; 
	var vendorAmount = parseFloat(row.find('.vendor_amount').val()) || 0; 
    var customerPaidAmount = parseFloat(row.find('.customer_paid_amount').val()) || 0;
	var miscellaneous = parseFloat(row.find('.miscellaneous').val()) || 0;
	var delivery = parseFloat(row.find('.delivery').val()) || 0;
	var shipping = parseFloat(row.find('.shipping').val()) || 0;
    var selectedValue = $(inputElement).val() || 0; 
    if (!selectedValue) {
        return;
    }
	if (isNaN(selectedValue)) {
        td.find('.error-message').remove();
        td.append('<span class="error-message" style="color:red;">Enter a Number.</span>');
        return; 
    } else {
        td.find('.error-message').remove();
    }
	selectedValue = parseFloat(selectedValue);
    if ($(inputElement).hasClass('vendor_amount')) {
        vendorAmount = selectedValue; 
    } else if ($(inputElement).hasClass('miscellaneous')) {
        miscellaneous = selectedValue; 
    } else if ($(inputElement).hasClass('delivery')) {
        delivery = selectedValue; 
    } else if ($(inputElement).hasClass('shipping')) {
        shipping = selectedValue; 
    }
	if (isNaN(vendorAmount) || vendorAmount < 0) {
		row.find('.error-message').text('Enter a Valid Number').show();
        $(inputElement).val(''); 
        return false;
    } else {
	row.find('.error-message').hide();	
	}
	
    var subTotal = customerPaidAmount - vendorAmount;
	var fuel_charges_value = parseFloat(row.find('.fuel_charges_value').val()) || 0;
	var assembly = parseFloat(row.find('.assemble_cabinetry_charged').val()) || 0;
	var credit_card_charges = parseFloat(row.find('.credit_card_charges').val()) || 0;
	var sales_tax = parseFloat(row.find('.sales_tax').val()) || 0;
	var fuel_charges = (subTotal * fuel_charges_value) / 100;
	var tax = (subTotal * sales_tax) / 100;
    // 	var margin = parseFloat((subTotal - (tax + shipping + credit_card_charges + fuel_charges + assembly + miscellaneous + delivery + shipping)));
    // 	margin = margin.toFixed(2);
    var margin = (subTotal - (tax + shipping + credit_card_charges + parseFloat(fuel_charges) + assembly + miscellaneous + delivery)).toFixed(2);
	var profit_percentage = (margin/subTotal)*100;
	
	if (margin < 0 && subTotal < 0) {
		color = 'red';
	} else if(profit_percentage >= 20){
		color = 'green';
	} else {
		color = 'red';
	}	
	row.find('.fuel_charges_updated').text(fuel_charges.toFixed(2));
	row.find('.tax_updated').text(tax.toFixed(2));
	row.find('.margin').text('$' + margin);
	row.find('.sub_total_updated').text(subTotal.toFixed(2));
	row.find('.margin').css('background-color', color);
	row.find('.margin').css('color', 'white');
	row.find('.sub_total').val(subTotal.toFixed(2));
	row.find('.fuel_charges').val(fuel_charges.toFixed(2)); 	
	row.find('.tax').val(tax.toFixed(2));  	
    var orderId = row.find('.order_id').val(); 
    var sc_id = row.find('.sc_id').val(); 
	var mq_id = row.find('.mq_id').val(); 
	var td = $(inputElement).closest('td');
	const inputName = inputElement.getAttribute('name');
    var loader = '<span class="loader" style="display:block"></span>';
    td.append(loader);
	
	let dataToSend = {};
    dataToSend[inputName] = selectedValue;
    dataToSend['order_id'] = orderId;
    dataToSend['sc_id'] = sc_id;
    dataToSend['mq_id'] = mq_id;
    dataToSend['sub_total'] = subTotal.toFixed(2);
    dataToSend['fuel_charges'] = fuel_charges.toFixed(2);
    dataToSend['tax'] = tax.toFixed(2);
    dataToSend['margin'] = margin;
	dataToSend['miscellaneous'] = (miscellaneous === 0) ? '' : miscellaneous;
	dataToSend['delivery'] = (delivery === 0) ? '' : delivery;
	dataToSend['shipping'] = (shipping === 0) ? '' : shipping;
    $.ajax({
        url: '/admin/updateSet', 
        type: 'POST',
        data: dataToSend, 
        success: function(response) {
            console.log('Order status updated successfully!');
        },
        error: function(error) {
            console.log('Error updating order status.');
        },
        complete: function() {
            td.find('.loader').remove();
        }
    });
}

/*$(document).ready(function () { 
    var oTable = $('#example02').dataTable({
        "sPaginationType":"full_numbers",
        "aaSorting": [],
		"iDisplayLength": 30,
		"aLengthMenu": [
            [30, 60, 100], 
            [30, 60, 100]
        ]
    });
});		
	*/
	
	
$(document).ready(function() {
	var base_url = '<?php echo base_url(); ?>';
	$('#example02').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/admin/fetch_dashboard2_data',
            type: 'POST',
            dataSrc: function(json) {
                return json.lastFiveEnhancedDetails;
            }
        },
        columns: [
            { data: 'stock_check_status', render: function(data, type, row) {
                return `
					<input type="hidden" class="order_id" name="order_id" value="${row.order_number}">
                    <input type="hidden" class="sc_id" name="sc_id" value="${row.sc_id}">
                    <input type="hidden" class="mq_id" name="mq_id" value="${row.mq_id}">
				<select name="stock_check_status" onchange="setHint(this)">
                    <option ${data == '7' ? 'selected' : ''} value="7">Stock check</option>
                    <option ${data == '8' ? 'selected' : ''} value="8">All in stock</option>
                    <option ${data == '9' ? 'selected' : ''} value="9">Missing items</option>
                    <option ${data == '10' ? 'selected' : ''} value="10">Trans#</option>
                    <option ${data == '11' ? 'selected' : ''} value="11">QBPO#</option>
                    <option ${data == '12' ? 'selected' : ''} value="12">Conf Client Pay</option>
                    <option ${data == '13' ? 'selected' : ''} value="13">Q#</option>
                    <option ${data == '14' ? 'selected' : ''} value="14">PaySL</option>
                    <option ${data == '15' ? 'selected' : ''} value="15">Pay Artstar</option>
                    <option ${data == '16' ? 'selected' : ''} value="16">SO#</option>
                    <option ${data == '2' ? 'selected' : ''} value="2">Assemble</option>
                    <option ${data == '17' ? 'selected' : ''} value="17">PU Date</option>
                    <option ${data == '6' ? 'selected' : ''} value="6">BOL</option>
                    <option ${data == '3' ? 'selected' : ''} value="3">Deliver</option>
                    <option ${data == '1' ? 'selected' : ''} value="1">Pending</option>
                    <option ${data == '4' ? 'selected' : ''} value="4">Complete</option>
                    <option ${data == '5' ? 'selected' : ''} value="5">Cancel</option>
                </select>`;
            }},
            { data: 'created_at' },
            { data: 'customer' },
            { data: 'job_name', render: function(data, type, row) {
                let parsedJobName;
                try {
                    parsedJobName = JSON.parse(data);
                } catch (e) {
                    parsedJobName = data;
                }
                return Array.isArray(parsedJobName) ? parsedJobName[0] : parsedJobName;
            }},
            { data: 'sc_id', render: function(data, type, row) {
                return `<a href="${base_url}admin/order_enhanced_details_edit/${data || 'N/A'}">${data || 'N/A'}</a>`;
            }},
            { data: 'order_number', render: function(data, type, row) {
                return data !== 'N/A' ? `<a href="${base_url}admin/main_admin_view_full_order_details/${data}">${data}</a>` : data;
            }},
            { data: 'quickbooks_number' },
            { data: 'vendor_sc_q', render: function(data, type, row) {
                return `<input name="vendor_sc_q" type="text" value="${data || ''}" onblur="saveWriteOffData(this)">`;
            }},
            { data: 'vendor', render: function(data, type, row) {
                return `<input name="vendor" type="text" value="${data || ''}" onblur="saveWriteOffData(this)">`;
            }},
			{ data: 'customer_paid', render: function(data, type, row) {
					const checkedYes = data === 'Yes' ? 'checked' : '';
					const checkedNo = data === 'No' ? 'checked' : '';
					
					if (!data) {
						return `
							YES <input type="radio" name="customer_paid-${row.order_number}" value="Yes">
							| NO <input type="radio" name="customer_paid-${row.order_number}" value="No">
						`;
					}
					
				// 		${data === 'Yes' ? 'YES' : 'NO'}
					return `
						YES <input type="radio" ${checkedYes} name="customer_paid-${row.order_number}" value="Yes">
						| NO <input type="radio" ${checkedNo} name="customer_paid-${row.order_number}" value="No">
					`;
			}},
			{ data: 'team_paid', render: function(data, type, row) {
					const checkedYes = data === 'Yes' ? 'checked' : '';
					const checkedNo = data === 'No' ? 'checked' : '';

					if (!data) {
						return `
							YES <input type="radio" name="team_paid-${row.order_number}" value="Yes">
							| NO <input type="radio" name="team_paid-${row.order_number}" value="No">
						`;
					}

				// 		${data === 'Yes' ? 'YES' : 'NO'}
					return `
						YES <input type="radio" ${checkedYes} name="team_paid-${row.order_number}" value="Yes">
						| NO <input type="radio" ${checkedNo} name="team_paid-${row.order_number}" value="No">
					`;
			}},
            { data: 'vendor_sale_order', render: function(data, type, row) {
                return `<input type="text" name="vendor_sale_order" value="${data || ''}" onblur="saveWriteOffData(this)">`;
            }},
            { data: 'vendor_amount', render: function(data, type, row) {
                return `<input class="vendor_amount" type="text" name="vendor_amount" value="${data || ''}" onblur="saveWriteOffDataVendor(this)">`;
            }},
            { data: 'order_amount', render: function(data, type, row) {
				const orderAmount = isNaN(parseFloat(data)) ? '0.00' : parseFloat(data).toFixed(2) ;
                return orderAmount + `<input class="customer_paid_amount" type="hidden" value="${orderAmount}">`;
            }},
			{ data: 'sub_total',
				render: function(data, type, row) {

					let subTotal = 0;
					if (row.sub_total && !isNaN(parseFloat(row.sub_total)) && row.sub_total !== "") {
						subTotal = parseFloat(row.sub_total);
					}
					else if (row.all_cart_total && row.all_cart_total !== "") {
						subTotal = parseFloat(row.all_cart_total.replace(/[\[\]"]/g, '')) || 0;
					}
					else {
						subTotal = 0;
					}
					
					return `
						<span class="sub_total_updated">${subTotal.toFixed(2)}</span>
						<input class="sub_total" type="hidden" name="sub_total" value="${subTotal}">
					`;
			}},
            { data: 'shipping', render: function(data, type, row) {
				if (data && data !== '') {
					return "$" + parseFloat(data).toFixed(2);
				} else {
					return '';
				}
			}},
			{ data: 'fuel_charges_updated', 
				render: function(data, type, row) {
					let fuelCharges = 0.00; // Default value
					
					if (data !== null && data !== "" && !isNaN(parseFloat(data))) {
						fuelCharges = parseFloat(data);
					}
					else if (row.fuel_charges !== null && row.fuel_charges !== "" && !isNaN(parseFloat(row.fuel_charges))) {
						fuelCharges = parseFloat(row.fuel_charges);
					}
					
					var fuel_charges = fuelCharges.toFixed(2);
					
					var fuel_charges_value = <?php echo getPaymentCharges('fuel_charges_value'); ?>;
					return `
							<input class="fuel_charges_value" type="hidden" value="2">
						<input class="fuel_charges" type="hidden" name="fuel_charges" value="${fuel_charges_value}">
						<span class="fuel_charges_updated">${fuel_charges}<span>
					`;
			}},
            { data: 'assemble_cabinetry_charged', render: function(data, type, row) {
				var assemble_cabinetry_charged = isNaN(parseFloat(data)) ? '$0.00' : parseFloat(data).toFixed(2);
				return `
						${assemble_cabinetry_charged}
						<input class="assemble_cabinetry_charged" type="hidden" value="${assemble_cabinetry_charged}">
					`;
            }},
			{ data: 'tax_updated',
				render: function(data, type, row) {
					let taxAmount = '0.00';
					if (row.tax_updated && row.tax_updated !== '' && !isNaN(parseFloat(row.tax_updated))) {
						taxAmount = parseFloat(row.tax_updated) || '0.00';
					}
					else if (row.tax !== "Exempted" && row.tax !== "" && !isNaN(parseFloat(row.tax))) {
						taxAmount = parseFloat(row.tax) || '0.00';
					} 
					else {
						taxAmount = '0.00';
					}

					return `
						<input class="sales_tax" type="hidden" value="${ row.sales_tax || 0 }">
						<input class="tax" type="hidden" name="tax" value="${taxAmount}">
						<span class="tax_updated">${taxAmount}</span>
					`;
				}},
            { data: 'miscellaneous', render: function(data, type, row) {
                return `<input class="miscellaneous" type="text" name="miscellaneous" value="${data || ''}" onblur="saveWriteOffDataVendor(this)">`;
            }},
            { data: 'shipping_updated', render: function(data, type, row) {
                return `<input class="shipping" type="text" name="shipping" value="${data || ''}" onblur="saveWriteOffDataVendor(this)">`;
            }},
            { data: 'delivery', render: function(data, type, row) {
                return `<input class="delivery" type="text" name="delivery" value="${data || ''}" onblur="saveWriteOffDataVendor(this)">`;
            }},
            { data: 'credit_card_charges', render: function(data, type, row) {
				const displayValue = (data == null || data === '') ? '' : parseFloat(data).toFixed(2);
                return displayValue  + `<input class="credit_card_charges" type="hidden" value="${displayValue }">`;
            }},

			{
				data: 'margin',
				render: function(data, type, row) {
					let subTotal = 0;
					if (row.sub_total && !isNaN(parseFloat(row.sub_total)) && row.sub_total !== "") {
						subTotal = parseFloat(row.sub_total);
					} 
					else if (row.all_cart_total && row.all_cart_total !== "") {
						subTotal = parseFloat(row.all_cart_total.replace(/[\[\]"]/g, '')) || 0;
					}
					else {
						subTotal = 0;
					}
					
					let tax = (row.tax_updated !== null && row.tax_updated !== "" && !isNaN(parseFloat(row.tax_updated))) 
					? parseFloat(row.tax_updated) 
					: (row.tax !== "Exempted" && row.tax !== "" && !isNaN(parseFloat(row.tax))) 
						? parseFloat(row.tax)
						: 0;

					let fuelCharges = 0;
					if (row.fuel_charges_updated !== null && row.fuel_charges_updated !== "" && !isNaN(parseFloat(row.fuel_charges_updated))) {
						fuelCharges = parseFloat(row.fuel_charges_updated).toFixed(2);  // Format to 2 decimal places
					}
					else if (row.fuel_charges !== null && row.fuel_charges !== "" && !isNaN(parseFloat(row.fuel_charges))) {
						fuelCharges = parseFloat(row.fuel_charges).toFixed(2);  // Format to 2 decimal places
					}
					else {
						fuelCharges = (0).toFixed(2);
					}
				
					let assembly = isNaN(parseFloat(row.assemble_cabinetry_charged)) || row.assemble_cabinetry_charged === "" || row.assemble_cabinetry_charged === null ? 0 : parseFloat(row.assemble_cabinetry_charged);
					let shipping = isNaN(parseFloat(row.shipping_updated)) || row.shipping_updated === "" || row.shipping_updated === null ? 0 : parseFloat(row.shipping_updated);
					let miscellaneous = isNaN(parseFloat(row.miscellaneous)) || row.miscellaneous === "" || row.miscellaneous === null ? 0 : parseFloat(row.miscellaneous);
					let delivery = isNaN(parseFloat(row.delivery)) || row.delivery === "" || row.delivery === null ? 0 : parseFloat(row.delivery);
					let creditCardCharges = isNaN(parseFloat(row.credit_card_charges)) || row.credit_card_charges === "" || row.credit_card_charges === null ? 0 : parseFloat(row.credit_card_charges);

					// Calculate profit
					let margin = subTotal - (tax + shipping + creditCardCharges + parseFloat(fuelCharges) + assembly + miscellaneous + delivery);
					// Calculate profit percentage, avoiding division by zero
					let profit_percentage = subTotal !== 0 ? (margin / subTotal) * 100 : 0;

				    if (margin < 0 && subTotal < 0) {
						color = 'red';
					} else if(profit_percentage >= 20){
						color = 'green';
					} else {
						color = 'red';
					}	
					if (isNaN(margin)) {
						margin = 0;
					}
					let formattedMargin = `$${margin.toFixed(2)}`;
					return `
						<span class="child-background-color-${color}">
							${formattedMargin}
						</span>
						<input class="margin" type="hidden" value="${formattedMargin}">
					`;
				},
				className: 'margin'
			}


        ],
        pageLength: 10,
        lengthChange: true,
        searching: true,
        ordering: true,
        responsive: true,
    });
});
	

</script>

