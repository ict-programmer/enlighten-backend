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


.pd-70{
	padding: 40px 0
}
.team {
    background: #F6F6F6;
}
.member-info {
    background: #fff;
    padding: 18px;
	text-align:center
}
.member-info span {
    font-size: 15px;
    margin-bottom: 12px;
    display: block;
	color: #d5ac63;
}
.team h2 {
    color: #333;
    font-weight: 700;
    font-size: 42px;
    margin-bottom: 35px;
}
.about h3 {
    color: #333;
    font-weight: 700;
    font-size: 42px;
    margin-bottom: 12px;
    display: block;
   width: 100%;
   text-align: center;

}
.hg-img img, .member-img img{
  width: 100%;
}
.member-img img{
  height: 237px;
}
@media(min-width: 1025px){
   /* .member-info {
  min-height: 280px;
} */
}
/*
.tooltip-hx {
  display: inline;
  position: relative;
}
.tooltip-hx:hover:after{
  display: -webkit-flex;
  display: flex;
  -webkit-justify-content: center;
  justify-content: center;
  background: #444;
  border-radius: 8px;
  color: #fff;
  content: attr(title);
  margin: -82px auto 0;
  font-size: 16px;
  padding: 13px;
  width: 600px;
}
.tooltip-hx:hover:before{
  border: solid;
  border-color: #444 transparent;
  border-width: 12px 6px 0 6px;
  content: "";
  left: 45%;
  bottom: 30px;
  position: absolute;
}
*/
</style> 


<section id="about" class="about pd-70">
   <div class="container">
      <div class="row align-items-center hg-img">
         <h3><?php echo !empty($about_us_data['title']) ? $about_us_data['title'] : ''?></h3>
         <p>
            <?php echo !empty($about_us_data['description']) ? $about_us_data['description'] : ''?>
         </p>
         <!-- <div class="col-lg-6">  <img class="img-fluid" src="<?php echo FRONT_ASSSETS;?>images/aboutus.jpg" alt="about"/></div>
         <div class="col-lg-6 pt-4 pt-lg-0">
            <h3>About Team Cabinets</h3>
			<p> For over a decade, TEAM CABINETS has been committed to our customers’ success. We understand the multi-family needs and urgency when it comes to renovating and building apartments and have therefore set up our manufacturing and warehousing facilities to our standards.</p>
            <p> Our cabinets are made from real wood not particle board, so you can get the beautiful and functional kitchen or bathroom you dream of without the worry that they won't stand the test of time.</p>
         </div> -->
      </div>
   </div>
</section>

<?php if(!empty($about_us_team_members)){?>
<section id="team" class="team pd-70 ">
   <div class="container">
      <div class="section-title text-center">
         <h2>Meet the Team</h2>
      </div>
      <div class="row">
         <?php foreach($about_us_team_members as $key=>$value){?>
         <div class="col-lg-4 col-md-6 d-flex align-items-stretch mb-3">
            <div class="member">
               <div class="member-img">
				      <img src="<?php echo base_url();?>assets/admin/team_members/<?php echo $value['member_image']?>" class="img-fluid" alt="about"/>                
               </div>
               <div class="member-info">
                  <h4><?php echo $value['member_title']?></h4>
                  <!-- <span>Chief Executive Officer</span> -->
				  <p title="add text here" class="tooltip-hx"><?php echo $value['member_description'];?></p>
               </div>
            </div>
         </div>		 
         <?php } ?>
      </div>
   </div>
</section>
<?php } ?>

