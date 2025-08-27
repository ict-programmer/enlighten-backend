
  <!-- Right side column. Contains the navbar and content of the page -->
  <div class="content-wrapper">

	<!-- Main content -->
	<section class="content" style="padding-top:40px;">
	  <!-- Main row -->
	  <div class="row">
		<div class="col-xs-12">
			<div class="box">
				<div class="box-header">
				  <h3 class="box-title">List Upload File</h3>
				</div><!-- /.box-header -->
				<div class="box-body">
				  <table id="example1" class="table table-bordered table-striped">
					<thead>
					  <tr>
						<th>Id</th>
						<th>File Name</th>
						<th>Action</th>
					  </tr>
					</thead>
					<tbody>
					  <?php
							
							if(!empty($upload_file))
							{	
								foreach($upload_file as $val)
								{
					  ?>					  
						  <tr>
							<td><?php echo $val->id; ?></td>
							<td><?php echo $val->file_name; ?></td>
							<td><a href="<?php echo base_url(); ?>admin/update_upload_file/<?php echo $val->id; ?>">Edit</a> || <a href="<?php echo base_url(); ?>admin/delete_upload_file/<?php echo $val->id; ?>">Delete</a></td>
						  </tr>
					  <?php } } ?>
					</tbody>
				  </table>
				</div><!-- /.box-body -->
			  </div><!-- /.box -->
		  </div>
	  </div><!-- /.row (main row) -->

	</section><!-- /.content -->
  </div><!-- /.content-wrapper -->
  
</div><!-- ./wrapper -->
