<?php
namespace App\Models;

use QuickBooksOnline\API\Core\ServiceContext;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\PlatformService\PlatformService;
use QuickBooksOnline\API\Core\Http\Serialization\XmlObjectSerializer;
use QuickBooksOnline\API\Facades\Customer;
use QuickBooksOnline\API\Facades\Invoice;
use QuickBooksOnline\API\Facades\Item;
use QuickBooksOnline\API\Facades\Line;
use CodeIgniter\Model;
class Quickbook_Model extends Model
{
	public function __construct() {
			//parent::__construct();
			$this->db = \Config\Database::connect();
			$this->session = \Config\Services::session();
			include APPPATH . 'ThirdParty/QuickBooks/src/config.php';
			$this->Common_Model = new Common_Model();
			}
 
 public function tax($city)
 	{

		// Prep Data Services
		$dataService = DataService::Configure(array(
		   'auth_mode' => 'oauth2',
		     'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
		     'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
		     'accessTokenKey' => $_SESSION['accessToken'],
		     'QBORealmID' => "123146292581394",
		     'baseUrl' => "production"
		));


		$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");

		// Run a query
		$query = "SELECT * FROM TaxRate where Description = 'Sales Tax' and Name = '$city'";
		 
		$entities = $dataService->Query($query);
		// $entities = $dataService->Query("SELECT * FROM TaxRate  where Description = 'Sales Tax'");   
		// echo "<pre>";
		// print_r($entities);die;
		// // if (count($entities) > 0) {
		//     $i = 0;
		//     foreach ($entities as $oneTaxRate) {
		//         echo "TaxRate[$i] Name: {$oneTaxRate->Name}	Rate {$oneTaxRate->RateValue} AgencyRef {$oneTaxRate->AgencyRef} (SpecialTaxType {$oneTaxRate->SpecialTaxType})\n";
		//         $i++;
		//     }
		// }
		 if($entities){
			foreach ($entities as $oneTaxRate) {

		  $taxRate =  $oneTaxRate->RateValue;
		}
 		return $taxRate;
		}
		else
		{
			return 0;
		}
		// Echo some formatted output
 	}
	public function customerCreate($userData)
	{


			$dataService = DataService::Configure(array(
			       'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));

			$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
			//Declare Variable
			$userID = isset($userData['last_id']) ? $userData['last_id'] : $userData['id'];
			$firstname = $userData['first_name'];
			$lastname = $userData['last_name']."_".$userID;
			$useremail = $userData['email'];
			$mobile = isset($userData['cell_phone']) ? $userData['cell_phone'] : "";
			$address = isset($userData['address']) ? $userData['address'] : "";
			//$state = $userData['state '];
			$city = isset($userData['city']) ? $userData['city'] : "";
			$zip = isset($userData['zip']) ? $userData['zip'] : $userData['zipcode'];
			 
			// Add a customer
			$customerObj = Customer::create([
			  "BillAddr" => [
			     "Line1"=> $address,
			     "City"=>  $city,
			     "Country"=>  "",
			     "CountrySubDivisionCode"=>  "",
			     "PostalCode"=>  $zip
			 ],
			 "Notes" =>  "Here are other details.",
			 "Title"=>  "Mr",
			 "GivenName"=>  $firstname, 
			 "MiddleName"=>  " ",
			 "FamilyName"=>  $lastname,
			 "Suffix"=>  "",
			 "FullyQualifiedName"=>  $firstname." ".$lastname,
			 "CompanyName"=>  "",
			 "DisplayName"=>  $firstname." ".$lastname,
			 "PrimaryPhone"=>  [
			     "FreeFormNumber"=> $mobile
			 ],
			 "PrimaryEmailAddr"=>  [
			     "Address" => $useremail
			 ]
			]);
			$resultingCustomerObj = $dataService->Add($customerObj);
			$error = $dataService->getLastError();

			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			} else {

			    //pr($resultingCustomerObj);

			   	$customerID = $resultingCustomerObj->Id;
			   //echo $customerID; die;
			   	$data['val'] = array('quickbook_ref_id' => $customerID);
				$data['cond'] = array('id' =>$userID);
				$data['table'] = "user_register";
				$result = $this->Common_Model->updateData($data);

			}

	}

	public function customerUpdate($quick_id,$data)
	{


			$dataService = DataService::Configure(array(
			       'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));

			$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
			//Declare Variable
			$user_id = $quick_id;
			$entities = $dataService->Query("SELECT * FROM Customer where Id='".$user_id."'");
			$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    exit();
			}

			if(empty($entities)) exit();//No Record for the Customer with Id = 48

			//Get the first element
			$theCustomer = reset($entities);
			$updateCustomer = Customer::update($theCustomer, [
			    //If you are going to do a full Update, set sparse to false
			    'sparse' => 'false',
			    'BillAddr' => [
			           'Line1'=>  $data['update_address'],
			           'City'=>  $data['update_city'],
			           'Country'=>  '',
			           'PostalCode'=>  $data['update_zip']
			       ],
			    'GivenName' => $data['update_fname'],
			    'FamilyName'=>  $data['update_lname']."_".$data['update_user_id'],
			    'FullyQualifiedName'=>  $data['update_fname']." ".$data['update_lname']."_".$data['update_user_id'],
			    'DisplayName' => $data['update_fname']." ".$data['update_lname']."_".$data['update_user_id'],
			    'PrimaryPhone'=>  [
			           'FreeFormNumber'=>  $data['update_cell_phone']
			       ],
			    'PrimaryEmailAddr'=>  [
			         'Address' => $data['update_email']
			       ]
			]);
			$resultingCustomerUpdatedObj = $dataService->Update($updateCustomer);
			$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    exit();
			} else {

			}
	
			/*$xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingCustomerUpdatedObj, $urlResource);
			echo "Completed a Sparse Update on {$resultingCustomerUpdatedObj->Id} - updated object state is:\n{$xmlBody}\n\n";*/



	}
	
	public function invoice_create($data,$productID,$finalPrice,$lastID,$ship_cost,$address)
	{ 
 		$replaceString = array('"',']','[');
 		$data = str_replace($replaceString,'', $data);
 		 
		$userData['fields'] = array('quickbook_ref_id','address','city','zipcode','county');
		$userData['table'] = "user_register";
		$userData['format'] = 'row';
		$userData['where'] = array("id" => $data['user_id']);
		$quick_ref_id = $this->Common_Model->SelectData($userData);

		if($data['affiliate_id'] > 0)
		{	
			$userBillToData['fields'] = array('address','city','zipcode','county');
			$userBillToData['table'] = "user_register";
			$userBillToData['format'] = 'row';
			$userBillToData['where'] = array("id" => $data['affiliate_id']);
			$billToData = $this->Common_Model->SelectData($userBillToData);

			$login_parent = $_SESSION['logged_in']['userid'];
			$userQuickId['fields'] = array('quickbook_ref_id');
			$userQuickId['table'] = "user_register";
			$userQuickId['format'] = 'row';
			$userQuickId['where'] = array("id" => $login_parent);
			$quickBookID = $this->Common_Model->SelectData($userQuickId);
 		}
		
 		$quickbook_customer_id = isset($quickBookID['quickbook_ref_id']) ? $quickBookID['quickbook_ref_id'] : $quick_ref_id['quickbook_ref_id'];
		
 		$bill_to_address = isset($billToData['address']) ? $billToData['address'] : $quick_ref_id['address'];
 		$bill_to_city = isset($billToData['city']) ? $billToData['city'] : $quick_ref_id['city'];
 		$bill_to_county = isset($billToData['county']) ? $billToData['county'] : $quick_ref_id['county'];
 		$bill_to_zipcode = isset($billToData['zipcode']) ? $billToData['zipcode'] : $quick_ref_id['zipcode'];

 
 		foreach($productID as $val){
 		list($product_sku, $product_quantity) = explode('|',$val);
		$productData['fields'] = array('quickbook_product_id','quantity');
		$productData['table'] = "cabinets_product";
		$productData['where'] = array("sku" => $product_sku);
		$productData['format'] = 'row';
		$productResult = $this->Common_Model->SelectData($productData);
		$quick_product_id[] = $productResult['quickbook_product_id'];	

		//Update Cabinete Quantity
		$quantity = $productResult['quantity'];	
		if($quantity > 0){
			$finalQuantity = $quantity - $product_quantity;
		}
		else{
			$finalQuantity = $quantity;
		}	
		$updateData['val'] = array('quantity' => $finalQuantity);
		$updateData['cond'] = array("sku" => $product_sku);
		$updateData['table'] = "cabinets_product";
		$this->Common_Model->updateData($updateData);
		}
  		// $this->Common_Model->update();
		$dataService = DataService::Configure(
						array(
							'auth_mode' => 'oauth2',
							'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
							'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
							'accessTokenKey' => $_SESSION['accessToken'],
							'QBORealmID' => "123146292581394",
							'baseUrl' => "production"
						)
					);		

				
		// echo $_SESSION;die;
		$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");

		$dataService->throwExceptionOnError(true);
		//Add a new Invoice
		$lineArray = array();
		$SecondLineObj = array();
		
 		$allData = array();	
		//$quick_product_id = array_combine($finalPrice,$quick_product_id);
		//pr($quick_product_id);
		foreach ($quick_product_id as $key => $val1) {
		  $val2 = $finalPrice[$key];
		  $allData[$key] = $val2 . "_" . $val1;
		}

		$i = 0; 
		foreach($allData as $key => $vl)
		{ 
			list($amount, $left) = explode('-',$vl);
			list($quantity, $quick_product_id) = explode('_',$left);
	 		
 			$total_amount = number_format($amount * $quantity,2 ,'.', '');

			$i++;
			$LineObj = Line::create([  
            "Amount" => $total_amount,
 		 	"Id" => $i,
	        "LineNum" => $i,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$amount,
			"ItemRef" => [
			"value" => $quick_product_id
			],
			"Qty" => $quantity,            
			]
			]);
			$lineArray[] = $LineObj;
		} 
		
		$SecondLineObj[] = Line::create([  
            "Amount" => $data['assemble_cabinetry_charged'],
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$data['assemble_cabinetry_charged'],
			"ItemRef" => [
			"value" => 21955
			],
			"Qty" => 1,            
			]
			]);

		$ThirdLineObj[] = Line::create([  
            "Amount" => $data['credit_card_charges'],
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$data['credit_card_charges'],
			"ItemRef" => [
			"value" => 21954
			],
			"Qty" => 1,            
			]
			]);
		$FourthLineObj[] = Line::create([  
            "Amount" => $data['shipping_cost'],
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"ItemRef" => [
			"value" => SHIPPING_ITEM_ID
			]            
			]
			]);
		$FifthLineObj[] = Line::create([  
            "Amount" => $data['ach_charges'],
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$data['ach_charges'],
			"ItemRef" => [
			"value" => 21965
			],
			"Qty" => 1,            
			]
			]);
		$SixthLineObj[] = Line::create([  
            "Amount" => $data['debit_card_charges'],
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$data['debit_card_charges'],
			"ItemRef" => [
			"value" => 21966
			],
			"Qty" => 1,            
			]
			]);
			
		$SeventhLineObj[] = Line::create([  
            "Amount" => $data['fuel_charges'],
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$data['fuel_charges'],
			"ItemRef" => [
			"value" => 22493
			],
			"Qty" => 1,            
			]
			]); 	
		 
		
		if(!empty($data['assemble_cabinetry_charged']) && $data['assemble_cabinetry_charged'] > 0){
			$new_array = array_merge($lineArray,$SecondLineObj);
			$fin_new_array = $new_array;
		} else {
			$new_array = $lineArray;
			$fin_new_array = $new_array;
		}
		if (!empty(SHIPPING_ITEM_ID)) {
			if($data['is_shipping_quote'] == 1 || $data['is_shipping_quote'] == 2){
				$fin_new_array = array_merge($fin_new_array,$FourthLineObj);
			} 
		}

		if($_POST['credit_or_not_credit_card'] == "by_credit_card"){
			$fin_new_array = array_merge($fin_new_array,$ThirdLineObj);
		} else if($_POST['credit_or_not_credit_card'] == "by_debit_card"){
			$fin_new_array = array_merge($fin_new_array,$SixthLineObj);
		} else if($_POST['credit_or_not_credit_card'] == "pay_ach") {
			$fin_new_array = array_merge($fin_new_array,$FifthLineObj);
		} else {
			$fin_new_array = $fin_new_array;
		}
		
		$fin_new_array = array_merge($fin_new_array,$SeventhLineObj);

 		    $theResourceObj = Invoice::create([
		        "Line" => $fin_new_array,
		        "CustomerRef"=> [
		            "value"=> $quickbook_customer_id 
		        ],
				"TxnTaxDetail"=> [
				      "TotalTax" => $data['tax']
				],
		        "BillEmail" => [
		            "Address" => $data['bill_to_email']
		        ],
		        "BillAddr" => [
		            'Line1'=>  $address['bill_to_address']." ".$address['bill_to_city'],
			        'City'=>  $address['bill_to_county'],
			        'PostalCode'=>  $address['bill_to_zip']
		        ],
		        "ShipAddr" => [
			           'Line1'=>  $address['ship_to_address']." ".$address['ship_to_city'],
			           'City'=>  $address['ship_to_county'],
			           'PostalCode'=>  $address['ship_to_zip']
			       ],
	
		]);

		 //echo "<pre>";print_r($theResourceObj);die;
		$resultingObj = $dataService->Add($theResourceObj);

		$error = $dataService->getLastError();
		//echo '<pre>'; print_r($error);die;
		if (empty($resultingObj->Id)) {
			if(!empty($error))
			{
				
				echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
				echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
				echo "The Response message is: " . $error->getResponseBody() . "\n";
			}
		}
		else {

		    	$invoiceID = $resultingObj->DocNumber;
			 
			   	$datas['val'] = array('quickbook_invoice_id' => $invoiceID);
				$datas['cond'] = array('id' =>$lastID);
				$datas['table'] = "my_orders";
				//echo "<pre>";print_r($data);die;
				$result = $this->Common_Model->updateData($datas);

			/*		echo "<pre>";
		    echo "Created Id={$resultingObj->Id}. Reconstructed response body:\n\n";
		    $xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingObj, $urlResource);
		    echo "<pre>";
		    echo $xmlBody . "\n";*/
		    
		}


	}

	public function inventory_create($lastID, $val)
	{

			$dataService = DataService::Configure(array(
			       'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));


		$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");

	/*
		$OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();

		$accessToken = $OAuth2LoginHelper->refreshToken();
		$error = $OAuth2LoginHelper->getLastError();
		if ($error != null) {
		    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
		    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
		    echo "The Response message is: " . $error->getResponseBody() . "\n";
		    return;
		}
		$dataService->updateOAuth2Token($accessToken);
*/	
		$date ="";
		$dateTime = date('Y-m-d',strtotime("-1 days"));
			if(!empty($val['manufacture_date'])) 
				{ 
					$date = $val['manufacture_date']; 
				} else {
					$date =$dateTime; 
				}
		//$dateTime = new \DateTime('NOW');
		$Item = Item::create([
		      "Name" => $val['sku']." - ".$val['cabinet_color'],
		      "Description" => $val['description'],
		      "Active" => true,
		      "FullyQualifiedName" => $val['label'],
		      "Taxable" => true,
		      "UnitPrice" => $val['cost'],
		      "Sku" => $val['sku'],
		      "Type" => "Inventory", 
		      "IncomeAccountRef"=> [
		        "value"=> 165,
		        "name" => "Sales of Product Income"
		      ],
		      "PurchaseDesc"=> "This is the purchasing description.",
		      "PurchaseCost"=> "",
		      "ExpenseAccountRef"=> [
		        "value"=> 136,
		        "name"=> "Cost of Goods Sold"
		      ],
		      "AssetAccountRef"=> [
		        "value"=> 301, 
		        "name"=> "Inventory Asset fg"
		      ],
		      "TrackQtyOnHand" => true,
		      "QtyOnHand"=> $val['quantity'],
		      "InvStartDate"=> $date
		]);


		$resultingObj = $dataService->Add($Item);
		$error = $dataService->getLastError();
		if ($error) {
		    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
		    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
		    echo "The Response message is: " . $error->getResponseBody() . "\n";
		}
		else {
		    //echo "Created Id={$resultingObj->Id}. Reconstructed response body:\n\n";
		    //$xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingObj, $urlResource);
		    //echo "<pre>";
		    //echo $xmlBody . "\n";

		    	$productID = $resultingObj->Id;
				//echo $customerID; die;
			   	$data['val'] = array('quickbook_product_id' => $productID, 'quickbook_status' => 1);
				$data['cond'] = array('id' =>$lastID);
				$data['table'] = "cabinets_product";
				$result = $this->Common_Model->updateData($data);
				return $result;
		}


	}

	public function inventory_create_all_data_shift($lastID, $val)
	{

			$dataService = DataService::Configure(array(
			         'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));


		$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");

		//print_r($val); 
		$dateTime = new \DateTime('NOW');
		$Item = Item::create([
		      "Name" => $val['label'],
		      "Description" => $val['description'],
		      "Active" => true,
		      "FullyQualifiedName" => $val['label'],
		      "Taxable" => true,
		      "UnitPrice" => $val['cost'],
		      "Sku" => $val['sku'],
		      "Type" => "Inventory", 
		      "IncomeAccountRef"=> [
		        "value"=> 165,
		        "name" => "Sales of Product Income"
		      ],
		      "PurchaseDesc"=> "This is the purchasing description.",
		      "PurchaseCost"=> "",
		      "ExpenseAccountRef"=> [
		        "value"=> 136,
		        "name"=> "Cost of Goods Sold fbgf"
		        // "name"=> "Cost of Goods Sold fbgf"
		      ],
		      "AssetAccountRef"=> [
		        "value"=> 301, 
		        "name"=> "Inventory Asset"
		        // "name"=> "Inventory Asset fg"
		      ],
		      "TrackQtyOnHand" => true,
		      "QtyOnHand"=> $val['quantity'],
		      "InvStartDate"=> $val['manufacture_date']
		]);


		$resultingObj = $dataService->Add($Item);
		$error = $dataService->getLastError();
		if ($error) {
		    /*echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
		    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
		    echo "The Response message is: " . $error->getResponseBody() . "\n";*/
		    return true;
		}
		else {
		    //echo "Created Id={$resultingObj->Id}. Reconstructed response body:\n\n";
		    //$xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingObj, $urlResource);
		    //echo "<pre>";
		    //echo $xmlBody . "\n";

		    	$productID = $resultingObj->Id;
			   //echo $customerID; die;
			   	$data['val'] = array('quickbook_product_id' => $productID);
				$data['cond'] = array('id' =>$lastID);
				$data['table'] = "cabinets_product";
				$result = $this->Common_Model->updateData($data);
				
		}


	}

	public function inventory_update_all_data_shift($quick_id,$data)
	{

			$dataService = DataService::Configure(array(
			         'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));

			$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
			$user_id = $quick_id;
			$entities = $dataService->Query("SELECT * FROM Item where Id='".$user_id."'");
			$error = $dataService->getLastError();
			/*print_r($user_id."---".$quick_id);
			echo "<br>";
			print_r($entities);
			die('hii');*/
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    exit();
			}
			if(empty($entities)) exit();//No Record for the Customer with Id = 48

			//Get the first element
			//echo $user_id;
			$name = isset($data['update_cabinets_product_label']) ? $data['update_cabinets_product_label'] : $data['label'];
			$color = isset($data['update_select_cabinet_color']) ? $data['update_select_cabinet_color'] : $data['cabinet_color'];
			$description = isset($data['update_cabinets_product_description']) ? $data['update_cabinets_product_description'] : $data['description'];
			$unit_price = isset($data['update_cabinets_product_cost']) ? $data['update_cabinets_product_cost'] : $data['cost'];
			$sku = isset($data['update_cabinets_product_sku']) ? $data['update_cabinets_product_sku'] : $data['sku'];
			$qty = $data['quantity'];
			$manufacture_date = $data['manufacture_date'];
			$date = "";
				if(!empty($manufacture_date)){
					$date = $manufacture_date;
				} else {
					$date = date('Y-m-d');
				}
			$theItem = reset($entities);
			$updateItem = Item::update($theItem, [
			    //If you are going to do a full Update, set sparse to false
			  "Name" => $sku." - ".$color,
		      "Description" => $description,
		      "Active" => true,
		      "FullyQualifiedName" => $name,
		      "Taxable" => true,
		      "UnitPrice" => $unit_price,
		      "Sku" => $sku,
		      "Type" => "Inventory", 
		      "IncomeAccountRef"=> [
		        "value"=> 165,
		        "name" => "Sales of Product Income"
		      ],
		      "PurchaseDesc"=> "This is the purchasing description.",
		      "PurchaseCost"=> "",
		      "ExpenseAccountRef"=> [
		        "value"=> 136,
		        "name"=> "Cost of Goods Sold"
		      ],
		      "AssetAccountRef"=> [
		        "value"=> 301, 
		        "name"=> "Inventory Asset"
		      ],
		      "TrackQtyOnHand" => true,
		      "QtyOnHand"=> $qty,
		      "InvStartDate"=> $date
		      
			]);
			$resultingItemUpdatedObj = $dataService->Update($updateItem);
			$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    die();
			} else
			{
			//echo "hiii";
			}
			//$xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingItemUpdatedObj, $urlResource);
			//echo "Completed a Sparse Update on {$resultingItemUpdatedObj->Id} - updated object state is:\n{$xmlBody}\n\n";

	}

	public function import_update_all_data($quick_id,$data)
	{
			$dataService = DataService::Configure(array(
			         'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));

			$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
			$user_id = $quick_id;
			$entities = $dataService->Query("SELECT * FROM Item where Active IN (true, false) and Id='".$user_id."'");
			$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    exit();
			}
			
			if(empty($entities)) exit();//No Record for the Customer with Id = 48
			$name = isset($data['update_cabinets_product_label']) ? $data['update_cabinets_product_label'] : $data['label'];
			$color = isset($data['update_select_cabinet_color']) ? $data['update_select_cabinet_color'] : $data['cabinet_color'];
			$description = isset($data['update_cabinets_product_description']) ? $data['update_cabinets_product_description'] : $data['description'];
			$unit_price = isset($data['update_cabinets_product_cost']) ? $data['update_cabinets_product_cost'] : $data['cost'];
			$sku = isset($data['update_cabinets_product_sku']) ? $data['update_cabinets_product_sku'] : $data['sku'];
			$qty = $data['quantity'];
			$manufacture_date = " ";

		if($entities[0]->Active == "true"){
			$theItem = reset($entities);
			$updateItem = Item::update($theItem, [
			    //If you are going to do a full Update, set sparse to false
			  "Name" => $sku." - ".$color,
		      "Description" => $description,
		      "Active" => true,
		      "FullyQualifiedName" => $name,
		      "Taxable" => true,
		      "UnitPrice" => $unit_price,
		      "Sku" => $sku,
		      "Type" => "Inventory", 
		      "IncomeAccountRef"=> [
		        "value"=> 165,
		        "name" => "Sales of Product Income"
		      ],
		      "PurchaseDesc"=> "This is the purchasing description.",
		      "PurchaseCost"=> "",
		      "ExpenseAccountRef"=> [
		        "value"=> 136,
		        "name"=> "Cost of Goods Sold"
		      ],
		      "AssetAccountRef"=> [
		        "value"=> 301, 
		        "name"=> "Inventory Asset"
		      ],
		      "TrackQtyOnHand" => true,
		      "QtyOnHand"=> $qty,
		      "InvStartDate"=> $date
		      
			]);
			$resultingItemUpdatedObj = $dataService->Update($updateItem);
            //echo '<pre>'; print_r($resultingItemUpdatedObj);die;
			$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    die();
			} else
			{
				$data['val'] = array('quickbook_status' => 1);
				$data['cond'] = array('quickbook_product_id' =>$quick_id);
				$data['table'] = "cabinets_product";
				$this->Common_Model->updateData($data);
				return true;
			}
		} else {
			$data['val'] = array('quickbook_status' => 1);
			$data['cond'] = array('quickbook_product_id' =>$quick_id);
			$data['table'] = "cabinets_product";
			$this->Common_Model->updateData($data);
			return true;
		}	
			//$xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingItemUpdatedObj, $urlResource);
			//echo "Completed a Sparse Update on {$resultingItemUpdatedObj->Id} - updated object state is:\n{$xmlBody}\n\n";

	}

	public function inventory_update($quick_id,$data)
	{

			$dataService = DataService::Configure(array(
			         'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));

			$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
			$user_id = $quick_id;
			//$entities = $dataService->Query("SELECT * FROM Item where Id='".$user_id."'");
			$entities = $dataService->Query("SELECT * FROM Item where Active IN (true, false) and Id='".$user_id."'");
			/*$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    exit();
			}*/
			
			//if(empty($entities)) exit();//No Record for the Customer with Id = 48

			//Get the first element
			$name = isset($data['update_cabinets_product_label']) ? $data['update_cabinets_product_label'] : $data['label'];
			$color = isset($data['update_select_cabinet_color']) ? $data['update_select_cabinet_color'] : $data['cabinet_color'];
			$description = isset($data['update_cabinets_product_description']) ? $data['update_cabinets_product_description'] : $data['description'];
			$unit_price = isset($data['update_cabinets_product_cost']) ? $data['update_cabinets_product_cost'] : $data['cost'];
			$sku = isset($data['update_cabinets_product_sku']) ? $data['update_cabinets_product_sku'] : $data['sku'];
			$qty = $data['quantity'];
			$manufacture_date = $data['manufacture_date'];
			$date = "";
				if(!empty($manufacture_date)){
					$date = $manufacture_date;
				} else {
					$date = date('Y-m-d');
				}
			if($entities[0]->Active == "true"){	
					$theItem = reset($entities);
					$updateItem = Item::update($theItem, [
					    //If you are going to do a full Update, set sparse to false
					  "Name" => $sku." - ".$color,
				      "Description" => $description,
				      "Active" => false,
				      "FullyQualifiedName" => $name,
				      "Taxable" => true,
				      "UnitPrice" => $unit_price,
				      "Sku" => $sku,
				      "Type" => "Inventory", 
				      "IncomeAccountRef"=> [
				        "value"=> 165,
				        "name" => "Sales of Product Income"
				      ],
				      "PurchaseDesc"=> "This is the purchasing description.",
				      "PurchaseCost"=> "",
				      "ExpenseAccountRef"=> [
				        "value"=> 136,
				        "name"=> "Cost of Goods Sold"
				      ],
				      "AssetAccountRef"=> [
				        "value"=> 301, 
				        "name"=> "Inventory Asset"
				      ],
				      "TrackQtyOnHand" => true,
				      "QtyOnHand"=> $qty,
				      "InvStartDate"=> $date
				      
					]);
					$resultingItemUpdatedObj = $dataService->Update($updateItem);
					$error = $dataService->getLastError();
					if ($error) {
					    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
					    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
					    echo "The Response message is: " . $error->getResponseBody() . "\n";
					    die();
					} else
					{
					//echo "hiii";
					}
					$id = $data['id'];
					$data['val'] = array('status' => 0);
					$data['cond'] = array('id' => $id);
					$data['table'] = "cabinets_product";
					$response = $this->Common_Model->updateData($data);
			} else {
					$id = $data['id'];
					$data['val'] = array('status' => 2);
					$data['cond'] = array('id' => $id);
					$data['table'] = "cabinets_product";
					$response = $this->Common_Model->updateData($data);
			}		
			//$xmlBody = XmlObjectSerializer::getPostXmlFromArbitraryEntity($resultingItemUpdatedObj, $urlResource);
			//echo "Completed a Sparse Update on {$resultingItemUpdatedObj->Id} - updated object state is:\n{$xmlBody}\n\n";

	}
	
	public function check_user_details()
	{
			$dataService = DataService::Configure(array(
			         'auth_mode' => 'oauth2',
			         'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
			         'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
			         'accessTokenKey' => $_SESSION['accessToken'],
			         'QBORealmID' => "123146292581394",
			         'baseUrl' => "production"
			));

			$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
			//$user_id = 21265;
			$user_id = 422;
			//$entities = $dataService->Query("SELECT * FROM Item where Active IN (true, false) and Id IN ('13546','13547','13548','13553','13572','13574','13576','13577','13578','13596','22401','22520')");
			$entities = $dataService->Query("SELECT * FROM Item where Active IN (true, false) and Id IN ('13546','13548','13551','13556','13560','13567','21543','21596','21619','21621','21972','21983','21985','21999','22001','22006','22394','22520','22521')");
			//$entities11 = $dataService->Query("SELECT * FROM Item where Active IN (true, false) and Id IN ('21496','21543','21654')");
			//$entities12 = $dataService->Query("SELECT * FROM Customer where Active IN (true, false) and Id IN ('422')");
			$error = $dataService->getLastError();
			if ($error) {
			    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
			    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
			    echo "The Response message is: " . $error->getResponseBody() . "\n";
			    exit();
			}
			echo "<pre>";
			echo "Items:<br/>";
			print_r($entities);
			//echo "Items:<br/>";
			//print_r($entities11,false);
			//echo "Users Fetch Api:<br/>";
			//pr($entities12);
		
	}
	
	public function invoice_create_new($result)
	{ 
		 $dataService = DataService::Configure(array(
            'auth_mode' => 'oauth2',
            'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
            'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
            'accessTokenKey' => $_SESSION['accessToken'],
            'QBORealmID' => "123146292581394",
            'baseUrl' => "production"
        ));
		$dataService->setLogLocation("/Users/hlu2/Desktop/newFolderForLog");
		$dataService->throwExceptionOnError(true);
		$lastID = $result[0]['id'];	
		$user_id = $result[0]['user_id'];
		$tax = $result[0]['tax'];
		$tax = round($tax, 2);
		
		$assemble_cabinetry_charged = isset($result[0]['assemble_cabinetry_charged']) ? $result[0]['assemble_cabinetry_charged'] : '';
		$credit_card_charges = isset($result[0]['credit_card_charges']) ? $result[0]['credit_card_charges'] : '';
		$shipping_cost = isset($result[0]['shipping_cost']) ? $result[0]['shipping_cost'] : '';
		$ach_charges = isset($result[0]['ach_charges']) ? $result[0]['ach_charges'] : '';
		$debit_card_charges = isset($result[0]['debit_card_charges']) ? $result[0]['debit_card_charges'] : '';
		$fuel_charges = isset($result[0]['fuel_charges']) ? $result[0]['fuel_charges'] : '';
		$order_payment_type = isset($result[0]['order_payment_type']) ? $result[0]['order_payment_type'] : '';
		$is_shipping_quote = isset($result[0]['is_shipping_quote']) ? $result[0]['is_shipping_quote'] : '';

		$bill_to_email = json_decode($result[0]['bill_to_email'], true);
		$bill_to_email = $bill_to_email[0];
		$ship_to_address = json_decode($result[0]['ship_to_address'], true);
		$ship_to_address = $ship_to_address[0];
		$ship_to_city = json_decode($result[0]['ship_to_city'], true);
		$ship_to_city = $ship_to_city[0];
		$ship_to_county = json_decode($result[0]['ship_to_county'], true);
		$ship_to_county = $ship_to_county[0];
		$ship_to_zip = json_decode($result[0]['ship_to_zipcode'], true);
		$ship_to_zip = $ship_to_zip[0];
		$room_data = json_decode($result[0]['room_data'], true);
		$allProductCosts = [];
		$quantity = [];
		
		foreach ($room_data as $room_details) {
			if (isset($room_details['product_cost']) && is_array($room_details['product_cost'])) {
				$allProductCosts = array_merge($allProductCosts, $room_details['product_cost']);
			}
		}
		
		foreach ($room_data as $room_details) {
			if (isset($room_details['product_quantity']) && is_array($room_details['product_quantity'])) {
				$quantity = array_merge($quantity, $room_details['product_quantity']);
			}
		}
		$userData['fields'] = array('quickbook_ref_id','address','city','zipcode','county');
		$userData['table'] = "user_register";
		$userData['format'] = 'row';
		$userData['where'] = array("id" => $user_id);
		$quick_ref_id = $this->Common_Model->SelectData($userData);
		$quickbook_customer_id = $quick_ref_id['quickbook_ref_id'];
		$bill_to_address = $quick_ref_id['address'];
		$bill_to_city = $quick_ref_id['city'];
		$bill_to_county = $quick_ref_id['county'];
		$bill_to_zipcode = $quick_ref_id['zipcode'];
			
		//echo '<pre>'; print_r($room_data);die;
		$quick_product_ids = [];
		
			foreach ($room_data as $room_name => $room_details) {
				if (isset($room_details['product_sku'])) {
					foreach ($room_details['product_sku'] as $index => $product_sku) {
						$productData = [
							'fields' => ['quickbook_product_id'],
							'table' => 'cabinets_product',
							'where' => ['sku'=>$product_sku],
							'format' => 'row'
						];
						
						$productResult[] = $this->Common_Model->SelectData($productData);
					}
				}
			}

		$allData = []; 
		
		foreach ($productResult as $key => $val1) {
			$val2 = $allProductCosts[$key];
			$productId = isset($val1['quickbook_product_id']) ? $val1['quickbook_product_id'] : '';
			$allData[$key] = $val2 . "_" . $productId;
		}
		$i = 0; 
		$lineArray = []; 

		foreach ($allData as $key => $vl) { 
			list($amount, $quick_product_id) = explode('_', $vl);
			$qty = $quantity[$key];
			$total_amount = number_format($amount * $qty, 2, '.', '');
			$product_id = $productResult[$key]['quickbook_product_id'];

			$i++;
			$LineObj = Line::create([  
				"Amount" => $total_amount,
				"Id" => $i,
				"LineNum" => $i,
				"DetailType" => "SalesItemLineDetail",			          
				"SalesItemLineDetail" => [
					"UnitPrice" => $amount,
					"ItemRef" => [
						"value" => $product_id
					],
					"Qty" => $qty,            
				]
			]);

			$lineArray[] = $LineObj;
		}
	
			$SecondLineObj[] = Line::create([  
            "Amount" => $assemble_cabinetry_charged,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" => $assemble_cabinetry_charged,
			"ItemRef" => [
			"value" => 21955
			],
			"Qty" => 1,            
			]
			]);

		$ThirdLineObj[] = Line::create([  
            "Amount" => $credit_card_charges,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$credit_card_charges,
			"ItemRef" => [
			"value" => 21954
			],
			"Qty" => 1,            
			]
			]);
		$FourthLineObj[] = Line::create([  
            "Amount" => $shipping_cost,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"ItemRef" => [
			"value" => SHIPPING_ITEM_ID
			]            
			]
			]);
		
		$FifthLineObj[] = Line::create([  
            "Amount" => $ach_charges,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$ach_charges,
			"ItemRef" => [
			"value" => 21965
			],
			"Qty" => 1,            
			]
			]);
		$SixthLineObj[] = Line::create([  
            "Amount" => $debit_card_charges,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$debit_card_charges,
			"ItemRef" => [
			"value" => 21966
			],
			"Qty" => 1,            
			]
			]);
			
		$SeventhLineObj[] = Line::create([  
            "Amount" => $fuel_charges,
	       	"DetailType" => "SalesItemLineDetail",			          
			"SalesItemLineDetail" => [
			"UnitPrice" =>$fuel_charges,
			"ItemRef" => [
			"value" => 22493
			],
			"Qty" => 1,            
			]
			]); 	
		 
		
		if(!empty($assemble_cabinetry_charged) && $assemble_cabinetry_charged > 0){
			$new_array = array_merge($lineArray,$SecondLineObj);
			$fin_new_array = $new_array;
		} else {
			$new_array = $lineArray;
			$fin_new_array = $new_array;
		}
		
		if($is_shipping_quote == 1 || $is_shipping_quote == 2){
			//$fin_new_array = array_merge($fin_new_array,$FourthLineObj);
		} 

		if($order_payment_type == "Credit Card"){
			$fin_new_array = array_merge($fin_new_array,$ThirdLineObj);
		} else if($order_payment_type == "Debit Card"){
			$fin_new_array = array_merge($fin_new_array,$SixthLineObj);
		} else if($order_payment_type == "cash") {
			$fin_new_array = array_merge($fin_new_array,$FifthLineObj);
		} else {
			$fin_new_array = $fin_new_array;
		}
		
		$fin_new_array = array_merge($fin_new_array,$SeventhLineObj);
		//echo '<pre>'; print_r($fin_new_array );die;
	 		    $theResourceObj = Invoice::create([
		        "Line" => $fin_new_array,
		        "CustomerRef"=> [
		            "value"=> $quickbook_customer_id 
		        ],
				"TxnTaxDetail"=> [
				      "TotalTax" => (float)$tax
				],
		        "BillEmail" => [
		            "Address" => $bill_to_email
		        ],
		        "BillAddr" => [
		            'Line1'=>  $bill_to_address." ".$bill_to_city,
			        'City'=>  $bill_to_county,
			        'PostalCode'=>  $bill_to_zipcode
		        ],
		        "ShipAddr" => [
			           'Line1'=>  $ship_to_address." ".$ship_to_city,
			           'City'=>  $ship_to_county,
			           'PostalCode'=>  $ship_to_zip
			       ],
	
		]);

		//echo '<pre>'; print_r($theResourceObj);die;
		$resultingObj = $dataService->Add($theResourceObj);
		//echo '<pre>'; print_r($resultingObj);die;
		$error = $dataService->getLastError();
		if ($error) {
		    echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
		    echo "The Helper message is: " . $error->getOAuthHelperError() . "\n";
		    echo "The Response message is: " . $error->getResponseBody() . "\n";
		} else {
			$invoiceID = $resultingObj->DocNumber;
			$data['val'] = array('quickbook_invoice_id' => $invoiceID);
			$data['cond'] = array('id' =>$lastID);
			$data['table'] = "my_orders";	
			$result = $this->Common_Model->updateData($data);
			/*if($result == 1) {
				$this->session->setTempdata('order_delete_msg', 'Order Updated in QuickBooks Successfully.', 5);
				return redirect()->to('admin/order_list');
			} else {
				$this->session->setTempdata('order_delete_msg', '', 5);
			}*/

		}	

	}
}

?>