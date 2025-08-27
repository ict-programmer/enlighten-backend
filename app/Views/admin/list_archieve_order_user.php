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
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}
.filter_dropdown
{
	float: right;
	margin-right: 0px;
	margin-bottom: 10px;
}
.download_csv{
	float:right;
	margin-right: 10px;
	margin-bottom: 10px;
}
.inactive_orders{
	float:right;
	margin-right: 10px;
	margin-bottom: 10px;
}
.cls_green{background-color:green !important; color:black;}
.cls_green:hover, .cls_green:focus{color:black;}
.cls_yellow{background-color:yellow !important; color:black; font-weigth:400}
.cls_yellow:hover, .cls_yellow:focus{color:black;}
.cls_red{background-color:red !important; color:black;}
.cls_red:hover, .cls_red:focus{color:black;}
.cls_grey{background-color:#ebebeb  !important; color:black;}
.cls_grey:hover, .cls_grey:focus{color:black;}
.cust_cls_col{background:#2aabd2!important; color:black;}
.cust_cls_col:hover, .cust_cls_col:focus {color:black;}
.alert_cls{background-color:#FFFF99;}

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
table.dataTable tbody tr{background-color:none;}
.alert_cls{background-color:#FFFF99 !important;}
</style>
<!-- Main content -->
 <?php  $msg = session()->getTempdata('order_delete_msg'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
 		
		<div class="download_csv">
			<a href="<?php echo base_url();?>admin/archieved_order_list_csv_download" class="btn btn-info">Download All Orders CSV</a>
		</div> 
		<div class="inactive_orders">
			<a href="<?php echo base_url();?>admin/order_list" class="btn btn-info">Usres Orders</a>
		</div> 
	<div class="html_replace">

 	<div class="table-responsive">
		<table id="example1" class="table table-bordered" cellspacing="0" width="100%">
		<thead>
		  <tr>
		    <th>Order ID</th>
		    <th>Customer Name</th> 
		    <th>Customer Type</th>
		    <th>Customer Email</th>
		    <th>Job Name</th>
		    <th>Company Name</th>
		    <th>Order Weight</th>
		    <th>Order Amount</th>
		    <th>Order Status</th>
		    <th>Transaction ID</th>
		    <th>Order Date</th>
		    <th>Action</th>
		  </tr>
		</thead> 
		<tbody>
		  <?php 
		  //pr($select_orders_list);
		  foreach($select_orders_list as $val){ 
		  	$replaceString = array('"',']','[');
			$orderRes = getArchivedOrderDetail($val['id']);
			$name =  str_replace($replaceString,"",$orderRes[0]['ship_to_name']);	
			$email =  str_replace($replaceString,"",$orderRes[0]['bill_to_email']);	
			$job_name =  str_replace($replaceString,"",$orderRes[0]['job_name']);	

			if($val['affiliate_id'] > 0){
				$userDetails =	getUserDetail($val['affiliate_id']);
			 	$user_type = $userDetails[0]->user_type;
			}else
			{
				$user_type = $val['user_type'];
			}
			if($user_type == "affiliate" || $user_type == "sub-affiliate"){
                     $user_type = "Customer";
                  }
			$class= "btn-info";	  
			if($val['status'] == "PAID"){
				$class= "cls_green";
			} elseif($val['status'] == "PENDING"){
				$class= "cls_yellow";
			} elseif($val['status'] == "CANCELLED"){
				$class= "cls_red";
			}elseif($val['status'] == "COMPLETED"){
				$class= "cls_grey";
			} else {
				$class= "btn-info cust_cls_col";	
			}
			$row_class= "";	  
			if($val['is_viewed'] == 0){
				$row_class= "alert_cls";
			}
				  
		
		    $orderStatus ="";
		    $orderType ="";
		    $where	= array('orders_id' => $val['id']);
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
				$orderType = "SC #:";
			}
			if(!empty($orderIDShippingQuote) && $orderIDShippingQuote > 0){
				$orderStatus = $orderIDShippingQuote;
				$orderType = "SQ #:";
			}
			if(!empty($orderIDQuote) && $orderIDQuote > 0){
				$orderStatus = $orderIDQuote;
				$orderType = "Q #:";
			}
			
			$orderIdCustom = $val['id'];
			$orderIdtype ="";
			if(!empty($orderStatus) && !empty($orderType)){
				$orderIdCustom .= '<br>'.$orderType." ".$orderStatus;
				$orderIdtype = $orderType." ".$orderStatus;
		    }
			$userCompanyName = !empty(getUserCompanyName($val['user_id'])) ? getUserCompanyName($val['user_id']) : "N/A";
			?>
			
		  <tr class="<?php echo $row_class; ?>">
		    <td><?php echo $orderIdCustom; ?></td>
		    <td><?php echo ucwords($name);?></td>
		    <td><?php echo ucwords($user_type);?></td>
		    <td><?php echo $email;?></td>
		    <td><?php echo $job_name;?></td>
		    <td><?php echo $userCompanyName;?></td>
		    <td><?php echo str_replace('LBL',"lbs",str_replace($replaceString,'', $val['cart_product_weight']));?></td>
		    <td><?php echo "$".number_format($val['order_amount'], 2);?></td>
		    <td>		    	
				<p id="status" name = "order_status" class="btn <?php echo $class; ?>">
					<span value="PROCESSING_<?php echo $val['id'];?>"><?php echo $val['status'];?></span>
				</p>
		    </td>
		    <td><?php echo $val['transaction_pro_id'];?></td>
		    <td><?php echo formatted_date($val['created_at']);?></td>
			<td><a href="<?php echo base_url('admin/admin_view_full_archieved_order_details/'.$val['id']); ?>">View</a></td>
		  </tr>
 		  <?php } ?>
		</tbody>
	</table>
</div>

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
  <script src="<?php echo base_url(); ?>assets/new_design/plugins/datatables/natural.js"></script>


<script type="text/javascript">
	$(function () {
    $("#example1").dataTable( {
	    "sPaginationType":"full_numbers",
		aaSorting: [[0, 'desc']],
		aoColumnDefs: [
           { aTargets: [ 9 ], bSortable: false },
        ],
		aoColumnDefs: [
       { aTargets: [ 0 ],  sType: 'natural' }
     ]        
		
	    
	});
	//$('.dataTables_filter input').attr("placeholder", "Search by username,name and email.");
});

 
</script>