<?php 
$dist_diff_images = $distSecData->image ?? '';
$dist_diff_description = $distSecData->description ?? '';

$door_images = $doorSecPageData->image ?? '';
$door_description = $doorSecPageData->description ?? '';

?>
<style>
.slide_bx {
    background: url(<?php echo FRONT_ASSSETS;?>images/<?php echo $topSecData->image; ?>) top center no-repeat !important;
    position: relative !important;
    padding: 180px 0 !important;
    height: 700px !important;
    background-attachment: fixed !important;
    background-size: cover !important;
}    
.sell-cabinet-bg {
    background: url(<?php echo FRONT_ASSSETS;?>images/<?php echo $upFootSecData->image; ?>) top center no-repeat !important;
    background-attachment: fixed !important;
    background-size: cover !important;
    position: relative !important;
    padding: 140px 0 !important;
}
.prod_info::before{background: none !important;}

</style>

    <!-- slider start here -->
    <div class="slide_bx">
    <!-- <div class="overlay"></div> -->
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="cont-bx">
                        <?php echo $topSecData->description; ?>
                        <!-- <a href="#" class="btn btn-primary btn10">Get Started </a> -->
                    </div>
                </div>
            </div>
        </div>    
    
    </div>

    <!-- slider end here -->



    <!-- collection section -->
    <div class="collection_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="carousel-wrap">
                          <div class="owl-carousel">
                            <div class="item">
                                <img src="<?php echo FRONT_ASSSETS;?>images/logos/ups-fright.jpg" alt="ups-fright">
                            </div>
                            <div class="item">
                                <img src="<?php echo FRONT_ASSSETS;?>images/logos/reddaway.jpg" alt="reddaway">
                            </div>
                            <div class="item">
                                <img src="<?php echo FRONT_ASSSETS;?>images/logos/yrc-worldwide.jpg" alt="yrc-worldwide">
                            </div>
                            <div class="item">
                                <img src="<?php echo FRONT_ASSSETS;?>images/logos/rl-carrier.jpg" alt="rl-carrier">
                            </div>
                            <div class="item">
                                <img src="<?php echo FRONT_ASSSETS;?>images/logos/estes.jpg" alt="estes">
                            </div>
                            <div class="item">
                                <img src="<?php echo FRONT_ASSSETS;?>images/logos/new-penn.jpg" alt="new-penn">
                            </div>
                            
                          </div>
                        </div>

                </div>
            </div> 

        </div>
    </div>    

    <!-- collection section end -->


    <!-- distribution diffrence start -->
    
        <div class="distr_diff">
            <div class="container">
            <h2><?php echo $distSecData->sec_head;?></h2>

            <div class="row">
                <div class="col-md-4">
                   <div class="diffbox">
                        <img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $dist_diff_images->update_icon_1_image;?>" alt="wholesale price"/>
                        <?php echo $dist_diff_description->update_icon_1_description; ?>
                   </div>
                </div>
                <div class="col-md-4">
                   <div class="diffbox">
                        <img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $dist_diff_images->update_icon_2_image;?>" alt="quality"/>
                        <?php echo $dist_diff_description->update_icon_2_description; ?>
                   </div>
                </div>
                <div class="col-md-4">
                   <div class="diffbox">
                        <img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $dist_diff_images->update_icon_3_image;?>" alt="delivery"/>
                        <?php echo $dist_diff_description->update_icon_3_description; ?>
                   </div>
                </div>
            </div>
            <!-- <a href="#" class="btn btn-primary">Know More</a> -->
            </div>
        </div>  

    <!-- distribution diffrence start -->


<!-- our product section start -->
         <div class="prod-sect">
            <div class="container">
            <h2><?php echo $doorSecPageData['sec_head']; ?></h2>
            <div class="row">
			<?php 
				foreach($doorSecPageData['door_data'] as $keyy => $vall) {
					if($vall['status'] == 1){
			?>
					<div class="col-md-3">
					   <div class="imgbox">
							<div class="prod_info">
								<img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $vall['image']; ?>" alt="york-chocolate"/>
							</div>
							<p><a><?php echo $vall['label']; ?></a></p>
					   </div>
					</div>
			<?php } } ?>	

            </div>  
            </div>
        </div>
              


    <!-- watch-video full section -->

    <div class="d-space full-width-bg">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="prod_bx">
                        <?php echo $firstVidSecPageData->description; ?>
                         <a class="btn btn-primary ref_contact" style="color:white;">Contact us</a>    
                    </div>
                </div>
                <div class="col-md-6">
                        <div class="playvid"><a href="javascript:void();" data-toggle="modal" data-target="#modalpop"><i class="zmdi zmdi-play-circle"></i></a></div>
                </div>
            </div>
        </div>
    </div>    


    <!-- watch video section end -->




    <!-- aboutus section -->
    <div class="aboutus">
        <div class="container">
        <div class="row">
            <div class="col-md-8">
                 
                <div class="about_img"> 
                    <img src="<?php echo FRONT_ASSSETS;?>images/aboutus.jpg" alt="about"/>
                    <div class="playvid"><a href="javascript:void();" data-toggle="modal" data-target="#modalpop"><i class="zmdi zmdi-play-circle"></i></a></div>
                </div>
                <!-- video modal start here 
                    <div class="modal fade" id="modalpop" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Watch Video</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <iframe src="https://www.youtube.com/embed/GAloVxJVKk8" frameborder="0" allowfullscreen></iframe>
                          </div>
                          
                        </div>
                      </div>
                    </div>-->

            </div>
            <div class="col-md-4">
                <div class="about_info">
                     <?php echo $SecVidSecPageData->description; ?>
                    <a class="btn btn-primary ref_contact" style="color:white;">Contact us</a>    
                </div>
            </div>
        </div>
        </div>
    </div>    

    <!-- aboutus end -->    




    <!-- sell cabinet full section -->

    <div class="d-space sell-cabinet-bg">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="sell_bx">
                        <?php echo $upFootSecData->description; ?>
                        <!-- <a href="#" class="btn btn-primary">Learn More</a> -->    
                    </div>
                </div>
            </div>
        </div>
    </div>    


    <!-- sell cabinet section end -->
