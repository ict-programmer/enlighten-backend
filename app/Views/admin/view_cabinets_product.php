<?php
$db = \Config\Database::connect();
 foreach ($edit_cabinets_product_val as $key => $value) {
 	$q1 = "SELECT * FROM cabinets_name where id=".$value->cabinets_name;
	$query1 = $db->query($q1);
	$results = $query1->getResultArray();

	$q2 = "SELECT * FROM catalogues where id=".$value->catalogue;
	$query2 = $db->query($q2);
	$results2 = $query2->getResultArray();
?>

<style>

.vcp{width:100%; float:left; margin:0px; padding:0px; border-bottom: 12px solid #E4E4E4; }
h3.description_title{ text-transform: uppercase; font-weight: 600; margin-bottom: 30px; float: left;}  
.vcp-left{width:50%; float:left; margin:0px;}
.vcp-right{width:50%; float:right; margin:0px;}
.vcp .row{width:100%; float:left; margin:0px; padding:5px 0px; border-bottom:1px solid #ececec;}
.vcp .row label{     width: 220px;   text-transform: uppercase;}
.vcp .row label.wh{     width: 100%;  display:block; }
.vcp-right img{ padding-left: 20px; max-width: 100%; float: right;}

</style>

<h3 class="description_title">View Cabinets Product</h3>

<div class="vcp">
	<div class="vcp-left">
	<div class="row"><label>Catalog:</label> <?php echo $results2['0']['name'];?></div>
	<div class="row"><label>Cabinet Section:</label> <?php echo $results['0']['cabinets_name'];?></div> 
	<div class="row"><label>Cabinet Label:</label> <?php echo $value->label;?></div>
	<div class="row"><label>SKU:</label> <?php echo $value->sku;?></div>
	<div class="row"><label class="wh">Description:</label> <?php if($value->cabinets_name == 25){ echo ""; } else { echo $value->sku." - ".$value->cabinet_color; } ?></div>  
	<div class="row"><label>Weight:</label> <?php echo $value->weight;?></div> 
	<div class="row"><label>Cost:</label> <?php echo $value->cost;?></div>
	<div class="row"><label>Quantity:</label> <?php echo $value->quantity;?></div>  
	<div class="row"><label class="wh">Details:</label> <?php echo $value->description;?></div> 
	<!-- <div class="row"><label>Manufacture Date:</label> <?php //echo formatted_date($value->manufacture_date);?></div> --> 
	<div class="row"><label>Manufacture Date:</label> 
	<?php 
						if(!empty($value->manufacture_date))
						{
							echo $value->manufacture_date;
						}
						else
						{
							echo " ";
						}	
	?>
	</div>
	</div>
	<div class="vcp-right">
		<img src="<?php echo base_url(); ?>assets/admin/cabinet_img/<?php echo $value->image; ?>" width="80%">
	</div>

</div>

 <?php } ?>

       
