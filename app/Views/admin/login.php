<?php
    echo "<div class='error_msg'>";
    $session = session();

    if ($session->has('logged_in_err')) { 
        echo $session->get('logged_in_err')['error_message']; 
        $session->remove('logged_in_err');
    }
    echo "</div>";
?>
	
<h2>Admin Login</h2>	
<div class="form-container">
  
  <form action="<?php echo base_url(); ?>admin/login" method="post" accept-charset="utf-8"  role="form">
	
    <fieldset class="scheduler-border">
      <div class="control-group">
        <div class="form-group">
          <label>User Name</label>
          <input name="user_name" value="" type="text" class="form-control" />
        </div>

        <div class="form-group">
          <label>Password</label>
          <input name="password" value="" type="password" class="form-control" />
        </div>
      </div>
    </fieldset>
   
	<a href="admin/forgot_password">Forgot Password</a>
    <br /> <br />
    <input name="btn_submit" type="submit" class="btn btn-info" value="Submit" />
  </form>
  
</div>