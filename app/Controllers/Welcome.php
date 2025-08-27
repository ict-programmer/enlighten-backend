<?php
namespace App\Controllers;
use App\Models\Common_Model;
use CodeIgniter\Controller;

class Welcome extends BaseController

{

	public function __construct() 
	{
		$this->Common_Model = new Common_Model();
	}

	public function index()
	{
		// $data['fields'] = array('user_type');
		$data['table'] = 'user_register';
		// $data['where'] = array('user_type' => 'admin');
		// $data['where_in_field'] = 'last_name'; 
		// $data['where_in_value'] = array('test','kumar');
		
		$data['limit'] = '2';

		$this->Common_Model->SelectData($data);
	}
	 
}
