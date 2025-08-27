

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
	
<?php
$db = \Config\Database::connect();
$segment = service('uri')->getSegment(2);
if ($segment == "cart_checkout_product"){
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
	$tax_user_id = $_SESSION['logged_in']['userid'];
	$userDetails = getUserDetail($tax_user_id);	
}	
?>	
	
	<script type="text/javascript">
	var is_user_taxable = "<?php echo $userDetails[0]->is_taxable_user ?>";
      $(function () {
        $("#example1").dataTable( {
        aaSorting: [[0, 'desc']],
    		} 
    	);
      });
	  
	  $(document).ready(function(){
		 $(".custom_user_list_clas").click(function()
		 {  
			var user_id = $(this).attr("data-attr");
			 $.ajax({
				 type: "POST",
				 url:  "<?php echo site_url(); ?>/admin/ajax_get_user_info", 
				 data: {user_id:user_id}, 
				 cache:false,
				 success: 
					  function(data){
							if(data != "")
							{
								$(".custom_append_user_info_cls").html(data);
							}	
					  }
			 });
			 return false;
		 });
	 });
	 $(document).ready(function()
	 {
		 $(".custom_product_img_cls1").click(function()
		 {
		 	var affi_id = $(this).attr('data-affid');
			var img_name = $(this).attr('data-attr');
			var img_url = $(this).attr('src');
			var cata_id = "<?php echo $catalogueId; ?>";
			$('.custom_img_name_cls').html(img_name);
			$('.cab_color').html(img_name);
			$('.custom_img_url_cls').attr('src',img_url);
			//console.log(img_name);
			//$('.custom_img_url_cls').attr('color',img_name);
			/*$(".custom_img_url_cls").data("color", img_name);
			console.log($(".custom_img_url_cls").data("color"));*/
			
			$('.product_img_src').val(img_url);
			$('.product_img_name').val(img_name);


		      $.ajax({
		             type: "POST",
		             url:  "<?php echo site_url(); ?>/admin/accordian_search", 
		             data: {name:img_name, cata_id:cata_id,  affi_id:affi_id}, 
		              success: 
		                 function(data){
		                     if(data == ''){
		                         $('#replace_html').html("No Product Found");
		                     }
		                     $('#replace_html').html(data);
		                 }

		          });
		 });
	 });
	 

	if(is_user_taxable != 1){
		$(document).on('change', 'select#ship_county', function() {
			var selected_value = $("input[name='credit_or_not_credit_card']:checked").val();
			var county = $(this).children("option:selected").val();
		
			var credit_charges = $(".full_cart_credit_charges").html();
			var total_cart_cost = $(".full_cart_total_amount").html();
			var total_ship_cost = $(".shipping_quote_charges").html();
			var all_cart_total_only = $(".all_cart_total_only").html();
			var deafault_ach_charge = "<?php echo getPaymentCharges('ach_pay_charges'); ?>";
			var deafault_debit_card_charges_charge = "<?php echo getPaymentCharges('debit_card_charges'); ?>";
			var fuel_charges_for_cart = $(".fuel_charges_for_cart").html();

		
			$('.loading').show();	
			$.ajax({
							 type: "POST",
							 url:  "<?php echo site_url(); ?>/admin/calculate_county_tax", 
							 data: {county:county}, 
							  success: 
								 function(data){
									 if(data != ''){
										
										//var customTotal = parseFloat(total_cart_cost) + parseFloat(total_ship_cost) + parseFloat(fuel_charges_for_cart);
									    console.log(customTotal);
									  var customTotal = parseFloat(all_cart_total_only);
										var tax_amount = parseFloat(customTotal * data/100);
										var ful_cart_total_without_tax = parseFloat(total_cart_cost) + parseFloat(tax_amount) + parseFloat(fuel_charges_for_cart);
										var total_for_credit_charges = parseFloat(ful_cart_total_without_tax) + parseFloat(total_ship_cost);
										var saving_credit_charges = parseFloat(total_for_credit_charges)  * parseFloat(credit_charges);
										
										var debit_saving_amount = parseFloat(saving_credit_charges) - parseFloat(deafault_debit_card_charges_charge);
										var ach_saving_amount = parseFloat(saving_credit_charges) - parseFloat(deafault_ach_charge);
										var cash_saving_amount = saving_credit_charges;
										if(selected_value == "by_credit_card"){
											var total_credit_charges = parseFloat(total_for_credit_charges)  * parseFloat(credit_charges);
											var total_ach_charges = 0;
											var total_debit_card_charges =0;
										} else if(selected_value == "by_debit_card"){
											var total_debit_card_charges = parseFloat(deafault_debit_card_charges_charge);
											var total_ach_charges = 0;
											var total_credit_charges = 0;
											
											
										} else if(selected_value == "pay_ach"){
											var total_credit_charges = 0;
											var total_debit_card_charges =0;
											var total_ach_charges = parseFloat(deafault_ach_charge);
											
											
										}else {	
											var total_credit_charges = 0;
											var total_ach_charges = 0;
											var total_debit_card_charges =0;
											
										}
										var full_cart_total = parseFloat(total_cart_cost) + parseFloat(tax_amount) + parseFloat(total_credit_charges) +parseFloat(total_ship_cost) + parseFloat(total_ach_charges) + parseFloat(total_debit_card_charges) + parseFloat(fuel_charges_for_cart);
										
										//console.log(full_cart_total);
										$('.full_cart_tax').html('$'+tax_amount.toFixed(2));
										$('.full_cart_tot_inc_all').html('$'+full_cart_total.toFixed(2));
										$('#cart_grand_total').val(full_cart_total.toFixed(2));
										$('#new_sales_tax').val(data);
										$('.tax_percent').html("("+data+"%)");
										$('.credit_card_charges').html('$'+total_credit_charges.toFixed(2));
										$('#credit_card_charges_for_shopping').val(total_credit_charges.toFixed(2));
										$('.ach_charges').html('$'+total_ach_charges.toFixed(2));
										$('#ach_charges_order').val(total_ach_charges.toFixed(2));
										$('.debit_card_charges').html('$'+total_debit_card_charges.toFixed(2));
										$('#debit_card_charges').val(total_debit_card_charges.toFixed(2));
										$(".saving_credit_card_charges").html(parseFloat(saving_credit_charges).toFixed(2));
										$(".cash_saving_amount").html("You save $"+cash_saving_amount.toFixed(2));
										$(".ach_saving_amount").html("You save $"+ach_saving_amount.toFixed(2));
										$(".debit_card_saving_amount").html("You save $"+debit_saving_amount.toFixed(2));
										$('.loading').hide();
									   
									 }
									 $('#replace_html').html(data);
								 }

					  });
		}); 
	}
	


	function checkvalidation_checkout(e,type) {
		
		removeErrors();
		 
		 var bill_to_name = $(".bill_to_name").val();
		 var bill_to_address = $(".bill_to_address").val();
		 var bill_to_email = $(".bill_to_email").val();
		 var bill_to_phone = $(".bill_to_phone").val();
		 var bill_to_city = $("#bill_to_city").val();
		 var bill_to_county = $("#bill_to_county").val();
		 var bill_to_state = $("#bill_to_state").val();
		 var bill_to_zip = $("#bill_to_zip").val();
		 var bill_to_country = $("#bill_to_country").val();
		 
		 var ship_to_name = $(".ship_to_name").val();
		 var ship_to_address = $(".ship_to_address").val();
		 var ship_to_email = $(".ship_to_email").val();
		 var ship_to_phone = $(".ship_to_phone").val();
		 var ship_to_zip = $("#ship_zip").val();
		 var ship_to_country = $("#ship_country").val();
		 var ship_to_city = $("#ship_city").val();
		 var ship_to_state = $("#ship_state").val();
		 var ship_to_county = $("#ship_county").val();

		 var checkout_fname = $(".checkout_fname").val();
		 var checkout_lname = $(".checkout_lname").val();
		 var checkout_address = $(".checkout_address").val();
		 var checkout_city = $(".checkout_city").val();
		 var checkout_state = $(".checkout_state").val();
		 var checkout_zipcode = $(".checkout_zipcode").val();
		 var card_number = $(".card_number").val();
		 var expiry_date = $(".expiry_date").val();
		 var cvv_number = $(".cvv_number").val();
		 var mem_chk_cls = $(".mem_chk_cls").val();
		 
		 var debit_checkout_fname = $(".debit_checkout_fname").val();
		 var debit_checkout_lname = $(".debit_checkout_lname").val();
		 var debit_checkout_address = $(".debit_checkout_address").val();
		 var debit_checkout_city = $(".debit_checkout_city").val();
		 var debit_checkout_state = $(".debit_checkout_state").val();
		 var debit_checkout_zipcode = $(".debit_checkout_zipcode").val();
		 var debit_card_number = $(".debit_card_number").val();
		 var debit_expiry_date = $(".debit_expiry_date").val();
		 var debit_cvv_number = $(".debit_cvv_number").val();
		 
		 var ach_checkout_fname = $(".ach_checkout_fname").val();
		 var ach_checkout_lname = $(".ach_checkout_lname").val();
		 var ach_checkout_address = $(".ach_checkout_address").val();
		 var ach_checkout_city = $(".ach_checkout_city").val();
		 var ach_checkout_state = $(".ach_checkout_state").val();
		 var ach_checkout_zipcode = $(".ach_checkout_zipcode").val();
		 var account_number = $(".account_number").val();
		 var route_number = $(".route_number").val();
		 
		 
		 var flag=0;

		 
		 if(bill_to_name == "")
		 {
			 $(".err_bill_to_name").html("");
			 $(".err_bill_to_name").append("<span style='color:red;font-size:12px;'>Please enter name.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_name").html("");
		 }
		 if(bill_to_address == "")
		 {
			 $(".err_bill_to_address").html("");
			 $(".err_bill_to_address").append("<span style='color:red;font-size:12px;'>Please enter address.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_address").html("");
		 }
		 if(bill_to_email == "")
		 {
			 $(".err_bill_to_email").html("");
			 $(".err_bill_to_email").append("<span style='color:red;font-size:12px;'>Please enter email.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_email").html("");
		 }
		 if(bill_to_phone == "")
		 {
			 $(".err_bill_to_phone").html("");
			 $(".err_bill_to_phone").append("<span style='color:red;font-size:12px;'>Please enter phone.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_phone").html("");
		 }

		 if(bill_to_city == "")
		 {
			 $(".err_bill_to_city").html("");
			 $(".err_bill_to_city").append("<span style='color:red;font-size:12px;'>Please enter city.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_city").html("");
		 }
		 if(bill_to_county == "")
		 {
			 $(".err_bill_to_county").html("");
			 $(".err_bill_to_county").append("<span style='color:red;font-size:12px;'>Please enter county.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_county").html("");
		 }
		 if(bill_to_state == "")
		 {
			 $(".err_bill_to_state").html("");
			 $(".err_bill_to_state").append("<span style='color:red;font-size:12px;'>Please enter state.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_state").html("");
		 }
		 if(bill_to_zip == "")
		 {
			 $(".err_bill_to_zip").html("");
			 $(".err_bill_to_zip").append("<span style='color:red;font-size:12px;'>Please enter zip.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_zip").html("");
		 }
		 if(bill_to_country == "")
		 {
			 $(".err_bill_to_country").html("");
			 $(".err_bill_to_country").append("<span style='color:red;font-size:12px;'>Please enter country.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_country").html("");
		 }

		var selected_shipping = $("input[name='self_ship']:checked").val();
		
		if( selected_shipping != "I will pick up my order"){
		 
		 if(ship_to_name == "")
		 {
			 $(".err_ship_to_name").html("");
			 $(".err_ship_to_name").append("<span style='color:red;font-size:12px;'>Please enter name.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_name").html("");
		 }
		 if(ship_to_address == "")
		 {
			 $(".err_ship_to_address").html("");
			 $(".err_ship_to_address").append("<span style='color:red;font-size:12px;'>Please enter address.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_address").html("");
		 }
		 if(ship_to_email == "")
		 {
			 $(".err_ship_to_email").html("");
			 $(".err_ship_to_email").append("<span style='color:red;font-size:12px;'>Please enter email.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_email").html("");
		 }
		 if(ship_to_phone == "")
		 {
			 $(".err_ship_to_phone").html("");
			 $(".err_ship_to_phone").append("<span style='color:red;font-size:12px;'>Please enter phone.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_phone").html("");
		 }

		 if(ship_to_zip == "")
		 {
			 $(".err_ship_to_zip").html("");
			 $(".err_ship_to_zip").append("<span style='color:red;font-size:12px;'>Please enter zip.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_zip").html("");
		 }

		 if(ship_to_state == "")
		 {
			 $(".err_ship_to_state").html("");
			 $(".err_ship_to_state").append("<span style='color:red;font-size:12px;'>Please enter state.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_state").html("");
		 }

		 if(ship_to_county == "")
		 {
			 $(".err_ship_to_county").html("");
			 $(".err_ship_to_county").append("<span style='color:red;font-size:12px;'>Please enter county.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_county").html("");
		 }

		 if(ship_to_country == "")
		 {
			 $(".err_ship_to_country").html("");
			 $(".err_ship_to_country").append("<span style='color:red;font-size:12px;'>Please enter country.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_country").html("");
		 }

		 if(ship_to_city == "")
		 {
			 $(".err_ship_to_city").html("");
			 $(".err_ship_to_city").append("<span style='color:red;font-size:12px;'>Please enter city.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_city").html("");
		 }
		} 
		 
		 if(type == "debit_card"){

			 if(debit_checkout_fname == "")
			 {
				 $(".err_debit_checkout_fname").html("");
				 $(".err_debit_checkout_fname").append("<span style='color:red;font-size:12px;'>Please enter first name.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_checkout_fname").html("");
			 }
			 if(debit_checkout_lname == "")
			 {
				 $(".err_debit_checkout_lname").html("");
				 $(".err_debit_checkout_lname").append("<span style='color:red;font-size:12px;'>Please enter last name.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_checkout_lname").html("");
			 }
			 if(debit_checkout_address == "")
			 {
				 $(".err_debit_checkout_address").html("");
				 $(".err_debit_checkout_address").append("<span style='color:red;font-size:12px;'>Please enter address.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_checkout_address").html("");
			 }
			 if(debit_checkout_city == "")
			 {
				 $(".err_debit_checkout_city").html("");
				 $(".err_debit_checkout_city").append("<span style='color:red;font-size:12px;'>Please enter city.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_checkout_city").html("");
			 }

			 if(debit_checkout_state == "")
			 {
				 $(".err_debit_checkout_state").html("");
				 $(".err_debit_checkout_state").append("<span style='color:red;font-size:12px;'>Please enter state.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_checkout_state").html("");
			 }

			 if(debit_checkout_zipcode == "")
			 {
				 $(".err_debit_checkout_zipcode").html("");
				 $(".err_debit_checkout_zipcode").append("<span style='color:red;font-size:12px;'>Please enter zipcode.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_checkout_zipcode").html("");
			 }

			 if(debit_card_number == "")
			 {
				 $(".err_debit_card_number").html("");
				 $(".err_debit_card_number").append("<span style='color:red;font-size:12px;'>Please enter card number.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_card_number").html("");
			 }

			 if(debit_expiry_date == "")
			 {
				 $(".err_debit_expiry_date").html("");
				 $(".err_debit_expiry_date").append("<span style='color:red;font-size:12px;'>Please enter expiry date.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_expiry_date").html("");
			 }

			 if(debit_cvv_number == "")
			 {
				 $(".err_debit_cvv_number").html("");
				 $(".err_debit_cvv_number").append("<span style='color:red;font-size:12px;'>Please enter cvv number.</span>");
				 flag=1;
			 }else{
				 $(".err_debit_cvv_number").html("");
			 }

		}


		if(type == "credit_card"){
		 if(checkout_fname == "")
		 {
			 $(".err_checkout_fname").html("");
			 $(".err_checkout_fname").append("<span style='color:red;font-size:12px;'>Please enter first name.</span>");
			 flag=1;
		 }else{
			 $(".err_checkout_fname").html("");
		 }
		 if(checkout_lname == "")
		 {
			 $(".err_checkout_lname").html("");
			 $(".err_checkout_lname").append("<span style='color:red;font-size:12px;'>Please enter last name.</span>");
			 flag=1;
		 }else{
			 $(".err_checkout_lname").html("");
		 }
		 if(checkout_address == "")
		 {
			 $(".err_checkout_address").html("");
			 $(".err_checkout_address").append("<span style='color:red;font-size:12px;'>Please enter address.</span>");
			 flag=1;
		 }else{
			 $(".err_checkout_address").html("");
		 }
		 if(checkout_city == "")
		 {
			 $(".err_checkout_city").html("");
			 $(".err_checkout_city").append("<span style='color:red;font-size:12px;'>Please enter city.</span>");
			 flag=1;
		 }else{
			 $(".err_checkout_city").html("");
		 }

		 if(checkout_state == "")
		 {
			 $(".err_checkout_state").html("");
			 $(".err_checkout_state").append("<span style='color:red;font-size:12px;'>Please enter state.</span>");
			 flag=1;
		 }else{
			 $(".err_checkout_state").html("");
		 }

		 if(checkout_zipcode == "")
		 {
			 $(".err_checkout_zipcode").html("");
			 $(".err_checkout_zipcode").append("<span style='color:red;font-size:12px;'>Please enter zipcode.</span>");
			 flag=1;
		 }else{
			 $(".err_checkout_zipcode").html("");
		 }

		 if(card_number == "")
		 {
			 $(".err_card_number").html("");
			 $(".err_card_number").append("<span style='color:red;font-size:12px;'>Please enter card number.</span>");
			 flag=1;
		 }else{
			 $(".err_card_number").html("");
		 }

		 if(expiry_date == "")
		 {
			 $(".err_expiry_date").html("");
			 $(".err_expiry_date").append("<span style='color:red;font-size:12px;'>Please enter expiry date.</span>");
			 flag=1;
		 }else{
			 $(".err_expiry_date").html("");
		 }

		 if(cvv_number == "")
		 {
			 $(".err_cvv_number").html("");
			 $(".err_cvv_number").append("<span style='color:red;font-size:12px;'>Please enter cvv number.</span>");
			 flag=1;
		 }else{
			 $(".err_cvv_number").html("");
		 }

		 if ($('input.mem_chk_cls').is(':checked')) 
		 {
			 $(".err_mem_chk_cls").html("");
		 }else{
			 $(".err_mem_chk_cls").html("");
			 $(".err_mem_chk_cls").append("<span style='color:red;font-size:12px;'>Please read policy.</span>");
			 flag=1;
		 }
		} 
		 
		 
		 if(type == "ach"){

			 if(ach_checkout_fname == "")
			 {
				 $(".err_ach_checkout_fname").html("");
				 $(".err_ach_checkout_fname").append("<span style='color:red;font-size:12px;'>Please enter first name.</span>");
				 flag=1;
			 }else{
				 $(".err_ach_checkout_fname").html("");
			 }
			 if(ach_checkout_lname == "")
			 {
				 $(".err_ach_checkout_lname").html("");
				 $(".err_ach_checkout_lname").append("<span style='color:red;font-size:12px;'>Please enter last name.</span>");
				 flag=1;
			 }else{
				 $(".err_ach_checkout_lname").html("");
			 }
			 if(ach_checkout_address == "")
			 {
				 $(".err_ach_checkout_address").html("");
				 $(".err_ach_checkout_address").append("<span style='color:red;font-size:12px;'>Please enter address.</span>");
				 flag=1;
			 }else{
				 $(".err_ach_checkout_address").html("");
			 }
			 if(ach_checkout_city == "")
			 {
				 $(".err_ach_checkout_city").html("");
				 $(".err_ach_checkout_city").append("<span style='color:red;font-size:12px;'>Please enter city.</span>");
				 flag=1;
			 }else{
				 $(".err_ach_checkout_city").html("");
			 }

			 if(ach_checkout_state == "")
			 {
				 $(".err_ach_checkout_state").html("");
				 $(".err_ach_checkout_state").append("<span style='color:red;font-size:12px;'>Please enter state.</span>");
				 flag=1;
			 }else{
				 $(".err_ach_checkout_state").html("");
			 }

			 if(ach_checkout_zipcode == "")
			 {
				 $(".err_ach_checkout_zipcode").html("");
				 $(".err_ach_checkout_zipcode").append("<span style='color:red;font-size:12px;'>Please enter zipcode.</span>");
				 flag=1;
			 }else{
				 $(".err_ach_checkout_zipcode").html("");
			 }

			 if(account_number == "")
			 {
				 $(".err_account_number").html("");
				 $(".err_account_number").append("<span style='color:red;font-size:12px;'>Please enter account number.</span>");
				 flag=1;
			 }else{
				 $(".err_account_number").html("");
			 }

			 if(route_number == "")
			 {
				 $(".err_route_number").html("");
				 $(".err_route_number").append("<span style='color:red;font-size:12px;'>Please enter route number.</span>");
				 flag=1;
			 }else{
				 $(".err_route_number").html("");
			 }
		
		}
		 
		 
		if(flag==1){
			alert("Please fill all the required values.");
			e.preventDefault();
		}
		else
		{
			$('#myform').submit(function() {
				jQuery(".final_frm_sub_btn").attr('disabled', 'disabled');
			});
		}


	}


	function checkvalidation(e,type) {
		 var roomlabel = $("#roomlabel").val();

		 var error = [];
		 var purchase_order_name = $(".purchase_order_name").val();
		 var invoice_number = $(".invoice_number").val();
		 var job_name = $(".job_name").val();
		 var cart_tot = $(".all_cart_total").val();

		 
		 /*var inventory_val = $(".inventory_val").val();*/
		 
		 var flag=0;

		 if(roomlabel == "")
		 {
			 $(".err_roomlabel").html("");
			 $(".err_roomlabel").append("<span style='color:red;font-size:12px;'>Required Field</span>");
			 error += "\r\n";
			 error += "Room Name is required.";
			 flag=1;
		 }else{
			 $(".err_roomlabel").html("");
		 }
		 
		 
		 if(purchase_order_name == "")
		 {
			 $(".err_purchase_order_name").html("");
			 $(".err_purchase_order_name").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_purchase_order_name").html("");
		 }
		 if(invoice_number == "")
		 {
			 $(".err_invoice_number").html("");
			 $(".err_invoice_number").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_invoice_number").html("");
		 }
		 
		 if(job_name == "")
		 {
			 $(".err_job_name").html("");
			 $(".err_job_name").append("<span style='color:red;font-size:12px; padding:0px 10px 10px 10px;'>Please enter Job Name.</span>");
			 error += "\r\n";
			 error += "Job Name is required.";
			 flag=1;
		 }else{
			 $(".err_job_name").html("");
		 }

		 if(cart_tot == "")
		 {
			 $(".err_cart_tot").html("");
			 $(".err_cart_tot").append("<span style='color:red;font-size:12px;'>Please add items into the cart.</span>");
			 error += "\r\n";
			 error += "Please add items into the cart.";
			 flag=1;
		 }else{
			 $(".err_cart_tot").html("");
		 }

		 /*if(inventory_val == "")
		 {
			 $(".err_inventory_val").html("");
			 $(".err_inventory_val").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_inventory_val").html("");
		 }*/
		 
		 if (!$("input[name='assemble_cabinets_check']").is(':checked'))
		 {
			 $(".err_assemble_check").html("");
			 $(".err_assemble_check").append("<span style='color:red;font-size:15px;'>Please Select Assembly Option.</span>");
			 error += "\r\n";
			 error += "Please select Yes or No for Assemble All Cabinetry.";
			 flag=1;
		 }else{
			 $(".err_assemble_check").html("");
		 }
		 
		 var tbody = $(".custom_display_select_val1");
		 if (tbody.children().length == 0) {
			$(".err_cart_value_select").html("");
			 $(".err_cart_value_select").append("<span style='color:red;font-size:12px;'>Cart is Empty.</span>");
			 flag=1;
		 }else{
			 $(".err_cart_value_select").html("");
		 }
		 
		if(flag==1){
			alert(error);
			e.preventDefault();


		}
		else
		{
			$('.err_msg_shipping').html("");
			$('.err_msg').html("");
			if(type == "quote"){
				$('#myQuoteModal').modal('show');
			}else if(type == "isStockCheck") {
				$('#myStockCheckShippingConfirmModal').modal('show');
			} else {
				$('#myShippingConfirmModal').modal('show');
			}	
			e.preventDefault();
			//-->$("#form_add_order").submit();
		 
		}


	}
function checkvalidation_process(e) {
		 var roomlabel = $("#roomlabel").val();

		 
		 var purchase_order_name = $(".purchase_order_name").val();
		 var invoice_number = $(".invoice_number").val();
		 var job_name = $(".job_name").val();
		 var cart_tot = $(".all_cart_total").val();
		 
		 /*var inventory_val = $(".inventory_val").val();*/
		 var error = [];
		 
		 var flag=0;

		 if(roomlabel == "")
		 {
			 $(".err_roomlabel").html("");
			 $(".err_roomlabel").append("<span style='color:red;font-size:12px;'>Required Field</span>");
			 error += "\r\n";
			 error += "Room Name is required.";
			 flag=1;
		 }else{
			 $(".err_roomlabel").html("");
		 }
		 
		 
		 if(purchase_order_name == "")
		 {
			 $(".err_purchase_order_name").html("");
			 $(".err_purchase_order_name").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_purchase_order_name").html("");
		 }
		 if(invoice_number == "")
		 {
			 $(".err_invoice_number").html("");
			 $(".err_invoice_number").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_invoice_number").html("");
		 }
		 
		 if(job_name == "")
		 {
			 $(".err_job_name").html("");
			 $(".err_job_name").append("<span style='color:red;font-size:12px; padding:0px 10px 10px 10px;'>Please enter Job Name.</span>");
			 error += "\r\n";
			 error += "Job Name is required.";
			 
			 flag=1;
		 }else{
			 $(".err_job_name").html("");
		 }

		 if(cart_tot == "")
		 {
			 $(".err_cart_tot").html("");
			 $(".err_cart_tot").append("<span style='color:red;font-size:12px;'>Please add items into the cart.</span>");
			 error += "\r\n";
			 error += "Please add items into the cart.";
			 flag=1;
		 }else{
			 $(".err_cart_tot").html("");
		 }

		 /*if(inventory_val == "")
		 {
			 $(".err_inventory_val").html("");
			 $(".err_inventory_val").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_inventory_val").html("");
		 }*/
		 
		 if (!$("input[name='assemble_cabinets_check']").is(':checked'))
		 {
			 $(".err_assemble_check").html("");
			 $(".err_assemble_check").append("<span style='color:red;font-size:15px;'>Please Select Assembly Option.</span>");
			 error += "\r\n";
			 error += "Please select Yes or No for Assemble All Cabinetry.";
			 flag=1;
		 }else{
			 $(".err_assemble_check").html("");
		 }
		 
		 var tbody = $(".custom_display_select_val1");
		 if (tbody.children().length == 0) {
			$(".err_cart_value_select").html("");
			 $(".err_cart_value_select").append("<span style='color:red;font-size:12px;'>Cart is Empty.</span>");
			 flag=1;
		 }else{
			 $(".err_cart_value_select").html("");
		 }
		 
		if(flag==1){
			alert(error);

			e.preventDefault();


		}
		else
		{
		 
		}


	}



/*
	function checkvalidation(e) {
		 var roomlabel = $("#roomlabel").val();
		 var bill_to_name = $(".bill_to_name").val();
		 var bill_to_address = $(".bill_to_address").val();
		 var bill_to_email = $(".bill_to_email").val();
		 var bill_to_phone = $(".bill_to_phone").val();
		 
		 var ship_to_name = $(".ship_to_name").val();
		 var ship_to_address = $(".ship_to_address").val();
		 var ship_to_email = $(".ship_to_email").val();
		 var ship_to_phone = $(".ship_to_phone").val();
		 
		 var purchase_order_name = $(".purchase_order_name").val();
		 var invoice_number = $(".invoice_number").val();
		 
		 var inventory_val = $(".inventory_val").val();
		 
		 var flag=0;

		 if(roomlabel == "")
		 {
			 $(".err_roomlabel").html("");
			 $(".err_roomlabel").append("<span style='color:red;font-size:12px;'>Required Field</span>");
			 flag=1;
		 }else{
			 $(".err_roomlabel").html("");
		 }
		 
		 if(bill_to_name == "")
		 {
			 $(".err_bill_to_name").html("");
			 $(".err_bill_to_name").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_name").html("");
		 }
		 if(bill_to_address == "")
		 {
			 $(".err_bill_to_address").html("");
			 $(".err_bill_to_address").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_address").html("");
		 }
		 if(bill_to_email == "")
		 {
			 $(".err_bill_to_email").html("");
			 $(".err_bill_to_email").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_email").html("");
		 }
		 if(bill_to_phone == "")
		 {
			 $(".err_bill_to_phone").html("");
			 $(".err_bill_to_phone").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_bill_to_phone").html("");
		 }
		 
		 if(ship_to_name == "")
		 {
			 $(".err_ship_to_name").html("");
			 $(".err_ship_to_name").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_name").html("");
		 }
		 if(ship_to_address == "")
		 {
			 $(".err_ship_to_address").html("");
			 $(".err_ship_to_address").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_address").html("");
		 }
		 if(ship_to_email == "")
		 {
			 $(".err_ship_to_email").html("");
			 $(".err_ship_to_email").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_email").html("");
		 }
		 if(ship_to_phone == "")
		 {
			 $(".err_ship_to_phone").html("");
			 $(".err_ship_to_phone").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_ship_to_phone").html("");
		 }
		 
		 if(purchase_order_name == "")
		 {
			 $(".err_purchase_order_name").html("");
			 $(".err_purchase_order_name").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_purchase_order_name").html("");
		 }
		 if(invoice_number == "")
		 {
			 $(".err_invoice_number").html("");
			 $(".err_invoice_number").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_invoice_number").html("");
		 }
		 
		 if(inventory_val == "")
		 {
			 $(".err_inventory_val").html("");
			 $(".err_inventory_val").append("<span style='color:red;font-size:12px;'>Please Select Required Value.</span>");
			 flag=1;
		 }else{
			 $(".err_inventory_val").html("");
		 }
		 
		 var tbody = $(".custom_display_select_val1");
		 if (tbody.children().length == 0) {
			$(".err_cart_value_select").html("");
			 $(".err_cart_value_select").append("<span style='color:red;font-size:12px;'>Cart is Empty.</span>");
			 flag=1;
		 }else{
			 $(".err_cart_value_select").html("");
		 }
		 
		if(flag==1){
			alert("Please Enter Required Value.");
			e.preventDefault();
		}
		else
		{
			//-->$("#form_add_order").submit();
		}


	}*/
	 $(document).ready(function()
	 {
		 //var x = 1;
		 /* save quote to cart code */
		 var val = $(".active").attr("data-value");
		 	var x ="";
		 	if(val){
		 		x = val;
		 	} else {
			    x = 1;
			}
		  /* save quote to cart code */
		$(".custom_add_more_btn").click(function(e)
		{
			console.log("value="+x);
			var end = 500;
			if(x < end)
			{
				x++;
				$( $( "#my_table_id > tbody" ).last() ).after('<tbody class="custom_display_select_val'+x+' custom_room_cls" style="border-top:0px;" ondrop="drop(event)" ondragover="allowDrop(event)"><tr class="product_room_cls"><th class="room_lab_cls">Room<span class="astirisk">*</span></th><th><input type="text" name="roomlabel[]" data-attr="'+x+'" onclick="add_active_clas('+x+');" id="roomlabel" style="width: 84px;"><input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="'+x+'"><div class="err_roomlabel" style="font-weight: normal;"></div></th><th></th><th></th><th><button type="button" class="btn btn-default custom_remove_more_btn" onclick="remove_add_more_div('+x+');" data-attr="'+x+'">-</button></th></tr></tbody>');
			}	
		});
	 });
	  function remove_add_more_div(cnt){
	   var cost = [];
	    var weight = [];
	    var quantity = [];
	    $("input[name='product_cost" +cnt+ "[]']").map( function(key)
	    {
	    	cost.push($(this).val()); 
		})
		$("input[name='product_weight" +cnt+ "[]']").map( function(key)
	    {
	    	weight.push($(this).val()); 
   		})
   		$("input[name='product_quantity" +cnt+ "[]']").map( function(key)
	    {
	    	quantity.push($(this).val()); 
   		})	 
 		var costSum = sum(cost,quantity);
 		var weightSum = sum(weight,quantity);
 
		var cartTotal = $(".custom_all_product_total").html();
		cartTotal = cartTotal.replace("$", "");
		var cartWeight = $(".cart_product_weight").val().replace("lbs","");

		var finalCartTotal = parseFloat(cartTotal - costSum); 

		var finalCartWeight = parseFloat(cartWeight - weightSum); 

 		 $(".custom_all_product_total").html("$"+finalCartTotal.toFixed(2));
		 $(".custom_all_product_weights").html(finalCartWeight+" lbs");
  		// $(".custom_display_select_val"+1).addClass("active");
		$(".all_cart_total").val(finalCartTotal);
		$(".cart_product_weight").val(finalCartWeight+" lbs");
		
		jQuery(".custom_display_select_val"+cnt).remove();
		form_submit();
		if(cartTotal == 0){
			jQuery(".custom_room_cls").addClass('active');
		}
		var has_class_active = $("tbody").hasClass("active");
		if(has_class_active == false){
			$( "#my_table_id > tbody" ).last().addClass('active');
		}		
	}	
	function sum(input,quan){
		if (toString.call(input) !== "[object Array]")
			return false;
		var total =  0;
		for(var i=0;i<input.length;i++)
		{                  
			if(isNaN(input[i])){
			continue;
		}
			total += Number(input[i] * quan[i]);
		}
		return total;
	}
	function add_active_clas(cnt)
	{
		$(".custom_room_cls").removeClass("active");
		$(".custom_display_select_val"+cnt).addClass("active");
 
		// $(".custom_display_select_val"+cnt).sortable();
		 $(".custom_display_select_val"+cnt).sortable({
		    items: 'tr',
		  }).disableSelection();
	}
	/*function drop(sku,weight,cost,cabinets_id) 
	{
		var room_text = $('.active #roomlabel').val();
		if (room_text == '')
		{
		 //-->alert('Room Label Is Required');	
		$(".active .err_roomlabel").html("");	
		 $(".err_roomlabel").html("");
		 $(".active .err_roomlabel").append("<span style='color:red;font-size:12px;'>Required Field</span>");

		}
		else
		{
			$(".active .err_roomlabel").html("");	
			$(".err_roomlabel").html("");
		 
			$('.active.custom_room_cls').append("<tr><td><label class='container_chk_lbl'><input type='checkbox'><span class='checkmark'></span></label></td><td><label class='container_chk_lbl_01'><input type='checkbox'><span class='checkmark'></span></label></td><td>"+sku+"</td><td>"+sku+"</td><td>"+weight+"</td><td>"+cost+"</td><td><a href='javascript:void(0);' data-cost='"+cost+"' class='custom_cart_remove_cls_"+sku+"' ><i class='fa fa-times'></i></a></td><td></td><input type='hidden' name='product_sku[]' value='"+sku+"'><input type='hidden' name='product_weight[]' value='"+weight+"'><input type='hidden' name='product_cost[]' class='select_product_cost' value='"+cost+"'><input type='hidden' name='product_cabinets_id[]' value='"+cabinets_id+"'></tr>");
			
			var total = $(".custom_all_product_total").text();
			var all_product_total = parseInt(cost) + parseInt(total);
			$(".custom_all_product_total").html(all_product_total);
			$(".all_cart_total").val(all_product_total);
			
			$(".custom_cart_remove_cls_"+sku+"").on('click',function(){
				var cost1 = $(this).attr('data-cost');
				var all_total_cost = $(".all_cart_total").val();
				var remove_total_cost = parseInt(all_total_cost) - parseInt(cost1);
				$(".all_cart_total").val(remove_total_cost);
				$(".custom_all_product_total").html(remove_total_cost);
				$(this).closest('tr').remove(); 

				$('#cabinet-product-info-sku-'+sku).remove();
			 });
		}	
	}	*/
	/*function dragStart(event,sku,weight,cost,cabinets_id,cost1) {
	  event.dataTransfer.setData("sku", sku);
	  event.dataTransfer.setData("weight", weight);
	  event.dataTransfer.setData("cost", cost);
	  event.dataTransfer.setData("cost1", cost1);
	  event.dataTransfer.setData("cabinets_id", cabinets_id);
	}

	function dragEnd(event) {
	}

	function allowDrop(event) {
	  event.preventDefault();
	}

	function drop(event) {
	  event.preventDefault();
	  var sku = event.dataTransfer.getData("sku");
	  var weight = event.dataTransfer.getData("weight");
	  var cost = event.dataTransfer.getData("cost");
	  var cost1 = event.dataTransfer.getData("cost1");
	  var cabinets_id = event.dataTransfer.getData("cabinets_id");
	    
		var room_text = $('.active #roomlabel').val();
		if (room_text == '')
		{
		 //-->alert('Room Label Is Required');	
		$(".active .err_roomlabel").html("");	
		 $(".err_roomlabel").html("");
		 $(".active .err_roomlabel").append("<span style='color:red;font-size:12px;'>Required Field</span>");

		}
		else
		{
			$(".active .err_roomlabel").html("");	
			$(".err_roomlabel").html("");
			
			var room_counter = $('.active.custom_room_cls #roomlabel').attr("data-attr");

			$('.active.custom_room_cls').append("<tr><td><label class='container_chk_lbl'><input type='checkbox' onchange='checkbox_val1(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val1"+room_counter+"[]' value='0'><span class='checkmark'></span></label><label class='container_chk_lbl_01'><input type='checkbox' onchange='checkbox_val2(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val2"+room_counter+"[]' value='0'><span class='checkmark'></span></label></td><td>"+sku+"</td><td>"+sku+"</td><td>"+weight+"</td><td>"+cost+"</td><td><a href='javascript:void(0);' data-cost='"+cost+"' class='custom_cart_remove_cls_"+sku+"' ><i class='fa fa-times'></i></a></td><td></td><input type='hidden' name='product_sku"+room_counter+"[]' value='"+sku+"'><input type='hidden' name='product_weight"+room_counter+"[]' value='"+weight+"'><input type='hidden' name='product_cost"+room_counter+"[]' class='select_product_cost' value='"+cost+"'><input type='hidden' name='product_count_cost1"+room_counter+"[]' class='select_product_cost1' value='"+cost1+"'><input type='hidden' name='product_cabinets_id"+room_counter+"[]' value='"+cabinets_id+"'></tr>");
			
			var total = $(".custom_all_product_total").text();
			var all_product_total = parseFloat(cost) + parseFloat(total);
			$(".custom_all_product_total").html(all_product_total.toFixed(2));
			$(".all_cart_total").val(all_product_total);
			
			var weights = $(".custom_all_product_weights").text();
			var all_product_weights = parseInt(weight) + parseInt(weights);
			$(".custom_all_product_weights").html(all_product_weights+" LBL");
			$(".cart_product_weight").val(all_product_weights+" LBL");
			
			$(".custom_cart_remove_cls_"+sku+"").on('click',function(){
				var cost1 = $(this).attr('data-cost');
				var all_total_cost = $(".all_cart_total").val();
				var remove_total_cost = parseInt(all_total_cost) - parseInt(cost1);
				
				$(".all_cart_total").val(remove_total_cost);
				$(".custom_all_product_total").html(remove_total_cost);
				$(this).closest('tr').remove(); 

				$('#cabinet-product-info-sku-'+sku).remove();
			 });
		}
	}*/
	
	$(".ship_to_name").keyup(function(){
		$('.custom_ship_to_address').css("display","block");
	});
	$(".ship_to_address").keyup(function(){
		$('.custom_ship_to_email').css("display","block");
	});
	$(".ship_to_email").keyup(function(){
		$('.custom_ship_to_phone').css("display","block");
	});
	
	/*$('.checkbox_val1').on('change', function(){
	   $(this).val($(this).attr('checked') ? 1 : 0);
	});
	$('.checkbox_val2').on('change', function(){
	   $(this).val($(this).attr('checked') ? 1 : 0);
	});*/
	
	
    </script>	
	<script>
		function claims_order() {
			load_service_PopupBox1();
		}
		jQuery('.close-popup').click(function(){
			unload_service_PopupBox1();
					
		});
		jQuery('.shield').click( function(){
			unload_service_PopupBox1();
				 
		});
		function unload_service_PopupBox1() {    // TO Unload the Popupbox
		   jQuery('#gift-wrap-option').fadeOut("slow");
		   jQuery(".shield-engraving").css({ // this is just for style       
				"opacity": "1" 
			});
		   jQuery(".shield-engraving").css({ // this is just for style       
			   "display": "none"
			});		
		}   
		function load_service_PopupBox1(){ 
			jQuery('#gift-wrap-option').fadeIn("slow");
			jQuery(".shield-engraving").css({ // this is just for style
				"opacity": "0.59" 
			});   
			
			 jQuery(".shield-engraving").css({ // this is just for style       
			   "position": "fixed"
			});	
			 jQuery(".shield-engraving").css({ // this is just for style       
			   "display": "block"
			});	
		}  
		
		$(".custom_camera_cls").click(function () {
		  var attr_val = $(this).attr("data-attr");
		  $("#"+attr_val).trigger('click');
		});


 		      // $('.custom_room_cls').sortable(); 

 		   /*code by rishav for page change */
 
			 $(document).ready(function(){
			    $("a.confirm").click(function(e){
			    	var val_name = $(".all_cart_total").val();
			    	if(val_name >0){
			        if(confirm('Would you like to save your Shopping Cart in My Quotes?')){
			         $('#myQuoteModal').modal('show');
			            e.preventDefault();
			            return false;
			        }
			        return true;
			    }
			    });
			});
			
			
		/*code rishav rs for page change */ 

		/*code start by rs for automatically bulletin open (04-06-20) */
		    $(document).ready(function() {
		        $(".auto_bulletin_opn_cls").click();
		       
		    });
		/*code end by rs for automatically bulletin open (04-06-20) */


	</script>

	<script type="text/javascript">
		$(function() {
            $('.custom_claim_img').on('click', function() {
                $('.imagepreview').attr('src', $(this).attr('src'));
                $('#imagemodal').modal('show');   
            });     
		});
	</script>
	<script>
    	$('.message').fadeOut(10000);
	</script>

	<!-- Code start for save quote data to cart by rs(13-07-2020) -->

 <?php
                    if($quote_data["room_data"]){
                     $replaceString = array('"',']','[','lbs');
                     $finalCartWeight = str_replace($replaceString,'', $quote_data["cart_product_weight"]);
                     $all_total = 0;
                     $all_weight = 0;
                        $new_room_data = $quote_data["room_data"];
                        $room_data = json_decode($room_data);
                        $x = 1; ?>
                        <script>
                        var room_data = '<?php echo $new_room_data; ?>';
                        var room_arr = [];
                        var i=0;
                         $.each(JSON.parse(room_data), function(ind, val){
                           room_arr[i] = ind;
                           i++
                          }); 
                         var length = room_arr.length;
                        </script>
                        <?php 

                        foreach($room_data as $key => $val)
                        { ?>
                           <script>

                           var x = "<?php echo $x; ?>";
                           var room = "<?php echo $key; ?>";
                 
                           $('.custom_display_select_val'+x+' #roomlabel').val(room);  
                                    $(".custom_room_cls").removeClass("active");
                                    $(".custom_display_select_val"+x).addClass("active");
                                      $(".custom_display_select_val"+x).sortable({
                                            items: 'tr',
                                          }).disableSelection();            
                           x++;
                           if(x == length+1){
                              //return true;
                          } else {
                            $( $( "#my_table_id > tbody" ).last() ).after('<tbody data-value="'+x+'" class="custom_display_select_val'+x+' custom_room_cls" style="border-top:0px;" ondrop="drop(event)" ondragover="allowDrop(event)"><tr class="product_room_cls"><th class="room_lab_cls">Room<span class="asterisk">*</span></th><th><input type="text" name="roomlabel[]" data-attr="'+x+'" onclick="add_active_clas('+x+');" id="roomlabel" style="width: 84px;"><input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="'+x+'"><div class="err_roomlabel" style="font-weight: normal;"></div></th><th></th><th></th><th><button type="button" class="btn btn-default custom_remove_more_btn" onclick="remove_add_more_div('+x+');" data-attr="'+x+'">-</button></th></tr></tbody>');
                          }
                           </script>
                           <?php
						   $isStcokCheckTrue = 0;
                           $sku_val = $val->product_sku;
                           $weight_val = $val->product_weight;
                           $cost_val = $val->product_cost;
						   $product_ids = $val->product_ids;
                           $cabinets_id_val = $val->product_cabinets_id;
                           $checkbox_val1 = $val->checkbox_val1;
                           $checkbox_val2 = $val->checkbox_val2;
                           $cabinet_name = $val->product_name;
                           $cabinet_quantity = $val->product_quantity;
                           $cabinet_color = $val->product_cabinets_color;
                           $cabinet_description = $val->product_cabinets_description; 
                           $cabinet_tot_quantity = $val->product_tot_quantity; 
                           $cabinet_tot_price = $val->product_tot_price;
                           $product_actual_price = $val->product_actual_price; 
                           $product_details = $val->product_details;
                           $add_pro_ids_room_wise = $val->add_pro_ids_room_wise;
                           $parent_door_price = $val->parent_door_price;
                           $parent_door_factor = $val->parent_door_factor;
                           $representative_door_price = $val->representative_door_price;
                           $representative_door_factor = $val->representative_door_factor;
                           $user_door_factor = $val->user_door_factor;
						   $sel_catalogue_name = $val->sel_catalogue_name;
						   $product_assemble_cost = $val->product_assemble_cost;
						   $product_note = $val->product_note;
						   
						   

                           $count_sku = is_array($sku_val) ? count($sku_val) : 0;
                           $cart_product = array();
                           for($i=0;$i<$count_sku;$i++)
                           {
                              $cart_product[$i]['sku'] = $sku_val[$i];
                              $cart_product[$i]['weight'] = $weight_val[$i];
                              $cart_product[$i]['cost'] = $cost_val[$i];
                              $cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
                              $cart_product[$i]['cabinet_name'] = $cabinet_name[$i];
                              $cart_product[$i]['cabinet_quantity'] = $cabinet_quantity[$i];
                              $cart_product[$i]['cabinet_color'] = $cabinet_color[$i];
                              $cart_product[$i]['cabinet_description'] = $cabinet_description[$i];
                              $cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
                              $cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
                              $cart_product[$i]['cabinet_tot_quantity'] = $cabinet_tot_quantity[$i];
                              $cart_product[$i]['cabinet_tot_price'] = $cabinet_tot_price[$i];
                              $cart_product[$i]['product_actual_price'] = $product_actual_price[$i];
                              $cart_product[$i]['product_details'] = $product_details[$i];
                              $cart_product[$i]['add_pro_ids_room_wise'] = $add_pro_ids_room_wise[$i];
                              $cart_product[$i]['parent_door_price'] = $parent_door_price[$i];
                              $cart_product[$i]['parent_door_factor'] = $parent_door_factor[$i];
                              $cart_product[$i]['representative_door_price'] = $representative_door_price[$i];
                              $cart_product[$i]['representative_door_factor'] = $representative_door_factor[$i];
                              $cart_product[$i]['user_door_factor'] = $user_door_factor[$i];
							  $cart_product[$i]['sel_catalogue_name'] = $sel_catalogue_name[$i];
							  $cart_product[$i]['product_assemble_cost'] = $product_assemble_cost[$i];
							  $cart_product[$i]['product_ids'] = $product_ids[$i];
							  $cart_product[$i]['product_note'] = $product_note[$i];
                           }
                           
                           foreach($cart_product as $cart_product1)
                           {
                                $all_total = $all_total + (float)$cart_product1['cost'];
                                $all_weight = $all_weight + (float)$cart_product1['weight'];
								$q1 = "SELECT * from cabinets_product where sku = '".$cart_product1['sku']."'";
								$query1 = $db->query($q1);
								$results = $query1->getResultArray();	
							    $isStockCheck = isStockCheck($cart_product1['sel_catalogue_name']);
							  if($isStockCheck == 1){
								  $isStockCheckTrue = 1;
							  }	  
                              ?>
                                   <script>
                                    var room_counter = "<?php echo $x; ?>";
                                    var sku = "<?php echo $cart_product1['sku']; ?>";
                                    var weight = "<?php echo $cart_product1['weight']; ?>";
                                    var cost = "<?php echo $cart_product1['cost']; ?>";
                                    var cabinet_id = "<?php echo $cart_product1['cabinets_id']; ?>";
                                    var checkbox_val1 = "<?php echo $cart_product1['checkbox_val1']; ?>";
                                    var checkbox_val2 ="<?php echo $cart_product1['checkbox_val2']; ?>";
                                    var cabinet_label = "<?php echo $cart_product1['cabinet_name']; ?>";
                                    var cabinet_label_show = "<?php echo $cart_product1['cabinet_name']; ?>";
                                    var mod_color = "<?php echo $cart_product1['cabinet_color']; ?>";
                                    var cabinet_description = "<?php echo $cart_product1['cabinet_description']; ?>";
                                    var cabinet_details = "<?php echo $cart_product1['product_details']; ?>";
                                    var add_pro_ids_room_wise = "<?php echo $cart_product1['add_pro_ids_room_wise']; ?>";
                                    var cabinet_tot_quantity = "<?php echo $cart_product1['cabinet_tot_quantity']; ?>";
                                    var cabinet_tot_price = "<?php echo $cart_product1['cabinet_tot_price']; ?>";
                                    var parent_door_price = "<?php echo $cart_product1['parent_door_price']; ?>";
                                    var parent_door_factor = "<?php echo $cart_product1['parent_door_factor']; ?>";
                                    var representative_door_price = "<?php echo $cart_product1['representative_door_price']; ?>";
                                    var representative_door_factor = "<?php echo $cart_product1['representative_door_factor']; ?>";
                                    var user_door_factor = "<?php echo $cart_product1['user_door_factor']; ?>";
									var sel_catalogue_name = "<?php echo $cart_product1['sel_catalogue_name']; ?>";
									var assembleCost = "<?php echo $cart_product1['product_assemble_cost']; ?>";
									var product_ids = "<?php echo $cart_product1['product_ids']; ?>";
									var product_note = "<?php echo $cart_product1['product_note']; ?>";
                                    var cost_side = "<?php echo $cart_product1['product_actual_price']; ?>";
                                    var pro_tot_qty = parseInt(cabinet_tot_quantity);
                                    var pro_tot_price = parseFloat(cabinet_tot_price);
                                    	cabinet_label_show = cabinet_label_show.split('%34%').join('"');
             							cabinet_label_show = cabinet_label_show.split("%39%").join("'");

            
                                    
                                    $('.active.custom_room_cls').append("<tr><td><label class='container_chk_lbl'><input type='checkbox'  <?php echo  ($cart_product1['checkbox_val1'] == 1) ? 'checked' : '';?> onchange='checkbox_val1(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val1"+room_counter+"[]' value="+checkbox_val1+"><span class='checkmark'></span></label><label class='container_chk_lbl_01'><input type='checkbox'  <?php echo  ($cart_product1['checkbox_val2'] == 1) ? 'checked' : '';?> onchange='checkbox_val2(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val2"+room_counter+"[]' value="+checkbox_val2+"><span class='checkmark'></span></label></td><td>"+sku+
"</td><td>"+mod_color+" - "+sku+" - "+cabinet_label_show+"</td><td>"+weight+" lbs</td><td>$"+cost+"</td><td class='tot_pro_cost_"+sku+"'>$"+pro_tot_price.toFixed(2)+"</td><td>1<input type='hidden' data-id='"+sku+"' data-pro-cost='"+cost+"' data-pro-qty='"+pro_tot_qty+"' data-pro-weight='"+weight+"' class='pro_quantity_"+sku+" inpu-quant' maxlength='3' name='product_quantity"+room_counter+"[]' value='<?php echo $cart_product1['cabinet_quantity']; ?>' size='2'  data-old-qty='<?php echo $cart_product1['cabinet_quantity']; ?>'></td><td><a href='javascript:void(0);' data-sku='"+sku+" 'data-cost='"+cost+"'data-weight='"+weight+"' class='custom_cart_remove_cls_"+sku+"' onclick='deletePro(sku)' ><i class='fa fa-times'></i></a></td><input type='hidden' name='product_sku"+room_counter+"[]' value='"+sku+"'><input type='hidden' name='product_weight"+room_counter+"[]' value='"+weight+"'><input type='hidden' name='product_name"+room_counter+"[]' value='"+cabinet_label+"'><input type='hidden' name='product_cost"+room_counter+"[]' class='select_product_cost' value='"+cost+"'><input type='hidden' name='product_count_cost"+room_counter+"[]' class='select_product_cost1' value='"+cost+"'><input type='hidden' name='product_cabinets_id"+room_counter+"[]' value='"+cabinet_id+"'><input type='hidden' name='product_tot_quantity" + room_counter + "[]' value='" + cabinet_tot_quantity + "'><input type='hidden' class='product_tot_price_"+sku+"' name='product_tot_price" + room_counter + "[]' value='" + pro_tot_price.toFixed(2) + "'><input type='hidden' name='product_actual_price" + room_counter + "[]' value='" + cost_side + "'><input type='hidden' name='product_details" + room_counter + "[]' value='" + cabinet_details + "'><input type='hidden' name='parent_door_price" + room_counter + "[]' value='" + parent_door_price + "'><input type='hidden' name='parent_door_factor" + room_counter + "[]' value='" + parent_door_factor + "'><input type='hidden' name='representative_door_price" + room_counter + "[]' value='" + representative_door_price + "'><input type='hidden' name='representative_door_factor" + room_counter + "[]' value='" + representative_door_factor + "'><input type='hidden' name='user_door_factor" + room_counter + "[]' value='" + user_door_factor + "'><input type='hidden' name='add_product_ids[]' value='" + add_pro_ids_room_wise + "'><input type='hidden' name='product_cabinets_color"+room_counter+"[]' value='"+mod_color+"'><input type='hidden' name='product_cabinets_description"+room_counter+"[]' value='"+cabinet_description+"'><input type='hidden' name='sel_catalogue_name" + room_counter + "[]' value='" + sel_catalogue_name + "'><input type='hidden' name='product_assemble_cost"+ room_counter +"[]' value='" + assembleCost + "'><input type='hidden' name='product_ids"+room_counter+"[]' value='"+product_ids+"'><input type='hidden' name='product_note"+room_counter+"[]' value='"+product_note+"'></tr>");

      var quote_pro_quan = $(".pro_quantity_"+sku+"").val();
      var total = $(".custom_all_product_total").text();
      total = total.replace("$", "");
      var all_product_total = parseFloat(cost * quote_pro_quan) + parseFloat(total);
      $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
      $(".all_cart_total").val(all_product_total);
      
      var weights = $(".custom_all_product_weights").text();
      var all_product_weights = parseInt(weight  * quote_pro_quan) + parseInt(weights);
      $(".custom_all_product_weights").html(all_product_weights+" lbs");
      $(".cart_product_weight").val(all_product_weights+" lbs");

               /* function deletePro(sku){
                 	alert('hii');*/
                $(".custom_cart_remove_cls_" + sku + "").on('click', function() {	
	                $(".custom_cart_remove_cls_" + sku + "").prop('disabled', true);
	                
	                var sku = $(this).attr('data-sku');
	                var quan = $(".pro_quantity_"+sku+"").val();

	                // Cart Total Calculation
	                var cost1 = $(this).attr('data-cost');
	                var update_cost = parseFloat(cost1 * quan);
	         

	                var cartTotal = $(".custom_all_product_total").html();
	                cartTotal = cartTotal.replace("$", "");
	                var finalCartTotal = parseFloat(cartTotal - update_cost);
	                $(".custom_all_product_total").html("$"+finalCartTotal.toFixed(2));
	                $(".all_cart_total").val(finalCartTotal.toFixed(2));

	                //Weight calculation
	                
	                var weight = $(this).attr('data-weight');
	                var update_weight = parseInt(weight * quan);

	                console.log("weight="+weight);
	                console.log("update_weight="+update_weight);

	                var cartWeight = $(".cart_product_weight").val();
	                var finalCart = cartWeight.replace("lbs", "");
	                var finalCartWeight = parseFloat(finalCart - update_weight);

	                $(".custom_all_product_weights").html(finalCartWeight+" lbs");
	                $(".cart_product_weight").val(finalCartWeight.toFixed(2));

	                /*if(all_total_cost > 0)
	                {
	                var remove_total_cost = parseFloat(all_total_cost - cost1);
	                }
	                $(".all_cart_total").val(remove_total_cost.toFixed(2));
	                $(".custom_all_product_total").html(remove_total_cost.toFixed(2));
	                $(this).closest('tr').remove(); */
	                $(this).closest('tr').remove();
	                $('#cabinet-product-info-sku-' + sku).remove();
	                form_submit();
            	});

					var pro_old_quan="";	
				    /*$(".pro_quantity_"+sku+ "").focus(function() {
				      	pro_old_quan = $(this).val();
			        });*/
    
				    //$(".pro_quantity_"+sku+"").on('blur', function() {
				    $(".update_btn_pro_quantity_"+sku+"").on('click', function() {	

					    var new_sku = $(this).attr('data-id');
					    var data_old_qty = $(".pro_quantity_"+new_sku+ "").attr('data-old-qty');
					    var pro_old_quan = data_old_qty;
					    var new_pro_cost = $(this).attr('data-pro-cost');
					    var new_pro_weight = $(this).attr('data-pro-weight');
					    var quantity = $(".pro_quantity_"+new_sku+ "").val();
					    var product_total_quantity = $(this).attr('data-pro-qty');
					    	product_total_quantity = parseInt(product_total_quantity);
						var numbers = /^[0-9]+$/;
						if(data_old_qty != quantity){
		              	if(quantity.match(numbers) && quantity != 0)
						{	console.log("quan="+quantity+" tot="+product_total_quantity);
							if(quantity <= product_total_quantity)
		              		{
		              			console.log("quan="+quantity+" tot="+product_total_quantity);
						        if(quantity > pro_old_quan){

							      var new_cost = parseFloat(new_pro_cost * quantity);
							      var new_weight = parseInt(new_pro_weight * quantity);

							      var total = $(".custom_all_product_total").text();
							      total = total.replace("$", "");
							      var all_product_total = new_cost + parseFloat(total - new_pro_cost * pro_old_quan);
							      $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
							      $(".all_cart_total").val(all_product_total.toFixed(2));

							      var weights = $(".custom_all_product_weights").text();
							      var finalCartWeight = weights.replace("lbs", "");
							      var all_product_weights = new_weight + parseInt(finalCartWeight - new_pro_weight * pro_old_quan);


							      $(".custom_all_product_weights").html(all_product_weights+" lbs");
							      $(".cart_product_weight").val(all_product_weights+" lbs");

							       var new_quantity_pro = parseInt(quantity - pro_old_quan);
							       var tot_pro_cost = $(".tot_pro_cost_"+new_sku).text();
		                           var finalProCost = tot_pro_cost.replace("$", "");
		                           var pro_tot_price = parseFloat(new_pro_cost * new_quantity_pro);
		                           var final_pro_price = parseFloat(pro_tot_price) + parseFloat(finalProCost);
		                          
		                           $(".tot_pro_cost_"+new_sku).html("$"+final_pro_price.toFixed(2));
		                           $(".product_tot_price_"+new_sku).val(final_pro_price.toFixed(2));

		                           $(".pro_quantity_"+new_sku+ "").attr('data-old-qty', quantity);

								} 
								else if(quantity < pro_old_quan)
								{

								    var new_quantity = pro_old_quan - quantity;

								    var total = $(".custom_all_product_total").text();
								    total = total.replace("$", "");
								    var all_product_total = parseFloat(total - new_pro_cost * new_quantity);
								    $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
								    $(".all_cart_total").val(all_product_total.toFixed(2));

								    var weights = $(".custom_all_product_weights").text();
								    var finalCartWeight = weights.replace("lbs", "");
								    var all_product_weights = parseInt(finalCartWeight - new_pro_weight * new_quantity);

								    $(".custom_all_product_weights").html(all_product_weights+" lbs");
								    $(".cart_product_weight").val(all_product_weights+" lbs");

								    var tot_pro_cost = $(".tot_pro_cost_"+new_sku).text();
                            		var finalProCost = tot_pro_cost.replace("$", "");
                            		var pro_tot_price = parseFloat(new_pro_cost * new_quantity);
                            		var final_pro_price = finalProCost - pro_tot_price;
                          		  

                            		$(".tot_pro_cost_"+new_sku).html("$"+final_pro_price.toFixed(2));
                            		$(".product_tot_price_"+new_sku).val(final_pro_price.toFixed(2));

                            		$(".pro_quantity_"+new_sku+ "").attr('data-old-qty', quantity);


								} 
								else 
								{
								  $(".pro_quantity_"+new_sku+ "").val(pro_old_quan);
								}
								form_submit();
						    } 
						    else 
						    {
					            $(".pro_quantity_"+new_sku+ "").val(pro_old_quan);
				            	alert("Quantity must be within the range of available quantity.");
		      				}
		      			} 
					    else 
					    {
					        alert("Please enter only numeric values greater than zero.");
				            $(".pro_quantity_"+new_sku+ "").val(pro_old_quan);
	      				}
	      			  }		
					});
    form_submit();
    			
          </script> 
            
          <?php
       }
 $x++;   
 } 

} ?> 

        <!-- Code End for save quote data to cart by rs(13-07-2020) -->
<script>
var is_check_stock = "<?php echo $isStockCheckTrue ?>";		 
 if(is_check_stock == 1)
 {
   $('#process_order_btn').hide();
   $('#stock_check_btn').show();
 }

	$('.order_comment').on('blur', function() {
		form_submit();
	});

	$('input[type=radio][name=assemble_cabinets_check]').change(function () {
		form_submit();
	});

function checkbox_val1(obj)
	{
		if ( $(obj).is(':checked') ) {
			$(obj).next(".select_checkbox_val").val(1);
		}
		else {
			$(obj).next(".select_checkbox_val").val(0);
		}	
		form_submit();
	}
	function checkbox_val2(obj)
	{
		if ( $(obj).is(':checked') ) {
			$(obj).next(".select_checkbox_val").val(1);
		}
		else {
			$(obj).next(".select_checkbox_val").val(0);
		}	
		form_submit();
	}

function form_submit(){

                var url = "<?php echo base_url(); ?>admin/insert_catalog_data";
                var data = $("#data_cart_form").serialize();
                console.log(data);
                $.ajax({
                type : 'POST',
                url : url ,
                data: data,        
                success : function(data){
                    if(data == 1)
					 {
					   $('#process_order_btn').hide();
					   $('#stock_check_btn').show();
					 } else {
					   $('#stock_check_btn').hide();
					   $('#process_order_btn').show();
					 }
                    
                }
                });
}


	$(document).ready(function(){
		var pay_type = "<?php echo $_SESSION['authorize_payment_err']['type']?>";
		if(pay_type == "credit_card"){
			
			$('.non_credit_card_div').hide();
			$('.ach_div').hide();
			$('.debit_card_div').hide();
			$('.credit_card_div').show();
		} else if(pay_type == "ach_paym"){
			
			$('.non_credit_card_div').hide();
			$('.credit_card_div').hide();
			$('.debit_card_div').hide();
			$('.ach_div').show();
		} else if(pay_type == "debit_card"){
			
			$('.non_credit_card_div').hide();
			$('.credit_card_div').hide();
			$('.ach_div').hide();
			$('.debit_card_div').show();
		}else {
			$('.non_credit_card_div').hide();
			$('.ach_div').hide();
			$('.debit_card_div').hide();
			
		}
		$(".payment_error_cls").fadeOut(10000);
	});
	
	$('.credit_or_not_credit_card').change(function(){
		
		removeErrors();
		
		
		var selected_value = $("input[name='credit_or_not_credit_card']:checked").val();
		var credit_cd_charges = $(".full_cart_credit_charges").html();
		var ach_charges_amount = $(".ach_charges").html();
		    ach_charges_amount = ach_charges_amount.replace("$", "");
		var debit_card_charges_amount = $(".debit_card_charges").html();
		    debit_card_charges_amount = debit_card_charges_amount.replace("$", "");	
			
		var credit_card_percent_val = $(".credit_card_percent_val_cls").html();
		var credit_card_charges = $(".credit_card_charges").html();
		var garnd_total_cart_cost = $(".full_cart_tot_inc_all").html();
		var finalGrandTotalCartCost1 = garnd_total_cart_cost.replace("$", "");
		var finalGrandTotalCartCost = finalGrandTotalCartCost1.replace(",", "");
		var creditCardCartCost1 = credit_card_charges.replace("$", "");
		var creditCardCartCost = creditCardCartCost1.replace(",", "");
		var credit_card_charges_calcluation1 =  parseFloat(finalGrandTotalCartCost)  - parseFloat(ach_charges_amount) - parseFloat(debit_card_charges_amount);
		var credit_card_charges_calcluation =  credit_card_charges_calcluation1  * parseFloat(credit_cd_charges);
		var deafault_ach_charges = "<?php echo getPaymentCharges('ach_pay_charges'); ?>";
		var deafault_debit_card_charges = "<?php echo getPaymentCharges('debit_card_charges'); ?>";
		
		var payment_credit_card_charges = $(".saving_credit_card_charges").html();
		//alert(payment_credit_card_charges);
		var debit_saving_amount = parseFloat(payment_credit_card_charges) - parseFloat(deafault_debit_card_charges);
		var ach_saving_amount = parseFloat(payment_credit_card_charges) - parseFloat(deafault_ach_charges);
		var cash_saving_amount = parseFloat(payment_credit_card_charges);
		if(selected_value == "not_credit_card_and_ach"){
			var new_credit_card_charges = 0;
			var new_debit_card_charges = 0;
			var new_credit_card_percent_val = 0;
			var new_ach_charges = 0;
			var new_grand_total_cart = parseFloat(finalGrandTotalCartCost) - parseFloat(creditCardCartCost) - parseFloat(ach_charges_amount) - parseFloat(debit_card_charges_amount);

			$('.credit_card_div').hide();
			$('.debit_card_div').hide();
			$('.ach_div').hide();
			$('.non_credit_card_div').show();
			$('.credit_card_div').find('input:text').val('');
			$('.credit_card_div').find('textarea').val('');
			$('.debit_card_div').find('input:text').val('');
			$('.debit_card_div').find('textarea').val('');
			$('.credit_card_div').find('input:checkbox').prop('checked', false);
			$('.ach_div').find('input:text').val('');
			$('.ach_div').find('textarea').val('');
			$('.credit_card_charges_row').hide();
			$('.ach_charges_row').hide();
			$('.debit_card_charges_row').hide();
			
			
			
		} else if(selected_value == "pay_ach") {
			var new_credit_card_charges = 0;
			var new_debit_card_charges = 0;
			var new_ach_charges = parseFloat(deafault_ach_charges);
			var new_credit_card_percent_val = 0;
			var new_grand_total_cart = parseFloat(finalGrandTotalCartCost) - parseFloat(creditCardCartCost) - parseFloat(debit_card_charges_amount) + parseFloat(new_ach_charges);
			
			$('.credit_card_div').hide();
			$('.non_credit_card_div').hide();
			$('.debit_card_div').hide();
			$('.ach_div').show();
			$('.debit_card_div').find('input:text').val('');
			$('.debit_card_div').find('textarea').val('');
			$('.credit_card_div').find('input:text').val('');
			$('.credit_card_div').find('textarea').val('');
			$('.credit_card_div').find('input:checkbox').val('');
			$('.credit_card_charges_row').hide();
			$('.ach_charges_row').show();
			$('.debit_card_charges_row').hide();
			
			
			
		} else if(selected_value == "by_debit_card") {
			var new_credit_card_charges = 0;
			var new_debit_card_charges = parseFloat(deafault_debit_card_charges);
			var new_credit_card_percent_val = 0;
			var new_ach_charges = 0;
			var new_grand_total_cart = parseFloat(finalGrandTotalCartCost) - parseFloat(creditCardCartCost) - parseFloat(ach_charges_amount) +  parseFloat(new_debit_card_charges);
			
			$('.credit_card_div').hide();
			$('.non_credit_card_div').hide();
			$('.ach_div').hide();
			$('.debit_card_div').show();
			$('.credit_card_div').find('input:text').val('');
			$('.credit_card_div').find('textarea').val('');
			$('.credit_card_div').find('input:checkbox').val('');
			$('.credit_card_charges_row').hide();
			$('.ach_charges_row').hide();
			$('.debit_card_charges_row').show();
			
			
			
		} else {
			var new_grand_total_cart = parseFloat(finalGrandTotalCartCost) + parseFloat(credit_card_charges_calcluation) - parseFloat(ach_charges_amount) - parseFloat(debit_card_charges_amount);
			var new_credit_card_charges = credit_card_charges_calcluation;
			var new_credit_card_percent_val = credit_card_percent_val;
			var new_ach_charges = 0;
			var new_debit_card_charges = 0;
			
			$('.non_credit_card_div').hide();
			$('.ach_div').hide();
			$('.debit_card_div').hide();
			$('.credit_card_div').show();
			$('.debit_card_div').find('input:text').val('');
			$('.debit_card_div').find('textarea').val('');
			$('.ach_div').find('input:text').val('');
			$('.ach_div').find('textarea').val('');
			$('.credit_card_charges_row').show();
			$('.ach_charges_row').hide();
			$('.debit_card_charges_row').hide();
			
		}	
		$('.full_cart_tot_inc_all').html('$'+new_grand_total_cart.toFixed(2));
		$('#cart_grand_total').val(new_grand_total_cart.toFixed(2));
		$('.credit_card_charges').html('$'+new_credit_card_charges.toFixed(2));
		$('#credit_card_charges_for_shopping').val(new_credit_card_charges.toFixed(2));
		$('.credit_card_percent_show_cls').html(new_credit_card_percent_val);
		$('.ach_charges').html('$'+new_ach_charges.toFixed(2));
		$('#ach_charges_order').val(new_ach_charges.toFixed(2));
		$('.debit_card_charges').html('$'+new_debit_card_charges.toFixed(2));
		$('#debit_card_charges').val(new_debit_card_charges.toFixed(2));
		$(".cash_saving_amount").html("You save $"+cash_saving_amount.toFixed(2));
		$(".debit_card_saving_amount").html("You save $"+debit_saving_amount.toFixed(2));
		$(".ach_saving_amount").html("You save $"+ach_saving_amount.toFixed(2));
		
    });
	
	$('.shipp_radio_sel').change(function(){
		removeErrors();
		var selected_shipping = $("input[name='self_ship']:checked").val();
		if( selected_shipping == "I will pick up my order"){
			$('.ship_to_div_con').hide();
		} else {
			$('.ship_to_div_con').show();
		}	
	});	
	
	function removeErrors(){
		
		$(".err_bill_to_name").html("");
		 $(".err_bill_to_name").html("");
		 $(".err_bill_to_address").html("");
		 $(".err_bill_to_email").html("");
		 $(".err_bill_to_phone").html("");
		 $(".err_bill_to_city").html("");
		 $(".err_bill_to_county").html("");
		 $(".err_bill_to_state").html("");
		 $(".err_bill_to_zip").html("");
		 $(".err_bill_to_country").html("");
		 
		 $(".err_ship_to_name").html("");
		 $(".err_ship_to_name").html("");
		 $(".err_ship_to_address").html("");
		 $(".err_ship_to_email").html("");
		 $(".err_ship_to_phone").html("");
		 $(".err_ship_to_city").html("");
		 $(".err_ship_to_county").html("");
		 $(".err_ship_to_state").html("");
		 $(".err_ship_to_zip").html("");
		 $(".err_ship_to_country").html("");
		 
		 $(".err_checkout_fname").html("");
		 $(".err_checkout_lname").html("");
		 $(".err_checkout_address").html("");
		 $(".err_checkout_city").html("");
		 $(".err_checkout_state").html("");
		 $(".err_checkout_zipcode").html("");
		 $(".err_card_number").html("");
		 $(".err_expiry_date").html("");
		 $(".err_cvv_number").html("");
		 $(".err_mem_chk_cls").html("");
		 
		 $(".err_debit_checkout_fname").html("");
		 $(".err_debit_checkout_lname").html("");
		 $(".err_debit_checkout_address").html("");
		 $(".err_debit_checkout_city").html("");
		 $(".err_debit_checkout_state").html("");
		 $(".err_debit_checkout_zipcode").html("");
		 $(".err_debit_card_number").html("");
		 $(".err_debit_expiry_date").html("");
		 $(".err_debit_cvv_number").html("");
		 
		 $(".err_ach_checkout_fname").html("");
		 $(".err_ach_checkout_lname").html("");
		 $(".err_ach_checkout_address").html("");
		 $(".err_ach_checkout_city").html("");
		 $(".err_ach_checkout_state").html("");
		 $(".err_ach_checkout_zipcode").html("");
		 $(".err_account_number").html("");
		 $(".err_route_number").html("");
		
	}
	
	$(document).on('change', 'select#bill_to_state', function() {
		var state = $(this).children("option:selected").val();
		var url = "<?php echo base_url(); ?>admin/getUserCountiesCartPage";
		var type = "bill_to";
		$.ajax(
		{
			url: url,
			data :{state:state,type:type},
			method : "POST",
			success: function(result)
			{	
					$('.county_field_bill_to').html(result);
			}
		});
	});
	
	$(document).on('change', 'select#ship_state', function() {
		var state = $(this).children("option:selected").val();
		if(is_user_taxable != 1){
			if(state != "Florida"){
				var data =7;
				var selected_value = $("input[name='credit_or_not_credit_card']:checked").val();
				var county = $(this).children("option:selected").val();
			
				var credit_charges = $(".full_cart_credit_charges").html();
				var total_cart_cost = $(".full_cart_total_amount").html();
				var total_ship_cost = $(".shipping_quote_charges").html();
				var all_cart_total = $(".all_cart_total_only").html();
				var deafault_ach_charge = "<?php echo getPaymentCharges('ach_pay_charges'); ?>";
				var deafault_debit_card_charges_charge = "<?php echo getPaymentCharges('debit_card_charges'); ?>";
				var fuel_charges_for_cart = $(".fuel_charges_for_cart").html();
				var all_cart_total_only = parseFloat(all_cart_total) + parseFloat(fuel_charges_for_cart);

				var tax_amount = parseFloat(all_cart_total_only * data/100);
				var ful_cart_total_without_tax = parseFloat(total_cart_cost) + parseFloat(tax_amount);
				var total_for_credit_charges = parseFloat(ful_cart_total_without_tax) + parseFloat(total_ship_cost);
				
				var saving_credit_charges = parseFloat(total_for_credit_charges)  * parseFloat(credit_charges);
										
				var debit_saving_amount = parseFloat(saving_credit_charges) - parseFloat(deafault_debit_card_charges_charge);
				var ach_saving_amount = parseFloat(saving_credit_charges) - parseFloat(deafault_ach_charge);
				var cash_saving_amount = saving_credit_charges;
				
				if(selected_value == "by_credit_card"){
					var total_credit_charges = parseFloat(total_for_credit_charges)  * parseFloat(credit_charges);
					var total_ach_charges = 0;
					var total_debit_card_charges =0;
				} else if(selected_value == "by_debit_card"){
					var total_debit_card_charges = parseFloat(deafault_debit_card_charges_charge);
					var total_ach_charges = 0;
					var total_credit_charges = 0;
					
					
				} else if(selected_value == "pay_ach"){
					var total_credit_charges = 0;
					var total_debit_card_charges =0;
					var total_ach_charges = parseFloat(deafault_ach_charge);
					
					
				}else {	
					var total_credit_charges = 0;
					var total_ach_charges = 0;
					var total_debit_card_charges =0;
					
					
				}
				var full_cart_total = parseFloat(total_cart_cost) + parseFloat(tax_amount) + parseFloat(total_credit_charges) +parseFloat(total_ship_cost) + parseFloat(total_ach_charges) + parseFloat(total_debit_card_charges) + parseFloat(fuel_charges_for_cart);
				
				//console.log(full_cart_total);
				$('.full_cart_tax').html('$'+tax_amount.toFixed(2));
				$('.full_cart_tot_inc_all').html('$'+full_cart_total.toFixed(2));
				$('#cart_grand_total').val(full_cart_total.toFixed(2));
				$('#new_sales_tax').val(data);
				$('.tax_percent').html("("+data+"%)");
				$('.credit_card_charges').html('$'+total_credit_charges.toFixed(2));
				$('#credit_card_charges_for_shopping').val(total_credit_charges.toFixed(2));
				$('.ach_charges').html('$'+total_ach_charges.toFixed(2));
				$('#ach_charges_order').val(total_ach_charges.toFixed(2));
				$('.debit_card_charges').html('$'+total_debit_card_charges.toFixed(2));
				$('#debit_card_charges').val(total_debit_card_charges.toFixed(2));
				$(".saving_credit_card_charges").html(parseFloat(saving_credit_charges).toFixed(2));
				$(".debit_card_saving_amount").html("You save $"+debit_saving_amount.toFixed(2));
				$(".ach_saving_amount").html("You save $"+ach_saving_amount.toFixed(2));
				$(".cash_saving_amount").html("You save $"+cash_saving_amount.toFixed(2));
			}
		}
		var url = "<?php echo base_url(); ?>admin/getUserCountiesCartPage";
		var type = "ship_to";
		$.ajax(
		{
			url: url,
			data :{state:state,type:type},
			method : "POST",
			success: function(result)
			{	
					$('.county_field').html(result);
			}
		});
	});


</script>
<?php
session()->remove('authorize_payment_err.type');
?>
  </body>
</html>