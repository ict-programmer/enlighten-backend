<style>
.catalouge{margin-top: 30px;}
.catalouge img {	margin: auto; max-width: 100%;}
.col-sm-4 .catalouge.text-center {	border: 1px solid #f1f1f1;	background: #f5faff;}
.catalouge_name {	font-size: 20px;	padding: 15px;	background: #3c8bdc;	color: #fff;}
.content .catelogueri {	background: #fff;	border: 1px solid #ccc; padding-bottom: 35px;}
.catelogueri h3 {	padding: 0 15px 15px;	font-size: 28px;	font-weight: 400;	border-bottom: 1px solid #ccc;}
a.pdf_btn {
    position: absolute;
    right: 25px;
    top: 39px;
    background: #3c8bdc;
    color: #fff !important;
    padding: 3px 10px;
}
</style>
<div class="content-wrapper">
	<section class="content " style="padding-top:40px;">
	<div class=" catelogueri">
		<span class="note_cata" style="color:red; float:right; margin-top:25px; margin-right:10px;">NOTE: Please click on View PDF button to view catalog.</span>
		<h3><?php echo $title; ?></h3>

	  <div class="row">
	  	<div class ="col-sm-12">
	  		<?php 
	  			if(!empty($catalogue_visibility)){
	  				foreach($catalogue_data as $data){ 
	  					if(in_array($data['id'],$catalogue_visibility)){
	  		?>
	  			<div class ="col-sm-4">	
	  			<div class ="catalouge text-center">	
	  				<?php if(!empty($aff_id)){ ?>
	  				<?php if(!empty($data['cata_pdf'])){ ?> <a class="pdf_btn" href="<?php echo base_url()."/admin/catalog_pdf_view/".$data['id']."/".$aff_id;?>" class="btn btn-primary"><i  class="fa fa-file-pdf-o" aria-hidden="true" style="padding-right:3px;"></i>
 View PDF</a> <?php } else { echo ""; }?><a href="<?php echo site_url('admin/insert_new_order')."/".$data['id']."/".$aff_id; ?>"><img src = "<?php echo base_url()."assets/admin/catalogue_img/".$data['image']; ?>" class="img-responsive"><div class="catalouge_name"><?php echo $data['name']; ?></div></a> 
	  				<?php } else {?>
	  				<?php if(!empty($data['cata_pdf'])){ ?> <a class="pdf_btn" href="<?php echo base_url()."/admin/catalog_pdf_view/".$data['id'];?>" class="btn btn-primary"><i class="fa fa-file-pdf-o" aria-hidden="true" style="padding-right:3px;"></i>
 View PDF</a> <?php } else { echo ""; }?><a href="<?php echo site_url('admin/insert_new_order')."/".$data['id']; ?>"><img src = "<?php echo base_url()."assets/admin/catalogue_img/".$data['image']; ?>" class="img-responsive"><div class="catalouge_name"><?php echo $data['name']; ?></div></a> 
	  				<?php } ?>	
	  			</div>
	  			</div>

	  		<?php 
	  			} }
	  		 } else { ?>
	  		 <div class ="col-sm-4">Currently you are not allowed for catalog access.</div>
	  		 <?php }   ?>	
	  	</div>		
	  </div>
	  </div>
	</section>
</div>	  	