<style>
.btn_cent{
	text-align: center;
	margin-top: 30px;
}
.btn_cus{
	
    text-decoration: none;
    color: #fff;
    background-color: #3c8dbc;
    padding: 10px;
    margin-top: 15px;
    border-radius: 5px;
}
.cus_txt_cls{
text-align: center;
margin-top: 100px;
}
a:hover{
	text-decoration: none;
	color:#fff;
}
</style>
<div class="content-wrapper">
	<section class="content" style="padding-top:30px;">
        <h2><?php //echo $title; ?></h2> 
        <div class="content_thank_page">
        	<div class="cus_txt_cls"><?php echo $thanks_content['page_content']; ?></div>
			<div class='btn_cent'><a class='btn_cus' href ='<?php echo base_url();?>admin/view_full_order_details/<?php echo $last_order_id;?>'>View Order</a></div>	
        </div>
	</section>
</div>

