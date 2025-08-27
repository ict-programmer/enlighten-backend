<script src="https://api.paytrace.com/assets/e2ee/paytrace-e2ee.js"></script>
<?php echo base_url(); 
echo FCPATH;?>
<form name="DemoForm" id="DemoForm" action="<?php echo base_url(); ?>paytrace/response" method="post">
    <label>Company Name:</label>
    <input id="name" name="name" class="form-control" type="text" value="<?php //echo $name ?>" /><br>
    <label>Address Line 1: </label>
    <input id="street_address" name="street_address" class="form-control" type="text" value="<?php //echo $addr1 ?>" /><br>
    <label>Address Line 2:</label>
    <input id="street_address2" name="street_address2" class="form-control" type="text" value="<?php //echo $addr2 ?>" /><br>
    <label>City:</label>
    <input id="city" name="city" type="text" class="form-control" value="<?php //echo $city ?>" /><br>
    <label>State:</label>
    <input id="state" name="state" type="text" class="form-control" value="<?php //echo $state ?>" /><br>
    <label>Zip:</label>
    <input id="zip" name="zip" type="text" class="form-control" value="<?php //echo $zip ?>" /><br>
    <label>Country:</label>
    <input id="country" name="country" type="hidden" class="form-control" value="US" /><br>
    <label>Payment Amount:</label> 
    <input id="amount" type="text"  name="amount" value="<?php //echo $amount ?>" /><br>
    <label>First Name:</label>
    <input type="text" name="firstName" id="firstName" class="form-control" /><br>
    <label>Last Name:</label>
    <input type="text" name="lastName" id="lastName" class="form-control" /><br>
    <label>Credit Card Number:</label>
    <input id="ccNumber" type="text" class="form-control pt-encrypt" name="ccNumber" placeholder="Credit card number" /><br>
    <label>Expiration Month</label>
    <select name="expiration_month" id="expiration_month" class="form-control">
        <option>01</option>
        <option>02</option>
        <option>03</option>
        <option>04</option>
        <option>05</option>
        <option>06</option>
        <option>07</option>
        <option>08</option>
        <option>09</option>
        <option>10</option>
        <option>11</option>
        <option>12</option>
    </select><br>
    <label>Expiration Year</label>
    <select name="expiration_year" id="expiration_year" class="form-control">
        <option> <?php echo date("Y")?> </option>
        <option> <?php echo date("Y")+1 ?> </option>
        <option> <?php echo date("Y")+2 ?> </option>
        <option> <?php echo date("Y")+3 ?> </option>
        <option> <?php echo date("Y")+4 ?> </option>
        <option> <?php echo date("Y")+5 ?> </option>
        <option> <?php echo date("Y")+6 ?> </option>
        <option> <?php echo date("Y")+7 ?> </option>
        <option> <?php echo date("Y")+8 ?> </option>
        <option> <?php echo date("Y")+9 ?> </option>
        <option> <?php echo date("Y")+10 ?> </option>
        <option> <?php echo date("Y")+11 ?> </option>
        <option> <?php echo date("Y")+12 ?> </option>
        <option> <?php echo date("Y")+13 ?> </option>
        <option> <?php echo date("Y")+14 ?> </option>
        <option> <?php echo date("Y")+15 ?> </option>
        <option> <?php echo date("Y")+16 ?> </option>
        <option> <?php echo date("Y")+17 ?> </option>
        <option> <?php echo date("Y")+18 ?> </option>
        <option> <?php echo date("Y")+19 ?> </option>
        <option> <?php echo date("Y")+20 ?> </option>
    </select><br>
    <label>Security code:</label>
    <input id="ccCSC" type="text" class="form-control pt-encrypt" name="ccCSC" placeholder="Card security code" /><br>
    <input type="submit" id="enterPayment" value="Submit Your Payment" name="commit" />
</form>

<script>
        // This binds the form's submit event
        $(document).ready(function() {
        // do this first, or wrap in a try/catch to ensure the form is never un-hooked
        paytrace.hookFormSubmit('#DemoForm');
        //alert('hii');
        // var url =  "<?php echo PAYTRACE_URL;?>"
        var url =  "<?php echo base_url();?>"
        console.log(url +'public_key.pem');
        // set the key from an AJAX call (in this case via a relative URL)
        paytrace.setKeyAjax(url +'public_key.pem');
        });
</script>