<?php
namespace App\Models;
use CodeIgniter\Model;

class Payment_Model extends Model 
{
	public function __construct() {
		parent::__construct();
			include APPPATH . 'ThirdParty/PhpJsonApiSamples/PhpApiSettings.php';
			include APPPATH . 'ThirdParty/PhpJsonApiSamples/Utilities.php';
			include APPPATH . 'ThirdParty/PhpJsonApiSamples/Json.php';
	}	
	function index($type)
	{
		   $oauth_result = oAuthTokenGenerator();

        //call a function of Utilities.php to verify if there is any error with OAuth token.
        $oauth_moveforward = isFoundOAuthTokenError($oauth_result);

        //If IsFoundOAuthTokenError results True, means no error
        //next is to move forward for the actual request
 
        if(!$oauth_moveforward){
            //Decode the Raw Json response.
            $json = jsonDecode($oauth_result['temp_json_response']);

            //set Authentication value based on the successful oAuth response.
            //Add a space between 'Bearer' and access _token
            $oauth_token = sprintf("Bearer %s",$json['access_token']);

            // Build the transaction
           $fresult = $this->buildTransaction($oauth_token,$type);
            return $fresult;

        }

     
	}


        function buildTransaction($oauth_token,$type){
            // Build the request data
            $request_data = $this->buildRequestData($type);
			//echo "<pre>";print_r($request_data);die;
			
            //call to make the actual request
			if($type=="ach"){
				$result = processTransaction($oauth_token,$request_data, URL_ACCOUNT_SALE );
			} else {
				$result = processTransaction($oauth_token,$request_data, URL_KEYED_SALE );
			}
            //$result = processTransaction($oauth_token,$request_data, URL_KEYED_SALE );

            /*echo "<br>json_response : " . $result['json_response'];
            echo "<BR>curl_error : ".$result['curl_error'];
            echo "<br>http_status_code :".  $result['http_status_code'];
             */
            //check the result
 		  $res = $this->verifyTransactionResult($result);
          return $res;

        }

        function buildRequestData($type){
		
			if($type=="credit_card"){
				$date = explode('/', $_POST['expiry_date']);
			} else {
				$date = explode('/', $_POST['debit_expiry_date']);
			}

            //you can assign the values from any input source fields instead of hard coded values.
           /* $request_data = array(
                "amount" => $_POST['custom_all_cart_total'],
                "credit_card" => array(
                    "encrypted_number" => $_POST['card_number'],
                    "expiration_month" => $date[0],
                    "expiration_year" => $date[1]
                    ),
                "integrator_id" => '92371rHTLxWk',
                "encrypted_csc" => $_POST['cvv_number'],
                "billing_address" => array(
                    "name" => $_POST['checkout_fname'],
                    "street_address" => $_POST['checkout_address'],
                    "city" => $_POST['checkout_city'],
                    "state" => $_POST['checkout_state'],
                    "zip" => $_POST['checkout_zipcode']
                ));*/
			if($type=="ach"){
				$request_data = array(
                "amount" => $_POST['custom_all_cart_total'],
                "check_type" => "SALE",
                "check" => array(
                    "account_number" => $_POST['account_number'],
                    "routing_number" => $_POST['route_number'],
                    ),
                "integrator_id" => '92371rHTLxWk',
                "billing_address" => array(
                    "name" => $_POST['ach_checkout_fname'],
                    "street_address" => $_POST['ach_checkout_address'],
                    "city" => $_POST['ach_checkout_city'],
                    "state" => $_POST['ach_checkout_state'],
                    "zip" => $_POST['ach_checkout_zipcode']
                ));
			} else if($type=="credit_card") {
				$request_data = array(
                "amount" => $_POST['custom_all_cart_total'],
                "credit_card" => array(
                    "number" => $_POST['card_number'], 
                    "expiration_month" => $date[0],
                    "expiration_year" => $date[1]
                    ),
                "integrator_id" => '92371rHTLxWk',
                "csc" => $_POST['cvv_number'],
                "billing_address" => array(
                    "name" => $_POST['checkout_fname'],
                    "street_address" => $_POST['checkout_address'],
                    "city" => $_POST['checkout_city'],
                    "state" => $_POST['checkout_state'],
                    "zip" => $_POST['checkout_zipcode']
                ));
			} else {
				$request_data = array(
                "amount" => $_POST['custom_all_cart_total'],
                "credit_card" => array(
                    "number" => $_POST['debit_card_number'],
                    "expiration_month" => $date[0],
                    "expiration_year" => $date[1]
                    ),
                "integrator_id" => '92371rHTLxWk',
                "csc" => $_POST['debit_cvv_number'],
                "billing_address" => array(
                    "name" => $_POST['debit_checkout_fname'],
                    "street_address" => $_POST['debit_checkout_address'],
                    "city" => $_POST['debit_checkout_city'],
                    "state" => $_POST['debit_checkout_state'],
                    "zip" => $_POST['debit_checkout_zipcode']
                ));
			}

            $request_data = json_encode($request_data);

            //optional : Display the Jason response - this may be helpful during initial testing.
            // echo "<h5>";
            // displayRawJsonRequest($request_data);
            // echo "<BR><BR></h5>";

            return $request_data ; 
        }

        //This function is to verify the Transaction result
        function verifyTransactionResult($trans_result){

            //Handle curl level error, ExitOnCurlError
            if($trans_result['curl_error'] ){
                echo "<img src = '/img/xmark.png'>";
                echo "<br>Error occcured : ";
                echo '<br>curl error with Transaction request: ' . $trans_result['curl_error'] ;
                exit();
            }

            //If we reach here, we have been able to communicate with the service,
            //next is decode the json response and then review Http Status code, response_code and success of the response

            $json = jsonDecode($trans_result['temp_json_response']);
            return $json;
            exit();
            if($trans_result['http_status_code'] != 200){
                if($json['success'] === false){
                    //echo "<img src = '/img/xmark.png'>";
                    //echo "<br><br>Transaction Error occurred : ";

                    //Optional : display Http status code and message
                    //displayHttpStatus($trans_result['http_status_code']);

                    //Optional :to display raw json response
                    //displayRawJsonResponse($trans_result['temp_json_response']);

                  //  echo "<H1>Payment :  FAILED !</h1>";
                    //to display individual keys of unsuccessful Transaction Json response
                    // $this->displayKeyedTransactionError($json) ;
                    echo $json;
                }
                else {
                    //In case of some other error occurred, next is to just utilize the http code and message.
                    echo "<img src = '/img/xmark.png'>";
                    echo "<br><br> Request Error occurred !" ;
                    displayHttpStatus($trans_result['http_status_code']);
                }
            }
            else
            {
                // Optional : to display raw json response - this may be helpful with initial testing.
                //displayRawJsonResponse($trans_result['temp_json_response']);

                // Do your code when Response is available and based on the response_code.
                // Please refer PayTrace-Error page for possible errors and Response Codes

                // For transation successfully approved
                if($json['success']== true && $json['response_code'] == 101){
                    //echo "<img src = '/img/checkmark.png'>";
                    //echo "<br><br>Keyed sale :  Success !";
                    //displayHttpStatus($trans_result['http_status_code']);
                    //to display individual keys of successful OAuth Json response
                    // $this->displayKeyedTransactionResponse($json);
                     echo  $json;
                }
                else{
                    //Do you code here for any additional verification such as - Avs-response and CSC_response as needed.
                    //Please refer PayTrace-Error page for possible errors and Response Codes
                    //success = true and response_code == 103 approved but voided because of CSC did not match.
                }
            }

        }

        //This function displays keyed transaction successful response.
        function displayKeyedTransactionResponse($json_string){

            //optional : Display the output

            //echo "<br><br> Keyed Sale Response : ";
            //since php interprets boolean value as 1 for true and 0 for false when accessed.
            echo "<br>PAYMENT : ";
            echo $json_string['success'] ? 'SUCCESS' : 'FAILED';
            //echo "<br>response_code : ".$json_string['response_code'] ;
            echo "<br>status_message : ".$json_string['status_message'] ;
            echo "<br>transaction_id : ".$json_string['transaction_id'] ;
            echo "<br>approval_code : ".$json_string['approval_code'] ;
            //echo "<br>approval_message : ".$json_string['approval_message'] ;
            //echo "<br>avs_response : ".$json_string['avs_response'] ;
            //echo "<br>csc_response : ".$json_string['csc_response'] ;
            //echo "<br>external_transaction_id: ".$json_string['external_transaction_id'] ;
            echo "<br>masked_card_number : ".$json_string['masked_card_number'] ;

        }

        //This function displays keyed transaction error response.
        function displayKeyedTransactionError($json_string){
            //optional : Display the output
            //echo "<br><br> Keyed Sale Response : ";
            //since php interprets boolean value as 1 for true and 0 for false when accessed.
            echo "<br>success : ";
            echo $json_string['success'] ? 'true' : 'false';
            echo "<br>response_code : ".$json_string['response_code'] ;
            echo "<br>status_message : ".$json_string['status_message'] ;
            //echo "<br>external_transaction_id: ".$json_string['external_transaction_id'] ;
            echo "<br>masked_card_number : ".$json_string['masked_card_number'] ;

            //to check the actual API errors and get the individual error keys
            //echo "<br>API Errors : " ;

            foreach($json_string['errors'] as $error =>$no_of_errors )
            {
                //Do you code here as an action based on the particular error number
                //you can access the error key with $error in the loop as shown below.
                echo "<br>". $error;
                // to access the error message in array assosicated with each key.
                foreach($no_of_errors as $item)
                {
                    //Optional - error message with each individual error key.
                    echo "  " . $item ;
                }
            }
 
        }


    }	

?>