<?php
	$sc_id = '';
	$stock_check_status = '';
	$order_id = 'N/A';
	$order_date = '';
	$customer = '';
	$customer_paid = '';
	$sub_total = '';
	$tax = '';
	$assembly = '';
	$shipping = '';
	$payment_fee = '';
	$fuel_charges = '';
	$weight = '';
	$vendor = '';
	$vendor_q = '';
	$vendor_so = '';
	$vendor_amount = '';
	$shipping_company = '';
	$dimensions = '';
	$cost = '';
	$ship_status = '';
	$missing_item_notes = '';
	$notes = '';
	if(!empty($id)){
		$sc_id = !empty($data['sc_id']) ? $data['sc_id'] : '';
		$stock_check_status = !empty($data['stock_check_status']) ? $data['stock_check_status'] : '';
		$order_id = !empty($data['orders_id']) ? $data['orders_id'] : 'N/A';
		$order_date = !empty($data['sc_date']) ? $data['sc_date'] : '';
		$customer = !empty($data['customer']) ? $data['customer'] : '';
		$customer_paid = !empty($data['customer_paid']) ? number_format($data['customer_paid'],2) : '';
		$sub_total = !empty($data['sub_total']) ? number_format($data['sub_total'],2) : '';
		$tax = !empty($data['tax']) ? number_format($data['tax'],2) : '';
		$assembly = !empty($data['assembly']) ? number_format($data['assembly'],2) : '';
		$shipping = !empty($data['shipping']) ? number_format($data['shipping'],2) : '';
		$payment_fee = !empty($data['payment_fee']) ? number_format($data['payment_fee'],2) : '';
		$fuel_charges = !empty($data['fuel_charges']) ? number_format($data['fuel_charges'],2) : '';
		$weight = !empty($data['weight']) ? $data['weight'] : '';
		$vendor = !empty($data['vendor']) ? $data['vendor'] : '';
		$vendor_q = !empty($data['vendor_q']) ? $data['vendor_q'] : '';
		$vendor_so = !empty($data['vendor_so']) ? $data['vendor_so'] : '';
		$vendor_amount = !empty($data['vendor_amount']) ? number_format($data['vendor_amount'],2) : '';
		$shipping_company = !empty($data['shipping_company']) ? $data['shipping_company'] : '';
		$dimensions = !empty($data['dimensions']) ? $data['dimensions'] : '';
		$cost = !empty($data['cost']) ? number_format($data['cost'],2) : '';
		$ship_status = !empty($data['ship_status']) ? $data['ship_status'] : '';
		$missing_item_notes = !empty($data['missing_item_notes']) ? $data['missing_item_notes'] : '';
		$notes = !empty($data['notes']) ? $data['notes'] : '';
	}
?>
<style type="text/css">
.asterisk{color:red;}
.container form 
{
    max-width: 100% ! important;
}
.description_title
{
	margin: 0 ! important;
    margin-bottom: 10px ! important;
    color: blue ! important;
}
.dimensions_options
{
	border: 2px dashed #ccc; 
	margin-bottom: 20px; 
	padding: 10px; 
}
.ui-state-default{
	border:none !important;
}
</style>
<div id="alertMsg"></div>
<form  method="post" id="addForm" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3><?php echo !empty($id) ? 'Edit Order Tracker Details' : 'Add Order Tracker Details'; ?></h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						<div class="form-group">
							<label>Stock Check Number:<span class="asterisk"> *</span></label>
							<?php if(!empty($id)){?>
								<input class="form-control" type="text" name="select_order_id" id="select_order_id" disabled value="<?php echo $sc_id; ?>">
								<?php }else{ ?>
							<select class="form-control select_order_ids" name="select_order_id" id="select_order_id">
								<option value="">--Select--</option>
								<?php
									if(!empty($order_ids) && is_array($order_ids)){
										foreach ($order_ids as $okey => $order_id){
								?>
								<option value="<?php echo $order_id['id'];  ?>"><?php echo $order_id['id']; ?></option>
								<?php 
										}
									} 
								?>
							</select>
							<?php } ?>
							<span class="err" id="order_id_err" style="color: red;"></span>
						</div>
						<div id="order_details_information" <?php if(empty($id)){ ?>style="display:none"<?php } ?>>	
							<div class="form-group">
								<label>Order ID</label>
								<input class="form-control" type="text" name = "order_id" id="order_id" value="<?php echo $order_id; ?>" disabled>
							</div>
							<div class="form-group">
								<label>Stock Check Status:</label>
								<select type="text" class="form-control" name="stock_check_status" id="stock_check_status">
									<option value="">Select Stock Check Status</option>
									<option value="1" <?php if($stock_check_status == 1){echo 'selected'; }?>>Pending</option>
									<option value="2" <?php if($stock_check_status == 2){echo 'selected'; }?>>Assemble</option>
									<option value="3" <?php if($stock_check_status == 3){echo 'selected'; }?>>Deliver</option>
									<option value="4" <?php if($stock_check_status == 4){echo 'selected'; }?>>Complete</option>
									<option value="5" <?php if($stock_check_status == 5){echo 'selected'; }?>>Cancel</option>
								</select>
							</div>
							<div class="form-group">
								<label>Stock Check Date:</label>
								<input class="form-control" type="text" name = "order_date" id="order_date">
							</div>
							<div class="form-group">
								<label>Customer:</label>
								<input class="form-control" type="text" name = "customer" id="customer" value="<?php echo $customer; ?>">
							</div>
							<div class="form-group">
								<label>Customer Paid:</label>
								<input class="form-control" type="text" name = "customer_paid" id="customer_paid" value="<?php echo $customer_paid; ?>">
							</div>
							<div class="form-group">
								<label>Sub Total:</label>
								<input class="form-control" type="text" name = "sub_total" id="sub_total" value="<?php echo $sub_total; ?>">
							</div>
							<div class="form-group">
								<label>Tax:</label>
								<input class="form-control" type="text" name = "tax" id="tax" value="<?php echo $tax; ?>">
							</div>
							<div class="form-group">
								<label>Assembly:</label>
								<input class="form-control" type="text" name = "assembly" id="assembly" value="<?php echo $assembly; ?>">
							</div>
							<div class="form-group">
								<label>Shipping:</label>
								<input class="form-control" type="text" name = "shipping" id="shipping" value="<?php echo $shipping; ?>">
							</div>
							<div class="form-group">
								<label>Payment Fee:</label>
								<input class="form-control" type="text" name = "payment_fee" id="payment_fee" value="<?php echo $payment_fee; ?>">
							</div>
							<div class="form-group">
								<label>Fuel Charges:</label>
								<input class="form-control" type="text" name = "fuel_charges" id="fuel_charges" value="<?php echo $fuel_charges; ?>">
							</div>
							<div class="form-group">
								<label>Weight(lbs):</label>
								<input class="form-control" type="text" name = "weight" id="weight" value="<?php echo $weight; ?>">
							</div>
							<!-- <div class="form-group">
								<label>Profit Margin:</label>
								<input class="form-control" type="text" name = "margin" id="margin">
							</div> -->
							<div class="form-group">
								<label>Vendor:</label>
								<input class="form-control" type="text" name = "vendor" id="vendor" value="<?php echo $vendor; ?>">
							</div>	
							<div class="form-group">
								<label>Vendor Q:</label>
								<input class="form-control" type="text" name = "vendor_q" id="vendor_q" value="<?php echo $vendor_q; ?>">
							</div>	
							<div class="form-group">
								<label>Vendor SO:</label>
								<input class="form-control" type="text" name = "vendor_so" id="vendor_so" value="<?php echo $vendor_so; ?>">
							</div>	
							<div class="form-group">
								<label>Vendor $:</label>
								<input class="form-control" type="text" name = "vendor_amount" id="vendor_amount" value="<?php echo $vendor_amount; ?>">
							</div>	
							<div class="form-group">
								<label>Shipping Company:</label>
								<input class="form-control" type="text" name = "shipping_company" id="shipping_company" value="<?php echo $shipping_company; ?>">
							</div>
							<div class="form-group">
								<label>Dimensions:</label>
								<input type="text" class="form-control" name="dimensions" id="dimensions" value="<?php echo $dimensions; ?>" />
							</div>
							<div class="form-group">
								<label>Cost:</label>
								<input type="number" class="form-control" name="cost" id="cost" step=".01" value="<?php echo $cost; ?>"/>
							</div>
							<span class="err" id="cost_err" style="color: red;"></span>	
							<div class="form-group">
								<label>Ship Status:</label>
								<select type="text" class="form-control" name="ship_status" id="ship_status">
									<option value="">Select Shipping Status</option>
									<option value="1" <?php if($ship_status == 1){echo 'selected'; }?>>Delivered</option>
									<option value="2" <?php if($ship_status == 2){echo 'selected'; }?>>Pending</option>
									<option value="3" <?php if($ship_status == 3){echo 'selected'; }?>>In Transition</option>
								</select>
							</div>
							<div class="form-group">
								<label>Missing Item Notes:</label>
								<textarea type="text" class="form-control" name="missing_item_notes" id="missing_item_notes"><?php echo $missing_item_notes; ?></textarea>
							</div>
							<div class="form-group">
								<label>Notes:</label>
								<textarea type="text" class="form-control" name="notes" id="notes"><?php echo $notes; ?></textarea>
							</div>
							<div class="form-group">
								<label>File Upload</label>
								<input type="file" class="form-control" id="file" name="file" accept=".jpg,.jpeg,.png,.gif,.pdf,.xlsx,.xls,.doc,.docx"/>
								<span class="err" id="file_err" style="color: red;"></span>
								<div id="file_area">
									<?php 
									if(!empty($id)){
										$ext = explode(".",$data['file_name']);
										if(strtolower($ext[1]) == 'png' || strtolower($ext[1]) == 'jpg' || strtolower($ext[1]) == 'jpeg' || strtolower($ext[1]) == 'gif'){
											echo '<div class="col-sm-2" style="padding-left:0px;">
												<a href="'.base_url().'assets/admin/enhanced_details_img/'.$data['file_name'].'" target="_blank" title="Click to View Attachment"><img src="'.base_url().'assets/admin/enhanced_details_img/'.$data['file_name'].'" height = "80px" width="80px" alt="image"></a>
											</div>';
										}else if($ext[1] == 'doc' || $ext[1] == 'docx'){
											echo '<div class="col-sm-2" style="padding-left:0px;">
												<a href="'.base_url().'assets/admin/enhanced_details_img/'.$data['file_name'].'" title="Click to Download Attachment"><img src="'.base_url().'assets/attachment_logo/word.png" height = "80px" width="80px"></a>
											</div>';
										}else if($ext[1] == 'xls' || $ext[1] == 'xlsx'){
											echo '<div class="col-sm-2" style="padding-left:0px;">
												<a href="'.base_url().'assets/admin/enhanced_details_img/'.$data['file_name'].'" title="Click to Download Attachment" download><img src="'.base_url().'assets/attachment_logo/xsl.png" height = "80px" width="80px"></a>
											</div>';
										}else if($ext[1] == 'pdf'){
											echo '<div class="col-sm-2" style="padding-left:0px;">
												<a href="'.base_url().'assets/admin/enhanced_details_img/'.$data['file_name'].'" title="Click to Download Attachment" download><img src="'.base_url().'assets/attachment_logo/pdf.png" height = "80px" width="80px"></a>
											</div>';
										}
									}
									?>
								</div>
							</div>
							<div class="form-group">
								<input name="btn_submit" type="submit" id="btnSave" class="btn btn-info" value="Submit" style="margin: 15px;">
							</div>
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
	var monthsOfYear = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
	var base_url = '<?php echo base_url(); ?>';
	var id = '<?php echo $id; ?>';
	var sc_date = '<?php echo $order_date; ?>';
	
	
	$(document).ready(function () {
        var today = new Date();
        $('#order_date').datepicker({
            format: 'mm-dd-yyyy',
            autoclose:true,
            setDate: "today",
            maxDate: today
        }).on('changeDate', function (ev) {
			$(this).datepicker('hide');
		});

		if(id){
			var setdate = new Date(sc_date);
			$('#order_date').datepicker("setDate", setdate);
		}
    });

	

	$(document).on('change', '#select_order_id', function(){
		var selected_order = $('#select_order_id').val();
		$('#vendor').val('');
		$('#vendor_q').val('');
		$('#vendor_so').val('');
		$('#vendor_amount').val('');
		$('#shipping_company').val('');
		$('#weight').val('');
		$('#dimensions').val('');
		$('#ship_status').val('');
		$('#missing_item_notes').val('');
		$('#notes').val('');
		$('#cost').val('');
		$('#file_area').empty();
		$('#order_id_err').html('');
		$('#default').html('');
		$('#file_err').html('');
		$('#file').val('');
		$('#order_id').val('N/A');
		$('#tax').val('');
		$('#payment_fee').val('');
		if(!!selected_order){
			$.ajax({
				url:"<?php echo base_url(); ?>admin/get_order_details",
				type:'POST',
				dataType:'json',
				data:{order_id:selected_order},
				success: function (response) {
					if(response.status == true){
						var data = response.data;
						console.log(data);
						$('#order_details_information').show();
						$('#order_date').val(data.order_date_formatted);
						$('#customer').val(data.customer);
						$('#order_date').datepicker("setDate", new Date(data.order_date_formatted) );

						// var excess_amount =  ((isNaN(data.tax) ? 0 :parseFloat(data.tax))+(isNaN(data.assemble_cabinetry_charged) ? 0 : parseFloat(data.assemble_cabinetry_charged))+(isNaN(data.shipping_cost) ? 0 : parseFloat(data.shipping_cost))+parseFloat(data.payment_fee)+(isNaN(data.fuel_charges) ? 0 : parseFloat(data.fuel_charges)));

						// var sub_total = (parseFloat(data.order_amount) - parseFloat(excess_amount));

						$('#sub_total').val(data.sub_total);
						$('#customer_paid').val(data.customer_paid);
						$('#assembly').val(data.assemble_cabinetry_charged);
						$('#shipping').val(data.shipping_cost);
						$('#fuel_charges').val(data.fuel_charges);
						var newWeight = data.cart_product_weight.split(" ");
						$('#weight').val(newWeight[0]);
						if(data.order_data){
							$('#tax').val(data.order_data.tax);
							$('#payment_fee').val(data.order_data.payment_fee);
							if(data.orders_id > 0){
								$('#order_id').val(data.orders_id);
							}
						}
						if(data.enhanced_details){
							var enhanced_details = data.enhanced_details;
							$('#margin').val(enhanced_details.margin);
							$('#vendor').val(enhanced_details.vendor);
							$('#vendor_q').val(enhanced_details.vendor_q);
							$('#vendor_so').val(enhanced_details.vendor_so);
							$('#vendor_amount').val(enhanced_details.vendor_amount);
							$('#shipping_company').val(enhanced_details.shipping_company);
							$('#dimensions').val(enhanced_details.dimensions);
							$('#ship_status').val(enhanced_details.ship_status);
							$('#missing_item_notes').val(enhanced_details.missing_item_notes);
							$('#notes').val(enhanced_details.notes);
							$('#cost').val(enhanced_details.cost);
							if(enhanced_details.cost > 0){
								var profit = (parseFloat(sub_total) - parseFloat(enhanced_details.cost));
								var profit_percentage = (profit/sub_total)*100;
								$('#margin').val(profit.toFixed(2));
							}
						}
					}else{
						$('#order_details_information').hide();
					}
				},
				error:
				function (data) {
					//display any unhandled error
				}
			});
		}else{
			$('#order_details_information').hide();
			// $('#order_id_err').html('Please select an order.');
		}
    });

        $("#addForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
			var cost = $('#cost').val();
			if(cost > 0 || cost == ''){
                // $("#btnSave").html('Saving...').attr('disabled', 'disabled');
				$('#select_order_id').prop('disabled',false);
                var url = base_url+"admin/order_enhanced_details_add";
                var redirect_url = "<?php echo base_url(); ?>admin/order_enhanced_details_list";
                $.ajax({
					type : 'POST',
					url : url ,
					data: new FormData(this), 
					contentType: false,             
					processData:false,
					dataType: 'json',       
					success : function(response){                	
						$("#btnSave").html('Save').removeAttr('disabled');
						$('#select_order_id').prop('disabled',true);
						if(response.status==true){
							$('#alertMsg').html('<div class="alert alert-success" style="color:green">'+response.message+'</div>');
							$("html, body").animate({ scrollTop: 0 }, "slow");
							setTimeout(function(){
								window.location.href = redirect_url;    
							}, 2000);
						}else{
							if(response.message_type == 'default'){
								$('#alertMsg').html('<div class="alert alert-danger">'+response.message+'</div>');
								$("html, body").animate({ scrollTop: 0 }, "slow");
							}else if(response.message_type == 'file'){
								$('#file_err').html(response.message);
							}else if(response.message_type == 'order_id'){
								$('#order_id_err').html('<div class="alert alert-danger">'+response.message+'</span>');
								$("html, body").animate({ scrollTop: 0 }, "slow");
							}
						}
					}
                });
			}else{
				$('#cost_err').html('Only Numeric values are allowed.');
			}
        });
</script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


