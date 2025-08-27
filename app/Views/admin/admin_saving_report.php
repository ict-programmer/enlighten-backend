<style>
	.error, .asterisk{color:red;}
	.container form {
	max-width: 100% !important;
	}
	select, .datepicker {
	padding: 7px;
	background-color: #fff;
	border: 1px solid #ccc;
	border-radius: 5px;
	width: 100%;
	}
	.btns_custom_cls {
	margin-bottom: 15px;
	float: left;
	margin-right: 15px;
	}
	.col-md-12, .col-md-3{
	padding-left:0px !important;
	}
	.col-md-12{
	margin:10px 0px !important;
	}
</style>
<?php 
$validation = \Config\Services::validation();

?>
<div class= "col-md-12">
<b>From:- </b> <?php echo $selected_range['from']; ?> <b>To:- </b> <?php echo $selected_range['to']; ?>
</div>
<div class= "col-md-12">
	<form method="post" action="" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
		<div class= "col-md-3">
			<div class ="form-group">
				<label>Select Representative<span class="asterisk"></span></label><br/>
				<select id="all_reps" class="all_reps comm_cls_ex" name = "all_reps">
					<option value="all">--Select Representative--</option>
					<?php foreach($representatives as $key => $value){ ?>
						<option value="<?php echo $value->id; ?>"<?php echo set_select('all_reps',  $value->id); ?>><?php echo $value->username; ?></option>
					<?php } ?>
				</select>
				<div class ="error">
				<?php if ($validation->hasError('all_reps')): ?>
						<?= $validation->getError('all_reps'); ?>
				<?php endif; ?>
				</div>
			</div>
		</div>
		<div class= "col-md-3">
			<div class ="form-group">
				<label>Select Date<span class="asterisk"></span></label><br/>
				<select id="sel_date" class="sel_date comm_cls_ex" name = "sel_date">
					<option value="last_week" <?php echo set_select('sel_date',  'last_week'); ?>>Last week</option>
					<option value="this_week" <?php echo set_select('sel_date',  'this_week'); ?>>This Week</option>
					<option value="last_month" <?php echo set_select('sel_date',  'last_month'); ?>>Last Month</option>
					<option value="this_month" <?php echo set_select('sel_date',  'this_month'); ?>>This month</option>
					<option value="all" <?php echo set_select('sel_date',  'all'); ?>>All Time</option>
					<option value="select_range" <?php echo set_select('sel_date',  'select_range'); ?>>Custom Range</option>
				</select>
				<div class ="error">
				<?php if ($validation->hasError('sel_date')): ?>
						<?= $validation->getError('sel_date'); ?>
				<?php endif; ?>
				</div>
			</div>
		</div>
		<div class= "sel_date_ranges_cls" >
			<div class= "col-md-3">
				<div class ="form-group from_date_cls">
					<label>From Date<span class="asterisk"> *</span></label><br/>
					<input type="text" class="datepicker" id="datepicker" name="from_date" value="<?php echo set_value('from_date');?>" autocomplete="off">
					<div class ="error">
					<?php if ($validation->hasError('from_date')): ?>
						<?= $validation->getError('from_date'); ?>
					<?php endif; ?>
					</div>
				</div>
			</div>
			<div class= "col-md-3">
				<div class ="form-group to_date_cls">
					<label>To Date<span class="asterisk"> *</span></label><br/>
					<input type="text" name="to_date" class="datepicker" value="<?php echo set_value('to_date');?>" autocomplete="off">
					<div class ="error">
					<?php if ($validation->hasError('to_date')): ?>
						<?= $validation->getError('to_date'); ?>
					<?php endif; ?>
					
					</div>
				</div>
				<div class ="form-group to_date_cls">
					<input type="hidden" name="hidden_date_field" class="hidden_date_field" value="" autocomplete="off">
					<div class ="error">
					<?php if ($validation->hasError('hidden_date_field')): ?>
						<?php echo "To Date must be greater than From Date."; ?>
					<?php endif; ?>
					
					</div>
				</div>
			</div>
		</div>
		<?php
			$is_filter ="";
			if($show_total_rep == "Yes") {
				$is_filter = "yes";
				} else {
				$is_filter = "";
			}
		?>
		<input type = "hidden" value = '<?php echo $is_filter;?>' id = "is_filter" name = 'is_filter'>
		<div class="col-md-12">
			<div class ="form-group btns_custom_cls">
				<input name="btn_search" id="btn_search" type="submit" class="btn btn-info" value="Search"  >
			</div>
			<div class ="form-group btns_custom_cls">
				<a href="<?php echo base_url();?>admin/redirect_to_savin_report" class="btn btn-info but_export">Reset</a>
			</div>
			<div class ="form-group btns_custom_cls" style ="float:right; margin-right: -29px;">
				<input name="btn_export" id="btn_export" type="submit" class="btn btn-info" value="Export List" >
			</div>
		</div>
	</form>
</div>

<div class="table-responsive">
	<table id="example1" class="table table-striped table-bordered" cellspacing="0" width="100%" >
		<thead>
			<tr>
				<th>Invoice Number</th>
				<th>Order Date</th>
				<th>Sale</th>
				<th>Commission</th>
				<th>Sales Tax</th>
				<th>Shipping Charges</th>
				<th>Assembly Charges</th>
				<th>Fuel Charges</th>
				<th>Credit/Debit/ACH Charges</th>
				<th>Net Sale</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$newArr = $orders;
				//pr($newArr);
				$parent_comm = 0;				
				$rep_comm = 0;				
				$total_comm = 0;				
				$total_orders_sale = 0;
				$total_orders_comm = 0;
				$total_orders_sales_tax = 0;
				$total_orders_shipping_cost = 0;
				$total_orders_payment_process_charges = 0;
				$total_orders_saving_amount = 0;
				$total_orders_assembly_charges = 0;
				$total_orders_fuel_charges = 0;
				$new_array = array();
                $new_array2 = array();
                $new_array3 = array();
                $new_array4 = array();
				if(!empty($newArr)){
					foreach($newArr as $key => $comm_data)
					{
						$room_data = json_decode($comm_data['room_data']);
						$replaceString = array('"',']','[');
						$orderRes = getOrderDetail($comm_data['id']);
						$parent_id = getUserDetail($comm_data['user_id']);
						$representative_id = getUserDetail($parent_id[0]->parent_id);
						if($parent_id[0]->parent_id != 4 && $parent_id[0]->user_type != "admin")
						{
							$parent_name = getUserDetail($parent_id[0]->parent_id);
							} else {
							$parent_name ="";
						}
						$representative_id = getUserDetail($parent_id[0]->parent_id);
						if($representative_id[0]->parent_id != 4 && $representative_id[0]->user_type != "admin")
						{
							$representative_name = getUserDetail($representative_id[0]->parent_id);
							} else {
							$representative_name ="";
						}
						$bill_name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);
						$prop_name_full =  getUserDetail($comm_data['user_id']);
						$prop_name = $prop_name_full[0]->first_name." ".$prop_name_full[0]->last_name;
						$sales_tax = $comm_data['tax'];
						$shipping_charges = is_numeric($comm_data['shipping_cost']) ? $comm_data['shipping_cost'] : 0;
						$fuel_charges = !empty($comm_data['fuel_charges']) ? $comm_data['fuel_charges'] : 0;
						
						$payment_process_charges =0;
						if($comm_data['credit_card_charges'] > 0 ){
							$payment_process_charges = $comm_data['credit_card_charges'];
						} else if($comm_data['debit_card_charges'] > 0 ){
							$payment_process_charges = $comm_data['debit_card_charges'];
						} else if($comm_data['ach_charges'] > 0 ){
							$payment_process_charges = $comm_data['ach_charges'];
						} else {
							$payment_process_charges = 0;
						}							
						$county =  str_replace($replaceString,"",$orderRes[0]['ship_to_county']);
						?>
						<tr>
						<td><a href ="<?php echo base_url().'admin/main_admin_view_full_order_details/'.$comm_data['id']; ?>"><?php echo $comm_data['id']; ?></a></td>
						<td><?php echo formatted_date($comm_data['created_at']); ?></td>
						<!--<td><?php //echo $bill_name; ?></td>
						<td><?php //echo $prop_name; ?></td>-->
						<td><?php echo '$'.number_format($comm_data['order_amount'],2); ?></td>
						<?php
						$color_count = count($comm_data['newAllProd']);
						$total_orders_assembly_cost = 0;
						foreach($comm_data['newAllProd'] as $color_name => $all_color_data){
							$all_color_data['user_door_price'] = $all_color_data['user_door_price'];
							$all_color_data['parent_door_price'] = $all_color_data['parent_door_price'];
							$all_color_data['representative_door_price'] = $all_color_data['representative_door_price'];
							if(!empty($parent_name[0]) && !empty($representative_name[0]))
							{
								if($color_count > 1){
								 $parent_comm += $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								 $rep_comm += $all_color_data['parent_door_price'] - $all_color_data['representative_door_price'];
								} else {
								 $parent_comm = $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								 $rep_comm = $all_color_data['parent_door_price'] - $all_color_data['representative_door_price'];
								}	
							} else if(!empty($parent_name[0]) && empty($representative_name[0])){
								if($color_count > 1){
								 $parent_comm += $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								 $rep_comm += 0;
								} else {
								 $parent_comm = $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								 $rep_comm = 0;
								}
							} else {
								$parent_comm = 0;
								$rep_comm = 0;
							}	
							$total_comm = $parent_comm + $rep_comm;

						}
						$total_orders_assembly_cost = $comm_data['assemble_cabinetry_charged'];
						$saving_amount = $comm_data['order_amount'] - $total_comm - $sales_tax - $shipping_charges - $payment_process_charges - $total_orders_assembly_cost - $fuel_charges;;
						?>
						<td><?php echo '$'.number_format($total_comm,2); ?></td>
						
						<td><?php echo '$'.number_format($sales_tax,2)." (".$county .")"; ?></td>
						<td><?php echo '$'.number_format($shipping_charges,2); ?></td>
						<td>
						<?php if($total_orders_assembly_cost > 0) { 
								echo "$". number_format($total_orders_assembly_cost,2);
							} else {
								echo "$0";
							}  
						?>
						</td>
						<td><?php echo '$'.number_format($fuel_charges,2); ?></td>
						<td><?php echo '$'.number_format($payment_process_charges,2); ?></td>
						<!--<td><?php //echo '$'.number_format($comm_data['debit_card_charges'],2); ?></td>
						<td><?php //echo '$'.number_format($comm_data['ach_charges'],2); ?></td>-->
						<td><?php echo '$'.number_format($saving_amount,2); ?></td>
						</tr>
					<?php
									
						$total_orders_sale = $total_orders_sale + $comm_data['order_amount'];
						$total_orders_comm = $total_orders_comm + $total_comm;
						$total_orders_sales_tax = $total_orders_sales_tax + $sales_tax;
						$total_orders_shipping_cost = $total_orders_shipping_cost + $shipping_charges;
						$total_orders_payment_process_charges = $total_orders_payment_process_charges + $payment_process_charges;
						$total_orders_saving_amount = $total_orders_saving_amount + $saving_amount;
						$total_orders_assembly_charges = $total_orders_assembly_charges + $total_orders_assembly_cost;
						$total_orders_fuel_charges = $total_orders_fuel_charges + $fuel_charges;
						
						if(in_array($county,$new_array))
						{
							$new_array2[$county] += $sales_tax ;
						}
						else
						{
							$new_array2[$county] = $sales_tax;
							$new_array[] = $county;
						}
						
						}
						$new_array3 = array_combine($new_array,$new_array2);
					}
					?>		
		</tbody>
		<tfoot>
			<tr>
				<th colspan=2 ></th>
				<th>Total Sale</th>
				<th>Total Commission</th>
				<th>Total Sales Tax</th>
				<th>Total Shipping Charges</th>
				<th>Total Assembly Charges</th>
				<th>Total Fuel Charges</th>
				<th>Total Credit/Debit/ACH Charges</th>
				<th>Total Net Sale</th>
			</tr>
			<tr>	
				<td colspan=2 align ="right"></td>
				<td><?php echo '$'.number_format($total_orders_sale,2); ?></td>
				<td><?php echo '$'.number_format($total_orders_comm,2); ?></td>
				<td><?php echo '$'.number_format($total_orders_sales_tax,2); ?></td>
				<td><?php echo '$'.number_format($total_orders_shipping_cost,2); ?></td>
				<td><?php echo '$'.number_format($total_orders_assembly_charges,2); ?></td>
				<td><?php echo '$'.number_format($total_orders_fuel_charges,2); ?></td>
				<td><?php echo '$'.number_format($total_orders_payment_process_charges,2); ?></td>
				<!--<td><?php //echo '$'.number_format($total_orders_debit_card_charges,2); ?></td>
				<td><?php //echo '$'.number_format($total_orders_ach_charges,2); ?></td> -->
				<td><?php echo '$'.number_format($total_orders_saving_amount,2); ?></td>
			</tr>
			<tr><td colspan=4></td>
				<td colspan=4><?php foreach ($new_array3 as $key1 => $value1) {
					$new_array4[] = '<b>'.$key1.'</b> => $'.number_format($value1,2);
					
				}	
				print_r(implode(', ',$new_array4));
			?></td>
			</tr>
		</tfoot>
	</table>
</div>

<script>
$(document).ready(function () {
		var frm_type = "<?php echo $sub_frm  ?>";
		var today = new Date();
		today.setDate(today.getDate());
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
		var date_type_val = $("select.sel_date").children("option:selected").val();
		if(frm_type != "search" && frm_type != "export" && date_type_val != "select_range"){
			$(".sel_date_ranges_cls").hide();
		}
	});
	$("select.sel_date").change(function(){
		var selectedCatalogue = $(this).children("option:selected").val();
		if(selectedCatalogue == "select_range"){
			$(".sel_date_ranges_cls").show();
			} else {
			$(".sel_date_ranges_cls").hide();
		}
	});
	$(".comm_cls_ex").on('change', function(e){
		e.preventDefault();
		$.ajax({
			type : 'POST',
			url : '<?php echo base_url() .'admin/export_sess_unset'?>' ,
			success : function(data){
			}
		});
	});
</script>
