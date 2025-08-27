
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style>
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}
.error{color:red; font-size: 15px;}
</style>

<div class="container">

    <?php  $msg = session()->getTempdata('err_msg'); 
 if($msg){
  ?>
<div class="message">
    <?php echo $msg;?>
</div>
<?php } ?>
 <h1 class="alert alert-info">Terms and Conditions:-</h1>
   
<form action="<?php echo base_url(); ?>admin/update_terms_and_conditions" id="changeTerms" method="post" enctype="multipart/form-data">
    <div class="row">
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">
            <label>Description: </label>
            <textarea name="term_data" class="term_data"><?php echo $term_data; ?></textarea>
            </div>
            <span class ="error"><?php $error = session()->getTempdata('err_msg_emp'); if(!empty($error)){ echo "*".$error; }?></span>
            <script>
                        CKEDITOR.replace( 'term_data' );
            </script>
        </div>
    </div>
	<div class="row">
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">
            <label>Description For Shipping Quote: </label>
            <textarea name="ship_quote_term_data" class="ship_quote_term_data"><?php echo $term_data2; ?></textarea>
            </div>
            <span class ="error"><?php $error = session()->getTempdata('err_msg_emp1'); if(!empty($error)){ echo "*".$error; }?></span>
            <script>
                        CKEDITOR.replace( 'ship_quote_term_data' );
            </script>
        </div>
    </div>
    <div class="row">
       <div class="col-sm-3 col-lg-12">
            <div class="form-group">      
            <input type="submit" name="submitBtn" id="terms_btn_submit" value="Save" class="btn btn-success">
             </div>
        </div>
    </div>
        </form>
    
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
$('.message').fadeOut(5000);

        /*$("#changeTerms").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#terms_btn_submit").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>admin/update_terms_and_conditions";
                var test_data = CKEDITOR.instances.editor1.getData();
                console.log(test_data);  
                 $.ajax({
                type : 'POST',
                url : url ,
        data: test_data, 
        contentType: false,             
        processData:false,
        dataType: 'html',       
                success : function(data){
                  
                    $("#terms_btn_submit").html('Save').removeAttr('disabled');
                    if(data=="success"){
                        
                        alert('Password changed successfully.');
                        location.reload(); 
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.error').html(val); 
                        });
                    }
                }
                }); 
        });*/

</script>
