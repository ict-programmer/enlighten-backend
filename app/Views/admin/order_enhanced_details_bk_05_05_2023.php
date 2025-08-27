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
							<label>Order Number:<span class="asterisk"> *</span></label>
							<select class="form-control select_order_ids" name="select_order_id" id="select_order_id" <?php echo !empty($id) ? 'disabled' : ''; ?>>
								<option value="">--Select--</option>
								<?php
									if(!empty($order_ids) && is_array($order_ids)){
										foreach ($order_ids as $okey => $order_id){
											$selected = '';
											if(!empty($id) && $id == $order_id['id']){
												$selected = 'selected';
											}
								?>
								<option value="<?php echo $order_id['id'];  ?>" <?php echo $selected; ?>><?php echo $order_id['id']; ?></option>
								<?php 
										}
									} 
								?>
							</select>
							<span class="err" id="order_id_err" style="color: red;"></span>
						</div>
						<div id="order_details_information" style="display:none">	
							<div class="form-group">
								<label>Order Date:</label>
								<input class="form-control" type="text" name = "order_date" id="order_date" disabled>
							</div>
							<div class="form-group">
								<label>Customer:</label>
								<input class="form-control" type="text" name = "customer" id="customer" disabled>
							</div>
							<div class="form-group">
								<label>Customer Paid:</label>
								<input class="form-control" type="text" name = "customer_paid" id="customer_paid" disabled>
							</div>
							<div class="form-group">
								<label>Sub Total:</label>
								<input class="form-control" type="text" name = "sub_total" id="sub_total" disabled>
							</div>
							<div class="form-group">
								<label>Tax:</label>
								<input class="form-control" type="text" name = "tax" id="tax" disabled>
							</div>
							<div class="form-group">
								<label>Assembly:</label>
								<input class="form-control" type="text" name = "assembly" id="assembly" disabled>
							</div>
							<div class="form-group">
								<label>Shipping:</label>
								<input class="form-control" type="text" name = "shipping" id="shipping" disabled>
							</div>
							<div class="form-group">
								<label>Payment Fee:</label>
								<input class="form-control" type="text" name = "payment_fee" id="payment_fee" disabled>
							</div>
							<div class="form-group">
								<label>Fuel Charges:</label>
								<input class="form-control" type="text" name = "fuel_charges" id="fuel_charges" disabled>
							</div>
							<div class="form-group">
								<label>Weight:</label>
								<input class="form-control" type="text" name = "weight" id="weight" disabled>
							</div>
							<div class="form-group">
								<label>Profit Margin:</label>
								<input class="form-control" type="text" name = "margin" id="margin" disabled>
							</div>
							<div class="form-group">
								<label>Vendor:</label>
								<input class="form-control" type="text" name = "vendor" id="vendor">
							</div>	
							<div class="form-group">
								<label>Vendor Q:</label>
								<input class="form-control" type="text" name = "vendor_q" id="vendor_q">
							</div>	
							<div class="form-group">
								<label>Vendor SO:</label>
								<input class="form-control" type="text" name = "vendor_so" id="vendor_so">
							</div>	
							<div class="form-group">
								<label>Vendor $:</label>
								<input class="form-control" type="text" name = "vendor_amount" id="vendor_amount">
							</div>	
							<div class="form-group">
								<label>Shipping Company:</label>
								<input class="form-control" type="text" name = "shipping_company" id="shipping_company">
							</div>
							<div class="form-group">
								<label>Dimensions:</label>
								<input type="text" class="form-control" name="dimensions" id="dimensions"  />
							</div>	
							<div class="form-group">
								<label>Cost:</label>
								<input type="number" class="form-control" name="cost" id="cost" step=".01" />
							</div>
							<span class="err" id="cost_err" style="color: red;"></span>	
							<div class="form-group">
								<label>Ship Status:</label>
								<select type="text" class="form-control" name="ship_status" id="ship_status">
									<option value="">Select Shipping Status</option>
									<option value="1">Delivered</option>
									<option value="2">Pending</option>
									<option value="3">In Transition</option>
								</select>
							</div>
							<div class="form-group">
								<label>Missing Item Notes:</label>
								<textarea type="text" class="form-control" name="missing_item_notes" id="missing_item_notes"></textarea>
							</div>
							<div class="form-group">
								<label>Notes:</label>
								<textarea type="text" class="form-control" name="notes" id="notes"></textarea>
							</div>
							<div class="form-group">
								<label>File Upload</label>
								<input type="file" class="form-control" id="file" name="file" />
								<span class="err" id="file_err" style="color: red;"></span>
								<div id="file_area"></div>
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
	
	$(document).ready(function () {
		if(id){
			$('#select_order_id').trigger('change');
		}
        var today = new Date();
         today.setDate(today.getDate() - 1);
        $('.datepicker').datepicker({
            format: 'mm-dd-yyyy',
            autoclose:true,
            endDate: "today",
            maxDate: today
        }).on('changeDate', function (ev) {
                $(this).datepicker('hide');
            });


        $('.datepicker').keyup(function () {
            if (this.value.match(/[^0-9]/g)) {
                this.value = this.value.replace(/[^0-9^-]/g, '');
            }
        });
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
		if(!!selected_order){
			$.ajax({
				url:"<?php echo base_url(); ?>admin/get_order_details",
				type:'POST',
				dataType:'json',
				data:{order_id:selected_order},
				success: function (response) {
					if(response.status == true){
						var data = response.data;
						$('#order_details_information').show();
						$('#order_date').val(data.order_date_formatted);
						$('#customer').val(data.customer);

						var excess_amount =  ((isNaN(data.tax) ? 0 :parseFloat(data.tax))+(isNaN(data.assemble_cabinetry_charged) ? 0 : parseFloat(data.assemble_cabinetry_charged))+(isNaN(data.shipping_cost) ? 0 : parseFloat(data.shipping_cost))+parseFloat(data.payment_fee)+(isNaN(data.fuel_charges) ? 0 : parseFloat(data.fuel_charges)));

						var sub_total = (parseFloat(data.order_amount) - parseFloat(excess_amount));

						$('#sub_total').val(sub_total.toFixed(2));
						$('#customer_paid').val(data.order_amount);
						$('#tax').val(data.tax);
						$('#assembly').val(data.assemble_cabinetry_charged);
						$('#shipping').val(data.shipping_cost);
						$('#fuel_charges').val(data.fuel_charges);
						$('#payment_fee').val(data.payment_fee);
						$('#weight').val(data.weight);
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
							if(enhanced_details.file_name != ''){
								var ext = enhanced_details.file_name.split(".");
								console.log(ext);
								if(ext[1] == 'png' || ext[1] == 'jpg' || ext[1] == 'jpeg' || ext[1] == 'gif'){
									$('#file_area').html(`<div class="col-sm-2" style="padding-left:0px;">
										<a href="`+base_url+`assets/admin/enhanced_details_img/`+enhanced_details.file_name+`" target="_blank" title="Click to View Attachment"><img src="`+base_url+`assets/admin/enhanced_details_img/`+enhanced_details.file_name+`" height = "80px" width="80px" alt="image"></a>
									</div>`);
								}else if(ext[1] == 'doc' || ext[1] == 'docx'){
									$('#file_area').html(`<div class="col-sm-2" style="padding-left:0px;">
										<a href="`+base_url+`assets/admin/enhanced_details_img/`+enhanced_details.file_name+`" title="Click to Download Attachment"><img src="`+base_url+`assets/attachment_logo/word.png" height = "80px" width="80px"></a>
									</div>`);
								}else if(ext[1] == 'xls' || ext[1] == 'xlsx'){
									$('#file_area').html(`<div class="col-sm-2" style="padding-left:0px;">
										<a href="`+base_url+`assets/admin/enhanced_details_img/`+enhanced_details.file_name+`" title="Click to Download Attachment" download><img src="`+base_url+`assets/attachment_logo/xsl.png" height = "80px" width="80px"></a>
									</div>`);
								}else if(ext[1] == 'pdf'){
									$('#file_area').html(`<div class="col-sm-2" style="padding-left:0px;">
										<a href="`+base_url+`assets/admin/enhanced_details_img/`+enhanced_details.file_name+`" title="Click to Download Attachment" download><img src="`+base_url+`assets/attachment_logo/pdf.png" height = "80px" width="80px"></a>
									</div>`);
								}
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
			if(cost > 0){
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


