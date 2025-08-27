<?php 

?>
<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
<style>
* {
    box-sizing: border-box;
    /*overflow-y: hidden;*/
}
a {
    text-decoration: none !important;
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
.login_error{color:red; text-align: center;}
.name_error{color:red;}
.password_error{color:red;}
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

.field-icon {
  position: absolute; 
  right: 0; 
  top: 56px; 
  cursor: pointer; 
  margin-right:11px;
}
</style>
<body class="form-bdy">
<div id="header"> 
    <a href ="<?php echo base_url();?>">
  <img src="<?php echo FRONT_ASSSETS;?>images/logo.jpg" scale="0"> 
</a>
  <span>Quality Cabinets <br>Serving the USA <img src="https://cdn.webshopapp.com/shops/94414/files/54959460/the-united-states-flag-icon-free-download.jpg" scale="0"> 
  </span> 
  <span>833-782-2697<br>833-RTA-BOXS</span> 
    
</div>
<div class ="login_error"></div>
 <?php //echo validation_errors(); ?>
<form id ="login_form" method="post" class="form"> 
<h1> Login </h1>
          <div class="form-group">
            <label>Username<span class="asterisk"> *</span></label>
            <input type="text" name="login_useremail" id="login_useremail" size="50" value ="<?php if(isset($_COOKIE["loginId"])) { echo $_COOKIE["loginId"]; } ?>"/>
            <span class="err" style="color: red;"></span>
          </div>

          <div class="form-group" style="position: relative;">    
            <label>Password<span class="asterisk"> *</span></label>
            <span  toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"> </span>
            <input type="password" name="login_userpwd" id="login_userpwd" size="50" value ="<?php if(isset($_COOKIE["loginPass"])) { echo $_COOKIE["loginPass"]; } ?>"/>
          
            <span class="err" style="color: red;"></span>
          </div> 
          
          <div class="form-group">
            <label>
                <input type="checkbox" name="remember" <?php if(isset($_COOKIE["loginId"])) { ?> checked="checked" <?php } ?>> Remember Me
            </label>                                    
          </div> 
          
            <div><br><input type="submit" id ="btn-login" name ="btn-login" value="Login" /> <a href="<?php echo base_url('forgotpassword');?>" style="display: inline-block; float: right; color: #fff; padding: 14px 0px;">Forgot Password</a></div> 
 <div class="form-group">    
 <a class="reg_anc" href="<?php echo base_url('registration');?>" style="display: inline-block; float: right; color: #fff; padding: 14px 0px; background: #374757; width: 100%; text-align: center; margin-top: 20px;"> Register Here</a>
            
        </div> 
        </form>
       

</body> 

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>

$(".toggle-password").click(function() {

  $(this).toggleClass("fa-eye fa-eye-slash");
  var x = document.getElementById("login_userpwd");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
});


$('body').keypress(function(e){
if (e.keyCode == 13)
{
    $('#login_form').submit();
}
});    
     $("#login_form").on('submit', function(e){
            e.preventDefault();
            $(".err").html('');
                $("#btn-login").html('Saving...').attr('disabled', 'disabled');
                var url = "<?php echo base_url('user_login');?>";
                //var data = $('#cabinets_form').serializeArray(); 
                $.ajax({
                type : 'POST',
                url : url ,
                data: new FormData(this), 
                contentType: false,             
                processData:false,
                dataType: 'json', 
                success : function(data){
                    $("#btn-login").html('Save').removeAttr('disabled');
                    if(data =="success"){
                        window.location.href = "<?php echo base_url('admin/teamcabinets_dashboard');?>";
                    }else{
                        $.each(data.errors, function(ind, val){
                           $("#"+ind).next('.err').html(val); 
                        });
                    }
                    if(data.login_error!==""){
                       $('.login_error').html(data.login_error);
                    }

                }
                }); 
        });


</script>

