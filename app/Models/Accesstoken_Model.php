<?php

namespace App\Models;

use CodeIgniter\Model;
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

class Accesstoken_Model extends Model
{
    protected $table = 'quickbooks_token';
	

	public function __construct() {
			parent::__construct();
			//$this->load->database();
			$this->db = \Config\Database::connect();
			include APPPATH . 'ThirdParty/QBOConceptsTutorial-PHP-master/vendor/autoload.php';
		}

    public function getupdateAccessToken()
    {
        $accessToken = $this->getDetails(); 
        $dataService = DataService::Configure(array(
            'auth_mode' => 'oauth2',
            'ClientID' => "ABpOoIwsnNpm9PT4TBhSvmQ7SVhh8jgICmlFNVddk3uDHvXsu8",
            'ClientSecret' => "2Q3XjQgzcfBwAOatMUtklaHIVYKvqGIV2ucw22Qh",
            'RedirectURI' => "http://teamcabinets.com/admin/quickbook",
            'baseUrl' => "production",
            'refreshTokenKey' => $accessToken->refresh_token,     
        ));

        $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
        $refreshedAccessTokenObj = $OAuth2LoginHelper->refreshToken();  
        $finalAccessToken = $refreshedAccessTokenObj->getAccessToken(); 
        $_SESSION['accessToken'] = $finalAccessToken;

        if ($refreshedAccessTokenObj) {
            $this->delete();

            $accessTokenData = [
                'token_type' => 'bearer',
                'access_token' => $refreshedAccessTokenObj->getAccessToken(),
                'refresh_token' => $refreshedAccessTokenObj->getRefreshToken(),
                'refresh_token_expires' => $refreshedAccessTokenObj->getRefreshTokenExpiresAt(),
                'access_token_expires' => $refreshedAccessTokenObj->getAccessTokenExpiresAt(),
                'realmID' => $refreshedAccessTokenObj->getRealmID(),
            ];

            return $this->insert($accessTokenData);
        } else {
            return false;
        }
    }

    public function insert($row = null, bool $returnID = true)
    {
        $this->db->table($this->table)->insert($row); 
        return $returnID ? $this->db->insertID() : null;
    }
    public function getDetails() 
    { 
        return $this->db->table($this->table)->get()->getRow(); 
    }
    public function delete($id = null, bool $purge = false)
    {
        if ($id === null) {
            // Truncate the table if no ID is provided
            return $this->db->table($this->table)->truncate();
        } else {
            // Delete the record with the specified ID
            return $this->db->table($this->table)->delete(['id' => $id]);
        }
    }
 }
?> 