  
<style type="text/css">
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
div#data-listing_length {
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
</style>
<!-- <h3><?php //echo $title; ?></h3> -->
	<div class="table-responsive">
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th style="display:none;">ID</th>
					<th>User Name</th>
					<th>Email</th>
					<th>Query</th>
					<th>Created At</th>
				</tr>
			</thead>
			<tbody> 
				<?php
				// print_r($all_user_queries); die;
				if(!empty($all_user_queries))
				{ 
					
					foreach($all_user_queries as $data1)
					{
				?>
				<tr>
					<td style="display:none;"><?php echo $data1->id; ?></td>
					<td><?php echo $data1->user_name; ?></td>
					<td><?php echo $data1->user_email; ?></td>
					<td><?php echo $data1->user_query; ?></td>
					<td><?php echo $data1->created_at; ?></td>
				</tr>
				<?php } } ?>
			</tbody> 
			
		</table>
	</div>
<script src="<?php echo base_url(); ?>assets/new_design/plugins/jQuery/jQuery-2.1.3.min.js"></script>
  <!-- DATA TABES SCRIPT -->  
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>	
<script>	
$(function () {
    $("#data-listing").dataTable( {
	    "sPaginationType":"full_numbers",
		aaSorting: [[0, 'desc']],
	    aoColumnDefs: [
           { aTargets: [ 3 ], bSortable: false }
        ]
	});
});
</script>
