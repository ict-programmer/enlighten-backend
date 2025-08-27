<?php
namespace App\Controllers;
use App\Models\Quickbook_Model;
use CodeIgniter\Controller;
include APPPATH . 'ThirdParty/QBOConceptsTutorial-PHP-master/vendor/autoload.php';
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;
use QuickBooksOnline\API\Core\ServiceContext;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\PlatformService\PlatformService;
use QuickBooksOnline\API\Core\Http\Serialization\XmlObjectSerializer;
use QuickBooksOnline\API\Facades\Invoice;
use QuickBooksOnline\API\Facades\Customer;
use QuickBooksOnline\API\Facades\Item;
use QuickBooksOnline\API\Facades\Payment;
use QuickBooksOnline\API\Facades\Account;
use QuickBooksOnline\API\Facades\Line; 

/* * * Category Controller Class
 *
 * @package Controller
 * @subpackage Admin 
 *
 * * */
class Quickbooks extends BaseController {

    /**
     * @ Function Name		: __construct
     * @ Function Params	:
     * @ Function Purpose 	: Initilizing variable and providing pre functionalities
     * @ Function Returns	:
     */
    public function __construct() {
		$this->Quickbook_Model = new Quickbook_Model();
		$this->db = \Config\Database::connect();
	
    }

   
    public function updateAccessToken() {
	//$accessToken = $this->quickbooks_model->getDetails(); 
	//echo "<pre>";print_r($accessToken);die;
	$dataService = DataService::Configure(array(
		    'auth_mode' => 'oauth2',
		   'ClientID' => "ABpuYu00RR4zCOqdpsPqGNFfHSb8aqh9DjmcwiXXVfoXoFj4DB",
			  'ClientSecret' => "tCLVCA7RZrRtsJlf0KkRPJP2MbVkj3CRJ6N0568i",
			  'RedirectURI' => "http://phpdevlabs.ml:8080/quickbook/callback.php",
 		    'baseUrl' => "development",
		    'refreshTokenKey' => "AB11596766871htxdzjCOIgrWet9gt3G7TdeXGr9yVDCvQPZek",
		    //'QBORealmID' => $accessToken->realmID,
	));

	$OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
	$refreshedAccessTokenObj = $OAuth2LoginHelper->refreshToken(); 
	if ($refreshedAccessTokenObj) {
	    $deleteQuickBookEntry = $this->quickbooks_model->delete();
	    $accessTokenData = array(
		'token_type' => 'bearer',
		'access_token' => $refreshedAccessTokenObj->getAccessToken(),
		'refresh_token' => $refreshedAccessTokenObj->getRefreshToken(),
		'refresh_token_expires' => $refreshedAccessTokenObj->getRefreshTokenExpiresAt(),
		'access_token_expires' => $refreshedAccessTokenObj->getAccessTokenExpiresAt(),
		'realmID' => $refreshedAccessTokenObj->getRealmID(),
	    );
	    if ($this->quickbooks_model->insert($accessTokenData)) {
		$this->db->trans_commit();
		return true;
	    } else {
		$this->db->trans_rollback();
		return false;
	    }
	} else {
	    return false;
	}
    }

    
}
