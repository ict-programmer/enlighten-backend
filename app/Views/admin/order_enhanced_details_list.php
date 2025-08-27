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
div#example02_length {
    float: left !important;
    margin-top: 18px;
    background: none !important;
    border: 1px solid #bbb;
    box-shadow: none;
}
.dataTables_filter input {
  width: 580px !important;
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

.message_err{color:red; font-size:20px;}
.message_suc{color:green; font-size:20px;}
.inactive_message_suc{color:#155724; font-size:18px; background-color: #d4edda; padding: .75rem 1rem; border: 1px solid #c3e6cb;}
/* Absolute Center Spinner */
.loading {
  position: fixed;
  z-index: 999;
  height: 2em;
  width: 2em;
  overflow: show;
  margin: auto;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
}

/* Transparent Overlay */
.loading:before {
  content: '';
  display: block;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
    background: radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0, .8));

  background: -webkit-radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0,.8));
}

/* :not(:required) hides these rules from IE9 and below */
.loading:not(:required) {
  /* hide "loading..." text */
  font: 0/0 a;
  color: transparent;
  text-shadow: none;
  background-color: transparent;
  border: 0;
}

.loading:not(:required):after {
  content: '';
  display: block;
  font-size: 30px;
  width: 1em;
  height: 1em;
  margin-top: -0.5em;
  -webkit-animation: spinner 150ms infinite linear;
  -moz-animation: spinner 150ms infinite linear;
  -ms-animation: spinner 150ms infinite linear;
  -o-animation: spinner 150ms infinite linear;
  animation: spinner 150ms infinite linear;
  border-radius: 0.5em;
  -webkit-box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;
box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;
}

/* Animation */

@-webkit-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@-moz-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@-o-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
.custm_cls, .cstm_cls_head{
  text-align: center;
}
</style>
<div class="inactive_message_suc" style="display:none;"></div>
<?php  $msg = session()->getTempdata('update_cab'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
<div>
	<a href="<?php echo site_url('admin/order_enhanced_details_show'); ?>" class="btn btn-info" style="float: right;margin: 20px 0px 10px 10px;">Add New</a>
	<a href="<?php echo site_url('admin/order_enhanced_details_export_csv'); ?>" class="btn btn-info" style="float: right;margin: 20px 0px 10px 10px;">Export</a>
</div>
<form id="cabinets_delete_form" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="table-responsive">
		<table id="example02" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<!-- <th class="cstm_cls_head"><input type="checkbox" class="allChecked" id="selectAll"></th> -->
					<th>SC#</th>
					<th>Order #</th>
					<th>Customer Name</th>
					<th>Customer Paid</th>
					<th>Tax</th>
					<th>Assembly</th>
					<th>Shipping Charges</th>
					<th>Payment Charges</th>
					<th>Profit Margin</th>
					<th>Vendor</th>
					<th>Vendor Q#</th>
					<th>Vendor SO#</th>
					<th>Vendor $</th>
					<th>Shipping Status</th>
					<th>Weight(lbs)</th>
					<th>Dimension</th>
					<th>Notes</th>
					<th>Attachment</th>
				</tr>
		    </thead>	
			<tbody> 
				<?php
				if(!empty($data))
				{
					foreach($data as $key => $value)
					{
          $shipping = $value['shipping'];
					if(!empty($value['shipping'])){
						$value['shipping'] = "$".number_format($value['shipping'],2);
					}else{
            $value['shipping'] = '-';
          }
          $tax = $value['tax'];
					if(!empty($value['tax']) && is_numeric($value['tax'])){
						$value['tax'] = "$".number_format($value['tax'],2);
					}else{
            $value['tax'] = 'Exempted';
          }
					if($value['order_id'] == "" || empty($value['order_id'])){
						$value['order_id'] = "N/A";
					}					
				?>
				<tr>
					<!-- <td class="custm_cls"><input type='checkbox' class='checkem' name='cabintes_check[]' value='<?php //echo $data1->id; ?>'></td> -->
					<td><a href="<?php echo base_url() ?>admin/order_enhanced_details_edit/<?php echo $value['sc_id']; ?>"><?php echo $value['sc_id']; ?></a></td>
					<td>
            <?php if($value['order_id'] != "N/A"){?>
            <a href="<?php echo base_url() ?>admin/main_admin_view_full_order_details/<?php echo $value['order_id']; ?>"><?php echo $value['order_id']; ?></a>
            <?php }else{
              echo $value['order_id'];
            }?>
          </td>
					<td><?php echo $value['customer']; ?></td>
					<td>
            <?php if(!empty($value['customer_paid'])){
              echo "$".number_format((float)$value['customer_paid'],2);
            }else{
              echo '-';
            } ?>
          </td>
					<td><?php echo $value['tax']; ?></td>
					<td>
            <?php if(!empty($value['assembly'])){
            echo "$".number_format($value['assembly'],2);
            }else{
              echo '-';
            } ?>
          </td>
					<td><?php echo $value['shipping']; ?> </td>
					<td>
            <?php if(!empty($value['payment_fee'])){
            echo "$".number_format($value['payment_fee'],2);
            }else{
              echo '-';
            } ?>
          </td>
          <?php $margin = 0;
                $color = 'red';
          if(!empty($value['vendor_amount'])){
            $sale_price = is_numeric($value['customer_paid']) ? $value['customer_paid'] : 0;
            $vendor_amount = is_numeric($value['vendor_amount']) ? $value['vendor_amount'] : 0;
            $tax = is_numeric($tax) ? $tax : 0;
            $assembly = is_numeric($value['assembly']) ? $value['assembly'] : 0;
            $shipping = is_numeric($shipping) ? $shipping : 0;
            $payment_fee = is_numeric($value['payment_fee']) ? $value['payment_fee'] : 0;
            $fuel_charges = is_numeric($value['fuel_charges']) ? $value['fuel_charges'] : 0;
            $cost_price = ($vendor_amount+$tax+$assembly+$shipping+$payment_fee+$fuel_charges);
            $profit = $sale_price - $cost_price;
						$profit_percentage = (floatval($profit)/floatval($cost_price))*100;
						$margin = $profit;
            if($profit_percentage >= 20){
              $color = 'green';
            }
          } 
          ?>
					<td style="color:white;background-color:<?php echo $color;?>">
            <?php echo "$".number_format($margin,2); ?>
          </td>
					<td><?php echo !empty($value['vendor']) ? $value['vendor'] : '-'; ?></td>
					<td><?php echo !empty($value['vendor_q']) ? $value['vendor_q'] : '-'; ?></td>
					<td><?php echo !empty($value['vendor_so']) ? $value['vendor_so'] : '-'; ?></td>
					<td><?php echo !empty($value['vendor_amount']) ? "$".number_format($value['vendor_amount'],2) : '-'; ?></td>
					<td>
						<?php if($value['ship_status'] == 1){
						  echo 'Delivered';
						}else if($value['ship_status'] == 2){
						  echo 'Pending';
						}else if($value['ship_status'] == 3){
						  echo 'In Transition';
						}else{
						  echo '-';
						} ?>
					</td>
					<td><?php echo !empty($value['weight']) ? $value['weight'] : '-'; ?></td>
					<td><?php echo !empty($value['dimensions']) ? $value['dimensions'] : '-'; ?></td>
					<td><?php echo !empty($value['notes']) ? $value['notes'] : '-'; ?></td>
          <?php if(!empty($value['file_name'])){
          $image_name = $value['file_name'];
          $ext = explode('.',$image_name);
          if(strtolower($ext[1]) == 'png' || strtolower($ext[1]) == 'jpg' || strtolower($ext[1]) == 'jpeg' || strtolower($ext[1]) == 'gif'){
            echo '<td><div class="col-sm-2" style="padding-left:0px;">
            <a href="'.base_url().'assets/admin/enhanced_details_img/'.$image_name.'" target="_blank" title="Click to View Attachment">'.$image_name.'</a>
            </div></td>';
          }else if($ext[1] == 'doc' || $ext[1] == 'docx'){
            echo '<td><div class="col-sm-2" style="padding-left:0px;">
            <a href="'.base_url().'assets/admin/enhanced_details_img/'.$image_name.'" title="Click to Download Attachment">'.$image_name.'</a>
            </div></td>';
          }else if($ext[1] == 'xls' || $ext[1] == 'xlsx'){
            echo '<td><div class="col-sm-2" style="padding-left:0px;">
            <a href="'.base_url().'assets/admin/enhanced_details_img/'.$image_name.'" title="Click to Download Attachment">'.$image_name.'</a>
            </div></td>';
          }else if($ext[1] == 'pdf'){
            echo '<td><div class="col-sm-2" style="padding-left:0px;">
            <a href="'.base_url().'assets/admin/enhanced_details_img/'.$image_name.'" title="Click to Download Attachment" download>'.$image_name.'</a>
            </div></td>';
          }else{
            echo '<td>-</td>';
          }
          ?>
          <?php }else{
          ?>
          <td>-</td>  
          <?php } 
          ?>
				</tr>
				<?php } } ?>
			 </tbody> 
		</table>
	</div>
</form>	
<div class="loading" style="display:none;">Loading&#8230;</div>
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
/*$(function () {
    $("#example1").dataTable( {
	    "sPaginationType":"full_numbers",
	    aoColumnDefs: [
           { aTargets: [ 0,11 ], bSortable: false }
        ]
	});
});*/


$(document).ready(function () { 
    var oTable = $('#example02').dataTable({
        "sPaginationType":"full_numbers",
        "aaSorting": []
    });

    // var allPages = oTable.fnGetNodes();

    /*$('#selectAll').on('click',function () {
    	var checked = $(this).hasClass('allChecked');
        if (!checked) {
            $('input[type="checkbox"]', allPages).prop('checked', false);
            $(this).addClass('allChecked');
        } else {
            $('input[type="checkbox"]', allPages).prop('checked', true);
            $(this).removeClass('allChecked');
        }
    })*/

//     var select_all = document.getElementById("selectAll"); //select all checkbox
//     var checkboxes = $('input[type="checkbox"]', allPages); //checkbox items

// //select all checkboxes
//     select_all.addEventListener("change", function(e){
//       for (i = 0; i < checkboxes.length; i++) { 
//         checkboxes[i].checked = select_all.checked;
//       }
//     });


    // for (var i = 0; i < checkboxes.length; i++) {
    //   checkboxes[i].addEventListener('change', function(e){ //".checkbox" change 
    //     //uncheck "select all", if one of the listed checkbox item is unchecked
    //     if(this.checked == false){
    //       select_all.checked = false;
    //     }
    //     //check "select all" if all checkbox items are checked
    //     if($('input[type="checkbox"]:checked', allPages).length == checkboxes.length){
    //       select_all.checked = true;
    //     }
    //   });
    // }
});
</script>  
