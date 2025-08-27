
  <!-- Right side column. Contains the navbar and content of the page -->
<style>
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}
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
table.dataTable thead .sorting { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_both.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_asc { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_asc.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_desc { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_desc.png"; ?>') no-repeat center right !important; }

table.dataTable thead .sorting_asc_disabled { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_asc_disabled.png"; ?>') no-repeat center right !important; }
table.dataTable thead .sorting_desc_disabled { background: url('<?php echo base_url()."/assets/new_design/plugins/datatables/images/sort_desc_disabled.png"; ?>') no-repeat center right !important; }
table.dataTable thead th, table.dataTable thead td{border-bottom: none !important;}
table.dataTable tbody tr{background-color:none;}
.alert_cls{background-color:#FFFF99 !important;}
</style>
  <div class="content-wrapper">

	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <!-- Main row -->
	  <div class="row">
	  	<?php  $msg = session()->getTempdata('quote_delete_msg'); 
		 if($msg){
		  ?>
		<div class="message">
		    <?php echo $msg;?>
		</div>
		<?php } ?>
		<div class="col-xs-12">
			<div class="box">
				<div class="box-header">
				  <!-- <h3 class="box-title">List Order</h3> -->
				</div><!-- /.box-header -->
				<div class="box-body">
				  <table id="example1" class="table table-bordered ">
					<thead>
					  <tr>
						<th>Quote ID</th>
						<th>Quote Name</th>
						<th>Bill Name</th>
						<th>Job Name</th>
						<th>Company Name</th>
						<!-- <th>Inventory Val</th> -->
						<th>Date</th>
						<th>Action</th>
					  </tr>
					</thead>
					<tbody>
					  <?php
							if(!empty($all_quote_list))
							{	
								foreach($all_quote_list as $val)
								{
									$bill_to_name = $val['bill_to_name'];
									$job_name = $val['job_name'];
									$inventory_val = $val['inventory_val'];
									$quote_name = $val['quote_name'];
									$row_class= "";
									if($val['is_viewed'] == 0){
										$row_class= "alert_cls";
									}
									$userCompanyName = !empty(getUserCompanyName($val['user_id'])) ? getUserCompanyName($val['user_id']) : "N/A";
					  ?>					  
						  <tr class="<?php echo $row_class; ?>">
							<td><?php echo $val['id']; ?></td>
							<td><?php echo $quote_name; ?></td>
							<td><?php echo $bill_to_name; ?></td>
							<td><?php echo $job_name; ?></td>
							<td><?php echo $userCompanyName; ?></td>
							<!-- <td><?php //echo $inventory_val; ?></td> -->
							<td><?php echo $val['created_at']; ?></td>
							<td><a href="<?php echo base_url(); ?>admin/view_admin_full_quote_data/<?php echo $val['id']; ?>">View</a> || <a  href="<?php echo base_url(); ?>admin/print_full_quote/<?php echo $val['id']; ?>" target="_blank">Print</a></td>
						  </tr>
					  <?php } } ?>
					</tbody>
				  </table>
				</div><!-- /.box-body -->
			  </div><!-- /.box -->
		  </div>
	  </div><!-- /.row (main row) -->

	</section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  
</div><!-- ./wrapper -->
<script src="<?php echo base_url(); ?>assets/new_design/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- jQuery UI 1.11.2 -->
  <script src="http://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <!-- Bootstrap 3.3.2 JS -->
  <script src="<?php echo base_url(); ?>assets/new_design/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>    
    <!-- AdminLTE App -->
  <script src="<?php echo base_url(); ?>assets/new_design/dist/js/app.min.js" type="text/javascript"></script>
  <!-- DATA TABES SCRIPT -->  
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>

<script>
 $(function () {
        $("#example1").dataTable( {
        "sPaginationType":"full_numbers",
		aaSorting: [[0, 'desc']],
        aoColumnDefs: [
           { aTargets: [ 5 ], bSortable: false }
        ]
    		});
      });
</script> 