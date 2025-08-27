<style>
.content .catelogueri {	background: #fff;	border: 1px solid #ccc; padding-bottom: 35px;}
.catelogueri h3 {	padding: 0 15px 15px;	font-size: 28px;	font-weight: 400;}
</style>
<div class="content-wrapper">
	<section class="content " style="padding-top:40px;">
	<div class=" catelogueri">
		
			<h3 style="float:left;"><?php echo $title; ?></h3>
			<?php if($aff_id){ $aff_id = $aff_id;} else { $aff_id =""; }?>
			<a  href="<?php echo base_url().'admin/select_catalogue/'.$aff_id; ?>" class="btn btn-info" style="float: right;margin: 20px 15px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true">
</i> Back</a>	  
	  <div class="row">

	  	<div class ="col-sm-12" style="margin-top:20px;">
	  		<?php $path =  base_url()."assets/admin/catalogue_img/".$pdf; ?> 
			<object type="text/html" data="<?php echo $path; ?>" style="width:100%; height:70vh"></object>
	    </div>		
	  </div>
	  </div>
	</section>
</div>	  			