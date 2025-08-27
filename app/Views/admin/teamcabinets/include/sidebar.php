	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
		.main-sidebar{    z-index: 9999; position: fixed;}
		/*.main-sidebar .logo
		{
			background-color: #367fa9;
			color: #fff;
			border-bottom: 0 solid transparent;
			display: inline-block;
			padding: 0 15px;	
		}*/
    .main-sidebar .logo {
    background-color: #367fa9;
    color: #fff;
    border-bottom: 0 solid transparent;
    display: flex;
    padding: 0 35px;
    width: 100%;
    align-content: center;
    align-items: center;
    justify-content: center;
}
    .change_photo {
    display: inline-block;
    float:left;
    margin:8px 8px 8px 8px;
    position: absolute;
    top: 0;
    left: 0;
}
	</style>
          <?php  
              $confirm_class ="";		  
              $link = current_url();
              $segment = explode('/',$link);
              $rev_segment = array_reverse($segment);
              $editUrl = isset($rev_segment[1]) ? $rev_segment[1] : '';
              $request = \Config\Services::request();
              $url = $request->getUri()->getSegment(2);
              $btn_text = "";
              if (session()->get('logged_in.role') == 'representatives') {
                $btn_text = "Add User";
              } else { 
                $btn_text = "Add Affiliate";
              } 

              if($url == "insert_new_order" || $editUrl == "insert_new_order" ){
				 $confirm_class ="confirm";
			  } else {
				 $confirm_class ="";
			  }
            ?>
  
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar" style="padding-top:0px;">
		<?php
			$user_id = session()->get('logged_in.userid');
			$adminModel = new \App\Models\Admin_Model();
			$user_data = $adminModel->edit_select_user($user_id);
			$user_image = $user_data[0]->image ?? null;
		?>
        <!-- Logo -->
     <a href ="<?php echo site_url('admin/change_logo'); ?>" class="<?php echo $confirm_class; ?>"><i class="fa fa-pencil change_photo" style="font-size:18px; color:#fff;"></i></a>  <a href="<?php echo site_url('admin/teamcabinets_dashboard'); ?>" class="logo <?php echo $confirm_class; ?>">
			<?php if($user_image != ""){ ?>
					<img src="<?php echo site_url(); ?>/assets/user_img/<?php echo $user_image; ?>" style="width: 200px;">
			<?php }else{	?>
					<img src="<?php echo base_url(); ?>assets/new_design/dummy-image.png" style="width: 85px;">
			<?php } ?>		
		</a>
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <?php   $link = $_SERVER['PHP_SELF'];
              $segment = explode('/',$link);
              $rev_segment = array_reverse($segment);
              $editUrl = $rev_segment[1];
              $url = end($segment);
              ?>
          <ul class="sidebar-menu">
            <li class="treeview <?php if($url =="list_orders") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/list_orders'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Orders</span>
                <!--<i class="fa fa-angle-left pull-right"></i>-->
              </a>
              <?php /* ?><ul class="treeview-menu">
                <!--<li><a href="#"><i class="fa fa-circle-o"></i> Add Orders</a></li>-->
                <li><a href="<?php echo site_url('admin/list_orders'); ?>"><i class="fa fa-circle-o"></i> List Orders</a></li>
              </ul><?php */ ?>
            </li>
            <li class="treeview <?php if($url =="list_quotes") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/list_quotes'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Quotes</span>
                <!--<i class="fa fa-angle-left pull-right"></i>-->
              </a>
              <?php /* ?><ul class="treeview-menu">
                <!--<li><a href="#"><i class="fa fa-circle-o"></i> Add Quotes</a></li>-->
                <li><a href="<?php echo site_url('admin/list_quotes'); ?>"><i class="fa fa-circle-o"></i> List Quotes</a></li>
              </ul><?php */ ?>
            </li>
             <li class="treeview <?php if($url =="list_shipping_quotes") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/list_shipping_quotes'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Shipping Quotes</span>
              </a>
            </li>
			<li class="treeview <?php if($url =="list_stock_check_quotes") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/list_stock_check_quotes'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Stock Check Request</span>
              </a>
            </li>
			<li class="treeview <?php if($url =="list_claims") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/list_claims'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Claims</span>
                <!--<i class="fa fa-angle-left pull-right"></i>-->
              </a>
              <?php /* ?><ul class="treeview-menu">
                <!--<li><a href="#"><i class="fa fa-circle-o"></i> Add Claims</a></li>-->
                <li><a href="<?php echo site_url('admin/list_claims'); ?>"><i class="fa fa-circle-o"></i> List Claims</a></li>
              </ul><?php */ ?>
            </li>
			<li class="treeview <?php if($url =="list_downloads") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/list_downloads'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Downloads</span>
                <!--<i class="fa fa-angle-left pull-right"></i>-->
              </a>
              <?php /* ?><ul class="treeview-menu">
                <!--<li><a href="#"><i class="fa fa-circle-o"></i> Add Downloads</a></li>-->
                <li><a href="<?php echo site_url('admin/list_downloads'); ?>"><i class="fa fa-circle-o"></i> List Downloads</a></li>
              </ul><?php */ ?>
            </li>
			<li class="treeview class="<?php if($url =="add_uploads" || $url =="list_upload_file") {echo "active";} else {echo "";}?>"">
              <a href="#" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Uploads</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo site_url('admin/add_uploads'); ?>" class="<?php echo $confirm_class; ?>"><i class="fa fa-circle-o"></i> Add Uploads</a></li>
                <li><a href="<?php echo site_url('admin/list_upload_file'); ?>" class="<?php echo $confirm_class; ?>"><i class="fa fa-circle-o"></i> List Uploads</a></li>
              </ul>
            </li>
             <li class="treeview <?php if($url =="edit_profile") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/edit_profile'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>My Profile</span>
                <!--<i class="fa fa-angle-left pull-right"></i>-->
              </a>
              <?php /* ?><ul class="treeview-menu">
                <!--<li><a href="#"><i class="fa fa-circle-o"></i> Add Orders</a></li>-->
                <li><a href="<?php echo site_url('admin/edit_profile'); ?>"><i class="fa fa-circle-o"></i> Update Logo</a></li>
              </ul><?php */ ?>
            </li>
             <?php if($_SESSION['logged_in']['role'] != 'affiliate' && $_SESSION['logged_in']['role'] != 'sub-affiliate'){ ?>
      			<li class="treeview <?php if($url =="commission_report") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/commission_report'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>Commission Report</span>
              </a>
            </li>
            <?php } ?>

           <?php if($_SESSION['logged_in']['role'] != 'affiliate' && $_SESSION['logged_in']['role'] != 'sub-affiliate'){ ?>
            <li class="treeview <?php if($url =="add_affiliate") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/add_affiliate'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span><?php echo $btn_text; ?></span>
              </a>
            </li>
            <?php } ?>
  
            <li class="treeview <?php if($url =="change_password") {echo "active";} else {echo "";}?>">
              <a href="<?php echo site_url('admin/change_password'); ?>" class="<?php echo $confirm_class; ?>">
                <i class="fa fa-edit"></i>
                <span>Change Password</span>
              </a>
            </li>

            <li class="treeview">
               <a href="#myModal" data-toggle="modal">
                <i class="fa fa-edit"></i>
                <span>Help for Order</span>
              </a>
            </li>
            
          </ul>
        </section>
		<a href="#" style="top: 1%;right: 12px;position: absolute; color: #fff;" class="sidebar-toggle" data-toggle="offcanvas" role="button">
			<i class="fa fa-bars" aria-hidden="true"></i>
		</a>
		<a href="#" style="display:none;top: 1%;right: -28px;position: absolute;background: #000;padding: 4px 8px;" class="sidebar-toggle custom_toggle_cls" data-toggle="offcanvas" role="button">
			<i class="fa fa-bars" aria-hidden="true"></i>
		</a>
        <!-- /.sidebar -->
      </aside>
