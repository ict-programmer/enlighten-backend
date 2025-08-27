
<style type="text/css">
.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 120px;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;

  /* Position the tooltip */
  position: absolute;
  z-index: 1;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
}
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
.filter_dropdown
{
	float: right;
	margin-right: 0px;
	margin-bottom: 10px;

}
.user_status_type{ border: 1px solid #ccc; padding: 7px; background: none; margin-right:15px; border-radius: 5px;}
.user_type{ border: 1px solid #ccc; padding: 7px; background: none; border-radius: 5px; margin-right:-15px;}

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
.dataTables_filter input{width: 580px !important;}
.alert_cls{background-color:#FFFF99 !important;}
</style>

<?php  $msg = session()->getTempdata('add_user');
 if($msg){
  ?>
<div class="message">
    <?php echo esc($msg);?>
</div>
<?php } ?>

<div>
	<a href="<?php echo site_url('admin/save_new_user'); ?>" class="btn btn-info" style="float: right;margin: 20px 0px;">Add New User</a>
</div><br>


<div class="spl_note" >
 <div class="col-xs-6">
	<p style="color:red; font-size:14px; font-weight:600">NOTE: Please add user's Point Factor immediately after the Approval. Otherwise it will affect the Commission Report.</p>
	<p style="color:red; font-size:14px; font-weight:600">NOTE: You can only change the user type of the user until user is not approved.</p>
 </div>	
 <div class="col-xs-6">
	<div class = "filter_dropdown">
	<label><b>Search By User Type:</b></label>
	<select name = "user_type" id = "user_type" class="user_type">
		<option value="all">All</option>
		<option value="representatives">Representatives</option>
		<option value="distributors">Distributors</option>
		<option value="dealers">Dealers</option>
		<option value="showrooms">Showrooms</option>
		<option value="customers">Customers</option>
	</select>
	</div>
	<div class = "filter_dropdown">
	<label><b>Search By User Status:</b></label>	
	<select name = "user_status_type" id = "user_status_type" class="user_status_type">
		<option <?php if($status_type == 'all'){ echo "selected"; } ?> value="All">All</option>
		<option <?php if($status_type == 'approved'){ echo "selected"; } ?> value="approved">Approved</option>
		<option <?php if($status_type == 'un-approved'){ echo "selected"; } ?> value="un-approved">Un-approved</option>
	</select>
	</div>
 </div>	
</div>
<div class="html_replace">	
	<div class="table-responsive">

		<table id="example1" class="table table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>ID</th>
					<!-- <th>Exists In QuickBooks</th> -->
					<th>User Type</th>
					<th>User Name</th>
					<th>Name</th>
					<th>Email</th>
					<th>Company Name</th>
					<th>Status</th>
					<th>Created On</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>

				<?php
				if(!empty($type_wise_user_data))
				{
 					foreach($type_wise_user_data as $data1)
					{
						if($data1->status == "not_approval"){
							$disabled = "";
							$class= "";
						} else {
							$disabled = "";
							$class= "";
						}
					$row_class= "";	  
					if($data1->is_viewed == 0){
						$row_class= "alert_cls";
					}
					$userCompanyName = !empty(getUserCompanyName($data1->id)) ? getUserCompanyName($data1->id) : "N/A";					
				?>
					<tr class="<?php echo $row_class; ?>">
						<td><?php echo $data1->id; ?></td>
						<!-- <td><?php //echo empty($data1->quickbook_ref_id) ? "No" : "Yes"; ?></td> -->
						<?php if($data1->user_type == "affiliate" || $data1->user_type == "sub-affiliate"){?>
							<td>Customer</td>
						<?php } else { ?>
							<td><?php echo ucwords($data1->user_type); ?></td>
						<?php } ?>
						<td><?php echo ucwords($data1->username); ?></td>
						<td><?php echo ucwords($data1->first_name .' '. $data1->last_name); ?></td>
						<td><?php echo getFirstEmail($data1->email); ?></td>
						<td><?php echo $userCompanyName; ?></td>
						<td> 
							<select id="status" <?php //echo $disabled; ?> name = "order_status" class="btn btn-info <?php echo $class; ?>"><span class="tooltiptext">Tooltip text</span>
								<option value="not_approval-<?php echo $data1->id;?>" <?php echo ($data1->status == "not_approval")? 'selected="selected"' : '';?> >Un-Approved</option>
								<option value="approval-<?php echo $data1->id;?>" <?php echo ($data1->status== "approval")? 'selected="selected"' : '';?> >Approved</option>
							</select>
						</td>
						<td><?php echo formatted_date($data1->create_at_date); ?></td>
						<td><a href="<?php echo base_url(); ?>admin/edit_user_name/<?php echo $data1->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/delete_user_name/<?php echo $data1->id; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a> || <a href="<?php echo base_url(); ?>admin/view_full_user_data/<?php echo $data1->id; ?>">View</a></td>
					</tr>
				<?php 
					} 
				} else { 
					echo "<tr><td colspan = 7>No User(s) found.<td></tr>"; 
				}?>
				
			</tbody>
		</table>

	</div>
</div>
<!-- <form action="<?php //echo base_url(); ?>admin/select_user_type" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="col-md-12">
		<div class="col-md-6">
			<div class="form-container">
				<h3 class="description_title">List User Type</h3>
				<fieldset class="scheduler-border">
					<div class="control-group">
						 <div class="form-group">
							<label>Select User Type</label>
							<select name="user_type" class="form-control">
								<option value="">Select Type</option>
								<option value="representatives">Representatives</option>
								<option value="distributors">Distributors</option>
								<option value="dealers">Dealers</option>
								<option value="showrooms">Showrooms</option>
							</select>
						</div>

						<div class="form-group">
							<input name="btn_submit" type="submit" class="btn btn-info" value="Submit" / style="margin: 15px;">
						</div>
					</div>
				</fieldset>	
			</div>
		</div>
	</div>
</form> -->

<script src="<?php echo base_url(); ?>assets/new_design/plugins/jQuery/jQuery-2.1.3.min.js"></script>
  <!-- DATA TABES SCRIPT -->  
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
  
<script type="text/javascript">

$(function () {
    $("#example1").dataTable( {
	    "sPaginationType":"full_numbers",
		aaSorting: [[0, 'desc']],
		aoColumnDefs: [
           { aTargets: [ 5,7 ], bSortable: false }
        ]
		
	    
	});
	$('.dataTables_filter input').attr("placeholder", "Search by username,name and email.");
});
	   
	$(document).on('change', 'select#status', function() { 
 //$("select#status").change(function(){
        var status = $(this).children("option:selected").val();
         $.ajax(
	 	{
	 		url: "changeUserStatus",
	 		data :{status:status},
	 		method : "POST",
	 		// dateType: "JSON",
	 		 success: function(result)
	 		 {
    			if(result == 1)
    			{
    				alert('Status Changed Successfully');
    				location.reload();
    			}
	    	}
		});
    }); 
    $(document).on('change', 'select#new_status', function() {
     //$("select#new_status").change(function(){
        var status = $(this).children("option:selected").val();
         $.ajax(
	 	{
	 		url: "changeUserStatus",
	 		data :{status:status},
	 		method : "POST",
	 		// dateType: "JSON",
	 		 success: function(result)
	 		 {
    			if(result == 1)
    			{
    				alert('Status Changed Successfully');
					$(function () {
						$("#example1").dataTable( {
							"sPaginationType":"full_numbers",
							aaSorting: [[0, 'desc']],
							aoColumnDefs: [
							   { aTargets: [ 5,7 ], bSortable: false }
							]
							
						});
						$('.dataTables_filter input').attr("placeholder", "Search by username,name and email.");
					});
    			}
	    	}
		});
    }); 
     $(document).on('change', 'select#user_type', function() {
     //$("select#user_type").change(function(){
        var userType = $(this).children("option:selected").val();
       
         $.ajax(
	 	{
	 		url: "userFilterListing",
	 		data :{userType:userType},
	 		method : "POST",
	 		// dateType: "JSON",
	 		 success: function(result)
	 		 {
    			    $('.html_replace').html(result);
					$(function () {
						$("#example1").dataTable( {
							"sPaginationType":"full_numbers",
							aaSorting: [[0, 'desc']],
							aoColumnDefs: [
							   { aTargets: [ 5,7 ], bSortable: false }
							]
						});
						$('.dataTables_filter input').attr("placeholder", "Search by username,name and email.");
					});
	    	}
		});
    }); 

    $(document).on('change', 'select#user_status_type', function() {
     //$("select#user_type").change(function(){
        var userStatus = $(this).children("option:selected").val();
       
         $.ajax(
	 	{
	 		url: "userStatusFilterListing",
	 		data :{userStatus:userStatus},
	 		method : "POST",
	 		// dateType: "JSON",
	 		 success: function(result)
	 		 {
    			    $('.html_replace').html(result);
					$(function () {
						$("#example1").dataTable( {
							"sPaginationType":"full_numbers",
							aaSorting: [[0, 'desc']],
							aoColumnDefs: [
						   { aTargets: [ 5,7 ], bSortable: false }
						]
							
						});
						$('.dataTables_filter input').attr("placeholder", "Search by username,name and email.");
					});
	    	}
		});
    });
</script>