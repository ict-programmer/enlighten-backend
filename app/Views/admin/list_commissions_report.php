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
#example1{
	overflow-x:auto; 
	overflow-y:auto; 
	max-height:830px;
	width:100%; 
	display:block;
}
.table-responsive th{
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
</style>
<?php  
$validation = \Config\Services::validation();
$msg = session()->getTempdata('order_delete_msg'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
<div class="action-btns" style="float:right; margin-bottom:15px;">
	<!-- <a href="<?php //echo base_url();?>admin/admin_commissions_report_print" class="btn but_print">Print Report</a> -->
	
</div> 
<div class= "col-md-12">
<form method="post" action="" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class= "col-md-3">
	<div class ="form-group">
		<label>Select Representative<span class="asterisk"> *</span></label><br/>
		    <select id="all_reps" class="all_reps comm_cls_ex" name = "all_reps">
		        <option value="">--Select Representative--</option>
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
		<label>Select Date<span class="asterisk"> *</span></label><br/>
		    <select id="sel_date" class="sel_date comm_cls_ex" name = "sel_date">
		        <option value="" <?php echo set_select('sel_date',  'all'); ?>>--Select Date--</option>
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
	
	<div class= "sel_date_ranges_cls">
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
		<a href="<?php echo base_url();?>admin/user_commissions_report" class="btn but_export">Reset</a>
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
				<th>Affiliation</th>
				<th>Affiliation Point Factor</th>
				<th>Affiliation Cost</th>
				<th>Affiliation Commission</th>
				<th>Representative</th>
				<th>Representative's Point Factor</th>
				<th>Representative's Cost</th>
				<th>Representative's Commission</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$newArr = $orders; 
				$old_invoice_id ="";
				$old_room_name = "";
				$total_order_rep_comm = 0;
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
						$new_rep_name = getUserDetail($comm_data['rep_id']);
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
								<td><a href ="<?php echo base_url().'admin/main_admin_view_full_order_details/'.$comm_data['id']; ?>"><?php echo $comm_data['id']; ?></a></td>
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
								<!--<td><?php //echo $parent_name[0]->first_name." ".$parent_name[0]->last_name; ?></td>-->
								<td><?php echo $new_rep_name[0]->first_name." ".$new_rep_name[0]->last_name; ?></td>
								<td><?php echo $all_color_data['parent_door_factor'];?></td>
								<td><?php echo '$'.number_format($all_color_data['parent_door_price'],2);?></td>
								<td><?php echo '$'.number_format($total_comm,2);?></td>
								<?php } else { ?>
								<?php if(!empty($parent_name[0])){ ?>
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
									if(!empty($representative_name[0])){
										$total_comm = $all_color_data['parent_door_price'] - $all_color_data['representative_door_price'];
									?>
									<!--<td><?php //echo $representative_name[0]->first_name." ".$representative_name[0]->last_name; ?></td>-->
									<td><?php echo $new_rep_name[0]->first_name." ".$new_rep_name[0]->last_name; ?></td>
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
							?>
							<?php if($old_invoice_id == $comm_data['id']){ ?>
								<td></td>
								<?php } else {?>
								<td><a href='<?php echo base_url()."admin/commission_order_delete/".$comm_data['id']; ?>' onclick="return confirm('Are you sure you want to delete this order record?')">Delete</a></td>
							<?php } ?>
						</tr>
						<?php
							$old_invoice_id = $comm_data['id'];
							$total_order_rep_comm = $total_order_rep_comm + $total_comm;
						}
					}
					if($show_total_rep == "Yes"){ ?>
					<tr class="rep_comm_row">
						<td colspan =15></td>
						<th>Total Commission</th>
						<td><?php echo "$".number_format($total_order_rep_comm,2); ?></td>
					</tr>
					<?php
					}
				} else { ?>
				<tr class="no_records">
					<td colspan =19> No record(s) found.</td>
				</tr>
			<?php } ?>
		</tbody>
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