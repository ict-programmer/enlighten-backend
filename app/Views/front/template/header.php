<!doctype html>
<html lang="en">
    <head>
      <?php 
      // if($_SERVER['REMOTE_ADDR'] == '202.164.57.195'){
        $base_url = base_url();
        $current_url = current_url();
        $key = explode('/',$current_url);
        if(empty($current_url)){
          $final_key = 'homepage';
        }else{
          $final_key = end($key);
        }
        $info = get_meta_info($final_key);
        if(!empty($info)){
          echo '<meta name="description" content="'.$info['meta_description'].'">';
          echo '<meta name="title" content="'.$info['meta_title'].'">';
          echo '<meta name="keywords" content="'.$info['meta_keywords'].'">';
        }
      // }
      ?>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="<?php echo FRONT_ASSSETS;?>css/bootstrap.min.css">
	
		<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="<?php echo FRONT_ASSSETS;?>css/style.css">

        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


        <title>Team Cabinet</title>
    </head>
    
    <body>


<div class="top-rw">
    <div class="container-fluid">
	    <div class="row">
		<div class="col-md-5">
			<i class="zmdi zmdi-phone"></i> &nbsp; <?php echo $header_sec_data->phone_num; ?>
		</div>
		<div class="col-md-7">
		   <p><span> <?php echo $header_sec_data->header_text; ?></span> <a href="<?php echo base_url('login'); ?>" class="btn btn-primary">Login</a></p>
		</div>
		</div>
	</div>	
</div>

    <!-- Header start here-->
    <header class="navbar navbar-dark  navbar-expand-md ">
  <a href ="<?php echo base_url();?>" class="navbar-brand mr-0"><img src="<?php echo FRONT_ASSSETS;?>images/<?php echo $header_sec_data->logo; ?>" alt="logo"/></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
  <ul class="navbar-nav ml-md-auto">
    <a class="p-2" href="<?php echo base_url('about-us'); ?>">About Us</a>
    <a class="p-2" href="<?php echo base_url('registration'); ?>/?type=rep">Register as Representative</a>
    <a class="p-2" href="<?php echo base_url('registration'); ?>/?type=distributor">Register as Distributor</a>
    <a class="p-2" href="<?php echo base_url('registration'); ?>/?type=showroom">Register as Showroom</a>
    <a class="p-2" href="<?php echo base_url('registration'); ?>/?type=dealer">Register as Dealer</a>
    <a class="p-2" href="<?php echo base_url('registration'); ?>/?type=">Register as Installer</a>
    <a class="p-2" href="<?php echo base_url('contact-us'); ?>">Contact Us</a>
  </ul>
  </div>
</div>
    </header>

    <!-- Header end here-->
