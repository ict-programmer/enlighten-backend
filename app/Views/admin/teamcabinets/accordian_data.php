<style type="text/css">
.tr_red {color:#dc3545;}
.filter_data {background: #FFF;height: auto;max-height: 615px;}
</style>
<?php
$db = \Config\Database::connect();
$Affiliate = '';
if(!empty($affiliate_id))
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
        $point_fact_qry = "SELECT `point_factor` FROM user_register WHERE id = ?";
        $point_fact_row = $db->query($point_fact_qry, [$userID]);
        $point_fact_result = $point_fact_row->getRowArray();
        $point_factor = $point_fact_result['point_factor'];

		$query = $db->table('user_register')
			->select('door_point_factor, parent_id')
			->where('id', $userID)
			->get();
        $result = $query->getResult();
        $data['term_data'] = $result[0]->door_point_factor;
        $data['parent_id'] = $result[0]->parent_id;


        if(!empty($data['parent_id']) && $data['parent_id'] != 4){
			$query = $db->table('user_register')
				->select('door_point_factor, parent_id')
				->where('id', $data['parent_id'])
				->get();
            $result = $query->getResult();
            $data['parent_term_data'] = $result[0]->door_point_factor;
            $data['parent_parent_id'] = $result[0]->parent_id;
        } else {
            $data['parent_term_data'] ="";
            $data['parent_parent_id'] = "";
        }

        if(!empty($data['parent_parent_id']) && $data['parent_parent_id'] != 4){
			$query = $db->table('user_register')
				->select('door_point_factor, parent_id')
				->where('id', $data['parent_parent_id'])
				->get();
            $result = $query->getResult();
            $data['represent_term_data'] = $result[0]->door_point_factor;
        } else {
            $data['represent_term_data'] ="";
        }


        $decode_data = json_decode($data['term_data'], true);
        $decode_data_2 = $decode_data[$catalogue_name];
        $js_data = json_encode($decode_data_2);
		$request = \Config\Services::request();
        $sku = $request->getPost('sku');
        $color = $request->getPost('color');
        if ($request->isAJAX() && !empty($sku)) { ?>
       
                
                  <?php
                  $cata_id = $request->getPost('cata_id');
                 /* $results =  $this->db->select('*')->from('cabinets_product')->where("sku LIKE '%$sku%'")->get()->result_array();*/
                  $q1 = "SELECT * FROM cabinets_product WHERE sku LIKE ? AND cabinet_color = ? AND status = 1 AND catalogue = ?";
                  $query = $db->query($q1, ['%' . $sku . '%', $color, $cata_id]);
                  $results = $query->getResultArray();
                  if(empty($results)){
                     ?>
                     <div class="panel-body filter_data">
                     <div class="table-responsive tr_red">
                         No Product Found.
                     
                        <?php 
                     }   
                     else{
                        ?>
                        <div class="panel-body filter_data">
                        <div class="table-responsive">
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th>Cabinet Label</th>
                                 <th>SKU</th>
                                 <th>Description</th>
                                 <th>Weight</th>
                                 <th>Cost</th>
                                 <th>Qty </th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php 
                              foreach($results as $results1)
                                 {
                                    if($results1['image'])
                                       {
                                          $results1['image'] = site_url() . 'assets/admin/cabinet_img/'.$results1['image'];
                                       }
                                       else
                                          {
                                             $results1['image'] = site_url() . 'assets/admin/cabinet_img/no-image.png';
                                          }   
                                          ?>
                                          <tr>
<td class="custom_cabinets_select_cls" ondragstart="dragStart(event,'<?php echo $results1['label']; ?>',
'<?php echo $results1['weight']; ?>',
'<?php echo number_format($results1['cost'] * $point_factor, 2); ?>',
'<?php echo $results1['cabinets_name']; ?>',
'<?php echo $results1['cost']; ?>')" draggable="true" style="cursor: pointer;" data-sku="<?php echo $results1['sku']; ?>"
data-ass-cost="<?php echo $results1['assemble_cost']; ?>"
data-weight="<?php echo $results1['weight']; ?>"
data-cost1="<?php echo $results1['cost']; ?>"
data-cost="<?php echo number_format($results1['cost'], 2); ?>"
data-cabinet="<?php echo $results1['cabinets_name']; ?>"
data-label="<?php echo htmlentities($results1['label'],ENT_QUOTES); ?>"
data-description="<?php echo $results1['description']; ?>"
data-image="<?php echo $results1['image']; ?>"
data-cabinet-category="<?php echo $cabinet_category_name; ?>"
data-cabinetid ="<?php echo $results1['id']; ?>"
data-color ="Shaker Antique White"
data-qty ="<?php echo $results1['quantity']; ?>"
data-representative-point ='<?php echo $data['represent_term_data']; ?>'
data-parent-point ='<?php echo $data['parent_term_data']; ?>'
data-door-point =<?php echo $data['term_data']; ?>
>
<?php echo $results1['label']; ?>
</td>
<td>
<?php echo $results1['sku']; ?>
</td>
<td>
<?php echo $results1['sku']." - ".$results1['cabinet_color'];  ?>
</td>
<td><?php echo $results1['weight']; ?></td>
<td><?php echo $results1['cost']; ?></td>
<td><?php echo $results1['quantity']; ?></td>
</tr>

</tbody>
<?php } }?>
</table>
 </div>
</div>

<?php
}
else
{
?>
<div class="panel-group" id="accordion">

<?php
if(isset($_POST['cata_id'])){
    $cata_id = $name = $request->getPost('cata_id');
} else {
    $cata_id = $catalogueId;
}
$q1 = "SELECT * FROM cabinets_product WHERE cabinets_name = ? AND status = 1 AND catalogue = ?";
$query = $db->query($q1, [25, $cata_id]);
$results_3 = $query->getResultArray();
$color_name = $results_3[0]['label'];
if(isset($_POST['name'])){
$name = $request->getPost('name');
$catalogueId = $request->getPost('cata_id');
if ($request->isAJAX() && !empty($name)) {
   $color_name = $name;
}
else{

}
}
$q1 = "SELECT * FROM cabinets_name WHERE id != 25";
$query1 = $db->query($q1);
$results = $query1->getResultArray();
foreach($results as $results2)
{
$cabinet_category_name = $results2['cabinets_name'];
?>
<div class="panel panel-default">
<div class="panel-heading">
<h4 class="panel-title">
<a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $results2['id'];?>"><?php echo $results2['cabinets_name']; ?><i class="fa fa-fw fa-chevron-down" style="float:right"></i></a>
</h4>
</div>
<div id="collapse<?php echo $results2['id'];?>" class="panel-collapse collapse">
<div class="panel-body">
<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr>
<th>Cabinet Label</th>
<th>SKU</th>
<th>Description</th>
<th>Weight</th>
<th>Cost</th>
<th>Qty </th>
</tr>
</thead>
<tbody>
<?php
if(!empty($color))
{
    $q1 = "SELECT * from cabinets_product where cabinet_color='".$color."' and cabinets_name =".$results2['id']." and status = 1 and catalogue =".$cata_id;
}
else 
{
    $q1 = "SELECT * from cabinets_product where cabinet_color='".$color_name."' and cabinets_name =".$results2['id']." and status = 1 and catalogue =".$cata_id;
}
//$q1="SELECT * from cabinets_product where cabinets_name=".$results2['id'];
$query1 = $db->query($q1);
$results = $query1->getResultArray();
foreach($results as $results1)
{
if($results1['image'])
{
$results1['image'] = site_url() . 'assets/admin/cabinet_img/'.$results1['image'];
}
else
{
$results1['image'] = site_url() . 'assets/admin/cabinet_img/no-image.png';
}
?>
<tr>
<?php //echo number_format($results1['cost'] * $point_factor, 2); ?>
<td class="custom_cabinets_select_cls" ondragstart="dragStart(event,'<?php echo $results1['label']; ?>',
'<?php echo $results1['weight']; ?>',
'<?php echo number_format((float)$results1['cost'] * (float)$point_factor, 2); ?>',
'<?php echo $results1['cabinets_name']; ?>',
'<?php echo $results1['cost']; ?>')" draggable="true" style="cursor: pointer;" data-sku="<?php echo $results1['sku']; ?>"
data-ass-cost="<?php echo $results1['assemble_cost']; ?>"
data-weight="<?php echo $results1['weight']; ?>"
data-cost1="<?php echo $results1['cost']; ?>"
data-cost="<?php echo number_format((float)$results1['cost'], 2); ?>"
data-cabinet="<?php echo $results1['cabinets_name']; ?>"
data-label="<?php echo htmlentities($results1['label'],ENT_QUOTES); ?>"
data-description="<?php echo $results1['description']; ?>"
data-image="<?php echo $results1['image']; ?>"
data-cabinet-category="<?php echo $cabinet_category_name; ?>"
data-cabinetid ="<?php echo $results1['id']; ?>"
data-color ="Shaker Antique White"
data-qty ="<?php echo $results1['quantity']; ?>"
data-representative-point ='<?php echo $data['represent_term_data']; ?>'
data-parent-point ='<?php echo $data['parent_term_data']; ?>'
data-door-point =<?php echo $data['term_data']; ?>
>
<?php echo $results1['label']; ?>
</td>
<td>
<?php echo $results1['sku']; ?>
</td>
<td>
<?php echo $results1['sku']." - ".$results1['cabinet_color']; ?>
</td>
<td><?php echo $results1['weight']; ?></td>
<td><?php echo $results1['cost']; ?></td>
<td><?php echo $results1['quantity']; ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<?php } ?>
</div>
<?php 
}
?>

<script>
$(document).ready(function()
{
$( ".custom_cabinets_select_cls" ).dblclick(function() {
//alert($(this).attr("data-sku"));
// alert('testtttttttttttt');
  var room_text = $('.active #roomlabel').val();
  var job_name = $('.job_name').val();
  if (room_text == '') {
      //-->alert('Room Label Is Required'); 
      $(".active .err_roomlabel").html("");
      $(".err_roomlabel").html("");
      $(".active .err_roomlabel").append("<span style='color:red;font-size:12px;'>Required Field</span>");

  } else if(job_name == ''){
      $(".err_job_name").html("");
      $(".err_job_name").append("<span style='color:red;font-size:12px; padding:0px 10px 10px 10px;'>Please enter Job Name.</span>");

   } else {
      $(".active .err_roomlabel").html("");
      $(".err_roomlabel").html("");
      $(".err_job_name").html("");
	  
	    var new_cat_name = $(".catalgue_name").html();
          
		var is_stock_check = "";
		
		$.ajax({
		type: "POST",
		async: false,
		url:  "<?php echo site_url(); ?>/admin/is_stock_check", 
		data: {cat_name:new_cat_name},
		success: 
			function(data){
				if(data == 1)
				{
				   $('#stock_check_btn').show();
				} 
			}     
		});

/*var cabinet_id = $(this).attr("data-cabinetid");
var exist_val;
$.ajax({
type: "POST",
async: false,
url:  "<?php echo site_url(); ?>/admin/check_product_existence", 
data: {cabinet_id:cabinet_id}, 
//cache:false,
success: 
    function(data){
        console.log(data);
        if(data == 1)
        {
           exist_val = "exists";
        }
    }     
});*/

//if(exist_val != "exists"){

  var sku = $(this).attr("data-sku");
  var weight = $(this).attr("data-weight");
  var assembleCost = $(this).attr("data-ass-cost");
  var cost = $(this).attr("data-cost");
  var cost_new_side = $(this).attr("data-cost");
  cost = cost.replace(/,/g, '');
  cost_new_side = cost_new_side.replace(/,/g, '');
  var parent_cost = cost;
  var rep_cost = cost;
  var cost1 = $(this).attr("data-cost1");
  var cabinets_id = $(this).attr("data-cabinet");

  var cabinet_label = $(this).attr("data-label");
    cabinet_label = cabinet_label.split('"').join('%34%');
    cabinet_label = cabinet_label.split("'").join("%39%");
  var cabinet_label_show = $(this).attr("data-label");
  var cabinets_image = $(this).attr("data-image");
  var cabinets_description = $(this).attr("data-description");
  var cabinets_category = $(this).attr("data-cabinet-category");
  var cabinet_id = $(this).attr("data-cabinetid");
  var color = $('.custom_img_name_cls').html();
  var new_color = color.split(' ').join('_');
  //cabinet_label = cabinet_label.replace('\\','');
  var representative_point_data = $(this).attr("data-representative-point");
  var parent_point_data = $(this).attr("data-parent-point");
  var point_data = $(this).attr("data-door-point");

  console.log(representative_point_data);
  console.log("<br>");
  console.log(parent_point_data);
  console.log("<br>");
  console.log(point_data);

  var tot_pro_qty = $(this).attr("data-qty");
  var tot_qty = parseInt(tot_pro_qty);
  //var new_cat_name = $(".catalgue_name").html();
  var cat_name = new_cat_name.split(' ').join('_');
  var colorFactor = '';
  /*if(point_data){
  $.each(JSON.parse(point_data), function(index, value){
  if(index == new_color)
  {
  colorFactor = value;
  if(colorFactor){
  cost_2 = cost.replace(/,/g, '') * colorFactor.replace(/,/g, '');
  cost = cost_2.toFixed(2);
  } else {
  cost = cost 
  }
  }
  });
  }*/
  if(point_data) {
      $.each(JSON.parse(point_data), function(index, value) {
          if(index == cat_name){
              $.each(value, function(ind, val) { 
                  if (ind == new_color) {
                      colorFactor = val;
                      if (colorFactor) {
                          cost_2 = cost.replace(/,/g, '') * colorFactor.replace(/,/g, '');
                          cost = cost_2.toFixed(2);
                      } else {
                          cost = cost;
                      }
                  }
          });
         }     
      });
                     
  }

var parent_door_cost ="";
var colorFactor_parent ="";
 if(parent_point_data) {
    $.each(JSON.parse(parent_point_data), function(index_par, value_par) {
        if(index_par == cat_name){
            $.each(value_par, function(ind_par, val_par) { 
                if (ind_par == new_color) {
                    colorFactor_parent = val_par;
                    console.log("colorFactor_parent ="+colorFactor_parent);
                    if (colorFactor_parent == "" || colorFactor_parent == "null") {
                        parent_door_cost = parent_cost;
                    } else {
                        var par_cost_2 = parent_cost.replace(/,/g, '') * colorFactor_parent.replace(/,/g, '');
                        parent_door_cost = par_cost_2.toFixed(2);
                    }
                }
        });
       }     
    });
                   
}

var representative_door_cost ="";
var colorFactor_representative ="";
 if(representative_point_data) {
    $.each(JSON.parse(representative_point_data), function(index_rep, value_rep) {
        if(index_rep == cat_name){
            $.each(value_rep, function(ind_rep, val_rep) { 
                if (ind_rep == new_color) {
                    colorFactor_representative = val_rep;
                    console.log("colorFactor_representative ="+colorFactor_representative);
                    if (colorFactor_representative == "" || colorFactor_representative == "null") {
                        representative_door_cost = rep_cost;
                    } else {
                        var rep_cost_2 = rep_cost.replace(/,/g, '') * colorFactor_representative.replace(/,/g, '');
                        representative_door_cost = rep_cost_2.toFixed(2);
                    }
                }
        });
       }     
    });
                   
}

  var room_counter = $('.active.custom_room_cls #roomlabel').attr("data-attr");

  /* Start code by rs for cabinet description */
  var mod_color;
  if(color == "Sonoma White"){
  mod_color ="SMW";
  } else {
  var str = color;
  var matches = str.match(/\b(\w)/g); 
  mod_color = matches.join('');
  }
  /* End by rs for cabinet description */
   

  if(tot_qty > 0)
  {
  $('.active.custom_room_cls').append("<tr><td><label class='container_chk_lbl'><input type='checkbox' onchange='checkbox_val1(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val1"+room_counter+"[]' value='0'><span class='checkmark'></span></label><label class='container_chk_lbl_01'><input type='checkbox' onchange='checkbox_val2(this)'><input type='hidden' class='select_checkbox_val' name='checkbox_val2"+room_counter+"[]' value='0'><span class='checkmark'></span></label></td><td>"+sku+
  "</td><td>"+mod_color+" - "+sku+" - "+cabinet_label_show+"</td><td>"+weight+" lbs</td><td>$"+cost+"</td><td class='tot_pro_cost_"+sku+"'>$" + cost + "</td><td>1<input type='hidden' class='pro_quantity_"+sku+" readonly inpu-quant' maxlength='3' name='product_quantity" + room_counter + "[]' value='1' size='2' data-old-qty='1'></td><td><a href='javascript:void(0);' data-cost='"+cost+"'data-weight='"+weight+"' class='custom_cart_remove_cls_"+sku+"' ><i class='fa fa-times'></i></a></td><input type='hidden' name='product_sku"+room_counter+"[]' value='"+sku+"'><input type='hidden' name='product_ids"+room_counter+"[]' value='"+cabinet_id+"'><input type='hidden' name='product_weight"+room_counter+"[]' value='"+weight+"'><input type='hidden' name='product_name"+room_counter+"[]' value='"+cabinet_label+"'><input type='hidden' name='product_cost"+room_counter+"[]' class='select_product_cost' value='"+cost+"'><input type='hidden' name='product_count_cost"+room_counter+"[]' class='select_product_cost1' value='"+cost1+"'><input type='hidden' name='product_cabinets_id"+room_counter+"[]' value='"+cabinets_id+"'><input type='hidden' name='product_cabinets_color"+room_counter+"[]' value='"+color+"'><input type='hidden' name='product_tot_quantity" + room_counter + "[]' value='" + tot_qty + "'><input type='hidden' name='parent_door_price" + room_counter + "[]' value='" + parent_door_cost + "'><input type='hidden' name='parent_door_factor"+ room_counter +"[]' value='" + colorFactor_parent + "'><input type='hidden' name='representative_door_price" + room_counter + "[]' value='" + representative_door_cost + "'><input type='hidden' name='representative_door_factor"+ room_counter +"[]' value='" + colorFactor_representative + "'><input type='hidden' name='user_door_factor"+ room_counter +"[]' value='" + colorFactor + "'><input type='hidden' class='product_tot_price_"+sku+"' name='product_tot_price" + room_counter + "[]' value='" + cost + "'><input type='hidden' name='product_actual_price" + room_counter + "[]' value='" + cost_new_side + "'><input type='hidden' name='product_details"+ room_counter +"[]' value='" + cabinets_description + "'><input type='hidden' name='add_product_ids[]' value='" + cabinet_id + "'><input type='hidden' name='add_pro_ids_room_wise" + room_counter + "[]' value='" + cabinet_id + "'><input type='hidden' name='product_cabinets_description"+room_counter+"[]' value='"+mod_color+" - "+sku+" - "+cabinet_label+"'><input type='hidden' name='sel_catalogue_name"+ room_counter +"[]' value='" + new_cat_name + "'><input type='hidden' name='product_assemble_cost"+ room_counter +"[]' value='" + assembleCost + "'><input type='hidden' name='product_ids"+room_counter+"[]' value='"+cabinet_id+"'></tr>");



  $('#selected-cabinet-products-info').html("<div class='col-md-12' id='cabinet-product-info-sku-"+ sku +"'><div class='col-md-12'> <h3 class='box-title'>Product Details</h3> <div class='item'><strong>"+ cabinets_category + ":<br /></strong> " + cabinet_label_show +"<br/><strong>SKU:</strong> "+ sku +"<br/><strong>Weight:</strong> "+ weight +" lbs<br/><strong>Cost:</strong> $"+ cost_new_side +"<br/><strong>Details:</strong> "+ cabinets_description +"</div><div class='col-md-12'><img class='custom_hover_class custom_img_size_cls' src='"+ cabinets_image +"' style='max-width: 100%;margin:15px 0' data-toggle='modal' data-target='#exampleModal-"+ sku +"'></div><input type='hidden' name='product_description_val' value='"+ cabinets_description +"'></div></div>     <div class='modal fade' id='exampleModal-"+ sku +"' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel' aria-hidden='true'><div class='modal-dialog' role='document'><div class='modal-content'><div class='modal-header'><h3 class='modal-title' id='exampleModalLabel'>"+ cabinets_category + ": " + cabinet_label_show +"</h3><button type='button' class='close' data-dismiss='modal' aria-label='Close' style='margin-top: -30px;'><span aria-hidden='true'>&times;</span></button></div><div class='modal-body'><img src='"+ cabinets_image +"' width='100%'></div> <!-- <div class='modal-footer'><button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button></div> --> </div></div></div>");


  var total = $(".custom_all_product_total").text();
  total = total.replace("$", "");
  var all_product_total = parseFloat(cost) + parseFloat(total);
  $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
  $(".all_cart_total").val(all_product_total);

  var weights = $(".custom_all_product_weights").text();
  weights = weights.replace("lbs", "");
  var all_product_weights = parseInt(weight) + parseInt(weights);

  $(".custom_all_product_weights").html(all_product_weights+" lbs");
  $(".cart_product_weight").val(all_product_weights+" lbs");

  form_submit();

  } else {
      alert('This product is out of stock.');
  }
/*} else {
  alert('This product is already exists in cart. You can change the quantity of the product.');
}*/ 
//Order Item Delete 

$(".custom_cart_remove_cls_"+sku+"").on('click',function(){ 
$(".custom_cart_remove_cls_"+sku+"").prop('disabled', true);

               // Cart Total Calculation
               var quan = $(".pro_quantity_"+sku+"").val();
                // Cart Total Calculation
                var cost1 = $(this).attr('data-cost');
                var update_cost = parseFloat(cost1) * parseInt(quan);

                var cartTotal = $(".custom_all_product_total").html();
                cartTotal = cartTotal.replace("$", "");
                var finalCartTotal = parseFloat(cartTotal - update_cost);
                $(".custom_all_product_total").html("$"+finalCartTotal.toFixed(2));
                $(".all_cart_total").val(finalCartTotal.toFixed(2));

                //Weight calculation
                
                var weight = $(this).attr('data-weight');
                var update_weight = parseFloat(weight) * parseInt(quan);

                var cartWeight = $(".cart_product_weight").val();
                var finalCart = cartWeight.replace("lbs", "");
                var finalCartWeight = parseFloat(finalCart - update_weight);

                $(".custom_all_product_weights").html(finalCartWeight+" lbs");
                $(".cart_product_weight").val(finalCartWeight.toFixed(2));

/*if(all_total_cost > 0)
{
var remove_total_cost = parseFloat(all_total_cost - cost1);
}
$(".all_cart_total").val(remove_total_cost.toFixed(2));
$(".custom_all_product_total").html(remove_total_cost.toFixed(2));
$(this).closest('tr').remove(); */
$(this).closest('tr').remove();
$('#cabinet-product-info-sku-'+sku).remove();
form_submit();
});



           var old_quan="";  
           /* $(".pro_quantity_"+sku+ "").focus(function() {
                old_quan= $(this).val(); 
              });*/

            //$(".pro_quantity_"+sku+"").on('blur', function() {
            $(".update_btn_pro_quantity_"+sku+"").on('click', function() {
                var data_old_qty = $(".pro_quantity_"+sku+ "").attr('data-old-qty');
                var old_quan = data_old_qty;
              
                var quantity = $(".pro_quantity_"+sku+"").val();
                var numbers =/^[0-9]+$/;
              if(data_old_qty != quantity){  
                if(quantity.match(numbers) && quantity != 0)
                { 
                  if(quantity <= tot_qty)
                    {
                      if(quantity > old_quan)
                      {
                         var new_quantity = parseInt(quantity - old_quan);
                
                          var new_cost = parseFloat(cost * new_quantity);
                          var new_weight = parseInt(weight * new_quantity);
                          var total = $(".custom_all_product_total").text();
                          total = total.replace("$", "");
                          total = parseFloat(total);   
                          var all_product_total = new_cost + total;
                          $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
                          $(".all_cart_total").val(all_product_total.toFixed(2));
                  
                          var weights = $(".custom_all_product_weights").text();
                          var finalCartWeight = weights.replace("lbs", "");
                              finalCartWeight = parseInt(finalCartWeight);
                          var all_product_weights = new_weight + finalCartWeight;

                          $(".custom_all_product_weights").html(all_product_weights+" lbs");
                          $(".cart_product_weight").val(all_product_weights+" lbs");

                           var tot_pro_cost = $(".tot_pro_cost_"+sku).text();
                           var finalProCost = tot_pro_cost.replace("$", "");
                           var pro_tot_price = parseFloat(cost * new_quantity);
                           var final_pro_price = parseFloat(pro_tot_price) + parseFloat(finalProCost);
                            $(".tot_pro_cost_"+sku).html("$"+final_pro_price.toFixed(2));
                            $(".product_tot_price_"+sku).val(final_pro_price.toFixed(2));

                            $(".pro_quantity_"+sku+ "").attr('data-old-qty', quantity);

                      } 
                      else if(quantity < old_quan) 
                      {

                          var new_quantity = parseInt(old_quan - quantity);
                          var total = $(".custom_all_product_total").text();
                          total = total.replace("$", "");
                          total = parseFloat(total);

                          var new_cost = parseFloat(cost * new_quantity);
                          var new_weight = parseInt(weight * new_quantity);

                          var all_product_total = parseFloat(total - new_cost);
                          $(".custom_all_product_total").html("$"+all_product_total.toFixed(2));
                          $(".all_cart_total").val(all_product_total.toFixed(2));

                          var weights = $(".custom_all_product_weights").text();
                          var finalCartWeight = weights.replace("lbs", "");
                              finalCartWeight = parseInt(finalCartWeight);
                          var all_product_weights =parseInt(finalCartWeight - new_weight);

                          $(".custom_all_product_weights").html(all_product_weights+" lbs");
                          $(".cart_product_weight").val(all_product_weights+" lbs");

                            var tot_pro_cost = $(".tot_pro_cost_"+sku).text();
                            var finalProCost = tot_pro_cost.replace("$", "");
                            var pro_tot_price = parseFloat(cost * new_quantity);
                            var final_pro_price = finalProCost - pro_tot_price;

                            $(".tot_pro_cost_"+sku).html("$"+final_pro_price.toFixed(2));
                            $(".product_tot_price_"+sku).val(final_pro_price.toFixed(2));

                            $(".pro_quantity_"+sku+ "").attr('data-old-qty', quantity);
                      } 
                    else 
                    {
                        $(".pro_quantity_"+sku+"").val(old_quan);
                    }
                    form_submit();
                  } 
                  else 
                  {
                      $(".pro_quantity_"+sku+"").val(old_quan);
                      alert("Quantity must be within the range of available quantity.");
                  }
                } 
                else 
                {
                    $(".pro_quantity_"+sku+"").val(old_quan);
                    alert("Please enter only numeric values greater than zero.");
                }
                form_submit();
            }    
        });
    //form_submit();
}
});
});
</script>