<style>
.table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered{border: 1px solid #d2d6de;}
.form-group{    margin-bottom: 8px;}
</style>
<div class="content-wrapper">
	<section class="content">
	  <div class="row">
		<form action="<?php echo base_url(); ?>admin/order_data_insert" method="post">
		<section class="col-lg-6 connectedSortable">
		 <div class="box box-solid box-info">
			<div class="box-header">
				  <h3 class="box-title">Cart</h3>
			</div>
			<div class="box-body">
				<table class="table table-bordered custom_cart_cls">
					<thead>
						<tr>
							<th>Qty</th>
							<th>Item</th>
							<th>Description</th>
							<th>Price</th>
							<th>Remove</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$all_total = "0";
							/*if(!empty($quote_data))
							{
								if(isset($_SESSION['cart_data']))
								{
									$quote_data[] = $_SESSION['cart_data'];
									foreach($quote_data as $quote_data1)
									{
										$sku_val = json_decode($quote_data1['product_sku']);
										$weight_val = json_decode($quote_data1['product_weight']);
										$cost_val = json_decode($quote_data1['product_cost']);
										$cabinets_id_val = json_decode($quote_data1['product_cabinets_id']);
										
										$count_sku = count($sku_val);
										$cart_product = array();
										for($i=0;$i<$count_sku;$i++)
										{
											$cart_product[$i]['sku'] = $sku_val[$i];
											$cart_product[$i]['weight'] = $weight_val[$i];
											$cart_product[$i]['cost'] = $cost_val[$i];
											$cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
										}
										foreach($cart_product as $cart_product1)
										{
											$all_total = $all_total + $cart_product1['cost'];
											$q1="SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
											$query1 =$this->db->query($q1);
											$results = $query1->result_array();
											?>
												<tr>
													<th>1</th>
													<th><?php echo $cart_product1['sku']; ?></th>
													<th><?php echo $results['0']['description']; ?></th>
													<th><?php echo $cart_product1['cost']; ?></th>
													<th><i class='fa fa-times'></i></th>
												</tr>
												
											<?php
										}
										if(isset($quote_data1['id']))
										{
											$id = $quote_data1['id'];
										}else{
											$id = "";
										}
										?>
										<input type="hidden" name="quote_id[]" value="<?php echo $id; ?>" />
										
										<input type="hidden" name="bill_to_name[]" value="<?php echo $quote_data1['bill_to_name']; ?>" />
										<input type="hidden" name="bill_to_address[]" value="<?php echo $quote_data1['bill_to_address']; ?>" />
										<input type="hidden" name="bill_to_email[]" value="<?php echo $quote_data1['bill_to_email']; ?>" />
										<input type="hidden" name="bill_to_phone[]" value="<?php echo $quote_data1['bill_to_phone']; ?>" />
										
										<input type="hidden" name="ship_to_name[]" value="<?php echo $quote_data1['ship_to_name']; ?>" />
										<input type="hidden" name="ship_to_address[]" value="<?php echo $quote_data1['ship_to_address']; ?>" />
										<input type="hidden" name="ship_to_email[]" value="<?php echo $quote_data1['ship_to_email']; ?>" />
										<input type="hidden" name="ship_to_phone[]" value="<?php echo $quote_data1['ship_to_phone']; ?>" />
										
										<input type="hidden" name="purchase_order_name[]" value="<?php echo $quote_data1['purchase_order_name']; ?>" />
										<input type="hidden" name="invoice_number[]" value="<?php echo $quote_data1['invoice_number']; ?>" />
										
										<input type="hidden" name="product_img_src[]" value="<?php echo $quote_data1['product_img_src']; ?>" />
										<input type="hidden" name="product_img_name[]" value="<?php echo $quote_data1['product_img_name']; ?>" />
										<input type="hidden" name="inventory_val[]" value="<?php echo $quote_data1['product_img_src']; ?>" />
										<input type="hidden" name="product_description_val[]" value="<?php echo $quote_data1['product_img_name']; ?>" />
										
										<input type="hidden" name="cart_product_weight[]" value="<?php echo $quote_data1['cart_product_weight']; ?>" />
										<input type="hidden" name="all_cart_total[]" value="<?php echo $quote_data1['all_cart_total']; ?>" />
										
										<input type="hidden" name="product_sku[]" value="<?php echo implode(",",$sku_val); ?>" />
										<input type="hidden" name="product_weight[]" value="<?php echo implode(",",$weight_val); ?>" />
										<input type="hidden" name="product_cost[]" value="<?php echo implode(",",$cost_val); ?>" />
										<input type="hidden" name="product_cabinets_id[]" value="<?php echo implode(",",$cabinets_id_val); ?>" />
										
										<?php
									}
								}
							}else{ */
							if(!empty($_SESSION['cart_data'])){
								$sku_val = json_decode($_SESSION['cart_data']['product_sku']);
								$weight_val = json_decode($_SESSION['cart_data']['product_weight']);
								$cost_val = json_decode($_SESSION['cart_data']['product_cost']);
								$cabinets_id_val = json_decode($_SESSION['cart_data']['product_cabinets_id']);	
								
								$count_sku = count($sku_val);
								$cart_product = array();
								for($i=0;$i<$count_sku;$i++)
								{
									$cart_product[$i]['sku'] = $sku_val[$i];
									$cart_product[$i]['weight'] = $weight_val[$i];
									$cart_product[$i]['cost'] = $cost_val[$i];
									$cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
								}
								foreach($cart_product as $cart_product1)
								{
									$all_total = $all_total + $cart_product1['cost'];
									$q1="SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
									$query1 =$this->db->query($q1);
									$results = $query1->result_array();
									?>
										<tr>
											<th>1</th>
											<th><?php echo $cart_product1['sku']; ?></th>
											<th><?php echo $results['0']['description']; ?></th>
											<th><?php echo $cart_product1['cost']; ?></th>
											<th><i class='fa fa-times'></i></th>
										</tr>
									<?php
								}
								?>
								<input type="hidden" name="bill_to_name[]" value="<?php echo $_SESSION['cart_data']['bill_to_name']; ?>" />
								<input type="hidden" name="bill_to_address[]" value="<?php echo $_SESSION['cart_data']['bill_to_address']; ?>" />
								<input type="hidden" name="bill_to_email[]" value="<?php echo $_SESSION['cart_data']['bill_to_email']; ?>" />
								<input type="hidden" name="bill_to_phone[]" value="<?php echo $_SESSION['cart_data']['bill_to_phone']; ?>" />
								
								<input type="hidden" name="ship_to_name[]" value="<?php echo $_SESSION['cart_data']['ship_to_name']; ?>" />
								<input type="hidden" name="ship_to_address[]]" value="<?php echo $_SESSION['cart_data']['ship_to_address']; ?>" />
								<input type="hidden" name="ship_to_email[]" value="<?php echo $_SESSION['cart_data']['ship_to_email']; ?>" />
								<input type="hidden" name="ship_to_phone[]" value="<?php echo $_SESSION['cart_data']['ship_to_phone']; ?>" />
								
								<input type="hidden" name="purchase_order_name[]" value="<?php echo $_SESSION['cart_data']['purchase_order_name']; ?>" />
								<input type="hidden" name="invoice_number[]" value="<?php echo $_SESSION['cart_data']['invoice_number']; ?>" />
								
								<input type="hidden" name="product_img_src[]" value="<?php echo $_SESSION['cart_data']['product_img_src']; ?>" />
								<input type="hidden" name="product_img_name[]" value="<?php echo $_SESSION['cart_data']['product_img_name']; ?>" />
								<input type="hidden" name="inventory_val[]" value="<?php echo $_SESSION['cart_data']['inventory_val']; ?>" />
								<input type="hidden" name="product_description_val[]" value="<?php echo $_SESSION['cart_data']['product_description_val']; ?>" />
								
								<input type="hidden" name="cart_product_weight[]" value="<?php echo $_SESSION['cart_data']['cart_product_weight']; ?>" />
								<input type="hidden" name="all_cart_total[]" value="<?php echo $_SESSION['cart_data']['all_cart_total']; ?>" />
								
								<input type="hidden" name="product_sku[]" value="<?php echo implode(",",$sku_val); ?>" />
								<input type="hidden" name="product_weight[]" value="<?php echo implode(",",$weight_val); ?>" />
								<input type="hidden" name="product_cost[]" value="<?php echo implode(",",$cost_val); ?>" />
								<input type="hidden" name="product_cabinets_id[]" value="<?php echo implode(",",$cabinets_id_val); ?>" />
							<?php }
							/* }*/
						?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="3"></th>
							<th>Total</th>
							<th><?php echo $all_total; ?><input type="hidden" name="custom_all_cart_total" value="<?php echo $all_total; ?>"></th>
						</tr>
						<tr>
							<th colspan="3" rowspan="3"></th>
							<th>S/H</th>
							<th></th>
						</tr>
						<tr>
							<th>Tx</th>
							<th></th>
						</tr>
						<tr>
							<th>Th</th>
							<th></th>
						</tr>
					</tfoot>
				</table>	
			</div>
		  </div>
		</section>
		
		<section class="col-lg-6 connectedSortable">
		  <div class="box box-solid box-info">
			<div class="box-header">
				  <h3 class="box-title">Credit Card Form</h3>
			</div>
			<div class="box-body">
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							First Name : <input type="text" class="form-control" name="checkout_fname" value="">
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							Last Name : <input type="text" class="form-control" name="checkout_lname" value="">
						</div>	
					</div>	
				</div>
				<div class="form-group">
				  Address : <textarea class="form-control" rows="2" name="checkout_address"><?php echo $_SESSION['cart_data']['bill_to_address']; ?></textarea>
				</div>
				<div class="row">
					<div class="col-lg-4">
						<div class="form-group"> 
							City : <input type="text" class="form-control" name="checkout_city" value="">
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							State : <input type="text" class="form-control" name="checkout_state" value="">
						</div>	
					</div>	
					<div class="col-lg-4">
						<div class="form-group"> 
							Zip Code : <input type="text" class="form-control" name="checkout_zipcode" value="">
						</div>	
					</div>
				</div>	
				<div class="form-group">
				  Card Number : <input type="text" class="form-control" name="card_number" value="" required>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group"> 
							Expiry Date : <input type="text" class="form-control" name="expiry_date" value="">
						</div>	
					</div>	
					<div class="col-lg-6">
						<div class="form-group"> 
							Cvv Number : <input type="text" class="form-control" name="cvv_number" value="">
						</div>	
					</div>	
				</div>
				<div class="form-group">
					<div class="checkbox">
						<label>
							<input type="checkbox"> 
							As The Account Holder I Agree To The Membership Terms And Conditions.
						</label>
					</div>
				</div>
				<div style="color:red;font-size:14px;">
					<?php
						if(isset($_SESSION['authorize_payment_err']))
						{
							echo $_SESSION['authorize_payment_err'];
							unset($_SESSION['authorize_payment_err']);
						}
					?>
				</div>	
				<div class="form-group" style="display: inline-block;width: 100%;">
					<button type="submit" style="float: right;" class="btn btn-primary">Send</button>
				</div>
			</div>
			<div class="box-footer">
				<button type="submit" class="btn btn-primary">Print / Email Receipt</button>
				<button type="submit" class="btn btn-primary">Print</button>
				<button type="submit" class="btn btn-primary">Return Email Buyer Confirm Agrees</button>
			</div>
		  </div>
		</section>
		</form>
	  </div>
	</section>
</div>