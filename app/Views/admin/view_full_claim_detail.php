<style>
.custom_image_pop {
    cursor: pointer;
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
<?php
$db = \Config\Database::connect();
$order_id =$full_claim_detail['0']->claims_order_id;
$builder = $db->table('my_orders');
$builder->select('job_name');
$builder->where('id', $order_id);
$query = $builder->get()->getRow();
if ($query) {
    $term_data = $query->job_name;
    $sort_job_name = json_decode($term_data);
    $job_name = $sort_job_name[0];
} else {
	$job_name ='';
}	

?>
<h2>View Claims Details</h2>
<div class="row"> 
	<div class="col-lg-12" style="margin-bottom:10px;">
		<label><b>Product :</b> <a href="<?php echo base_url(); ?>admin/main_admin_view_full_order_details/<?php echo  $full_claim_detail['0']->claims_order_id; ?>" target="_blank">view Invoice</a></label>
		<div class="job_name_cls" style="padding:0 0 3px;">
			<b>Job Name</b> - <?php  echo $job_name; ?>
		</div>
		<table class="table table-bordered custom_cart_cls">
			<thead>
				<tr>
					<th>Room</th>
					<th>Double Check Work</th>	
					<th>Cabinet Section</th>
					<th>Cabinet Name</th>
					<th>Cabinet Description</th>
					<!-- <th>Cabinets Color</th>
					<th>SKU</th> -->
					<th>Weight</th>
					<th>Price</th>
					<th>Image</th>
				</tr>
			</thead>
			<tbody>
				<?php
					
					foreach(json_decode($full_claim_detail['0']->claims_product_val) as $val)
					{
						$all_val = $val;
						$cab_name = "SELECT * from cabinets_name where id = '".$all_val->cabinets_id."'";
						$cab_name_query = $db->query($cab_name);
						$cab_results = $cab_name_query->getResultArray();
                  $all_val->product_description = str_replace("%39%","'",$all_val->product_description);
                  $all_val->product_description = str_replace('%34%','"',$all_val->product_description);
						?>
							<tr>
								<td><?php echo $all_val->room; ?></td>	
								<td><label class='container_chk_lbl'><input type='checkbox' <?php echo  ($all_val->checkbox_val1 == 1) ? "checked" : "";?> disabled><span class='checkmark' ></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($all_val->checkbox_val2 == 1) ? "checked" : "";?> disabled><span class='checkmark'></span></td>		
								<td><?php echo $cab_results['0']['cabinets_name']; ?></td>
								<!-- <td><?php //echo $all_val->product_name; ?></td>	
								<td><?php //echo $all_val->product_color; ?></td> -->	
								<td><?php echo $all_val->sku; ?></td>
								<td><?php echo $all_val->product_description; ?></td>
								<td><?php echo $all_val->weight." lbs"; ?></td>
								<td><?php echo "$".$all_val->cost; ?></td>
								<td><?php
										$img_arr = explode(",",$all_val->image);
										foreach($img_arr as $img_arr1)
										{
											$filename = '../../assets/claims_img/'.$img_arr1.'';
											?>
											<img style="width:70px;height:70px;margin:15px;float:left;" class="custom_image_pop" style="" src="<?php echo $filename; ?>" alt="photo1" />
											<?php	
										}
									?>
								</td>
							</tr>
						<?php
					}
				?>
			</tbody>
		</table>
	</div> 
	<?php /* ?><div class="col-lg-12" style="margin-bottom:10px;">
		<label><b>Image :</b></label>
		<div>
			<?php
				$img = json_decode($full_claim_detail['0']->claims_order_image);
				foreach($img as $img_name)
				{
					?>
					<img style="width:150px;height:150px;margin:15px;float:left;" style="" src="<?php echo base_url(); ?>/assets/claims_img/<?php echo $img_name; ?>" alt="photo1" />
					<?php
				}	
			?>
		</div>
	</div><?php */ ?>
	<div class="col-lg-12" style="margin-bottom:10px;">
		<label><b>Message :</b></label>
			<?php
				echo $full_claim_detail['0']->claims_order_message;
			?>
	</div>	
	<div class="col-lg-12" style="margin-bottom:10px;">
		<label><b>Order Id :</b></label>
			<?php
				echo $full_claim_detail['0']->claims_order_id;
			?>
	</div>
	<?php
		 $orderStatus ="";
		 $orderType ="";
		 $where	= array('orders_id' => $full_claim_detail['0']->claims_order_id);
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
			 $orderType = "STOCK CHECK REQUEST #:";
		 }
		 if(!empty($orderIDShippingQuote) && $orderIDShippingQuote > 0){
			 $orderStatus = $orderIDShippingQuote;
			 $orderType = "SHIPPING QUOTE #:";
		 }
		 if(!empty($orderIDQuote) && $orderIDQuote > 0){
			 $orderStatus = $orderIDQuote;
			 $orderType = "QUOTE #:";
		 } 
		if(!empty($orderStatus) && !empty($orderType)){
	?>
	<div class="col-lg-12" style="margin-bottom:10px;">
		<label><b><?php echo $orderType; ?></b></label>
			<?php
				echo $orderStatus;
			?>
	</div>
	<?php } ?>
	<div class="col-lg-12" style="margin-bottom:10px;">
		<label><b>User Name :</b></label>
			<?php
				$user_name = "SELECT * from user_register where id = '".$full_claim_detail['0']->claims_order_user_id."'";
				$user_name_query = $db->query($user_name);
				$user_results = $user_name_query->getResultArray();
				echo $user_results['0']['username']; 
			?>
	</div>
	<div class="col-lg-12" style="margin-bottom:10px;">
		<label><b>Representative Name :</b></label>
		<?php echo getParentDetail($full_claim_detail[0]->claims_order_user_id);?>
	</div>
</div>

<div class="modal fade" id="image_admin_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog" data-dismiss="modal">
    <div class="modal-content"  >              
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <img src="" class="image_admin_preview" style="width: 100%;" >
      </div> 
    </div>
  </div>
</div>