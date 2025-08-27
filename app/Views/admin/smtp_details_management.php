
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
.add_btn{
	float:right;
	margin:10px 0px 15px 10px;
	background-color: #2aabd2;
	color:#fff;
}
.custm_cls, .cstm_cls_head{
  text-align: center;
}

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
.inactive_message_suc{color:#155724; font-size:18px; background-color: #d4edda; padding: .75rem 1rem; border: 1px solid #c3e6cb;}
.not_active {
  color: #A9A9A9;
  cursor: not-allowed;
  opacity: 0.5;
  text-decoration: none;
  pointer-events: none;
}

</style>
<div class="inactive_message_suc" style="display:none;"></div>
<?php  
$msg_save = session()->getTempdata('smtp_saved'); 
$msg_deleted = session()->getTempdata('smtp_delete'); 
 if($msg_save || $msg_deleted){
  ?>
<div class="message">
    <?php echo $msg_save; ?>
    <?php echo $msg_deleted; ?>
</div>
<?php } ?>
<div class="add_btn_cls">
			<a class="btn add_btn" href="<?php echo site_url('emails_manage/add_smtp_details'); ?>">Add New SMTP</a>
			<button class="btn btn-info cabinets_delete_btn" style="float: right;margin: 10px 0px 15px 10px;">Delete</button>
</div>
<div class="spl_note" style="margin-top:56px;">
    <p style="color:red; font-size:14px; font-weight:600">NOTE: You can not delete the SMTP which is already in use to send emails.</p>
</div>
<form id="smtp_delete_form" method="post" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
	<div class="table-responsive">
		
		<table id="example1" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th class="cstm_cls_head"><input type="checkbox" class="allChecked" id="selectAll"></th>
					<th>SMTP Host</th>
					<th>SMTP Username</th>
					<th>From Email</th>
					<th>SMTP Port</th>
					<th>SMTP Encryption</th>
          <th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php 
            foreach($smtp_data as $key => $value){
            $is_used = getAllUsedSmtps($value['id']); 
            if(!empty($is_used)){
              $disabled = "disabled";
              $class = "not_active";
            } else {
              $disabled = "";
              $class = "checkem";
            }

        ?>
				<tr>
						<td class="custm_cls"><input type='checkbox' <?php echo $disabled; ?> class='<?php echo $class; ?>' name='smtp_check[]' value='<?php echo $value['id']; ?>'></td>
						<td><?php echo $value['smtp_host']; ?></td>
						<td><?php echo $value['smtp_user']; ?></td>
						<td><?php echo $value['smtp_from_email']; ?></td>
						<td><?php echo $value['smtp_port']; ?></td>
						<td><?php echo $value['smtp_encryption']; ?></td>
						<td><a href="<?php echo site_url('emails_manage/edit_smtp_content')."/".$value['id']; ?>"><i class="fa fa-edit"></i> Edit</a> || <a class="<?php echo $class; ?>" href="<?php echo site_url('emails_manage/delete_smtp')."/".$value['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?')"> Delete</a></td>
				</tr>
				<?php } ?>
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
jQuery('.message').fadeOut(10000);

$(document).ready(function () { 
    var oTable = $('#example1').dataTable({
        stateSave: true,
        "sPaginationType":"full_numbers",
	    aoColumnDefs: [
           { aTargets: [ 0,6 ], bSortable: false }
        ]
    });

    var allPages = oTable.fnGetNodes();

    var select_all = document.getElementById("selectAll"); //select all checkbox
    var checkboxes = $('.checkem:checkbox', allPages); //checkbox items

//select all checkboxes
    select_all.addEventListener("change", function(e){
      for (i = 0; i < checkboxes.length; i++) { 
        if(checkboxes[i].className != "not_active"){
          checkboxes[i].checked = select_all.checked;
        }
      }
    });


    for (var i = 0; i < checkboxes.length; i++) {
      checkboxes[i].addEventListener('change', function(e){ //".checkbox" change 
        //uncheck "select all", if one of the listed checkbox item is unchecked
        if(this.checked == false){
          select_all.checked = false;
        }
        //check "select all" if all checkbox items are checked
        if($('.checkem:checkbox:checked', allPages).length == checkboxes.length){
          select_all.checked = true;
        }
      });
    }


$('.cabinets_delete_btn').on('click', function(){
		$( "#smtp_delete_form" ).submit();	
});

$("#smtp_delete_form").on('submit', function(e){
            e.preventDefault();
                var url = "<?php echo base_url(); ?>emails_manage/delete_multi_smtp";
                var red_url = "<?php echo base_url(); ?>emails_manage/smtp_details_management"; 
                check_arr = new Array();
				oTable.$("input:checkbox[class=checkem]:checked").each(function () {
			        check_arr.push($(this).val());
			    });
			    var jsonString = JSON.stringify(check_arr);
			    if(check_arr.length > 0){
				    if (confirm('Are you sure you want to delete selected record(s)?')) {
				    	$('.inactive_message_suc').html('');
	      				$('.loading').show();
		                $.ajax({
		                type : 'POST',
		                url : url ,
		                data: {data : jsonString}, 
		                cache: false,
		                success : function(data){
		                 if(data == 1){
		                    $('.loading').hide();
                        	$('.inactive_message_suc').show();
	                      	$('.inactive_message_suc').html('Selected record(s) are deleted successfully.');
	                      	setTimeout(function(){ window.location.reload(); }, 2000);
		                  }else{
                        $('.loading').hide();
		                    alert('something went wrong.');   
		                  }
		                }
		                });
		            }   
                } else {
                	alert("Please select at least one record to delete.");
                } 
        });
});
</script>  