<style>
div#example1_length {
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
.but_print, .but_export{
	background-color: #2aabd2;
	color:white;
}
#example11{
	overflow-x:auto; 
	overflow-y:auto; 
	max-height:1000px;
	width:100%; 
	display:block;
}
.table-custom-cls th{
    position: sticky;
    top: 0;
    background-color: #DDD;
}
.table-bordered>tbody>tr>td, .table-bordered>thead>tr>th{
	border:1px solid #ccc !important;
}
table.dataTable thead .sorting { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_both.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_asc { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_asc.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_desc { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_desc.png"; ?>') no-repeat center right !important; }

table.dataTable thead .sorting_asc_disabled { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_asc_disabled.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_desc_disabled { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_desc_disabled.png"; ?>') no-repeat center right !important; }
table.dataTable thead th, table.dataTable thead td{border-bottom: none !important;}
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
.outer_cust_cls{background-color:#fff; padding:0px 15px;}
</style>
<?php $validation = \Config\Services::validation();?>
  <!-- Right side column. Contains the navbar and content of the page -->
  <div class="content-wrapper">

	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <!-- Main row -->
	  <div class="row">
		<div class="col-xs-12">
			<div class="box">
				<div class="box-header" style="margin-bottom:10px;">
				  <h1 class="box-title"><b>Commission Report</b></h1>
				</div><!-- /.box-header -->
<div class ="outer_cust_cls">				
<form method="post" action="" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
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
					<?php  echo "To Date must be greater than From Date."; ?>
				<?php endif; ?>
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
		<a href="<?php echo base_url();?>admin/commission_report" class="btn btn-info but_export">Reset</a>
	</div>
	<div class ="form-group btns_custom_cls" style ="float:right; margin-right: -15px;">
		<input name="btn_export" id="btn_export" type="submit" class="btn btn-info" value="Export List" >
	</div>
</div>	
	
</form>	

 <div class="table-custom-cls"> 
			<table id="example11" class="table table-striped table-bordered" cellspacing="0" width="100%" >
		<thead>
			<tr>
				<th>Order By</th>
				<th>Customer Name</th>
				<th>Invoice Number</th>
				<th>Job Name</th>
				<!-- <th>Room Name</th> -->
				<th>Invoice Date</th>
				<th>Door Style</th>
				<!-- <th>Qty</th> -->
				<th>List Price (Multiplied with qty)</th>
				<th>Customer's Point Factor</th>
				<th>Customer's Cost</th>
				<th>Affiliation </th>
				<th>Affiliation  Point Factor</th>
				<th>Affiliation  Cost</th>
				<th>Affiliation  Commission</th>
				<?php if (session('logged_in.role') === 'representatives'){ ?>
				<th>Representative</th>
				<th>Representative's Point Factor</th>
				<th>Representative's Cost</th>
				<th>Representative's Commission</th>
				<?php } ?>
			</tr>
		</thead>
		<tbody>
			<?php
				$newArr = $orders; 
				$old_invoice_id ="";
				$old_room_name = "";
				$total_order_rep_comm = 0;
				$total_order_aff_comm = 0;
				if(!empty($newArr)){
					foreach($newArr as $key => $comm_data)
					{
						$room_data = json_decode($comm_data['room_data']);
						$replaceString = array('"',']','[');
						$orderRes = getOrderDetail($comm_data['id']);
						$bill_name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);
						$job_name = json_decode($comm_data['job_name']);
						$parent_id = getUserDetail($comm_data['user_id']);
						$prop_name_full =  getUserDetail($comm_data['user_id']);
						$prop_name = $prop_name_full[0]->first_name." ".$prop_name_full[0]->last_name;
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
						foreach($comm_data['newAllProd'] as $color_name => $all_color_data){
							$all_color_data['parent_door_price'] = $all_color_data['parent_door_price'];
							$all_color_data['representative_door_price'] = $all_color_data['representative_door_price'];
						?>
						<tr>
							<?php
								if($old_invoice_id == $comm_data['id']){ ?>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<?php } else {?>
								<td><?php echo $bill_name; ?></td>
								<td><?php echo $prop_name; ?></td>
								<td><?php echo $comm_data['id']; ?></td>
								<td><?php echo $job_name[0]; ?></td>
							<?php } ?>
							<?php if($old_invoice_id == $comm_data['id']){ ?>
								<td></td>
								<?php } else {?>
								<td><?php echo formatted_date($comm_data['created_at']); ?></td>
							<?php } ?>
							<td><?php echo $color_name;?></td>
							<td><?php echo '$'.number_format($all_color_data['product_actual_price'],2);?></td>
							<td><?php echo $all_color_data['user_door_factor'];?></td>
							<td><?php echo '$'.number_format($all_color_data['user_door_price'],2); ?></td>
							<?php
								if(empty($representative_name[0]) && empty($parent_name[0])){
									$total_comm =$all_color_data['user_door_price'] - $all_color_data['user_door_price'];
								?>
								<td>N/A</td>
								<td>N/A</td>
								<td>N/A</td>
								<td>N/A</td>
								<td><?php echo $prop_name; ?></td>
								<td><?php echo $all_color_data['user_door_factor'];?></td>
								<td><?php echo '$'.number_format($all_color_data['user_door_price'],2);?></td>
								<td><?php echo '$'.number_format($total_comm,2);?></td>
								<?php } else if(empty($representative_name[0]) && !empty($parent_name[0])) {
									$total_comm = $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								?>
								<td>N/A</td>
								<td>N/A</td>
								<td>N/A</td>
								<td>N/A</td>
								<td><?php echo $parent_name[0]->first_name." ".$parent_name[0]->last_name; ?></td>
								<td><?php echo $all_color_data['parent_door_factor'];?></td>
								<td><?php echo '$'.number_format($all_color_data['parent_door_price'],2);?></td>
								<td><?php echo '$'.number_format($total_comm,2);?></td>
								<?php } else { ?>
								<?php if(!empty($parent_name[0])){ 
									$total_aff_comm = $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								?>
									<td><?php echo $parent_name[0]->first_name." ".$parent_name[0]->last_name; ?></td>
									<td><?php echo $all_color_data['parent_door_factor'];?></td>
									<td><?php echo '$'.number_format($all_color_data['parent_door_price'],2);?></td>
									<td><?php echo '$'.number_format($all_color_data['user_door_price'] - $all_color_data['parent_door_price'],2);?></td>
									<?php } else {?>
									<td>N/A</td>
									<td>N/A</td>
									<td>N/A</td>
									<td>N/A</td>
								<?php } ?>
								<?php
									if (session('logged_in.role') === 'representatives') {
										if(!empty($representative_name[0])){
											$total_comm = $all_color_data['parent_door_price'] - $all_color_data['representative_door_price'];
										?>
										<td><?php echo $representative_name[0]->first_name." ".$representative_name[0]->last_name; ?></td>
										<td><?php echo $all_color_data['representative_door_factor'];?></td>
										<td><?php echo '$'.number_format($all_color_data['representative_door_price'],2);?></td>
										<td><?php echo '$'.number_format($total_comm,2);?></td>
										<?php } else {?>
										<td>N/A</td>
										<td>N/A</td>
										<td>N/A</td>
										<td>N/A</td>
										<?php
										}
									}
								}
							?>
						</tr>
						<?php
							$old_invoice_id = $comm_data['id'];
							$total_order_rep_comm = $total_order_rep_comm + $total_comm;
							$total_order_aff_comm = $total_order_aff_comm + $total_aff_comm;
			
						}
					}
	            ?>
	           <?php if (session('logged_in.role') === 'representatives') {?>
					<tr class="rep_comm_row">
						<td colspan =15></td>
						<th>Total Commission</th>
						<td><?php echo "$".number_format($total_order_rep_comm,2); ?></td>
					</tr>
				<?php }else { ?>
					<tr class="rep_comm_row">
						<td colspan =11></td>
						<th>Total Commission</th>
						<td><?php echo "$".number_format($total_order_aff_comm,2); ?></td>
					</tr>	
				<?php } ?>	
					<?php
				} else { ?>
				<tr class="no_records">
					<td colspan =19> No record(s) found.</td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
	</div>
	</div>	
	</div>	
			  </div><!-- /.box -->
		  </div>
	  </div><!-- /.row (main row) -->

	</section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  
</div><!-- ./wrapper -->
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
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

        $(".datepicker").on('change', function(e){ 
		   e.preventDefault();
		            
		                $.ajax({
		                type : 'POST',
		                url : '<?php echo base_url() .'admin/export_csv_sess_for_rep_unset'?>' ,
		                
		                success : function(data){ 
		                }
		                }); 
		});
});
</script>

