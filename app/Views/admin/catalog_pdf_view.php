<div class="bck_btn">
	<a  href="<?php echo base_url().'admin/list_cabinets_catalogues'; ?>" class="btn btn-info" style="float: right;margin: 20px 0px 10px 10px;"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back To Catalog</a>
</div>	
<div class="pdf_view">
	<?php $path =  base_url()."assets/admin/catalogue_img/".$catalog_name; ?>
	<object type="text/html" data="<?php echo $path; ?>" style="width:100%; height:70vh"></object>
</div>