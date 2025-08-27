<style>
.custom_hover_class{cursor:pointer;}
.custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
.main-header .logo{width: 192px;}
.main-sidebar, .left-side{width: 192px;}
.content-wrapper, .right-side, .main-footer{margin-left: 192px;}
.main-header>.navbar{margin-left: 192px;}
.custom_order_bill_form_cls{height: 182px;overflow-y: scroll;}
.box{ margin-bottom: 6px !important;}
.custom_order_product_description_cls{height: 218px;overflow-y: scroll;}
.custom_category_product_cls .col-md-8{padding: 10px;height: 132px;overflow-y: scroll;border-left: 1px solid #d2d6de;}
.custom_category_product_cls{border-bottom: 1px solid #d2d6de;float: left;width: 100%;}
.custom_cart_cls{margin-bottom:0px;}
.custom_cart_main_cls{height:174px;margin-bottom:0px !important;}
.custom_cart_footer{float: left;width: 100%;padding:5px;}
.custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
.custom_category_product_cls .col-md-4 h3{font-size: 18px;font-weight: 600;}
.set_checkbox{display: flex;width: 100%;}
/*.checkbox_input{
    margin: 1px !important;
    width: 20px;
    height: 21px;
    z-index: 9999;
    position: relative;
}
.checkbox_border{
	margin-right: 2px !important;
    border: 2px solid green;
    height: 24px;
    z-index: 999;
    background: green;
}

.checkbox_border1{
    border: 2px solid yellow;
    height: 24px;
    z-index: 999;
    background: yellow;
}*/

</style>
<div class="content-wrapper" style="min-height: 948px;">
	<!-- Main content -->
	<section class="content">
	   <div class="row">
		  <form action="<?php echo base_url(); ?>admin/insert_order_val" method="post">
		  <!-- left column -->
		  <div class="col-md-12">
			<div class="box box-primary" style="float:left;padding: 8px 0 8px 0;">
				<div class="col-md-1"><img data-attr="Charleston Saddle" src="<?php echo site_url(); ?>assets/product_img/0.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Charleston Linen" src="<?php echo site_url(); ?>assets/product_img/CL-Charleston-Linen.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Shaker Antique White" src="<?php echo site_url(); ?>assets/product_img/SA-Shaker-Antique-White.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Shaker Expresso" src="<?php echo site_url(); ?>assets/product_img/SE-Shaker-Espresso.png" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Shaker Grey" src="<?php echo site_url(); ?>assets/product_img/SG-Shaker-Grey.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Sonoma Mocha" src="<?php echo site_url(); ?>assets/product_img/SM-Sonoma-Mocha.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Sonoma White" src="<?php echo site_url(); ?>assets/product_img/SMW-Sonoma-White-1.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Sonoma Spice" src="<?php echo site_url(); ?>assets/product_img/SS-Sonoma-Spice-150x300 (3).jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Shaker White" src="<?php echo site_url(); ?>assets/product_img/SW-Shaker-White.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="Tahoe White" src="<?php echo site_url(); ?>assets/product_img/TW-Tahoe-White.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="York Chocolate" src="<?php echo site_url(); ?>assets/product_img/YC-York-Chocolate-1.jpg" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
				<div class="col-md-1"><img data-attr="York White" src="<?php echo site_url(); ?>assets/product_img/YW-York-White-1.png" class="custom_product_img_cls" style="height:100px;width:auto;"></div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="box box-primary" style="float:left;padding: 8px 0 8px 0;">		
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="box-header">
					  <h3 class="box-title">Bill To :</h3>
					</div>
					<div class="form-group">
					  Name : <input type="text" class="form-control bill_to_name" name="bill_to_name" value="">
					  <div class="err_bill_to_name"></div>
					</div>
					<div class="form-group">
					  Address : <textarea class="form-control bill_to_address" rows="2" placeholder="Enter ..." name="bill_to_address"></textarea>
					  <div class="err_bill_to_address"></div>
					</div>
					<div class="form-group">
					  Email : <input type="text" class="form-control bill_to_email" name="bill_to_email" value="">
					  <div class="err_bill_to_email"></div>
					</div>
					<div class="form-group">
					  Phone : <input type="text" class="form-control bill_to_phone" name="bill_to_phone" value="">
					  <div class="err_bill_to_phone"></div>
					</div>
				</div>
				<div class="col-md-4 custom_order_bill_form_cls">
					<?php
						$q1="SELECT * from user_register where id=".$_SESSION['logged_in']['userid'];
						$query1 =$this->db->query($q1);
						$results = $query1->result_array();
					?>
					<div class="box-header">
					  <h3 class="box-title">Ship To :</h3>
					</div>
					<div class="form-group">
					  Name : <input type="text" class="form-control ship_to_name" name="ship_to_name" value="<?php echo $results['0']['first_name']; ?>">
					  <div class="err_ship_to_name"></div>
					</div>
					<div class="form-group">
					  Address : <textarea class="form-control ship_to_address" rows="2" placeholder="Enter ..." name="ship_to_address"><?php echo $results['0']['address']; ?></textarea>
					  <div class="err_ship_to_address"></div>
					</div>
					<div class="form-group">
					  Email : <input type="text" class="form-control ship_to_email" name="ship_to_email" value="<?php echo $results['0']['email']; ?>">
					  <div class="err_ship_to_email"></div>
					</div>
					<div class="form-group">
					  Phone : <input type="text" class="form-control ship_to_phone" name="ship_to_phone" value="<?php echo $results['0']['cell_phone']; ?>">
					  <div class="err_ship_to_phone"></div>
					</div>
				</div>
				<div class="col-md-4" style="padding-top: 5px;">
					<!--<div class="box-header">
					  <h3 class="box-title"> </h3>
					</div>-->
					<div class="form-group ">
					  Purchase Order Name : <input type="text" class="form-control purchase_order_name" name="purchase_order_name" value="">
					  <div class="err_purchase_order_name"></div>
					</div>
					<div class="form-group ">
					  Invoice Number : <input type="text" class="form-control invoice_number" name="invoice_number" value="">
					  <div class="err_invoice_number"></div>
					</div>
				</div>
			</div>
		</div>	
		<div class="col-md-12">
			<div class="col-md-4" style="padding-left: 0;">
				<div class="box box-primary custom_order_product_description_cls" style="float:left;padding: 20px 0;">
					<div class="col-md-12" style="margin-bottom:20px;">
						<div class="col-md-6" style="padding: 0;">
							<h4 style="text-align:center" class="custom_img_name_cls">Shaker Antique White</h4>
							<img src="<?php echo site_url(); ?>assets/product_img/SMW-Sonoma-White-1.jpg" class="custom_img_url_cls custom_img_size_cls">
							
							<input type="hidden" name="product_img_src" class="product_img_src" value="<?php echo site_url(); ?>assets/product_img/SMW-Sonoma-White-1.jpg">
							<input type="hidden" name="product_img_name" class="product_img_name" value="Shaker Antique White">
						</div>
						<div class="col-md-6" style="padding-right: 0;">
							<div class="box-header">
							  <h3 class="box-title">Inventory Form</h3>
							</div>
							  <div class="box-body">
								<div class="form-group">
								  <label for="exampleInputEmail1">Inventory</label>
								  <input type="text" class="form-control inventory_val" name="inventory_val" placeholder="">
								  <div class="err_inventory_val"></div>
								</div>
							  </div><!-- /.box-body -->
							
						</div>
					</div>
					<div class="col-md-12">
						<div class="col-md-6" style="padding: 0;">
							<img class="custom_hover_class custom_img_size_cls" src="<?php echo site_url(); ?>assets/product_img/image.png">
						</div>
						<div class="col-md-6" style="padding-right: 0;">
							<div class="box-header">
							  <h3 class="box-title">Product Details</h3>
							</div>
							<div class="item" style="padding: 10px;">
								  <a href="#" class="name">
										Shaker Antique White
								  </a>
								  <br/>
								  There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour
						   </div>
						   <input type="hidden" name="product_description_val" value="There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour">
						</div>
					</div>
				</div>	
			</diV>
			<div class="col-md-4" style="padding-left: 0;"> 
				<div class="box box-primary custom_order_product_description_cls" style="float:left;">
					<div class="col-md-12" style="padding: 0;">
						<?php
							$q1="SELECT * from cabinets_name";
							$query1 =$this->db->query($q1);
							$results = $query1->result_array();
							foreach($results as $results2)
							{
						?>
						<div class="custom_category_product_cls">
							<div class="col-md-4" style="padding: 0 5px;">
								<h3><?php echo $results2['cabinets_name']; ?></h3>
							</div>
							<div class="col-md-8">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>SKU</th>
											<th>Weight</th>
											<th>Cost</th>
											<th></th>
											<th></th>
										</tr>
									</thead>
									<tbody>
										<?php
											$q1="SELECT * from cabinets_product where cabinets_name=".$results2['id'];
											$query1 =$this->db->query($q1);
											$results = $query1->result_array();
											foreach($results as $results1)
											{
										?>
										<tr>
											<td class="custom_cabinets_select_cls" style="cursor: pointer;" data-sku="<?php echo $results1['sku']; ?>" data-weight="<?php echo $results1['weight']; ?>" data-cost="<?php echo $results1['cost']; ?>" data-cabinet="<?php echo $results1['cabinets_name']; ?>"><?php echo $results1['sku']; ?></td>
											<td><?php echo $results1['weight']; ?></td>
											<td><?php echo $results1['cost']; ?></td>
<style type="text/css">
	.container_chk_lbl {
display: block;
position: relative;
padding-left: 35px;
margin-bottom: 12px;
cursor: pointer;
font-size: 22px;
-webkit-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
user-select: none;
}


.container_chk_lbl input {
position: absolute;
opacity: 0;
cursor: pointer;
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
cursor: pointer;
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
cursor: pointer;
font-size: 22px;
-webkit-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
user-select: none;
}
.container_chk_lbl_01 input {
position: absolute;
opacity: 0;
cursor: pointer;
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
</style>
											<td> 
												<label class="container_chk_lbl">
												<input type="checkbox">
												<span class="checkmark"></span>
												</label>
											</td>
											<td>
												<label class="container_chk_lbl_01">
												<input type="checkbox">
												<span class="checkmark"></span>
												</label>
											</td>
											<!-- <td class="set_checkbox"> <span class="checkbox_border"><input class="checkbox_input" type="checkbox" name="cabinets_select_box"></span><span class="checkbox_border1"><input class="checkbox_input" type="checkbox" name="cabinets_select_box"></span></td> -->


												

										</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
						<?php } ?>
					</div>	
				</div>
			</div>
			<div class="col-md-4" style="padding-right:0px;padding-left:0px;">
				<div class="box box-primary custom_order_product_description_cls custom_cart_main_cls" style="float:left;">
					<table class="table table-bordered custom_cart_cls">
						<thead>
							<tr>
								<th>Product Label</th>
								<th>Sku</th>
								<th>Weight</th>
								<th>Price</th>
								<th>Delete</th>
							</tr>
						</thead>
						<tbody class="custom_display_select_val">
							<tr>
								<th><input type="text" name="roomlabel" id="roomlabel" style="width: 84px;"></th>
								<th></th>
								<th></th>
								<th></th>
								<th></th>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<th></th>
								<th></th>
								<th>600 LBL</th>
								<th class="custom_all_product_total">0</th>
								<th></th>
							</tr>
						</tfoot>
					</table>
					<div class="err_cart_value_select"></div>
					<input type="hidden" name="cart_product_weight" class="cart_product_weight" value="600 LBL" >
					<input type="hidden" name="all_cart_total" class="all_cart_total" value="" >
				</div>
				<div class="box-footer clearfix custom_cart_footer">
                  <button class="btn btn-default" id="print_btn" onclick="checkvalidation(event)" name="print_btn">Print</button>
				  <button class="btn btn-default" id="save_quote_btn" onclick="checkvalidation(event)" name="save_quote_btn">Save Quote</button>
				  <button class="btn btn-default" id="process_order_btn" onclick="checkvalidation(event)" name="process_order_btn">Process Order</button>
                </div>
			</diV>
		</div>
		</form>
	   </div>   <!-- /.row -->
	</section><!-- /.content -->
</div>