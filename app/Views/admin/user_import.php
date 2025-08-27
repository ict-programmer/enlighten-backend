<style>
.form-control {
    width: 100% !important;
}
ul > li {line-height: 1.65;}
.guidelines{text-align: center; font-weight: 800; color:red;}
.form-container{ background-color: #eee !important;}
.container form{max-width: 100% !important; }
.ins_dv_cls, .main_dv_cls{ background-color: #eee !important;}
.ins_dv_cls{ width:48% !important; margin-left: 15px;}
.main_dv_cls{padding-left:0px !important; padding-right:0px !important;}
.message_err{color:red; font-size:20px;}
.message_suc{color:green; font-size:20px;}
.err{color:red; font-size:15px;}
.inactive_message_suc{color:green; font-size:20px;}
.asterisk{color:red;}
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
</style>

<!DOCTYPE html>
<html lang="en">
 <head>
   <meta charset="utf-8">
 </head>
 <body>
  <h3><?php if($title){ echo $title; } ?></h3>
  <?php  
  $validation = \Config\Services::validation();
  $import_data = session()->getTempdata('import_data');
  $inactive_data = session()->getTempdata('inactive_data');
  $error = session()->getTempdata('import_data_error');
  $msg = isset($inactive_data) ? $inactive_data : $import_data;  
 if($msg){
  ?>
<div class="message_suc">
    <?php echo $msg;?>
</div>
<?php } elseif ($error) { ?>
<div class="message_err">
    <?php echo $error;?>
</div>
<?php } ?>

<div class="inactive_message_suc"></div>
  <div class="col-lg-6 main_dv_cls">
    <form method="post" action=" " id="import_form" accept-charset="utf-8"  role="form" enctype="multipart/form-data">
        <div class="col-lg-12" style="padding-top:20px;">
          <label>Select Catalog:<span class="asterisk"> *</span></label>
            <select class="form-control" name="catalogue_id" id="catalogue_id">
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
        </div>
    
        <div class="form-container">
            <div class="control-group">
              <div class="form-group">
                <label>Select CSV file to upload:<span class="asterisk"> *</span></label>
                <input type='file' class="form-control" name='file' accept=".csv">
              </div>
              <div class ="err">
				<?php if ($validation->hasError('file')): ?>
					<?= $validation->getError('file'); ?>
				<?php endif; ?>
			</div><br>
              <div class="form-group loader_after">
                <!-- <input name="upload" id="btnUpload" type="submit" class="btn btn-info" value="Submit" style=""> -->
                <button name="upload" id="btnUpload" class="btn btn-info" value="Submit">Submit</button>
                <a href="<?php echo site_url('admin/sampleCSV'); ?>" class="btn btn-info" style="float: right;margin: 0px 0px;">Sample CSV</a>
              </div>
            </div>
        </div>
      
    </form>
  </div>
  <div class="col-lg-6 ins_dv_cls">
    <h3 class="guidelines">GUIDELINES TO IMPORT NEW CSV FILE</h3> 
    <ul style="list-style-type:disc">
      <p><b>Whenever you upload new Cabinets CSV you have to take care of the following points:</b></p>
      <li>Please use always same CSV file format which is mentioned in the Sample CSV. Otherwise, it will not work.</li>
      <li>To upload new CSV file, first select catalog in which you want to add new products from the “Select Catalog” drop-down. Then, select csv file which you want to upload and click on Submit button.</li>
      <li>Before you upload CSV file, please make sure that Catalog for which you want to add inventory in your CSV file must be same as selected from the “Select Catalog” drop-down.</li>
      <li>Before you upload CSV file, please make sure that Cabinet Section for which you want to add inventory in your CSV file must exist in our website.</li>
      <li>Before you upload CSV file, please make sure that Cabinet Color (i.e. Door Style) for which you want to add inventory in your CSV file must exist in our website.</li>
     <li>In CSV file, do not add space in SKU.</li>
     <li>In CSV file, please do not add comma (,) or dot (.) under Weight, Cost and Quantity columns.</li>
     <li>In CSV file, please do not add $ sign with Cost.</li>
     <li>In CSV file, please do not add any weight unit like: lbs with Weight.</li>
      <li>In CSV file, Manufacturing Date and Image are optional fields. If you do not have these two fields data, you can have left blank these two fields. Except these two fields all other fields are mandatory fields.</li>
      <li>After clicking on Submit button, please do not refresh the page or close the browser tab before successful completion of the upload process.</li>
    </ul>  
  </div>    
</body>
</html>
<div class="loading" style="display:none;">Loading&#8230;</div>
<script>
$(document).ready(function() {
  $('#btnUpload').on('click', function() {
    $('.loading').show();
  });

})
 
$('.message_suc').fadeOut(5000);
$('.message_err').fadeOut(5000);
</script>