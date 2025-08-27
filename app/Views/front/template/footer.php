<style>
.footer {
    background: url(<?php echo FRONT_ASSSETS;?>images/<?php echo $footBannerData->footer_banner; ?>) top center no-repeat !important;
} 
.fa_cus {
	 margin-top: -17px;
	 margin-left: 151px;
	 margin-right: -98px;
	 color:white;
	}    
</style>  
    <!-- footer start here -->
    <div class="footer">
      <div class="overlay"></div>
       
        <div class="container">
         <div class="footer_logo">
            <img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $header_sec_data->logo; ?>" alt="logo"/>
        </div>
            <div class="row">
                <div class="col-md-5 info-foot">
                    <h3><?php echo $footBannerData->head_text; ?></h3>
            
                    <ul>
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

                      <?php } } } ?>  

                    </ul>
                </div>
                <div class="col-md-2"> 
                </div>
                    
                <div class="col-md-5" id='contact_us_form' tabindex='1'>
                     <p><?php echo $footBannerData->form_label; ?></p>  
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
                            <div class="col" style="color:white; text-align:left; padding-left:0px;">Question:<span class="cap_ques"><?php if($math_captcha_question) {echo $math_captcha_question; }?></span> 
                             <!-- <span class="asterisk"> *</span>--></div>  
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
            </div>
            <div class="copyright">
            <p><?php echo $footBannerData->copy_right_text; ?></p>
        </div>
        </div>
        
    </div>

    <!-- footer end here -->



    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" ></script>
    <script src="<?php echo FRONT_ASSSETS;?>js/bootstrap.min.js" ></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/owl.carousel.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script type="text/javascript">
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
				  crossDomain:true,				  
                  success : function(data){
                      $("#btn_sub").removeAttr('disabled');
					  $(".btnemail").css('display','none');
                      if(data =="success"){
                          //window.location.href = "<?php echo base_url('admin/teamcabinets_dashboard');?>";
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
        $(document).on("scroll", function(){
            if
          ($(document).scrollTop() > 100){
              $(".bg-custom").addClass("darkHeader");
            }
            else
            {
                $(".bg-custom").removeClass("darkHeader");
            }
        });


        $(document).ready(function(){

            $('.navbar-toggler').click(function(){
                $('.navbar-sidebar ').toggleClass('sidemenu');
                $('body').toggleClass('overlay');
            })

            $.fn.andSelf = function() {
              return this.addBack.apply(this, arguments);
            }
            $('.owl-carousel').owlCarousel({
                  loop: true,
                  margin: 20,
                  nav: false,
                  navText: [
                    "<i class='zmdi zmdi-chevron-left'></i>",
                    "<i class='zmdi zmdi-chevron-right'></i>"
                  ],
                  autoplay: false,
                  autoplayHoverPause: true,
                  responsive: {
                    0: {
                      items: 2
                    },
                    600: {
                      items: 3
                    },
                    1000: {
                      items: 6
                    }
                  }
                })

        })
      $('.ref_contact').click(function() {
        $('#contact_us_form').focus();
      });

    </script>
    <style>
#contact_us_form{outline:none;}
.err{float:left; width:100%; padding-bottom: 0px;}
.clearfix{clear:both;}
.home-contact{padding-bottom: 10px;}

    </style>

  </body>
</html>
