
<style type="text/css">
.container form 
{
    max-width: 100% ! important;
}
.description_title
{
	margin: 0 ! important;
    margin-bottom: 10px ! important;
    color: blue ! important;
}
</style>
	<div class="table-responsive">
		<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th>Pages</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($others_pages_content_data as $key => $value){ ?>
				<tr>
						<td><?php echo $value['title']; ?></td>
						<td><a href="<?php echo site_url('homepage_manage/manage_other_pages_management')."/".$value['id']; ?>"><i class="fa fa-edit"></i> Edit</a></td>
				</tr>
				<?php } ?>
			</tbody>
				
				
			
		</table>
	</div>		