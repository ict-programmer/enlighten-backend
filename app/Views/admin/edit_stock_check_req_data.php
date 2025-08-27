
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<link href="<?php echo base_url();?>/assets/new_design/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style>
   .asterisk{color:red;}
   .custom_hover_class{cursor:pointer;}
   .custom_hover_class:hover{transform: scale(1.1);transition: 1s;}
   .main-header .logo{width: 192px;}
   .logo img{padding:8px 20px; !important}
   .main-sidebar, .left-side{width: 192px;}
   .content-wrapper, .right-side, .main-footer{margin-left: 192px;}
   .main-header>.navbar{margin-left: 0px;}
   .custom_order_bill_form_cls{/*height: 182px;*/height: 20vh;overflow-y: auto;}
   .box{ margin-bottom: 6px !important;}
   .custom_order_product_description_cls{/*height: 208px;*/height: 63vh; overflow-y: auto;}
   .custom_category_product_cls .col-md-12{padding:10px; height:147px; overflow-y: auto;}
   .custom_category_product_cls{border-bottom: 1px solid #d2d6de;float: left;width: 100%;}
   .custom_cart_cls{margin-bottom:10px;}
   .custom_cart_main_cls{/*height:350px;*/height: 65vh;margin-bottom:0px !important;}
   .custom_cart_footer{float: left;width: 100%;padding:5px;}
   .custom_img_size_cls{height: 150px;width: auto;margin: 0 auto;display: table;}
   .custom_category_product_cls .col-md-4 h3{font-size: 18px;font-weight: 600;}
   .set_checkbox{display: flex;width: 100%;}
   .formfield * {
  vertical-align: middle;

}
   /*.checkbox_input{
   margin: 1px !important;
   width: 20px;
   height: 21px;
   z-index: 9999;
   position: relative;
   }
   .checkbox_border{
   margin-right: 2px !important;
   border: 2px solid green;
   height: 24px;
   z-index: 999;
   background: green;
   }
   .checkbox_border1{
   border: 2px solid yellow;
   height: 24px;
   z-index: 999;
   background: yellow;
   }*/
   .table-responsive {   overflow-x: unset !important;  -webkit-overflow-scrolling:unset !important ;}
   .cab_name_and_data_cls{
      width: 10.333%;
      padding: 15px;
      position: relative;
      display: inline-block;
      text-align: center;
	  vertical-align: top;
   }
   .active.custom_room_cls{background:rgba(60,144,188,0.3);}
   .job_and_room_add{padding:5px 0 5px 0;} 
   .sku_and_room_add{padding:5px 0 10px 0;} 
   .product_room_cls{background:#367fa9; } 
   .room_lab_cls{color:white;}
   .main-sidebar .logo{    padding: 0 16px;}
   .custom_toggle_cls{right: -66px !important;}
   .custom_order_product_img_cls{overflow-y: auto; height:70vh;}
   .custom_rightside_main_cls{position: relative;}
   .custom_rightside_main_cls .custom_product_img_cls{/*position: absolute;*/height: 21%;}
   .custom_rightside_main_cls .custom_product_img_cls .box.box-primary{height: 100%;}
   .custom_rightside_main_cls .custom_product_select_val_cls{/*position: absolute;bottom: 15px; width: INITIAL;*/height: 70%; }
   .custom_order_bill_form_cls .form-group{font-size: 13px;}
   .container_chk_lbl {
   display: block;
   position: relative;
   padding-left: 35px;
   margin-bottom: 12px;
   cursor: pointer;
   font-size: 22px;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   user-select: none;
   }
   .container_chk_lbl input {
   position: absolute;
   opacity: 0;
   cursor: pointer;
   height: 0;
   width: 0;
   }
   .checkmark {
   position: absolute;
   top: 0;
   left: 0;
   height: 25px;
   width: 25px;
   background-color: yellow;
   }
   .container_chk_lbl:hover input ~ .checkmark {
   background-color: yellow;
   }
   .container_chk_lbl input:checked ~ .checkmark {
   background-color: yellow;
   }
   .checkmark:after {
   content: "";
   position: absolute;
   display: none;
   }
   .container_chk_lbl input:checked ~ .checkmark:after {
   display: block;
   }
   .container_chk_lbl .checkmark:after {
   left: 9px;
   top: 5px;
   width: 5px;
   height: 10px;
   border: solid #000;
   border-width: 0 3px 3px 0;
   -webkit-transform: rotate(45deg);
   -ms-transform: rotate(45deg);
   transform: rotate(45deg);
   }
   .container_chk_lbl {
   display: block;
   position: relative;
   padding-left: 35px;
   margin-bottom: 12px;
   cursor: pointer;
   font-size: 22px;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   user-select: none;
   }
   /*yellow check box*/
   .container_chk_lbl_01 {
   display: block;
   position: relative;
   padding-left: 35px;
   margin-bottom: 12px;
   cursor: pointer;
   font-size: 22px;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   user-select: none;
   }
   .container_chk_lbl_01 input {
   position: absolute;
   opacity: 0;
   cursor: pointer;
   height: 0;
   width: 0;
   }
   .container_chk_lbl_01 .checkmark {
   position: absolute;
   top: 0;
   left: 0;
   height: 25px;
   width: 25px;
   background-color: green;
   }
   .container_chk_lbl_01:hover input ~ .checkmark {
   background-color: green;
   }
   .container_chk_lbl_01 input:checked ~ .checkmark {
   background-color: green;
   }
   .container_chk_lbl_01 .checkmark:after {
   content: "";
   position: absolute;
   display: none;
   }
   .container_chk_lbl_01 input:checked ~ .checkmark:after {
   display: block;
   }
   .container_chk_lbl_01 .checkmark:after {
   left: 9px;
   top: 5px;
   width: 5px;
   height: 10px;
   border: solid #000;
   border-width: 0 3px 3px 0;
   -webkit-transform: rotate(45deg);
   -ms-transform: rotate(45deg);
   transform: rotate(45deg);
   }

   .container_chk_lbl_01.blue-checkbox{width:auto; height:auto; margin:10px 0 0 2%;}
   .container_chk_lbl_01.blue-checkbox span{background-color:#367fa9!important;}

   .panel-group .panel{border-radius:0;}
   .panel-default > .panel-heading{padding:0; background:none; padding:0;}
   .panel-default > .panel-heading a{padding:12.3px; background:#f2f2f2; display:inline-block; width:100%;}
   .panel-body{height:38.5vh; overflow:auto;}
   .container_chk_lbl, .container_chk_lbl_01{margin-bottom:0px; height:30px; width:25px;}
   .job_name{width:calc(100% - 280px);}
   .sku_no{width:calc(100% - 69px);}
   .custom_add_more_btn{ margin:0px 0px 5px 5px; float:right;}
   
   /**********19-08-2021**************/
   .assemble_cost_cls {
	margin: 1% 0 1% 1%;
	}
	.assemble_cost_cls .space_assemble_check {
	  display: inline-block;
	  width: 20px;
	}
	.space_right{margin-left: 10px !important;}
	.error_message{color:red;padding:5px; font-size:15px;}
	/**********19-08-2021**************/
	
/*******13-10-2020************/
.inpu-quant {   display: inline-block;   width: 40px;   float: left;}
.uppu-bton {   display: inline-block;   float: left;   height: 28px;   margin-top: 2px;}

@media only screen and (min-width:1280px) and (max-width:1599px)
{
.custom_rightside_main_cls .custom_product_img_cls{height:27%;}
.custom_rightside_main_cls .custom_product_select_val_cls{bottom:-5px;}
.cab_name_and_data_cls{padding:5px 15px;}
/*.custom_order_product_img_cls{height:410px;}*/
.cab_name_and_data_cls{width:}

}

@media only screen and (max-width: 1200px) {

   .custom_order_product_img_cls{overflow-y: auto; height:600px;}
    .custom_cart_main_cls{height: 555px;}
 }  


input[type=checkbox], input[type=radio]{vertical-align:top;}

  div.terms_and_conditions {
   
    border: 1px solid #d2d6de;
    padding: 5px;
    position: relative;
    width: 100%;
    height: 300px;
    overflow: auto;
  }
  .err_assemble_check{ margin-left:20px;}
/*29-10-2021*/
.container form{max-width: 100% !important;}
.select_catalogue {width: 30% !important;}
.content-wrapper, .right-side, .main-footer {
    margin-left: 10px !important;
}
.custom_product_select_val_cls {margin-top:20px;}
.custom_cart_main_cls{height:auto; max-height: 65vh;}
</style>
<?php
$db = \Config\Database::connect();
//$doorImage = "";
$users_affi_id = "";
$catalogue_name = $catalogueName;
$cataData['catalogueId'] = $catalogueId;
$cataData['catalogue_name'] = $catalogue_name;
if($quote_data[0]->affiliate_id > 0){
 $cataData['userID'] = $quote_data[0]->affiliate_id;
} else {
 $cataData['userID'] = $quote_data[0]->user_id;
}	
$quoteID = $quote_data[0]->id;
?>
<div class="content-wrapper custom_rightside_main_cls" style="min-height: 948px;">
   <div class="bck_btn">
		<a  href="<?php echo base_url().'admin/view_admin_full_stock_check_quote_data/'.$quoteID; ?>" class="btn btn-info" style="float:right; margin-top:-39px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
	</div>
   <!-- Main content -->
   <section class="content">

    <div class="row">
		<form action="<?php echo base_url(); ?>admin/update_admin_edited_process" method="post" id="edit_quote_form" class="full_width"> 
			<div class="door_catalogue col-md-12 custom_product_img_cls">
				<div class="form-group">
					<label style="font-size:150%; float:left; padding-right:15px;">Select Catalog<span class="asterisk"> *</span></label>
					<select class="form-control select_catalogue" name="select_catalogue" id="select_catalogue" style="padding:5px;">
						<?php
							foreach ($catalogue_data as $value) 
							{
						?>
							<option value="<?php echo $value['id'];  ?>"><?php echo $value['name'];  ?></option>
						<?php } ?>
					</select>
					<span class="err" style="color: red;"></span>
				</div>
			</div>       
            <div class="col-md-12 custom_product_img_cls" id="replace_door_colors">
               <div class="box box-primary " style="width: 100%;float:left;padding: 8px 0 8px 0;">
                  <?php
                     if(!empty($doorImage)){
                     foreach($doorImage as $img){ 
                     ?>
                  <div class="cab_name_and_data_cls" ><img data-attr="<?php echo $img['label'];?>" data-affid = "<?php echo $cataData['userID']; ?>" src="<?php echo CABINET_IMG.$img['image']?>" class="custom_product_img_cls1" style="height:100px;width:auto;"><div class="cab_name" style="margin:3px 0 0 0;"><?php echo $img['label'];?></div></div>
                  <?php } } else { ?>
                  <div class="" style ="font-size:15px; text-align:center;" ><b>Currently no color available in this catalog.</b></div>
                  <?php } ?>
               </div>
            </div>
            <div class="col-md-12 custom_product_select_val_cls">
               <div class="row">
                  <div class="col-md-2" style="padding-right:0;">
                     <div class="box box-primary custom_order_product_img_cls">
                        <div class="">
                           <div class="col-md-6">
                              <div class="box-header">
                                 <h3 class="box-title custom_img_name_cls"><?php echo $doorImage[0]['label']; ?></h3>
                                 <div class ="catalgue_name" style="display:none;"><?php echo $catalogue_name;?></div>
                              </div>
                              <div class="box-body">
                                 <img src="<?php echo site_url(); ?>assets/admin/cabinet_img/<?php echo $doorImage[0]['image'];?>" class="custom_img_url_cls custom_img_size_cls">
                                 <input type="hidden" name="product_img_src" class="product_img_src" value="<?php echo site_url(); ?>assets/admin/cabinet_img/<?php echo $doorImage[0]['image'];?>">
                                 <input type="hidden" name="product_img_name" class="product_img_name" value="<?php echo $doorImage[0]['label']; ?>">
                              </div>
                           </div>
                           <div class="col-md-6">                          
                           </div>
                        </div>
                        <div id='selected-cabinet-products-info'></div>
                     </div>
                  </div>
                  <div class="col-md-5"  style="padding-right:0;">
                   <div class="form-inline sku_and_room_add">
                     <input type="text" name="sku_no" class="sku_no" value="" placeholder = "Enter SKU number">
                     <button type="button" class="btn btn-default sku_search">Search</button>
                     <span>
                     <b>NOTE: Do empty search to reset.</b>
                     </span><br>
                     <span>
                     <b>NOTE: Double click on Cabinet Label to select product.</b>
                     </span>
                  </div> 

                  <div id ="replace_html">
                      <?php echo view('admin/accordian_data.php',$cataData);
					  ?>
                  </div>
                  </div>
                  <div class="col-md-5">
                     <div class="box box-primary custom_order_product_description_cls custom_cart_main_cls" style="float:left;">
                        <div class="err_cart_tot" style="margin-left:2%"></div>          
                        <table class="table table-bordered custom_cart_cls" id="my_table_id">
                
                           <tbody class="custom_display_select_val1 active custom_room_cls" ondrop="drop(event)" ondragover="allowDrop(event)" style="border-top:0px;">
                              <tr class="product_room_cls">
                                 <th>
                                    <label class="room_lab_cls">Room<span class="asterisk">*</span></label>
									
                                 </th>
                                 <th>
                                    <input type="text" name="roomlabel[]" data-attr="1" onclick="add_active_clas('1');" class="room_label_cls" id="roomlabel" style="width: 84px;">
                                    <input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="1">
                                    <input type="hidden" name="catalogue_name" id="catalogue_name" value="<?php echo $catalogue_name; ?>">
                                    <div class="err_roomlabel" style="font-weight: normal;"></div>
                                 </th>
								 <th colspan="5" style="background:#fff;">
								 <span class="error_message"></span>
								 </th>
								 <th style="background:#fff;">
								 <div class="form-inline job_and_room_add">
										<button type="button" class="btn btn-primary custom_add_more_btn">+ ADD ROOM</button>
									</div>
								 
								 </th>
								
                              </tr>
                                 <?php 
									 $ass_checked = "";
									 $ass_not_checked = "";
									 if($quote_data['0']->is_assemble == 1)
									 { 
										$ass_checked = "checked";
									    $ass_not_checked = "";
									 } else if($quote_data['0']->is_assemble == 2){
																			 
										$ass_checked = "";
									    $ass_not_checked = "checked";
									 } else { 
									 
										$ass_checked = "";
									    $ass_not_checked = "";
									 }
								 ?>
							  <div class="assemble_cost_cls">
									 <label for="html">Assemble All Cabinetry?<span class="asterisk">*</span></label>
									 <div class="space_assemble_check"></div>
								
							
									 <input type="radio" <?php echo $ass_checked;?> id="ass_required" name="assemble_cabinets_check" value="1">
									 <label for="html">Yes</label>
									 
									 <input type="radio" <?php echo $ass_not_checked;?> id="ass_not_required" class="space_right" name="assemble_cabinets_check" value="2">
									 <label for="css">No</label><span class="err_assemble_check" style="font-weight:525;"></span><br>
							  </div>

                              <tr> 
                                 <th>Double Check Work</th>       
                                 <th>Cabinet Name</th>
                                 <th>Cabinet Description</th>
                                 <th>Weight</th>
                                 <th>Unit Price</th>
                                 <th>Total Price</th>
                                 <th>Quantity</th>
                                 <th>Delete</th>
                              </tr>
                           </tbody>
                           <tfoot>
                              <tr> 
								<th></th>
                                <th></th>
                                <th></th>
                                <th class="custom_all_product_weights">0 lbs</th>
                                <th></th>
                                <th class="custom_all_product_total">$0.00</th>                  
                                <th></th>
                              </tr>
                           </tfoot>
                        </table>
                     
                        <input type="hidden" name="cart_product_weight" class="cart_product_weight" value="" >
                        <input type="hidden" name="last_catalogue" class="last_catalogue" value="<?php echo $catalogueId;?>" >
                        <input type="hidden" name="all_cart_total" class="all_cart_total" value="" >
                        <input type="hidden" name="edited_quote_type" class="edited_quote_type" value="<?php echo $quote_type; ?>" >
                        <input type="hidden" name="edited_quote_id" class="edited_quote_id" value="<?php echo $quoteID; ?>" >
                     
					 </div>
                     <div class="box-footer clearfix custom_cart_footer">
						 <button class="btn btn-primary" id="update_quote_data" onclick="checkValidationProcess(event)" name="update_quote_data">Update</button>
                     </div>
                  </div>
               </div>
            </div>
         </form>
      </div>
      <!-- /.row -->
              <!-- Quota value  -->
             
                        
                  
   </section>
   <!-- /.content -->

</div>     

<script type="text/javascript">
 
$(document).keypress(
  function(event){
    if (event.which == '13') {
	  $('.sku_search').trigger('click');
      event.preventDefault();
    }
});
/* code end for prevent form submit with enter key */

var cat_id = "<?php echo $catalogueId; ?>";
 $(".sku_search").click(function()
 {
   var user_id = <?php echo $cataData['userID']; ?>;
      var sku = $('.sku_no').val();
      var color = $('.product_img_name').val();
	  cat_id = $('#select_catalogue :selected').val();
      $.ajax({
             type: "POST",
             url:  "<?php echo site_url(); ?>/admin/accordian_search_admin", 
             data: {sku:sku, color:color ,cata_id:cat_id, user_id : user_id}, 
              success: 
                 function(data){
                  //console.log(data)
                     if(data == ''){
                         $('#replace_html').html("No Product Found");
                     }
                     $('#replace_html').html(data);
                 }
          });
 });
 
 	 $(document).ready(function()
	 {
	 	var val = $(".active").attr("data-value");
	 	var x ="";
	 	if(val){
	 		x = val;
	 	} else {
		    x = 1;
		}
		console.log("value1="+x);
		$(".custom_add_more_btn").click(function(e)
		{
			console.log("value="+x);
			var end = 500;
			if(x < end)
			{
				x++;
				$( $( "#my_table_id > tbody" ).last() ).after('<tbody class="custom_display_select_val'+x+' custom_room_cls" style="border-top:0px;" ondrop="drop(event)" ondragover="allowDrop(event)"><tr class="product_room_cls"><th class="room_lab_cls">Room<span class="asterisk">*</span></th><th><input type="text" name="roomlabel[]" class="comm_room_cls room_label_cls'+x+'" data-attr="'+x+'" onclick="add_active_clas('+x+');" id="roomlabel" style="width: 84px;"><input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="'+x+'"><div class="err_roomlabel" style="font-weight: normal;"></div></th><th></th><th></th><th><button type="button" class="btn btn-default custom_remove_more_btn" onclick="remove_add_more_div('+x+');" data-attr="'+x+'">-</button></th></tr></tbody>');
			}	
		});
	 });
	function remove_add_more_div(cnt){
	   var cost = [];
	    var weight = [];
	    var quantity = [];
	    $("input[name='product_cost" +cnt+ "[]']").map( function(key)
	    {
	    	cost.push($(this).val()); 
		})
		$("input[name='product_weight" +cnt+ "[]']").map( function(key)
	    {
	    	weight.push($(this).val()); 
   		})
   		$("input[name='product_quantity" +cnt+ "[]']").map( function(key)
	    {
	    	quantity.push($(this).val()); 
   		})	 
 		var costSum = sum(cost,quantity);
 		var weightSum = sum(weight,quantity);

 		console.log(costSum);
 		console.log(weightSum);
 
		var cartTotal = $(".custom_all_product_total").html();
		cartTotal = cartTotal.replace("$", "");
		
		var cartWeight = $(".cart_product_weight").val().replace("lbs","");

		var finalCartTotal = parseFloat(cartTotal - costSum); 

		var finalCartWeight = parseFloat(cartWeight - weightSum); 

 		$(".custom_all_product_total").html("$"+finalCartTotal.toFixed(2));
		$(".custom_all_product_weights").html(finalCartWeight+" lbs");
  		// $(".custom_display_select_val"+1).addClass("active");
		$(".all_cart_total").val(finalCartTotal);
		$(".cart_product_weight").val(finalCartWeight+" lbs");

		jQuery(".custom_display_select_val"+cnt).remove();
		edit_quote_form_submit();
		if(cartTotal == 0){
			jQuery(".custom_room_cls").addClass('active');
		} 
		
		var has_class_active = $("tbody").hasClass("active");
		if(has_class_active == false){
			//jQuery(".custom_display_select_val1").addClass('active');
			$( "#my_table_id > tbody" ).last().addClass('active');
		}		
	}	
	function sum(input,quan){
		if (toString.call(input) !== "[object Array]")
			return false;
		var total =  0;
		for(var i=0;i<input.length;i++)
		{                  
			if(isNaN(input[i])){
			continue;
		}
			total += Number(input[i] * quan[i]);
		}
		return total;
	}
	function add_active_clas(cnt)
	{
		$(".custom_room_cls").removeClass("active");
		$(".comm_room_cls").removeClass("selected_room_cls");
		$(".custom_display_select_val"+cnt).addClass("active");
		$(".room_label_cls"+cnt).addClass("selected_room_cls");
	}
	$(document).on('change', 'select.select_catalogue', function() {
      var selectedCatalogue = $(this).children("option:selected").val();
      var selectedCatalogueName = $(this).children("option:selected").html();
	  var user_id = $('.custom_product_img_cls1').attr('data-affid');
  	  var url = "<?php echo base_url(); ?>admin/get_door_colors_ajax_req";
  	  var img_path = "<?php echo base_url(); ?>assets/admin/cabinet_img";
      $.ajax({
             url:url,
             type:'POST',
             dataType:'json',
             data:{catalouge:selectedCatalogue, user_id:user_id},
             success: function (data) { 
             	//$('#replace_door_colors').html('');
             	$('#replace_door_colors').html(data.door_data);
             	$('.custom_img_url_cls ').attr('src',img_path+"/"+data.selected_door_img);
             	$('.product_img_src ').val(img_path+"/"+data.selected_door_img);
             	$('.custom_img_name_cls').html(data.selected_door_label);
             	$('.product_img_name').val(data.selected_door_label);
             	$('.catalgue_name').html(selectedCatalogueName);
				get_door_color_cabinets(data.selected_door_label, selectedCatalogue, user_id);
             },
             error:
                function (data) {
                    //display any unhandled error
             }
       });

    });
	
	
	
 $(document).on('click', '.custom_product_img_cls1', function() { 
    var user_id = $(this).attr('data-affid');
	var img_name = $(this).attr('data-attr');
	var img_url = $(this).attr('src');
	var cata_id = $('select.select_catalogue').children("option:selected").val();
	$('.custom_img_name_cls').html(img_name);
	$('.cab_color').html(img_name);
	$('.custom_img_url_cls').attr('src',img_url);
	
	
	$('.product_img_src').val(img_url);
	$('.product_img_name').val(img_name);

	get_door_color_cabinets(img_name, cata_id, user_id);

  });
  
  function get_door_color_cabinets(door, cata_id, user_id){
	  $.ajax({
			 type: "POST",
			 url:  "<?php echo site_url(); ?>/admin/accordian_search_admin", 
			 data: {name:door, cata_id:cata_id, user_id:user_id}, 
			  success: 
				 function(data){
					 if(data == ''){
						 $('#replace_html').html("No Product Found");
					 }
					 $('#replace_html').html(data);
				 }

		});  
}
  
	
			

</script>
<?php
                    if($room_data){
                     $replaceString = array('"',']','[','lbs');
                     $finalCartWeight = str_replace($replaceString,'', $quote_data["cart_product_weight"]);
                     $all_total = 0;
                     $all_weight = 0;
                        $new_room_data = $room_data;
                        $room_data = json_decode($room_data);
                        $x = 1; ?>
                        <script>
                        var room_data = '<?php echo $new_room_data; ?>';
						
                        var room_arr = [];
                        var i=0;
                         $.each(JSON.parse(room_data), function(ind, val){
                           room_arr[i] = ind;
                           i++
                          }); 
                         var length = room_arr.length;
						 
                        </script>
                        <?php 
                        foreach($room_data as $key => $val)
                        { ?>
                           <script>

                           var x = "<?php echo $x; ?>";
                           var room = "<?php echo $key; ?>";
						   
						    $('.custom_display_select_val'+x+' #roomlabel').val(room);  
                            $(".custom_room_cls").removeClass("active");
                            $(".custom_display_select_val"+x).addClass("active");
                                  
                            
                           x++;
						   
                          if(x == length+1){
                
                          } else {
                            $($( "#my_table_id > tbody" ).last() ).after('<tbody data-value="'+x+'" class="custom_display_select_val'+x+' custom_room_cls" style="border-top:0px;" ondrop="drop(event)" ondragover="allowDrop(event)"><tr class="product_room_cls"><th class="room_lab_cls">Room<span class="asterisk">*</span></th><th><input type="text" name="roomlabel[]" data-attr="'+x+'" class="comm_room_cls room_label_cls'+x+'" onclick="add_active_clas('+x+');" id="roomlabel" style="width: 84px;"><input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="'+x+'"><div class="err_roomlabel" style="font-weight: normal;"></div></th><th></th><th></th><th><button type="button" class="btn btn-default custom_remove_more_btn" onclick="remove_add_more_div('+x+');" data-attr="'+x+'">-</button></th></tr></tbody>');
                          }
                           </script>
                           <?php
                           $sku_val = $val->product_sku;
                           $weight_val = $val->product_weight;
                           $cost_val = $val->product_cost;
                           $product_ids = $val->product_ids;
                           $cabinets_id_val = $val->product_cabinets_id;
                           $checkbox_val1 = $val->checkbox_val1;
                           $checkbox_val2 = $val->checkbox_val2;
                           $cabinet_name = $val->product_name;
                           $cabinet_quantity = $val->product_quantity;
                           $cabinet_color = $val->product_cabinets_color;
                           $cabinet_description = $val->product_cabinets_description; 
                           $cabinet_tot_quantity = $val->product_tot_quantity; 
                           $cabinet_tot_price = $val->product_tot_price; 
                           $product_actual_price = $val->product_actual_price; 
                           $product_details = $val->product_details;
                           $add_pro_ids_room_wise = $val->add_pro_ids_room_wise;
                           $parent_door_price = $val->parent_door_price;
                           $parent_door_factor = $val->parent_door_factor;
                           $representative_door_price = $val->representative_door_price;
                           $representative_door_factor = $val->representative_door_factor;
                           $user_door_factor = $val->user_door_factor;
                           $sel_catalogue_name = $val->sel_catalogue_name;
                           $product_assemble_cost = $val->product_assemble_cost;
						   $product_note = $val->product_note;
						   
                           $count_sku = is_array($sku_val) ? count($sku_val) : 0;
                           $cart_product = array();
                           ini_set("display_errors", 1);
                           for($i=0;$i<$count_sku;$i++)
                           {
                              $cart_product[$i]['sku'] = $sku_val[$i];
                              $cart_product[$i]['weight'] = (float)$weight_val[$i];
                              $cart_product[$i]['cost'] = (float)$cost_val[$i];
                              $cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
                              $cart_product[$i]['cabinet_name'] = $cabinet_name[$i];
                              $cart_product[$i]['cabinet_quantity'] = (int)$cabinet_quantity[$i];
                              $cart_product[$i]['cabinet_color'] = $cabinet_color[$i];
                              $cart_product[$i]['cabinet_description'] = $cabinet_description[$i];
                              $cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
                              $cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
                              $cart_product[$i]['cabinet_tot_quantity'] = (int)$cabinet_tot_quantity[$i];
                              $cart_product[$i]['cabinet_tot_price'] = (float)$cabinet_tot_price[$i];
                              $cart_product[$i]['product_actual_price'] = (float)$product_actual_price[$i];
                              $cart_product[$i]['product_details'] = $product_details[$i];
                              $cart_product[$i]['add_pro_ids_room_wise'] = $add_pro_ids_room_wise[$i];
                              $cart_product[$i]['parent_door_price'] = (float)$parent_door_price[$i];
                              $cart_product[$i]['parent_door_factor'] = $parent_door_factor[$i];
                              $cart_product[$i]['representative_door_price'] = (float)$representative_door_price[$i];
                              $cart_product[$i]['representative_door_factor'] = $representative_door_factor[$i];
                              $cart_product[$i]['user_door_factor'] = $user_door_factor[$i];
                              $cart_product[$i]['sel_catalogue_name'] = $sel_catalogue_name[$i];
                              $cart_product[$i]['product_assemble_cost'] = (float)$product_assemble_cost[$i];
                              $cart_product[$i]['product_ids'] = $product_ids[$i];
							  $cart_product[$i]['product_note'] = $product_note[$i];
                           }
                           
                           foreach($cart_product as $cart_product1)
                           {
                              $all_total = $all_total + $cart_product1['cost'];
                              $all_weight = $all_weight + $cart_product1['weight'];
                              $q1= $db->table('cabinets_product')
								   ->where('sku', $cart_product1['sku'])
								   ->get();
                              $results = $q1->getRowArray();
							  $isStockCheck = isStockCheck($cart_product1['sel_catalogue_name']);
							  if($isStockCheck == 1){
								  $isStockCheckTrue = 1;
							  }	  
                              ?>
                                   <script>
                                    var room_counter = "<?php echo $x; ?>";
                                    var sku = "<?php echo $cart_product1['sku']; ?>";
                                    var weight = "<?php echo $cart_product1['weight']; ?>";
                                    var cost = "<?php echo $cart_product1['cost']; ?>";
                                    var cabinet_id = "<?php echo $cart_product1['cabinets_id']; ?>";
                                    var checkbox_val1 = "<?php echo $cart_product1['checkbox_val1']; ?>";
                                    var checkbox_val2 ="<?php echo $cart_product1['checkbox_val2']; ?>";
                                    var cabinet_label = "<?php echo $cart_product1['cabinet_name']; ?>";
                                    var cabinet_label_show = "<?php echo $cart_product1['cabinet_name']; ?>";
                                    var mod_color = "<?php echo $cart_product1['cabinet_color']; ?>";
                                    var cabinet_description = "<?php echo $cart_product1['cabinet_description']; ?>";
                                    var cabinet_details = "<?php echo $cart_product1['product_details']; ?>";
                                    var add_pro_ids_room_wise = "<?php echo $cart_product1['add_pro_ids_room_wise']; ?>";
                                    var cabinet_tot_quantity = "<?php echo $cart_product1['cabinet_tot_quantity']; ?>";
                                    var cabinet_tot_price = "<?php echo $cart_product1['cabinet_tot_price']; ?>";
                                    var parent_door_price = "<?php echo $cart_product1['parent_door_price']; ?>";
                                    var parent_door_factor = "<?php echo $cart_product1['parent_door_factor']; ?>";
                                    var representative_door_price = "<?php echo $cart_product1['representative_door_price']; ?>";
                                    var representative_door_factor = "<?php echo $cart_product1['representative_door_factor']; ?>";
                                    var user_door_factor = "<?php echo $cart_product1['user_door_factor']; ?>";
                                    var sel_catalogue_name = "<?php echo $cart_product1['sel_catalogue_name']; ?>";
                                    var cost_side = "<?php echo $cart_product1['product_actual_price']; ?>";
                                    var assembleCost = "<?php echo $cart_product1['product_assemble_cost']; ?>";
                                    var product_ids = "<?php echo $cart_product1['product_ids']; ?>";
                                    var product_note = "<?php echo $cart_product1['product_note']; ?>";
                                    var pro_tot_qty = parseInt(cabinet_tot_quantity);
                                    var pro_tot_price = parseFloat(cabinet_tot_price);
                                        cabinet_label_show = cabinet_label_show.split('%34%').join('"');
             							cabinet_label_show = cabinet_label_show.split("%39%").join("'");

            
                                    
                                    $('.active.custom_room_cls').append("<tr><td><label class='container_chk_lbl'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val1'] == 1) ? 'checked' : '';?>  onchange='checkbox_val1(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val1"+room_counter+"[]' value="+checkbox_val1+"><span class='checkmark'></span></label><label class='container_chk_lbl_01'><input type='checkbox' <?php echo  ($cart_product1['checkbox_val2'] == 1) ? 'checked' : '';?>  onchange='checkbox_val2(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val2"+room_counter+"[]' value="+checkbox_val2+"><span class='checkmark'></span></label></td><td>"+sku+
"</td><td>"+mod_color+" - "+sku+" - "+cabinet_label_show+"</td><td>"+weight+" lbs</td><td>$"+cost+"</td><td class='tot_pro_cost_"+sku+"'>$"+pro_tot_price.toFixed(2)+"</td><td>1<input type='hidden' data-id='"+sku+"' data-pro-cost='"+cost+"' data-pro-qty='"+pro_tot_qty+"' data-pro-weight='"+weight+"' class='pro_quantity_"+sku+" inpu-quant' maxlength='3' name='product_quantity"+room_counter+"[]' readonly value='<?php echo $cart_product1['cabinet_quantity']; ?>' size='2'  data-old-qty='<?php echo $cart_product1['cabinet_quantity']; ?>'></td><td><a href='javascript:void(0);' data-sku='"+sku+" 'data-cost='"+cost+"'data-weight='"+weight+"' class='custom_cart_remove_cls_"+sku+"' onclick='deletePro(sku)' ><i class='fa fa-times'></i></a></td><input type='hidden' name='product_sku"+room_counter+"[]' value='"+sku+"'><input type='hidden' name='product_weight"+room_counter+"[]' value='"+weight+"'><input type='hidden' name='product_name"+room_counter+"[]' value='"+cabinet_label+"'><input type='hidden' name='product_cost"+room_counter+"[]' class='select_product_cost' value='"+cost+"'><input type='hidden' name='product_count_cost"+room_counter+"[]' class='select_product_cost1' value='"+cost+"'><input type='hidden' name='product_cabinets_id"+room_counter+"[]' value='"+cabinet_id+"'><input type='hidden' name='product_tot_quantity" + room_counter + "[]' value='" + cabinet_tot_quantity + "'><input type='hidden' class='product_tot_price_"+sku+"' name='product_tot_price" + room_counter + "[]' value='" + pro_tot_price.toFixed(2) + "'><input type='hidden' name='product_actual_price" + room_counter + "[]' value='" + cost_side + "'><input type='hidden' name='product_details" + room_counter + "[]' value='" + cabinet_details + "'><input type='hidden' name='parent_door_price" + room_counter + "[]' value='" + parent_door_price + "'><input type='hidden' name='parent_door_factor" + room_counter + "[]' value='" + parent_door_factor + "'><input type='hidden' name='representative_door_price" + room_counter + "[]' value='" + representative_door_price + "'><input type='hidden' name='representative_door_factor" + room_counter + "[]' value='" + representative_door_factor + "'><input type='hidden' name='user_door_factor" + room_counter + "[]' value='" + user_door_factor + "'><input type='hidden' name='sel_catalogue_name" + room_counter + "[]' value='" + sel_catalogue_name + "'><input type='hidden' name='add_product_ids[]' value='" + add_pro_ids_room_wise + "'><input type='hidden' name='product_cabinets_color"+room_counter+"[]' value='"+mod_color+"'><input type='hidden' name='product_cabinets_description"+room_counter+"[]' value='"+cabinet_description+"'><input type='hidden' name='product_assemble_cost"+ room_counter +"[]' value='" + assembleCost + "'><input type='hidden' name='product_ids"+room_counter+"[]' value='"+product_ids+"'><input type='hidden' name='product_note"+room_counter+"[]' value='"+product_note+"'></tr>");

      var quote_pro_quan = $(".pro_quantity_"+sku+"").val();
      var total = $(".custom_all_product_total").text();
      total = total.replace("$", "");
      var all_product_total = parseFloat(cost * quote_pro_quan) + parseFloat(total);
      $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
      $(".all_cart_total").val(all_product_total);
      
      var weights = $(".custom_all_product_weights").text();
      var all_product_weights = parseInt(weight  * quote_pro_quan) + parseInt(weights);
      $(".custom_all_product_weights").html(all_product_weights+" lbs");
      $(".cart_product_weight").val(all_product_weights+" lbs");

               /* function deletePro(sku){
                 	alert('hii');*/
                $(".custom_cart_remove_cls_" + sku + "").on('click', function() {	
	                $(".custom_cart_remove_cls_" + sku + "").prop('disabled', true);
	                
	                var sku = $(this).attr('data-sku');
	                var quan = $(".pro_quantity_"+sku+"").val();

	                // Cart Total Calculation
	                var cost1 = $(this).attr('data-cost');
	                var update_cost = parseFloat(cost1 * quan);
	         

	                var cartTotal = $(".custom_all_product_total").html();
	                cartTotal = cartTotal.replace("$", "");
	                var finalCartTotal = parseFloat(cartTotal - update_cost);
	                $(".custom_all_product_total").html("$"+finalCartTotal.toFixed(2));
	                $(".all_cart_total").val(finalCartTotal.toFixed(2));

	                //Weight calculation
	                
	                var weight = $(this).attr('data-weight');
	                var update_weight = parseInt(weight * quan);

	                console.log("weight="+weight);
	                console.log("update_weight="+update_weight);

	                var cartWeight = $(".cart_product_weight").val();
	                var finalCart = cartWeight.replace("lbs", "");
	                var finalCartWeight = parseFloat(finalCart - update_weight);

	                $(".custom_all_product_weights").html(finalCartWeight.toFixed(2)+" lbs");
	                $(".cart_product_weight").val(finalCartWeight.toFixed(2));
					
	                $(this).closest('tr').remove();
	                $('#cabinet-product-info-sku-' + sku).remove();
	                edit_quote_form_submit();
            	});

          </script> 
            
          <?php
       }
 $x++;   
 } 

} ?> 

<script>
function edit_quote_form_submit(){

	var url = "<?php echo base_url(); ?>admin/update_admin_edited_process";
	var data = $("#edit_quote_form").serialize();
	console.log(data);
	$.ajax({
	type : 'POST',
	url : url ,
	data: data,        
	success : function(data){	 
		 if(data == 1)
		 {
		   //console.log('Done');
		 } else {
		   //console.log('Error');
		 }
		
	}
	});
}
function checkbox_val1(obj)
	{
		if ( $(obj).is(':checked') ) {
			$(obj).next(".select_checkbox_val").val(1);
		}
		else {
			$(obj).next(".select_checkbox_val").val(0);
		}
		edit_quote_form_submit();	
	}
function checkbox_val2(obj)
{
	if ( $(obj).is(':checked') ) {
		$(obj).next(".select_checkbox_val").val(1);
	}
	else {
		$(obj).next(".select_checkbox_val").val(0);
	}
	edit_quote_form_submit();	
}

function checkValidationProcess(e)
{
	var roomlabel = $("#roomlabel").val();
	
	var cart_tot = $(".all_cart_total").val();
	$('.error_message').html('');
	var flag = 0;
	if(roomlabel == ""){
		$('.error_message').html('Please enter room label');
		flag =1;
	}
	if(cart_tot <= 0 || cart_tot == "" || cart_tot == "undefined" || cart_tot == "NaN"){
		$('.error_message').html('Your cart should not be empty.');
		flag =1;
	}
	
	if(flag==1){
		e.preventDefault();
	}
	else
	{
	   $('#edit_quote_form').submit();
	}	
     	
		
}

</script>