
<h2>View User Details</h2>

<div class="table-responsive">
    <?php
		$db = \Config\Database::connect();
		$pointFactorId = $all_user_data[0]->point_factor;
		$builder = $db->table('point_factor');
		$query1 = $builder->where('id', $pointFactorId)->get();
        $results = $query1->getResultArray();
    ?>
	<table id="data-listing" class="table table-striped table-bordered" cellspacing="0" width="100%">
		<thead>
		    <tr>
		        <th>ID</th>
		        <td><?php echo $all_user_data['0']->id; ?></td>
		    </tr>
		     <tr>
		        <th>User Type</th>
		        <?php if($all_user_data['0']->user_type == "affiliate" || $all_user_data['0']->user_type == "sub-affiliate"){ ?>
		        	<td>Customer</td>
		        <?php } else { ?>
		        	<td><?php echo $all_user_data['0']->user_type; ?></td>
		        <?php } ?>
		    </tr>
		     <tr>
		        <th>User Name</th>
		        <td><?php echo $all_user_data['0']->username; ?></td>
		    </tr>
		     <tr>
		        <th>First Name</th>
		        <td><?php echo $all_user_data['0']->first_name; ?></td>
		    </tr>
		     <tr>
		        <th>Last Name</th>
		        <td><?php echo $all_user_data['0']->last_name; ?></td>
		    </tr>
		     <tr>
		        <th>Address</th>
		        <td><?php echo $all_user_data['0']->address; ?></td>
		    </tr>
		     <tr>
		        <th>City</th>
		        <td><?php echo $all_user_data['0']->city; ?></td>
		    </tr>
		     <tr>
		        <th>State</th>
		        <td><?php echo $all_user_data['0']->state; ?></td>
		    </tr>
		     <tr>
		        <th>Zip</th>
		        <td><?php echo $all_user_data['0']->zipcode; ?></td>
		    </tr>
		     <tr>
		        <th>Cell Phone</th>
		        <td><?php echo $all_user_data['0']->cell_phone; ?></td>
		    </tr>
		     <tr>
		        <th>Email</th>
		        <td><?php echo $all_user_data['0']->email; ?></td>
		    </tr>
		    <!--  <tr>
		        <th>Office Phone</th>
		        <td><?php //echo $all_user_data['0']->office_phone; ?></td>
		    </tr> -->
		     <tr>
		        <th>Business Name</th>
		        <td><?php echo $all_user_data['0']->business_name; ?></td>
		    </tr>
		     <!-- <tr>
		        <th>Website URL</th>
		        <td><?php //echo $all_user_data['0']->website_url; ?></td>
		    </tr>
		     <tr>
		        <th>Point Factor</th>
		        <td><?php //echo $all_user_data['0']->point_factor; ?></td>
		    </tr> -->
		    <tr>
		        <th>Status</th>
		        <td><?php echo ($all_user_data['0']->status == "approval") ? "Approved" : "Un-Approved"; ?></td>
		    </tr>
			<tr>
		        <th>Gross Sales</th>
		        <td>
					<?php
						$Id = $all_user_data[0]->id;
						$builder = $db->table('manage_commissions');
						$query1 = $builder->where('user_id', $Id)->get();
						$results = $query1->getResultArray();
						if (!empty($results)) {
							echo $results[0]['gross_sales'];
						} else {
							echo "";
						}
					?>
				</td>
		    </tr>
			<tr>
		        <th>Created On</th>
		        <td><?php echo $all_user_data['0']->create_at_date; ?></td>
		    </tr>
		</thead>
	</table>

</div>