
<!doctype html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

        <meta charset="utf-8">

        <title>MANAGEMENT PORTAL</title>

        <script src="<?php echo base_url(); ?>assets/admin/js/jquery-1.11.0.min.js"></script>

        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/bootstrap.min.css" type="text/css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/bootstrap-theme.min.css" type="text/css" />		

        <link rel="shortcut icon" type="image/png" href="/uploads/room/favicon.ico"/>

		<link href="<?php echo base_url(); ?>assets/admin/css/bootstrap-datetimepicker.min.css" rel="stylesheet">

        <link href="<?php echo base_url(); ?>assets/admin/css/fullcalendar.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/admin/css/fullcalendar.print.css" rel="stylesheet">
        
		
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/print.css" type="text/css" media="print" />

        <link href="<?php echo base_url(); ?>assets/admin/css/jquery.dataTables.css" rel="stylesheet">
        <script src="<?php echo base_url(); ?>assets/admin/js/jquery.dataTables.min.js"></script> 

        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/custom.css" type="text/css" />

        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/editor.css" type="text/css" />

        <link href="<?php echo base_url(); ?>assets/admin/css/select2.css" rel="stylesheet"/>
        <script src="<?php echo base_url(); ?>assets/admin/js/select2.js"></script>

		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/myadmin.css" type="text/css" />
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/style.css" type="text/css" />
		<link href="<?php echo base_url()?>assets/admin/css/fontawesome-iconpicker.min.css" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		
        <style>
           .element-select2-new-term-field
            {

            }

            .element-select2-new-term-btn
            {
                margin: 5px 0px;
            }
			.nav>li>a{padding: 10px 6px;  margin: 4px;}   
			//.active{background-color: #00c0ef !important;color: #fff !important;border-radius: 5px !important;}
			.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem; font-size:18px;}
			
			.notification {
			  background-color:#e7e7e7;
			  color: #555555 !important;
			  text-decoration: none;
			  padding: 15px 26px;
			  position: relative;
			  display: inline-block;
			  border-radius: 2px;
			  margin-left:2px;
			  margin-right:2px;
			}

			/*.notification:hover {
			  background-color:#00c0ef !important;
			  color: #fff !important;
			}*/

			.notification .badge {
			  position: absolute;
			  top: -10px;
			  right: 0px;
			  padding: 5px 10px;
			  border-radius: 50%;
			  background: red;
			  color: white;
			}
			
			.navbar-default .navbar-nav > .active > a {
				background-image: -webkit-linear-gradient(top,#ebebeb 0,#f3f3f3 100%);
				background-image: linear-gradient(to bottom,#ebebeb 0,#f3f3f3 100%);
				background-repeat: repeat-x;
				filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffebebeb', endColorstr='#fff3f3f3', GradientType=0);
				-webkit-box-shadow: inset 0 3px 9px rgba(0,0,0,.075);
				box-shadow: inset 0 3px 9px rgba(0,0,0,.075);
				background-color: #696969;
				background-image: none;
				color: #fff !important;
			}
			.navbar-default .navbar-nav>li>a:hover{
				background-color:#A9A9A9 !important;
				color: #555555 !important !important;
			}
			#contentLeft {
				float: left;
				width: 100%;
				padding: 0px;
				display: flex !important;
				max-height: 100%;
			}
			#sortable1, #sortable2, #sortable3, #sortable4 {height: 100%; width:100%;}
        </style>

    </head>
	<?php
		if (session()->get('logged_in.username')) {
			if (session()->get('logged_in.role') != "admin") {
				return redirect()->to(base_url('admin/teamcabinets_dashboard'));
			}
		}
		 $users = getCountForAlert('users');
		 $orders = getCountForAlert('orders');
		 $quotes = getCountForAlert('quotes');
		 $shipQuote = getCountForAlert('shipQuote');
		 $claims = getCountForAlert('claims');
		 $queries = getCountForAlert('contactUs');
		 $stockCheckQuote = getCountForAlert('stockCheckQuote');
		 $sorting = headerSortingAdmin();
		 $menu_arr = array(
						array(
						'name' => 'Dashboard',
						'value' => 1,
						'link' => 'admin/dashboard',
						'id' => 'item-1',
						'segment' => array('dashboard'),
						'is_badge' => "",
						'count' => ""
						),
						array(
						'name' => 'Manage Documents',
						'value' => 2,
						'link' => 'admin/admin_manage_document',
						'id' => 'item-2',
						'segment' => array('edit_manage_document','admin_manage_document','insert_manage_document'),
						'is_badge' => "",
						'count' => ""
						),
						array(
						'name' => 'User Orders',
						'value' => 3,
						'link' => 'admin/order_list',
						'id' => 'item-3',
						'segment' => array('order_list','warehouse_pick_list','main_admin_view_full_order_details'),
						'is_badge' => 1,
						'count' => $orders
						),array(
						'name' => 'User Uploads',
						'value' => 4,
						'link' => 'admin/list_user_download_file',
						'id' => 'item-4',
						'segment' => array('list_user_download_file'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Cabinets',
						'value' => 5,
						'link' => 'admin/list_cabinets_product_data',
						'id' => 'item-5',
						'segment' => array('cabinets_product_edit','cabinets_product_view','list_cabinets_product_data','save_cabinets_val'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Catalog',
						'value' => 6,
						'link' => 'admin/list_cabinets_catalogues',
						'id' => 'item-6',
						'segment' => array('list_cabinets_catalogues','catalogue_edit','save_catalogue'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Cabinet Section',
						'value' => 7,
						'link' => 'admin/list_cabinets_data',
						'id' => 'item-7',
						'segment' => array('list_cabinets_data','cabinets_edit','save_cabinets_name_val'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Bulletin',
						'value' => 8,
						'link' => 'admin/list_bulletin_data',
						'id' => 'item-8',
						'segment' => array('list_bulletin_data','save_bulletin_val'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Commissions Report',
						'value' => 9,
						'link' => 'admin/user_commissions_report',
						'id' => 'item-9',
						'segment' => array('user_commissions_report'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Tax/Commission/Shipping Totals',
						'value' => 10,
						'link' => 'admin/admin_saving_report',
						'id' => 'item-10',
						'segment' => array('admin_saving_report'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'User Management',
						'value' => 11,
						'link' => 'admin/user_listing',
						'id' => 'item-11',
						'segment' => array('user_listing','edit_user_name','view_full_user_data','save_new_user'),
						'is_badge' => 1,
						'count' => $users
						),array(
						'name' => 'Manage User Role',
						'value' => 12,
						'link' => 'admin/set_admin_under_role',
						'id' => 'item-12',
						'segment' => array('set_admin_under_role'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'User Claims',
						'value' => 13,
						'link' => 'admin/main_admin_claims_order',
						'id' => 'item-13',
						'segment' => array('main_admin_claims_order','view_admin_full_claim_details'),
						'is_badge' => 1,
						'count' => $claims
						),array(
						'name' => 'Users Quotes',
						'value' => 14,
						'link' => 'admin/list_quotes_for_admin',
						'id' => 'item-14',
						'segment' => array('list_quotes_for_admin'),
						'is_badge' => 1,
						'count' => $quotes
						),array(
						'name' => 'Users Shipping Quotes',
						'value' => 15,
						'link' => 'admin/list_shipping_quotes_for_admin',
						'id' => 'item-15',
						'segment' => array('list_shipping_quotes_for_admin','view_admin_full_shipping_quote_data'),
						'is_badge' => 1,
						'count' => $shipQuote
						),array(
						'name' => 'Manage Home Page',
						'value' => 16,
						'link' => 'homepage_manage/home_page_management',
						'id' => 'item-16',
						'segment' => array('home_page_management'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Manage Success/Error Content',
						'value' => 17,
						'link' => 'homepage_manage/pages_content_management',
						'id' => 'item-17',
						'segment' => array('pages_content_management','manage_other_pages_management'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Manage Emails Content',
						'value' => 18,
						'link' => 'emails_manage/email_content_management',
						'id' => 'item-18',
						'segment' => array('email_content_management','edit_emails_content'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Manage SMTP Details',
						'value' => 19,
						'link' => 'emails_manage/smtp_details_management',
						'id' => 'item-19',
						'segment' => array('smtp_details_management'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Terms & Conditions',
						'value' => 20,
						'link' => 'admin/terms_and_conditions',
						'id' => 'item-20',
						'segment' => array('terms_and_conditions'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Contact Us Queries',
						'value' => 21,
						'link' => 'admin/contact_us_queries',
						'id' => 'item-21',
						'segment' => array('contact_us_queries'),
						'is_badge' => 1,
						'count' => $queries
						),array(
						'name' => 'Credit/Debit/ACH Charges',
						'value' => 22,
						'link' => 'admin/credit_card_charges',
						'id' => 'item-22',
						'segment' => array('credit_card_charges'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Sales Tax Management',
						'value' => 23,
						'link' => 'admin/sales_tax_management_admin',
						'id' => 'item-23',
						'segment' => array('sales_tax_management_admin'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Stock Check Requests',
						'value' => 24,
						'link' => 'admin/list_stock_check_quotes_for_admin',
						'id' => 'item-24',
						'segment' => array('list_stock_check_quotes_for_admin','view_admin_full_stock_check_quote_data'),
						'is_badge' => 1,
						'count' => $stockCheckQuote
						),array(
						'name' => 'Paytrace Password Settings',
						'value' => 25,
						'link' => 'admin/admin_config_settings',
						'id' => 'item-25',
						'segment' => array('admin_config_settings'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Fuel Charges Settings',
						'value' => 26,
						'link' => 'admin/fuel_charges_settings',
						'id' => 'item-26',
						'segment' => array('fuel_charges_settings'),
						'is_badge' => "",
						'count' => ""
						),array(
						'name' => 'Order Tracker',
						'value' => 27,
						'link' => 'admin/order_enhanced_details_list',
						'id' => 'item-27',
						'segment' => array('order_enhanced_details_list','order_enhanced_details_show'),
						'is_badge' => "",
						'count' => ""
						),array(
							'name' => 'About Us Settings',
							'value' => 28,
							'link' => 'manage_settings/about_us_settings',
							'id' => 'item-28',
							'segment' => array('about_us_settings'),
							'is_badge' => "",
							'count' => ""
						),array(
							'name' => 'Contact Us Settings',
							'value' => 29,
							'link' => 'manage_settings/contact_us_settings',
							'id' => 'item-29',
							'segment' => array('contact_us_settings'),
							'is_badge' => "",
							'count' => ""
						)
		);
	?>	
    <body>
        <div class="container" style="padding: 20px;">

            <header class="row">

                <!-- Static navbar -->
                <div class="navbar navbar-default cus_head_cls" role="navigation">
                    <div class="container-fluid">
                        <div class="navbar-header admin_toggle_nav_link">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <span class="sr-only">Toggle Navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
							<a class="navbar-brand" href="<?php echo base_url(); ?>admin/dashboard">
								MANAGEMENT PORTAL - Admin
							</a>
							
                            <a class="navbar-brand logout" href="<?php echo base_url(); ?>admin/logout">
								Logout
							</a>
							
                        </div>
                        <div id="contentLeft" class="navbar-collapse collapse">
							<?php   $link = $_SERVER['PHP_SELF'];
							$segment = explode('/',$link);
							$rev_segment = array_reverse($segment);
							$editUrl = $rev_segment[1];
							$url = end($segment);
							?>
								<?php if (session()->get('logged_in')) { 
								$id ="";
					
									foreach($sorting as $key => $value)
									{
										if($key == "loc1"){
											$id = "sortable1";
											$element_id = "ele-1";
										} else if($key == "loc2"){
											$id = "sortable2";
											$element_id = "ele-2";
										} else if($key == "loc3"){
											$id = "sortable3";
											$element_id = "ele-3";
										} else if($key == "loc4"){
											$id = "sortable4";
											$element_id = "ele-4";
										} else {
											$id = "";
										}?>
										<div id ="<?php echo $element_id; ?>"class="main_move"><!--<span class="fa fa-arrows"></span>-->
										<ul id="<?php echo $id; ?>" class="nav navbar-nav connectedSortable">
										<?php
										foreach($value as $kk => $vv){
										$arr = in_array_r($vv, $menu_arr);
										$val = substr($menu_arr[$arr]['id'], strpos($menu_arr[$arr]['id'], "-") + 1);
										?>	
									
											<li id="<?php echo $val; ?>" class ="<?php if(in_array($url, $menu_arr[$arr]['segment']) ||  in_array($editUrl, $menu_arr[$arr]['segment'])) {echo "active ";} else {echo "";} echo $menu_arr[$arr]['id'];?> ui-state-default">
													<a href="<?php echo site_url($menu_arr[$arr]['link']); ?>" class ="<?php if($menu_arr[$arr]['is_badge'] == 1 && $menu_arr[$arr]['count'] > 0) { echo "notification"; } ?>">
														<?php echo $menu_arr[$arr]['name']; ?><?php if($menu_arr[$arr]['is_badge'] == 1 && $menu_arr[$arr]['count'] > 0) { ?><span class="badge"><?php echo $menu_arr[$arr]['count']; ?></span><?php } ?>
													</a> 	
												</li>	
								<?php
										} 
									?>
									</ul></div>
								<?php
									}
								} 
								?>
                        </div>

                    </div>
                </div>

            </header>

            <div id="main" class="row">
                    
                    <?php
                    
                        //$this->router->fetch_class(); // class = controller
                        $fetch_method = \Config\Services::request()->getMethod();
                        if($fetch_method != 'dashboard')
                        {
                            ?>
                              <!--   <div style="margin-bottom: 10px;">
                                      <a href="#" onclick="Javascript: window.history.back();">&#8592; Go Back!</a>  
                                </div> -->
                            <?php
                        }
                    
                    ?>
                    <?php

                    $request = \Config\Services::request();
					$segment = $request->getUri()->getSegment(2);
					if ($segment == "dashboard") {
                    } else {
                    ?>


                <div class="title">
					<h2><?php echo $title; ?></h3>
				</div>
                    
				<?php } ?>
				