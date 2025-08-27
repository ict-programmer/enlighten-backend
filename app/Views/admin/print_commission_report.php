<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>AdminLTE 2 | Dashboard</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="<?php echo base_url(); ?>assets/new_design/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />    
    <!-- FontAwesome 4.3.0 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />    
    <!-- Theme style -->
    <link href="<?php echo base_url(); ?>assets/new_design/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
    <link href="<?php echo base_url(); ?>assets/new_design/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<!-- DATA TABLES -->
    <link href="<?php echo base_url(); ?>assets/new_design/plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
  </head>
  
  <body class="skin-blue" onload="window.print();">
<style>
@page {
  size: A4;
  margin: 0;
}
@media print {
	  html, body {
		width: 210mm;
		height: 297mm;
	  }
      .col-md-4, .col-md-6
      , .col-md-12 {
           float: left;               
      }

      .col-md-12 {
           width: 100%;
      }

       .col-md-6 {
            width: 50%;
       }

       .col-md-4 {
            width: 33.33333333333333%;
       }          
}

</style>
 <div class="col-md-12">
					
				<div class="col-md-4 custom_order_bill_form_cls">
					 <h3 class=""><b>TEAM DISTRIBUTORS</b></h3>
					 <p class="les_space_cls">152 Baywood Ave</p>
					 <p class="les_space_cls">Longwood, FL 32750</p>
					 <p class="les_space_cls">+1 8337822697</p>
				</div>
				<div class="col-md-4 custom_order_bill_form_cls">
					<div class="user_logo" style="margin-top:20px;">
						<!-- <img src="<?php //echo base_url()."/assets/user_img/".$user_results[0]['image'];?>" width="200px" height="150px"> -->
						<img src="<?php echo base_url()."/assets/front_site_assets/images/logo_email.jpg" ;?>" width="200px" height="100px">
					</div>	
				</div>
				<div class="col-md-4">
					<div class="contact_details" style="margin-top:20px;">	
						<p class="les_space_cls">team@teamcabinets.com</p>
						<p class="les_space_cls">www.teamcabinets.com</p>
					</div>
				</div> 
			<!-- </div> -->
</div>			
<div class="col-md-12">
<h3 style="margin:10px 10px 15px 10px;"><b>Commissions Report</b></h3>	
<div class="table-responsive" style="margin:0px 10px;">
		<table id="example1" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>	
					<th>Order ID</th>
					<th>Customer Name</th>
					<th>Order Date</th>
					<th>Order Amount (Inc. Taxes)</th>
					<th>Manufacturer Commission</th>
					<th>Representative Commission</th>
					<th>Affiliate Commission</th>
					<th>Sub-Affiliate Commission</th>
				</tr>
				</thead>
				<tbody>
					<?php foreach($users as $val){
						$replaceString = array('"',']','[');
						$orderRes = getOrderDetail($val['id']);
						$prop_name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);						
						?>
					 <tr>
					 	 <td><?php echo $val['id'];?></td> 
					 	 <td><?php echo $prop_name;?></td> 
					 	 <td><?php echo formatted_date($val['created_at']);?></td> 
					 	 <td><?php echo '$'.number_format($val['order_amount'], 2);?></td> 
					 	 <td><?php echo '$'.number_format($val['mfg_comm'], 2);?></td> 
					 	 <td><?php echo '$'.number_format($val['rep_comm'], 2);?></td> 
					 	 <td><?php echo '$'.number_format($val['aff_comm'], 2);?></td>
					 	 <td><?php echo '$'.number_format($val['sub_aff_commission'], 2);?></td>  
					 </tr>
					<?php } ?>
				</tbody>
		</table>
	</div>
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

<script>
 window.onafterprint = function(event) {
		window.location.href = '<?php echo base_url(); ?>admin/user_commissions_report'
	};
</script>
</body>
</html> 