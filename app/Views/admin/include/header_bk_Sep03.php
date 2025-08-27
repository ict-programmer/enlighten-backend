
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
		
        <style>
            .element-select2-new-term-field
            {

            }

            .element-select2-new-term-btn
            {
                margin: 5px 0px;
            }
			.nav>li>a{padding: 15px 8px;}
        </style>

    </head>
	<?php
		if(isset($_SESSION['logged_in']['username']))
		{
			if($_SESSION['logged_in']['role'] != "admin")
			{
				header('Location: '.base_url().'admin/teamcabinets_dashboard');
			}
		}
	?>	
    <body>
        <div class="container" style="padding: 20px;">

            <header class="row">

                <!-- Static navbar -->
                <div class="navbar navbar-default" role="navigation">
                    <div class="container-fluid">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <span class="sr-only">Toggle Navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                            <a class="navbar-brand" href="<?php echo base_url(); ?>admin/dashboard">
								MANAGEMENT PORTAL - Admin
							</a>
                        </div>

                        <div class="navbar-collapse collapse">
							
							<ul class="nav navbar-nav navbar-right">
								<?php if (isset($this->session->userdata['logged_in'])) { ?>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Order<span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/order_list'); ?>">Listing</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Payment Getway <span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/payment_getway_list'); ?>">Listing</a></li>
										<li><a href="<?php echo site_url('admin/payment_getway_save'); ?>">Add New</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Download<span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/list_user_download_file'); ?>">Listing</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Cabinets<span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/list_cabinets_product_data'); ?>">Listing</a></li>
										<li><a href="<?php echo site_url('admin/save_cabinets_val'); ?>">Add New</a></li>
										<li><a href="<?php echo site_url('admin/list_cabinets_data'); ?>">Cabinets Name</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Bulletin<span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/list_bulletin_data'); ?>">Listing</a></li>
										<li><a href="<?php echo site_url('admin/save_bulletin_val'); ?>">Add New</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Manage Inventory<span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/manage_inventory_list'); ?>">Listing</a></li>
										<li><a href="<?php echo site_url('admin/save_inventory_val'); ?>">Add New</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Manage Commissions <span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/user_commissins_list'); ?>">Listing</a></li>
									</ul>
								</li>
								 <li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										User Management <span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/user_listing'); ?>">Listing</a></li>
										<li><a href="<?php echo site_url('admin/save_new_user'); ?>">Add New</a></li>
									</ul>
								</li>
								<li class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" href="#">
										Manage Point Factor <span class="caret"></span>
									</a>

									<ul class="dropdown-menu">
										<li><a href="<?php echo site_url('admin/list_point_factor_fucntion'); ?>">Listing</a></li>
										<li><a href="<?php echo site_url('admin/save_point_factor'); ?>">Add New</a></li>
									</ul>
								</li>
								<li>
									<a href="<?php echo site_url('admin/logout'); ?>">Logout</a>
								</li>
								<?php } ?>
							</ul>
                        </div>

                    </div>
                </div>

            </header>

            <div id="main" class="row">
				