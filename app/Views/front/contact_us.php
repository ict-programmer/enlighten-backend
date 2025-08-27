<style>
    .pd-70{
	    padding: 70px 0
    }
    .social_links li{
        float:left;
        display:block;
    }
    .copyright-text{
        background-color:#212529;
        text-align:center;
        color:#fff;
        padding-top:15px
    }


    /*Css 20-01-2023*/
    #contact_form {
    padding:20px 20px;
    margin: 20px 0;

    }
    .home-contact {
    padding-bottom: 10px;
    }
    .contact-list {
    list-style: none;
    }

    .contact-list li {
        line-height: 2;
    }
    .contact-from-adjusted h3 {
        color: #333;
        font-weight: 700;
        font-size: 38px;
        margin-bottom: 45px;
        position: relative !important;
    }
    .contact-from-adjusted h3:before {
        content: "";
        border-bottom: 4px solid #d5ac63;
        height: 4px;
        width: 65px;
        position: absolute;
        bottom: -20px;
    }
    .page-title-cc{
        border-bottom: 1px solid #e1e1e1;
        line-height: 2;
        text-align: center;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .margin-top-adjusted{margin-top: 30px;}
    #contact_form input.form-control, #contact_form  textarea.form-control {
        background: rgba(255,255,255,0.6);
        color: #000;
        }
    @media(max-width: 767px){
        .mr-mob-3 {
            margin-bottom: 30px;
        }
        #contact_form {
            padding: 0;
        }
    }
    /*Css 20-01-2023*/

</style>
<section id="contact" class="about pd-70">
   <div class="container">
      <div class="row contact-from-adjusted">
        <div class="col-12"><h2 class="page-title-cc">Contact Us</h2></div>
        <div class="col-lg-7">
            <form class="form" method="post" id="contact_form">
                <div class="form-group">
                    <div class="col"><input type="text" name="user_name" id="user_name" class="form-control" placeholder="Your Name*"/><span class="err" style="color: red;"></span></div>
                    <div class="col"><input type="text" name="user_email" id="user_email" class="form-control" placeholder="Your Email*"/> <span class="err" style="color: red;"></span></div>                    
                </div>
                    <div class="clearfix"></div>
                <div class="home-contact">
                    <textarea class="form-control" name="user_query" id="user_query" placeholder="Your Query*" maxlength="500"></textarea>
                    <span class="err" style="color: red;"></span>
                </div>

                <div class="clearfix"></div>
                    <div class="home-contact">
                    <div class="col" style="padding-left:0px;">Question:<span class="cap_ques"><?php if($data['math_captcha_question']) {echo $data['math_captcha_question']; }?></span></div>  
                </div> 
                <div class ="home-contact">
                    <input type="text" name="math_captcha" id="math_captcha" class="form-control" size="50" value =""/>
                    <span class="err" style="color: red;"></span>
                </div>

                <div class="home-contact">
                    <button type="button" id="btn_sub" class="btn btn-primary submitBtn" onclick ="sendEmailToWarehouse();">Submit<i class="fa fa-refresh fa-spin fa_cus btnemail" style="display:none;"></i></button>
                </div>        
            </form>
        </div>
        <div class="col-lg-5 mr-mob-3">
            <h3 class="margin-top-adjusted"><?php echo $footBannerData->head_text; ?></h3>            
            <ul class="contact-list">
                <li><b>Phone:</b>  <?php echo $header_sec_data->phone_num; ?></li>
                <li><b>Address:</b> <?php echo $footBannerData->address; ?></li>
                <li><b>Email:</b> <?php echo $footBannerData->email; ?></li>
            </ul>
            <p class="spc-scl">Follow us</p>
            <ul class="social_links">
              <?php 
                if(!empty($social_data)) {
                  foreach($social_data as $data){
                    if($data['status'] == 1){

              ?>
                <li style="margin-right:0px !important;">
                    <a class="p-2" href="<?php echo $data['url']; ?>" target ="_blank"> 
                        <img src='<?php echo FRONT_ASSSETS;?>images/<?php echo $data['image']; ?>' style="height:30px; width:30px;"></i>
                    </a>
                </li>
              <?php } 
                } 
              } ?>  

            </ul>
        </div>
        <div class="col-lg-12">
            <iframe src="<?php echo "https://maps.google.com/maps?&amp;q=".strip_tags($footBannerData->address)."&amp;output=embed";?>" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
   </div>
</section>
<div class="copyright-text">
    <p><?php echo $footBannerData->copy_right_text; ?></p>
</div>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" ></script>
<script src="<?php echo FRONT_ASSSETS;?>js/bootstrap.min.js" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
    function sendEmailToWarehouse(){
        $("#contact_form").submit();
	}
    $("#contact_form").on('submit', function(e){
        e.preventDefault();
        $(".err").html('');
        $("#btn_sub").attr('disabled', 'disabled');
        $(".btnemail").css('display','block');
        var url = "<?php echo base_url(); ?>admin/contactUS";
    
        $.ajax({
            type : 'POST',
            url : url ,
            data: new FormData(this), 
            contentType: false,             
            processData:false,
            dataType: 'json', 
            success : function(data){
                $("#btn_sub").removeAttr('disabled');
                $(".btnemail").css('display','none');
                if(data =="success"){
                    alert("Your request has been submitted successfully.");
                    window.location.reload();
                }else{
                    $.each(data.errors, function(ind, val){
                        $("#"+ind).next('.err').html(val); 
                    });
                }
                if(data.math_captcha_question!==""){
                    $('.cap_ques').html(data.math_captcha_question);
                }
            }
        }); 
    });
</script>




