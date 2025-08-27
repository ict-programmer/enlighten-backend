
	</div> <!-- #main -->
	 
    <footer class="row">
		

        <script src="<?php echo base_url(); ?>assets/admin/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/admin/js/moment.js"></script>
		<script src="<?php echo base_url(); ?>assets/admin/js/bootstrap-datetimepicker.min.js"></script>

        <script src="<?php echo base_url(); ?>assets/admin/js/jquery-ui.custom.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/admin/js/fullcalendar.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/admin/js/lang-all.js"></script>


        <script src="<?php echo base_url(); ?>assets/admin/js/custom.js"></script>

        <script src="<?php echo base_url(); ?>assets/admin/js/editor.js"></script>
		
		<script>

		$(function() {
            $('.custom_image_pop').on('click', function() {
                $('.image_admin_preview').attr('src', $(this).attr('src'));
                $('#image_admin_modal').modal('show');   
            });     
		});
			$(document).ready(function()
			{
				$(".select_user_send_option").change(function()
				{
					var select_val = $(this).val();
					if(select_val == 'specific_user')
					{
						$(".custom_user_type_select_div_cls").css("display","block");
					}else{
						$(".custom_user_type_select_div_cls").css("display","none");
					}
				});
				
				/*$(".user_type").change(function()
				{
					var select_val = $(this).val();
					$.ajax({
						type: "post",
						url: "<?php echo base_url(); ?>admin/get_point_factor",
						data: {select_val:select_val},
						success:function(data)
						{
							
						}	
					});
				});*/
			});	

			$("#select_cabinet_val").click(function(){
			var val = $(this).val();
			if(val == 25)
			{
				$(".door_color_no_req_1").hide();
				$(".door_color_no_req_2").hide();
			}
			else
			{
				$(".door_color_no_req_1").show();
				$(".door_color_no_req_2").show();
			}

		});	

		$(document).ready(function(){
			var val = $("#update_select_cabinet_val").val();
			if(val == 25)
			{
				$(".door_color_no_req_1").hide();
				$(".door_color_no_req_2").hide();
			}

		});


		$("#update_select_cabinet_val").click(function(){
			var val = $(this).val();
			if(val == 25)
			{
				$(".door_color_no_req_1").hide();
				$(".door_color_no_req_2").hide();
			}
			else
			{
				$(".door_color_no_req_1").show();
				$(".door_color_no_req_2").show();
			}

		});
		$('.message').fadeOut(10000);
		</script>
		<script src ="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>				
		<script>
		 $(function() {
			$( "#sortable1, #sortable2, #sortable3, #sortable4" ).sortable({
			  connectWith: ".connectedSortable",
			  update:function() {
					submit();                                                            
				}
			}).disableSelection();
		  });

		function submit(){
			var idsInOrder = $("#sortable1").sortable("toArray");
			var idsInOrder1 = $("#sortable2").sortable("toArray");
			var idsInOrder2 = $("#sortable3").sortable("toArray");
			var idsInOrder3 = $("#sortable4").sortable("toArray");  
			var url = "<?php echo base_url(); ?>admin/sorting_menu_ordering";
			$.ajax({
				  data: {loc1: idsInOrder, loc2: idsInOrder1,loc3: idsInOrder2, loc4: idsInOrder3},
				type: 'POST',
				url: url
			});
		}

		$('.logout').on('click', function(){
			return confirm('Are you sure you want to logout?');
		});
		</script>
		
<!-- 		
        <div style="padding-bottom: 10px;">
        	<a href="<?php echo base_url(); ?>admin/dashboard">Back to main website!</a>
        </div>
		
		<div id="copyright text-right">Copyright © 2018 Management Portal</div> -->
		
    </footer>

 </div><!-- .container -->