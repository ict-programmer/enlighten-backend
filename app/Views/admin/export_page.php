<?php 

$validation = \Config\Services::validation();
?>
<div class="container">	
  <h3>Export Cabinets CSV</h3>
<div class="row">
	<div class="column">
		
<form method="post" action="<?php echo site_url('admin/export_product');?>" id="export_form" accept-charset="utf-8"  role="form" enctype="multipart/form-data">

        <div class="col-lg-12" style="padding-top:20px;">

          <label>Select Catalog:<span class="asterisk"> *</span></label>

            <select class="form-control" name="catalogue_id_for_export" id="catalogue_id_for_export" required>

              <option value="">--Select--</option>

              <?php
             
                foreach ($cata as $value) 

                {

              ?>

                <option value="<?php echo $value['id'];  ?>"<?php echo set_select('catalogue_id',  $value['id']); ?>><?php echo $value['name'];  ?></option>

              <?php } ?>

            </select>

         <div class ="err">
		 	<?php if ($validation->hasError('catalogue_id')): ?>
				<?= $validation->getError('catalogue_id'); ?>
			<?php endif; ?>
		 </div>

                <button name="upload" id="btnUpload" class="btn btn-info" value="Submit">Submit</button>
        </div>
    </form>
	</div>
    <div class="column" style="color: red;
    font-size: 20px;
    margin-top: 48px;">
    	<p><?php echo $error_message; ?></p>
    </div>
</div>
</div>