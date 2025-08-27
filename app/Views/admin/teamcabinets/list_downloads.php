<div class="content-wrapper" style="min-height: 331px;">
	<section class="content" style="padding-top:40px;">
		<!-- Main row -->
		<div class="row">
			<div class="col-xs-12">
				<?php
					if(!empty($get_upload_file))
					{
						foreach($get_upload_file as $get_upload_file1)
						{
				?>
				<div class="col-lg-4">
					<div class="box box-solid box-info" style="text-align: center;">
						<iframe src="https://docs.google.com/gview?url=<?php echo base_url(); ?>/assets/admin/manage_document/<?php echo $get_upload_file1['document_name']; ?>&embedded=true" style="width:100%; height:300px;" frameborder="0"></iframe>
						<a style="font-size: 18px;" href="<?php echo base_url(); ?>assets/admin/manage_document/<?php echo $get_upload_file1['document_name']; ?>" download>Download</a>
					</div>
				</div>
				<?php } } ?>
			</div>
		</div>
	</section>			
</div>	