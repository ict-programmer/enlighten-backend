<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style>
* {
    box-sizing: border-box;
    /*overflow-y: hidden;*/
}
.asterisk{color:red;}
.form-bdy{background:#3d3d3d; font-family:verdana; padding:0.7em;}
.form{margin:40px auto; max-width:450px;}
.form label{color:#fff; font-size: 15px; margin:14px 0 8px 0; line-height: 22px; font-weight:700; display: inline-block;}
.form input[type="text"], form input[type="password"], form select{padding: 0 12px; width: 100%; display: block; -moz-border-radius: 2px; -webkit-border-radius: 2px;
border-radius: 2px; cursor: text; font-size: 15px; height: 40px; box-sizing: border-box; box-shadow: none; margin: 0; position: static; outline: none;
border:0;}
.form input[type="submit"]{background:#3ba1da; font-size: 15px; padding:16px 20px; font-weight:400; border-radius:4px; border:0; color:#fff; width:48%; cursor:pointer;}
.form .error p{margin: 5px 0; color: red;}
.message{color:#155724; border:1px solid #c3e6cb; background:#d4edda; padding:.75rem 1rem;}

.form h1{color:#FFF;text-align: center;}
.type-post, .type-page, .type-attachment{background: unset !important;}
#header {
    position: relative;
    width: 100%;
    height: 90px;
    display: flex;
    justify-content: space-around;
    align-items: center;
    background: #1d2022;
    color: #f1f1f1;
    padding: 3em .2em;
}
#header img {
    position: relative;
    height: 100px;
    width: auto;
}
#header span {
    width: 29%;
    text-align: center;
    font-size: 24px;
}
#header span img {
    height: auto;
    width: 10%;
    background: #000;
}
#header button {
    width: 20%;
    height: auto;
    border: 3px solid gold;
    font-size: 18px;
    background: #1d2022;
    background-size: 100% 200%;
    background-image: linear-gradient(to bottom,#1d2022 50%,gold 50%);
    -webkit-transition: background-position 1s,color .5s;
    -moz-transition: background-position 1s,color .5s;
    transition: background-position 1s,color .5s;
    color: #fff;
}

#header button a{color:#22a8d8; text-decoration:none;}

#um-submit-btn
{
   background: #3ba1da;
   cursor: pointer;
}
@media only screen and (max-width: 1030px){
    #header span {
        display: none;
    }

    #registration{
        flex-wrap: wrap;
    }

    *{
    overflow-y: scroll;
    }
}

@media only screen and (max-width: 450px){
    #header h1 {
        font-size:18px;
    }
    #header button {
        width:30%;
    }

    #registration div{
         font-size:22px;
    }

}
.user_middle{
    display:none;
}
</style>
<body class="form-bdy">
<div id="header"> 
	<!-- <img src="https://www.teamcabinets.com/wp-content/uploads/2019/05/logo.jpg" scale="0">  -->
    <a href ="<?php echo base_url();?>">
    <img src="<?php echo FRONT_ASSSETS;?>images/logo.jpg" scale="0"> 
    </a>
	<span>Quality Cabinets <br>Serving the USA <img src="https://cdn.webshopapp.com/shops/94414/files/54959460/the-united-states-flag-icon-free-download.jpg" scale="0"> 
	</span> 
	<span>833-782-2697<br>833-RTA-BOXS</span> 
	<button><a href="<?php echo base_url('login');?>">Login</a></button> 
</div>
<!--  Code start by RS for term and conditions (13-05-20)  -->
<?php 
// Load database
$db = \Config\Database::connect();

// Get terms and conditions
$data = $db->table('site_config')
           ->select('option_value')
           ->where('option_key', 'terms_and_conditions')
           ->get()
           ->getRow()
           ->option_value;

// Get representatives
$representatives = $db->table('user_register')
                      ->select('username, id, user_type')
                      ->where('user_type', 'representatives')
                      ->where('status', 'approval')
                      ->get()
                      ->getResult();
$this->Common_Model = new \App\Models\Common_Model();
$selectStatesData['fields'] ='*';
$selectStatesData['table'] ='team_states';
$statesData = $this->Common_Model->SelectData($selectStatesData);
$states = $statesData;
?>
<!--  Code end by RS for term and conditions (13-05-20)  -->
<form method="post" class="form" id="registrationUserForm">
<h1> Registration Form </h1>
<div class="message" style="display:none;">
</div>
<?php 
$user_type = array(
                    "Representative"=>"representatives",  
                    "Distributor"=>"distributors",  
                    "Showroom"=>"showrooms", 
                    "Dealer"=>"dealers"
                );
 ?>
            <label>Select User Type<span class="asterisk"> *</span></label>
                <select id="usertype" class="usertype" name = "usertype">
                    <option value="empty">--Select User Type--</option>
                    <?php foreach($user_type as $x => $x_value){ ?>
                    <option value="<?php echo $x_value; ?>"<?php echo old('usertype',  $x_value); ?>><?php echo $x; ?></option>
                    <?php } ?>
                </select>
                <div class="err" style="color: red;"></div>
				
			<!--<div class="sel_your_reps"></div>
            <div class="sel_your_reps_back">
               <label>Select Your Representative</label>
                <select id="user_select_rep" name = "user_select_rep">
                    <option value="">--Select Your Representative--</option>
                    <?php //foreach($representatives as $rep){ ?>
                    <option value="<?php //echo $rep->id; ?>"<?php //echo set_select('user_select_rep',  $rep->id); ?>><?php //echo $rep->username." (".ucfirst($rep->user_type).")"; ?></option>
                    <?php //} ?>
                </select>
                <div class="err" style="color: red;"></div> 
            </div>-->

            <label>Username<span class="asterisk"> *</span></label>
            <input type="text" name="username" id="username" size="50" value ="<?php echo old('username');?>" />
            <div class="err" style="color: red;"></div>

            <label>First Name<span class="asterisk"> *</span></label>
            <input type="text" name="firstname" id="firstname" size="50" value ="<?php echo old('firstname');?>" />
            <div class="err" style="color: red;"></div>

            <div class="user_middle"><label>Middle Name<span class="asterisk"> *</span></label>
            <input type="text" name="middlename" size="50" value ="" /></div>

            <label>Last Name<span class="asterisk"> *</span></label>
            <input type="text" name="lastname" id="lastname" size="50" value ="<?php echo old('lastname');?>" />
            <div class="err" style="color: red;"></div>

            <label>Address<span class="asterisk"> *</span></label>
            <textarea name="user_address" size="50" id="user_address" class="form-control" /><?php echo old('user_address');?></textarea>
            <div class="err" style="color: red;"></div>

            <label>City<span class="asterisk"> *</span></label>
            <input type="text" name="user_city" id="user_city" size="50" value ="<?php echo old('user_city');?>"/>
            <div class="err" style="color: red;"></div>

            <label>State<span class="asterisk"> *</span></label>
			<select id="user_state" name = "user_state">
                    <option value="">--Select Your State--</option>
                    <?php foreach($states as $states_val){ ?>
                    <option value="<?php echo $states_val['state']; ?>"<?php echo old('user_state',  $states_val['state']); ?>><?php echo $states_val['state']; ?></option>
                    <?php } ?>
            </select>
            <div class="err" style="color: red;"></div>
			
			<div class="county_div" style="display:none;">
				<label>County<span class='asterisk'> *</span></label>
				<div class="county_field"></div>
			</div>

            <label>Zip Code<span class="asterisk"> *</span></label>
            <input type="text" name="user_zip" id="user_zip" size="50" value ="<?php echo old('user_zip');?>"/>
            <div class="err" style="color: red;"></div>

            <label>Country<span class="asterisk"> *</span></label>
            <?php if(old('user_country')) {?>
            <input type="text" name="user_country" id="user_country" size="50" value ="<?php echo old('user_country');?>"/>
            <?php } else {?>
            <input type="text" name="user_country" size="50" value ="USA"/>
            <?php } ?>
            <div class="err" style="color: red;"></div>

            <label>Phone<span class="asterisk"> *</span></label>
            <input type="text" name="userphone" id="userphone" size="50" value ="<?php echo old('userphone');?>"/>
            <div class="err" style="color: red;"></div>
			
			<label>Company Name<span class="asterisk"> *</span></label>
            <input type="text" name="usercompanyname" id="usercompanyname" value ="<?php echo old('usercompanyname');?>"/>
            <div class="err" style="color: red;"></div>

            <label>Email Address<span class="asterisk"> *</span></label>
            <input type="text" name="useremail" size="50" id="useremail" value ="<?php echo old('useremail');?>"/>
            <div class="err" style="color: red;"></div>

            <label>Password<span class="asterisk"> *</span></label>
            <input type="password" name="userpwd" size="50" id="userpwd" value ="<?php echo old('userpwd');?>"/>
            <div class="err" style="color: red;"></div>

            <label>Confirm Password<span class="asterisk"> *</span></label>
            <input type="password" name="passconf" id="passconf" value="<?php echo old('passconf');?>" size="50" />
            <div class="err" style="color: red;"></div>

            <label>Question: 
           <span class="cap_qu"><?php echo $math_captcha_question;?></span><span class="asterisk"> *</span></label>  
           <input type="text" name="math_captcha" id="math_captcha" size="50" value =""/>
            <?php //echo form_input('math_captcha');?>
            <div class="err" style="color: red;"></div>
            </br>
            <input type="checkbox" name="robot_checkbox" class="robot_checkbox" /><span style="color:white"> Leave this blank if you are Human.</span>

        </br>
            <input type="checkbox" name="checkbox" required value="check" <?php echo old('checkbox', 'check'); ?> id="agree" size="50" /> 
            <span style="color:white"> I have read and agree to the <a href="#" data-toggle="modal" data-target="#myModal"> Terms and Conditions </a>and Privacy Policy </span>
            <div class="err" style="color: red;"></div>
            <div><br><input type="submit" name ="submit" value="Register" id="reg_sub"/> <a href="<?php echo base_url('/login');?>" style="display: inline-block; float: right; color: #fff; padding: 14px 0px;">Login Here</a></div><br>
			
			
        </form>


              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
              
                <div class="modal-dialog">
                
                  <!-- Modal content-->
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                      <h4 class="modal-title">Terms and Conditions</h4>
                    </div>
                    <div class="modal-body">
                      <p><?php echo $data; ?></p>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                  
                </div>
              </div>
            

</body> 

<script>
   
    var url_selected_val = "<?php echo service('request')->getGet('type') ?? 'empty'; ?>";
    if(url_selected_val == "rep"){
        $("#usertype option[value='representatives']").attr('selected', 'selected');
    } else if(url_selected_val == "showroom"){
        $("#usertype option[value='showrooms']").attr('selected', 'selected');
    } else if(url_selected_val == "dealer"){
        $("#usertype option[value='dealers']").attr('selected', 'selected');
    } else if(url_selected_val == "distributor") {
        $("#usertype option[value='distributors']").attr('selected', 'selected');
    } else {
        //$("#usertype option[value='empty']").attr('selected', 'selected');
    }

    $('.message').fadeOut(5000);

    $("select.usertype").change(function(){
        var selectedUserType = $(this).children("option:selected").val();
      //alert(selectedUserType);
      if(selectedUserType == "representatives")
      {
        $('.sel_your_reps').hide();
      } 
      else 
      {
        $('.sel_your_reps').hide();
      }
    });
    $(document).ready(function () {
    var selectedUserType = $("select.usertype").children("option:selected").val();
    if(selectedUserType == "representatives" || selectedUserType == "empty")
      {
        $('.sel_your_reps').hide();
      } 
      else 
      {
        $('.sel_your_reps').hide();
      }
    });
	
	$(document).on('change', 'select#user_state', function() {
        var state = $(this).children("option:selected").val();
        var url = "<?php echo base_url(); ?>home/getUserCounties";
        $.ajax(
	 	{
	 		url: url,
	 		data :{state:state},
	 		method : "POST",
			dataType: 'json',
	 		success: function(result)
	 		{		//console.log(result);
    			    $('.county_field').html(result.html);
					$(".cap_qu").html(result.cap_ques);
    			    $('.county_div').css('display','block');
	    	}
		});
    });
	
	$("#registrationUserForm").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#reg_sub").val('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url(); ?>home/save_user_registration";
                $.ajax({
                type : 'POST',
                url : url ,
				data: new FormData(this), 
				contentType: false,             
				processData:false,
				dataType: 'json',       
                success : function(data){
                	
                    $("#reg_sub").val('Submit').removeAttr('disabled');
                    if(data=="success"){
						$('.message').css('display','block');
						$(".message").html('You are successfully registered');
						$('#registrationUserForm').trigger("reset");
						window.scrollTo(0, 0);
						$(".message").fadeOut(3000);
						//setTimeout(function(){  }, 3000);
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
						$(".cap_qu").html(data.cap_ques);
						$("#math_captcha").val("");
                    }
                }
                }); 
        });
</script>