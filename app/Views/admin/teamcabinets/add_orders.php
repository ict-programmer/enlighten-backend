
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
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
   .custom_add_more_btn{ margin:0px 0px 0px 5px;}
   
   /**********19-08-2021**************/
   .assemble_cost_cls {
	margin: 1% 0 1% 1%;
	}
	.assemble_cost_cls .space_assemble_check {
	  display: inline-block;
	  width: 20px;
	}
	.space_right{margin-left: 10px !important;}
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

</style>
<?php
   /*$Affiliate = '';
   if(isset($affiliate_id))
   {
      $userID = $affiliate_id;
      $Affiliate = "Yes";
   }
   else
   {
      $userID = $_SESSION['logged_in']['userid'];
   }*/
   
   /*  Code start for save quote data to cart by rs(13-07-2020)  */
   $Affiliate = '';
      if(isset($affiliate_id))
      {
         $userID = $affiliate_id;
         $Affiliate = "Yes";
      }
      elseif($quote_data['affiliate_id'] > 0)
      { 
         $userID = $quote_data['affiliate_id'];
         $Affiliate = "Yes";
      }
      else
      {
         $userID = session()->get('logged_in')['userid'];
      }
   /* Code end for save quote data to cart by rs(13-07-2020)  */

      if($Affiliate == "Yes"){
         $users_affi_id = $userID;
      } else {
         $users_affi_id ="";
      }
	$db = \Config\Database::connect();
    $point_fact_qry = "SELECT `point_factor` FROM user_register WHERE id = " . $userID;
    $point_fact_row = $db->query($point_fact_qry);
    $point_fact_result = $point_fact_row->getResultArray();
    $point_factor = $point_fact_result[0]['point_factor'];

	$data['term_data'] = $db->table('user_register')
                        ->select('door_point_factor')
                        ->where('id', $userID)
                        ->get()
                        ->getRow()
                        ->door_point_factor;
   $decode_data = json_decode($data['term_data'], true);        
   $decode_data_2 = $decode_data[$catalogue_name];
   $js_data = json_encode($decode_data_2, true);


   $cataData['catalogueId'] = $catalogueId;
   $cataData['catalogue_name'] = $catalogue_name;

   $cat_delete_id = service('request')->getUri()->getSegment(3);
   if(service('request')->getUri()->getSegment(4)){
      $cat_aff_id = service('request')->getUri()->getSegment(4);
   } else {
      $cat_aff_id = "";
   }

	$result = $db->table('user_register')
             ->select('door_point_factor, parent_id')
             ->where('id', $userID)
             ->get()
             ->getResult();

      $data['term_data'] = $result[0]->door_point_factor;
      $data['parent_id'] = $result[0]->parent_id;

     $cus_rep_id = "";
     if(!empty($data['parent_id']) && $data['parent_id'] != 4){
			$result1 = $db->table('user_register')
              ->select('door_point_factor, parent_id')
              ->where('id', $data['parent_id'])
              ->get()
              ->getResult();
         if(isset($affiliate_id) || $quote_data['affiliate_id'] > 0) {
            if (!empty(session()->get('logged_in')['parent_id']) && session()->get('logged_in')['parent_id'] != 4) {
               $cus_rep_id = session()->get('logged_in')['parent_id'];
            } else {
               $cus_rep_id = session()->get('logged_in')['userid'];
            }
         } else {

            if(!empty($result1[0]->parent_id) && $result1[0]->parent_id != 4){
               $cus_rep_id = $result1[0]->parent_id;
            } else {
               $cus_rep_id = $data['parent_id'];
            }
         }   
      } else {
         $cus_rep_id = $userID;
      }

      $cus_parent_id = "";
      if(!empty($data['parent_id']) && $data['parent_id'] != 4 && $data['user_type'] != 'representatives'){
         $cus_parent_id = $data['parent_id'];
      } else {
         $cus_parent_id = "";
      }

      if(service('request')->getUri()->getSegment(4)){
         $logged_id_user = service('request')->getUri()->getSegment(4);
      } else {
         $logged_id_user = session()->get('logged_in')['userid'];
      } 
      $catalog_visibility =getVisibleCatalogForUser($logged_id_user); 
      if(in_array($catalogueId, $catalog_visibility)){

   ?>
<div class="content-wrapper custom_rightside_main_cls" style="min-height: 948px;">
   <!-- Main content -->
   <section class="content">
      <div class="row">
               
         <form action="<?php echo base_url(); ?>admin/insert_order_val" method="post" id="data_cart_form">
            <!-- left column -->
            <div class="col-md-12 custom_product_img_cls">
               <div class="box box-primary" style="float:left;padding: 8px 0 8px 0;">
                  <?php
                     if(!empty($doorImage)){
                     foreach($doorImage as $img){
                     ?>
                        <div class="cab_name_and_data_cls" >
                           <img data-attr="<?php echo $img['label'];?>" data-affid = "<?php echo $users_affi_id; ?>" src="<?php echo CABINET_IMG.$img['image'] ?>" class="custom_product_img_cls1" style="height:100px;width:auto;">
                           <div class="cab_name" style="margin:3px 0 0 0;"><?php echo $img['label'];?></div>
                        </div>

                  <?php } } else { ?>

                     
                  
                  <?php } ?>
               </div>
            </div>
            <div class="col-md-12 custom_product_select_val_cls">
               <div class="row">
                  <div class="col-md-3" style="padding-right:0;">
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
                                 <input type="hidden" name="product_img_name" class="product_img_name" value="<?php echo $doorImage[0]['label'];?>">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <!-- <div class="box-header">
                                 <h3 class="box-title">Inventory Formsssssssssss</h3>
                              </div>
                              <div class="box-body">
                                 <div class="form-group">
                                    <label for="exampleInputEmail1">Inventory</label>
                                    <input type="text" class="form-control inventory_val" name="inventory_val" placeholder="">
                                    <div class="err_inventory_val"></div>
                                 </div>
                              </div>
 -->                             
                           </div>
                        </div>
                        <div id='selected-cabinet-products-info'></div>
                     </div>
                  </div>
                  <div class="col-md-4"  style="padding-right:0;">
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
                      <?php echo view('admin/teamcabinets/accordian_data.php');?>
                  </div>
                  </div>
                  <div class="col-md-5">
                     <div class="box box-primary custom_order_product_description_cls custom_cart_main_cls" style="float:left;">
                        <div class="err_cart_tot" style="margin-left:2%"></div>          
                            <div class="form-inline job_and_room_add">
                              <p style="padding:5px 10px 0px 10px !important; margin:0px 0px 0px 0px !important;">
                                 <b>Step #1: Please enter Job Name and Room before selecting items from inventory.</b>
                              </p><br>
                              <span class="lab_job_name" style="margin-left:2%"><b>Job Name<span class="astirisk">*</span></b></span> <input type="text" name="job_name" class="job_name" value="<?php if(!empty($quote_data)){ echo $quote_data['job_name']; }?>">
                                <button type="button" class="btn btn-default custom_add_more_btn">+ ADD ROOM</button>
                                <span class="" style="float:right;"> <a href="<?php echo base_url(); ?>admin/clear_cart/<?php echo $cat_delete_id; ?>/<?php echo  $cat_aff_id; ?>"  onclick="return confirm('Are you sure you want to clear all the items in cart?');" class="btn btn-default" >Clear Cart</a></span>
                            </div>
                            <div class="err_job_name" style="font-weight: normal;"></div>
							<?php 
									 $ass_checked = "";
									 $ass_not_checked = "";
									 if($quote_data['is_assemble'] == 1)
									 { 
										$ass_checked = "checked";
									    $ass_not_checked = "";
									 } else if($quote_data['is_assemble'] == 2){
																			 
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
                        <table class="table table-bordered custom_cart_cls" id="my_table_id">
                
                           <tr>
                             <!--  <div class="col-12"><div class="form-row"><label class="lab_job_name">Job Name  
                              <input type="text" name="job_name" class="job_name"></label></div></div>
                              <div class="err_job_name" style="font-weight: normal;"></div>
                              <td colspan="8"><button type="button" style="" class="btn btn-default custom_add_more_btn">+ ADD ROOM</button></td>
                           -->
                           </tr> 
                           <tbody class="custom_display_select_val1 active custom_room_cls" ondrop="drop(event)" ondragover="allowDrop(event)" style="border-top:0px;">
                              <tr class="product_room_cls">
                                 <th>
                                    <label class="room_lab_cls">Room<span class="astirisk">*</span></label>
                                 </th>
                                 <th>
                                    <input type="text" name="roomlabel[]" data-attr="1" onclick="add_active_clas('1');" id="roomlabel" style="width: 84px;">
                                    <div class="err_roomlabel" style="font-weight: normal;"></div>
                                    <input type="hidden" name="roomlabel_id[]" id="roomlabel_id" value="1">
                                    <input type="hidden" name="catalogue_name" id="catalogue_name" value="<?php echo $catalogue_name; ?>">
                                 </th>
                              </tr>
                              <tr> 
                                 <th>Double Check Work</th>
                                <!--  <th></th> -->
                                 <th>Cabinet Name</th>
                                 <th>Cabinet Description</th>
                                 <!-- <th>Cabinet Color</th> -->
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
                                <!-- <th></th> -->
                                <th class="custom_all_product_weights">0 lbs</th>
                                <th></th>
                                <th class="custom_all_product_total">$0.00</th>                                 
                                <th></th>
                                <!-- <th></th> -->
                              </tr>
                           </tfoot>
                        </table>
                        <div class="err_cart_value_select" ></div>
                        <div class="form-inline formfield" >
                              <label style="margin-left:2%;" class="order_comment_cls"><b>Comment</b></label><textarea style="margin-left:1%; width:80%" rows="4" name="order_comment"  class="order_comment" maxlength="200" ><?php if(!empty($quote_data)){ echo $quote_data['order_comment']; }?></textarea>
                        </div>
                      
                        <input type="hidden" name="cart_product_weight" class="cart_product_weight" value="" >
                        <input type="hidden" name="last_catalogue" class="last_catalogue" value="<?php echo $catalogueId;?>" >
                        <input type="hidden" name="all_cart_total" class="all_cart_total" value="" >
                        <input type="hidden" name="cus_rep_id" class="cus_rep_id" id="cus_rep_id" value="<?php echo $cus_rep_id;?>" >
                        <input type="hidden" name="cus_parent_id" class="cus_parent_id" id="cus_parent_id" value="<?php echo $cus_parent_id;?>" >
                        <input type="hidden" name="quote_name" class="quote_name" id="quote_name" value="" >
                        <input type="hidden" name="save_quote_mod_btn" class="save_quote_mod_btn" id="save_quote_mod_btn" value="" >
						<input type="hidden" name="ship_quote_delivery_type" class="ship_quote_delivery_type" id="ship_quote_delivery_type" value="" >
                        <input type="hidden" name="ship_quote_liftgate_req" class="ship_quote_liftgate_req" id="ship_quote_liftgate_req" value="" >
                        <input type="hidden" name="ship_quote_unload_type" class="ship_quote_unload_type" id="ship_quote_unload_type" value="" >
						 <input type="hidden" name="ship_quote_type" class="ship_quote_type" id="ship_quote_type" value="" >
                        <!-- Code start for save quote data to cart by rs(13-07-2020) -->
                        <?php if(!empty($quote_data)){ ?>
                           <input type="hidden" name="ship_to_name" class="ship_to_name" id="ship_to_name" value="<?php echo $quote_data['ship_to_name']; ?>" >
                           <input type="hidden" name="ship_to_address" class="ship_to_address" id="ship_to_address" value="<?php  echo $quote_data['ship_to_address'];  ?>" >
                           <input type="hidden" name="ship_to_email" class="ship_to_email" id="ship_to_email" value="<?php echo $quote_data['ship_to_email']; ?>" >
                           <input type="hidden" name="ship_to_phone" class="ship_to_phone" id="ship_to_phone" value="<?php echo $quote_data['ship_to_phone'];  ?>" >
                           <input type="hidden" name="quote_saved_id" class="quote_saved_id" id="quote_saved_id" value="<?php echo $quote_data['quote_id'];  ?>" >
                           <input type="hidden" name="ship_to_city" class="ship_to_city" id="ship_to_city" value="<?php echo $quote_data['ship_to_city']; ?>" >
                           <input type="hidden" name="ship_to_county" class="ship_to_county" id="ship_to_county" value="<?php  echo $quote_data['ship_to_county'];  ?>" >
                           <input type="hidden" name="ship_to_country" class="ship_to_country" id="ship_to_country" value="<?php echo $quote_data['ship_to_country']; ?>" >
                           <input type="hidden" name="ship_to_zipcode" class="ship_to_zipcode" id="ship_to_zipcode" value="<?php echo $quote_data['ship_to_zipcode'];  ?>" >
                           <input type="hidden" name="ship_to_state" class="ship_to_state" id="ship_to_state" value="<?php echo $quote_data['ship_to_state'];  ?>" >
                           <?php } ?>
                        <!-- Code End for save quote data to cart by rs(13-07-2020) -->
                        <?php if($Affiliate) { ?>
                           <input type="hidden" name="affiliate_id" value="<?php echo $userID;?>" >                         
                        <?php } ?>
						<?php if(isset($quote_data['is_edit_stock'])&& !empty($quote_data['is_edit_stock'])){?>
						<input type="hidden" name="is_edit_stock" value="<?php echo $quote_data['is_edit_stock'];?>" >
						<input type="hidden" name="stock_check_id" value="<?php echo $quote_data['stock_check_id'];?>" >
						<?php } ?>
                     </div>

                     <div class="box-footer clearfix custom_cart_footer">

                        <button class="btn btn-default" id="print_btn" onclick="checkvalidation_process(event)" name="print_btn">Print</button>
                        <button class="btn btn-default" id="save_quote_btn" onclick="checkvalidation(event,'quote')" name="save_quote_btn">Save Quote</button>
                        <button class="btn btn-default" id="save_shipping_quote_btn" onclick="checkvalidation(event,'shipping')" name="save_shipping_quote_btn">Request Shipping Quote</button>
						<?php if(isset($quote_data['is_edit_stock']) && $quote_data['is_edit_stock'] == 2){?>
						 <button class="btn btn-default" id="stock_check_btn" onclick="checkvalidation(event,'isStockCheck')" name="stock_check_btn" style="display:none">Update Stock Check</button>
						<?php } else {?>
						 <button class="btn btn-default" id="stock_check_btn" onclick="checkvalidation(event,'isStockCheck')" name="stock_check_btn" style="display:none">Stock Check</button>
						<?php }?>
                        <button class="btn btn-default" id="process_order_btn" onclick="checkvalidation_process(event)" name="process_order_btn">Process Order</button>
                        <div id="leaveWarning">Please dont leave me!</div>
                       
                     </div>
                  </div>
               </div>
            </div>
         </form>
      </div>
      <!-- /.row -->
              

   </section>
   <!-- /.content -->

</div>
         <div class="modal fade" id="myQuoteModal" role="dialog">
              
                <div class="modal-dialog">
                
                  <!-- Modal content-->
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Please add your quote name</h4>
                    </div>
                    <div class="modal-body">
                     <b>Quote Name</b> : <input type ="text" value="<?php if(!empty($quote_data)){ echo $quote_data['quote_name']; }?>" name="quote_name_field" class="quote_name_field" id="quote_name_field" required>
                    <span style="margin-left:5px;" class="err_msg"></span>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-success" id="quote_save" data-dismiss="modal">Save</button>
                    </div>
                  </div>
                  
                </div>
            </div>

           <div class="modal fade" id="myShippingQuoteModal" role="dialog"> 
            <div class="modal-dialog">
               <div class="modal-content">
                 <div class="modal-header">
                   <button type="button" class="close" data-dismiss="modal">&times;</button>
                   <h4 class="modal-title">Please enter shipping information</h4>
                 </div>
                 <div class="modal-body">
					 <span style="color:red" class="err_msg_shipping"></span>
					 
					 <div class="form-group">
					  <label><b>Shipping Quote Name:</b><span class="asterisk">*</span></label> 
					  <input type ="text" value="" name="shipping_quote_name_field" class="form-control" id="shipping_quote_name_field" required>
					  </div>
					   <div class="form-group">
					 <label for="delivery_type">Delivery Type:</label><br>
					 <input type="radio" id="commercial" name="delivery_type" value="commercial">
					 <label for="commercial" style="font-weight:normal;">Commercial</label>
					 <input type="radio" id="residential" name="delivery_type" value="residential" style="margin-left:15px;">
					 <label for="residential" style="font-weight:normal;">Residential</label>
					 </div>
					 
					  <div class="form-group">
					 <label for="liftgate_required">Will you require Liftgate?</label><span class="asterisk">*</span><br>
					 <input type="radio" id="yes" name="liftgate_required" value="yes">
					 <label for="yes" style="font-weight:normal;">Yes</label>
					 <input type="radio" id="no" name="liftgate_required" value="no" style="margin-left:15px;">
					 <label for="no" style="font-weight:normal;">No</label>
					 
			
					 
					 
					 </div>
					 
					  <div class="form-group">
					 <label for="unload_type">How will you unload?</label><span class="asterisk">*</span><br>
					 <input type="radio" id="by_hand" name="unload_type" value="by_hand">
					 <label for="by_hand" style="font-weight:normal;">By Hand</label>
					 <input type="radio" id="lift" name="unload_type" value="forklift" style="margin-left:15px;">
					 <label for="by_lift" style="font-weight:normal;">By ForkLift </label>
					</div>
					 
					<div class="form-group term_n_cond_div" style="display:none;">
					 <label for="unload_type">Terms & Conditions for unload by hand:</label><br>
					 <div class="terms_and_conditions">
					 <?php
						$content = getShipQuotePopUpData('site_config','option_value as content','ship_quote_terms_and_condition');
						echo "<p>".$content."</p>";
						?>
					 </div>
					 </div>
				 </div>
                 <div class="modal-footer">
                   <button type="button" class="btn btn-success" id="shipping_quote_save" data-dismiss="modal">Save</button>
                 </div>
               </div>
               
            </div>
         </div>

         <div class="modal fade" id="myShippingConfirmModal" role="dialog"> 
             <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Shipping Quote Request Confirmation</h4>
                  </div>
                  <div class="modal-body">
                   <?php
                    $contentpop = getShipQuotePopUpData('manage_other_page_contents','page_content as content','shipping_pop_up');
                    echo "<p>".$contentpop."</p>";
                    ?>
                 </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick ="openMyShippingQuoteModel()" data-dismiss="modal">Yes</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
                  </div>
                </div>
             </div>
          </div>
		  
		  <div class="modal fade" id="myStockCheckShippingConfirmModal" role="dialog"> 
             <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Stock Check Shipping Confirmation</h4>
                  </div>
                  <div class="modal-body">
                   <?php
                    $contentpop = getShipQuotePopUpData('manage_other_page_contents','page_content as content','stock_check_shipping_pop_up');
                    echo "<p>".$contentpop."</p>";
                    ?>
                 </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick ="openMyStockCheckShippingQuoteModel('required')" data-dismiss="modal">Yes</button>
                    <button type="button" class="btn btn-danger" onclick ="openMyStockCheckShippingQuoteModel('no_reqiured')" data-dismiss="modal">No</button>
                  </div>
                </div>
             </div>
          </div>
		  
		  <div class="modal fade" id="myStockCheckShippingQuoteModal" role="dialog"> 
            <div class="modal-dialog">
               <div class="modal-content">
                 <div class="modal-header">
                   <button type="button" class="close" data-dismiss="modal">&times;</button>
                   <h4 class="modal-title">Please enter shipping information for stock check</h4>
                 </div>
                 <div class="modal-body">
					 <span style="color:red" class="err_msg_shipping"></span>
					 
					 <div class="form-group">
					 <label for="delivery_type">Delivery Type:</label><br>
					 <input type="radio" id="commercial" name="delivery_type" value="commercial">
					 <label for="commercial" style="font-weight:normal;">Commercial</label>
					 <input type="radio" id="residential" name="delivery_type" value="residential" style="margin-left:15px;">
					 <label for="residential" style="font-weight:normal;">Residential</label>
					 </div>
					 
					 <div class="form-group">
					 <label for="liftgate_required">Will you require Liftgate?</label><span class="asterisk">*</span><br>
					 <input type="radio" id="yes" name="liftgate_required" value="yes">
					 <label for="yes" style="font-weight:normal;">Yes</label>
					 <input type="radio" id="no" name="liftgate_required" value="no" style="margin-left:15px;">
					 <label for="no" style="font-weight:normal;">No</label>
					 </div>
					 
					 <div class="form-group">
					 <label for="unload_type">How will you unload?</label><span class="asterisk">*</span><br>
					 <input type="radio" id="by_hand" name="unload_type" value="by_hand">
					 <label for="by_hand" style="font-weight:normal;">By Hand</label>
					 <input type="radio" id="lift" name="unload_type" value="forklift" style="margin-left:15px;">
					 <label for="by_lift" style="font-weight:normal;">By ForkLift </label>
					</div>
					 
					<div class="form-group term_n_cond_div" style="display:none;">
					 <label for="unload_type">Terms & Conditions for unload by hand:</label><br>
					 <div class="terms_and_conditions">
					 <?php
						$content = getShipQuotePopUpData('site_config','option_value as content','ship_quote_terms_and_condition');
						echo "<p>".$content."</p>";
						?>
					 </div>
					 </div>
				 </div>
                 <div class="modal-footer">
                   <button type="button" class="btn btn-success" id="stock_check_shipping_quote_save" data-dismiss="modal">Save</button>
                 </div>
               </div>
               
            </div>
         </div>
<?php } else { ?> 
<div class="content-wrapper custom_rightside_main_cls" style="min-height: 948px;">
   <section class="content">
      <div class="row">
         <p>Currently you are not allowed for catalog access.</p>
      </div>   
   </section>   
</div>      
<?php } ?> 

<style type="text/css">
   #leaveWarning {
  background-color: #f00;
  display: none;
  text-align: center;
  top: 0;
  padding: 38px;
  position: fixed;
  width: 100%;
  z-index: 42;
}

</style>
<script type="text/javascript">

$( "#quote_save" ).on( "click", function() {
   var subject = $('#quote_name_field').val();
   if(subject.trim() == '' ){
      $('.err_msg').html('<span style="color:red;">Please enter your quote name.</span>');
        $('#quote_name_field').focus();
        return false;
    } else {
   var value = $('#quote_name_field').val();
   $("#quote_name").val(value);
   $("#save_quote_mod_btn").val("save_quote_mod_btn");
   $( "#data_cart_form" ).submit();
}
});

$( "#shipping_quote_save" ).on( "click", function() {
	var errors = new Array();
   var subject = $('#shipping_quote_name_field').val();
    if(subject.trim() == '' || $('input[type=radio][name=delivery_type]:checked').length == 0 || $('input[type=radio][name=liftgate_required]:checked').length == 0 || $('input[type=radio][name=unload_type]:checked').length == 0){
	  $('.err_msg_shipping').html("Please fill the required fields.");
	  return false;
	} else {
	   var value = $('#shipping_quote_name_field').val();
	   var delivery_type = $('input[name="delivery_type"]:radio:checked').val();
	   var liftgate_required = $('input[name="liftgate_required"]:radio:checked').val();
	   var unload_type = $('input[name="unload_type"]:radio:checked').val();
	   $("#quote_name").val(value);
	   $("#save_quote_mod_btn").val("save_shipping_quote_mod_btn");
	   $("#ship_quote_delivery_type").val(delivery_type);
	   $("#ship_quote_liftgate_req").val(liftgate_required);
	   $("#ship_quote_unload_type").val(unload_type);
	   $( "#data_cart_form" ).submit();
	}
});


$('input[type=radio][name=unload_type]').change(function() {
    if (this.value == 'by_hand') {
        $('.term_n_cond_div').css('display','block');
    }
    else{
        $('.term_n_cond_div').css('display','none');
      
    }
});	

function openMyShippingQuoteModel(){
   $('#myShippingQuoteModal').modal('show');
} 

function openMyStockCheckShippingQuoteModel(type){
    if(type == "required"){
		$('#myStockCheckShippingQuoteModal').modal('show');
	} else {
		$("#ship_quote_type").val("");
		$("#save_quote_mod_btn").val("is_stock_check");
		$( "#data_cart_form" ).submit();
	}	
}

$( "#stock_check_shipping_quote_save" ).on( "click", function() {
    var errors = new Array();
    if($('input[type=radio][name=delivery_type]:checked').length == 0 || $('input[type=radio][name=liftgate_required]:checked').length == 0 || $('input[type=radio][name=unload_type]:checked').length == 0){
	  $('.err_msg_shipping').html("Please fill the required fields.");
	  return false;
	} else {
	   var delivery_type = $('input[name="delivery_type"]:radio:checked').val();
	   var liftgate_required = $('input[name="liftgate_required"]:radio:checked').val();
	   var unload_type = $('input[name="unload_type"]:radio:checked').val();
	   $("#save_quote_mod_btn").val("is_stock_check");
	   $("#ship_quote_type").val("stockcheckshippingquote");	   
	   $("#ship_quote_delivery_type").val(delivery_type);
	   $("#ship_quote_liftgate_req").val(liftgate_required);
	   $("#ship_quote_unload_type").val(unload_type);
	   $( "#data_cart_form" ).submit();
	}
}); 
 

/* code for prevent form submit with enter key */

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
      var sku = $('.sku_no').val();
      var color = $('.product_img_name').val();

      $.ajax({
             type: "POST",
             url:  "<?php echo site_url(); ?>/admin/accordian_search", 
             data: {sku:sku, color:color, cata_id:cat_id}, 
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
</script>