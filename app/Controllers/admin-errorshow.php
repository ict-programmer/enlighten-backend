<?php
	namespace App\Controllers;
	use App\Models\Admin_Model;
	use App\Models\Common_Model;
	use App\Models\Quickbook_Model;
	use App\Models\Accesstoken_Model;
	use CodeIgniter\Controller;
	use App\Models\Import_model;
	use App\Models\Payment_Model;
	use App\Libraries\Send_email;
	use App\Libraries\Mathcaptcha;
	class Admin extends BaseController
	{	
		public function __construct() {
			helper(['form', 'url', 'file', 'pagination']);
			$this->session = \Config\Services::session();
			$this->validation = \Config\Services::validation();
			$this->pagination = \Config\Services::pager();
			$this->Admin_Model = new Admin_Model();
			$this->Common_Model = new Common_Model();
			$this->Quickbook_Model = new Quickbook_Model();
			$this->Accesstoken_Model = new Accesstoken_Model();
			$this->Import_model = new Import_model();
			$this->Payment_Model = new Payment_Model();
			$this->send_email = new Send_email();
			$this->db = \Config\Database::connect();
			$this->mathcaptcha = new Mathcaptcha();
			error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
			
		}
		public function index()
		{ 
			if ($this->session->get('logged_in'))
			{ 
				return redirect()->to('admin/dashboard');
			}else{
				/*echo view('admin/include/header');
					echo view('admin/login');
				echo view('admin/include/footer');*/
				return redirect()->to(SITE_URL);
			}
		}
		public function login()
		{
			$data = array(
			'user_name' => $this->request->getPost('user_name'),
			'pwd' => md5($this->request->getPost('password'))
			);
			
			$result = $this->Admin_Model->login($data);
			
			if ($result == TRUE) { 
				$user_name = $this->request->getPost('user_name');
				
				$result = $this->Admin_Model->read_user_information($user_name);
				
				if ($result != false) {
					$session_data = array(
					'username' => $result[0]->user_name,
					'userid' => $result[0]->user_id,
					'role' => $result[0]->role
					);
					// Add user data in session
					$this->session->set('logged_in', $session_data);
					
					if($result[0]->role == 'admin')
					{
						return redirect()->to('admin/dashboard2');
						} else {
						return redirect()->to('admin/teamcabinets_dashboard');
					}	
				}
				
				} else {
				$data = array(
				'error_message' => 'Invalid Username or Password'
				);
				$this->session->set('logged_in_err', $data);
				return redirect()->to('admin');
			}	
		}
		public function dashboard()
		{
			if ($this->session->get('logged_in')) {
				/*$result = $this->Admin_Model->get_user();
					$data['user_data'] = $result;
					echo view('admin/include/header');
					echo view('admin/dashboard',$data);
				echo view('admin/include/footer');*/
				$this->dashboard2();
				}else{
				return redirect()->to('admin');
			}	
		}
		public function logout()
		{   
			$db = db_connect();
			$user_id = session()->get('logged_in.userid');
			$db->table('cart_data')->where('user_id', $user_id)->delete();
			session()->remove(['logged_in', 'cart_data', 'accessToken']);
			session()->destroy();
			return redirect()->to('/admin');
		}
		public function save_point_factor()
		{
			if ($this->session->get('logged_in'))
			{	
				echo view('admin/include/header');
				
				echo view('admin/add_point_factor');
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function point_factor_insert()
		{
			$data = array(
			'user_type' => $this->request->getPost('user_type'),
			'point_factor_percentage' => $this->request->getPost('point_factor_percentage')
			);
			$this->Admin_Model->insert_point_factor_query($data);
			
			return redirect()->to('admin/list_point_factor_fucntion');
			
		}	
		public function list_point_factor_fucntion()
		{
			if ($this->session->get('logged_in'))
			{	
				$result = $this->Admin_Model->get_point_factor();
				$data['point_factor_data'] = $result;
				echo view('admin/include/header');
				echo view('admin/list_point_factor',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function point_factor_edit()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->edit_point_factor($id);
				$data['edit_point_factor_details'] = $result;
				echo view('admin/include/header');
				echo view('admin/update_point_factor',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function point_factor_update()
		{
			$data = array(
			'point_factor_id' => $this->request->getPost('point_factor_id'),
			'update_user_type' => $this->request->getPost('update_user_type'),
			'update_point_factor_name' => $this->request->getPost('update_point_factor_name')
			);
			$this->Admin_Model->update_point_factor_query($data);
			
			return redirect()->to('admin/list_point_factor_fucntion');
		}
		public function point_factor_delete()
		{
			$id = $this->request->getUri()->getSegment(3);
			$this->Admin_Model->delete_point_factor($id);
			
			return redirect()->to('admin/list_point_factor_fucntion');
		}
		/*	public function user_listing()
			{
			if (isset($this->session->userdata['logged_in']))
			{
			echo view('admin/include/header');
			echo view('admin/list_user');
			echo view('admin/include/footer');
			}else{
			redirect('admin');
			}	
		}*/
		public function user_listing()
		{
			$type = $this->request->getGet('type');
			$data['title']="User Management";
			$data['status_type']=$type;
			
			if ($this->session->get('logged_in')) {
				/*$data = array(
					'user_type' => $this->request->getPost('user_type')
				);*/
				$result = $this->Admin_Model->get_type_user_data($type);
				$data['type_wise_user_data']  = $result;
				echo view('admin/include/header',$data);
				echo view('admin/list_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('/admin');
			}	
		}
		public function save_new_user()
		{
			$data['title']="User Management";
			
			if ($this->session->get('logged_in')) {
				$door_data = array();
				$selectData['fields'] ='id,name';
				$selectData['table'] ='catalogues';
				$selectData['where'] =array('status'=>1);
				$catalogueData = $this->Common_Model->SelectData($selectData);
				$data['catalogues_data'] = $catalogueData;
				foreach($catalogueData as $cat_data)
				{
					$selectData['fields'] ='*';
					$selectData['table'] ='cabinets_product';
					$selectData['where'] = array('cabinets_name' => 25,'catalogue'=> $cat_data['id'],'status'=> 1);
					$catalogueData = $this->Common_Model->SelectData($selectData);
					$door_data[$cat_data['name']] = $catalogueData;
				}
				$data['cabinets_catalogue'] = $door_data;
				
				$representatives = $this->Admin_Model->get_all_user_except_admin();
				$data['representatives'] = $representatives;
				
				$selectStatesData['fields'] ='state';
				$selectStatesData['table'] ='team_states';
				$statesData = $this->Common_Model->SelectData($selectStatesData);
				$data['states'] = $statesData;
				
				echo view('admin/include/header',$data);
				echo view('admin/add_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('/admin');
			}	
		}
		public function insert_user_data()
		{
			$door_fdata = array();
			$selectCataData['fields'] ='id,name';
			$selectCataData['table'] ='catalogues';
			$catalogueData = $this->Common_Model->SelectData($selectCataData);
			foreach($catalogueData as $cata_data)
			{
				$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25,'status'=> 1));
				$data_doors = $this->Common_Model->SelectData($selectData);
				foreach($data_doors as $key => $door_all)
				{
					$cata_data['name'] = str_replace(' ', '_', $cata_data['name']);
					$door_name = $door_all['label'];
					$door_name = str_replace(' ', '_', $door_name);
					$door_id = $cata_data['name']."_".$door_name;
					$door_value = $this->request->getPost($door_id);
					$catalogue_name = $this->request->getPost($door_all['id']);
					$door_point_factor_2[$door_name]  = $door_value;
					//$door_fdata[$catalogue_name]  = $door_point_factor_2;
					
				}
				$door_fdata[$cata_data['name']]	= array_reverse($door_point_factor_2);
			}
			
			$finalArr = $door_fdata;
			$user_type = $this->request->getPost('user_type');
			$rules = [
				'user_type' => [
					'rules' => 'required',
					'label' => 'User Type', 
					'errors' => [
						'required' => '{field} field is required.',
					],
				],
				'username' => [
					'rules' => 'required|is_unique[user_register.username]',
					'label' => 'Username',
					'errors' => [
						'required' => 'The {field} field is required.',
						'is_unique' => 'The {field} field must be unique.',
					],
				],
				'fname' => [
					'rules' => 'required',
					'label' => 'First Name',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'lname' => [
					'rules' => 'required',
					'label' => 'Last Name',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'address' => [
					'rules' => 'required',
					'label' => 'Address',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'city' => [
					'rules' => 'required',
					'label' => 'City',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'county' => [
					'rules' => 'required',
					'label' => 'County',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'country' => [
					'rules' => 'required',
					'label' => 'Country',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'state' => [
					'rules' => 'required',
					'label' => 'State',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'zip' => [
					'rules' => 'required|min_length[5]|max_length[6]|is_numeric',
					'label' => 'Zip',
					'errors' => [
						'required' => 'The {field} field is required.',
						'min_length' => 'The {field} field must be at least {param} characters long.',
						'max_length' => 'The {field} field cannot exceed {param} characters.',
						'is_numeric' => 'The {field} field must be numeric.',
					],
				],
				'cell_phone' => [
					'rules' => 'required|min_length[9]|max_length[10]|is_numeric',
					'label' => 'Cell Phone',
					'errors' => [
						'required' => 'The {field} is required.',
						'min_length' => 'The {field} field must be at least {param} characters long.',
						'max_length' => 'The {field} field cannot exceed {param} characters.',
						'is_numeric' => 'The {field} field must be numeric.',
					],
				],
				'email' => [
					'rules' => 'trim|valid_email|is_unique[user_register.email]',
					'label' => 'Email',
					'errors' => [
						'required' => 'The {field} field is required.',
						'valid_email' => 'Please enter a valid {field}.',
						'is_unique' => 'The {field} field must be unique.',
					],
				],
				'password' => [
					'rules' => 'required|min_length[6]',
					'label' => 'Password',
					'errors' => [
						'required' => 'The {field} field is required.',
						'min_length' => 'The {field} field must be at least {param} characters long.',
					],
				],
				'status' => [
					'rules' => 'required',
					'label' => 'Status',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
			];
			
			/* Commented by rs (04-06-20)*/
			/*$this->form_validation->set_rules('office_phone', 'Office Phone', 'required|is_numeric');
                $this->form_validation->set_rules('business_name', 'Business Name', 'required');
                $this->form_validation->set_rules('website_url', 'Website Url', 'required');
                
			$this->form_validation->set_rules('gross_sales', 'Gross Sale', 'required');*/
			
			
			
			if (!$this->validate($rules)) {
				$errors = [];
				foreach ($this->request->getPost() as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				
				 $response = ['status' => false, 'errors' => $errors];
				
				echo json_encode($response);
				exit;
				} else {
				
				$selectData['fields'] ='id';
				$selectData['table'] ='user_register';
				$selectData['where'] =array('user_type'=>'admin');
				$selectData['format'] = "row";
				$adminID = $this->Common_Model->SelectData($selectData);
				
				if($user_type == "representatives"){
					$parent_id = $adminID['id'];
					} else {
					$parent_id = ($_POST['user_select_rep']) ? $_POST['user_select_rep'] : '';
				}
				
				$result = $this->Admin_Model->get_type_wise_point_factor($this->request->getPost('user_type'));
				$visible_catalogs = $this->request->getPost('checkbox_catalog');
				$is_user_taxable = isset($_POST['checkbox_user_tax']) ? 1 : 0;
				$emails = $this->request->getPost('email');
				$emails = trim($emails,",");
				$emails = explode(",",$emails);
				$emails = array_map('trim', $emails);
				$emailsArray =  array_filter($emails);
				$emails = implode(",", $emailsArray);
				$data = array(
				'user_type' => $this->request->getPost('user_type'),
				'username' => $this->request->getPost('username'),
				'fname' => $this->request->getPost('fname'),
				'lname' => $this->request->getPost('lname'),
				'address' => $this->request->getPost('address'),
				'city' => $this->request->getPost('city'),
				'state' => $this->request->getPost('state'),
				'zip' => $this->request->getPost('zip'),
				'cell_phone' => $this->request->getPost('cell_phone'),
				'email' => $this->request->getPost('email'),
				'password' => md5($this->request->getPost('password')),
				'office_phone' => $this->request->getPost('office_phone'),
				'business_name' => $this->request->getPost('business_name'),
				'website_url' => $this->request->getPost('website_url'),
				'point_factor' => $result['0']->point_factor_percentage,
				'county' => $this->request->getPost('county'),
				'country' => $this->request->getPost('country'),
				'status' => $this->request->getPost('status'),
				'gross_sales'=>$this->request->getPost('gross_sales'),
				'parent_id'=>$parent_id,
				'door_point_factor' => json_encode($finalArr),
				'catalog_visibility' => isset($visible_catalogs) ? json_encode($visible_catalogs) : "",
				'is_taxable_user' => $is_user_taxable,
				);
				/*Data for user register on quickbook*/
				$quick_data = array(
				'username' => $this->request->getPost('username'),
				'first_name' => $this->request->getPost('fname'),
				'last_name' => $this->request->getPost('lname'),
				'address' => $this->request->getPost('address'),
				'city' => $this->request->getPost('city'),
				'state' => $this->request->getPost('state'),
				'zip' => $this->request->getPost('zip'),
				'cell_phone' => $this->request->getPost('cell_phone'),
				'email' => $this->request->getPost('email'),
				);
				$result = $this->Admin_Model->user_all_data_insert($data);
				$quick_data['last_id'] = $result['last_id'];
				$status =  $this->request->getPost('status');
				
				/*Add user to quickbook*/
				if($status == "approval"){
					$this->createToken();
					$this->Quickbook_Model->customerCreate($quick_data);
				}
				if($result['status'] == 1){
					$url = base_url().'login';
					//$useremail = $this->request->getPost('email');
					$username = $this->request->getPost('username');
					$name = $this->request->getPost('fname');
					$password = $this->request->getPost('password' );
					$to_email = $emailsArray[0];
					
					$selectData['fields'] ='email_content,email_subject,email_from';
					$selectData['table'] ='manage_emails_content';
					$selectData['where'] = array('email_slug' => 'user_reg_by_admin');
					$selectData['format'] = 'row';
					$user_content = $this->Common_Model->SelectData($selectData);
					
					$user_sub = $user_content['email_subject'];
					$user_format_content = str_replace('{USERNAME}',$username,$user_content['email_content']);
					$user_format_content_2 = str_replace('{URL}',$url,$user_format_content);
					$user_formatted_content = str_replace('{PASSWORD}',$password,$user_format_content_2);
					$user_msg = $user_formatted_content;
					
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($username),
					'BODY_MESSAGE' => $user_msg,
					);
					$email_header = array(
					'to_email'  => $to_email,
					'subject'   => $user_sub
					);
					$email_from_user = getEmailsDetail($user_content['email_from']);
					$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header, $email_from_user);
				}
				$response = "success";
				$this->session->setTempdata('add_user', 'New User added successfully.', 5);
				//redirect('admin/dashboard');
			}
			
			echo json_encode($response);
		}
		public function delete_user_name()
		{
			$id = $this->request->getUri()->getSegment(3);
			$this->Admin_Model->delete_user_record($id);
			$this->session->setTempdata('add_user','User is deleted successfully.',5);
			return redirect()->to('/admin/user_listing');
			//redirect('admin/select_user_type');
		}
		public function edit_user_name()
		{
			
			$data['title']="User Management";
			
			if ($this->session->get('logged_in')) {
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('users',$id);
				$result = $this->Admin_Model->edit_select_user($id);
				$data['edit_user_details'] = $result;
				
				$door_data = array();
				$selectData['fields'] ='id,name';
				$selectData['table'] ='catalogues';
				$selectData['where'] =array('status'=>1);
				$catalogueData = $this->Common_Model->SelectData($selectData);
				
				// print_r(json_encode($catalogueData));
				// exit;
				$data['catalogues_data'] = $catalogueData;
				foreach($catalogueData as $cat_data)
				{
					$selectData['fields'] ='*';
					$selectData['table'] ='cabinets_product';
					$selectData['where'] = array('cabinets_name' => 25,'catalogue'=> $cat_data['id']);
				// 	$selectData['where'] = array('catalogue'=> $cat_data['id'],'status'=> 1);
					$catalogueData = $this->Common_Model->SelectData($selectData);
					$door_data[$cat_data['name']] = $catalogueData;
				}
				// print_r(json_encode($door_data));
				// exit;
				$data['doorImage'] = $door_data;
				
				$builder = $this->db->table('user_register');
				$builder->select('door_point_factor');
				$builder->where('id', $id);
				$query = $builder->get();
				$data['term_data'] = $query->getRow()->door_point_factor ?? null;
				// print_r(json_encode($data['term_data']));
				// exit;
				$data['decode_data'] = json_decode($data['term_data'], true);
				
				$representatives = $this->Admin_Model->get_all_user_except_admin();
				$data['representatives'] = $representatives;
				
				$selectCountiesData['fields'] ='counties';
				$selectCountiesData['table'] ='sales_tax_counties';
				$countiesData = $this->Common_Model->SelectData($selectCountiesData);
				$data['counties'] = $countiesData;
				
				$selectStatesData['fields'] ='state';
				$selectStatesData['table'] ='team_states';
				$statesData = $this->Common_Model->SelectData($selectStatesData);
				$data['states'] = $statesData;
				// print_r(json_encode($data['doorImage']));
				// exit;
				
				echo view('admin/include/header',$data);
				echo view('admin/update_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');	
			}	
		}
		public function refineEmail($data)
		{
			$data = trim($data);
			$data = stripslashes($data);
			$data = htmlspecialchars($data);
			return $data;
		}
		public function checkUniqueEmail($emails)
		{ 

			$emails = trim($emails,",");
			if(empty($emails))
			{
				$this->validation->setError('update_email', "The Email field is required.");
				return;
			}
			$emails = explode(",",$emails);
			$id = $this->request->getPost('update_user_id');
			$emails = array_map('trim', $emails);		
			$emails =  array_filter($emails);
			
			foreach($emails as $email)
			{ 
				
				$email = $this->refineEmail($email);
				// check if e-mail address is well-formed
				if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
					$this->validation->setError($field, "This $email is invalid email");
					return;	
				}
				if($id)
				{
					$sql = "SELECT count(*) as email_count FROM `user_register` WHERE id != ? AND FIND_IN_SET(?, email)";
					$query = $this->db->query($sql, [$id, $email]);
				}
				else
				{
					$sql = "SELECT count(*) as email_count FROM `user_register` WHERE FIND_IN_SET(?, email)";
					$query = $this->db->query($sql, [$email]);
				}
				$result = $query->getRowArray();
				if($result['email_count'] > 0)
				{ 
					$this->validation->setError('update_email', "This $email is already used");
					return;					
				}  
			}
			
		}
		public function update_user_data()
		{ 
			// print_r(333);
			// exit;
			$door_fdata = array();
			$selectCataData['fields'] ='id,name';
			$selectCataData['table'] ='catalogues';
			$catalogueData = $this->Common_Model->SelectData($selectCataData);
			foreach($catalogueData as $cata_data)
			{
				$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25,'status'=> 1));
				// $selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25));
				$data_doors = $this->Common_Model->SelectData($selectData);
				foreach($data_doors as $key => $door_all)
				{
					$cata_data['name'] = str_replace(' ', '_', $cata_data['name']);
					$door_name = $door_all['label'];
					$door_name = str_replace(' ', '_', $door_name);
					$door_id = $cata_data['name']."_".$door_name;
					$door_value = $this->request->getPost($door_id);
					$catalogue_name = $this->request->getPost($door_all['id']);
					$door_point_factor_2[$door_name]  = $door_value;
					
				}
				
				$door_fdata[$cata_data['name']] = array_reverse($door_point_factor_2 ?? []);
				
			}
	 		$finalArr = $door_fdata;
	 		// print_r($finalArr, );
			// exit;
			
			$password = $this->request->getPost('update_pwd');
			
			$old_user_type = $this->request->getPost('old_user_type');
			$user_type = $this->request->getPost('update_user_type');
			$rules = [
				'update_fname' => [
					'rules' => 'required',
					'label' => 'First Name',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_lname' => [
					'rules' => 'required',
					'label' => 'Last Name',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_address' => [
					'rules' => 'required',
					'label' => 'Address',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_city' => [
					'rules' => 'required',
					'label' => 'City',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_county' => [
					'rules' => 'required',
					'label' => 'County',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_country' => [
					'rules' => 'required',
					'label' => 'Country',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_state' => [
					'rules' => 'required',
					'label' => 'State',
					'errors' => [
						'required' => 'The {field} field is required.',
					],
				],
				'update_zip' => [
					'rules' => 'required|min_length[5]|max_length[6]|is_numeric',
					'label' => 'Zip',
					'errors' => [
						'required' => 'The {field} field is required.',
						'min_length' => 'The {field} field must be at least {param} characters long.',
						'max_length' => 'The {field} field cannot exceed {param} characters.',
						'is_numeric' => 'The {field} field must be numeric.',
					],
				],
				'update_cell_phone' => [
					'rules' => 'required|min_length[9]|max_length[10]|is_numeric',
					'label' => 'Cell Phone',
					'errors' => [
						'required' => 'The {field} is required.',
						'min_length' => 'The {field} field must be at least {param} characters long.',
						'max_length' => 'The {field} field cannot exceed {param} characters.',
						'is_numeric' => 'The {field} field must be numeric.',
					],
				],
				'update_email' => [
					'label' => 'Email',
					'rules' => [
						'required',
						'valid_email',
						[$this, 'checkUniqueEmail'] 
					],
					'errors' => [
						'required' => 'The {field} field is required.',
						'valid_email' => 'Please enter a valid {field}.',
					],	
				],
				'update_pwd' => [
					'rules' => 'required|min_length[6]',
					'label' => 'Password',
					'errors' => [
						'required' => 'The {field} field is required.',
						'min_length' => 'The {field} field must be at least {param} characters long.',
					],
				],
			];
			if (!$this->validate($rules)) {
				$errors = [];
				foreach ($this->request->getPost() as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				
				$selectData['fields'] ='id';
				$selectData['table'] ='user_register';
				$selectData['where'] =array('user_type'=>'admin');
				$selectData['format'] = "row";
				$adminID = $this->Common_Model->SelectData($selectData);
				
				
				if(!empty($user_type)){
					if($user_type == "representatives"){
						$parent_id = $adminID['id'];
						} else if($user_type == "affiliate" || $user_type == "sub-affiliate") {
						$parent_id = $this->request->getPost('aff_parent_id');	
						} else {
						$parent_id = $this->request->getPost('user_select_rep');
					}
					} else {
					if($old_user_type == "representatives"){
						$parent_id = $adminID['id'];
						} else if($old_user_type == "affiliate" || $old_user_type == "sub-affiliate") {
						$parent_id = $this->request->getPost('aff_parent_id');
						} else {
						$parent_id = $this->request->getPost('user_select_rep');
					}
				}
				$curr_user_type= "";
				if($user_type != ""){
					$curr_user_type = $user_type;
					} else {
					$curr_user_type = $old_user_type;
				}
				
				$parent_id = isset($parent_id) ? $parent_id : "";
				$visible_catalogs = $this->request->getPost('checkbox_catalog');
				$is_user_taxable = isset($_POST['checkbox_user_tax']) ? 1 : 0;
				$emails = $this->request->getPost('update_email');
				$emails = trim($emails,",");
				$emails = explode(",",$emails);
				$emails = array_map('trim', $emails);
				$emails =  array_filter($emails);
				$emails = implode(",", $emails);
				$data = array(
				'update_user_id' => $this->request->getPost('update_user_id'),
				'update_user_type' => $curr_user_type,
				'update_username' => $this->request->getPost('update_username'),
				'update_fname' => $this->request->getPost('update_fname'),
				'update_lname' => $this->request->getPost('update_lname'),
				'update_address' => $this->request->getPost('update_address'),
				'update_city' => $this->request->getPost('update_city'),
				'update_state' => $this->request->getPost('update_state'),
				'update_zip' => $this->request->getPost('update_zip'),
				'update_cell_phone' => $this->request->getPost('update_cell_phone'),
				'update_email' => $emails,
				'update_pwd' => md5($this->request->getPost('update_pwd')),
				'update_office_phone' => $this->request->getPost('update_office_phone'),
				'update_business_name' => $this->request->getPost('update_business_name'),
				'update_website_url' => $this->request->getPost('update_website_url'),
				//'update_point_factor' => $this->request->getPost('update_point_factor'),
				//'update_status' => $this->request->getPost('update_status'),
				'update_county' => $this->request->getPost('update_county'),
				'update_country' => $this->request->getPost('update_country'),
				'update_gross_sales' => $this->request->getPost('update_gross_sales'),
				'update_parent_id' => $parent_id,
				'door_point_factor' => json_encode($finalArr),
				'catalog_visibility' => isset($visible_catalogs) ? json_encode($visible_catalogs) : "",
				'is_taxable_user' => $is_user_taxable,
				);
				
				/* For prevent from blank password updation*/
				if(empty($password))
				{
					unset($data['update_pwd']);
				}
				
				/*if($old_user_type == "admin")
					{
					$data['update_user_type'] = "admin";
				}*/
				
				$this->Admin_Model->user_all_data_update($data);
				$id = $this->request->getPost('update_user_id');
				$selectData['fields'] ='quickbook_ref_id';
				$selectData['table'] ='user_register';
				$selectData['where'] = array('id' => $id);
				$selectData['format'] = 'row';
				$cabinetData = $this->Common_Model->SelectData($selectData);
				$quick_id = $cabinetData['quickbook_ref_id'];
				
				if($old_user_type != "admin" && !empty($quick_id))
				{
					$this->createToken();
					$this->Quickbook_Model->customerUpdate($quick_id,$data);
				}
				$response="success";
				$this->session->setTempdata('add_user','User information is updated successfully.',5);
			}
			echo json_encode($response);				
			//redirect('admin/dashboard');
		}
		public function forgot_password()
		{
			echo view('admin/include/header');
			echo view('admin/forgot_password');
			echo view('admin/include/footer');
		}
		public function ForgotPassword()
		{
			$email = $this->request->getPost('forgot_pwd_email');
			$findemail = $this->Admin_Model->ForgotPassword($email);
			if ($findemail) {
				$this->Admin_Model->sendpassword($findemail);
				} else {
				echo "<script>alert(' $email not found, please enter correct email id')</script>";
				return redirect()->to(base_url().'admin/forgot_password', 'refresh');
			}
		}
		public function view_full_user_data()
		{
			if ($this->session->get('logged_in')) {
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('users',$id);
				$user_data = $this->Admin_Model->get_user_data($id);
				$data['all_user_data'] = $user_data;
				echo view('admin/include/header');
				echo view('admin/view_full_details',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}	
		}
		public function user_commissins_list()
		{
			$data['title'] = "Commissions";
			
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header',$data);
				echo view('admin/list_commissions_user');
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function get_select_user_type_commissions()
		{
			if ($this->session->get('logged_in'))
			{
				$data = array(
				'user_type' => $this->request->getPost('user_type')
				);
				$result = $this->Admin_Model->get_type_user_data($data);
				
				$user_commissins_arr = array();
				if(!empty($result))
				{	
					foreach($result as $result1)
					{
						/*$q1="SELECT * from point_factor where id=".$result1->point_factor;
							$query1 =$this->db->query($q1);
							$results = $query1->result_array();
						$point_factor = $results['0']['point_factor_percentage'];*/
						$point_factor = $result1->point_factor;
						
						$user_id = $result1->id;
						$user_commissions = $this->Admin_Model->get_user_commissions($user_id);
						if(!empty($user_commissions))
						{
							$i=0;
							foreach($user_commissions as $user_commissions1)
							{
								$gross_sales = $user_commissions1->gross_sales;
								
								$new_point_factor = $point_factor / 100;
								$commission_amount = number_format(($gross_sales * $new_point_factor)*100,2);
								
								$user_commissins_arr[$i]['user_name'] = $result1->username;
								$user_commissins_arr[$i]['point_factor'] = $point_factor;
								$user_commissins_arr[$i]['gross_sales'] = $gross_sales;
								$user_commissins_arr[$i]['commission_amount'] = $commission_amount;
							$i++; }
						}	
					}
				}
				$data['all_user_commission'] = $user_commissins_arr;
				echo view('admin/include/header');
				echo view('admin/list_commissions_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function save_inventory_val()
		{
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header');
				echo view('admin/add_inventory');
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function inventory_insert()
		{
			if(!empty($_FILES['inventory_image']['name'])){
				$file = $this->request->getFile('inventory_image');
				$upload_path = 'assets/admin/inventory_img/';
				$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];	
				if ($file->isValid() && !$file->hasMoved()) {
						if (in_array($file->getClientMimeType(), $allowed_types)) {
									$fileName = $file->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
							}
							if ($file->move($upload_path, $fileName)) {
								$picture = $fileName; 
							}
						}
				} else {
					$picture = '';
				}
			} else {
				$picture = '';
			}
			
			$inventorydata = array(
			'name' => $this->request->getPost('inventory_title'),
			'description' => $this->request->getPost('inventory_description'),
			'sku' => $this->request->getPost('inventory_sku'),
			'price' => $this->request->getPost('inventory_price'),
			'image' => $picture
			);
			$this->Admin_Model->insert_inventory_img($inventorydata);
			return redirect()->to('admin/manage_inventory_list');	
		}
		public function manage_inventory_list()
		{
			if ($this->session->get('logged_in'))
			{
				$search = ($this->request->getPost("inventory_pagination_search"))? $this->request->getPost("inventory_pagination_search") : "NIL";
				$search = $this->request->getUri()->getSegment(3) ? $this->request->getUri()->getSegment(3) : $search;
				
				// pagination settings
				$config = array();
				$config['base_url'] = site_url("admin/manage_inventory_list/$search");
				$config['total_rows'] = $this->Admin_Model->get_inventory_count($search);
				$config['per_page'] = "1";
				$config["uri_segment"] = 4;
				$choice = $config["total_rows"]/$config["per_page"];
				$config["num_links"] = floor($choice);
				
				// integrate bootstrap pagination
				$config['full_tag_open'] = '<ul class="pagination">';
				$config['full_tag_close'] = '</ul>';
				$config['first_link'] = false;
				$config['last_link'] = false;
				$config['first_tag_open'] = '<li>';
				$config['first_tag_close'] = '</li>';
				$config['prev_link'] = 'Prev';
				$config['prev_tag_open'] = '<li class="prev">';
				$config['prev_tag_close'] = '</li>';
				$config['next_link'] = 'Next';
				$config['next_tag_open'] = '<li>';
				$config['next_tag_close'] = '</li>';
				$config['last_tag_open'] = '<li>';
				$config['last_tag_close'] = '</li>';
				$config['cur_tag_open'] = '<li class="active"><a href="#">';
				$config['cur_tag_close'] = '</a></li>';
				$config['num_tag_open'] = '<li>';
				$config['num_tag_close'] = '</li>';
				$this->pagination->initialize($config);
				$data['page'] = $this->request->getUri()->getSegment(4) ? $this->request->getUri()->getSegment(4) : 0;
				$data['inventorylist'] = $this->Admin_Model->get_search_inventory($config['per_page'], $data['page'], $search);
				$data['pagination'] = $this->pagination->create_links();
				$data['search'] = $this->request->getPost("inventory_pagination_search");
				
				echo view('admin/include/header');
				echo view('admin/inventory_list',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function inventory_edit()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$inventory_id_data = $this->Admin_Model->get_id_inventory_data($id);
				$data['select_inventory_data'] = $inventory_id_data;
				echo view('admin/include/header');
				echo view('admin/update_inventory',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function inventory_update()
		{
			$edit_id = $this->request->getPost('edit_id');
			$old_img = $this->request->getPost('old_img');
			
			unlink('assets/admin/inventory_img/'.$old_img);
			
			if(!empty($_FILES['update_inventory_image']['name'])){
				$config['upload_path'] = 'assets/admin/inventory_img/';
				$config['allowed_types'] = 'jpg|jpeg|png|gif';
				$config['file_name'] = $_FILES['update_inventory_image']['name'];
				
				//Load upload library and initialize configuration
				$this->load->library('upload',$config);
				$this->upload->initialize($config);
				
				if($this->upload->do_upload('update_inventory_image')){
					$uploadData = $this->upload->data();
					$picture = $uploadData['file_name'];
					}else{
					$picture = '';
				}
				}else{
				$picture = '';
			}
			
			$inventorydata = array(
			'name' => $this->request->getPost('update_inventory_title'),
			'description' => $this->request->getPost('update_inventory_description'),
			'sku' => $this->request->getPost('update_inventory_sku'),
			'price' => $this->request->getPost('update_inventory_price'),
			'image' => $picture
			);
			$this->Admin_Model->update_inventory_img($inventorydata,$edit_id);
			return redirect()->to('admin/manage_inventory_list');
		}
		public function inventory_delete()
		{
			$id = $this->request->getUri()->getSegment(3);	
			$this->Admin_Model->delete_inventory_data($id);
			return redirect()->to('admin/manage_inventory_list');
		}
		public function teamcabinets_dashboard()
		{  
			$id = $this->request->getUri()->getSegment(3);
			
			if ($this->session->get('logged_in'))
			{	
				$user_id = $this->session->get('logged_in')['userid'];
				$user_data = $this->Admin_Model->get_user_info_by_id($user_id);
				//print_r($user_data);die;
				$data['login_user_data'] = $user_data; 
				
				$user_data = $this->Admin_Model->get_type_wise_user($user_id);
				$data['type_wise_user_data'] = $user_data;
				
				/*$user_data = $this->Admin_Model->get_all_bulletin();
				$data['bulletin_data'] = $user_data;*/
				
				if(!empty($id)){
				    
					$user_data = $this->Admin_Model->get_selected_past_bulletin($id);
					$data['bulletin_data'] = $user_data;
				} else {
					$user_data = $this->Admin_Model->get_all_bulletin();
					$data['bulletin_data'] = $user_data;
				}
				
				$user_data = $this->Admin_Model->get_all_bulletin_everyone();
				$data['bulletin_last_data_everyone'] = $user_data;
				
				$user_data1 = $this->Admin_Model->get_all_bulletin1();
				$data['bulletin_data1'] = $user_data1;
				
				$orderData['table'] = "my_orders as o"; 
				$orderData['order_by'] = "o.created_at"; 
				$orderData['order_type'] = "DESC"; 
				$orderData['limit'] = "1"; 
				$orderData['where'] = array('o.user_id' => $user_id);
				$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
				$orderData['fields'] = "o.status";
				$orderdata['format'] = "row";
				$data['lastOrder'] = $this->Common_Model->SelectData($orderData);     // Last Order
				
				$data['title'] = "Dashboard";
				if ($this->session->get('logged_in.username')) {
					
					if ($this->session->get('logged_in.role') == "admin") 
					{ 
						return redirect()->to('admin/dashboard');
					}
				}
				echo view('admin/teamcabinets/include/header', $data);
				echo view('admin/teamcabinets/include/sidebar');
				echo view('admin/teamcabinets/index', $data);
				echo view('admin/teamcabinets/include/footer');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function commission_admin()
		{		
			echo view('admin/teamcabinets/include/header.php');
			echo view('admin/teamcabinets/include/sidebar.php');
			echo view('admin/teamcabinets/commission_admin.php');
			echo view('admin/teamcabinets/include/footer.php');
		}
		public function list_orders()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$result = $this->Admin_Model->get_all_orders_list($user_id);
				$data['all_orders_list'] = $result;
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_orders.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		public function list_quotes()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$result = $this->Admin_Model->get_order_quote_data($user_id);
				$data['all_quote_list'] = $result;
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_quotes.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		public function ajax_get_user_info()
		{
			$id = $_POST['user_id'];
			$result = $this->Admin_Model->get_user_info_by_id($id);
			foreach($result as $data)
			{
				$query1 = $this->db->query("SELECT * FROM point_factor WHERE id = ?", [$data->point_factor]);
				$results = $query1->getResultArray();
			?>
			<li class=""><span class="text">User Type : <?php echo $data->user_type; ?></span></li>
			<li class=""><span class="text">User Name : <?php echo $data->username; ?></span></li>
			<li class=""><span class="text">First Name : <?php echo $data->first_name; ?></span></li>
			<li class=""><span class="text">Last Name : <?php echo $data->last_name; ?></span></li>
			<li class=""><span class="text">Address : <?php echo $data->address; ?></span></li>
			<li class=""><span class="text">City : <?php echo $data->city; ?></span></li>
			<li class=""><span class="text">State : <?php echo $data->state; ?></span></li>
			<li class=""><span class="text">Zipcode : <?php echo $data->zipcode; ?></span></li>
			<li class=""><span class="text">Cell Phone : <?php echo $data->cell_phone; ?></span></li>
			<li class=""><span class="text">Email : <?php echo $data->email; ?></span></li>
			<li class=""><span class="text">Business Name : <?php echo $data->business_name; ?></span></li>
			<li class=""><span class="text">Point Factor : <?php echo $results['0']['point_factor_percentage']; ?></span></li>
			<li class=""><span class="text">Status : <?php echo $data->status; ?></span></li>
			<?php
			}
		}
		public function save_bulletin_val()
		{
			$data['title'] = "Bulletin";
			
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header.php',$data);
				echo view('admin/add_bulletin.php');
				echo view('admin/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}	
		public function bulletin_insert()
		{
			$rules = [
				'select_user_send_option' => [
					'label' => 'User Send Option',
					'rules' => 'required'
				]
			];
			if ($_POST['select_user_send_option'] == "specific_user") {
				$rules = array_merge($rules, [
					'select_user_type' => [
						'label' => 'User Type',
						'rules' => 'required'
					]
				]);
			}
			$rules = array_merge($rules, [
				'bulletin_title' => [
					'label' => 'Title',
					'rules' => 'required'
				],
				'bulletin_description' => [
					'label' => 'Description',
					'rules' => 'required'
				]
			]);

			if (empty($_FILES['bulletin_file']['name'])) {
				$rules = array_merge($rules, [
					'bulletin_file' => [
						'label' => 'Select File',
						'rules' => 'required'
					]
				]);
			}
			if (!$this->validate($rules)) {
				$errors = [];
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				foreach ($_FILES as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
                exit;
			} else {
				$file = $this->request->getFile('bulletin_file');
				$upload_path = 'assets/bulletin_img/';
				$allowed_types = ['jpg', 'jpeg', 'pdf', 'doc', 'docx'];
				if ($file->isValid() && !$file->hasMoved()) {
					$fileExtension = $file->getClientExtension();
						if (in_array(strtolower($fileExtension), $allowed_types)) {
									$fileName = $file->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
							}
							if ($file->move($upload_path, $fileName)) {
								$img_name = $fileName; 
								$ext = pathinfo($img_name, PATHINFO_EXTENSION);
							}
						}
					} else {
						$errors['bulletin_file'] = "Only .JPG,.JPEG,.DOC,.DOCX and .PDF files are allowed.";
						session_start();
						$_SESSION['bulletin_file_upload_err'] = $error['error'];
						$response = ['status' => false, 'errors' => $errors];
						echo json_encode($response);
						exit;
					}
				if($_POST['select_user_send_option'] == "every_one"){
						$val = ""; 
				} else { 
					$val = $_POST['select_user_type']; 
				}
					$data = array(
					'select_user_send_option' => $_POST['select_user_send_option'],
					'select_user_type' => $val,
					'title' => $_POST['bulletin_title'],
					'description' => $_POST['bulletin_description'],
					'file_type' => $ext,
					'file_name' => $img_name
					);
					/*print_r($data);
					die;*/
					$this->Admin_Model->insert_bulletin_data($data);
					$response ="success";
					$this->session->setTempdata('add_bul','Your bulletin product is added successfully.',5);
					echo json_encode($response);
					exit;
			}		
		}
		public function list_bulletin_data()
		{
			$data['title'] = "Bulletin";
			
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->list_bulletin_all_data();
				$data['bulletin_data_list'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/list_bulletin.php',$data);
				echo view('admin/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		public function bulletin_edit()
		{
			$data['title'] = "Bulletin";
			
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_bulletin_id_data($id);
				$data['bulletin_data'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/update_bulletin.php',$data);
				echo view('admin/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		public function bulletin_update()
		{
			$rules = [
				'update_select_user_send_option' => [
					'label' => 'Select User Send Option',
					'rules' => 'required'
				]
			];
			if($_POST['update_select_user_send_option'] == "specific_user"){ 
				$rules = array_merge($rules, [
						'update_select_user_type' => [
							'label' => 'User Type',
							'rules' => 'required'
						]
				]);
			}
			$rules = array_merge($rules, [
					'update_bulletin_title' => [
						'label' => 'Title',
						'rules' => 'required'
					],
					'update_bulletin_description' => [
						'label' => 'Description',
						'rules' => 'required'
					]
				]);
			// $this->form_validation->set_rules('update_select_user_file_type', 'Select File Type', 'required');        
			if (!$this->validate($rules)) {
				$errors = [];
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			} 
			else
			{
				if (isset($_FILES['update_bulletin_file']['name']) && !empty($_FILES['update_bulletin_file']['name']))
				{
					$file = $this->request->getFile('update_bulletin_file');
					$upload_path = 'assets/bulletin_img/';
					$allowed_types = ['jpg', 'jpeg', 'pdf', 'doc', 'docx'];
					if ($file->isValid() && !$file->hasMoved()) {
						$fileExtension = $file->getClientExtension();
							if (in_array(strtolower($fileExtension), $allowed_types)) {
										$fileName = $file->getName();
								if (file_exists($upload_path . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
								}
								if ($file->move($upload_path, $fileName)) {
									$img_name = $fileName; 
									$ext = pathinfo($img_name, PATHINFO_EXTENSION);
								}
							}
					} else {
						$errors['update_bulletin_file'] = "Only .JPG,.JPEG,.DOC,.DOCX and .PDF files are allowed.";			 
						$response = ['status' => false, 'errors' => $errors];
						echo json_encode($response);
						exit;
					}
				} else {
					$img_name = $_POST['edit_select_file'];
					$ext = $_POST['update_select_user_file_type'];
				}
				if($_POST['update_select_user_send_option'] == "every_one"){ $val = ""; }else{ $val = $_POST['update_select_user_type']; }
				$data = array(
				'select_user_send_option' => $_POST['update_select_user_send_option'],
				'select_user_type' => $val,
				'title' => $_POST['update_bulletin_title'],
				'description' => $_POST['update_bulletin_description'],
				'edit_id' => $_POST['edit_id'],
				'file_type' => $ext,
				'file_name' => $img_name
				);
				$this->Admin_Model->update_bulletin_data($data);
				$response ="success";
				$this->session->setTempdata('add_bul','Your bulletin product is updated successfully.',5);
				echo json_encode($response);
				exit;
			}	
		}
		public function bulletin_delete()
		{
			$id = $this->request->getUri()->getSegment(3);
			$this->Admin_Model->delete_bulletin_data($id);
			$this->session->setTempdata('add_bul','Your bulletin product is deleted successfully.',5);
			return redirect()->to('admin/list_bulletin_data');
		}
		
		
		public function  _clients($id)
		{
			/*if (isset($this->session->userdata['affiliate_id']))
				{
				$id = $this->session->userdata['affiliate_id'];
			}else{*/
			$id = $id;
			/*}*/
			
			//print_r($id);
			$result = $this->Admin_Model->get_user_info_by_id($id);
			$data['ship_to'] =  $result;
			if (isset($this->session->userdata['logged_in']))
			{
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/add_orders.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		
		
		// public function insert_new_order()
		// 	{
		// 	$id = $this->uri->segment(3);
		// 	if($id == "")
		// 	{
		// 	$this->session->unset('affiliate_id');
		// 	$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25));
		// 	$data['doorImage'] = $this->Common_Model->SelectData($selectData);
		// 	$data['quote_data'] = $_SESSION['quote_data'];
		// 	$data['room_data'] = $_SESSION['quote_data']['room_data'];
		// 	unset($_SESSION['quote_data']);
		// 	if (isset($this->session->userdata['logged_in']))
		// 	{
		// 	echo view('admin/teamcabinets/include/header.php');
		// 	echo view('admin/teamcabinets/include/sidebar.php');
		// 	echo view('admin/teamcabinets/add_orders.php',$data);
		// 	echo view('admin/teamcabinets/include/footer.php');
		// 	}else{
		// 	redirect('admin');
		// 	}
		// 	}else{
		// 	$this->session->set("affiliate_id", $id);
		// 	$result = $this->Admin_Model->get_user_info_by_id($id);
		// 	$data['ship_to'] =  $result;
		// 	$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25));
		// 	$data['doorImage'] = $this->Common_Model->SelectData($selectData);
		// 	$data['affiliate_id'] = $id;
		// 	if (isset($this->session->userdata['logged_in']))
		// 	{
		// 	echo view('admin/teamcabinets/include/header.php');
		// 	echo view('admin/teamcabinets/include/sidebar.php');
		// 	echo view('admin/teamcabinets/add_orders.php',$data);
		// 	echo view('admin/teamcabinets/include/footer.php');
		// 	}else{
		// 	redirect('admin');
		// 	}			
		// 	}	
		// }
		
public function insert_new_order()
		{	
			$userID = $this->session->get('logged_in');
			// print_r($userID);
			// exit;
			
			if ($this->session->get('logged_in')) {
			    $id = $this->request->getUri()->getSegment(4);
    			$catalogue_id = $this->request->getUri()->getSegment(3);
				// print_r($id);
				// exit;
    			$catalogue_name = $this->db->table('catalogues')
				->select('name')
				->where('id', $catalogue_id)
				->get()
				->getRow()
				->name;
    			if($id == "")
    			{			
    				$this->session->remove('affiliate_id');
    				$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25, 'catalogue'=>$catalogue_id,'status' => 1));
    				// $selectData = array('table' => 'cabinets_product','where' => array('catalogue'=>$catalogue_id,'status' => 1));
    				$data['doorImage'] = $this->Common_Model->SelectData($selectData);

    				$selectCartData = array('table' => 'cart_data','where' => array('user_id' => is_array($userID) ? $userID['userid'] : $userID->userid));

    				$cart_data = $this->Common_Model->SelectData($selectCartData);
    				$data['catalogueId'] = $catalogue_id;
    				$data['catalogue_name'] = $catalogue_name;
    				$data['quote_data'] = isset($_SESSION['quote_data']) ? $_SESSION['quote_data'] : $cart_data[0];
    				$data['room_data'] = isset($_SESSION['quote_data']['room_data']) ? $_SESSION['quote_data']['room_data'] : $cart_data[0]['room_data'];
    				unset($_SESSION['quote_data']); 
    				unset($_SESSION['quote_data']['room_data']);
    				if ($this->session->get('logged_in'))
    				{
    					echo view('admin/teamcabinets/include/header.php');
    					echo view('admin/teamcabinets/include/sidebar.php');
    					echo view('admin/teamcabinets/add_orders.php',$data);
    					echo view('admin/teamcabinets/include/footer.php');
    				}else{
    					return redirect()->to('admin');
    				}
    				}else{
    				$this->session->set('affiliate_id', $id);
    				$result = $this->Admin_Model->get_user_info_by_id($id);
    				$data['ship_to'] =  $result;
    				// $selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25, 'catalogue'=>$catalogue_id,'status' => 1));
    				$selectData = array('table' => 'cabinets_product','where' => array('catalogue'=>$catalogue_id,'status' => 1));
    				$data['doorImage'] = $this->Common_Model->SelectData($selectData);
    				$selectCartData = array('table' => 'cart_data','where' => array('user_id' => $id));
    				$cart_data = $this->Common_Model->SelectData($selectCartData);
    				$data['catalogueId'] = $catalogue_id;
    				$data['catalogue_name'] = $catalogue_name;
    				$data['affiliate_id'] = $id;
    				$data['quote_data'] = isset($cart_data[0]) ? $cart_data[0] : "";
    				$data['room_data'] = isset($cart_data[0]) ? $cart_data[0]['room_data'] : "";
					print_r($data['doorImage']);
					exit;
    				if ($this->session->get('logged_in'))
    				{
    					echo view('admin/teamcabinets/include/header.php');
    					echo view('admin/teamcabinets/include/sidebar.php');
    					echo view('admin/teamcabinets/add_orders.php',$data);
    					echo view('admin/teamcabinets/include/footer.php');
    					}else{
    					return redirect()->to('admin');
    				}			
    			}
    			
			} else {
			    return redirect()->to('login');
			    
			}
		}
		
		public function save_cabinets_name_val()
		{
			$data['title'] ="Cabinet Section";
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header.php',$data);
				echo view('admin/add_cabinets_name.php');
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_insert()
		{
			$rules = [
				'cabinets_name_val' => [
					'label' => 'Cabinet Section',
					'rules' => 'required'
				],
				'cabinets_assemble_val' => [
					'label' => 'Cabinet Assemble Price',
					'rules' => 'permit_empty|numeric'
				]
			];
			if (!$this->validate($rules)) {
				$errors = [];
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
                exit;
				} else {
				$data = array(
				'cabinets_name' => $_POST['cabinets_name_val'] ,
				'assemble_price' => isset($_POST['cabinets_assemble_val']) ? $_POST['cabinets_assemble_val'] : "",
				);
				$this->Admin_Model->insert_cabinet_val($data);
				$response = 'success';
			}
			$this->session->setTempdata('cate_cab','Your cabinet section is added successfully.',5);
			echo json_encode($response);
		}
		public function list_cabinets_data()
		{
			$data['title'] = "Cabinet Section";
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_all_cabinet_val();
				$data['cabinets_data'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/list_cabinets.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_edit()
		{
			$data['title'] ="Cabinet Section";
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_select_cabinet_val($id);
				$data['select_cabinets_data'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/update_cabinets.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_update()
		{
			/*$data = array(
				'update_cabinets_name_val' => $_POST['update_cabinets_name_val'],
				'edit_id' => $_POST['edit_id']
				);
				$this->Admin_Model->update_cabinets_record($data);
				redirect('admin/list_cabinets_data');
			*/
			
			$rules = [
				'update_cabinets_name_val' => [
					'label' => 'Cabinet Section',
					'rules' => 'required'
				],
				'update_cabinets_assemble_val' => [
					'label' => 'Cabinet Assemble Price',
					'rules' => 'permit_empty|numeric'
				]
			];
			if (!$this->validate($rules)) {
				$errors = [];
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
                exit;
				} else {
				$data = array(
				'update_cabinets_name_val' => $_POST['update_cabinets_name_val'],
				'update_cabinets_assemble_val' => isset($_POST['update_cabinets_assemble_val']) ? $_POST['update_cabinets_assemble_val'] : "",
				'edit_id' => $_POST['edit_id']
				);
				$this->Admin_Model->update_cabinets_record($data);
				$response = 'success';
			}
			$this->session->setTempdata('cate_cab','Your cabinet section is updated successfully.',5);
			echo json_encode($response);
		}
		public function cabinets_delete()
		{
			$id = $this->request->getUri()->getSegment(3);
			$this->Admin_Model->delete_cabinets_data($id);
			$this->session->setTempdata('cate_cab','Your cabinet section is deleted successfully.',5);
			return redirect()->to('admin/list_cabinets_data');
		}
		public function save_cabinets_val()
		{
			$data['title'] ="Cabinet Section";			
			$selectDoorColors['fields'] ='label,id';
			$selectDoorColors['table'] ='cabinets_product';
			$selectDoorColors['where'] = array('cabinets_name' => 25);
			$doorColors = $this->Common_Model->SelectData($selectDoorColors);
			$data['door_colors'] = $doorColors;
			$selectCatalogues['fields'] ='*';
			$selectCatalogues['table'] ='catalogues';
			$data['catalogues']  = $this->Common_Model->SelectData($selectCatalogues);
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header.php',$data);
				echo view('admin/add_cabinets_product.php');
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_product_insert()
		{ 	
			$type="";
			$color = $_POST['select_cabinet_color'];
			$sku = $_POST['cabinets_product_sku'];
			$quantity = $_POST['cabinets_quantity'];
			if($_POST['select_cabinet_val'] == 25){
				
				$quantity = 1;
				$type = "door_color";
				$rules = [
					'select_catalogue' => [
						'label' => 'Catalog Name',
						'rules' => 'required'
					],
					'select_cabinet_val' => [
						'label' => 'Select Cabinet Section',
						'rules' => 'required'
					],
					'cabinets_product_label' => [
						'label' => 'Cabinet Label',
						'rules' => 'required'
					]
				];
			} else {
				$rules = [
					'select_catalogue' => [
						'label' => 'Catalog Name',
						'rules' => 'required'
					],
					'select_cabinet_val' => [
						'label' => 'Cabinet Section',
						'rules' => 'required'
					],
					'cabinets_product_label' => [
						'label' => 'Cabinet Label',
						'rules' => 'required'
					],
					'cabinets_product_description' => [
						'label' => 'Description',
						'rules' => 'required'
					],
					'cabinets_product_sku' => [
						'label' => 'SKU',
						'rules' => 'required'
					],
					'cabinets_product_weight' => [
						'label' => 'Weight',
						'rules' => 'required'
					],
					'cabinets_product_cost' => [
						'label' => 'Cost',
						'rules' => 'required|numeric'
					],
					'cabinets_quantity' => [
						'label' => 'Quantity',
						'rules' => 'required'
					],
					'select_cabinet_color' => [
						'label' => 'Cabinet Color',
						'rules' => 'required'
					]
				];
				if($_POST['cabinets_product_assemble_cost'] != ""){
					$rules = [
						'cabinets_product_assemble_cost' => [
							'label' => 'Assemble Cost',
							'rules' => 'required|numeric'
						]
					]; 
				}
			}
			if (!$this->validate($rules)) {
				$errors = [];
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                foreach ($_FILES as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
				
                echo json_encode($response);
                exit;
				} else {
				$deactivate_product ="";	
				$product_id ="";	
				$quick_pro_id ="";
				if(!empty($color) && !empty($sku))
				{
					$selectDoorData['fields'] ='*';
					$selectDoorData['table'] ='cabinets_product';
					$selectDoorData['where'] = array('sku' => $sku,'cabinet_color'=>$color);
					$selectDoorData['format'] = 'row';
					$doorData = $this->Common_Model->SelectData($selectDoorData);
					//pr($doorData);
					if(!empty($doorData))
					{
						if($doorData['status'] == 0){
							$deactivate_product = "true";
							$product_id = $doorData['id'];
							$quick_pro_id = $doorData['quickbook_product_id'];
							} else {
							$response ="Exists";
							echo json_encode($response);
							return false;
						}
					}
				}
				
				$dimensions_label = @$_POST['dimensions_label'];
				$dimensions_value = @$_POST['dimensions_value'];
				
				$image = '';
				
				if(!empty($_FILES['cabinet_image']['name']))	
				{
					$file = $this->request->getFile('cabinet_image');
					$upload_path = 'assets/admin/cabinet_img/';
					$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
					if ($file->isValid() && !$file->hasMoved()) {
						if (in_array($file->getClientMimeType(), $allowed_types)) {
									$fileName = $file->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
							}
							if ($file->move($upload_path, $fileName)) {
								$image = $fileName; 
							}
						}
					} else {
						$errors['cabinet_image'] = "Only .JPG,.JPEG and .PNG files are allowed.";			 
						$response = ['status' => true, 'errors' => $errors];
						echo json_encode($response);
						exit;
					}
				}
				else
				{
					$image = 'no_image.jpg';
				}
				
				$newdate = '';	
				if(!empty($_POST['datepicker'])){	
					$sec = strtotime($_POST['datepicker']);  	
					//converts seconds into a specific format 	
					$newdate = date ("Y-m-d", $sec);				
				}  
				
				$data = array(
				'cabinets_name' => $_POST['select_cabinet_val'],
				'catalogue' => $_POST['select_catalogue'],
				'cabinet_color' => isset($_POST['select_cabinet_color']) ? $_POST['select_cabinet_color'] : "",
				'label' => $_POST['cabinets_product_label'],
				'sku' => $_POST['cabinets_product_sku'],
				'weight' => $_POST['cabinets_product_weight'],
				'cost' => $_POST['cabinets_product_cost'],
				'description' => $_POST['cabinets_product_description'],
				'manufacture_date' =>  isset($newdate) ? $newdate : "",
				'dimensions_label' => $dimensions_label,
				'dimensions_value' => $dimensions_value,
				'quantity' => $quantity,
				'assemble_cost' => $this->request->getPost('cabinets_product_assemble_cost'),
				'image' => isset($image) ? $image : "",
				'status' => 1,
				);
				
				if($deactivate_product == "true"){
					
					$data_update = array(
					'update_select_cabinet_val' => $_POST['select_cabinet_val'],
					'update_select_catalogue' => $_POST['select_catalogue'],
					'update_select_cabinet_color' => isset($_POST['select_cabinet_color']) ? $_POST['select_cabinet_color'] : "",
					'update_cabinets_product_label' => $_POST['cabinets_product_label'],
					'update_cabinets_product_sku' => $_POST['cabinets_product_sku'],
					'update_cabinets_product_weight' => $_POST['cabinets_product_weight'],
					'update_cabinets_product_cost' => $_POST['cabinets_product_cost'],
					'update_cabinets_product_description' => $_POST['cabinets_product_description'],
					'quantity' => $quantity,
					'assemble_cost' => $this->request->getPost('cabinets_product_assemble_cost'),
					'dimensions_label' => $dimensions_label,
					'dimensions_value' => $dimensions_value,
					'image' => isset($image) ? $image : "",
					'edit_id' => $product_id,
					'manufacture_date' => isset($newdate) ? $newdate : "",
					'status' => 1,
					);
					$this->Admin_Model->update_add_cabinet_product_data($data_update);
					$this->createToken();
					$this->Quickbook_Model->inventory_update_all_data_shift($quick_pro_id,$data_update);
					} else {	
					$lastID = $this->Admin_Model->insert_cabinet_product_data($data);
					if($type != "door_color"){
						$this->createToken();
						$this->Quickbook_Model->inventory_create($lastID, $data);
					}
				}			
				$response = 'success';
				$this->session->setTempdata('update_cab','New cabinet is added successfully.',5);
				echo json_encode($response);
				exit;
			}
		}	
		
		public function list_cabinets_product_data()
		{
			$data['title'] ="Cabinets";
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_all_cabinet_product();
				$data['all_cabinets_product'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/list_cabinets_product.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_product_edit()
		{
			$data['title'] ="Cabinets";
			if ($this->session->get('logged_in'))
			{
				$selectDoorColors['fields'] ='label,id';
				$selectDoorColors['table'] ='cabinets_product';
				$selectDoorColors['where'] = array('cabinets_name' => 25);
				$doorColors = $this->Common_Model->SelectData($selectDoorColors);
				$data['door_colors'] = $doorColors;
				
				$selectCatalogues['fields'] ='*';
				$selectCatalogues['table'] ='catalogues';
				$data['catalogues']  = $this->Common_Model->SelectData($selectCatalogues);
				
				$id = $this->request->getUri()->getSegment(3);	
				$result = $this->Admin_Model->edit_cabinet_product($id);
				$data['edit_cabinets_product_val'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/update_cabinets_product.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_product_view()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->edit_cabinet_product($id);
				$data['edit_cabinets_product_val'] = $result;
				echo view('admin/include/header.php');
				echo view('admin/view_cabinets_product.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function cabinets_product_update()
		{
			if($_POST['update_select_cabinet_val'] == 25)
			{
				$type = "door_color";
				$rules = [
					'update_select_catalogue' => [
						'label' => 'Catalog Name',
						'rules' => 'required'
					],
					'update_select_cabinet_val' => [
						'label' => 'Select Cabinet Section',
						'rules' => 'required'
					],
					'update_cabinets_product_label' => [
						'label' => 'Cabinet Label',
						'rules' => 'required'
					]
				];
				/*if (empty($_FILES['cabinet_image']['name']))
					{
				    $this->form_validation->set_rules('cabinet_image', 'Schematic Image', 'required');
				}*/
			}
			else
			{	
				$color = $_POST['update_select_cabinet_color'];
				$sku = $_POST['update_cabinets_product_sku'];
				$old_color = $_POST['old_cabinet_color'];
				$old_sku = $this->request->getPost('old_sku');
				
				$selectDoorData['fields'] ='*';
				$selectDoorData['table'] ='cabinets_product';
				$selectDoorData['where'] = array('sku' => $sku,'cabinet_color'=>$color);
				$doorData = $this->Common_Model->SelectData($selectDoorData);
				//pr($doorData);
				if($old_color != $color && $old_sku == $sku || $old_color == $color && $old_sku != $sku || $old_color != $color && $old_sku != $sku ){
					if(!empty($doorData)){
						$response ="Exists";
						echo json_encode($response);
						return false;
					}
				}
				
 				/*$old_sku = $this->request->getPost('old_sku');
				$new_sku = $this->request->getPost('update_cabinets_product_sku');*/
				$rules = [
					'update_select_catalogue' => [
						'label' => 'Select Catalog',
						'rules' => 'required'
					],
					'update_select_cabinet_val' => [
						'label' => 'Select Cabinet Section',
						'rules' => 'required'
					],
					'update_select_cabinet_color' => [
						'label' => 'Select Cabinet Color',
						'rules' => 'required'
					],
					'update_cabinets_product_label' => [
						'label' => 'Cabinet Label',
						'rules' => 'required'
					],
					'update_cabinets_product_description' => [
						'label' => 'Description',
						'rules' => 'required'
					],
					'update_cabinets_product_sku' => [
						'label' => 'SKU',
						'rules' => 'required'
					],
					'update_cabinets_product_weight' => [
						'label' => 'Weight',
						'rules' => 'required'
					],
					'update_cabinets_product_quantity' => [
						'label' => 'Quantity',
						'rules' => 'required'
					],
					'update_cabinets_product_cost' => [
						'label' => 'Cost',
						'rules' => 'required|numeric'
					]
				];
				if($_POST['update_assemble_cost'] != ""){
					$rules = [
						'update_assemble_cost' => [
							'label' => 'Assemble Cost',
							'rules' => 'required|numeric'
						]
					]; 
				}
			}		
			
			if (!$this->validate($rules)) {
				$errors = [];
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
                exit;
				} else {
				
				$dimensions_label = @$_POST['dimensions_label'];
				$dimensions_value = @$_POST['dimensions_value'];
				
				$image = '';
				
				if(!empty($_FILES['update_cabinet_image']['name']))
				{
					$file = $this->request->getFile('update_cabinet_image');
					$upload_path = 'assets/admin/cabinet_img/';
					$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
					if ($file->isValid() && !$file->hasMoved()) {
						if (in_array($file->getClientMimeType(), $allowed_types)) {
									$fileName = $file->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
							}
							if ($file->move($upload_path, $fileName)) {
								$image = $fileName; 
							}
						}
					} else {
						$errors['update_cabinet_image'] = "Only .jpg, .jpeg, .png files are allowed";
						$response = ['status' => false, 'errors' => $errors];
						echo json_encode($response);
						exit;
					}
				}
				else
				{
					$image = $_POST['cabinet_img_name'];
				}
				
				$manu_date = "";	
				if(!empty($_POST['datepicker'])){	
					$manu_date = date('Y-m-d',strtotime($_POST['datepicker']));				
				}
				
				$data = array(
				'update_select_cabinet_val' => $_POST['update_select_cabinet_val'],
				'update_select_catalogue' => $_POST['update_select_catalogue'],
				'update_select_cabinet_color' => $_POST['update_select_cabinet_color'],
				'update_cabinets_product_label' => $_POST['update_cabinets_product_label'],
				'update_cabinets_product_sku' => $_POST['update_cabinets_product_sku'],
				'update_cabinets_product_weight' => $_POST['update_cabinets_product_weight'],
				'update_cabinets_product_cost' => $_POST['update_cabinets_product_cost'],
				'update_cabinets_product_description' => $_POST['update_cabinets_product_description'],
				'quantity' => $_POST['update_cabinets_product_quantity'],
				'assemble_cost' => $this->request->getPost('update_assemble_cost'),
				'dimensions_label' => $dimensions_label,
				
				'dimensions_value' => $dimensions_value,
				
				'image' => $image,
				
				'edit_id' => $_POST['edit_id'],
				'manufacture_date' => $manu_date,
				);
				$this->Admin_Model->update_cabinets_data($data);
				//redirect('admin/list_cabinets_product_data');
				
				$id = $_POST['edit_id'];
				$selectData['fields'] ='quickbook_product_id';
				$selectData['table'] ='cabinets_product';
				$selectData['where'] = array('id' => $id);
				$selectData['format'] = 'row';
				$cabinetData = $this->Common_Model->SelectData($selectData);
				$quick_id = $cabinetData['quickbook_product_id'];
				if($type != "door_color"){
					$this->createToken();
					$this->Quickbook_Model->inventory_update_all_data_shift($quick_id,$data);
				}
				$response = 'success';
				$this->session->setTempdata('update_cab','Cabinet details are updated successfully.',5);
                //exit;
			}
            echo json_encode($response);
		}
		public function cabinets_product_delete()
		{
			$id = $this->request->getUri()->getSegment(3);
			/*$selectData['fields'] ='*';
				$selectData['table'] ='cabinets_product';
				$selectData['where'] = array('id' => $id);
				$selectData['format'] = 'row';
				$cabinetData = $this->Common_Model->SelectData($selectData);
				$quick_id = $cabinetData['quickbook_product_id'];
				
				$data = array(
				'id' => $cabinetData['id'],
				'label' => $cabinetData['label'],
				'cabinet_color' => $cabinetData['cabinet_color'],
				'description' => $cabinetData['description'],
				'cost' => $cabinetData['cost'],
				'sku' => $cabinetData['sku'],
				'quantity' => $cabinetData['quantity']
				);
				
				$this->load->model('Quickbook_Model');
				$this->createToken();
			$result = $this->Quickbook_Model->inventory_update($quick_id, $data);*/
			$this->Admin_Model->delete_single_cabinets_product_data($id);
			$this->session->setTempdata('update_cab','Cabinet is deleted successfully.',5);
			return redirect()->to('admin/list_cabinets_product_data');
		}
		public function insert_order_val()
		{	
		    
		    // +++ START DEBUGGING SETUP +++
		    $affectedUserId = 411; 
            $currentUserId = $this->session->get('logged_in')['userid'] ?? 0;
            $isAffectedUser = ($currentUserId == $affectedUserId);
            // Enable error display/logging ONLY for the affected user
            if ($isAffectedUser) {
            error_reporting(E_ALL); // Show all errors
            ini_set('display_errors', 1); // Display errors on screen
            log_message('error', '=== Debugging started for user ' . $currentUserId . ' ===');
            }
            // +++ END DEBUGGING SETUP +++
            // +++ LOG SESSION AND POST DATA +++
            if ($isAffectedUser) {
                log_message('error', 'Session data: ' . print_r($this->session->get(), true));
                log_message('error', 'POST data: ' . print_r($_POST, true));
             // +++ END DEBUGGING SETUP +++
            
            
        
            $roomlabel = $_POST['roomlabel'];
            $rooms_id = $_POST['roomlabel_id'];
            
            
             // +++ VALIDATE ROOM ARRAYS +++
                if (count($rooms_id) != count($roomlabel)) {
                    log_message('error', 'Error: Room IDs and Labels count mismatch');
                    if ($isAffectedUser) {
                        die('Error: Room IDs and Labels count mismatch. Check your input.');
                    }
                    return redirect()->to('admin/list_stock_check_quotes');
                }
            
                // Check if array_combine works
                $room_data_com = array_combine($rooms_id, $roomlabel);
                if ($room_data_com === false) {
                    log_message('error', 'array_combine() failed. IDs and Labels mismatch.');
                    if ($isAffectedUser) {
                        die('Error: Room IDs and Labels do not match.');
                    }
                    return redirect()->to('admin/list_stock_check_quotes');
                }
            // +++ END DEBUGGING SETUP +++
            
            }
		    
			$roomlabel = $_POST['roomlabel'];
			$rooms_id = $_POST['roomlabel_id'];
			if (!isset($_POST['roomlabel']) || !is_array($_POST['roomlabel'])) {
				return redirect()->to('admin/list_stock_check_quotes');
			} else {
				$room_data_com = array_combine($rooms_id,$roomlabel);
				$room_arry = array();
				foreach($room_data_com as $key => $val)
				{
					//$key = $key+1;
					$room_arry[$val] = array(
					'checkbox_val1' => $_POST['checkbox_val1'.$key.''],
					'checkbox_val2' => $_POST['checkbox_val2'.$key.''],
					'product_sku' => $_POST['product_sku'.$key.''],
					'product_weight' => $_POST['product_weight'.$key.''],
					'product_quantity' => $_POST['product_quantity'.$key.''],
					'product_cost' => $_POST['product_cost'.$key.''],
					'product_count_cost' => $_POST['product_count_cost1'.$key] ?? '',
					'product_cabinets_id' => $_POST['product_cabinets_id'.$key.''],	
					'product_name' => $_POST['product_name'.$key.''],
					'product_ids' => $_POST['product_ids'.$key.''],
					'product_cabinets_color' => $_POST['product_cabinets_color'.$key.''],
					'product_tot_quantity' => $_POST['product_tot_quantity'.$key.''],
					'product_tot_price' => $_POST['product_tot_price'.$key.''],
					'product_actual_price' => $_POST['product_actual_price'.$key.''],
					'product_details' => $_POST['product_details'.$key.''],
					'add_pro_ids_room_wise' => $_POST['add_pro_ids_room_wise'.$key] ?? '',
					'parent_door_price' => $_POST['parent_door_price'.$key.''],
					'parent_door_factor' => $_POST['parent_door_factor'.$key.''],
					'representative_door_price' => $_POST['representative_door_price'.$key.''],
					'representative_door_factor' => $_POST['representative_door_factor'.$key.''],
					'user_door_factor' => $_POST['user_door_factor'.$key.''],
					'sel_catalogue_name' => $_POST['sel_catalogue_name'.$key.''],
					'product_cabinets_description' => $_POST['product_cabinets_description'.$key.''],
					'product_assemble_cost' => $_POST['product_assemble_cost'.$key.''],
					'product_note' => isset($_POST['product_note'.$key.'']) ? $_POST['product_note'.$key.''] : "",
					);
				}
				
				$data = array(
				'user_id' => $this->session->get('logged_in')['userid'],
				'bill_to_name' => $_POST['bill_to_name'],
				'bill_to_address' => $_POST['bill_to_address'],
				'bill_to_email' => $_POST['bill_to_email'],
				'bill_to_phone' => $_POST['bill_to_phone'],
				'ship_to_name' => isset($_POST['ship_to_name']) ? $_POST['ship_to_name'] : "",
				'ship_to_address' => isset($_POST['ship_to_address']) ? $_POST['ship_to_address'] : "",
				'ship_to_email' => isset($_POST['ship_to_email']) ? $_POST['ship_to_email'] : "",
				'ship_to_phone' => isset($_POST['ship_to_phone']) ? $_POST['ship_to_phone'] : "",
				'ship_to_city' => isset($_POST['ship_to_city']) ? $_POST['ship_to_city'] : "",
				'ship_to_county' => isset($_POST['ship_to_county']) ? $_POST['ship_to_county'] : "",
				'ship_to_country' => isset($_POST['ship_to_country']) ? $_POST['ship_to_country'] : "",
				'ship_to_zipcode' => isset($_POST['ship_to_zipcode']) ? $_POST['ship_to_zipcode'] : "",
				'ship_to_state' => isset($_POST['ship_to_state']) ? $_POST['ship_to_state'] : "",
				/*'purchase_order_name' => $_POST['purchase_order_name'],
				'invoice_number' => $_POST['invoice_number'],*/
				'product_img_src' => $_POST['product_img_src'],
				'product_img_name' => $_POST['product_img_name'],
				'inventory_val' => $_POST['inventory_val'],
				'product_description_val' => $_POST['product_description_val'],
				'job_name' => $_POST['job_name'],
				/*'checkbox_val1' => json_encode($_POST['checkbox_val1']),
					'checkbox_val2' => json_encode($_POST['checkbox_val2']),
					'product_sku' => json_encode($_POST['product_sku']),
					'product_weight' => json_encode($_POST['product_weight']),
					'product_cost' => json_encode($_POST['product_cost']),
				'product_cabinets_id' => json_encode($_POST['product_cabinets_id']),*/
				'room_data' => json_encode($room_arry),
				'cart_product_weight' => $_POST['cart_product_weight'],
				'all_cart_total' => $_POST['all_cart_total'],
				'catalogue' => $_POST['last_catalogue'],
				'rep_id' => $_POST['cus_rep_id'],
				'parent_id' => $_POST['cus_parent_id'],
				'order_comment' => $_POST['order_comment'],
				'is_assemble' => $_POST['assemble_cabinets_check'],
				);
				
				/*print_r($data);
					die();
				*/	if($_POST['save_quote_mod_btn'] == "save_quote_mod_btn")
				{
					$saved_quote_id = $_POST['quote_saved_id'];
					$user_id = $this->session->get('logged_in')['userid'];
					$userdata['table'] = "user_register";
					$userdata['where'] = array("id" => $user_id);
					$userDetails = $this->Common_Model->SelectData($userdata);
					
					
					// +++ START DEBUGGING SETUP +++
					$userdata['table'] = "user_register";
                    $userdata['where'] = array("id" => $user_id);
                    $userDetails = $this->Common_Model->SelectData($userdata);
                
                    // +++ DEBUG USER DATA FETCH +++
                    if ($isAffectedUser) {
                        log_message('error', 'User query: ' . $this->db->last_query());
                        log_message('error', 'User details: ' . print_r($userDetails, true));
                    }
                
                    if (empty($userDetails)) {
                        log_message('error', 'No user found for ID: ' . $user_id);
                        if ($isAffectedUser) {
                            die('Error: User account not found.');
                        }
                    }
					// +++ END DEBUGGING SETUP +++
					
					
					
					$bill_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
					$bill_to_address = $userDetails[0]['address'];
					$bill_to_email = $userDetails[0]['email'];
					$bill_to_phone = $userDetails[0]['cell_phone'];
					$bill_to_city = $userDetails[0]['city'];
					$bill_to_state = $userDetails[0]['state'];
					$bill_to_county = $userDetails[0]['county'];
					$bill_to_country = $userDetails[0]['country'];
					$bill_to_zipcode = $userDetails[0]['zipcode'];
					
					if (!empty($this->session->get('affiliate_id'))) {
						$user_id = $this->session->get('affiliate_id');
						$user_aff_data['table'] = "user_register";
						$user_aff_data['where'] = array("id" => $user_id);
						$user_aff_Details = $this->Common_Model->SelectData($user_aff_data);
						
						$ship_to_name = $user_aff_Details[0]['first_name']." ".$user_aff_Details[0]['last_name'];
						$ship_to_address = $user_aff_Details[0]['address'];
						$ship_to_email = $user_aff_Details[0]['email'];
						$ship_to_phone = $user_aff_Details[0]['cell_phone'];
						$ship_to_city = $user_aff_Details[0]['city'];
						$ship_to_state = $user_aff_Details[0]['state'];
						$ship_to_county = $user_aff_Details[0]['county'];
						$ship_to_country = $user_aff_Details[0]['country'];
						$ship_to_zipcode = $user_aff_Details[0]['zipcode'];
						
						} else {
						
						$ship_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
						$ship_to_address = $userDetails[0]['address'];
						$ship_to_email = $userDetails[0]['email'];
						$ship_to_phone = $userDetails[0]['cell_phone'];
						$ship_to_city = $userDetails[0]['city'];
						$ship_to_state = $userDetails[0]['state'];
						$ship_to_county = $userDetails[0]['county'];
						$ship_to_country = $userDetails[0]['country'];
						$ship_to_zipcode = $userDetails[0]['zipcode'];
						
					}
					
					if($bill_to_address == NULL){
						$bill_to_address = " ";
					}
					
					if($bill_to_phone == NULL){
						$bill_to_phone = " ";
					}
					
					if($ship_to_address == NULL){
						$ship_to_address = " ";
					}
					
					if($ship_to_phone == NULL){
						$ship_to_phone = " ";
					}
					
					$data = array(
					'user_id' => $this->session->get('logged_in')['userid'],
					'bill_to_name' => $bill_to_name,
					'bill_to_address' => $bill_to_address,
					'bill_to_email' => $bill_to_email,
					'bill_to_phone' => $bill_to_phone,
					'bill_to_city' => $bill_to_city,
					'bill_to_county' => $bill_to_county,
					'bill_to_state' => $bill_to_state,
					'bill_to_zipcode' => $bill_to_zipcode,
					'bill_to_country' => $bill_to_country,
					'ship_to_country' => $ship_to_country,
					'ship_to_city' => $ship_to_city,
					'ship_to_county' => $ship_to_county,
					'ship_to_state' => $ship_to_state,	
					'ship_to_zipcode' => $ship_to_zipcode,	
					'ship_to_name' => $ship_to_name,
					'ship_to_address' => $ship_to_address,
					'ship_to_email' => $ship_to_email,
					'ship_to_phone' => $ship_to_phone,				
					'product_img_src' => $_POST['product_img_src'],
					'product_img_name' => $_POST['product_img_name'],
					//'inventory_val' => $_POST['inventory_val'],
					'product_description_val' => $_POST['product_description_val'],
					'job_name' => $_POST['job_name'],
					'room_data' => json_encode($room_arry),
					'cart_product_weight' => $_POST['cart_product_weight'],
					'all_cart_total' => $_POST['all_cart_total'],
					'quote_name' => $_POST['quote_name'],
					'order_comment' => $_POST['order_comment'],
					'catalogue' => $_POST['last_catalogue'],
					'affiliate_id' => isset($_POST['affiliate_id']) ? $_POST['affiliate_id'] : "",
					'is_assemble' => $_POST['assemble_cabinets_check'],
					);
					if($saved_quote_id > 0){
						$data['val'] = $data;
						$data['cond'] = array('id' => $saved_quote_id);
						$data['table'] = "my_quote";
						$result = $this->Common_Model->updateData($data);
						}else{
						    
						   if ($isAffectedUser) {
                                log_message('error', 'Data to save: ' . print_r($data, true));
                            }
						$this->Admin_Model->insert_order_data($data);	
					}
					//$this->Admin_Model->insert_order_data($data);
					$this->session->setTempdata('quote_saved_msg','Your quote has been saved successfully.',5);
					return redirect()->to('admin/list_quotes');
					}elseif(isset($_POST['process_order_btn'])){			
					$this->session->set('cart_data', $data);
					if($_POST['affiliate_id']){
						return redirect()->to('admin/cart_checkout_product/'.$_POST['affiliate_id']);
					}
					else
					{				
						return redirect()->to('admin/cart_checkout_product');
					}
					}elseif(isset($_POST['print_btn'])){
					
					$affiliate_id = $_POST['affiliate_id'];
					$user_id = $this->session->get('logged_in')['userid'];
					$userdata['table'] = "user_register";
					$userdata['where'] = array("id" => $user_id);
					$userDetails = $this->Common_Model->SelectData($userdata);
					
					$bill_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
					$bill_to_address = $userDetails[0]['address'];
					$bill_to_email = $userDetails[0]['email'];
					$bill_to_phone = $userDetails[0]['cell_phone'];
					$bill_to_city = $userDetails[0]['city'];
					$bill_to_state = $userDetails[0]['state'];
					$bill_to_county = $userDetails[0]['county'];
					$bill_to_country = $userDetails[0]['country'];
					$bill_to_zipcode = $userDetails[0]['zipcode'];
					
					if (!empty($this->session->get('affiliate_id'))) {
						$user_id = $this->session->get('affiliate_id');
						$user_aff_data['table'] = "user_register";
						$user_aff_data['where'] = array("id" => $user_id);
						$user_aff_Details = $this->Common_Model->SelectData($user_aff_data);
						
						$ship_to_name = $user_aff_Details[0]['first_name']." ".$user_aff_Details[0]['last_name'];
						$ship_to_address = $user_aff_Details[0]['address'];
						$ship_to_email = $user_aff_Details[0]['email'];
						$ship_to_phone = $user_aff_Details[0]['cell_phone'];
						$ship_to_city = $user_aff_Details[0]['city'];
						$ship_to_state = $user_aff_Details[0]['state'];
						$ship_to_county = $user_aff_Details[0]['county'];
						$ship_to_country = $user_aff_Details[0]['country'];
						$ship_to_zipcode = $user_aff_Details[0]['zipcode'];
						
						} else {
						
						$ship_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
						$ship_to_address = $userDetails[0]['address'];
						$ship_to_email = $userDetails[0]['email'];
						$ship_to_phone = $userDetails[0]['cell_phone'];
						$ship_to_city = $userDetails[0]['city'];
						$ship_to_state = $userDetails[0]['state'];
						$ship_to_county = $userDetails[0]['county'];
						$ship_to_country = $userDetails[0]['country'];
						$ship_to_zipcode = $userDetails[0]['zipcode'];
						
					}
					
					if($bill_to_address == NULL){
						$bill_to_address = " ";
					}
					
					if($bill_to_phone == NULL){
						$bill_to_phone = " ";
					}
					
					if($ship_to_address == NULL){
						$ship_to_address = " ";
					}
					
					if($ship_to_phone == NULL){
						$ship_to_phone = " ";
					}
					
					$data = array(
					'user_id' => $this->session->get('logged_in')['userid'],
					'bill_to_name' => $bill_to_name,
					'bill_to_address' => $bill_to_address,
					'bill_to_email' => $bill_to_email,
					'bill_to_phone' => $bill_to_phone,
					'bill_to_city' => $bill_to_city,
					'bill_to_county' => $bill_to_county,
					'bill_to_state' => $bill_to_state,
					'bill_to_zipcode' => $bill_to_zipcode,
					'bill_to_country' => $bill_to_country,
					'ship_to_country' => $ship_to_country,
					'ship_to_city' => $ship_to_city,
					'ship_to_county' => $ship_to_county,
					'ship_to_state' => $ship_to_state,	
					'ship_to_zipcode' => $ship_to_zipcode,
					'ship_to_name' => $ship_to_name,
					'ship_to_address' => $ship_to_address,
					'ship_to_email' => $ship_to_email,
					'ship_to_phone' => $ship_to_phone,					
					'product_img_src' => $_POST['product_img_src'],
					'product_img_name' => $_POST['product_img_name'],
					//'inventory_val' => $_POST['inventory_val'],
					'product_description_val' => $_POST['product_description_val'],
					'job_name' => $_POST['job_name'],
					'room_data' => json_encode($room_arry),
					'cart_product_weight' => $_POST['cart_product_weight'],
					'all_cart_total' => $_POST['all_cart_total'],
					'order_comment' => $_POST['order_comment'],
					'affiliate_id' => isset($_POST['affiliate_id']) ? $_POST['affiliate_id'] : "",
					'is_assemble' => isset($_POST['assemble_cabinets_check']) ? 1 : "",
					);
					$id = $this->Admin_Model->insert_order_data1($data);
					return redirect()->to(base_url()."admin/print_page/".$id);
					} elseif($_POST['save_quote_mod_btn'] == "save_shipping_quote_mod_btn"){
					
					$delivery_cost = ($_POST['ship_quote_delivery_type'] == "commercial") ? 75 : 0;
					$liftgate_cost = ($_POST['ship_quote_liftgate_req'] == "yes") ? 150 : 0;
					$unload_cost = 150;
					if($_POST['ship_quote_delivery_type'] != "commercial" && $_POST['ship_quote_unload_type'] == "by_hand")
					{
						$unload_cost = 0;
					}
					
					$affiliate_id = $_POST['affiliate_id'];
					$user_id = $this->session->get('logged_in')['userid'];
					$userdata['table'] = "user_register";
					$userdata['where'] = array("id" => $user_id);
					$userDetails = $this->Common_Model->SelectData($userdata);
					$bill_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
					$bill_to_address = $userDetails[0]['address'];
					$bill_to_email = $userDetails[0]['email'];
					$bill_to_phone = $userDetails[0]['cell_phone'];
					$bill_to_city = $userDetails[0]['city'];
					$bill_to_state = $userDetails[0]['state'];
					$bill_to_county = $userDetails[0]['county'];
					$bill_to_country = $userDetails[0]['country'];
					$bill_to_zipcode = $userDetails[0]['zipcode'];
					if (!empty($this->session->get('affiliate_id'))) {
						$user_id = $_SESSION['affiliate_id'];
						$user_aff_data['table'] = "user_register";
						$user_aff_data['where'] = array("id" => $user_id);
						$user_aff_Details = $this->Common_Model->SelectData($user_aff_data);
						$ship_to_name = $user_aff_Details[0]['first_name']." ".$user_aff_Details[0]['last_name'];
						$ship_to_address = $user_aff_Details[0]['address'];
						$ship_to_email = $user_aff_Details[0]['email'];
						$ship_to_phone = $user_aff_Details[0]['cell_phone'];
						$ship_to_city = $user_aff_Details[0]['city'];
						$ship_to_state = $user_aff_Details[0]['state'];
						$ship_to_county = $user_aff_Details[0]['county'];
						$ship_to_country = $user_aff_Details[0]['country'];
						$ship_to_zipcode = $user_aff_Details[0]['zipcode'];
						} else {
						$ship_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
						$ship_to_address = $userDetails[0]['address'];
						$ship_to_email = $userDetails[0]['email'];
						$ship_to_phone = $userDetails[0]['cell_phone'];
						$ship_to_city = $userDetails[0]['city'];
						$ship_to_state = $userDetails[0]['state'];
						$ship_to_county = $userDetails[0]['county'];
						$ship_to_country = $userDetails[0]['country'];
						$ship_to_zipcode = $userDetails[0]['zipcode'];
					}
					if($bill_to_address == NULL){
						$bill_to_address = " ";
					}
					if($bill_to_phone == NULL){
						$bill_to_phone = " ";
					}
					if($ship_to_address == NULL){
						$ship_to_address = " ";
					}
					if($ship_to_phone == NULL){
						$ship_to_phone = " ";
					}
					$date_created = date("Y-m-d h:i:s");
					$data = array(
					'user_id' => $this->session->get('logged_in')['userid'],
					'bill_to_name' => $bill_to_name,
					'bill_to_address' => $bill_to_address,
					'bill_to_email' => $bill_to_email,
					'bill_to_phone' => $bill_to_phone,
					'bill_to_city' => $bill_to_city,
					'bill_to_county' => $bill_to_county,
					'bill_to_state' => $bill_to_state,
					'bill_to_zipcode' => $bill_to_zipcode,
					'bill_to_country' => $bill_to_country,
					'ship_to_country' => $ship_to_country,
					'ship_to_city' => $ship_to_city,
					'ship_to_county' => $ship_to_county,
					'ship_to_state' => $ship_to_state,
					'ship_to_zipcode' => $ship_to_zipcode,
					'ship_to_name' => $ship_to_name,
					'ship_to_address' => $ship_to_address,
					'ship_to_email' => $ship_to_email,
					'ship_to_phone' => $ship_to_phone,
					'product_img_src' => $_POST['product_img_src'],
					'product_img_name' => $_POST['product_img_name'],
					'product_description_val' => $_POST['product_description_val'],
					'job_name' => $_POST['job_name'],
					'room_data' => json_encode($room_arry),
					'cart_product_weight' => $_POST['cart_product_weight'],
					'all_cart_total' => $_POST['all_cart_total'],
					'quote_name' => $_POST['quote_name'],
					'order_comment' => $_POST['order_comment'],
					'catalogue' => $_POST['last_catalogue'],
					'rep_id' => $_POST['cus_rep_id'],
					'parent_id' => $_POST['cus_parent_id'],
					'affiliate_id' => isset($_POST['affiliate_id']) ? $_POST['affiliate_id'] : "",
					'is_assemble' => $_POST['assemble_cabinets_check'],
					'delivery_type' => ($_POST['ship_quote_delivery_type'] == "commercial") ? 1 : 2,
					'is_liftgate_required' => ($_POST['ship_quote_liftgate_req'] == "yes") ? 1 : 0,
					'unload_type' => ($_POST['ship_quote_unload_type'] == "by_hand") ? 1 : 2,
					'delivery_cost' => $delivery_cost,
					'liftgate_cost' => $liftgate_cost,
					'unload_cost' => $unload_cost,
					'created_at' => $date_created,
					);
					//pr($_POST);
					//pr($data);
					$lastInsertID = $this->Admin_Model->insert_shipping_quote_data($data);
					$data['order_shipping_cost'] = 0;
					$data['ship_quote_id'] = $lastInsertID;
					$email_data['email_data'] = $data;
					
					$selectData1['fields'] ='email_content,email_subject,email_from';
					$selectData1['table'] ='manage_emails_content';
					$selectData1['where'] = array('email_slug' => 'shipping_quote_req_to_admin');
					$selectData1['format'] = 'row';
					$ship_admin_content = $this->Common_Model->SelectData($selectData1);
					
					$content = view('admin/teamcabinets/email_template/email_shipping_quote_data.php',$email_data);
					$username = $data['ship_to_name'];
					$user_format_content = str_replace('{USERNAME}',$username,$ship_admin_content['email_content']);
					$user_formatted_content = str_replace('{CONTENT}',$content,$user_format_content);
					
					$user_msg = $user_formatted_content;
					$user_sub = $ship_admin_content['email_subject'];
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($username),
					'BODY_MESSAGE' => $user_msg,
					);
					$email_header = array(
					'to_email'  => ADMIN_EMAIL,
					//'to_email'  => 'rsran@cogniter.com',
					'subject'   => $user_sub
					);
					$email_from_user = getEmailsDetail($ship_admin_content['email_from']);
					$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header,$email_from_user);
					
					$this->session->setTempdata('shipping_quote_saved_msg','Your Shipping Quote saved successfully.',5);
					return redirect()->to('admin/list_shipping_quotes');
					}elseif($_POST['save_quote_mod_btn'] == "is_stock_check"){
					//pr($_POST);
					$is_shipping_required =0;
					$delivery_cost =0;
					$liftgate_cost =0;
					$unload_cost =0;
					$delivery_type =0;
					$is_liftgate_required =0;
					$unload_type =0;
					
					if(isset($_POST['ship_quote_type']) && !empty($_POST['ship_quote_type'])){
						$delivery_type = (isset($_POST['ship_quote_delivery_type']) && $_POST['ship_quote_delivery_type']== "commercial") ? 1 : 2;
						$is_liftgate_required = (isset($_POST['ship_quote_liftgate_req']) && $_POST['ship_quote_liftgate_req']== "yes") ? 1 : 0;
						$unload_type = (isset($_POST['ship_quote_unload_type']) && $_POST['ship_quote_unload_type'] == "by_hand") ? 1 : 2;
						
						$is_shipping_required = (isset($_POST['ship_quote_type']) && !empty($_POST['ship_quote_type'])) ? 1 : 0;
						$delivery_cost = (isset($_POST['ship_quote_delivery_type']) && $_POST['ship_quote_delivery_type']== "commercial") ? 75 : 0;
						$liftgate_cost = (isset($_POST['ship_quote_liftgate_req']) && $_POST['ship_quote_liftgate_req']== "yes") ? 150 : 0;
						$unload_cost = 150;
						if(isset($_POST['ship_quote_delivery_type']) && $_POST['ship_quote_delivery_type']!= "commercial" && $_POST['ship_quote_unload_type'] == "by_hand")
						{
							$unload_cost = 0;
						}
					}
					
					$affiliate_id = $_POST['affiliate_id'];
					$user_id = $this->session->get('logged_in')['userid'];
					$userdata['table'] = "user_register";
					$userdata['where'] = array("id" => $user_id);
					$userDetails = $this->Common_Model->SelectData($userdata);
					$bill_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
					$bill_to_address = $userDetails[0]['address'];
					$bill_to_email = $userDetails[0]['email'];
					$bill_to_phone = $userDetails[0]['cell_phone'];
					$bill_to_city = $userDetails[0]['city'];
					$bill_to_state = $userDetails[0]['state'];
					$bill_to_county = $userDetails[0]['county'];
					$bill_to_country = $userDetails[0]['country'];
					$bill_to_zipcode = $userDetails[0]['zipcode'];
					if (!empty($this->session->get('affiliate_id'))) {	
						$user_id = $this->session->get('affiliate_id');
						$user_aff_data['table'] = "user_register";
						$user_aff_data['where'] = array("id" => $user_id);
						$user_aff_Details = $this->Common_Model->SelectData($user_aff_data);
						$ship_to_name = $user_aff_Details[0]['first_name']." ".$user_aff_Details[0]['last_name'];
						$ship_to_address = $user_aff_Details[0]['address'];
						$ship_to_email = $user_aff_Details[0]['email'];
						$ship_to_phone = $user_aff_Details[0]['cell_phone'];
						$ship_to_city = $user_aff_Details[0]['city'];
						$ship_to_state = $user_aff_Details[0]['state'];
						$ship_to_county = $user_aff_Details[0]['county'];
						$ship_to_country = $user_aff_Details[0]['country'];
						$ship_to_zipcode = $user_aff_Details[0]['zipcode'];
						} else {
						$ship_to_name = $userDetails[0]['first_name']." ".$userDetails[0]['last_name'];
						$ship_to_address = $userDetails[0]['address'];
						$ship_to_email = $userDetails[0]['email'];
						$ship_to_phone = $userDetails[0]['cell_phone'];
						$ship_to_city = $userDetails[0]['city'];
						$ship_to_state = $userDetails[0]['state'];
						$ship_to_county = $userDetails[0]['county'];
						$ship_to_country = $userDetails[0]['country'];
						$ship_to_zipcode = $userDetails[0]['zipcode'];
					}
					if($bill_to_address == NULL){
						$bill_to_address = " ";
					}
					if($bill_to_phone == NULL){
						$bill_to_phone = " ";
					}
					if($ship_to_address == NULL){
						$ship_to_address = " ";
					}
					if($ship_to_phone == NULL){
						$ship_to_phone = " ";
					}
					$date_created = date("Y-m-d h:i:s");
					$data = array(
					'user_id' => $this->session->get('logged_in')['userid'],
					'bill_to_name' => $bill_to_name,
					'bill_to_address' => $bill_to_address,
					'bill_to_email' => $bill_to_email,
					'bill_to_phone' => $bill_to_phone,
					'bill_to_city' => $bill_to_city,
					'bill_to_county' => $bill_to_county,
					'bill_to_state' => $bill_to_state,
					'bill_to_zipcode' => $bill_to_zipcode,
					'bill_to_country' => $bill_to_country,
					'ship_to_country' => $ship_to_country,
					'ship_to_city' => $ship_to_city,
					'ship_to_county' => $ship_to_county,
					'ship_to_state' => $ship_to_state,
					'ship_to_zipcode' => $ship_to_zipcode,
					'ship_to_name' => $ship_to_name,
					'ship_to_address' => $ship_to_address,
					'ship_to_email' => $ship_to_email,
					'ship_to_phone' => $ship_to_phone,
					'product_img_src' => $_POST['product_img_src'],
					'product_img_name' => $_POST['product_img_name'],
					'product_description_val' => $_POST['product_description_val'],
					'job_name' => $_POST['job_name'],
					'room_data' => json_encode($room_arry),
					'user_org_room_data' => json_encode($room_arry),
					'cart_product_weight' => $_POST['cart_product_weight'],
					'all_cart_total' => $_POST['all_cart_total'],
					'quote_name' => $_POST['quote_name'],
					'order_comment' => $_POST['order_comment'],
					'catalogue' => $_POST['last_catalogue'],
					'rep_id' => $_POST['cus_rep_id'],
					'parent_id' => $_POST['cus_parent_id'],
					'affiliate_id' => isset($_POST['affiliate_id']) ? $_POST['affiliate_id'] : "",
					'is_assemble' => $_POST['assemble_cabinets_check'],
					'delivery_type' => $delivery_type,
					'is_liftgate_required' => $is_liftgate_required,
					'unload_type' => $unload_type,
					'delivery_cost' => $delivery_cost,
					'liftgate_cost' => $liftgate_cost,
					'unload_cost' => $unload_cost,
					'is_shipping_required' => $is_shipping_required,
					'created_at' => $date_created,
					);
					if(isset($_POST['stock_check_id']) && !empty($_POST['stock_check_id'])){
						$data['is_viewed'] = 0;
						unset($data['user_org_room_data']);
						$lastInsertID = $this->Admin_Model->update_stock_check_data($data,$_POST['stock_check_id']);
						$email_type = "update_stock_check_req_to_admin";
						} else {	
						$lastInsertID = $this->Admin_Model->insert_stock_check_data($data);
						$email_type = "stock_check_req_to_admin";
					}
					
					$data['order_shipping_cost'] = 0;
					$data['ship_quote_id'] = $lastInsertID;
					$email_data['email_data'] = $data;
					
					$selectData1['fields'] ='email_content,email_subject,email_from';
					$selectData1['table'] ='manage_emails_content';
					$selectData1['where'] = array('email_slug' => $email_type);
					$selectData1['format'] = 'row';
					$ship_admin_content = $this->Common_Model->SelectData($selectData1);
					
					$content = view('admin/teamcabinets/email_template/email_stock_check_quote_data.php',$email_data);
					$username = $data['ship_to_name'];
					$user_format_content = str_replace('{USERNAME}',$username,$ship_admin_content['email_content']);
					$user_formatted_content_1 = str_replace('{CONTENT}',$content,$user_format_content);
					
					if(isset($_POST['stock_check_id']) && !empty($_POST['stock_check_id'])){
						$user_formatted_content = str_replace('{STOCK_CHECK_ID}',$_POST['stock_check_id'],$user_formatted_content_1);
						} else {
						$user_formatted_content = $user_formatted_content_1;
					}
					
					$user_msg = $user_formatted_content;
					$user_sub = $ship_admin_content['email_subject'];
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($username),
					'BODY_MESSAGE' => $user_msg,
					);
					$email_header = array(
					'to_email'  => ADMIN_EMAIL,
					'subject'   => $user_sub
					);
					$email_from_user = getEmailsDetail($ship_admin_content['email_from']);
					$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header,$email_from_user); 
					
					$this->session->setTempdata('stock_check_msg','Your Stock Check Quote saved successfully.',5);
					return redirect()->to('admin/list_stock_check_quotes');
				}	
			}
			}
			
		public function cart_checkout_product()
		{
			if ($this->session->get('logged_in'))
			{
				if($this->request->getUri()->getSegment(3)){
					$user_id = $this->request->getUri()->getSegment(3);
				}else
				{				
					$user_id = $this->session->get('logged_in')['userid'];
				}			// $sales_tax_percentage = $this->Admin_Model->getSiteOptionValueByKey('sales_tax_percentage');
				$shipping_charges = $this->Admin_Model->getSiteOptionValueByKey('sales_tax_percentage');
				$userDetails = $this->Admin_Model->edit_select_user($user_id);
				$userCity = $userDetails[0]->county;
				$userState = $userDetails[0]->state;
				
				if(!empty($affiliate_id) && $affiliate_id > 0){
					$userCity = $_SESSION['cart_data']['ship_to_county'];
					$userState = $_SESSION['cart_data']['ship_to_state'];
				}
				if($userState == "Florida"){
					$sales_tax_percentage = $this->taxcal($userCity);
					} else {
					$sales_tax_percentage = 7;
					
				}
				
				$result = $this->Admin_Model->get_order_quote_data($user_id);
				$data['shipping_charges'] = $shipping_charges;
				$data['sales_tax_percentage'] = $sales_tax_percentage;
				$_SESSION['tax_rate']  = $sales_tax_percentage;
				$data['quote_data'] = $result;
				
				$selectCountiesData['fields'] ='counties';
				$selectCountiesData['table'] ='sales_tax_counties';
				$countiesData = $this->Common_Model->SelectData($selectCountiesData);
				
				$selectStatesData['fields'] ='state';
				$selectStatesData['table'] ='team_states';
				$statesData = $this->Common_Model->SelectData($selectStatesData);
				
				$data['counties'] = $countiesData;
				$data['states'] = $statesData;
				
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/cart.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}	
		public function commCalculation()
		{
			$cartAmount = $_POST['all_cart_total'][0];
			if($_POST['affiliate_id'] > 0){
				$userSelect['fields'] = "point_factor,parent_id,user_type";
				$userSelect['table'] ='user_register';
				$userSelect['where'] = array('id' => $_POST['affiliate_id']);
				$userSelect['format'] = 'row';
				$userDetails = $this->Common_Model->SelectData($userSelect);		 
				$userPointFactor = $userDetails['point_factor'];
				$parentID = $userDetails['parent_id'];
				$customerType = $userDetails['user_type'];
			}	
			else
			{
				$userPointFactor = $_SESSION['logged_in']['point_factor'];
				$parentID = $_SESSION['logged_in']['parent_id'];
				$customerType = $_SESSION['logged_in']['role']; 
			}	
			//Get Parent Point factor
			$parentSelect['fields'] ='point_factor,user_type';
			$parentSelect['table'] ='user_register';
			$parentSelect['where'] = array('id' => $parentID);
			$parentSelect['format'] = 'row';
			$parentData = $this->Common_Model->SelectData($parentSelect);
			$parentPointFactor = $parentData['point_factor'];
			$parentUserType = $parentData['user_type'];		
			//End Get Parent Point factor 
			
			
			/*Get admin point factor*/
			$adminSelect['fields'] ='point_factor';
			$adminSelect['table'] ='user_register';
			$adminSelect['where'] = array('user_type' => "admin");
			$adminSelect['format'] = 'row';
			$adminData = $this->Common_Model->SelectData($adminSelect); 
			$adminPointFactor = $adminData['point_factor'];
			
			$finalData['mgfCommission'] =	$cartAmount * $adminPointFactor;
			$finalData['repCommission'] = 0;
			$finalData['sub_aff_commission'] = 0;
			$finalData['affCommission'] =	0;			
			if($customerType == "representatives")
			{
				$finalData['repCommission'] =	$cartAmount * $userPointFactor;				
				$finalData['affCommission'] =	0;			
			}
			else
			{	
				if($parentUserType == "representatives" && $parentsUserType != "admin")
				{
					$finalData['repCommission'] = $cartAmount * $parentPointFactor;				
					$finalData['affCommission'] = $cartAmount * $userPointFactor;				
				}
				else
				{
					$finalData['affCommission'] = $cartAmount * $parentPointFactor;				
					$finalData['sub_aff_commission'] =	$cartAmount * $userPointFactor;				
				}
				
				/*In case User has no Parent*/
				if($parentID == 0)
				{
					$finalData['affCommission'] = $cartAmount * $userPointFactor;
					$finalData['sub_aff_commission'] = 0;
				}
			}
			return $finalData;
		}
		public function order_data_insert() 
		{		  
			//echo "<pre>";print_r($_POST);die; 
			$productID = array();
// 			$roomData = json_decode($_POST['room_data']);
            $data['room_data'] = !empty($roomData) ? json_encode($roomData) : '[]';
			foreach($roomData as $key => $val){
				$sku[] =$val->product_sku;
				$cost[] = $val->product_cost;
				$quantity[] = $val->product_quantity;
				
			}
			$allSku = array(); 
			foreach($sku as $val)                                /*Get All Sku no of the product*/
			{	
				foreach($val as $v2){
					array_push($allSku,$v2);
				}
			}
			
			$allProPrice = array();
			foreach($cost as $val)                                /*Get All Cost of the product*/
			{	
				foreach($val as $v2){
					array_push($allProPrice,$v2);
				}
			}
			
			$allProQuantity = array();
			foreach($quantity as $val)                            /*Get All quantity of the product*/
			{	
				foreach($val as $v2){
					array_push($allProQuantity,$v2);
				}
			}
			
			$allCost = array();		
			foreach ($allProQuantity as $key => $val1) {
				$val2 = $allProPrice[$key];
				$allCost[$key] = $val2 . "-" . $val1;
			}
			
			$allQuantSku = array();		
			foreach ($allProQuantity as $key => $val1) {
				$val2 = $allSku[$key];
				$allQuantSku[$key] = $val2 . "|" . $val1;
			}
			
			$finalProductIds = array();
			$finalSku = $allQuantSku;
			$finalPrice = $allCost;	
			
			$commissionData = $this->commCalculation();

			if($_POST['credit_or_not_credit_card'] == "by_credit_card" || $_POST['credit_or_not_credit_card'] == "by_debit_card"){
				if($_POST['credit_or_not_credit_card'] == "by_credit_card"){
					$type = "credit_card";
					$order_payment_type = "Credit Card";
				} else {
					$type = "debit_card";
					$order_payment_type = "Debit Card";
				}
				ob_start();
				$paytraceResult  = $this->Payment_Model->index($type);
				//echo '<pre>'; print_r($_POST);print_r($paytraceResult);die;
				ob_end_clean();
				if($paytraceResult['success'] == 1 )
				{
					$transaction_pro_id = $paytraceResult['transaction_id'];
					//$order_payment_type = "Credit Card";
					$current_order_status = "PAID";
				} 
				else 
				{
					//pr($paytraceResult);
					$this->session->setTempdata('order_msg','',5);
					//@session_start();
					if($_POST['credit_or_not_credit_card'] == "by_credit_card"){
						    $this->session->set('authorize_payment_err', [
								'credit_card' => $paytraceResult['status_message'],
								'type' => "credit_card"
							]);
					} else {
						    $this->session->set('authorize_payment_err', [
								'debit_card' => $paytraceResult['status_message'],
								'type' => "debit_card"
							]);
					}
					if($_POST['affiliate_id'] > 0)
					{
						return redirect()->to('admin/cart_checkout_product/'.$_POST['affiliate_id']);
					} else {
						return redirect()->to('admin/cart_checkout_product');
					}
				}	
			} 
			elseif($_POST['credit_or_not_credit_card'] == "pay_ach") {
				$type = "ach";
				ob_start();
				$paytraceResult  = $this->Payment_Model->index($type);
				ob_end_clean();
				if($paytraceResult['success'] == 1 )
				{
					$transaction_pro_id = $paytraceResult['check_transaction_id'];
					$order_payment_type = "ACH";
					$current_order_status = "PENDING";
					} else {
					//pr($paytraceResult);
					$this->session->setTempdata('order_msg','',5);
					@session_start();
					$this->session->set('authorize_payment_err', [
						'ach' => $paytraceResult['status_message'],
						'type' => "ach_paym"
					]);
					if($_POST['affiliate_id'] > 0)
					{
						return redirect()->to('admin/cart_checkout_product/'.$_POST['affiliate_id']);
						} else {
						return redirect()->to('admin/cart_checkout_product');
					}
				}
			} else {
				$transaction_pro_id = 1593764208;
				$order_payment_type = $_POST['payment_method'];
				$current_order_status = "PENDING";
			}
			
			$fuel_charges = $_POST['total_fuel_charges_for_order'];
			$updated_sales_tax = $this->request->getPost('updated_sales_tax');
			if($updated_sales_tax){
				$sales_tax_percentage = $updated_sales_tax;
			} else {
				$sales_tax_percentage = 0;
			}
			
			if(isset($_POST['is_shipping_quote']) && $_POST['is_shipping_quote'] == 1) { 
				$ship_cost = $_POST['order_shipping_cost'];
				$shipping_amount = $_POST['order_shipping_cost'];
			} else if(isset($_POST['is_shipping_quote']) && $_POST['is_shipping_quote'] == 2) {
				$ship_cost = $_POST['order_shipping_cost'];
				$shipping_amount = $_POST['order_shipping_cost'];					
			} else {
				$ship_cost = $_POST['self_ship'];
				$shipping_amount = 0;					
			}
			if(isset($_POST['ach_charges_order'])){
				$ach_order_charges = $_POST['ach_charges_order'];
				} else {
				$ach_order_charges = 0;
			}
			if(isset($_POST['debit_card_charges'])){
				$debit_card_charges = $_POST['debit_card_charges'];
				} else {
				$debit_card_charges = 0;
			} 
			
			$amount = $_POST['all_cart_total'][0] + $_POST['assembly_charges_for_shopping'] + $fuel_charges + $shipping_amount;
			$sales_tax =  ($_POST['all_cart_total'][0] * $sales_tax_percentage) / 100;
			//$sales_tax = number_format((float)$sales_tax, 2, '.', '');
			$order_amount = $sales_tax + $amount + $_POST['credit_card_charges_for_shopping'] + $ach_order_charges +$debit_card_charges; 
			
			$fuelChargesPrecentage = getPaymentCharges('fuel_charges_value');
			$creditCardChargesPrecentage = getPaymentCharges('credit_card_charges');
			
			$data = array(
			'user_id' => $this->session->get('logged_in')['userid'],
			'bill_to_name' =>  json_encode(array($_POST['bill_to_name'])),
			'bill_to_address' =>json_encode(array($_POST['bill_to_address'])),
			'bill_to_email' => json_encode(array($_POST['bill_to_email'])),
			'bill_to_phone' => json_encode(array($_POST['bill_to_phone'])),
			'bill_to_city' =>  json_encode(array($this->request->getPost('bill_to_city'))),
			'bill_to_country' =>json_encode(array($this->request->getPost('bill_to_country'))),
			'bill_to_county' => json_encode(array($this->request->getPost('bill_to_county'))),
			'bill_to_zipcode' => json_encode(array($this->request->getPost('bill_to_zip'))),
			'bill_to_state' => json_encode(array($this->request->getPost('bill_to_state'))),
			'ship_to_city' => json_encode(array($this->request->getPost('ship_city'))),
			'ship_to_state' => json_encode(array($this->request->getPost('ship_state'))),
			'ship_to_county' => json_encode(array($this->request->getPost('ship_county'))),
			'ship_to_zipcode' => json_encode(array($this->request->getPost('ship_zip'))),
			'ship_to_country' => json_encode(array($this->request->getPost('ship_country'))),
			'ship_to_name' => json_encode(array($_POST['ship_to_name'])),
			'ship_to_address' => json_encode(array($_POST['ship_to_address'])),
			'ship_to_email' => json_encode(array($_POST['ship_to_email'])),
			'ship_to_phone' => json_encode(array($_POST['ship_to_phone'])),
			'purchase_order_name' => json_encode($_POST['purchase_order_name']),
			'invoice_number' => json_encode($_POST['invoice_number']),
			'product_img_src' => json_encode($_POST['product_img_src']),
			'product_img_name' => json_encode($_POST['product_img_name']),
			'inventory_val' => json_encode($_POST['inventory_val']),
			'product_description_val' => json_encode($_POST['product_description_val']),
			'cart_product_weight' => json_encode($_POST['cart_product_weight']),
			'all_cart_total' => json_encode($_POST['all_cart_total']),
			'job_name' => json_encode($_POST['job_name']),
			'order_comment' => json_encode($_POST['order_comment']),
			'order_amount' =>  $order_amount,
			'amount' =>  $amount,
			'shipping_cost' =>  $ship_cost,
			'tax' =>  $sales_tax,
			'room_data' => $_POST['room_data'],
			'checkout_fname' => $_POST['checkout_fname'],
			'checkout_lname' => $_POST['checkout_lname'],
			'checkout_address' => $_POST['checkout_address'],
			'checkout_city' => $_POST['checkout_city'],
			'checkout_state' => $_POST['checkout_state'],
			'checkout_zipcode' => $_POST['checkout_zipcode'],
			'transaction_pro_id' => $transaction_pro_id,
			'order_payment_type' => $order_payment_type,
			'sales_tax' => $sales_tax_percentage,
			'fuel_charges' => $fuel_charges,
			'fuel_charges_pertcentage' => $fuelChargesPrecentage,
			'paytrace_response' => json_encode($paytraceResult),
			'status' => $current_order_status,
			'mfg_comm' => $commissionData['mgfCommission'],
			'rep_comm' => $commissionData['repCommission'],
			'aff_comm' => $commissionData['affCommission'],
			'sub_aff_commission' => $commissionData['sub_aff_commission'],
			'rep_id' => $_POST['representative_id'],
			'parent_id' => $_POST['parent_id'],
			'assemble_cabinetry_charged' => $_POST['assembly_charges_for_shopping'],
			'credit_card_charges' => $_POST['credit_card_charges_for_shopping'],
			'credit_card_charges_pertcentage' => $creditCardChargesPrecentage,
			'is_shipping_quote' => isset($_POST['is_shipping_quote']) ? $_POST['is_shipping_quote'] : "",
			'ach_charges' => $ach_order_charges,
			'debit_card_charges' => $debit_card_charges,
			'shipping_charges_arr' => isset($_POST['shipping_charges_arr']) ? $_POST['shipping_charges_arr'] : "",
			);
			
			$address = array(
			'bill_to_city' =>  $this->request->getPost('bill_to_city'),
			'bill_to_address' =>$this->request->getPost('bill_to_address'),
			'bill_to_county' => $this->request->getPost('bill_to_county'),
			'bill_to_zip' => $this->request->getPost('bill_to_zip'),
			'ship_to_city' => $this->request->getPost('ship_city'),
			'ship_to_address' => $this->request->getPost('ship_to_address'),
			'ship_to_county' => $this->request->getPost('ship_county'),
			'ship_to_zip' => $this->request->getPost('ship_zip'),
			);
			
			/*Order for Affiliate by representatives*/
			if($_POST['affiliate_id'] > 0)
			{
 				$data['affiliate_id'] = $this->session->get('logged_in')['userid'];
 				$data['user_id'] = $_POST['affiliate_id'];			
			}
			//echo "<pre>";print_r($data);die;
  			$result = $this->Admin_Model->insert_cart_data($data);
			//print_r($this->db->last_query());die;
			$response = $result['result'];
			$lastID = $result['last_id'];
			//echo "sddsde". $lastID;die;
			$last_order_data = $this->Admin_Model->get_all_order_data($lastID);
			
			if($response == '1')
			{
				// Email for user
				ob_start();
				$this->createToken();
				$this->Quickbook_Model->invoice_create($data,$finalSku,$finalPrice,$lastID,$ship_cost,$address);
				ob_end_clean();
				$selectData['fields'] ='email_content,email_subject,email_from';
				$selectData['table'] ='manage_emails_content';
				$selectData['where'] = array('email_slug' => 'order_email_to_user');
				$selectData['format'] = 'row';
				$user_content = $this->Common_Model->SelectData($selectData);
				
				$selectData1['fields'] ='email_content,email_subject,email_from';
				$selectData1['table'] ='manage_emails_content';
				$selectData1['where'] = array('email_slug' => 'order_email_to_admin');
				$selectData1['format'] = 'row';
				$admin_content = $this->Common_Model->SelectData($selectData1);
				
				$selectData2['fields'] ='email_content,email_subject,email_from';
				$selectData2['table'] ='manage_emails_content';
				$selectData2['where'] = array('email_slug' => 'order_email_to_warehouse');
				$selectData2['format'] = 'row';
				$warehouse_content = $this->Common_Model->SelectData($selectData2);
				
				$selectData3['fields'] ='email_content,email_subject,email_from';
				$selectData3['table'] ='manage_emails_content';
				$selectData3['where'] = array('email_slug' => 'order_email_to_rep');
				$selectData3['format'] = 'row';
				$representative_content = $this->Common_Model->SelectData($selectData3);
				
				
				$username = json_encode($this->request->getPost('bill_to_name'));
				$to_email = json_encode($this->request->getPost('bill_to_email'));
				
				$replaceString = array('"',']','[');
				$username = str_replace($replaceString,'', $username);
				$username = ucwords($username);
				$to_email = str_replace($replaceString,'', $to_email);
				
				$user_sub = str_replace('{INVOICE}',$lastID,$user_content['email_subject']);
				$data['full_order_data'] = $last_order_data;
				$content = view('admin/teamcabinets/email_template/invoice_email.php',$data);
				
				$user_unformat_content = str_replace('{USERNAME}',$username,$user_content['email_content']);
				$user_format_content = str_replace('{INVOICE}',$lastID,$user_unformat_content);
				$user_formatted_content = str_replace('{CONTENT}',$content,$user_format_content);
				$user_msg = $user_formatted_content;
				
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $user_msg,
				);
				$email_header = array(
				'to_email'  => getFirstEmail($to_email),
				'subject'   => $user_sub
				);
				$email_from_user = getEmailsDetail($user_content['email_from']);
				$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
				$result = $this->send_email->process_email($email_data, $email_header,$email_from_user);
				
				//Email For Admin
				$to_email = ADMIN_EMAIL;
				$data['full_order_data'] = $last_order_data;
				$user_sub = str_replace('{INVOICE}',$lastID,$admin_content['email_subject']);
				$admin_unformat_content = str_replace('{USERNAME}',$username,$admin_content['email_content']);
				$admin_format_content = str_replace('{INVOICE}',$lastID,$admin_unformat_content);
				$admin_formatted_content = str_replace('{CONTENT}',$content,$admin_format_content);
				$admin_msg = $admin_formatted_content;
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $admin_msg,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $user_sub
				);
				$email_from_admin = getEmailsDetail($admin_content['email_from']);
				$email_from_admin['smtp_pass'] = base64_decode($email_from_admin['smtp_pass']);
				$result = $this->send_email->process_email($email_data, $email_header,$email_from_admin);
				
				//Email For Representative
				$rep_details = getUserDetail($data['rep_id']);
				$orderd_rep_email = $rep_details[0]->email;
				$orderd_rep_name = $rep_details[0]->username;
				if ($this->session->get('logged_in')['role'] != 'representatives') {
					$to_email = $orderd_rep_email;
					$data['full_order_data'] = $last_order_data;
					$user_sub = $representative_content['email_subject'];
					$rep_unformat_content = str_replace('{USERNAME}',$username,$representative_content['email_content']);
					$rep_format_content = str_replace('{REPRESENTATIVE}',$orderd_rep_name,$rep_unformat_content);
					$rep_formatted_content = str_replace('{CONTENT}',$content,$rep_format_content);
					$rep_msg = $rep_formatted_content;
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($username),
					'BODY_MESSAGE' => $rep_msg,
					);
					$email_header = array(
					'to_email'  => $to_email,
					'subject'   => $user_sub
					);
					$email_from_rep = getEmailsDetail($representative_content['email_from']);
					$email_from_rep['smtp_pass'] = base64_decode($email_from_rep['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header,$email_from_rep);
				}
				//  An third Email content 
				/*		    		$to_email = SALE_EMAIL;
 		    		$user_sub = "New Order Placed.";
					$admin_msg1 .= 'Hello Admin<br><br>';			
					$admin_msg1 .= $username.' has placed an order with Team Cabinet. Please check in the order list.';
					
					
					$email_data = array(
		            'USER_DISPLAY_NAME' => ucwords($username),
		            'BODY_MESSAGE' => $admin_msg1,
		            );
					
					
			        $email_header = array(
					'to_email'  => $to_email,
					'subject'   => $user_sub
			        );
					$this->load->library('send_email');
				$result = $this->send_email->process_email($email_data, $email_header);*/
				
				
				$data['full_order_data'] = $last_order_data;
				$mail_body = view('admin/teamcabinets/email_template/pick_list_email.php',$data);
				$warehouse_unformatted_content = str_replace('{INVOICE}',$lastID,$warehouse_content['email_content']);
				$warehouse_formatted_content = str_replace('{CONTENT}',$mail_body,$warehouse_unformatted_content);
				$to_email = SALE_EMAIL;
				$user_sub = str_replace('{INVOICE}',$lastID,$warehouse_content['email_subject']);
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $warehouse_formatted_content,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $user_sub
				);
				$email_from_ware = getEmailsDetail($warehouse_content['email_from']);
				$email_from_ware['smtp_pass'] = base64_decode($email_from_ware['smtp_pass']);
				$result = $this->send_email->process_email($email_data, $email_header,$email_from_ware);
				
				// End of 3rd email content
				
				if ($this->session->has('cart_data') && !empty($this->session->get('cart_data')['shipping_quote_id'])) {
					if($_SESSION['cart_data']['is_shipping_quote'] == 1){
						$field = "is_quote_purchased";
						$table = "my_shipping_quotes";
						} else {
						$field = "is_purchased";
						$table = "is_stock_check";
					}
					$data12['val'] = array($field => 1, 'orders_id' => $lastID);
					$data12['cond'] = array('id' => $_SESSION['cart_data']['shipping_quote_id']);
					$data12['table'] = $table;
					$result = $this->Common_Model->updateData($data12);
				}
				
		      	$this->session->setTempdata('order_msg','Your order placed successfully.',5);
				$this->Admin_Model->complete_quote_data_order($_SESSION['quote_data_id'],$lastID);
				//$this->Admin_Model->delete_quote_data($_SESSION['quote_data_id']);
				$this->db->table('cart_data')->delete(['user_id' => session()->get('logged_in')['userid']]);
				$this->session->remove('quote_data_id');
				$this->session->remove('cart_data');
				//redirect('admin/teamcabinets_dashboard');
				return redirect()->to('admin/thankyou_page/'.$lastID);
			}
			
		}
		public function view_full_order_details()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_all_order_data_front_user($id);
				if(!empty($result)){
					$data['order_data'] = $result;
					echo view('admin/teamcabinets/include/header.php');
					echo view('admin/teamcabinets/include/sidebar.php');
					echo view('admin/teamcabinets/view_all_order_data.php',$data);
					echo view('admin/teamcabinets/include/footer.php');
					} else {
					return redirect()->to('admin/list_orders');
				}
				}else{
				return redirect()->to('admin');
			}	
		}
		public function view_full_quote_details()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_all_quote_data_front_user($id);
				if(!empty($result)){
					$data['quote_data'] = $result;
					echo view('admin/teamcabinets/include/header.php');
					echo view('admin/teamcabinets/include/sidebar.php');
					echo view('admin/teamcabinets/view_all_quote_data.php',$data);
					echo view('admin/teamcabinets/include/footer.php');
					} else {
					return redirect()->to('admin/list_quotes');
				}
				}else{
				return redirect()->to('admin');
			}	
		}
		
		/* Delete full quote 15-07-2020*/
		public function delete_full_quote()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$data['id'] = $id;
				$data['table'] = "my_quote";
				$result = $this->Common_Model->deleteData($data);
				if($result == 1){
					$this->session->setTempdata('quote_delete_msg','Your quote has been deleted successfully.',5);
					} else {
					$this->session->setTempdata('quote_delete_msg','Please try again.',5);
				}
				return redirect()->to('admin/list_quotes');
			}
			else
			{
				return redirect()->to('admin');
			}	
		}
		
		/* Delete full quote 15-07-2020*/
		
		public function print_page($id)
		{
			$user_id = $this->session->get('logged_in')['userid'];
			$selectUserData['fields'] ='image';
			$selectUserData['table'] ='user_register';
			$selectUserData['where'] = array('id' => $user_id);
			$selectUserData['format'] = 'row';
			$imageData = $this->Common_Model->SelectData($selectUserData);
			$data['image'] = $imageData['image'];
			$last_quote_data = $this->Admin_Model->get_last_quote_data($id);
			$data['last_quote_data'] = $last_quote_data;
			//echo view('admin/teamcabinets/include/header.php');
			//echo view('admin/teamcabinets/include/sidebar.php');
			echo view('admin/teamcabinets/print_order_data.php',$data);
			//echo view('admin/teamcabinets/include/footer.php');
		}
		public function admin_order_print($id)
		{ 
			$last_order_data = $this->Admin_Model->get_admin_print_order_data($id);
			//print_r($last_order_data);die;
			$data['last_quote_data'] = $last_order_data;
			echo view('admin/print_order_data.php',$data);
		}	
		public function list_claims()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$parentID = $this->session->get('logged_in')['parent_id'];
				$repName = "No Representative";
				if($parentID > 0)
				{
					$parentDetails = $this->Admin_Model->edit_select_user($parentID);
					$repName = $parentDetails[0]->username;
				}
				$data['repName'] = $repName;
				
				$user_claims_data = $this->Admin_Model->get_user_claims($user_id);
				$data['claims_data'] = $user_claims_data;
				
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_claims.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function list_downloads()
		{
			if ($this->session->get('logged_in'))
			{
				$type = $this->session->get('logged_in')['userid'];
				$result = $this->Admin_Model->get_upload_document1($type);
				$data['get_upload_file'] = $result;
				
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_downloads.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function list_uploads()
		{
			if ($this->session->get('logged_in'))
			{
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_uploads.php');
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function add_uploads()
		{
			if ($this->session->get('logged_in'))
			{
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/add_uploads.php');
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function upload_file_insert()
		{
			$rules = [
				'custom_file_description' => [
					'label' => 'Description',
					'rules' => 'required'
				]
			];
			if (empty($_FILES['custom_file_upload']['name']))
			{
				$rules['custom_file_upload'] = [
					'label' => 'File input',
					'rules' => 'required'
				];
			}
			
			if (!$this->validate($rules)) {
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
				foreach ($_FILES as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
                exit;
			} 
			else
			{
				$file = $this->request->getFile('custom_file_upload');
				$upload_path = 'assets/user_uploads';
				$allowed_extensions = ['jpg', 'jpeg', 'png', 'doc', 'docx', 'pdf'];
				if ($file->isValid() && !$file->hasMoved()) {
					$fileExtension = $file->getClientExtension();
					if (in_array(strtolower($fileExtension), $allowed_extensions)) {
						$fileName = $file->getName();
						if (file_exists($upload_path . '/' . $fileName)) {
							$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
						}

						if ($file->move($upload_path, $fileName)) {
							$image = $fileName;
						} else {
							$errors['custom_file_upload'] = "Failed to upload the file.";
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}
					} else {
						$errors['custom_file_upload'] = "Only .JPG, .JPEG, .PNG, .DOC, .DOCX, and .PDF files are allowed.";
						$response = ['status' => false, 'errors' => $errors];
						echo json_encode($response);
						exit;
					}
				}
				$user_id = $this->session->get('logged_in')['userid'];
				$data = [
                    'image' => $image,
                    'description' => $this->request->getPost('custom_file_description')
                ];
				$this->Admin_Model->insert_upload_document($data,$user_id);
				$response = 'success';
	            echo json_encode($response);
	            exit;
			}	
		}
		public function list_upload_file()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$result = $this->Admin_Model->get_user_upload_file($user_id);
				$data['upload_file'] = $result;
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_uploads.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function update_upload_file()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_select_file_data($id);
				$data['user_select_data'] = $result;
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/update_select_file.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}	
		}
		public function upload_file_edit()
		{
			$rules = [
				'custom_file_description' => [
					'label' => 'Description',
					'rules' => 'required'
				]
			];

			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			} else {
				$image = '';
				$old_image = $this->request->getPost('edit_select_file');
				$upload_path = 'assets/user_uploads';
				if (!empty($_FILES['update_custom_file_upload']['name'])) {
					$file = $this->request->getFile('update_custom_file_upload');
					$allowed_extensions = ['jpg', 'jpeg', 'png', 'doc', 'docx', 'pdf'];
					if ($file->isValid() && !$file->hasMoved()) {
						$fileExtension = $file->getClientExtension();
						if (in_array(strtolower($fileExtension), $allowed_extensions)) {
							$fileName = $file->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
							}
							if (!empty($old_image) && file_exists($upload_path . '/' . $old_image)) {
								unlink($upload_path . '/' . $old_image);
							}
							if ($file->move($upload_path, $fileName)) {
								$image = $fileName;
							} else {
								$errors['update_custom_file_upload'] = "Failed to upload the file.";
								$response = ['status' => false, 'errors' => $errors];
								echo json_encode($response);
								exit;
							}
						} else {
							$errors['update_custom_file_upload'] = "Only .JPG, .JPEG, .PNG, .DOC, .DOCX, and .PDF files are allowed.";
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}
					}
				} else {
				
					$image = $old_image;
				}

				$description = $this->request->getPost('custom_file_description');
				$user_id = $this->request->getPost('edit_id');
				$data = [
					'image_metadata' => $image,
					'description' => $description
				];
				$this->Admin_Model->update_upload_document($data, $user_id);
				$response = 'success';
	            echo json_encode($response);
	            exit;
			}
		}

		public function delete_upload_file()
		{
			$id = $this->request->getUri()->getSegment(3);
			$result = $this->Admin_Model->delete_select_file_data($id);
			return redirect()->to('admin/list_upload_file');
		}
		/*public function list_user_download_file()
			{
			if (isset($this->session->userdata['logged_in']))
			{
			echo view('admin/include/header');
			echo view('admin/list_download_user');
			echo view('admin/include/footer');
			}else{
			redirect('admin');
			}
		}*/
		public function list_user_download_file()
		{
			$data['title'] ="User Uploads";
			
			if ($this->session->get('logged_in'))
			{
				/*			$result1 = $this->Admin_Model->get_user_select_file1();
				$data['list_select_user_file'] = $result1;*/             //Previous Code
				
				$orderData['table'] = "user_uploads as up"; 
				$orderData['join'] = array('user_register as u' => 'up.user_id = u.id');
				$orderData['fields'] = "up.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,u.user_type,u.email,up.created_at,up.file_name,up.description";
				$data['list_select_user_file'] = $this->Common_Model->SelectData($orderData);     // Last Five Order
				echo view('admin/include/header',$data);
				echo view('admin/list_download_user',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}
		public function get_select_user_download_file()
		{
			if ($this->session->get('logged_in'))
			{
				$data = array(
				'user_type' => $this->request->getPost('user_type')
				);
				$result = $this->Admin_Model->get_type_user_data($data);
				$select_user_id = $result['0']->id;
				$result1 = $this->Admin_Model->get_user_select_file($select_user_id);
				$data['list_select_user_file'] = $result1;
				echo view('admin/include/header');
				echo view('admin/list_download_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function payment_getway_save()
		{
			$data['title'] ="Payment Gateway";
			
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header',$data);
				echo view('admin/add_payment_details');
				echo view('admin/include/footer');	
				}else{
				return redirect()->to('admin');
			}
		}
		public function payment_gatway_info_insert()
		{
			$data = array(
			'api_url' => $_POST['payment_gatway_api'],
			'api_login_id' => $_POST['payment_gatway_login_id'],
			'api_transaction_key' => $_POST['payment_gatway_transaction_key'],
			);
			$this->Admin_Model->insert_payment_gatway_info($data);
			$this->session->setTempdata('payment_msg','Your payment gateway information is added successfully.',5);
			return redirect()->to('admin/payment_getway_list');
		}
		public function payment_getway_list()
		{
			$data['title'] ="Payment Gateway";
			
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_payment_details();
				$data['payment_details'] = $result;
				echo view('admin/include/header',$data);
				echo view('admin/list_payment_details',$data);
				echo view('admin/include/footer');	
				}else{
				return redirect()->to('admin');
			}
		}
		public function edit_payment_details()
		{
			$data['title'] ="Payment Gateway";
			
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_select_payment_details($id);
				$data['edit_payment_details'] = $result;
				echo view('admin/include/header',$data);
				echo view('admin/update_payment_details',$data);
				echo view('admin/include/footer');	
				}else{
				return redirect()->to('admin');
			}	
		}
		public function payment_gatway_info_update()
		{
			$data = array(
			'api_url' => $_POST['update_payment_gatway_api'],
			'api_login_id' => $_POST['update_payment_gatway_login_id'],
			'api_transaction_key' => $_POST['update_payment_gatway_transaction_key'],
			'edit_id' => $_POST['edit_id']
			);
			$this->Admin_Model->update_payment_gatway_info($data);
			$this->session->setTempdata('payment_msg','Your payment gateway information is updated successfully.',5);
			return redirect()->to('admin/payment_getway_list');
		}
		public function delete_payment_details()
		{
			$id = $this->request->getUri()->getSegment(3);
			$result = $this->Admin_Model->delete_select_payment_details($id);
			$this->session->setTempdata('payment_msg','Your payment gateway information is deleted successfully.',5);
			return redirect()->to('admin/payment_getway_list');
		}
		/*public function order_list()
			{
			if (isset($this->session->userdata['logged_in']))
			{
			$result = $this->Admin_Model->get_type_wise_user1();
			$data['all_user_data'] = $result;
			echo view('admin/include/header');
			echo view('admin/list_order_user',$data);
			echo view('admin/include/footer');
			}else{
			redirect('admin');
			}
		}*/
		public function order_list()
		{
			$data['title'] ="Orders";
			
			if ($this->session->get('logged_in'))
			{
				/*			$result2 = $this->Admin_Model->get_all_orders_list1();
				$data['select_orders_list'] = $result2;*/     //Previous Code 
				
				
				$orderData['table'] = "my_orders as o"; 
				$orderData['order_by'] = "o.id"; 
				$orderData['order_type'] = "DESC"; 
				//$orderData['limit'] = "5"; 
				$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
				/*$orderData['fields'] = "o.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,u.user_type,u.email,o.sub_aff_commission,o.created_at,o.cart_product_weight,o.order_amount,o.status,o.transaction_pro_id,o.mfg_comm,o.rep_comm,o.aff_comm";*/
				$orderData['fields'] = "o.user_id,o.affiliate_id,o.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,u.user_type,u.email,o.sub_aff_commission,o.created_at,o.cart_product_weight,o.order_amount,o.status,o.transaction_pro_id,o.mfg_comm,o.rep_comm,o.aff_comm,o.is_viewed";	
				$orderData['where'] = array('o.state' => 1);
				$data['select_orders_list'] = $this->Common_Model->SelectData($orderData);     // Last Five Order
				
				
				echo view('admin/include/header',$data);
				echo view('admin/list_order_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function order_delete($id = NULL){
		    $data['val'] = array('state' => 0);
 			$data['cond'] = array('id' => $id);
		 	$data['table'] = "my_orders"; 
 			$result = $this->Common_Model->updateData($data);
 			if($result == 1){
 				$this->session->setTempdata('order_delete_msg','Your order deleted successfully.',5);
 				return redirect()->to('admin/order_list');
				} else {
 				$this->session->setTempdata('order_delete_msg','',5);
			}
			
		}
		
		public function get_select_user_order()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $_POST['user_name'];
				$result2 = $this->Admin_Model->get_all_orders_list($user_id);
				if(!empty($result2)){
					$data['select_orders_list'] = $result2;
					echo view('admin/include/header');
					echo view('admin/list_order_user',$data);
					echo view('admin/include/footer');
				}else{ return redirect()->to('admin/order_list'); }
				}else{
				return redirect()->to('admin');
			}
		}
		public function main_admin_view_full_order_details()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('orders',$id);
				$result = $this->Admin_Model->get_all_order_data($id);
				$data['url_back'] = "order_list";
				$data['order_data'] = $result;
				echo view('admin/include/header.php');
				echo view('admin/view_full_order_data.php',$data);
				echo view('admin/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function site_config()
		{
			$data['title'] ="Shipping Charges";
			
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_all_site_config_data();
				
				$data['fields_data'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/update_config.php',$data);
				echo view('admin/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function update_site_config()
		{
			if ($this->session->get('logged_in'))
			{
				$formData = $_POST;
				$this->form_validation->set_rules('sales_tax_percentage', 'Shipping Charges', 'required|is_numeric');
				
                if ($this->form_validation->run() == false) 
                {
                	$data['title'] ="Shipping Charges";
                	$result = $this->Admin_Model->get_all_site_config_data();
					$data['fields_data'] = $result;
					echo view('admin/include/header.php',$data);
					echo view('admin/update_config.php',$data);
					echo view('admin/include/footer.php');
					} else {	
					if(is_array($formData) && count($formData) > 0)
					{
						foreach($formData as $optionKey => $optionValue)
						{
							$this->Admin_Model->get_update_site_config_by_value($optionKey, $optionValue);
						}
					}
					$this->session->setTempdata('site_config','Shipping Charges updated successfully.',5);
					return redirect()->to('admin/site_config');
				}
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function edit_profile()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				
				$user_data = $this->Admin_Model->edit_select_user($user_id);
				
				$data['user_data'] = $user_data;
				
				$selectCountiesData['fields'] ='counties';
				$selectCountiesData['table'] ='sales_tax_counties';
				$countiesData = $this->Common_Model->SelectData($selectCountiesData);
				$data['counties'] = $countiesData;
				
				$selectStatesData['fields'] ='state';
				$selectStatesData['table'] ='team_states';
				$statesData = $this->Common_Model->SelectData($selectStatesData);
				$data['states'] = $statesData;
				
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/edit_profile.php', $data);
				echo view('admin/teamcabinets/include/footer.php');
				
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function update_edit_profile()
		{
			$rules = [
				'update_fname' => [
					'label' => 'First Name',
					'rules' => 'required'
				],
				'update_lname' => [
					'label' => 'Last Name',
					'rules' => 'required'
				],
				'update_address' => [
					'label' => 'Address',
					'rules' => 'required'
				],
				'update_city' => [
					'label' => 'City',
					'rules' => 'required'
				],
				'update_county' => [
					'label' => 'County',
					'rules' => 'required'
				],
				'update_country' => [
					'label' => 'Country',
					'rules' => 'required'
				],
				'update_state' => [
					'label' => 'State',
					'rules' => 'required'
				],
				'update_zip' => [
					'label' => 'Zip',
					'rules' => 'required|min_length[5]|max_length[6]|numeric'
				],
				'update_cell_phone' => [
					'label' => 'Cell Phone',
					'rules' => 'required|numeric'
				],				
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				
				echo json_encode($response);
				exit;
				} else {
				
				if ($this->session->get('logged_in'))
				{
					//$dataToUpdate = array();
					$user_id = $this->session->get('logged_in')['userid'];
					$picture = 'no_image.jpg';
					$updated_image = 'no_image.jpg';
					if(!empty($_FILES['user_logo']['name'])){
						$file = $this->request->getFile('user_logo');
						$upload_path = 'assets/user_img/';
						$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];	
						if ($file->isValid() && !$file->hasMoved()) {
							if (in_array($file->getClientMimeType(), $allowed_types)) {
										$fileName = $file->getName();
								if (file_exists($upload_path . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
								}
								if ($file->move($upload_path, $fileName)) {
									$updated_image = $fileName; 
								}
							}
						} else {
							$errors['user_logo'] = "Only .JPG,.JPEG and .PNG files are allowed.";
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}	
					}
					
					$data = array(
					'image' => $updated_image,
					'username' => $this->request->getPost('update_username'),
					'first_name' => $this->request->getPost('update_fname'),
					'last_name' => $this->request->getPost('update_lname'),
					'address' => $this->request->getPost('update_address'),
					'city' => $this->request->getPost('update_city'),
					'state' => $this->request->getPost('update_state'),
					'zipcode' => $this->request->getPost('update_zip'),
					'cell_phone' => $this->request->getPost('update_cell_phone'),
					'county' => $this->request->getPost('update_county'),
					'country' => $this->request->getPost('update_country'),
					'email' => $this->request->getPost('update_email')
					);
					
					if($updated_image =="no_image.jpg"){
						unset($data['image']);
					}
					
					$data_2 = array(
					'update_user_id' =>$user_id,
					'update_fname' => $this->request->getPost('update_fname'),
					'update_lname' => $this->request->getPost('update_lname'),
					'update_address' => $this->request->getPost('update_address'),
					'update_city' => $this->request->getPost('update_city'),
					'update_zip' => $this->request->getPost('update_zip'),
					'update_cell_phone' => $this->request->getPost('update_cell_phone'),
					'update_email' => $this->request->getPost('update_email')
					);
					
					$selectData['fields'] ='quickbook_ref_id';
					$selectData['table'] ='user_register';
					$selectData['where'] = array('id' => $user_id);
					$selectData['format'] = 'row';
					$quick_book_id = $this->Common_Model->SelectData($selectData);
					$quick_id = $quick_book_id['quickbook_ref_id'];
					$this->Admin_Model->update_user_profile($user_id, $data);
					$this->createToken();
					$this->Quickbook_Model->customerUpdate($quick_id,$data_2);
					
					//if($result){
					
					$response ="success";
					// }
				}
				echo json_encode($response);
			}
			
		}
		
		public function warehouse_pick_list()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_all_order_data($id);
				$data['full_order_data'] = $result;
				echo view('admin/include/header.php');
				echo view('admin/list_warehouse_pick.php',$data);
				echo view('admin/include/footer.php');
			}else{
				return redirect()->to('admin');
			}
		}
		
		public function warehouse_pick_list_print()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				if ($this->request->getMethod() === 'post') {
					$result = $this->Admin_Model->get_all_order_data($id);
					$result_new=$this->Admin_Model->update_order($id,$result);
				}
				$result = $this->Admin_Model->get_all_order_data($id);
				$data['full_order_data'] = $result;
				echo view('admin/list_warehouse_pick_print.php',$data);
			}else{
				return redirect()->to('admin');
			}
		}
		
		public function importCabinetImages()
		{
			$haveImages = array();
			
			$result = $this->Admin_Model->get_all_cabinet_product();
			
			if(is_array($result) && count($result) > 0)
			{
				foreach($result as $resultInfo)
				{
					$cabinetSKU = $resultInfo->sku;
					
					$imageName = $cabinetSKU.'.PNG';
					
					$photoPath = 'assets/admin/cabinet_img_org/'.$imageName;
					
					if(file_exists($photoPath))
					{
						$haveImages[] = $resultInfo;
						
						//echo $resultInfo->id .'--'.$imageName;
						//echo '<br /><br />';
						
						$this->Admin_Model->update_cabinets_image($resultInfo->id, $imageName);
					}
				}
			}
			
			echo '<pre>';
			echo 'Found Images: ' . count($haveImages);
			exit;
		}
		public function registor_process()
		{
			$username = $_POST['username'];
			$firstname = $_POST['firstname'];
			$lastname = $_POST['lastname'];
			$useremail = $_POST['useremail'];
			$userpwd = $_POST['userpwd'];
			$usertype = $_POST['usertype'];
			date_default_timezone_set("America/New_York");
			$now = date('Y-m-d H:i:s');
			
			$result = $this->Admin_Model->get_type_wise_point_factor($usertype);
			
			$data = array(
			'user_type'=>$usertype,
			'username'=>$username,
			'first_name'=>$firstname,
			'last_name'=>$lastname,
			'email'=>$useremail,
			'password'=>$userpwd,
			'point_factor' => $result['0']->id,
			'status'=>'not_approval',
			'create_at_date'=>$now	
			);
			
			$builder = $this->db->table('user_register');
			$builder->insert($data);
			$last_id = $this->db->insertID();
			
			$data = array(
			'user_id'=>$last_id,
			'user_name'=>$username,
			'pwd'=>$userpwd,
			'role'=>$usertype	
			);
			$builder = $this->db->table('admin_login');
			$builder->insert($data);
			
			$this->email->setFrom('management_portal.com', 'management_portal');
			$this->email->setTo($useremail);
			$this->email->setSubject('Thank you for your inquiry');
			$this->email->setMessage('Thank you for your inquiry.  Please be patient as we are reviewing your credentials.  If we have any questions, you will receive an email or a telephone call from our staff.  Thank you for choosing TEAM CABINET '.$usertype.'');
			
			$this->email->send();
			
			echo "done"; exit;
		}
		/*public function get_point_factor()
			{
			$type = $_POST['select_val']; 
			$result = $this->Admin_Model->get_type_wise_point_factor($type);
			print_r($result); exit;
		}*/	
		public function approve_user_status()
		{
			$id = $this->request->getUri()->getSegment(3);
			$result = $this->Admin_Model->get_user_info_by_id($id);
			
			$data = array(
			'status' => "approval",
			'update_id' => $id
			);
			$this->Admin_Model->update_user_status($data);
			
			/*$this->load->library('email');
				$this->email->from('management_portal.com', 'management_portal');
				$this->email->to($result['0']->email);
				$this->email->subject('approved mail');
				$this->email->message('your account has been approved. Your username is '.$result['0']->username.' and Password is '.$result['0']->password.'');
				
			$this->email->send();*/
			
			return redirect()->to('admin/dashboard');
		}
		public function insert_claims_order()
		{ 
			$select_product = $_POST['get_select_checkbox_val'];
			$product_arr = array();
			$a=0;
			foreach($select_product as $select_product1)
			{
				$val = json_decode($select_product1);
				$dataInfo = array();
				$file = $this->request->getFiles();
				$cpt = count($file['claims_order_image_' . $val->sku]);
				for ($i = 0; $i < $cpt; $i++) {
					$upload_path = 'assets/claims_img/';
					$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];
					$uploadedFile = $file['claims_order_image_' . $val->sku][$i];
					if ($uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
						if (in_array($uploadedFile->getClientMimeType(), $allowed_types)) {
							$fileName = time() . '_' . $uploadedFile->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $uploadedFile->getClientExtension();
							}

							if ($uploadedFile->move($upload_path, $fileName)) {
								$dataInfo[] = $fileName;
							}
						}
					}
				}
				$img_name_arr = array();
				foreach($dataInfo as $dataInfo1)
				{
					$img_name_arr[] = 	$dataInfo1;
				}
				$impload_img = implode(',',$img_name_arr);
				
				$product_arr[$a]['room'] = $val->room;
				$product_arr[$a]['sku'] = $val->sku;
				$product_arr[$a]['weight'] = $val->weight;
				$product_arr[$a]['cost'] = $val->cost;
				$product_arr[$a]['cabinets_id'] = $val->cabinets_id;
				$product_arr[$a]['image'] = $impload_img;
				$product_arr[$a]['product_name'] = $val->product_name;
				$product_arr[$a]['product_color'] = $val->product_color;
				$product_arr[$a]['product_description'] = $val->product_description;
				$product_arr[$a]['checkbox_val1'] = $val->checkbox_val1;
				$product_arr[$a]['checkbox_val2'] = $val->checkbox_val2;
			$a++; }
			
			$claimsdata = array(
			'claims_product_val' => $product_arr,
			'claims_order_message' => $this->request->getPost('claims_order_message'),
			/*'claims_order_image' => json_encode($img_name_arr),*/
			'claims_order_id' => $this->request->getPost('claims_order_id'),
			'claims_order_user_id' => $this->request->getPost('claims_order_user_id')
			);
			/*print_r($product_arr);
			die;*/
			$result = $this->Admin_Model->insert_claims_order_data($claimsdata);
			if($result == 'done')
			{
				
				$selectData['fields'] ='email_content,email_subject,email_from';
				$selectData['table'] ='manage_emails_content';
				$selectData['where'] = array('email_slug' => 'claim_email_to_admin');
				$selectData['format'] = 'row';
				$admin_claim_content = $this->Common_Model->SelectData($selectData);
				
				$selectData1['fields'] ='email_content,email_subject,email_from';
				$selectData1['table'] ='manage_emails_content';
				$selectData1['where'] = array('email_slug' => 'claim_email_to_user');
				$selectData1['format'] = 'row';
				$user_claim_content = $this->Common_Model->SelectData($selectData1);
				
				$data['claims_data'] = $claimsdata;
				$content = view('admin/teamcabinets/email_template/claims_email.php',$data);
				
				$format_claim_data = str_replace('{USERNAME}',$username,$admin_claim_content['email_content']);
				$formatted_claim_data = str_replace('{CONTENT}',$content,$format_claim_data);
				$mail_body = $formatted_claim_data;
				$to_email = CLAIM_EMAIL;
				$user_sub = $admin_claim_content['email_subject'];
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $mail_body,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $user_sub
				);
				$email_from_admin = getEmailsDetail($admin_claim_content['email_from']);
				$email_from_admin['smtp_pass'] = base64_decode($email_from_admin['smtp_pass']);
				$result = $this->send_email->process_email($email_data, $email_header,$email_from_admin);
				// Send to user
				
				$user_mail_body = view('admin/teamcabinets/email_template/user_claims_email.php',$data);
				$format1_claim_data = str_replace('{USERNAME}',$username,$user_claim_content['email_content']);
				$formatted_claim_data = str_replace('{CONTENT}',$user_mail_body,$format1_claim_data);
				$to_email = $this->session->get('logged_in')['email'];
				$user_sub = $user_claim_content['email_subject'];
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $formatted_claim_data,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $user_sub
				);
				$email_from_user = getEmailsDetail($user_claim_content['email_from']);
				$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
				$result = $this->send_email->process_email($email_data, $email_header,$email_from_user);
				
				/*$this->load->library('email');
					$config['mailtype'] = 'html';
					$this->email->initialize($config);
					
					$this->email->from('management_portal.com', 'management_portal');
					$this->email->to('team@teamcabinets.com'); 
					
					$this->email->subject('Claims Orders');
					$this->email->message($mail_body);
					
				$this->email->send(); */
			}	
			return redirect()->to('admin/dashboard');
		}
		public function view_full_claim_details()
		{
			if ($this->session->get('logged_in'))
			{
				
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_full_claim_detail_front_user($id);
				if(!empty($result)){		
					$data['full_claim_detail'] = $result;
					$parentID = $this->session->get('logged_in')['parent_id'];
					$repName = "No Representative";
					if($parentID > 0)
					{
						$parentDetails = $this->Admin_Model->edit_select_user($parentID);
						$repName = $parentDetails[0]->username;
					}
					$data['repName'] = $repName;
					
					echo view('admin/teamcabinets/include/header.php');
					echo view('admin/teamcabinets/include/sidebar.php');
					echo view('admin/teamcabinets/view_all_claim_data.php',$data);
					echo view('admin/teamcabinets/include/footer.php');
					} else {
					return redirect()->to('admin/list_stock_check_quotes');
				}
				}else{
				return redirect()->to('admin');
			}	
		}	
		public function main_admin_claims_order()
		{
			if ($this->session->get('logged_in'))
			{
				$all_claims_data = $this->Admin_Model->get_all_claims();
				$data['claims_data'] = $all_claims_data;
				echo view('admin/include/header');
				echo view('admin/list_claims_order',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}
		public function view_admin_full_claim_details()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('claims',$id);
				$result = $this->Admin_Model->get_full_claim_detail($id);
				$data['full_claim_detail'] = $result;
				echo view('admin/include/header');
				echo view('admin/view_full_claim_detail',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}	
		}
		public function user_commissions_report()
		{
			$data['title'] = "Commissions Report";
			if ($this->session->get('logged_in'))
			{
				$comm_data = $this->Admin_Model->get_all_commission_report();
				$orders = $this->commission_report_formatted_data($comm_data);
				$data['orders'] = $orders;  
				
				$representatives = $this->Admin_Model->get_all_user_except_admin();
				$data['representatives'] = $representatives;
				
				if (isset($_POST['btn_search']))
				{
					$rep = $this->request->getPost('all_reps');
					$range_type = $this->request->getPost('sel_date');
					$from_date = $this->request->getPost('from_date');
					$to_date = $this->request->getPost('to_date');
					$rules = [
						'all_reps' => [
							'label' => 'Representative',
							'rules' => 'required'
						],
						'sel_date' => [
							'label' => 'Date',
							'rules' => 'required'
						]
					];
					if($range_type == "select_range"){
						$rules = array_merge($rules, [
							'from_date' => [
								'label' => 'From Date',
								'rules' => 'required'
							],
							'to_date' => [
								'label' => 'To Date',
								'rules' => 'required'
							]
						]);
						if($from_date > $to_date){
							$rules = array_merge($rules, [
								'hidden_date_field' => [
									'label' => 'To',
									'rules' => 'required'
								]
							]);
						}
					}
					if (!$this->validate($rules)) { 	
						if($range_type == "select_range"){
							$data['sub_frm']	 ='search'; 
						} 
						$data['show_total_rep'] = "";
						echo view('admin/include/header',$data);
						echo view('admin/list_commissions_report',$data);
						echo view('admin/include/footer');
						
						} else {
						
						$rep = isset($rep) ? $rep : '';
						$range_type = isset($range_type) ? $range_type : '';
						if(!empty($from_date)){
							$sec = strtotime($from_date);    
							$from_date = date ("Y-m-d", $sec);
							} else {
							$from_date = "";
						} 
						if(!empty($to_date)){
							$sec = strtotime($to_date);    
							$to_date = date ("Y-m-d", $sec); 
							} else {
							$to_date = "";
						}
						$param = array(
			  			'rep' => $rep,
			  			'date_type' => $range_type,
			  			'from_date' => $from_date,
			  			'to_date' => $to_date
			  			);
			  			
						$comm_data = $this->Admin_Model->get_selected_commission($param);
						$orders = $this->commission_report_formatted_data($comm_data);
						$data['orders'] = $orders;
						$_SESSION['export_csv_sess'] = "Yes";
						$data['show_total_rep'] = "Yes";
						echo view('admin/include/header',$data);
						echo view('admin/list_commissions_report',$data);
						echo view('admin/include/footer'); 
					}
					
				} else if (isset($_POST['btn_export']))
				{
					
					$rep = $this->request->getPost('all_reps');
					$range_type = $this->request->getPost('sel_date');
					$from_date = $this->request->getPost('from_date');
					$to_date = $this->request->getPost('to_date');
					$is_filter = $this->request->getPost('is_filter');
					//pr($is_filter."hii");
					if($_SESSION['export_csv_sess'] == ""){
						$param = array(
						'rep' => 'all',
						'date_type' => 'all',
						'from_date' => '',
						'to_date' =>'' 
						);
						
						$comm_data = $this->Admin_Model->get_selected_commission($param);
						$orders = $this->commission_report_formatted_data($comm_data);
						$total_rep_comm = "";
						$this->export_commissions_report($orders,$total_rep_comm);
						} else {	
						/*$this->form_validation->set_rules('all_reps', 'Representative', 'required');
							$this->form_validation->set_rules('sel_date', 'Date', 'required');
							
							if($range_type == "select_range"){
							$this->form_validation->set_rules('from_date', 'From Date', 'required');
							$this->form_validation->set_rules('to_date', 'To Date', 'required');
						}*/
						
						/*if($this->form_validation->run() == false)
							{  	
							$data['sub_frm']='export';
							$data['show_total_rep'] = "";	   
							echo view('admin/include/header',$data);
							echo view('admin/list_commissions_report',$data);
							echo view('admin/include/footer');  
							} else {
						*/
					  	$rep = isset($rep) ? $rep : '';
						$range_type = isset($range_type) ? $range_type : '';
						if(!empty($from_date)){
							$sec = strtotime($from_date);    
	    					$from_date = date ("Y-m-d", $sec);
							} else {
	    					$from_date = "";
						} 
	    				if(!empty($to_date)){
							$sec = strtotime($to_date);    
	    					$to_date = date ("Y-m-d", $sec); 
							} else {
	    					$to_date = "";
						}
				  		$param = array(
						'rep' => $rep,
						'date_type' => $range_type,
						'from_date' => $from_date,
						'to_date' => $to_date
						);
						
	         			$comm_data = $this->Admin_Model->get_selected_commission($param);
	         			$orders = $this->commission_report_formatted_data($comm_data);
	         			if($rep != "all" && !empty($rep)){
	         				$total_rep_comm = "yes";
							} else {
	         				$total_rep_comm = "";
						}
	         			$this->export_commissions_report($orders,$total_rep_comm); 
						//}
					}	
					} else {	
					$data['show_total_rep'] = "";   
					echo view('admin/include/header',$data);
					echo view('admin/list_commissions_report',$data);
					echo view('admin/include/footer');
				}
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function commission_report_formatted_data($orders)
		{ 
			$newArr = array();
			$newArrFull = array();
			foreach($orders as $key => $val)
			{
				$roomData = json_decode($val['room_data'],true);
				$r = array();
				$newArr[$key] = $val;
				$allProd = array();
				foreach($roomData as $k => $v)
				{
					$r[] = $k;
					$newArray = array();
					foreach ($v as $outerkey => $outerArr) {
						foreach ($outerArr as $ky => $innerArr) {
							$newArray[$ky][$outerkey] = $innerArr;
						}
					}
					$allProd = array_merge($allProd,$newArray);
				}
				$room_name= implode(',',$r);
				$newArr[$key]['room_name'] = $room_name;
				$newArr[$key]['color'] = array_unique(array_column($allProd,'product_cabinets_color'));
				$newArr[$key]['allProd'] = $allProd;
			} 
			foreach($newArr as $kk => $vv)
			{
				$colorArray = $vv['color'];
				$finalArr = array(); 
				foreach($vv['allProd']as $pro_key => $pro_val)
				{ 
					$color_door = $pro_val['product_cabinets_color'];
					if(in_array($pro_val['product_cabinets_color'],$colorArray))
					{
						$newArr[$kk]['newAllProd'][$color_door]['product_quantity']+=(float)$pro_val['product_quantity'];
						$newArr[$kk]['newAllProd'][$color_door]['product_cost']+= (float)$pro_val['product_cost'] * (float)$pro_val['product_quantity'];
						$newArr[$kk]['newAllProd'][$color_door]['parent_door_factor']= (float)$pro_val['parent_door_factor'];
						$newArr[$kk]['newAllProd'][$color_door]['product_assemble_cost']+= (float)$pro_val['product_assemble_cost'];
						$newArr[$kk]['newAllProd'][$color_door]['representative_door_factor']= (float)$pro_val['representative_door_factor'];
						$newArr[$kk]['newAllProd'][$color_door]['user_door_factor']= (float)$pro_val['user_door_factor'];
						$newArr[$kk]['newAllProd'][$color_door]['product_actual_price']+= (float)$pro_val['product_actual_price'] * (float)$pro_val['product_quantity'];
						$newArr[$kk]['newAllProd'][$color_door]['parent_door_price']+= (float)$pro_val['parent_door_price'] * (float)$pro_val['product_quantity'];
						$newArr[$kk]['newAllProd'][$color_door]['representative_door_price']+= (float)$pro_val['representative_door_price'] * (float)$pro_val['product_quantity'];
						$newArr[$kk]['newAllProd'][$color_door]['user_door_price']+= (float)$pro_val['product_actual_price'] * (float)$pro_val['product_quantity'] * (float)$pro_val['user_door_factor'];
						
					}
				}
				unset($newArr[$kk]['allProd']);
				unset($newArr[$kk]['color']);
			}
			//pr($newArr,false);
			return $newArr;
		}
		
		
		public function set_admin_under_role()
		{
			$data['title'] = "Manage User Role";
			
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_representatives_user();
				$data['all_under_user_list'] = $result;
				
				$result1 = $this->Admin_Model->get_showroom_user();
				$data['all_showroom_user_list'] = $result1;
				
				$result3= $this->Admin_Model->get_dealer_user();
				$data['all_dealers_user_list'] = $result3;
				
				$result_distri= $this->Admin_Model->get_distibutor_user();
				$data['all_distibutor_user_list'] = $result_distri;
				
				$result4 = $this->Admin_Model->get_representatives_user_connect_to_admin();
				$data['all_rep_user_connect_to_admin'] = $result4;
				
				/*$result5 = $this->Admin_Model->get_showroom_user_connect_to_rep();
					$data['all_showroom_user_connect_to_rep'] = $result5; 
					
					$result6 = $this->Admin_Model->get_dealer_user_connect_to_rep();
				$data['all_dealer_user_connect_to_rep'] = $result6;*/
				
				$result7 = $this->Admin_Model->get_dealer_user_connect_to_showroom();
				$data['get_dealer_user_connect_to_showroom'] = $result7;
				
				$con_show = array();
				$con_dealer = array();
				$con_distri = array();
				$showroom = array();
				$dealer = array();
				$distributor = array();
				$con_rep_new = array();
				if(!empty($data['all_under_user_list'])){
					foreach($data['all_under_user_list'] as $all_reps){
						$rep_id = $all_reps->id;
						
						$result5 = $this->Admin_Model->get_showroom_user_connect_to_rep($rep_id); 
						$showroom['show'] = $result5;
						
						foreach($showroom['show'] as $show_ids){
							$show_name = $show_ids['showroom_name'];
							$result6 = $this->Admin_Model->get_affi_user_connect_to_showroom($show_ids['showroom_id']);
							$con_show[$all_reps->username][$show_name] = $result6;
						}
						
					}
				}
				if(!empty($data['all_under_user_list'])){
					foreach($data['all_under_user_list'] as $all_reps){
						$rep_id = $all_reps->id;
						
						$result5 = $this->Admin_Model->get_dealer_user_connect_to_rep($rep_id); 
						$dealer['dealer'] = $result5;
						
						foreach($dealer['dealer'] as $dealer_ids){
							$dealer_name = $dealer_ids['dealer_name'];
							$result6 = $this->Admin_Model->get_affi_user_connect_to_dealer($dealer_ids['dealer_id']);
							$con_dealer[$all_reps->username][$dealer_name] = $result6;
						}
						
					}
				}
				if(!empty($data['all_under_user_list'])){
					foreach($data['all_under_user_list'] as $all_reps){
						$rep_id = $all_reps->id;
						
						$result5 = $this->Admin_Model->get_distributors_user_connect_to_rep($rep_id); 
						$distri['distri'] = $result5;
						
						foreach($distri['distri'] as $distri_ids){
							$distri_name = $distri_ids['distributors_name'];
							$result6 = $this->Admin_Model->get_affi_user_connect_to_distributors($distri_ids['distributors_id']);
							$con_distri[$all_reps->username][$distri_name] = $result6;
						}
						
					}
				}
				
				/*	foreach($con_rep as $key => $value){
					$show_count = count($value['show']);
					$dealer_count = count($value['dealer']);
					
					$lar_count = ($show_count > $dealer_count) ? $show_count : $dealer_count;
					
					for($i =0; $i < $lar_count; $i++){
					$con_rep_new[$key][$i]['show'] = $value['show'][$i]['showroom_name'];
					$con_rep_new[$key][$i]['dealer'] = $value['dealer'][$i]['dealer_name'];
					}
				}*/	
				$data['rep_show_data'] = $con_show;
				$data['rep_dealer_data'] = $con_dealer;
				$data['rep_distri_data'] = $con_distri;
				
				echo view('admin/include/header',$data);
				echo view('admin/set_admin_under_role',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}		
		public function insert_select_representatives()
		{
			$data['title'] = "Manage User Role";
			$user_name = $_POST['user_name'];
			$admin_id = $_POST['admin_id'];
			$role_name = $_POST['role_name'];
			$rules = [
					'user_name' => [
						'label' => 'Representative User',
						'rules' => 'required'
					]
				];
			if (!$this->validate($rules)) {
				$this->set_admin_under_role();
			} else {
				if($role_name == 'admin' || $role_name == 'distributors')
				{
					$data = array(
					'user_name' => $user_name,
					'admin_id' => $admin_id
					);
					$result = $this->Admin_Model->update_representatives_user($data);
					$this->session->setTempdata('change_role','Users are connected successfully.',5);
					return redirect()->to('admin/set_admin_under_role');
				}
			}			
		}
		public function insert_select_showroom_user()
		{
			$data['title'] = "Manage User Role";
			$showroom_user_id = $_POST['showroom_user_id'];
			$representatives_name = $_POST['representatives_name']; 
			$rules = [
					'showroom_user_id' => [
						'label' => 'Showroom User',
						'rules' => 'required'
					],
					'representatives_name' => [
						'label' => 'Representative User',
						'rules' => 'required'
					]
				];

			if (!$this->validate($rules)) {
				$this->set_admin_under_role();
			} else {
				
				$data = array(
				'showroom_user_id' => $showroom_user_id,
				'representatives_name' => $representatives_name
				);
				$result = $this->Admin_Model->update_showroom_user($data);
				$this->session->setTempdata('change_role','Users are connected successfully.',5);
				return redirect()->to('admin/set_admin_under_role');
			}	
		}
		public function insert_select_dealer_user()
		{
			$data['title'] = "Manage User Role";
			$dealer_user_id = $_POST['dealer_user_id'];
			$representatives_name = $_POST['representatives_name_dealer'];
			$rules = [
					'dealer_user_id' => [
						'label' => 'Dealer User',
						'rules' => 'required'
					],
					'representatives_name_dealer' => [
						'label' => 'Representative User',
						'rules' => 'required'
					]
				];
			if (!$this->validate($rules)) {
				$this->set_admin_under_role();
			} else {
				$data = array(
				'dealer_user_id' => $dealer_user_id,
				'representatives_name' => $representatives_name
				);
				$result = $this->Admin_Model->update_dealer_user($data);
				$this->session->setTempdata('change_role','Users are connected successfully.',5);
				return redirect()->to('admin/set_admin_under_role');
			}	
		}
		public function insert_select_distributor_to_rep()
		{
			$data['title'] = "Manage User Role";
			$distributor_user_id = $_POST['distributor_user_id'];
			$rep_name = $_POST['distributor_rep_name'];
			$rules = [
					'distributor_user_id' => [
						'label' => 'Distributor User',
						'rules' => 'required'
					],
					'distributor_rep_name' => [
						'label' => 'Representative User',
						'rules' => 'required'
					]
				];
			if (!$this->validate($rules)) {
				$this->set_admin_under_role();
			} else {
				$data = array(
				'distributor_user_id' => $distributor_user_id,
				'rep_name' => $rep_name
				);
				$result = $this->Admin_Model->update_distributor_to_rep($data);
				$this->session->setTempdata('change_role','Users are connected successfully.',5);
				return redirect()->to('admin/set_admin_under_role');
			}
		}
		/*public function insert_select_dealer_to_showroom()
			{
			$dealer_user_id = $_POST['dealer_user_id'];
			$showroom_name = $_POST['showroom_name'];
			
			$data = array(
			'dealer_user_id' => $dealer_user_id,
			'showroom_name' => $showroom_name
			);
			$result = $this->Admin_Model->update_dealer_to_showroom_user($data);
			redirect('admin/set_admin_under_role');
		}*/
		public function commission_report_back_up()
		{	
			if (isset($this->session->userdata['logged_in']))
			{
				$role = $_SESSION['logged_in']['role'];
				$user_id = $_SESSION['logged_in']['userid'];
				$orderData['table'] = "my_orders as o"; 
				$orderData['order_by'] = "o.created_at"; 
				$orderData['order_type'] = "DESC"; 
				//if($role == "representatives"){
	 			$orderData['or_where'] = array('u.id' => $user_id,'u.parent_id' => $user_id);
	 			if($role == "representatives"){
					$orderData['where'] = array('o.rep_comm > ' =>0);
				}
				// }
				// else
				// {
				// 	$orderData['or_where'] = array('u.id' => $user_id,'o.affiliate_id' => $user_id);
				// 	$orderData['and_where'] = array('u.parent_id !=' => $user_id,'u.aff_comm >' => 0);
				// }
				
				$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
				$orderData['fields'] = "o.id,o.user_id,o.mfg_comm,o.rep_comm,o.aff_comm,o.id,o.sub_aff_commission,CONCAT_WS(' ',u.first_name,u.last_name) as name,o.created_at,o.order_amount";
				$data['users'] = $this->Common_Model->SelectData($orderData); 
   				
				
				$childData['table'] = "user_register";
				$childData['fields'] = "count(*) as no_of_child";
				$childData['format'] = "row";
				$childData['where'] = array('parent_id' => $user_id);
				$childCount = $this->Common_Model->SelectData($childData); 
				$data['childCount'] = $childCount['no_of_child'];
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/view_all_user_order.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}		
		}
		public function commission_report()
		{
			if ($this->session->get('logged_in'))
			{
				$role = $this->session->get('logged_in')['role'];
				$user_id = $this->session->get('logged_in')['userid'];
				if($role == "representatives"){
					$result = $this->Admin_Model->get_representative_commission_report($user_id);
					}else if ($role == "distributors" || $role == "dealers" || $role == "showrooms"){
					$result = $this->Admin_Model->get_user_par_commission_report($user_id);
					} else {
					$result = "";
				}
				$orders = $this->commission_report_formatted_data($result);
				$data['orders'] = $orders;
				if (isset($_POST['btn_search']))
				{
					$from_date = $this->request->getPost('from_date');
					$to_date = $this->request->getPost('to_date');
					$rules = [
						'from_date' => [
							'label' => 'From Date',
							'rules' => 'required'
						],
						'to_date' => [
							'label' => 'To Date',
							'rules' => 'required'
						]
					];
					if($from_date > $to_date){
						$rules = [
							'hidden_date_field' => [
							'label' => 'To',
							'rules' => 'required'
							]
						];
					}
					if (!$this->validate($rules)) {
						echo view('admin/teamcabinets/include/header.php');
						echo view('admin/teamcabinets/include/sidebar.php');
						echo view('admin/teamcabinets/view_all_user_order.php',$data);
						echo view('admin/teamcabinets/include/footer.php');
						} else {
						if(!empty($from_date)){
							$sec = strtotime($from_date);
							$from_date = date ("Y-m-d", $sec);
							} else {
							$from_date = "";
						}
						if(!empty($to_date)){
							$sec = strtotime($to_date);
							$to_date = date ("Y-m-d", $sec);
							} else {
							$to_date = "";
						}
						$param = array(
						'from_date' => $from_date,
						'to_date' => $to_date
						);
						
						if($role == "representatives"){
							$comm_data = $this->Admin_Model->get_selected_representative_commission($param);
							$rep_data = $comm_data;
							}else if ($role == "distributors" || $role == "dealers" || $role == "showrooms"){
							$comm_data = $this->Admin_Model->get_selected_user_parent_commission($param);
							$par_data = $comm_data;
							} else {
							$comm_data = "";
						}
						//$comm_data = $this->Admin_Model->get_selected_representative_commission($param);
						$orders = $this->commission_report_formatted_data($comm_data);
						$data['orders'] = $orders;
						
						if(!empty($rep_data)){
							$n_rep = $this->commission_report_formatted_data($rep_data);
							$this->session->set('old_rep_search_data', $n_rep);
							} else {
							$this->session->set('old_rep_search_data', 'empty');
						}
						
						if(!empty($par_data)){
							$n_par = $this->commission_report_formatted_data($par_data);
							$this->session->set('old_par_search_data', $n_par);
							} else {
							$this->session->set('old_par_search_data', 'empty');
						}
						
						$_SESSION['export_csv_sess_for_rep'] = "Yes";
						echo view('admin/teamcabinets/include/header.php');
						echo view('admin/teamcabinets/include/sidebar.php');
						echo view('admin/teamcabinets/view_all_user_order.php',$data);
						echo view('admin/teamcabinets/include/footer.php');
					}
				} else if (isset($_POST['btn_export']))
				{
					$from_date = $this->request->getPost('from_date');
					$to_date = $this->request->getPost('to_date');
					$is_filter = $this->request->getPost('is_filter');
					if ($this->session->get('export_csv_sess_for_rep') === '') {
						
						$comm_data = "";
						if($role == "representatives"){
							$comm_data = $this->Admin_Model->get_representative_commission_report($user_id);
							}else if ($role == "distributors" || $role == "dealers" || $role == "showrooms"){
							$comm_data = $this->Admin_Model->get_user_par_commission_report($user_id);
							} else {
							$comm_data = "";
						}
						$orders = $this->commission_report_formatted_data($comm_data);
						$data = $orders;
						$total_rep_comm = "yes";
						$this->export_commissions_report($data,$total_rep_comm);
						
						} else {	
						if(!empty($from_date)){
							$sec = strtotime($from_date);    
	    					$from_date = date ("Y-m-d", $sec);
							} else {
	    					$from_date = "";
						} 
	    				if(!empty($to_date)){
							$sec = strtotime($to_date);    
	    					$to_date = date ("Y-m-d", $sec); 
							} else {
	    					$to_date = "";
						}
				  		$param = array(
						'from_date' => $from_date,
						'to_date' => $to_date
						);
				  		$comm_data = "";
				  		if($role == "representatives"){
							$comm_data = $this->Admin_Model->get_selected_representative_commission($param);
							}else if ($role == "distributors" || $role == "dealers" || $role == "showrooms"){
							$comm_data = $this->Admin_Model->get_selected_user_parent_commission($param);
							} else {
							$comm_data = "";
						}
						
	         			$orders = $this->commission_report_formatted_data($comm_data);
	         			$total_rep_comm = "yes";
	         			$this->export_commissions_report($orders,$total_rep_comm); 
					}
					} else {
					echo view('admin/teamcabinets/include/header.php');
					echo view('admin/teamcabinets/include/sidebar.php');
					echo view('admin/teamcabinets/view_all_user_order.php',$data);
					echo view('admin/teamcabinets/include/footer.php');
				}
				}else{
				return redirect()->to('admin');
			}
		}	
		public function login_process()
		{
			$data = array(
			'user_name' => $this->request->getPost('username'),
			'pwd' => $this->request->getPost('pwd')
			);
			
			$result = $this->Admin_Model->front_login($data);
			if ($result == TRUE) { 
				$user_name = $this->request->getPost('username');
				
				$result = $this->Admin_Model->read_user_information1($user_name);
				
				if (!empty($result)) {
					$session_data = array(
					'username' => $result[0]->username,
					'userid' => $result[0]->id,
					'role' => $result[0]->user_type
					);
					$this->session->set('logged_in', $session_data);
					echo $result[0]->user_type;
				}
				
				} else {
				echo 'error';
			}	
		}
		public function admin_manage_document()
		{
			$data['title'] ="Manage Documents";
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_manage_document();
				$data['all_manage_document'] = $result;
				echo view('admin/include/header',$data);
				echo view('admin/list_manage_document',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}
		public function insert_manage_document()
		{
			$data['title'] ="Manage Documents";
			
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header',$data);
				echo view('admin/manage_document');
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}	
		public function documents_insert()
		{
			if(!empty($_FILES['manage_document']['name']))
			{
				$file = $this->request->getFile('manage_document');
				$upload_path = 'assets/admin/manage_document/';			
				if ($file->isValid() && !$file->hasMoved()) {
					$fileName = $file->getName();
					if (file_exists($upload_path . '/' . $fileName)) {
						$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
					}
					if ($file->move($upload_path, $fileName)) {
						$picture = $fileName; 
					}
				}
			}else{
				$picture = '';
			}
			
			$data = array(
			'user_type'=>$_POST['select_user_type'],
			'document_name'=>$picture
			);
			$this->db->table('manage_document')->insert($data);
			$this->session->setTempdata('edit_msg','Your document is added successfully.',5);
			return redirect()->to('admin/admin_manage_document');
		}
		public function edit_manage_document()
		{		
			$data['title'] ="Manage Documents";
			
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result1 = $this->Admin_Model->get_select_documents($id);
				$data1['get_select_document_list'] = $result1;
				echo view('admin/include/header',$data);
				echo view('admin/edit_manages_document',$data1);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}	
		public function edit_select_documents()
		{
			if(!empty($_FILES['edit_manage_document']['name']))
			{
				$file = $this->request->getFile('edit_manage_document');
				$upload_path = 'assets/admin/manage_document/';	
				if ($file->isValid() && !$file->hasMoved()) {
					$fileName = $file->getName();
					if (file_exists($upload_path . '/' . $fileName)) {
						$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
					}
					if ($file->move($upload_path, $fileName)) {
						$picture = $fileName; 
					}
				}
			}else{
				$picture = $_POST['old_file_name'];
			}
			
			unlink('assets/admin/manage_document/'.$_POST['old_file_name']);
			$data = array(
			'edit_select_user_type' => $_POST['edit_select_user_type'],
			'file_name' => $picture,
			'user_id' => $_POST['user_id'],
			);
			$result = $this->Admin_Model->update_manage_documents($data);
			$this->session->setTempdata('edit_msg','Your documents are updated successfully.',5);
			return redirect()->to('admin/admin_manage_document');
		}	
		public function delete_manage_document()
		{
			$id = $this->request->getUri()->getSegment(3);
			$result1 = $this->Admin_Model->delete_select_documents($id);
			$this->session->setTempdata('edit_msg','Your documents are deleted successfully.',5);
			return redirect()->to('admin/admin_manage_document');
		}	
		public function insert_quote_data()
		{
			$data = array(
			'user_id' => $_POST['user_id'],
			'bill_to_name' => $_POST['bill_to_name'],
			'bill_to_address' => $_POST['bill_to_address'],
			'bill_to_email' => $_POST['bill_to_email'],
			'bill_to_phone' => $_POST['bill_to_phone'],
			'ship_to_city' => $_POST['ship_to_city'],
			'ship_to_county' => $_POST['ship_to_county'],
			'ship_to_country' => $_POST['ship_to_country'],
			'ship_to_zipcode' => $_POST['ship_to_zipcode'],
			'ship_to_state' => $_POST['ship_to_state'],
			'ship_to_name' => $_POST['ship_to_name'],
			'ship_to_address' => $_POST['ship_to_address'],
			'ship_to_email' => $_POST['ship_to_email'],
			'ship_to_phone' => $_POST['ship_to_phone'],
			'product_img_src' => $_POST['product_img_src'],
			'product_img_name' => $_POST['product_img_name'],
			'inventory_val' => $_POST['inventory_val'],
			'product_description_val' => $_POST['product_description_val'],
			'room_data' => $_POST['room_arry'],
			'cart_product_weight' => $_POST['cart_product_weight'],
			'all_cart_total' => $_POST['all_cart_total'],
			'job_name' => $_POST['job_name'],
			'order_comment' => $_POST['order_comment'],
			'affiliate_id' => $_POST['affiliate_id'],
			'quote_name' => $_POST['quote_name'],
			'quote_id' => $_POST['quote_id'],
			'is_assemble' => $_POST['is_assemble']
			);
			$last_cata_id= $_POST['last_cata_name'];
			$this->session->set('quote_data_id', $_POST['quote_id']);
			$this->session->set('quote_data',$data);
			//redirect('admin/insert_new_order');
			return redirect()->to('admin/insert_new_order/'.$last_cata_id);
			/*$this->session->set('cart_data', $data);
			redirect('admin/cart_checkout_product');*/
		}	
		public function dashboard2()
		{
			if ($this->session->get('logged_in')) {
				$allCatalogues = array();
				$allSalesTypes = array('Total Sale','Last Quarter Sale','Last Month Sale','Last Week Sale');
				$selectData1['fields'] ='name';
				$selectData1['table'] ='catalogues';
				$allCatalogues = $this->Common_Model->SelectData($selectData1);
				foreach($allCatalogues as $ky => $vl){
					$allCatalogues[$ky] = $vl['name'];
				}	
				$CatalogueSales = array();
				
				
				$sellData['fields'] = array('room_data','tax','shipping_cost','assemble_cabinetry_charged','credit_card_charges','ach_charges','debit_card_charges','order_amount','id');
				$sellData['table'] = array('my_orders');
				//$sellData['order_by'] = "id DESC";
				
				$totalSell = $this->Common_Model->SelectData($sellData);
				$SalesData['Total Sale'] = $totalSell; // Catalog Wise Total Sell
				
				$sellData['where'] = "QUARTER(created_at) = QUARTER(curdate() - INTERVAL 1 quarter)";
				$quarterlySell = $this->Common_Model->SelectData($sellData);
				$SalesData['Last Quarter Sale'] = $quarterlySell; // Catalog Wise  Last Quarterly Sell
				
				$sellData['where'] = "YEAR(created_at) = YEAR(CURRENT_DATE - INTERVAL 1 MONTH) AND MONTH(created_at) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)";
				$monthlySell = $this->Common_Model->SelectData($sellData);
				$SalesData['Last Month Sale'] = $monthlySell; // Catalog Wise  Last Month Sell
				
				$sellData['where'] = "created_at >= curdate() - INTERVAL DAYOFWEEK(curdate())+6 DAY AND created_at < curdate() - INTERVAL DAYOFWEEK(curdate())-1 DAY";
				$weeklySell = $this->Common_Model->SelectData($sellData);
				$SalesData['Last Week Sale'] = $weeklySell; // Catalog Wise  Last Week Sell
				
				/* $sellData['where'] = array("DATE(created_at)" => date('Y-m-d'));
					$todaySell = $this->Common_Model->SelectData($sellData);
				$SalesData['Today Sale'] = $todaySell; // Today Sell */
				
				
				foreach($SalesData as $key => $val)
				{
					foreach($val as $k => $v)
					{
						$roomData = json_decode($v['room_data']);
						$tax = $v['tax'];
						$shippingCost = is_numeric($v['shipping_cost']) ? $v['shipping_cost'] : 0;
						$assembleCabinetryCharged = $v['assemble_cabinetry_charged'];
						$creditCardCharges = $v['credit_card_charges'];
						$achCharges = $v['ach_charges'];
						$orderAmount = $v['order_amount'];
						$id = $v['id'];
						$debitCardCharges = $v['debit_card_charges'];
						$miscCharges = $tax + $assembleCabinetryCharged + $creditCardCharges + $achCharges + $debitCardCharges + $shippingCost;
						/* misc charges for order 356 added double from double prevent below is the half value of misc charges for this order*/
						if($id == "356"){
							$miscCharges = "0.815";
						}
						/* misc charges for order 356 added double from double prevent below is the half value of misc charges for this order*/
						foreach($roomData as $kk => $vv)
						{
							$sku_val = $vv->product_sku;
							$cost_val = $vv->product_cost;
							$product_id = $vv->product_ids;
							$cabinet_quantity = $vv->product_quantity;
							$cabinet_tot_price = $vv->product_tot_price;
							$product_assemble_cost = $vv->product_assemble_cost;
							if($sku_val){
							$count_sku = count($sku_val);
							}
							$cart_product = array();
							for($i=0;$i<$count_sku;$i++)
							{
								$cart_product[$i]['sku'] = $sku_val[$i];
								$cart_product[$i]['cost'] = $cost_val[$i];
								$cart_product[$i]['product_id'] = $product_id[$i];
								$cart_product[$i]['product_quantity'] = $cabinet_quantity[$i];
								$cart_product[$i]['cabinet_tot_price'] = $cabinet_tot_price[$i];
								$cart_product[$i]['product_assemble_cost'] = $product_assemble_cost[$i];
							}
							$i = 1;
							foreach($cart_product as $cart_product1)
							{ 
								$catalogue_name = getCatalogueName($cart_product1['product_id'],$cart_product1['sku']);
								$catalogName = $catalogue_name->cata_name;
								if(empty($catalogName)){
									$catalogName = "Others";
								}
								if($i == 1){
									$CatalogueSales[$id][$catalogName][$key]['Misc'] =$miscCharges;
								} 	  
								
								$CatalogueSales[$id][$catalogName][$key]['Total'] += $cart_product1['cost'] * $cart_product1['product_quantity'];
								
								$i++;
							}	
							
						}
					}
				} 
				$CatalogueSalesFinal = array();
			    foreach($CatalogueSales as $kk => $vv){
					foreach($vv as $kkk => $vvv){
						foreach($vvv as $kkkk => $vvvv){
							if(in_array($kkk,$allCatalogues)){
								$CatalogueSalesFinal[$kkk][$kkkk] += $vvvv['Total'] + $vvvv['Misc'];
								} else {
								$CatalogueSalesFinal['Others'][$kkkk] += $vvvv['Total'] + $vvvv['Misc'];		
							}	
						}
					} 
				}
				$data['CatalgueWiseSale'] = $CatalogueSalesFinal;
				
				$selectData['fields'] ='count(*) as count';
				$selectData['table'] ='user_register';
				$selectData['where'] = array('status' => 'not_approval','user_type !=' => 'admin');
				
				$selectData['format'] = 'row';
				$nonApproved = $this->Common_Model->SelectData($selectData);
				$data['nonApproved'] = $nonApproved['count'];     // Non Approved User
				$selectData['where'] = array('status' => 'approval','user_type !=' => 'admin');
				$approvedUser = $this->Common_Model->SelectData($selectData);
				$data['approvedUser'] = $approvedUser['count'];     // Approved User
				
				
				$sellData1['fields'] = array('FORMAT(sum(order_amount),2) as total');
				$sellData1['table'] = array('my_orders');
				$sellData1['format'] = 'row';
				$totalSell1 = $this->Common_Model->SelectData($sellData1);
				$data['totalSell'] = $totalSell1['total']; // Total Sell
				
				$sellData1['where'] = array("DATE(created_at)" => date('Y-m-d'));
				$todaySell1 = $this->Common_Model->SelectData($sellData1);
				$data['todaySell'] = $todaySell1['total']; // Today Sell
				
				$sellData1['where'] = "created_at >= curdate() - INTERVAL DAYOFWEEK(curdate())+6 DAY AND created_at < curdate() - INTERVAL DAYOFWEEK(curdate())-1 DAY";
				$weeklySell1 = $this->Common_Model->SelectData($sellData1);
				$data['weeklySell'] = $weeklySell1['total']; // Last Week Sell
				
				$sellData1['where'] = "YEAR(created_at) = YEAR(CURRENT_DATE - INTERVAL 1 MONTH) AND MONTH(created_at) = MONTH(CURRENT_DATE - INTERVAL 1 MONTH)";
				$monthlySell1 = $this->Common_Model->SelectData($sellData1);
				$data['monthlySell'] = $monthlySell1['total']; // Last Month Sell
				
				$sellData1['where'] = "QUARTER(created_at) = QUARTER(curdate() - INTERVAL 1 quarter)";
				$quarterlySell1 = $this->Common_Model->SelectData($sellData1);
				$data['quarterlySell'] = $quarterlySell1['total']; // Last Quarterly Sell
				
				
				$orderData['table'] = "my_orders as o";
				$orderData['order_by'] = "o.id";
				$orderData['order_type'] = "DESC";
				$orderData['limit'] = "5";
				$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
				$orderData['where'] = array('o.state' => 1);
				$orderData['fields'] = "o.id,o.affiliate_id,CONCAT_WS(' ',u.first_name,u.last_name) as name,u.user_type,u.email,o.created_at,o.cart_product_weight,o.order_amount,o.status,o.transaction_pro_id";
				$data['lastFiveOrder'] = $this->Common_Model->SelectData($orderData); // Last Five Order
				$data['user_data'] = $result;
				
				// order enhanced details 13-12-2022
				/*$oedselectData['fields'] ='oed.*,o.job_name,o.credit_card_charges ,o.all_cart_total,o.fuel_charges,o.id as order_number, CONCAT(ur.first_name, " ", ur.last_name) as customer, o.amount, IF(o.tax >= 1, o.tax, "Exempted") as tax, o.assemble_cabinetry_charged, IF(o.shipping_cost >= 1, o.shipping_cost, "-") as shipping_cost, o.order_amount,o.cart_product_weight, ROUND(SUM(o.credit_card_charges)+SUM(o.ach_charges)+SUM(o.debit_card_charges), 2) as payment_fee, sc.id as sc_id , o.quickbook_invoice_id as quickbooks_number, sc.created_at as created_at, o.sales_tax, oed.tax as tax_updated, oed.fuel_charges as fuel_charges_updated, oed.shipping as shipping_updated';
				$oedselectData['table'] ='my_orders  as o';
				$oedselectData['join'] =array( 'user_register as ur' => 'o.user_id=ur.id','is_stock_check as sc' => 'sc.orders_id=o.id','order_enhanced_details as oed'=>'oed.order_id=o.id','my_quote as mq'=>'mq.orders_id=o.id');
				$oedselectData['where'] =array('o.state' => 1);
				$oedselectData['group_by'] ='o.id';
				$oedselectData['order_by'] ='o.id';
				$oedselectData['order_type'] ='DESC'; */
				//$oedselectData['limit'] ='30';
				
			/*	$subquery = 'SELECT 
						"my_orders" AS source,
						o.id AS order_number,
						o.job_name,
						o.credit_card_charges,
						o.all_cart_total,
						o.fuel_charges,
						CONCAT(ur.first_name, " ", ur.last_name) AS customer,
						o.amount,
						IF(o.tax >= 1, o.tax, "Exempted") AS tax,
						o.assemble_cabinetry_charged,
						IF(o.shipping_cost >= 1, o.shipping_cost, "-") AS shipping_cost,
						o.order_amount,
						o.cart_product_weight,
						ROUND(SUM(o.credit_card_charges) + SUM(o.ach_charges) + SUM(o.debit_card_charges), 2) AS payment_fee,
						sc.id AS sc_id,
						mq.id AS mq_id,
						o.quickbook_invoice_id AS quickbooks_number,
						sc.created_at AS created_at,
						o.sales_tax,
						oed.tax AS tax_updated,
						oed.fuel_charges AS fuel_charges_updated,
						oed.shipping AS shipping_updated,
						oed.stock_check_status,
						oed.vendor_sc_q,
						oed.vendor,
						oed.customer_paid,
						oed.team_paid,
						oed.vendor_sale_order,
						oed.vendor_amount,
						oed.sub_total,
						oed.miscellaneous,
						oed.delivery
						
					FROM 
						my_orders AS o
					LEFT JOIN 
						user_register AS ur ON o.user_id = ur.id
					LEFT JOIN 
						order_enhanced_details AS oed ON oed.order_id = o.id
					LEFT JOIN 
						is_stock_check AS sc ON sc.orders_id = o.id	
					LEFT JOIN 
						my_quote AS mq ON mq.orders_id = o.id		
					WHERE 
						o.state = 1
					GROUP BY 
						o.id
					
					UNION ALL
					
					SELECT 
						"my_quote" AS source,
						mq.orders_id AS order_number,
						mq.job_name,
						NULL AS credit_card_charges,
						NULL AS all_cart_total,
						NULL AS fuel_charges,
						CONCAT(ur.first_name, " ", ur.last_name) AS customer,
						NULL AS amount,
						NULL AS tax,
						NULL AS assemble_cabinetry_charged,
						NULL AS shipping_cost,
						NULL AS order_amount,
						NULL AS cart_product_weight,
						NULL AS payment_fee,
						NULL AS sc_id,
						mq.id AS mq_id,
						NULL AS quickbooks_number,
						mq.created_at AS created_at,
						NULL AS sales_tax,
						oed.tax AS tax_updated,
						oed.fuel_charges AS fuel_charges_updated,
						oed.shipping AS shipping_updated,
						oed.stock_check_status,
						oed.vendor_sc_q,
						oed.vendor,
						oed.customer_paid,
						oed.team_paid,
						oed.vendor_sale_order,
						oed.vendor_amount,
						oed.sub_total,
						oed.miscellaneous,
						oed.delivery
					FROM 
						my_quote AS mq
						
					LEFT JOIN 
						user_register AS ur ON mq.user_id = ur.id
					LEFT JOIN 
						order_enhanced_details AS oed ON oed.mq_id = mq.id			
					WHERE 	mq.orders_id = 0
					
					UNION ALL
					
					SELECT 
						"is_stock_check" AS source,
						sc.orders_id AS order_number,
						sc.job_name,
						NULL AS credit_card_charges,
						NULL AS all_cart_total,
						NULL AS fuel_charges,
						CONCAT(ur.first_name, " ", ur.last_name) AS customer,
						NULL AS amount,
						NULL AS tax,
						NULL AS assemble_cabinetry_charged,
						NULL AS shipping_cost,
						NULL AS order_amount,
						NULL AS cart_product_weight,
						NULL AS payment_fee,
						sc.id AS sc_id,
						NULL AS mq_id,
						NULL AS quickbooks_number,
						sc.created_at AS created_at,
						NULL AS sales_tax,
						oed.tax AS tax_updated,
						oed.fuel_charges AS fuel_charges_updated,
						oed.shipping AS shipping_updated,
						oed.stock_check_status,
						oed.vendor_sc_q,
						oed.vendor,
						oed.customer_paid,
						oed.team_paid,
						oed.vendor_sale_order,
						oed.vendor_amount,
						oed.sub_total,
						oed.miscellaneous,
						oed.delivery
					FROM 
						is_stock_check AS sc
					LEFT JOIN 
						order_enhanced_details AS oed ON oed.sc_id = sc.id		
					LEFT JOIN 
						user_register AS ur ON sc.user_id = ur.id
					WHERE 	sc.orders_id = 0';
				$sql = "SELECT * FROM ($subquery) AS combined_data ORDER BY created_at DESC";
				$query = $this->db->query($sql);
				$enhanced_data = json_decode(json_encode($query->getResult()), true);
				//echo '<pre>'; print_r($enhanced_data);die;
				//$enhanced_data = $this->Common_Model->SelectData($oedselectData);
				if(!empty($enhanced_data) && is_array($enhanced_data)){
					foreach($enhanced_data as $enkey=> $enval){
						$weight = json_decode($enval['cart_product_weight']);
						$enhanced_data[$enkey]['weight'] = isset($weight[0]) ? $weight[0] : 0;
					}
					}else{
					$enhanced_data = array();
				}
				$data['lastFiveEnhancedDetails'] = $enhanced_data;*/
				// order enhanced details 13-12-2022
				
				echo view('admin/include/header', $data);
				echo view('admin/dashboard2', $data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		function changeOrderStatus(){
			$status = $this->request->getPost('status');
			$val = explode('_',$status);
			$data['val'] = array('status' => $val[0],'is_viewed' =>1);
			$data['cond'] = array('id' => $val[1]);
			$data['table'] = "my_orders";
			$result = $this->Common_Model->updateData($data);
			$orderdata['table'] = "my_orders";
			$orderdata['where'] = array("id" => $val[1]);
			$orderDetails = $this->Common_Model->SelectData($orderdata);
			$get_user_id=$orderDetails[0]['user_id'];
			$userData['table'] = "user_register";
			$userData['where'] = array("id" => $get_user_id);
			$userDetails = $this->Common_Model->SelectData($userData);
			$get_user_email=$userDetails[0]['email'];
			$to_email = $get_user_email;
			
			
			$selectData['fields'] ='email_content,email_subject,email_from';
			$selectData['table'] ='manage_emails_content';
			$selectData['where'] = array('email_slug' => 'order_status_to_user');
			$selectData['format'] = 'row';
			$user_status_content = $this->Common_Model->SelectData($selectData);
			
			$user_sub = $user_status_content['email_subject'];
			$user_st_con = str_replace('{USERNAME}',$get_username,$user_status_content['email_content']);
			$user_st_con_2 = str_replace('{INVOICE}',$orderDetails[0]['id'],$user_st_con);
			$user_st_formatted = str_replace('{STATUS}',$val[0],$user_st_con_2);
			$admin_msg = $user_st_formatted;
			$email_data = array(
			'USER_DISPLAY_NAME' => $userDetails[0]['first_name'],
			'BODY_MESSAGE' => $admin_msg,
			);
			$email_header = array(
			'to_email'  => $to_email,
			'subject'   => $user_sub
			);
			$email_from_user = getEmailsDetail($user_status_content['email_from']);
			$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
			$result_email = $this->send_email->process_email($email_data, $email_header,$email_from_user);
			if(!empty($result_email)){
				echo true;
			}
			exit;
		}
		function changeUserStatus(){
			$status = $this->request->getPost('status');
			$val = explode('-',$status);
			$status = $val[0];
			$id = $val[1];
			
			$data['val'] = array('status' => $val[0],'is_viewed' => 1);
			$data['cond'] = array('id' => $val[1]);
			$data['table'] = "user_register";
			$result = $this->Common_Model->updateData($data);
			if($status == "approval")
			{
				$selectData['fields'] ='*';
				$selectData['table'] ='user_register';
				$selectData['where'] = array('id' => $id);
				$selectData['format'] = 'row';
				$userDetail = $this->Common_Model->SelectData($selectData);
				if(empty($userDetail['quickbook_ref_id']) || $userDetail['quickbook_ref_id'] == 0)
				{
					$this->createToken();
					$this->Quickbook_Model->customerCreate($userDetail);
				}
				$selectEmailData['fields'] ='email_content,email_subject,email_from';
				$selectEmailData['table'] ='manage_emails_content';
				$selectEmailData['where'] = array('email_slug' => 'user_status');
				$selectEmailData['format'] = 'row';
				$user_status_content = $this->Common_Model->SelectData($selectEmailData);
				
				$to_email = $userDetail['email'];
				$to_email = explode(",",$to_email);
				$to_email = $to_email[0];
				$username = $userDetail['username'];
				$user_sub = $user_status_content['email_subject'];
				
				$user_formatted_content = str_replace('{USERNAME}',$username,$user_status_content['email_content']);
				$user_msg = $user_formatted_content;
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $user_msg,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $user_sub
				);
				$email_from = getEmailsDetail($user_status_content['email_from']);
				$email_from['smtp_pass'] = base64_decode($email_from['smtp_pass']);
				$result1 = $this->send_email->process_email($email_data, $email_header,$email_from);
			}
			
			echo $result;exit;
		}
		function userFilterListing()
		{
			$userType = $this->request->getPost('userType');
			
			$data['table'] = "user_register";
			if($userType == 'customers'){
				$data['where'] = "user_type IN ('affiliate', 'sub-affiliate')";
				} else if($userType == 'all') {
				$data['order_by'] = "id DESC";
				} else {
				$data['where'] = "user_type='".$userType."'";
			}
			
			$userDetails = $this->Common_Model->SelectData($data);
			$result = ' 
			<div class="table-responsive">
			<table id="example1" class="table table-bordered" cellspacing="0" width="100%">
			<thead>
			<tr> 
			<th>ID</th>
			<th>User Type</th>
			<th>User Name</th>
			<th>Name</th>
			<th>Email</th>
			<th>Status</th>
			<th>Created On</th>
			<th>Action</th>
			
			</tr></thead><tbody>';
			
			foreach ($userDetails  as  $value) {
				$not_approval = '';
				$approval = '';
				if($value['status'] == "not_approval"){
					$not_approval ='selected="selected"';
				}
				if ($value['status'] == "approval"){
					$approval ='selected="selected"';
				} 
				$user_type = "";
				if($value['user_type'] == "affiliate" || $value['user_type'] == "sub-affiliate"){
					$user_type = "Customer";
					} else {
					$user_type = $value['user_type'];
				}
				$row_class= "";
				if($value['is_viewed'] == 0){
					$row_class= "alert_cls";
				}
				$result .='<tr class ='.$row_class.'> 
				<td>'.$value['id'].'</td>
				<td>'.ucwords($user_type).'</td>
				<td>'.ucwords($value['username']).'</td>
				<td>'.ucwords($value['first_name']   .' '. $value['first_name']).'</td>
				<td>'.$value['email'].'</td>
				<td>
				<select id="new_status" name = "new_order_status" class="btn btn-info">
				<option value="not_approval-'.$value['id'].'"'.$not_approval.'">Un-Approved</option>
				<option value="approval-'.$value['id'].'"'.$approval.'">Approved</option>
				</select> 
				</td>
				<td>'.formatted_date($value['create_at_date']).'</td>
				<td><a href ="'.base_url().'admin/edit_user_name/'.$value['id'].'">Edit</a> ||<a href ="'.base_url().'admin/delete_user_name/'.$value['id'].'">Delete</a> ||<a href ="'.base_url().'admin/view_full_user_data/'.$value['id'].'">View</a> ||</td>
				
				</tr>';
				
			}
			$result .='</tbody>
			</table>
			
			</div>
			</div>';
			echo $result;
		}
		function userStatusFilterListing()
		{
			$userStatus = $this->request->getPost('userStatus');
			$data['table'] = "user_register";
			if($userStatus == "approved"){
				$data['where'] = array("status" => 'approval');
				} elseif($userStatus == "un-approved") {
				$data['where'] = array("status" => 'not_approval');
				} else {
				
			}
			$data['order_by'] = "id";
			$data['order_type'] = "DESC";
			$userDetails = $this->Common_Model->SelectData($data);
			//pr($this->db->last_query());
			$result = ' 
			<div class="table-responsive">
			<table id="example1" class="table table-bordered" cellspacing="0" width="100%">
			<thead>
			<tr> 
			<th>ID</th>
			<th>User Type</th>
			<th>User Name</th>
			<th>Name</th>
			<th>Email</th>
			<th>Status</th>
			<th>Created On</th>
			<th>Action</th>
			
			</tr></thead><tbody>';
			
			foreach ($userDetails  as  $value) {
				$not_approval = '';
				$approval = '';
				if($value['status'] == "not_approval"){
					$not_approval ='selected="selected"';
				}
				if ($value['status'] == "approval"){
					$approval ='selected="selected"';
				} 
				$row_class= "";
				if($value['is_viewed'] == 0){
					$row_class= "alert_cls";
				}
				$result .='<tr class ='.$row_class.'> 
				<td>'.$value['id'].'</td>
				<td>'.ucwords($value['user_type']).'</td>
				<td>'.ucwords($value['username']).'</td>
				<td>'.ucwords($value['first_name']   .' '. $value['first_name']).'</td>
				<td>'.$value['email'].'</td>
				<td>
				<select id="new_status" name = "new_order_status" class="btn btn-info">
				<option value="not_approval-'.$value['id'].'"'.$not_approval.'">Un-Approved</option>
				<option value="approval-'.$value['id'].'"'.$approval.'">Approved</option>
				</select> 
				</td>
				<td>'.formatted_date($value['create_at_date']).'</td>
				<td><a href ="'.base_url().'admin/edit_user_name/'.$value['id'].'">Edit</a> ||<a href ="'.base_url().'admin/delete_user_name/'.$value['id'].'">Delete</a> ||<a href ="'.base_url().'admin/view_full_user_data/'.$value['id'].'">View</a> ||</td>
				
				</tr>';
				
			}
			$result .='</tbody>
			</table>
			
			</div>
			</div>';
			echo $result;
		}
		function orderFilterListing()
		{
			$userType = $this->request->getPost('userType');
			$orderData['table'] = "my_orders as o"; 
 			$orderData['order_by'] = "o.id"; 
 			$orderData['order_type'] = "DESC"; 
 			if($userType != ''){
 	 			$orderData['where'] = array("u.user_type" => $userType); 
			}
 			$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
 			$orderData['fields'] = "o.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,u.user_type,u.email,o.is_viewed,o.created_at,o.cart_product_weight,o.order_amount,o.status,o.transaction_pro_id,o.mfg_comm,o.rep_comm";
			$userDetails = $this->Common_Model->SelectData($orderData);    
			$result = ' 
			<div class="table-responsive">
			<table id="example1" class="table table-bordered" cellspacing="0" width="100%">
			<thead><tr>
		    <th>Order ID</th>
		    <th>Customer Name</th> 
		    <th>Customer Type</th>
		    <th>Customer Email</th>
		    <th>Order Weight</th>
		    <th>Order Amount</th>
		    <th>Manufacturer Commission</th>
		    <th>Representative Commission</th>
		    <th>Order Status</th>
		    <th>Transaction ID</th>
		    <th>Order Date</th>
		    <th>Action</th>
			</tr></thead><tbody>';
			
			foreach ($userDetails  as  $value) {
				$processing = '';
				$paid = '';
				$pending = '';
				$completed = '';
				$cancelled = '';
				if($value['status'] == "PROCESSING"){
					$processing ='selected="selected"';
				}
				if ($value['status'] == "PAID"){
					$paid ='selected="selected"';
				} 
				if ($value['status'] == "PENDING"){
					$pending ='selected="selected"';
				} 
				if ($value['status'] == "CANCELLED"){
					$cancelled ='selected="selected"';
				} 
				if ($value['status'] == "COMPLETED"){
					$completed ='selected="selected"';
				} 
				$row_class= "";	  
				if($value['is_viewed'] == 0){
					$row_class= "alert_cls";
				}
				$replaceString = array('"',']','[');
				$result .='<tr class="'.$row_class.'"> 
				<td>'.$value['id'].'</td>
				<td>'.ucwords($value['name']).'</td>
				<td>'.ucwords($value['user_type']).'</td>
				<td>'.$value['email'].'</td>
				<td>'. str_replace('LBL',"lbs",str_replace($replaceString,'', $value['cart_product_weight'])).'</td>
				<td>'."$".$value['order_amount'].'</td>
				<td>'."$".$value['mfg_comm'].'</td>
				<td>'."$".$value['rep_comm'].'</td>
				<td>
				<select id="status" name = "order_status" class="btn btn-info">
				<option value="PROCESSING_'.$value['id'].'"'.$processing.'">PROCESSING</option>
				<option value="PAID_'.$value['id'].'"'.$paid.'">PAID</option>
				<option value="PENDING_'.$value['id'].'"'.$pending.'">PENDING</option>
				<option value="CANCELLED_'.$value['id'].'"'.$cancelled.'">CANCELLED</option>
				<option value="COMPLETED_'.$value['id'].'"'.$completed.'">COMPLETED</option>
				</select> 
				</td>
				<td>'.$value['transaction_pro_id'].'</td>
				<td>'.formatted_date($value['created_at']).'</td>
				<td><a href ="'.base_url().'admin/main_admin_view_full_order_details//'.$value['id'].'">View</a> || <a href ="'.base_url().'admin/warehouse_pick_list/'.$value['id'].'">Pick List</a> || <a href ="'.base_url().'admin/send_quickbook_order_data/'.$value['id'].'">Send-QB</a> || <a href ="'.base_url().'admin/admin_order_print/'.$value['id'].'">Print</a> || <a href ="'.base_url().'admin/order_delete/'.$value['id'].'" onclick ="return confirm("Are you sure you want to delete this order record?")">Delete</a> </td>
				
				</tr>';
				
			}
			$result .='</tbody>
			</table>
			
			</div>
			</div>';
			echo $result;
		}
		public function add_affiliate()
		{
			if ($this->session->get('logged_in.role') === 'representatives') {
				$headerData['title'] = "Add User";
				} else {
				$headerData['title'] = "Add Affiliate";
			}	
			$user_id = $this->session->get('logged_in')['userid'];
			$selectCata['fields'] ='username,user_type';
			$selectCata['table'] ='user_register';
			$selectCata['where'] =array('id'=>$user_id);
			$representatives= $this->Common_Model->SelectData($selectCata);
			$headerData['representatives'] =$representatives[0];
			
			$door_data = array();
			$selectData['fields'] ='id,name';
			$selectData['table'] ='catalogues';
			$catalogueData = $this->Common_Model->SelectData($selectData);
			foreach($catalogueData as $cat_data)
			{
				$selectData['fields'] ='*';
				$selectData['table'] ='cabinets_product';
				$selectData['where'] = array('cabinets_name' => 25,'catalogue'=> $cat_data['id']);
				$catalogueData = $this->Common_Model->SelectData($selectData);
				$door_data[$cat_data['name']] = $catalogueData;
			}
			$headerData['cabinets_catalogue'] = $door_data;
			
			$selectStatesData['fields'] ='state';
			$selectStatesData['table'] ='team_states';
			$statesData = $this->Common_Model->SelectData($selectStatesData);
			$headerData['states'] = $statesData;
			
			echo view('admin/teamcabinets/include/header.php',$headerData);
			echo view('admin/teamcabinets/include/sidebar.php');
			echo view('admin/teamcabinets/add_affiliate.php');
			echo view('admin/teamcabinets/include/footer.php');
		}
		public function sendEmail()
		{
			$user_sub = "Your order placed successfully.";
			
			$user_msg = 'Team Cabinets Dev Server';  			
			
			$email_data = array(
			'USER_DISPLAY_NAME' => ucwords("test"),
			'BODY_MESSAGE' => $user_msg,
			);
			$email_header = array(
			'to_email'  => "surjeet1@yopmail.com",
			'subject'   => $user_sub
			);
			$result = $this->send_email->process_email($email_data, $email_header);
			//print_r($result);die;
		}
		public function ajax_add_affiliate()
		{
			
			$door_fdata = array();
			$finalArr = "";
			if ($this->session->get('logged_in.role') === 'representatives') {
				$selectCataData['fields'] ='id,name';
				$selectCataData['table'] ='catalogues';
				$catalogueData = $this->Common_Model->SelectData($selectCataData);
				foreach($catalogueData as $cata_data)
				{
					$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25));
					$data_doors = $this->Common_Model->SelectData($selectData);
					foreach($data_doors as $key => $door_all)
					{
						$cata_data['name'] = str_replace(' ', '_', $cata_data['name']);
						$door_name = $door_all['label'];
						$door_name = str_replace(' ', '_', $door_name);
						$door_id = $cata_data['name']."_".$door_name;
						$door_value = $this->request->getPost($door_id);
						$catalogue_name = $this->request->getPost($door_all['id']);
						$door_point_factor_2[$door_name]  = $door_value;
						//$door_fdata[$catalogue_name]  = $door_point_factor_2;
					}
					$door_fdata[$cata_data['name']]	= array_reverse($door_point_factor_2);
				}
				$finalArr = json_encode($door_fdata);
				} else {
				$finalArr = "";
			}
			$rules = [
				'username' => [
					'label' => 'Username',
					'rules' => 'required|is_unique[user_register.username]',
				],
				'firstname' => [
					'label' => 'First Name',
					'rules' => 'required',
				],
				'lastname' => [
					'label' => 'Last Name',
					'rules' => 'required',
				],
				'usertype' => [
					'label' => 'User Type',
					'rules' => 'required',
				],
				'address' => [
					'label' => 'Address',
					'rules' => 'required',
				],
				'city' => [
					'label' => 'City',
					'rules' => 'required',
				],
				'county' => [
					'label' => 'County',
					'rules' => 'required',
				],
				'state' => [
					'label' => 'State',
					'rules' => 'required',
				],
				'zipcode' => [
					'label' => 'Zip Code',
					'rules' => 'required|min_length[5]|max_length[6]|is_numeric',
				],
				'cell_phone' => [
					'label' => 'Phone',
					'rules' => 'required|min_length[9]|max_length[10]|is_numeric',
				],
				'country' => [
					'label' => 'Country',
					'rules' => 'required',
				],
				'useremail' => [
					'label' => 'Email',
					'rules' => 'required|valid_email|is_unique[user_register.email]',
				]
			];
			//$this->validation->setError('username', 'This Username is already taken. Please try another.');
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}
			else
			{
				date_default_timezone_set("America/New_York");
				$now = date('Y-m-d H:i:s');
				$usertype = $this->request->getPost('usertype');
				$result = $this->Admin_Model->get_type_wise_point_factor($usertype);
				
				//$my_passwords = $this->randomPassword(10,1,"lower_case,upper_case,numbers,special_symbols");
				helper('text');
				$random_password = random_string('alnum',8);
				$special_char =random_char(2);
				$my_passwords = $random_password.''.$special_char;
				
				$username = $_POST['username'];
				$firstname = $_POST['firstname'];
				$lastname = $_POST['lastname'];
				$address = $_POST['address'];
				$city = $_POST['city'];
				$county = $_POST['county'];
				$state = $_POST['state'];
				$zipcode = $_POST['zipcode'];
				$country = $_POST['country'];
				$cell_phone = $_POST['cell_phone'];
				$useremail = $_POST['useremail'];
				$user_id = $this->session->get('logged_in')['userid'];
				$data = array(
				'user_type'=>$usertype,
				'username'=> $this->request->getPost('username'),
				'first_name'=>$this->request->getPost('firstname'),
				'last_name'=>$this->request->getPost('lastname'),
				'address'=>$this->request->getPost('address'),
				'city'=>$this->request->getPost('city'),
				'county'=>$this->request->getPost('county'),
				'country'=>$this->request->getPost('country'),
				'cell_phone'=>$this->request->getPost('cell_phone'),
				'state'=>$this->request->getPost('state'),
				'zipcode'=>$this->request->getPost('zipcode'),
				'email'=>$this->request->getPost('useremail'),
				'password'=>md5($my_passwords),
				'point_factor' => $result['0']->point_factor_percentage,
				'status'=>'not_approval',
				'create_at_date'=>$now,
				'parent_id'=>$user_id,
				'door_point_factor' => $finalArr	
				);
				//echo "<pre>";print_r($data);die;
				$this->db->table('user_register')->insert($data);
				$last_id = $this->db->insertID();
				
				$data2 = array('user_id'=>$last_id);
				$res= $this->db->table('manage_commissions')->insert($data2);
				$data3 = array(
				'user_id'=>$last_id,
				'user_name'=>$username,
				'pwd'=>md5($my_passwords),
				'role'=>$usertype	
				);
				$this->db->table('admin_login')->insert($data3);
				$lastID = $this->db->insertID();
				
				if($lastID){
					
					$url = base_url().'login';
					
					$selectData['fields'] ='email_content,email_subject,email_from';
					$selectData['table'] ='manage_emails_content';
					$selectData['where'] = array('email_slug' => 'affiliate_register_to_user');
					$selectData['format'] = 'row';
					$user_content = $this->Common_Model->SelectData($selectData);
					
					$selectData1['fields'] ='email_content,email_subject,email_from';
					$selectData1['table'] ='manage_emails_content';
					$selectData1['where'] = array('email_slug' => 'register_admin');
					$selectData1['format'] = 'row';
					$admin_content = $this->Common_Model->SelectData($selectData1);
					
					$to_email = $useremail;
					$user_sub = $user_content['email_subject'];
					$user_format_content = str_replace('{USERNAME}',$username,$user_content['email_content']);
					$user_format_content_2 = str_replace('{PARENT_USER}',$parent_name,$user_format_content);
					$user_format_content_3 = str_replace('{PASSWORD}',$my_passwords,$user_format_content_2);
					$user_formatted_content = str_replace('{URL}',$url,$user_format_content_3);
					$user_msg = $user_formatted_content;
					
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($username),
					'BODY_MESSAGE' => $user_msg,
					);
					$email_header = array(
					'to_email'  => $to_email,
					'subject'   => $user_sub
					);
					$email_from_user = getEmailsDetail($user_content['email_from']);
					$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header,$email_from_user);	
					
					$to_email = ADMIN_EMAIL;
					$user_sub = $admin_content['email_subject'];
					$admin_msg = $admin_content['email_content'];
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($username),
					'BODY_MESSAGE' => $admin_msg,
					);
					$email_header = array(
					'to_email'  => $to_email,
					'subject'   => $user_sub
					);
					$email_from_admin = getEmailsDetail($admin_content['email_from']);
					$email_from_admin['smtp_pass'] = base64_decode($email_from_admin['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header,$email_from_admin);
					
					$response ='success';
					echo json_encode($response);
					exit; 
				}
				
			}
		}
		
		/*public function randomPassword($length,$count, $characters)
			{   
			$symbols = array();
			$passwords = array();
			$used_symbols = '';
			$pass = '';
			
			// an array of different character types    
			$symbols["lower_case"] = 'abcdefghijklmnopqrstuvwxyz';
			$symbols["upper_case"] = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$symbols["numbers"] = '1234567890';
			$symbols["special_symbols"] = '!?~@#-_+<>[]{}';
			
			$characters = split(",",$characters); // get characters types to be used for the passsword
			foreach ($characters as $key=>$value) {
	        $used_symbols .= $symbols[$value]; // build a string with all characters
			}
			$symbols_length = strlen($used_symbols) - 1; //strlen starts from 0 so to get number of characters deduct 1
			
			for ($p = 0; $p < $count; $p++) {
	        $pass = '';
	        for ($i = 0; $i < $length; $i++) {
			$n = rand(0, $symbols_length); // get a random character from the string with all characters
			$pass .= $used_symbols[$n]; // add the character to the password string
	        }
	        $passwords[] = $pass;
			}
			
			return $passwords; // return the generated password
		}*/
		
		public function createToken()
		{	
			$this->Accesstoken_Model->getupdateAccessToken();	 
		}
		public function quickbook()
		{
			include APPPATH . 'ThirdParty/QBOConceptsTutorial-PHP-master/callback.php';  
		}
		
		public function change_password()
		{
			$headerData['title'] = "Change Password";
			echo view('admin/teamcabinets/include/header.php',$headerData);
			echo view('admin/teamcabinets/include/sidebar.php');
			echo view('admin/teamcabinets/change_password.php');
			echo view('admin/teamcabinets/include/footer.php');
		}
		
		public function password_check($pass)
		{
			if (preg_match('#[0-9]#', $pass)  && preg_match('/[A-Z]/', $pass) && preg_match('/[!@#$%^&*()\-_=+{};:,<.>§~]/', $pass)) {
				return TRUE;
			}
			$this->validation->setError('new_password', 'Password must contain 1 capital letter, 1 special character, and 1 numeric letter.');
			return; 
		}
		
		public function ajax_change_password()
		{
			$user_id = $this->session->get('logged_in')['userid'];
			$rules = [
				'new_password' => [
					'label' => 'Password',
					'rules' => [
						'required',
						'min_length[6]',
						[$this, 'password_check'] 
					],
				],
				'confirm_new_password' => [
					'label' => 'Confirm Password',
					'rules' => 'required|matches[new_password]',
				],
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				
				$new_password = md5($this->request->getPost('new_password'));
				$confirm_new_password = $this->request->getPost('confirm_new_password');
				
				$data['val'] = array('password' => $new_password);
				$data['cond'] = array('id' => $user_id);
				$data['table'] = "user_register";
				$result = $this->Common_Model->updateData($data);
				if($result == 1){
					$response = "success";
					} else {
					$response = "failed";
				}
				echo json_encode($response);
			}
			
		}
		public function taxcal($city)
		{
			// $this->load->model('Quickbook_Model');
			// $this->createToken();
			// return $this->Quickbook_Model->tax($city);
			$selectData['fields'] ='tax';
			$selectData['table'] ='sales_tax_counties';
			$selectData['where'] = array('counties' => $city);
			$selectData['format'] = 'row';
			$tax = $this->Common_Model->SelectData($selectData);
			$county_tax = $tax['tax'];
			if(!empty($county_tax) && $county_tax > 0){
				$final_county_tax = $county_tax;
				} else {
				$final_county_tax = 7;
			}
			return $final_county_tax;
		}
		
		public function change_logo()
		{
			
			$user_id = $this->session->get('logged_in')['userid'];
			
			$user_data = $this->Admin_Model->edit_select_user($user_id);
			
			$data['user_data'] = $user_data;
			
			$headerData['title'] = "Change Logo";
			echo view('admin/teamcabinets/include/header.php',$headerData);
			echo view('admin/teamcabinets/include/sidebar.php');
			echo view('admin/teamcabinets/change_logo.php',$data);
			echo view('admin/teamcabinets/include/footer.php');
		}
		
		public function ajax_change_logo(){
			
			$user_id = $this->session->get('logged_in')['userid'];
			
			$picture = 'no_image.jpg';
			$updated_image = 'no_image.jpg';
			if(!empty($_FILES['user_logo']['name'])){
				$file = $this->request->getFile('user_logo');
				$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
				$upload_path = 'assets/user_img/';
				if ($file->isValid() && !$file->hasMoved()) {
					$fileExtension = $file->getClientExtension();
					if (in_array(strtolower($fileExtension), $allowed_extensions)) {
							$fileName = $file->getName();
							if (file_exists($upload_path . '/' . $fileName)) {
								$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
							}

							if ($file->move($upload_path, $fileName)) {
								$updated_image = $fileName;
							} else {
								$errors['user_logo'] = "Failed to upload the file.";
								$response = ['status' => false, 'errors' => $errors];
								echo json_encode($response);
								exit;
							}
					} else {
							$errors['user_logo'] = "Only .JPG, .JPEG, .PNG, and .GIF files are allowed.";
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
					}
				}
			}
			$data_image =  $updated_image;
			
			if($updated_image =="no_image.jpg"){
				unset($data_image);
			}
			
			$data['val'] = array('image' => $data_image);
			$data['cond'] = array('id' => $user_id);
			$data['table'] = "user_register";
			$result = $this->Common_Model->updateData($data);
			if($result == 1){
				$response = "success";
				} else {
				$response = "failed";
			}
			echo json_encode($response);
			
		}
		/* Code start by RS for term and conditions (13-05-20)   */
		public function terms_and_conditions(){
			$data['term_data'] = $this->db->table('site_config')
                              ->select('option_value')
                              ->where('option_key', 'terms_and_conditions')
                              ->get()
                              ->getRow()
                              ->option_value;
			
			$data['term_data2'] = $this->db->table('site_config')
                               ->select('option_value')
                               ->where('option_key', 'ship_quote_terms_and_condition')
                               ->get()
                               ->getRow()
                               ->option_value;
			echo view('admin/include/header');
			echo view('ckeditor/ckeditor',$data);
			echo view('admin/include/footer');
		}
		
		public function update_terms_and_conditions(){
			
			$val = $this->request->getPost('term_data');
			$val_2 = $this->request->getPost('ship_quote_term_data');
			
			if(empty($val) && empty($val_2)){
				$this->session->setTempdata('err_msg_emp','The textarea field is required.',5);
				$this->session->setTempdata('err_msg_emp1','The textarea field is required.',5);
				return redirect()->to('admin/terms_and_conditions');
				} else if(empty($val)){
				$this->session->setTempdata('err_msg_emp','The textarea field is required.',5);
				return redirect()->to('admin/terms_and_conditions');
				} else if(empty($val_2)){
				$this->session->setTempdata('err_msg_emp1','The textarea field is required.',5);
				return redirect()->to('admin/terms_and_conditions');
				} else{
				$data['val'] = array('option_value' => $val);
				$data['cond'] = array('option_key' => 'terms_and_conditions');
				$data['table'] = "site_config";
				$result = $this->Common_Model->updateData($data);
				
				$data1['val'] = array('option_value' => $val_2);
				$data1['cond'] = array('option_key' => 'ship_quote_terms_and_condition');
				$data1['table'] = "site_config";
				$result1 = $this->Common_Model->updateData($data1);
				if($result == 1 && $result1 == 1){
					$this->session->setTempdata('err_msg','Data successfully saved',5);
					} else {
					$this->session->setTempdata('err_msg','Data not saved successfully',5);
				}
				return redirect()->to('admin/terms_and_conditions');
			}
		}
		/* Code end by RS for term and conditions (13-05-20)   */
		public function user_query(){
			
			$subject = $this->request->getPost('subject');
			$inputMessage = $this->request->getPost('message');
			$email = $this->session->get('logged_in')['email'];
			$username = $this->db->table('user_register') 
				->select('username')
				->where('email', $email) 
				->get() 
				->getRow()
				->username;  
			if(!empty($email)){
				$to_email = ADMIN_EMAIL;
				$selectData['fields'] ='email_content,email_subject,email_from';
				$selectData['table'] ='manage_emails_content';
				$selectData['where'] = array('email_slug' => 'user_query_to_admin');
				$selectData['format'] = 'row';
				$admin_content = $this->Common_Model->SelectData($selectData);
				$admin_sub = $admin_content['email_subject'];
				$admin_format_content = str_replace('{USERNAME}',$username,$admin_content['email_content']);
				$admin_format_content_2 = str_replace('{EMAIL}',$email,$admin_format_content);
				$admin_format_content_3 = str_replace('{QUERY}',$inputMessage,$admin_format_content_2);
				$admin_formatted_content = str_replace('{SUBJECT}',$subject,$admin_format_content_3);
				$admin_msg = $admin_formatted_content;
				$email_data = array(
				'USER_DISPLAY_NAME' => $username,
				'BODY_MESSAGE' => $admin_msg,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $admin_sub
				);
				$email_from_user = getEmailsDetail($admin_content['email_from']);
				$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
				$result_email = $this->send_email->process_email($email_data, $email_header,$email_from_user);
				if(!empty($result_email)){
					$response = ['status' => true];
					echo json_encode($response);
					exit();
					}else{
					$response = ['status' => false];
					echo json_encode($response);
					exit();
				}
			}	
		}
		
		public function loop_pro(){
			$dateTime = new \DateTime('NOW');
			
			$builder = $this->db->table('cabinets_product');
			$builder->select('*');
			$builder->where('cabinets_name !=', 25);
			$query = $builder->get();
			if ($query->getNumRows() > 0) {
				$result = $query->getResult();
				} else {
				return false;
			}
			foreach ($result as $res){
				$lastID = $res->id;
				$data = array(
				'label' => $res->label."_".$res->sku,
				'sku' => $res->sku,
				'cost' => $res->cost,
				'description' => ($res->description !="") ? $res->description : "This is test description",
				'manufacture_date' => ($res->manufacture_date !="") ? $res->manufacture_date :$dateTime,
				'quantity' => ($res->quantity > 0) ? $res->quantity : '10'
				);
				
				$this->createToken();
				$this->Quickbook_Model->inventory_create_all_data_shift($lastID, $data);
			}
			
			echo "done";
			
		}
		
		public function deactivate_all_products()
		{
			$rules = [
				'catalogue_id' => [
					'label' => 'Catalogue',
					'rules' => 'required'
				]
			];
			
			if (!$this->validate($rules)) {
				$errors = "Please select an catalogue.";
				$response = $errors;
				echo $response;
				exit;
				} else {
				$cata_id = $this->request->getPost('catalogue_id');
				$selectData['fields'] ='*';
				$selectData['table'] ='cabinets_product';
				if($cata_id == "all"){
					$selectData['where'] = 'cabinets_name != 25 AND status =1';
					} else {
					$selectData['where'] = 'cabinets_name != 25 AND status =1 AND catalogue ='.$cata_id;
				}
				$cabinetData = $this->Common_Model->SelectData($selectData);
				foreach($cabinetData as $alldata){
					$data = array(
					'id' => $alldata['id'],
					'label' => $alldata['label'],
					'cabinet_color' => $alldata['cabinet_color'],
					'description' => $alldata['description'],
					'cost' => $alldata['cost'],
					'sku' => $alldata['sku'],
					'quantity' => $alldata['quantity'] 
					);
					$quick_id = $alldata['quickbook_product_id'];
					sleep(1);
					$this->createToken();
					$result = $this->Quickbook_Model->inventory_update($quick_id, $data);
					$this->Admin_Model->delete_cabinets_product_data($data['id']);
				}
				/*$this->session->setTempdata('inactive_data','All Products are deleted successfully !',5);
				redirect('admin/import_product');*/
				$response = 1;
				echo $response;
				exit;
			}
		}
		
		/* start changes by rs (20-08-2020)*/
		
		public function import_product()
		{
			if ($this->session->get('logged_in'))
			{
				$headerData['title'] = "Import Cabinets CSV";
				$selectData['fields'] ='count(*) as total';
				$selectData['table'] ='cabinets_product';
				$selectData['where'] = 'cabinets_name != 25 AND status =1';
				$headerData['data']= $this->Common_Model->SelectData($selectData);
				$selectCata['fields'] ='*';
				$selectCata['table'] ='catalogues';
				$headerData['cata']= $this->Common_Model->SelectData($selectCata);
				if(isset($_POST["upload"]))
				{
					$rules = [
						'catalogue_id' => [
							'label' => 'Catalog',
							'rules' => 'required'
						],
						'file' => [
						'label' => 'File',
						'rules' => 'uploaded[file]|ext_in[file,csv]' 
						]
					];
					$cata_id = $this->request->getPost('catalogue_id');
					if (!$this->validate($rules)) {
						echo view('admin/include/header.php');
						echo view('admin/user_import.php',$headerData);
						echo view('admin/include/footer.php');
					} else {		
						$result_delete = $this->Import_model->deactivate_all_products_db($cata_id);
						if($result_delete == 1){
							$file = $_FILES['file']['tmp_name'];
							$handle = fopen($file, "r");
							$c = 1;
							while(($filesop = fgetcsv($handle)) !== false)
							{
								if($c>1 && $filesop[0] != "Door Colors")
								{
									$data[] = array(
									'catalogue' => isset($filesop[0]) ? $filesop[0] : " " ,
									'name' => isset($filesop[1]) ? $filesop[1] : " " ,
									'label' => isset($filesop[2]) ? $filesop[2] : " " ,
									'sku' => isset($filesop[3]) ? $filesop[3] : " " ,
									'cabinet_color' => isset($filesop[4]) ? $filesop[4] : " " ,
									'weight' => isset($filesop[5]) ? $filesop[5] : " " ,
									'cost' => isset($filesop[6]) ? $filesop[6] : " " ,
									'description' => isset($filesop[7]) ? $filesop[7] : " " ,
									'manufacture_date' => isset($filesop[8]) ? $filesop[8] : " " ,
									'image' => isset($filesop[9]) ? $filesop[9] : "" ,
									'quantity' => isset($filesop[10]) ? $filesop[10] : " ",
									'assemble_cost' => isset($filesop[11]) ? $filesop[11] : 0,
									'status' => 1
									);
								}
								$c = $c + 1;
							}
							if (is_array($data)) {
								$finalArr = array_chunk($data, 40);
								foreach($finalArr as $key => $val)
								{ 
									foreach($val as $k1 => $v2)
									{
										// return json_encode($v2);
										$builder = $this->db->table('catalogues');
										$builder->select('id');
										$builder->where('name', $v2['catalogue']);
										$res = $builder->get()->getRow();
										$cata_id = $res->id;
										$builder = $this->db->table('cabinets_name');
										$builder->select('id');
										$builder->where('cabinets_name', $v2['name']);
										$result = $builder->get()->getRow();
										$id = $result->id;
										unset($v2['name']);
										if($id)
										{
											$v2['catalogue'] = $cata_id;
											$v2['cabinets_name'] = $id;
											$v2['cost'] =  str_replace(",","",$v2['cost']);
											$this->Import_model->saverecords($v2);
											// $response = $this->Import_model->saverecords($v2);
											// $lastID = $response['lastID'];
											// $quickID = $response['quick_id'];
											// if($lastID != "Exists")
											// {
											// 	sleep(2);
											// 	$this->load->model('Quickbook_Model');
											// 	$this->createToken();
											// 	$this->Quickbook_Model->inventory_create($lastID, $v2);
											// }
											// else 
											// {
											// 	sleep(2);
											// 	$this->load->model('Quickbook_Model');
											// 	$this->createToken();
											// 	$this->Quickbook_Model->import_update_all_data($quickID, $v2);
											// }
										}
									}
								}
								$this->session->setTempdata('import_data','Cabinets CSV has been uploaded successfully !',5);
								return redirect()->to('admin/import_product');
							} else {
								dd('Expected array, got: ' . gettype($data));
							}
						}	
					}
				}	
				echo view('admin/include/header.php');
				echo view('admin/user_import.php',$headerData);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		
		public function export_page(){
			$export_table['fields'] ='*';
			$export_table['table'] ='catalogues';
			$export_cata['cata']= $this->Common_Model->SelectData($export_table);
			echo view('admin/include/header.php');
			echo view('admin/export_page.php',$export_cata);
			echo view('admin/include/footer.php');
		}
		
		
		public function export_product(){ 
			$catalog_id = $_POST['catalogue_id_for_export'];
			$usersData = $this->Import_model->getUserDetails($catalog_id);
			$export_table['fields'] ='*';
			$export_table['table'] ='catalogues';
			$export_cata['cata']= $this->Common_Model->SelectData($export_table);
			$export_cata['error_message']= "There is no data for this catalog."; 
			if($usersData == NULL){
				//$error_message = 
				echo view('admin/include/header.php');
				echo view('admin/export_page.php',$export_cata);
				echo view('admin/include/footer.php');
			}
			else{
				// $filename = 'Cabinets_details'.date('Ymd').'.csv'; 
				$filename = $usersData[0]['name'].'--'.date('Ymd').'.csv'; 
				// file name 
				// $filename = 'Cabinets_details'.date('Ymd').'.csv'; 
				header("Content-Description: File Transfer"); 
				header("Content-Disposition: attachment; filename=$filename"); 
				header("Content-Type: application/csv; ");
				
				// get data 
				//$usersData = $this->Import_model->getUserDetails();
				if(!empty($usersData)){
					// file creation 
					ob_clean();
					$file = fopen('php://output', 'w');
					$header = array("Catalog","Cabinet_section","Cabinet_label","SKU","Cabinet_color","Weight","Cost","Details","Manufacture_date","Image","Quantity","Assemble_cost"); 
					fputcsv($file, $header);
					foreach ($usersData as $key=>$line){ 
						fputcsv($file,$line); 
					}
					fclose($file); 
					exit; 
					} else {
					ob_clean();
					$file = fopen('php://output', 'w');
					$header = array("Catalog","Cabinet_section","Cabinet_label","SKU","Cabinet_color","Weight","Cost","Details","Manufacture_date","Image","Quantity","Assemble_cost"); 
					fputcsv($file, $header);
					fclose($file); 
					exit;
				}  
			} 
		}
		
		public function sampleCSV(){ 
			
			// file name 
			$filename = 'sample_csv_format.csv'; 
			header("Content-Description: File Transfer"); 
			header("Content-Disposition: attachment; filename=$filename"); 
			header("Content-Type: application/csv; ");
			
			// file creation 
			ob_clean();
			$file = fopen('php://output', 'w');
			$header = array("Catalog","Cabinet_section","Cabinet_label","SKU","Cabinet_color","Weight","Cost","Details","Manufacture_date","Image","Quantity","Assemble_cost"); 
			fputcsv($file, $header);
			fclose($file); 
			exit; 
		}
		
		public function contactUS(){ 
			$rules = [
				'user_name' => [
					'label' => 'Username',
					'rules' => 'required'
				],
				'user_email' => [
					'label' => 'Email',
					'rules' => 'required|valid_email'
				],
				'user_query' => [
					'label' => 'Query',
					'rules' => 'required'
				],
				'math_captcha' => [
					'label' => 'Math CAPTCHA',
					'rules' => [
						'required',
						[$this, 'check_math_captcha'] 
					],
				],
			];
			if (!$this->validate($rules)) {
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
				$config =array(
				'question_format' => 'numeric',
				'operation' => 'addition',
				'answer_format' => 'numeric'
				);
				$this->mathcaptcha->init($config);
		        $data_ques = $this->mathcaptcha->get_question();
				
                $response = ['status' => false, 'errors' => $errors, 'math_captcha_question'=>$data_ques];
				
                echo json_encode($response);
                exit;
				} else {
				
            	$user_name = $this->request->getPost('user_name');
            	$user_email = $this->request->getPost('user_email');
            	$user_query = $this->request->getPost('user_query');
				
            	$data = array(
				'user_name' =>$user_name,
				'user_email' =>$user_email,
				'user_query' =>$user_query,
				'created_at' =>date("Y-m-d h:i:s")
				);
				
            	$result = $this->Admin_Model->insert_user_query_data($data);
				
            	if($result == 1){
            		$to_email = ADMIN_EMAIL;
 		    		$selectData['fields'] ='email_content,email_subject,email_from';
					$selectData['table'] ='manage_emails_content';
					$selectData['where'] = array('email_slug' => 'contact_us');
					$selectData['format'] = 'row';
					$admin_content = $this->Common_Model->SelectData($selectData);
					
					$admin_sub = $admin_content['email_subject'];
					$admin_format_content = str_replace('{USERNAME}',$user_name,$admin_content['email_content']);
					$admin_format_content_2 = str_replace('{EMAIL}',$user_email,$admin_format_content);
					$admin_formatted_content = str_replace('{QUERY}',$user_query,$admin_format_content_2);
					$admin_msg = $admin_formatted_content;
					
					$email_data = array(
					'USER_DISPLAY_NAME' => ucwords($user_name),
					'BODY_MESSAGE' => $admin_msg,
					);
					$email_header = array(
					'to_email'  => $to_email,
					'subject'   => $admin_sub
					);
					$email_from_user = getEmailsDetail($admin_content['email_from']);
					$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
					$result = $this->send_email->process_email($email_data, $email_header,$email_from_user);	
				}
            	$response = 'success';
            	echo json_encode($response);
        		exit;
			}	
		}
		
		function check_math_captcha($str)
		{ 
			if ($this->mathcaptcha->check_answer($str))
			{
				return TRUE;
			}
			else
			{ 
				$this->validation->setError('math_captcha', 'Your answers is incorrect, please try again.');
				return; 
			}
		}
		
		public function contact_us_queries(){
			
			$data['title'] ="Contact Us Queries";
			if ($this->session->get('logged_in'))
			{
				$updatViewed = updateViewedModuleByAdmin('contact_us',"all");
				$result = $this->Admin_Model->get_all_user_queries();
				$data['all_user_queries'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/contact_us_queries.php',$data);
				echo view('admin/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
			
		}
		public function accordian_search()
		{
			if(!empty($_POST['affi_id'])){
				$data['affiliate_id'] = $_POST['affi_id'];
				} else {
				$data['affiliate_id'] = "";
			}
			echo view('admin/teamcabinets/accordian_data',$data); 
		}	
		
		/* catalogue functionality code */
		public function list_cabinets_catalogues(){
			
			$data['title'] = "Catalog";
			if ($this->session->get('logged_in'))
			{
				$selectData['fields'] ='*';
				$selectData['table'] ='catalogues';
				$selectData['where'] = array('status' => 1);
				$data['catalogues_data'] = $this->Common_Model->SelectData($selectData);
				echo view('admin/include/header.php',$data);
				echo view('admin/list_catalogues.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function save_catalogue(){
			
			$data['title'] = "Catalog";
			
			if ($this->session->get('logged_in'))
			{
				echo view('admin/include/header.php',$data);
				echo view('admin/add_catalogue.php',$data);
				echo view('admin/include/footer.php');
			} else {
				return redirect()->to('admin');
			}
		}
		public function catalogue_edit(){
			
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				
				$selectData['fields'] ='*';
				$selectData['table'] ='catalogues';
				$selectData['where'] = array('id' => $id);
				$selectData['format'] = 'row';
				$data['catalogue_data'] = $this->Common_Model->SelectData($selectData);
				echo view('admin/include/header.php');
				echo view('admin/edit_catalogue.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}  
		}
		
		public function catalogue_delete(){
			
			$id = $this->request->getUri()->getSegment(3);
			$update_data = array('status' => 0);
			$data['val'] = $update_data;
			$data['cond'] = array('id' => $id);
			$data['table'] = "catalogues";
			$result = $this->Common_Model->updateData($data);
			if($result == 1){
				$this->session->setTempdata('catalouge_delete','Your catalog is deleted successfully.',3);
				return redirect()->to('admin/list_cabinets_catalogues');
			}
			
		}
		
		public function catalogues_insert(){
			
			if ($this->session->get('logged_in'))
			{
				$errors = array();
				$catalogName = $this->request->getPost('catalogues_name_val');
				if(!empty($catalogName) && $catalogName!=""){	
					$selectData['fields'] ='*';
					$selectData['table'] ='catalogues';
					$selectData['format'] ='row';
					$selectData['where'] = array('name'=>$catalogName);
					$isCatalogExist = $this->Common_Model->SelectData($selectData);
					
					if(!empty($isCatalogExist) && $isCatalogExist['status'] ==1 ){
						$errors['catalogues_name_val'] = "This catalog name is already exists.";
					}
					} else {
					$errors['catalogues_name_val'] = "The Catalog Name field is required.";
				}	
				
				if(empty($_FILES['catalogue_image']['name'])){
					$errors['catalogue_image'] = "The Catalog Image field is required.";
				}
				if (!empty($errors) && $errors != "") {
					
					$response = ['status' => false, 'errors' => $errors];
					echo json_encode($response);
					exit;
				} else {
					if(!empty($_FILES['catalogue_image']['name']))
					{
					$file = $this->request->getFile('catalogue_image');
					$upload_path = 'assets/admin/catalogue_img/';
					$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
						if ($file->isValid() && !$file->hasMoved()) {
							if (in_array($file->getClientMimeType(), $allowed_types)) {
										$fileName = $file->getName();
								if (file_exists($upload_path . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
								}
								if ($file->move($upload_path, $fileName)) {
									$image = $fileName; 
								}
							}
						} else {
								$errors = [];
								$errors['catalogue_image'] = "Only .JPG,.JPEG and .PNG files are allowed.";			 
								$response = ['status' => false, 'errors' => $errors];
								echo json_encode($response);
								exit;
							}
					}
					
					$pdf ="";
					if(!empty($_FILES['catalogue_pdf']['name']))
					{
					$file = $this->request->getFile('catalogue_pdf');
					$upload_path = 'assets/admin/catalogue_img/';
					$allowed_types = ['application/pdf'];		
						if ($file->isValid() && !$file->hasMoved()) {
							if (in_array($file->getClientMimeType(), $allowed_types)) {
								$fileName = $file->getName();
								if (file_exists($upload_path . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
								}
								if ($file->move($upload_path, $fileName)) {
									$pdf = $fileName; 
								}
							}
						} else {
							$errors = [];
							$errors['catalogue_pdf'] = "Only PDF file is allowed.";	 
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}
					}
					
					$name = $this->request->getPost('catalogues_name_val');
					$image = isset($image) ? $image : "";
					$pdf = isset($pdf) ? $pdf : "";
					$is_stock_check = isset($_POST['is_stock_check']) ? 1 : 0;
					
					if(!empty($isCatalogExist)){
						$result = $this->db->table('catalogues')
										   ->where('id', $isCatalogExist['id'])
										   ->update([
											   'name' => $name,
											   'image' => $image,
											   'cata_pdf' => $pdf,
											   'is_stock_check' => $is_stock_check,
											   'status' => 1
										   ]);
					} else {
						$result = $this->db->table('catalogues')->insert([
							'name' => $name,
							'image' => $image,
							'cata_pdf' => $pdf,
							'is_stock_check' => $is_stock_check,
							'status' => 1
						]);
					}
					
					$response = "success";
					$this->session->setTempdata('catalouge_insert','Your catalog is added successfully.',3);
					echo json_encode($response);
					exit;	
				}		
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function catalogues_update(){
			
			if ($this->session->get('logged_in'))
			{	
				$errors =array();
				$isCatalogExist ="";
				$name = $this->request->getPost('update_catalogues_name_val');
				$cat_id = $this->request->getPost('update_catalogues_id');
				$old_name = $this->request->getPost('old_update_catalogues_name_val');
				if(empty($name) && $name == ""){
					$errors['update_catalogues_name_val'] = "This Catalog Name field is required.";
				}	
				if($name != $old_name)
				{
					$selectData['fields'] ='*';
					$selectData['table'] ='catalogues';
					$selectData['format'] ='row';
					$selectData['where'] = array('name'=>$name);
					$isCatalogExist = $this->Common_Model->SelectData($selectData);
					
					if(!empty($isCatalogExist) && $isCatalogExist['status'] ==1 ){
						$errors['update_catalogues_name_val'] = "This catalog name is already exists.";
					} 	
				}
				if (!empty($errors) && $errors != "") {
					$response = ['status' => false, 'errors' => $errors];
					echo json_encode($response);
					exit;
				} else
				{
					if(!empty($_FILES['update_catalogue_image']['name']))
					{	
					$file = $this->request->getFile('update_catalogue_image');
					$upload_path = 'assets/admin/catalogue_img/';
					$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
						if ($file->isValid() && !$file->hasMoved()) {
							if (in_array($file->getClientMimeType(), $allowed_types)) {
										$fileName = $file->getName();
								if (file_exists($upload_path . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
								}
								if ($file->move($upload_path, $fileName)) {
									$image = $fileName; 
								}
							}
						} else {
							$error = array();
							$errors['update_catalogue_image'] = "Only .JPG,.JPEG and .PNG files are allowed.";			 
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}
					}
					
					$pdf="";
					if(!empty($_FILES['update_catalogue_pdf']['name']))
					{
					$file = $this->request->getFile('update_catalogue_pdf');
					$upload_path = 'assets/admin/catalogue_img/';
					$allowed_types = ['application/pdf'];		
						if ($file->isValid() && !$file->hasMoved()) {
							if (in_array($file->getClientMimeType(), $allowed_types)) {
								$fileName = $file->getName();
								if (file_exists($upload_path . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
								}
								if ($file->move($upload_path, $fileName)) {
									$pdf = $fileName; 
								}
							}
						} else {
							$error = array();
							$errors['update_catalogue_pdf'] = "Only PDF file is allowed.";			 
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}
					}
					$image = !empty($image) ? $image : $this->request->getPost('old_catalogue_image');
					$pdf_new = !empty($pdf) ? $pdf : $this->request->getPost('old_catalogue_pdf');
					$is_stock_check = isset($_POST['is_stock_check']) ? 1 : 0;
					
					if(!empty($isCatalogExist) && $isCatalogExist['status'] == 0){
						$result2 = $this->db->table('catalogues')
											->where('id', $cat_id)
											->update(['status' => 0]);
						$result = $this->db->table('catalogues')
										   ->where('id', $isCatalogExist['id'])
										   ->update([
											   'name' => $name,
											   'image' => $image,
											   'cata_pdf' => $pdf_new,
											   'is_stock_check' => $is_stock_check,
											   'status' => 1
										   ]);
					} else {
						$result = $this->db->table('catalogues')
										   ->where('id', $cat_id)
										   ->update([
											   'name' => $name,
											   'image' => $image,
											   'cata_pdf' => $pdf_new,
											   'is_stock_check' => $is_stock_check
										   ]);
					}
					if($result == 1){
						$response = "success";
						$this->session->setTempdata('catalouge_update','Your catalog is updated successfully.',3);
					}
					echo json_encode($response);
					exit;	
				}		
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function select_catalogue()
		{   
    	    $title = "Select Catalog";
    	    $data['title'] = $title;
    		$affi_id = $this->request->getUri()->getSegment(3);
			if(!empty($affi_id)){
				$logged_user_id = $affi_id;
				} else {
				$logged_user_id = $this->session->get('logged_in')['userid'];
			}
			$data['catalogue_visibility'] = getVisibleCatalogForUser($logged_user_id);
	    	if ($this->session->get('logged_in')) {
			    $selectData['fields'] ='*';
				$selectData['table'] ='catalogues';
				$selectData['where'] =array('status'=>1);
				$data['catalogue_data'] = $this->Common_Model->SelectData($selectData);
				$data['aff_id'] =$affi_id;
				
				echo view('admin/teamcabinets/include/header.php',$data);
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/select_catalogue.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function insert_catalog_data()
		{
			
			$roomlabel = $_POST['roomlabel'];
			$roomlabel_id = $_POST['roomlabel_id'];
			$room_data_com = array_combine($roomlabel_id,$roomlabel);
			
			$room_arry = array();
			foreach($room_data_com as $key => $val)
			{	
				//$key = $key+1;
				$room_arry[$val] = array(
				'checkbox_val1' => $_POST['checkbox_val1'.$key.''],
				'checkbox_val2' => $_POST['checkbox_val2'.$key.''],
				'product_sku' => $_POST['product_sku'.$key.''],
				'product_weight' => $_POST['product_weight'.$key.''],
				'product_cost' => $_POST['product_cost'.$key.''],
				'product_quantity' => $_POST['product_quantity'.$key.''],
				'product_count_cost' => $_POST['product_count_cost1'.$key.''],
				'product_cabinets_id' => $_POST['product_cabinets_id'.$key.''],	
				'product_name' => $_POST['product_name'.$key.''],
				'product_ids' => $_POST['product_ids'.$key.''],
				'product_cabinets_color' => $_POST['product_cabinets_color'.$key.''],
				'product_tot_quantity' => $_POST['product_tot_quantity'.$key.''],
				'product_tot_price' => $_POST['product_tot_price'.$key.''],
				'product_actual_price' => $_POST['product_actual_price'.$key.''],
				'product_details' => $_POST['product_details'.$key.''],
				'add_pro_ids_room_wise' => $_POST['add_pro_ids_room_wise'.$key.''],
				'parent_door_price' => $_POST['parent_door_price'.$key.''],
				'parent_door_factor' => $_POST['parent_door_factor'.$key.''],
				'representative_door_price' => $_POST['representative_door_price'.$key.''],
				'representative_door_factor' => $_POST['representative_door_factor'.$key.''],
				'user_door_factor' => $_POST['user_door_factor'.$key.''],
				'sel_catalogue_name' => $_POST['sel_catalogue_name'.$key.''],
				'product_cabinets_description' => $_POST['product_cabinets_description'.$key.''],
				'product_assemble_cost' => $_POST['product_assemble_cost'.$key.''],
				'product_note' => isset($_POST['product_note'.$key.'']) ? $_POST['product_note'.$key.''] : "",				
				);
				$isStockCatalogue[$val] = $_POST['sel_catalogue_name'.$key.''];
			}
			$data = array(
			'user_id' => $this->session->get('logged_in')['userid'],
			'product_img_src' => $_POST['product_img_src'],
			'product_img_name' => $_POST['product_img_name'],
			'product_description_val' => $_POST['product_description_val'],
			'job_name' => $_POST['job_name'],
			'room_data' => json_encode($room_arry),
			'cart_product_weight' => $_POST['cart_product_weight'],
			'added_product_ids' => json_encode($_POST['add_product_ids']),
			'all_cart_total' => $_POST['all_cart_total'],
			'order_comment' => isset($_POST['order_comment']) ? $_POST['order_comment'] : "",
			'affiliate_id' => isset($_POST['affiliate_id']) ? $_POST['affiliate_id'] : "",
			'order_comment' => isset($_POST['order_comment']) ? $_POST['order_comment'] : "",
			'is_assemble' => ($_POST['assemble_cabinets_check'] == "" || $_POST['assemble_cabinets_check'] == NULL) ? 0 : $_POST['assemble_cabinets_check'],
			);
			if (!empty($this->session->get('affiliate_id'))) {
				$data['user_id'] = $this->session->get('affiliate_id');
				$data['affiliate_id'] = $this->session->get('logged_in')['userid'];
			}
			$selectData['fields'] ='id';
			$selectData['table'] ='cart_data';
			$selectData['where'] = array('user_id' => $data['user_id']);
			$userExists = $this->Common_Model->SelectData($selectData);
			if($userExists){
				$result = $this->db->table('cart_data')
                 ->where('user_id', $data['user_id'])
                 ->update($data);
			}
			else
			{	
				$result = $this->db->table('cart_data')->insert($data);
			}
			$isStockCheckTrue =0;
			foreach($isStockCatalogue as $kk => $vv) {
				foreach($vv as $kkk => $vvv) {
					$isStockCheck = isStockCheck($vvv);
					if($isStockCheck == 1){
						$isStockCheckTrue = 1;
					}
				}
			}
			echo $isStockCheckTrue;
		}
		
		public function get_door_colors(){	
			$catalouge_id = $this->request->getPost('catalouge');
			$selectDoorColors['fields'] ='label,id';
			$selectDoorColors['table'] ='cabinets_product';
			$selectDoorColors['where'] = array('cabinets_name' => 25, 'catalogue' => $catalouge_id);
			$doorColors = $this->Common_Model->SelectData($selectDoorColors);
			echo json_encode($doorColors);
			exit();
		}	
		
		/* catalogue functionality code */
		
		/*public function quickbook_res()
			{		
			include APPPATH . 'third_party/QBOConceptsTutorial-PHP-master/vendor/autoload.php';
			//require_once '/composer/autoload.php';
			use QuickBooksOnline\API\WebhooksService\WebhooksService;
			
			$payLoad = file_get_contents("php://input");
			
			// Your private webhook token
			$webhook_token = 'b9ad1ae5-1b97-44a3-bad4-983decc7c5c8';
			
			$verified = WebhooksService::verifyPayload($webhook_token, $payLoad, $_SERVER['HTTP_INTUIT_SIGNATURE']);
			
			if($verified)
			{
			// Decode the json sent
			$payLoad_data = json_decode($payLoad, true);
			
			$data = array(
			'response'=>$payLoad_data
			);
			$this->db->insert('quick_response',$data);
			
			// Loop through each company notification
			/*foreach ($payLoad_data['eventNotifications'] as $event_notification)
			{
			// Get the realmId (unique QBO user's company ID)
			$realmId = $event_noti['realmId'];
			// ...
			}
			}
			
			
			
		}*/
		
		/* start changes by rs (01-07-2020)*/
		
		public function calculate_county_tax(){
			$userCity = $this->request->getPost('county');
			if($userCity){
				$tax = $this->taxcal($userCity);
				} else {
				$tax = '0.00';
			}
			echo $tax;
			exit();	
		}
		
		public function delete_user_uploads(){
			$upload_file_id = $this->request->getUri()->getSegment(3);
			$builder = $this->db->table('user_uploads');
			$result = $builder->delete(['id' => $upload_file_id]);
			if($result == 1){
				$this->session->setTempdata('upload_file_delete','File is deleted successfully.',3);
				return redirect()->to("admin/list_user_download_file");
			} else {
				return redirect()->to("admin/dashboard");
			}
			
		}
		
		
		public function clear_cart(){
			$cat_delete_id = $this->request->getUri()->getSegment(3);	
			$cat_aff_id = $this->request->getUri()->getSegment(4);	
			if($this->request->getUri()->getSegment(4)){
				$cat_aff_id = $this->request->getUri()->getSegment(4);
				} else {
				$cat_aff_id = "";
			}
			$response="";
			if($this->session->get('logged_in')['affiliate_id'])
			{
				$user_id = $this->session->get('affiliate_id');
				$result = $this->db->table('cart_data')->delete(['user_id' => $user_id]);
				$response = $result;
			} 
			else
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$result = $this->db->table('cart_data')->delete(['user_id' => $user_id]);
				$response = $result;
				
			}
			if($response ==1){
				return redirect()->to("admin/insert_new_order/".$cat_delete_id."/".$cat_aff_id);
				} else {
				return redirect()->to("admin/teamcabinets_dashboard");
			}
		}
		
		public function catalog_pdf_view(){
			$catalog_id = $this->request->getUri()->getSegment(3);
			$aff_id = $this->request->getUri()->getSegment(4);
			$selectData['fields'] ='cata_pdf';
			$selectData['table'] ='catalogues';
			$selectData['where'] = array('id' => $catalog_id);
			$cataPdf = $this->Common_Model->SelectData($selectData);
			$title = "Catalog PDF View";
			$data['title'] = $title;
			$data['pdf'] = $cataPdf[0]['cata_pdf'];
			$data['aff_id'] = $aff_id;
			if ($this->session->get('logged_in'))
			{
				echo view('admin/teamcabinets/include/header.php',$data);
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/catalogue_pdf.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}
			
		}
		
		public function view_catalog_pdf_admin(){
			if ($this->session->get('logged_in'))
			{
				$catalog_id = $this->request->getUri()->getSegment(3);
				$selectData['fields'] ='cata_pdf';
				$selectData['table'] ='catalogues';
				$selectData['where'] = array('id' => $catalog_id);
				$cataPdf = $this->Common_Model->SelectData($selectData);
				$title = "Catalog PDF View";
				$data['title'] = $title;
				$data['catalog_name'] = $cataPdf[0]['cata_pdf'];
				echo view('admin/include/header.php',$data);
				echo view('admin/catalog_pdf_view.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}  
		}
		
		public function check_product_existence(){
			$selected_product_id = $this->request->getPost('cabinet_id');
			if (!empty($this->session->get('affiliate_id'))) {
				$user_id = $this->session->get('affiliate_id');
				} else {
				$user_id = $this->session->get('logged_in')['userid'];
			}
			$selectProductData['fields'] ='added_product_ids';
			$selectProductData['table'] ='cart_data';
			$selectProductData['where'] = array('user_id' => $user_id);
			$selectProductData['format'] = 'row';
			$addedProductData = $this->Common_Model->SelectData($selectProductData);
			$all_pro_ids = json_decode($addedProductData['added_product_ids']);
			
			if(!empty($all_pro_ids)){
				foreach($all_pro_ids as $key => $value){
					//print_r($value."---".$selected_product_id);
					if($value == $selected_product_id){
						$response = 1;
						echo $response;
						exit();
						} else {
						$response="not_exixts";
					}
				}
				echo $response;
				exit();	
				} else {
				echo "first_attempt";
				exit();
			}
			
		}
		
		public function order_list_csv_download(){
			
			// file name 
			$filename = 'Orders_list'.date('Ymd').'.csv'; 
			header("Content-Description: File Transfer"); 
			header("Content-Disposition: attachment; filename=$filename"); 
			header("Content-Type: application/csv; ");
			
			// get data 
			$ordersData = $this->Admin_Model->getAllOrderData();
			
			// file creation 
			if(!empty($ordersData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Order_id","Customer_name","Customer_type","Customer_email","Order_weight","Order_amount","Order_status	","Transaction_id","Order_date"); 
				fputcsv($file, $header);
				foreach ($ordersData as $key=>$line){ 
					$replaceString = array('"',']','[');	
					$orderRes = getOrderDetail($line['id']);
					$name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);	
					$email =  str_replace($replaceString,"",$orderRes[0]['bill_to_email']);	
					$weight = str_replace('LBL',"lbs",str_replace($replaceString,'', $line['cart_product_weight']));
					$amount = "$".number_format($line['order_amount'], 2);
					
					if($line['affiliate_id'] > 0){
						$userDetails =	getUserDetail($line['affiliate_id']);
						$user_type = ucwords($userDetails[0]->user_type);
					}else
					{
						$user_type = ucwords($line['user_type']);
					}
					$date = formatted_date($line['created_at']);
					$line_2 = array(
		   			'id'=>$line['id'],
		   			'name'=>$name,
		   			'user_type'=>$user_type,
		   			'email'=>$email,
		   			'weight'=>$weight,
		   			'amount'=>$amount,
		   			'status'=>$line['status'],
		   			'trans_id'=>$line['transaction_pro_id'],
		   			'order_date'=>$date
		   			);
					fputcsv($file,$line_2); 
				}
				fclose($file); 
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Order_id","Customer_name","Customer_type","Customer_email","Order_weight","Order_amount","Order_status	","Transaction_id","Order_date"); 
				fputcsv($file, $header);
				fclose($file); 
				exit; 
			}
			
		} 
		
		public function order_list_csv_download_for_user(){
			
			// file name 
			$filename = 'Orders_list'.date('Ymd').'.csv'; 
			header("Content-Description: File Transfer"); 
			header("Content-Disposition: attachment; filename=$filename"); 
			header("Content-Type: application/csv; ");
			
			// get data 
			$user_id = $this->session->get('logged_in')['userid'];
			$ordersData = $this->Admin_Model->get_all_orders_list($user_id);
			
			// file creation 
			if(!empty($ordersData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Order_id","Bill_name","Ship_name","Job_name","Order_amount","Order_status	","Transaction_id","Date"); 
				fputcsv($file, $header);
				foreach ($ordersData as $key=>$line){ 
					$bill_to_name = json_decode($line->bill_to_name);
					$ship_to_name = json_decode($line->ship_to_name);
					$job_name = json_decode($line->job_name);
					$amount = "$".number_format($line->order_amount,2);
					$date = formatted_date($line->created_at);
					$line_2 = array(
		   			'id' => $line->id,
		   			'bill_name'=>ucwords($bill_to_name['0']),
		   			'ship_name'=>ucwords($ship_to_name['0']),
					'job_name'=>ucwords($job_name['0']),
		   			'amount'=>$amount,
		   			'status'=>$line->status,
		   			'trans_id'=>$line->transaction_pro_id,
		   			'order_date'=>$date
		   			);
					fputcsv($file,$line_2); 
				}
				fclose($file); 
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Order_id","Bill_name","Ship_name","Job_name","Order_amount","Order_status	","Transaction_id","Date"); 
				fputcsv($file, $header);
				fclose($file); 
				exit; 
			}
			
		}
		
		public function list_quotes_for_admin()
		{    
			$data['title'] = "Users Quotes";
			if ($this->session->get('logged_in'))
			{	
				$result = $this->Admin_Model->get_all_quotes_data();
				$data['all_quote_list'] = $result;
				echo view('admin/include/header',$data);
				echo view('admin/view_all_quotes',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function view_admin_full_quote_data()
		{     
			$data['title'] = "View Quote";
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('quotes',$id);
				$result = $this->Admin_Model->get_all_quote_data($id);
				$data['quote_data'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/view_full_quote_data.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}	
		}
		
		public function admin_commissions_report_print()
		{
			$orderData['table'] = "my_orders as o"; 
			$orderData['order_by'] = "o.created_at"; 
			$orderData['order_type'] = "DESC"; 
			// $orderData['limit'] = "1"; 
			$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
			$orderData['fields'] = "o.id,o.mfg_comm,o.rep_comm,o.sub_aff_commission,o.aff_comm,o.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,o.created_at,o.order_amount,o.id";
			$data['users'] = $this->Common_Model->SelectData($orderData);
			echo view('admin/print_commission_report.php',$data);
		}
		
		public function export_commissions_report($data, $comm_per)
		{
			/*$orderData['table'] = "my_orders as o";
				$orderData['order_by'] = "o.created_at";
				$orderData['order_type'] = "DESC";
				// $orderData['limit'] = "1";
				$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
				$orderData['fields'] = "o.id,o.user_id,o.job_name,o.room_data,o.rep_comm,o.aff_comm,o.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,o.created_at,o.order_amount,o.id";
			$commissionData = $this->Common_Model->SelectData($orderData);*/
			$commissionData = $data;
			$filename = 'Commissions_Report_CSV'.date('Ymd').'.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// file creation
			//print_r($commissionData); die;
			if(!empty($commissionData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				if($_SESSION['logged_in']['role'] == "admin" || $_SESSION['logged_in']['role'] == "representatives"){
					$header =  array("Order_by","Customer_name","Invoice_number","Job_name","Invoice_date","Door_style","List_price (Multiplied with qty)","Customer's_point_factor","Customer's_cost","Affiliation","Affiliation_point_factor","Affiliation_cost","Affiliation_commission","Representative","Representative's_point_factor","Representative's_cost","Representative's_commission");
					} else {
					$header =  array("Order_by","Customer_name","Invoice_number","Job_name","Invoice_date","Door_style","List_price (Multiplied with qty)","Customer's_point_factor","Customer's_cost","Affiliation","Affiliation_point_factor","Affiliation_cost","Affiliation_commission");
				}
				fputcsv($file, $header);
				$old_invoice_id = "";
				$old_room_name = "";
				$total_order_rep_comm = 0;
				$total_order_aff_comm = 0;
				foreach($commissionData as $comm_data){
					$room_data = json_decode($comm_data['room_data']);
					$replaceString = array('"',']','[');
					$orderRes = getOrderDetail($comm_data['id']);
					$bill_name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);
					$job_name = json_decode($comm_data['job_name']);
					$parent_id = getUserDetail($comm_data['user_id']);
					$prop_name_full =  getUserDetail($comm_data['user_id']);
					$prop_name = $prop_name_full[0]->first_name." ".$prop_name_full[0]->last_name;
					if($parent_id[0]->parent_id != 4 && $parent_id[0]->user_type != "admin")
					{
						$parent_name = getUserDetail($parent_id[0]->parent_id);
						} else {
						$parent_name ="";
					}
					$representative_id = getUserDetail($parent_id[0]->parent_id);
					if($representative_id[0]->parent_id != 4 && $representative_id[0]->user_type != "admin")
					{
						$representative_name = getUserDetail($representative_id[0]->parent_id);
						} else {
						$representative_name ="";
					}
					foreach($comm_data['newAllProd'] as $color_name => $val){
						$val['parent_door_price'] = $val['parent_door_price'];
						$val['representative_door_price'] = $val['representative_door_price'];
						
						/*if(!empty($val['parent_door_price'])){
							$val['parent_door_price'] = $val['parent_door_price'] * $val['cabinet_quantity'];
							} else {
							$val['parent_door_price'] ="";
							}
							if(!empty($val['representative_door_price'])){
							$val['representative_door_price'] = $val['representative_door_price'] * $val['cabinet_quantity'];
							} else {
							$val['representative_door_price'] ="";
						}*/
						if($old_invoice_id == $comm_data['id']){
							$order_by = "";
							$customer_name ="";
							$invoice = "";
							$order_job_name = "";
							} else {
							$order_by = $bill_name;
							$customer_name = $prop_name;
							$invoice =  $comm_data['id'];
							$order_job_name = $job_name[0];
						}
						/*if($old_room_name == $room_name){
							$order_room_name = "";
							} else {
							$order_room_name = $room_name;
						}*/
						if($old_invoice_id == $comm_data['id']){
							$order_date = "";
							} else {
							$order_date = formatted_date($comm_data['created_at']);
						}
						$door_style = $color_name;
						//$door_qty = $val['cabinet_quantity'];
						$list_price = '$'.number_format($val['product_actual_price'],2);
						$customer_pf = $val['user_door_factor'];
						$customer_price = '$'.number_format($val['user_door_price'],2);
						if(empty($representative_name[0]) && empty($parent_name[0])){
							$total_comm = $val['user_door_price'] - $val['user_door_price'];
							$aff = "N/A";
							$aff_pf = "N/A";
							$aff_price ="N/A";
							$aff_comm ="N/A";
							$rep = $prop_name;
							$rep_pf = $val['user_door_factor'];
							$rep_price = '$'.number_format($val['user_door_price'],2);
							$rep_comm = '$'.number_format($val['user_door_price'] - $val['user_door_price'],2);
							} else if(empty($representative_name[0]) && !empty($parent_name[0])) {
							$total_comm = $val['user_door_price'] - $val['parent_door_price'];
							$aff = "N/A";
							$aff_pf = "N/A";
							$aff_price ="N/A";
							$aff_comm ="N/A";
							$rep = $parent_name[0]->first_name." ".$parent_name[0]->last_name;
							$rep_pf = $val['parent_door_factor'];
							$rep_price = '$'.number_format($val['parent_door_price'],2);
							$rep_comm = '$'.number_format($val['user_door_price'] - $val['parent_door_price'],2);
							} else {
							if(!empty($parent_name[0])){
								$total_aff_comm = $val['user_door_price'] - $val['parent_door_price'];
								$aff = $parent_name[0]->first_name." ".$parent_name[0]->last_name;
								$aff_pf = $val['parent_door_factor'];
								$aff_price ='$'.number_format($val['parent_door_price'],2);
								$aff_comm ='$'.number_format($val['user_door_price'] - $val['parent_door_price'],2);
								} else {
								$aff = "N/A";
								$aff_pf = "N/A";
								$aff_price ="N/A";
								$aff_comm ="N/A";
							}
							if(!empty($representative_name[0])){
								$total_comm = $val['parent_door_price'] - $val['representative_door_price'];
								$rep = $representative_name[0]->first_name." ".$representative_name[0]->last_name;
								$rep_pf = $val['representative_door_factor'];
								$rep_price = '$'.number_format($val['representative_door_price'],2);
								$rep_comm = '$'.number_format($val['parent_door_price'] - $val['representative_door_price'],2);
								} else {
								$rep = "N/A";
								$rep_pf = "N/A";
								$rep_price = "N/A";
								$rep_comm = "N/A";
							}
						}
						if($_SESSION['logged_in']['role'] == "admin" || $_SESSION['logged_in']['role'] == "representatives"){
							$all_data = array(
							'order_by'=> $order_by,
							'customer_name'=> $customer_name,
							'invoice_number'=>$invoice,
							'job_name'=> $order_job_name,
							'invoice_date'=> $order_date,
							'door_style'=> $door_style,
							'list_price'=> $list_price,
							'cust_pf'=> $customer_pf,
							'cust_cost'=> $customer_price,
							'aff'=> $aff,
							'aff_pf'=> $aff_pf,
							'aff_cost'=> $aff_price,
							'aff_comm'=> $aff_comm,
							'rep'=> $rep,
							'rep_pf'=> $rep_pf,
							'rep_cost'=> $rep_price,
							'rep_com'=> $rep_comm
							);
							} else {
							$all_data = array(
							'order_by'=> $order_by,
							'customer_name'=> $customer_name,
							'invoice_number'=>$invoice,
							'job_name'=> $order_job_name,
							'invoice_date'=> $order_date,
							'door_style'=> $door_style,
							'list_price'=> $list_price,
							'cust_pf'=> $customer_pf,
							'cust_cost'=> $customer_price,
							'aff'=> $aff,
							'aff_pf'=> $aff_pf,
							'aff_cost'=> $aff_price,
							'aff_comm'=> $aff_comm
							);
						}	
						$old_invoice_id = $comm_data['id'];
						//$old_room_name = $room_name;
						fputcsv($file,$all_data);
						$total_order_rep_comm = $total_order_rep_comm + $total_comm;
						$total_order_aff_comm = $total_order_aff_comm + $total_aff_comm;
					}
				}
				if($comm_per == "yes") {
					if($_SESSION['logged_in']['role'] == "admin" || $_SESSION['logged_in']['role'] == "representatives"){
						$all_data = array(
						'order_by'=> "",
						'customer_name'=> "",
						'invoice_number'=>"",
						'job_name'=> "",
						'invoice_date'=>"",
						'door_style'=>"",
						'list_price'=>"",
						'cust_pf'=>"",
						'cust_cost'=>"",
						'aff'=>"",
						'aff_pf'=>"",
						'aff_cost'=>"",
						'aff_comm'=>"",
						'rep'=>"",
						'rep_pf'=>"",
						'rep_cost'=>"Total Commission",
						'rep_com'=> '$'.number_format($total_order_rep_comm,2)
						);
						fputcsv($file,$all_data);
						} else {
						$all_data = array(
						'order_by'=> "",
						'customer_name'=> "",
						'invoice_number'=>"",
						'job_name'=> "",
						'invoice_date'=>"",
						'door_style'=>"",
						'list_price'=>"",
						'cust_pf'=>"",
						'cust_cost'=>"",
						'aff'=>"",
						'aff_pf'=>"",
						'aff_cost'=>"Total Commission",
						'aff_comm'=>'$'.number_format($total_order_aff_comm,2)
						);
						fputcsv($file,$all_data);
					}
				}	
				fclose($file);
				exit;
				return redirect()->to('admin/user_commissions_report');
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				if($_SESSION['logged_in']['role'] == "admin" || $_SESSION['logged_in']['role'] == "representatives"){
					$header =  array("Order_by","Customer_name","Invoice_number","Job_name","Invoice_date","Door_style","List_price (Multiplied with qty)","Customer's_point_factor","Customer's_cost","Affiliation","Affiliation_point_factor","Affiliation_cost","Affiliation_commission","Representative","Representative's_point_factor","Representative's_cost","Representative's_commission");
					} else {
					$header =  array("Order_by","Customer_name","Invoice_number","Job_name","Invoice_date","Door_style","List_price (Multiplied with qty)","Customer's_point_factor","Customer's_cost","Affiliation","Affiliation_point_factor","Affiliation_cost","Affiliation_commission");
				}
				fputcsv($file, $header);
				fclose($file);
				exit;
				return redirect()->to('admin/user_commissions_report');
			}
		}
		
		/*Export manage roles users functionality*/
		
		public function export_showroom_connetced_users_report()
		{ 
			// file name 
			$filename = 'Representative_Showroom_Connection'.date('Ymd').'.csv'; 
			header("Content-Description: File Transfer"); 
			header("Content-Disposition: attachment; filename=$filename"); 
			header("Content-Type: application/csv; ");
			
			// get data
			$result = $this->Admin_Model->get_representatives_user(); 
			
			$con_show = array();
			$showroom = array();
			
			foreach($result as $all_reps){
				$rep_id = $all_reps->id;
				
				$result5 = $this->Admin_Model->get_showroom_user_connect_to_rep($rep_id); 
				$showroom['show'] = $result5;
				
				foreach($showroom['show'] as $show_ids){
					$show_name = $show_ids['showroom_name'];
					$result6 = $this->Admin_Model->get_affi_user_connect_to_showroom($show_ids['showroom_id']);
					$con_show[$all_reps->username][$show_name] = $result6;
				}
				
			}
			
			$usersData = $con_show;
			// file creation 
			if(!empty($usersData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Representative","Showroom","Affiliate"); 
				fputcsv($file, $header);
				foreach ($usersData as $key=>$line){ 
					$rep = array('rep' => $key);
					fputcsv($file,$rep);
					foreach ($line as $key2=>$line2){ 
						$all_show = array(
		    			'rep_user' => ' ',
		    			'show' => $key2,
		    			'affi' => ''
		    			);
						fputcsv($file,$all_show);
						foreach ($line2 as $key3=>$line3){ 
							$all_affi = array(
			    			'rep_user' => ' ',
			    			'show' => '',
			    			'affi' => $line3['showroom_affi_name']
			    			);
							fputcsv($file,$all_affi); 
						} 
						
					} 
				}
				fclose($file); 
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Representative","Showroom","Affiliate"); 
				fputcsv($file, $header);
				fclose($file); 
				exit; 
			}   
		}
		
		public function export_dealer_connetced_users_report()
		{ 
			// file name 
			$filename = 'Representative_Dealer_Connection'.date('Ymd').'.csv'; 
			header("Content-Description: File Transfer"); 
			header("Content-Disposition: attachment; filename=$filename"); 
			header("Content-Type: application/csv; ");
			
			// get data
			$result = $this->Admin_Model->get_representatives_user(); 
			
			$con_dealer = array();
			$dealer = array();
			
			foreach($result as $all_reps){
				$rep_id = $all_reps->id;
				
				$result5 = $this->Admin_Model->get_dealer_user_connect_to_rep($rep_id); 
				$dealer['dealer'] = $result5;
				
				foreach($dealer['dealer'] as $dealer_ids){
					$dealer_name = $dealer_ids['dealer_name'];
					$result6 = $this->Admin_Model->get_affi_user_connect_to_dealer($dealer_ids['dealer_id']);
					$con_dealer[$all_reps->username][$dealer_name] = $result6;
				}
				
			}
			
			$usersData = $con_dealer;
			// file creation 
			if(!empty($usersData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Representative","Dealer","Affiliate"); 
				fputcsv($file, $header);
				foreach ($usersData as $key=>$line){ 
					$rep = array('rep' => $key);
					fputcsv($file,$rep);
					foreach ($line as $key2=>$line2){ 
						$all_show = array(
		    			'rep_user' => ' ',
		    			'show' => $key2,
		    			'affi' => ''
		    			);
						fputcsv($file,$all_show);
						foreach ($line2 as $key3=>$line3){ 
							$all_affi = array(
			    			'rep_user' => ' ',
			    			'show' => '',
			    			'affi' => $line3['dealer_affi_name']
			    			);
							fputcsv($file,$all_affi); 
						} 
						
					} 
				}
				fclose($file); 
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Representative","Dealer","Affiliate"); 
				fputcsv($file, $header);
				fclose($file); 
				exit; 
			}   
		}
		
		public function export_distributor_users_report()
		{ 
			// file name 
			$filename = 'Representative_Distributor_Connection'.date('Ymd').'.csv'; 
			header("Content-Description: File Transfer"); 
			header("Content-Disposition: attachment; filename=$filename"); 
			header("Content-Type: application/csv; ");
			
			// get data
			$result = $this->Admin_Model->get_representatives_user(); 
			
			$con_distri = array();
			$distri = array();
			
			foreach($result as $all_reps){
				$rep_id = $all_reps->id;
				
				$result5 = $this->Admin_Model->get_distributors_user_connect_to_rep($rep_id); 
				$distri['distri'] = $result5;
				
				foreach($distri['distri'] as $distri_ids){
					$distri_name = $distri_ids['distributors_name'];
					$result6 = $this->Admin_Model->get_affi_user_connect_to_distributors($distri_ids['distributors_id']);
					$con_distri[$all_reps->username][$distri_name] = $result6;
				}
				
			}
			
			$usersData = $con_distri;
			// file creation 
			if(!empty($usersData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Representative","Distributor","Affiliate"); 
				fputcsv($file, $header);
				foreach ($usersData as $key=>$line){ 
					$rep = array('rep' => $key);
					fputcsv($file,$rep);
					foreach ($line as $key2=>$line2){ 
						$all_show = array(
		    			'rep_user' => ' ',
		    			'show' => $key2,
		    			'affi' => ''
		    			);
						fputcsv($file,$all_show);
						foreach ($line2 as $key3=>$line3){ 
							$all_affi = array(
			    			'rep_user' => ' ',
			    			'show' => '',
			    			'affi' => $line3['distributors_affi_name']
			    			);
							fputcsv($file,$all_affi); 
						} 
						
					} 
				}
				fclose($file); 
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Representative","Distributor","Affiliate"); 
				fputcsv($file, $header);
				fclose($file); 
				exit; 
			}   
		}
		
		/*Export manage roles users functionality*/
		
		public function export_sess_unset()
		{     
			
			$this->session->remove('export_csv_sess');
			
		}
		
		
		public function export_csv_sess_for_rep_unset()
		{     
			$this->session->remove('export_csv_sess_for_rep');
			
		}
		
		public function thankyou_page()
		{
			$data['title'] = "Thankyou For Your Order.";
			$last_order_id = $this->request->getUri()->getSegment(3);
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_other_page_contents';
			$selectData['where'] =array('slug'=>'thankyou_page');
			$selectData['format'] = "row";
			$thanksPageData = $this->Common_Model->SelectData($selectData);
			$data['thanks_content'] = $thanksPageData;
			$data['last_order_id'] = $last_order_id;
			echo view('admin/teamcabinets/include/header.php',$data);
			echo view('admin/teamcabinets/include/sidebar.php');
			echo view('admin/teamcabinets/thankyou.php',$data);
			echo view('admin/teamcabinets/include/footer.php');
		}
		
		public function delete_multi_cabinets(){
			$data = json_decode(stripslashes($_POST['data']));
			$response = $this->Admin_Model->delete_multi_cabinets_product_data($data);
			if($response == 1){
				echo $response;
				exit;
			}
		}
		
		public function file_type_check()
		{
			$file = $_FILES['file']['tmp_name'];
			$ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
			$mimes = array('csv');
			if(empty($file))
			{
				$this->form_validation->set_message('file_type_check', 'Please select csv file.');
				return FALSE;
			}
			else 
			{
				if(in_array($ext,$mimes)){
					return true;
				}	
				else 
				{
					$this->form_validation->set_message('file_type_check', 'Only Csv file is allowed.');
					return FALSE; 
				}
			}	
		}
		
		/* Credit Card changes 08-02-2021 */	
		public function credit_card_charges()
		{
			$data['title'] = "Credit/Debit/ACH Charges";
			if ($this->session->get('logged_in'))
			{
				$selectData1['fields'] ='*';
				$selectData1['table'] ='site_config';
				$selectData1['where'] =array('option_key'=>'credit_card_charges');
				$selectData1['format'] = "row";
				$creditCardCharges = $this->Common_Model->SelectData($selectData1);
				
				$selectData2['fields'] ='*';
				$selectData2['table'] ='site_config';
				$selectData2['where'] =array('option_key' => 'ach_pay_charges');
				$selectData2['format'] = "row";
				$achCharges = $this->Common_Model->SelectData($selectData2);
				
				$selectData3['fields'] ='*';
				$selectData3['table'] ='site_config';
				$selectData3['where'] =array('option_key' => 'debit_card_charges');
				$selectData3['format'] = "row";
				$debitCardCharges = $this->Common_Model->SelectData($selectData3);
				
				$data['credit_data'] = $creditCardCharges;
				$data['ach_charges'] = $achCharges;
				$data['debit_data'] = $debitCardCharges;
				
				echo view('admin/include/header.php',$data);
				echo view('admin/credit_card_charges.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function update_credit_card_charges()
		{
			$rules = [
				'credit_card_charges' => [
					'label' => 'Credit Card Charges',
					'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[101]'
				],
				'debit_card_charges' => [
					'label' => 'Debit Card Charges',
					'rules' => 'required|numeric'
				],
				'ach_pay_charges' => [
					'label' => 'ACH Charges',
					'rules' => 'required|numeric'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				$update_data = array('option_value' => $_POST['credit_card_charges']);
				$data['val'] = $update_data;
				$data['cond'] = array('option_key' => 'credit_card_charges');
				$data['table'] = "site_config";
				$result = $this->Common_Model->updateData($data);
				
				$update_data2 = array('option_value' => $_POST['ach_pay_charges']);
				$data2['val'] = $update_data2;
				$data2['cond'] = array('option_key' => 'ach_pay_charges');
				$data2['table'] = "site_config";
				$result2 = $this->Common_Model->updateData($data2);
				
				$update_data3 = array('option_value' => $_POST['debit_card_charges']);
				$data3['val'] = $update_data3;
				$data3['cond'] = array('option_key' => 'debit_card_charges');
				$data3['table'] = "site_config";
				$result3 = $this->Common_Model->updateData($data3);
				$response = 'success';
			}
			$this->session->setTempdata('credit_card_update','Your charges is updated successfully.',5);
			echo json_encode($response);
		}	
		
		public function credit_length_check()
		{
			$val = $_POST['credit_card_charges'];
			if($val > 100)
			{
				$this->form_validation->set_message('credit_length_check', 'Value should not be greater then 100.');
				return FALSE;
				} else if($val < 0){
				$this->form_validation->set_message('credit_length_check', 'Value should not be less then 0.');
				return FALSE;
			}
			else 
			{
				return TRUE;
			}	
		}
		/* Credit Card changes 08-02-2021 */
		
		/* changes for shipping quote*/
		
		public function list_shipping_quotes()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$result = $this->Admin_Model->get_shipping_quote_data($user_id);
				$data['all_quote_list'] = $result;
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_shipping_quotes.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function view_shipping_quote_details()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_all_shipping_quote_data($id);
				if(!empty($result)){
					$data['quote_data'] = $result;
					echo view('admin/teamcabinets/include/header.php');
					echo view('admin/teamcabinets/include/sidebar.php');
					echo view('admin/teamcabinets/view_shipping_quote_data.php',$data);
					echo view('admin/teamcabinets/include/footer.php');
					} else {
					return redirect()->to('admin/list_shipping_quotes');
				}
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function delete_shipping_quote()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$data['id'] = $id;
				$data['table'] = "my_shipping_quotes";
				$result = $this->Common_Model->deleteData($data);
				if($result == 1){
					$this->session->setTempdata('quote_delete_msg','Your shipping quote has been deleted successfully.',5);
					} else {
					$this->session->setTempdata('quote_delete_msg','Please try again.',5);
				}
				return redirect()->to('admin/list_shipping_quotes');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function list_shipping_quotes_for_admin()
		{
			$data['title'] = "Users Shipping Quotes";
			if ($this->session->get('logged_in'))
			{
				$result = $this->Admin_Model->get_admin_shipping_quotes_data();
				$data['all_quote_list'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/view_all_admin_shipping_quotes.php',$data);
				echo view('admin/include/footer.php');
			}else{
				return redirect()->to('admin');
			}
		}
		public function view_admin_full_shipping_quote_data()
		{
			$data['title'] = "View Shipping Quote";
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('shipQuote',$id);
				$result = $this->Admin_Model->get_admin_all_ship_quote_data($id);
				$data['quote_data'] = $result;
				echo view('admin/include/header.php',$data);
				echo view('admin/view_full_admin_ship_quote_data.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function update_shipping_cost_for_user_quote()
		{
			$rules = [
				'miscellaneous_charges' => [
					'label' => 'Miscellaneous Charges',
					'rules' => 'is_numeric',
				],
				'total_pallets_for_order' => [
					'label' => 'Pallets Number',
					'rules' => 'required|is_numeric',
				],
				'delivery_cost_for_order' => [
					'label' => 'Delivery Cost',
					'rules' => 'required|is_numeric',
				],
				'liftgate_cost_for_order' => [
					'label' => 'Liftgate Cost',
					'rules' => 'required|is_numeric',
				],
				'unload_cost_for_order' => [
					'label' => 'Unload Cost',
					'rules' => 'required|is_numeric',
				],
			];
			if (!$this->validate($rules)) {
				$errors = [];
				foreach ($this->request->getPost() as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				$date = date("Y-m-d h:i:s");
				$update_data = array(
				'order_shipping_cost' => 0,
				'is_shipping_updated' => 1,
				'complitation_date' => $date,
				'total_pallets' => $_POST['total_pallets_for_order'],
				'delivery_cost' => $_POST['delivery_cost_for_order'],
				'liftgate_cost' => $_POST['liftgate_cost_for_order'],
				'unload_cost' => $_POST['unload_cost_for_order'],
				'miscellneous_charges' => $_POST['miscellaneous_charges'],
				);
				$data['val'] = $update_data;
				$data['cond'] = array('id' => $_POST['shipping_quote_id']);
				$data['table'] = "my_shipping_quotes";
				$result = $this->Common_Model->updateData($data);
				
				$selectData1['fields'] ='*';
				$selectData1['table'] ='my_shipping_quotes';
				$selectData1['where'] =array('id' => $_POST['shipping_quote_id']);
				$selectData1['format'] = "row";
				$ship_quote_data = $this->Common_Model->SelectData($selectData1);
				$ship_quote_data['ship_quote_id'] = $_POST['shipping_quote_id'];
				$email_data1['email_data'] = $ship_quote_data;
				
				$to_email = $ship_quote_data['ship_to_email'];
				
				$selectData1['fields'] ='email_content,email_subject,email_from';
				$selectData1['table'] ='manage_emails_content';
				$selectData1['where'] = array('email_slug' => 'shipping_quote_req_to_user');
				$selectData1['format'] = 'row';
				$ship_user_content = $this->Common_Model->SelectData($selectData1);
				$content = view('admin/teamcabinets/email_template/email_shipping_quote_data.php',$email_data1);
				$user_format_content = str_replace('{USERNAME}',$ship_quote_data['ship_to_name'],$ship_user_content['email_content']);
				$user_formatted_content = str_replace('{CONTENT}',$content,$user_format_content);
				$user_msg = $user_formatted_content;
				$user_sub = $ship_user_content['email_subject'];
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $user_msg,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $user_sub
				);
				$email_from_user = getEmailsDetail($ship_user_content['email_from']);
	        	$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
				$result_email = $this->send_email->process_email($email_data, $email_header,$email_from_user);
				if($result_email['state'] == 1){;
					$response = 'success';
					} else {
					$response = 'fail';
				}
			}
			$this->session->setTempdata('shipping_charges_saved','Shipping quote updated successfully.',5);
			echo json_encode($response);
		}
		
		public function insert_shipping_quote_data(){
			$data= array(
			'user_id' => $_POST['user_id'],
			'bill_to_name' => $_POST['bill_to_name'],
			'bill_to_address' => $_POST['bill_to_address'],
			'bill_to_email' => $_POST['bill_to_email'],
			'bill_to_phone' => $_POST['bill_to_phone'],
			'ship_to_city' => $_POST['ship_to_city'],
			'ship_to_county' => $_POST['ship_to_county'],
			'ship_to_country' => $_POST['ship_to_country'],
			'ship_to_zipcode' => $_POST['ship_to_zipcode'],
			'ship_to_state' => $_POST['ship_to_state'],
			'ship_to_name' => $_POST['ship_to_name'],
			'ship_to_address' => $_POST['ship_to_address'],
			'ship_to_email' => $_POST['ship_to_email'],
			'ship_to_phone' => $_POST['ship_to_phone'],
			'product_img_src' => $_POST['product_img_src'],
			'product_img_name' => $_POST['product_img_name'],
			'inventory_val' => $_POST['inventory_val'],
			'product_description_val' => $_POST['product_description_val'],
			'room_data' => $_POST['room_arry'],
			'cart_product_weight' => $_POST['cart_product_weight'],
			'all_cart_total' => $_POST['all_cart_total'],
			'job_name' => $_POST['job_name'],
			'order_comment' => $_POST['order_comment'],
			'affiliate_id' => $_POST['affiliate_id'],
			'quote_name' => $_POST['quote_name'],
			'shipping_quote_id' => $_POST['shipping_quote_id'],
			'is_assemble' => $_POST['is_assemble'],
			'is_shipping_quote' => $_POST['is_shipping_quote'],
			'order_shipping_cost' => $_POST['order_shipping_cost'],
			'rep_id' => $_POST['rep_id'],
			'parent_id' => $_POST['parent_id'],
			'is_edit_stock' => $_POST['is_edit_stock'],
			'stock_check_id' => $_POST['shipping_quote_id'],
			'shipping_charges_arr' => $_POST['shipping_charges_arr'],
			'stock_check_shipping_type' => $_POST['stock_check_shipping_type'],
			);
			$last_cata_id = $_POST['last_cata_name'];
			if($data['is_edit_stock'] == 1){
				$this->session->set('cart_data', $data);
				return redirect()->to('admin/cart_checkout_product');
				} else {
				$this->session->set('quote_data',$data);
				return redirect()->to('admin/insert_new_order/'.$last_cata_id);
			}
		}
		
		public function delete_admin_shipping_quote_data(){
			$id = $this->request->getUri()->getSegment(3);
			$data['id'] = $id;
			$data['table'] = "my_shipping_quotes";
			$result = $this->Common_Model->deleteData($data);
			if($result == 1){
				$this->session->setTempdata('ship_quote_delete_msg','Shipping quote has been deleted successfully.',5);
				} else {
				$this->session->setTempdata('ship_quote_delete_msg','Please try again.',5);
			}
			return redirect()->to('admin/list_shipping_quotes_for_admin');
		}
		
		/* changes for shipping quote*/
		
		/* changes for sales tax management*/
		
		public function sales_tax_management_admin(){
			
			$data['title'] = "Sales Tax Management";
			if ($this->session->get('logged_in'))
			{
				$selectData2['fields'] ='*';
				$selectData2['table'] ='sales_tax_counties';
				$counties = $this->Common_Model->SelectData($selectData2);
				$data['counties'] = $counties;
				echo view('admin/include/header.php',$data);
				echo view('admin/sales_tax_list.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}
			
		}
		
		public function sales_tax_edit(){
			
			$data['title'] = "Sales Tax Management";
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);	
				$selectData1['fields'] ='*';
			    $selectData1['table'] ='sales_tax_counties';
				$counties = $this->Common_Model->SelectData($selectData1);
				
				$selectData2['fields'] ='*';
				$selectData2['table'] ='sales_tax_counties';
				$selectData2['where'] =array('id' => $id);
				$selectData2['format'] ='row';
				$county_data = $this->Common_Model->SelectData($selectData2);
				
				$data['county_data'] = $county_data;
				$data['counties'] = $counties;
				echo view('admin/include/header.php',$data);
				echo view('admin/sales_tax_management.php',$data);
				echo view('admin/include/footer.php');
			}
			else
			{
				return redirect()->to('admin');
			}
			
		}
		
		public function updateUserCountiesTax()
		{
			$rules = [
				'county' => [
					'label' => 'County',
					'rules' => 'required'
				],
				'state' => [
					'label' => 'State',
					'rules' => 'required'
				],
				'sales_tax_amount' => [
					'label' => 'Sales Tax Amount',
					'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[101]'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				$county_id = $this->request->getPost('county');
				$state_id = $this->request->getPost('state');
				$tax = $this->request->getPost('sales_tax_amount');
				
				$data1 = array('tax'=>$tax);
				$data['val'] = $data1;
				$data['cond'] = array('id' => $county_id,'state_id'=>$state_id);
				$data['table'] = "sales_tax_counties";
				$result = $this->Common_Model->updateData($data);
				$this->session->setTempdata('sales_tax_saved','Your sales tax has been updated successfully.',5);
				$response = 'success';
				echo json_encode($response);
			}	
			
		}
		
		public function sales_tax_length_check()
		{
			$val = $_POST['sales_tax_amount'];
			if($val > 100)
			{
				$this->form_validation->set_message('sales_tax_length_check', 'Value should not be greater then 100.');
				return FALSE;
				} else if($val < 0){
				$this->form_validation->set_message('sales_tax_length_check', 'Value should not be less then 0.');
				return FALSE;
			}
			else 
			{
				return TRUE;
			}	
		}
		
		/* changes for sales tax management*/
		
		
		/* changes for state and couty management */
		
		public function getUserCounties()
		{
			$state = $this->request->getPost('state');
			$type =  $this->request->getPost('type');
			
			if($type == "update"){
				$county = "update_county";
				} else {
				$county ="county";
			}
			
			$selectData['fields'] ='id';
			$selectData['table'] ='team_states';
			$selectData['where'] = array('state' => $state);
			$selectData['format'] = 'row';
			$state_id = $this->Common_Model->SelectData($selectData);
			if($state == "Florida"){
				$selectData1['fields'] ='counties';
				$selectData1['table'] ='sales_tax_counties';
				$selectData1['where'] = array('state_id' => $state_id['id']);
				$counties = $this->Common_Model->SelectData($selectData1);
				
				$html ="<select id='".$county."' name = '".$county."' class='form-control'><option value=''>--Select Your County--</option>";
				foreach($counties as $counties_val){ 
					$html .=	"<option value='".$counties_val['counties']."'>".$counties_val['counties']."</option>";		
				}
				$html .="</select>";
				$html .="<div class='err' style='color: red;'></div>";
				} else {
				$html ="<input type='text' name='".$county."' id='".$county."' class='form-control'  value ='' />";
				$html .="<div class='err' style='color: red;'></div>";
			}
			echo $html;
			
		}
		
		public function getUserCountiesCartPage()
		{
			$state = $this->request->getPost('state');
			$type = $this->request->getPost('type');
			
			if($type == "bill_to"){
				$county = "bill_to_county";
				} else {
				$county ="ship_county";
			}
			
			$selectData['fields'] ='id';
			$selectData['table'] ='team_states';
			$selectData['where'] = array('state' => $state);
			$selectData['format'] = 'row';
			$state_id = $this->Common_Model->SelectData($selectData);
			if($state == "Florida"){
				$selectData1['fields'] ='counties';
				$selectData1['table'] ='sales_tax_counties';
				$selectData1['where'] = array('state_id' => $state_id['id']);
				$counties = $this->Common_Model->SelectData($selectData1);
				
				$html ="<select id='".$county."' name = '".$county."' class='form-control'><option value=''>--Select Your County--</option>";
				foreach($counties as $counties_val){ 
					$html .=	"<option value='".$counties_val['counties']."'>".$counties_val['counties']."</option>";		
				}
				$html .="</select>";
				$html .="<div class='err' style='color: red;'></div>";
				} else {
				$html ="<input type='text' name='".$county."' id='".$county."' class='form-control'  value ='' />";
				$html .="<div class='err' style='color: red;'></div>";
			}
			echo $html;
			
		}
		
		public function getUserCountiesTax()
		{
			$county = $this->request->getPost('county');
			
			$selectData['fields'] ='tax';
			$selectData['table'] ='sales_tax_counties';
			$selectData['where'] = array('id' => $county);
			$selectData['format'] = 'row';
			$tax = $this->Common_Model->SelectData($selectData);
			echo $tax['tax'];
			
		}
		
		/* changes for state and couty management */
		
		
		/* Commission report delete */
		
		public function commission_order_delete($id = NULL){
			$data['val'] = array('state' => 0);
			$data['cond'] = array('id' => $id);
			$data['table'] = "my_orders";
			$result = $this->Common_Model->updateData($data);
			if($result == 1){
				$this->session->setTempdata('order_delete_msg','Your order deleted successfully.',5);
				return redirect()->to('admin/user_commissions_report');
				} else {
				$this->session->setTempdata('order_delete_msg','',5);
			}
		}
		
		/* Commission report delete */
		
		
		/* Admin Saving Report (exclude commssion,sales tax, other payment charges) */
		
		public function admin_saving_report()
		{
			$wednesday = date("Y-m-d", strtotime("last Wednesday"));
			$wednesdayTimestamp = strtotime($wednesday);
			$wednesday = date('W', $wednesdayTimestamp) == date('W') ? date("Y-m-d", 	$wednesdayTimestamp - 7 * 86400) : $wednesday;
			$last_thursday = date('Y-m-d', strtotime('-6 days', strtotime($wednesday)));
			
			$data['title']="Tax/Commission/Shipping Totals";
			if ($this->session->get('logged_in'))
			{
				$comm_data = $this->Admin_Model->get_all_saving_report();
				$orders = $this->commission_report_formatted_data($comm_data);
				$data['orders'] = $orders;
				
				$representatives = $this->Admin_Model->get_all_user_except_admin();
				$data['representatives'] = $representatives;
				
				$selected_range = array(
				'from' =>$last_thursday,
				'to' =>$wednesday
				);
				$data['selected_range'] = $selected_range;
				
				if (isset($_POST['btn_search']))
				{
					$rep = $this->request->getPost('all_reps');
					$range_type = $this->request->getPost('sel_date');
					$from_date = $this->request->getPost('from_date');
					$to_date = $this->request->getPost('to_date');
					$rules = [
						'all_reps' => [
							'label' => 'Representative',
							'rules' => 'required'
						],
						'sel_date' => [
							'label' => 'Date',
							'rules' => 'required'
						],
					];
					if($range_type == "select_range"){
						$rules = array_merge($rules, [
							'from_date' => [
								'label' => 'From Date',
								'rules' => 'required'
							],
							'to_date' => [
								'label' => 'To Date',
								'rules' => 'required'
							],
						]);
						if($from_date > $to_date){
							$rules = array_merge($rules, [
								'hidden_date_field' => [
								'label' => 'To',
								'rules' => 'required'
								]
							]);
						}
					} 
					
					if (!$this->validate($rules)) {
						if($range_type == "select_range"){
							$data['sub_frm']	 ='search';
						}
						
						echo view('admin/include/header',$data);
						echo view('admin/admin_saving_report',$data);
						echo view('admin/include/footer');
					} else { 
						$rep = isset($rep) ? $rep : 'all';
						$range_type = isset($range_type) ? $range_type : '';
						if(!empty($from_date)){
							$sec = strtotime($from_date);
							$from_date = date ("Y-m-d", $sec);
							} else {
							$from_date = "";
						}
						if(!empty($to_date)){
							$sec = strtotime($to_date);
							$to_date = date ("Y-m-d", $sec);
							} else {
							$to_date = "";
						}
						$param = array(
						'rep' => $rep,
						'date_type' => $range_type,
						'from_date' => $from_date,
						'to_date' => $to_date
						);
						$comm_data = $this->Admin_Model->get_selected_saving_report($param);
						$orders = $this->commission_report_formatted_data($comm_data);
						$data['orders'] = $orders;
						if(!empty($orders)){
							$_SESSION['old_search_data'] = $orders;
							} else {
							$_SESSION['old_search_data'] = "empty";
						}
						$_SESSION['export_csv_sess'] = "Yes";
						
						// for present week
						$current_dayname = date("l");
						$present_from = date("Y-m-d",strtotime('monday this week'));
						$present_to = date("Y-m-d",strtotime("sunday this week"));
						
						// first and last date of last month
						$last_month_from = date("Y-n-j", strtotime("first day of previous month"));
						$last_month_to = date("Y-n-j", strtotime("last day of previous month"));
						
						// this month dates
						$this_month_from = date("Y-m-d", strtotime("first day of this month"));
						$this_month_to = date("Y-m-d");
						
						$selected_range = array(
						'from' =>$last_thrusday,
						'to' =>$wednesday
						);
						
						if($range_type == "last_week"){
							$selected_range = array(
							'from' =>$last_thrusday,
							'to' =>$wednesday
							);
							} else if($range_type == "this_week"){
							$selected_range = array(
							'from' =>$present_from,
							'to' =>$present_to
							);
							
							} else if($range_type == "last_month"){
							$selected_range = array(
							'from' =>$last_month_from,
							'to' =>$last_month_to
							);
							} else if($range_type == "this_month"){
							$selected_range = array(
							'from' =>$this_month_from,
							'to' =>$this_month_to
							);
							} else if($range_type == "all"){
							$selected_range = array(
							'from' =>"All Time",
							'to' =>"All Time"
							);
							} else if($range_type == "select_range"){
							$selected_range = array(
							'from' =>$from_date,
							'to' =>$to_date
							);
							} else{
							$selected_range = array(
							'from' =>$last_thrusday,
							'to' =>$wednesday
							);
						}
						$data['selected_range'] = $selected_range;
						
						echo view('admin/include/header',$data);
						echo view('admin/admin_saving_report',$data);
						echo view('admin/include/footer');
					}
				} else if (isset($_POST['btn_export']))
				{
					$rep = $this->request->getPost('all_reps');
					$range_type = $this->request->getPost('sel_date');
					$from_date = $this->request->getPost('from_date');
					$to_date = $this->request->getPost('to_date');
					$is_filter = $this->request->getPost('is_filter');
					//pr($is_filter."hii");
					if($_SESSION['export_csv_sess'] == ""){
						$param = array(
						'rep' => 'all',
						'date_type' => 'all',
						'from_date' => '',
						'to_date' =>''
						);
						if($_SESSION['old_search_data'] == ""){
							//$comm_data = $this->Admin_Model->get_selected_saving_report($param);
							$comm_data = $this->Admin_Model->get_all_saving_report();
							$orders = $this->commission_report_formatted_data($comm_data);
							$total_rep_comm = "";
							$this->export_admin_saving_report($orders,$total_rep_comm);
							} else {
							if($_SESSION['old_search_data'] != "" && $_SESSION['old_search_data'] !="empty"){
								$comm_data = $_SESSION['old_search_data'];
								} else {
								$comm_data = "";
							}
							$total_rep_comm = "yes";
							$this->export_admin_saving_report($comm_data,$total_rep_comm);
						}
						} else {
						
						$rep = isset($rep) ? $rep : '';
						$range_type = isset($range_type) ? $range_type : '';
						if(!empty($from_date)){
							$sec = strtotime($from_date);
							$from_date = date ("Y-m-d", $sec);
							} else {
							$from_date = "";
						}
						if(!empty($to_date)){
							$sec = strtotime($to_date);
							$to_date = date ("Y-m-d", $sec);
							} else {
							$to_date = "";
						}
						$param = array(
						'rep' => $rep,
						'date_type' => $range_type,
						'from_date' => $from_date,
						'to_date' => $to_date
						);
						$comm_data = $this->Admin_Model->get_selected_saving_report($param);
						$orders = $this->commission_report_formatted_data($comm_data);
						if($rep != "all" && !empty($rep)){
							$total_rep_comm = "yes";
							} else {
							$total_rep_comm = "";
						}
						$this->export_admin_saving_report($orders,$total_rep_comm);
						//}
					}
					} else {
					
					echo view('admin/include/header',$data);
					echo view('admin/admin_saving_report.php',$data);
					echo view('admin/include/footer');
				} 
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function export_admin_saving_report($data, $comm_per)
		{
			$commissionData = $data;
			$filename = 'Saving_Report_CSV'.date('Ymd').'.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			
			if(!empty($commissionData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header =  array("Invoice_number","Order_date","Sale","Commission","Sales_tax","Shipping_charges","Assembly_charges","Fuel_charges","Credit/Debit/ACH charges","Net_sale");
				fputcsv($file, $header);
				$parent_comm = 0;				
				$rep_comm = 0;				
				$total_comm = 0;				
				$total_orders_sale = 0;
				$total_orders_comm = 0;
				$total_orders_sales_tax = 0;
				$total_orders_shipping_cost = 0;
				$total_orders_payment_process_charges = 0;
				$total_orders_saving_amount = 0;
				$total_orders_assembly_charges = 0;
				$total_orders_fuel_charges = 0;
				$new_array = array();
                $new_array2 = array();
                $new_array3 = array();
                $new_array4 = array();
				foreach($commissionData as $comm_data){
					$room_data = json_decode($comm_data['room_data']);
					$replaceString = array('"',']','[');
					$orderRes = getOrderDetail($comm_data['id']);
					$parent_id = getUserDetail($comm_data['user_id']);
					$representative_id = getUserDetail($parent_id[0]->parent_id);
					if($parent_id[0]->parent_id != 4 && $parent_id[0]->user_type != "admin")
					{
						$parent_name = getUserDetail($parent_id[0]->parent_id);
						} else {
						$parent_name ="";
					}
					$representative_id = getUserDetail($parent_id[0]->parent_id);
					if($representative_id[0]->parent_id != 4 && $representative_id[0]->user_type != "admin")
					{
						$representative_name = getUserDetail($representative_id[0]->parent_id);
						} else {
						$representative_name ="";
					}
					$bill_name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);
					$prop_name_full =  getUserDetail($comm_data['user_id']);
					$prop_name = $prop_name_full[0]->first_name." ".$prop_name_full[0]->last_name;
					$sales_tax = $comm_data['tax'];
					$shipCounty =  str_replace($replaceString,"",$comm_data['ship_to_county']);
					if(in_array($shipCounty,$new_array))
					{
						$new_array2[$shipCounty] += $sales_tax ;
					}
					else
					{
						$new_array2[$shipCounty] = $sales_tax;
						$new_array[] = $shipCounty;
					}
					$shipping_charges = is_numeric($comm_data['shipping_cost']) ? $comm_data['shipping_cost'] : 0;
					$fuel_charges = !empty($comm_data['fuel_charges']) ? $comm_data['fuel_charges'] : 0;
					
					$payment_process_charges =0;
					if($comm_data['credit_card_charges'] > 0 ){
						$payment_process_charges = $comm_data['credit_card_charges'];
						} else if($comm_data['debit_card_charges'] > 0 ){
						$payment_process_charges = $comm_data['debit_card_charges'];
						} else if($comm_data['ach_charges'] > 0 ){
						$payment_process_charges = $comm_data['ach_charges'];
						} else {
						$payment_process_charges = 0;
					}
					
					$color_count = count($comm_data['newAllProd']);
					$total_orders_assembly_cost = 0;
					foreach($comm_data['newAllProd'] as $color_name => $all_color_data){
						$all_color_data['user_door_price'] = $all_color_data['user_door_price'];
						$all_color_data['parent_door_price'] = $all_color_data['parent_door_price'];
						$all_color_data['representative_door_price'] = $all_color_data['representative_door_price'];
						if(!empty($parent_name[0]) && !empty($representative_name[0]))
						{
							if($color_count > 1){
								$parent_comm += $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								$rep_comm += $all_color_data['parent_door_price'] - $all_color_data['representative_door_price'];
								} else {
								$parent_comm = $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								$rep_comm = $all_color_data['parent_door_price'] - $all_color_data['representative_door_price'];
							}	
							} else if(!empty($parent_name[0]) && empty($representative_name[0])){
							if($color_count > 1){
								$parent_comm += $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								$rep_comm += 0;
								} else {
								$parent_comm = $all_color_data['user_door_price'] - $all_color_data['parent_door_price'];
								$rep_comm = 0;
							}
							} else {
							$parent_comm = 0;
							$rep_comm = 0;
						}	
						$total_comm = $parent_comm + $rep_comm;
					}
					$total_orders_assembly_cost = $comm_data['assemble_cabinetry_charged'];
					$saving_amount = $comm_data['order_amount'] - $total_comm - $sales_tax - $shipping_charges - $payment_process_charges - $total_orders_assembly_cost - $fuel_charges;
					
					$all_data = array(
					'Invoice_number'=> $comm_data['id'],
					'Order_date'=> formatted_date($comm_data['created_at']),
					'Total_sale'=> '$'.number_format($comm_data['order_amount'],2),
					'Total_commission'=> '$'.number_format($total_comm,2),
					'Total_sales_tax'=> '$'.number_format($sales_tax,2)."( ".$shipCounty." )",
					'Total_shipping_charges'=> '$'.number_format($shipping_charges,2),
					'Total_assembly_charges'=> '$'.number_format($total_orders_assembly_cost,2),
					'Total_fuel_charges'=> '$'.number_format($fuel_charges,2),
					'Credit/Debit/ACH_charges'=> '$'.number_format($payment_process_charges,2),
					'Net_sale'=> '$'.number_format($saving_amount,2)
					);
					
					fputcsv($file,$all_data);
					
					$total_orders_sale = $total_orders_sale + $comm_data['order_amount'];
					$total_orders_comm = $total_orders_comm + $total_comm;
					$total_orders_sales_tax = $total_orders_sales_tax + $sales_tax;
					$total_orders_shipping_cost = $total_orders_shipping_cost + $shipping_charges;
					$total_orders_payment_process_charges = $total_orders_payment_process_charges + $payment_process_charges;
					$total_orders_saving_amount = $total_orders_saving_amount + $saving_amount;
					$total_orders_assembly_charges = $total_orders_assembly_charges + $total_orders_assembly_cost;
					$total_orders_fuel_charges = $total_orders_fuel_charges + $fuel_charges;
					
				}
				
				$all_data = array(
				'Invoice_number'=> '',
				'Order_date'=> '',
				'Total_sale'=> 'Total Sale',
				'Total_commission'=> 'Total Commission',
				'Total_sales_tax'=> 'Total Sale Tax',
				'Total_shipping_charges'=> 'Total Shipping Charges',
				'Total_assembly_charges'=> 'Total Assembly Charges',
				'Total_fuel_charges'=> 'Total Fuel Charges',
				'Credit/Debit/ACH_charges'=> 'Total Credit/Debit/ACH Charges	',
				'Net_sale'=> 'Total Net Sale'
				);
				fputcsv($file,$all_data);	
				
				$all_data = array(
				'Invoice_number'=> '',
				'Order_date'=> '',
				'Total_sale'=> '$'.number_format($total_orders_sale,2),
				'Total_commission'=> '$'.number_format($total_orders_comm,2),
				'Total_sales_tax'=> '$'.number_format($total_orders_sales_tax,2),
				'Total_shipping_charges'=> '$'.number_format($total_orders_shipping_cost,2),
				'Total_assembly_charges'=> '$'.number_format($total_orders_assembly_charges,2),
				'Total_fuel_charges'=> '$'.number_format($total_orders_fuel_charges,2),
				'Credit/Debit/ACH_charges'=> '$'.number_format($total_orders_payment_process_charges,2),
				'Net_sale'=> '$'.number_format($total_orders_saving_amount,2)
				);
				fputcsv($file,$all_data);
				
				$new_array3 = array_combine($new_array,$new_array2);
				foreach ($new_array3 as $key1 => $value1) {
					$new_array4[] = $key1.'=> $'.number_format($value1,2);	
				}	
				$allCountiesTaxData = implode(', ',$new_array4);
				
				$all_data = array(
				'Invoice_number'=> '',
				'Order_date'=> '',
				'Total_sale'=> '',
				'Total_commission'=> '',
				'Total_sales_tax'=> $allCountiesTaxData,
				'Total_shipping_charges'=> '',
				'Total_assembly_charges'=> '',
				'Total_fuel_charges'=> '',
				'Credit/Debit/ACH_charges'=> '',
				'Net_sale'=> ''
				);
				fputcsv($file,$all_data);
				
				fclose($file);
				exit;
				return redirect()->to('admin/admin_saving_report');
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header =  array("Invoice_number","Order_date","Sale","Commission","Sales_tax","Shipping_charges","Credit/Debit/ACH_charges","Net_sale");
				fputcsv($file, $header);
				$all_data = array(
				'Invoice_number'=> '',
				'Order_date'=> 'TOTAL',
				'Total_sale'=> '$'.number_format(0,2),
				'Total_commission'=> '$'.number_format(0,2),
				'Total_sales_tax'=> '$'.number_format(0,2),
				'Total_shipping_charges'=> '$'.number_format(0,2),
				'Total_assembly_charges'=> '$'.number_format(0,2),
				'Total_fuel_charges'=> '$'.number_format(0,2),
				'Credit/Debit/ACH_charges'=> '$'.number_format(0,2),
				'Actual_saving'=> '$'.number_format(0,2)
				);
				fputcsv($file,$all_data);
				fclose($file);
				exit;
				return redirect()->to('admin/admin_saving_report');
			}
		}
		
		public function redirect_to_savin_report()
		{
			unset($_SESSION['old_search_data']);
			return redirect()->to('admin/admin_saving_report');
		}
		
		/* Admin Saving Report (exclude commssion,sales tax, other payment charges) */
		
		public function sorting_menu_ordering()
		{
			$user_id = session()->get('logged_in')['userid'];
			$loc_arr = array(
			'loc1' => $_POST['loc1'],
			'loc2' => $_POST['loc2'],
			'loc3' => $_POST['loc3'],
			'loc4' => $_POST['loc4'],
			);
			$sort = json_encode($loc_arr);
			$result = $this->Admin_Model->update_admin_header_sorting($user_id, $sort);
		}
		
		/* stock check functionality*/
		
		public function is_stock_check(){
			$cat_name = $this->request->getPost('cat_name');
			$selectProductData['fields'] ='is_stock_check';
			$selectProductData['table'] ='catalogues';
			$selectProductData['where'] = array('name' => $cat_name);
			$selectProductData['format'] = 'row';
			$addedProductData = $this->Common_Model->SelectData($selectProductData);
			echo $addedProductData['is_stock_check'];
		}
		
		public function list_stock_check_quotes_for_admin()
		{
			$data['title'] = "Stock Check Requests";
			if ($this->session->get('logged_in'))
			{
				$selectData['fields'] ='*';
				$selectData['table'] ='is_stock_check';
				$stockCheckData = $this->Common_Model->SelectData($selectData);
				$data['all_quote_list'] = $stockCheckData;
				echo view('admin/include/header',$data);
				echo view('admin/view_all_admin_stock_check_quotes',$data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
		}
		
		public function view_admin_full_stock_check_quote_data()
		{
			$data['title'] = "View Stock Check Request";
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$type = $this->request->getUri()->getSegment(4);
				$updatViewed = updateViewedModuleByAdmin('stockCheckQuote',$id);
				$result = $this->Admin_Model->get_admin_all_stock_check_quote_data($id);
				$data['quote_data'] = $result;
				$data['quote_type'] = $type;
				echo view('admin/include/header',$data);
				echo view('admin/view_full_admin_stock_check_quote_data',$data);
				echo view('admin/include/footer');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function update_stock_check_quote()
		{
			$date = date("Y-m-d h:i:s");
			$update_data = array(
			'shipping_cost' => $this->request->getPost('shipping_charges'),
			'is_updated' => 1, 
			'complitation_date' => $date, 
			);
			$data['val'] = $update_data;
			$data['cond'] = array('id' => $_POST['shipping_quote_id']);
			$data['table'] = "is_stock_check";
			$result = $this->Common_Model->updateData($data);
			$selectData1['fields'] ='*';
			$selectData1['table'] ='is_stock_check';
			$selectData1['where'] =array('id' => $_POST['shipping_quote_id']);
			$selectData1['format'] = "row";
			$ship_quote_data = $this->Common_Model->SelectData($selectData1);
			$ship_quote_data['ship_quote_id'] = $_POST['shipping_quote_id'];
			$email_data['email_data'] = $ship_quote_data;
			
			$to_email = $ship_quote_data['ship_to_email'];
			
			$selectData1['fields'] ='email_content,email_subject,email_from';
			$selectData1['table'] ='manage_emails_content';
			$selectData1['where'] = array('email_slug' => 'stock_check_req_to_user');
			$selectData1['format'] = 'row';
			$ship_user_content = $this->Common_Model->SelectData($selectData1);
			
			$content = view('admin/teamcabinets/email_template/email_stock_check_quote_data',$email_data);
			$user_format_content = str_replace('{USERNAME}',$ship_quote_data['ship_to_name'],$ship_user_content['email_content']);
			$user_formatted_content = str_replace('{CONTENT}',$content,$user_format_content);
			$user_msg = $user_formatted_content;
			$user_sub = $ship_user_content['email_subject'];
			$email_data = array(
			'USER_DISPLAY_NAME' => ucwords($username),
			'BODY_MESSAGE' => $user_msg,
			);
			$email_header = array(
			'to_email'  => $to_email,
			'subject'   => $user_sub
			);
			$email_from_user = getEmailsDetail($ship_user_content['email_from']);
			$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
			$result_email = $this->send_email->process_email($email_data, $email_header,$email_from_user);
			if($result_email['state'] == 1){;
				$response = 'success';
				} else {
				$response = 'fail';
			}
			$this->session->setTempdata('stock_check_saved','Stock check request updated successfully.',5);
			echo json_encode($response);
		}
		
		public function list_stock_check_quotes()
		{
			if ($this->session->get('logged_in'))
			{
				$user_id = $this->session->get('logged_in')['userid'];
				$result = $this->Admin_Model->get_stock_check_quote_data($user_id);
				$data['all_quote_list'] = $result;
				echo view('admin/teamcabinets/include/header.php');
				echo view('admin/teamcabinets/include/sidebar.php');
				echo view('admin/teamcabinets/list_stock_check_quotes.php',$data);
				echo view('admin/teamcabinets/include/footer.php');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function view_stock_check_quote_details()
		{
		    ini_set("display_errors", 1);
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);	
				$result = $this->Admin_Model->get_all_stock_check_quote_data($id);
				if(!empty($result)){
					$data['quote_data'] = $result;
					echo view('admin/teamcabinets/include/header.php');
					echo view('admin/teamcabinets/include/sidebar.php');
					echo view('admin/teamcabinets/view_stock_check_quote_data.php',$data);
					echo view('admin/teamcabinets/include/footer.php');
					} else {
					return redirect()->to('admin/list_stock_check_quotes');
				}
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function delete_stock_check_quote()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$data['id'] = $id;
				$data['table'] = "is_stock_check";
				$result = $this->Common_Model->deleteData($data);
				if($result == 1){
					$this->session->setTempdata('stock_check_msg','Your stock check quote has been deleted successfully.',5);
					} else {
					$this->session->setTempdata('stock_check_msg','Please try again.',5);
				}
				return redirect()->to('admin/list_stock_check_quotes');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		public function delete_admin_stock_check_quote_data(){
			$id = $this->request->getUri()->getSegment(3);
			$data['id'] = $id;
			$data['table'] = "is_stock_check";
			$result = $this->Common_Model->deleteData($data);
			if($result == 1){
				$this->session->setTempdata('stock_check_delete_msg','Stock check quote has been deleted successfully.',5);
				} else {
				$this->session->setTempdata('stock_check_delete_msg','Please try again.',5);
			}
			return redirect()->to('admin/list_stock_check_quotes_for_admin');
		}
		
		public function print_stock_check_quote_data()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_all_stock_check_quote_data_admin($id);
				$data['last_quote_data'] = $result;
				echo view('admin/warehouse_stock_check_print',$data);
			}else{
				return redirect()->to('admin');
			}
		}
		
		/* stock check functionality*/
		
		/*send stock check mail to warehouse*/
		
		public function stock_request_email_to_warehouse(){
			$email = $this->request->getPost('email');
			$id = $this->request->getPost('id');
			$result = $this->Admin_Model->get_admin_all_stock_check_quote_data($id);
			$data['quote_data'] = $result;
			$content = view('admin/teamcabinets/email_template/stock_check_email_to_warehouse',$data);
			if(!empty($email)){
				$to_email = $email;
				$selectData['fields'] ='email_content,email_subject,email_from';
				$selectData['table'] ='manage_emails_content';
				$selectData['where'] = array('email_slug' => 'stock_check_req_to_warehouse');
				$selectData['format'] = 'row';
				$warehouse_content = $this->Common_Model->SelectData($selectData);
				
				$warehouse_sub = str_replace('{ID}',$id,$warehouse_content['email_subject']);
				$warehouse_format_content = str_replace('{CONTENT}',$content,$warehouse_content['email_content']);
				$warehouse_msg = $warehouse_format_content;
				$email_data = array(
				'USER_DISPLAY_NAME' => $email,
				'BODY_MESSAGE' => $warehouse_msg,
				);
				$email_header = array(
				'to_email'  => $to_email,
				'subject'   => $warehouse_sub
				);
				$email_from_user = getEmailsDetail($warehouse_content['email_from']);
				$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
				$result_email = $this->send_email->process_email($email_data, $email_header,$email_from_user);
				if(!empty($result_email)){
					$response = ['status' => true];
					echo json_encode($response);
					exit();
					}else{
					$response = ['status' => false];
					echo json_encode($response);
					exit();
				}
			}
			
		}
		
		/*send stock check mail to warehouse*/
		
		/* Edit stock check request changes 27-10-2021 */
		
		public function edit_stock_check_req_data()
		{
			$data['title'] = "Edit Stock Check Request";
			
			if ($this->session->get('logged_in'))
			{
				$data['quote_type'] = "stock_check_quote";
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_admin_all_stock_check_quote_data($id);
				$data['quote_data'] = $result;
				
				$selectData1['fields'] ='*';
				$selectData1['table'] ='catalogues';
				$selectData1['where'] =array('status'=>1);
				$data['catalogue_data'] = $this->Common_Model->SelectData($selectData1);
				
				$data['catalogueId'] = $data['catalogue_data'][0]['id'];
				$data['catalogueName'] = $data['catalogue_data'][0]['name'];
				
				$selectData = array('table' => 'cabinets_product','where' => array('cabinets_name' => 25, 'catalogue'=>$data['catalogueId'],'status' => 1));
				$data['doorImage'] = $this->Common_Model->SelectData($selectData);
				
				$data['room_data'] = $result[0]->room_data;
				echo view('admin/include/header',$data);
				echo view('admin/edit_stock_check_req_data',$data);
				echo view('admin/include/footer');
			}
			else
			{
				return redirect()->to('admin');
			}
		}
		
		
		public function update_admin_edited_process()
		{
			$quoteType = $this->request->getPost('edited_quote_type');
			$quoteID = $this->request->getPost('edited_quote_id');
			$roomlabel = $_POST['roomlabel'];
			$roomlabel_id = $_POST['roomlabel_id'];
			$room_data_com = array_combine($roomlabel_id,$roomlabel);
			$room_arry = array();
			foreach($room_data_com as $key => $val)
			{
				$room_arry[$val] = array(
				'checkbox_val1' => $_POST['checkbox_val1'.$key.''],
				'checkbox_val2' => $_POST['checkbox_val2'.$key.''],
				'product_sku' => $_POST['product_sku'.$key.''],
				'product_weight' => $_POST['product_weight'.$key.''],
				'product_cost' => $_POST['product_cost'.$key.''],
				'product_quantity' => $_POST['product_quantity'.$key.''],
				'product_count_cost' => $_POST['product_count_cost1'.$key.''],
				'product_cabinets_id' => $_POST['product_cabinets_id'.$key.''],
				'product_name' => $_POST['product_name'.$key.''],
				'product_ids' => $_POST['product_ids'.$key.''],
				'product_cabinets_color' => $_POST['product_cabinets_color'.$key.''],
				'product_tot_quantity' => $_POST['product_tot_quantity'.$key.''],
				'product_tot_price' => $_POST['product_tot_price'.$key.''],
				'product_actual_price' => $_POST['product_actual_price'.$key.''],
				'product_details' => $_POST['product_details'.$key.''],
				'add_pro_ids_room_wise' => $_POST['add_pro_ids_room_wise'.$key.''],
				'parent_door_price' => $_POST['parent_door_price'.$key.''],
				'parent_door_factor' => $_POST['parent_door_factor'.$key.''],
				'representative_door_price' => $_POST['representative_door_price'.$key.''],
				'representative_door_factor' => $_POST['representative_door_factor'.$key.''],
				'user_door_factor' => $_POST['user_door_factor'.$key.''],
				'sel_catalogue_name' => $_POST['sel_catalogue_name'.$key.''],
				'product_cabinets_description' => $_POST['product_cabinets_description'.$key.''],
				'product_assemble_cost' => $_POST['product_assemble_cost'.$key.''],
				'product_note' => $_POST['product_note'.$key.'']
				);
				
			}
			$data = array(
			'room_data' => json_encode($room_arry),
			'cart_product_weight' => $_POST['cart_product_weight'],
			'all_cart_total' => $_POST['all_cart_total'],
			'is_assemble' => $_POST['assemble_cabinets_check'],
			);
			
			$data_version =  array(
			'quote_id' => $quoteID,
			'quote_type' => $quoteType,
			'room_data' => json_encode($room_arry),
			);
			
			$result = $this->Admin_Model->update_data_to_main_tables($data,$quoteType,$quoteID);
			
			$is_quote_exists = $this->Admin_Model->check_is_quote_edited($quoteType,$quoteID);
			if(!empty($is_quote_exists)){
				$result = $this->Admin_Model->update_quote_edited_data($data_version,$quoteType,$quoteID);
				} else {
				$result = $this->Admin_Model->add_quote_edited_data($data_version);
			}
			$this->session->setTempdata('admin_update_stock_check','Your Stock Check data is updated successfully.',5);
			return redirect()->to('admin/view_admin_full_stock_check_quote_data/'.$quoteID);	
		}
		
		public function get_door_colors_ajax_req(){
			$door_data ="";
			$catalouge_id = $this->request->getPost('catalouge');
			$user_id = $this->request->getPost('user_id');
			$selectDoorColors['fields'] ='*';
			$selectDoorColors['table'] ='cabinets_product';
			$selectDoorColors['where'] = array('cabinets_name' => 25, 'status' => 1 ,'catalogue' => $catalouge_id);
			$doorColors = $this->Common_Model->SelectData($selectDoorColors);
            $selected_door_label = $doorColors[0]['label'];			
            $selected_door_img = $doorColors[0]['image'];			
			$door_data .='<div class="box box-primary" style="width: 100%; float:left;padding: 8px 0 8px 0;">'; 
		    if(!empty($doorColors))
		    {
				foreach($doorColors as $img)
				{ 
					$door_data .= '<div class="cab_name_and_data_cls" ><img data-attr="'.$img['label'].'" data-affid = "'.$user_id.'" src="'.CABINET_IMG.$img['image'].'" class="custom_product_img_cls1" style="height:100px;width:auto;"><div class="cab_name" style="margin:3px 0 0 0;">'.$img['label'].'</div></div>';
				} 
				} else { 
				$door_data .='<div class="" style ="font-size:15px; text-align:center;" ><b>Currently no color available in this catalog.</b></div>';
			} 
            $door_data .='</div>';
			$doors['door_data'] = $door_data;
			$doors['selected_door_label'] = $selected_door_label;
			$doors['selected_door_img'] = $selected_door_img;
			echo json_encode($doors);
			exit();
		}
		
		public function accordian_search_admin()
		{
			
			$data['affiliate_id'] = "";
			echo view('admin/accordian_data',$data);
		}
		/* Edit stock check request changes 27-10-2021 */
		
		/* paytrace password admin manageable changes 27-12-2021 */
		
		public function admin_config_settings()
		{
			$data['title'] ="Paytrace Password Settings";
			$data['type'] ="paytrace_password_ettings";
			if ($this->session->get('logged_in'))
			{
				$data['adminConfigValue'] = getPaytracePassword('paytrace_password');
				echo view('admin/include/header');
				echo view('admin/admin_config_settings.php',$data);
				echo view('admin/include/footer');
			} else {
				return redirect()->to('admin');
			}
		}
		
		public function update_admin_config_settings()
		{
			$value="";
			$type="";
			if($_POST['setting_type'] == "fuel_charges_ettings"){
				$rules = [
					'fuel_charges' => [
						'label' => 'Fuel Charges',
						'rules' => 'required'
					]
				];
				$value=$_POST['fuel_charges'];
				$type="fuel_charges_value";
				} else {
				$rules = [
					'paytrace_password' => [
						'label' => 'Paytrace Password',
						'rules' => 'required'
					]
				];
				$value = $_POST['paytrace_password'];
				$type = "paytrace_password";
			}	
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				$update_data = array('option_value' => $value);
				$data['val'] = $update_data;
				$data['cond'] = array('option_key' => $type);
				$data['table'] = "site_config";
				$result = $this->Common_Model->updateData($data);
				$response = 'success';
				
			}
			$this->session->setTempdata('admin_config_settings','Your config settings are updated successfully.',5);
			echo json_encode($response);
		}
		
		/* paytrace password admin manageable changes 27-12-2021 */
		
		public function insert_item_notes_data()
		{
			$stockCheckID = $this->request->getPost('stock_check_id');
			$roomlabel = $_POST['roomlabel'];
			$roomlabel_id = $_POST['roomlabel_id'];
			$room_data_com = array_combine($roomlabel_id,$roomlabel);
			$room_arry = array();
			foreach($room_data_com as $key => $val)
			{
				$room_arry[$val] = array(
				'checkbox_val1' => $_POST['checkbox_val1'.$key.''],
				'checkbox_val2' => $_POST['checkbox_val2'.$key.''],
				'product_sku' => $_POST['product_sku'.$key.''],
				'product_weight' => $_POST['product_weight'.$key.''],
				'product_cost' => $_POST['product_cost'.$key.''],
				'product_quantity' => $_POST['product_quantity'.$key.''],
				'product_count_cost' => $_POST['product_count_cost1'.$key.''],
				'product_cabinets_id' => $_POST['product_cabinets_id'.$key.''],
				'product_name' => $_POST['product_name'.$key.''],
				'product_ids' => $_POST['product_ids'.$key.''],
				'product_cabinets_color' => $_POST['product_cabinets_color'.$key.''],
				'product_tot_quantity' => $_POST['product_tot_quantity'.$key.''],
				'product_tot_price' => $_POST['product_tot_price'.$key.''],
				'product_actual_price' => $_POST['product_actual_price'.$key.''],
				'product_details' => $_POST['product_details'.$key.''],
				'add_pro_ids_room_wise' => $_POST['add_pro_ids_room_wise'.$key.''],
				'parent_door_price' => $_POST['parent_door_price'.$key.''],
				'parent_door_factor' => $_POST['parent_door_factor'.$key.''],
				'representative_door_price' => $_POST['representative_door_price'.$key.''],
				'representative_door_factor' => $_POST['representative_door_factor'.$key.''],
				'user_door_factor' => $_POST['user_door_factor'.$key.''],
				'sel_catalogue_name' => $_POST['sel_catalogue_name'.$key.''],
				'product_cabinets_description' => $_POST['product_cabinets_description'.$key.''],
				'product_assemble_cost' => $_POST['product_assemble_cost'.$key.''],
				'product_note' => $_POST['product_note'.$key.'']
				);
				
			}
		    $data = array(
			'room_data' => json_encode($room_arry)
			);
			$data['val'] = $data;
			$data['cond'] = array('id' => $stockCheckID);
			$data['table'] = "is_stock_check";
			$result = $this->Common_Model->updateData($data);
			$this->session->setTempdata('user_approve_stock_check','Your Line Items Notes are updated successfully.',5);
            return redirect()->to("admin/view_stock_check_quote_details/".$stockCheckID);
		}
		
		public function update_shipping_cost_for_user_stock_check()
		{
			$rules = [
				'miscellaneous_charges' => [
					'label' => 'Miscellaneous Charges',
					'rules' => 'required|numeric'
				],
				'total_pallets_for_order' => [
					'label' => 'Pallets Number',
					'rules' => 'required|numeric'
				],
				'delivery_cost_for_order' => [
					'label' => 'Delivery Cost',
					'rules' => 'required|numeric'
				],
				'liftgate_cost_for_order' => [
					'label' => 'Liftgate Cost',
					'rules' => 'required|numeric'
				],
				'unload_cost_for_order' => [
					'label' => 'Unload Cost',
					'rules' => 'required|numeric'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
				} else {
				$date = date("Y-m-d h:i:s");
				
				$update_data = array(
				'shipping_cost' => 0,
				'is_updated' => 1, 
				'complitation_date' => $date, 
				'delivery_cost' => $_POST['delivery_cost_for_order'],
				'total_pallets' => $_POST['total_pallets_for_order'],
				'liftgate_cost' => $_POST['liftgate_cost_for_order'],
				'unload_cost' => $_POST['unload_cost_for_order'],
				'miscellneous_charges' => $_POST['miscellaneous_charges'],
				);
				$data['val'] = $update_data;
				$data['cond'] = array('id' => $_POST['shipping_quote_id']);
				$data['table'] = "is_stock_check";
				$result = $this->Common_Model->updateData($data);
				//pr($this->db->last_query());
				$selectData1['fields'] ='*';
				$selectData1['table'] ='is_stock_check';
				$selectData1['where'] =array('id' => $_POST['shipping_quote_id']);
				$selectData1['format'] = "row";
				$ship_quote_data = $this->Common_Model->SelectData($selectData1);
				$ship_quote_data['ship_quote_id'] = $_POST['shipping_quote_id'];
				$email_data['email_data'] = $ship_quote_data;
				
				$to_email = $ship_quote_data['ship_to_email'];
				$to_email = explode(",",$to_email);				 
				$selectData1['fields'] ='email_content,email_subject,email_from';
				$selectData1['table'] ='manage_emails_content';
				$selectData1['where'] = array('email_slug' => 'stock_check_req_to_user');
				$selectData1['format'] = 'row';
				$ship_user_content = $this->Common_Model->SelectData($selectData1);
				
				$content = view('admin/teamcabinets/email_template/email_stock_check_quote_data.php',$email_data);
				$user_format_content = str_replace('{USERNAME}',$ship_quote_data['ship_to_name'],$ship_user_content['email_content']);
				$user_formatted_content = str_replace('{CONTENT}',$content,$user_format_content);
				$user_msg = $user_formatted_content;
				$user_sub = $ship_user_content['email_subject'];
				$email_data = array(
				'USER_DISPLAY_NAME' => ucwords($username),
				'BODY_MESSAGE' => $user_msg,
				);
				$email_header = array(
				'to_email'  => $to_email[0],
				'subject'   => $user_sub
				);
				$email_from_user = getEmailsDetail($ship_user_content['email_from']);
	        	$email_from_user['smtp_pass'] = base64_decode($email_from_user['smtp_pass']);
				$result_email = $this->send_email->process_email($email_data, $email_header,$email_from_user);
				if($result_email['state'] == 1){;
					$response = 'success';
					} else {
					$response = 'fail';
				}
				$this->session->setTempdata('stock_check_saved','Stock check request updated successfully.',5);
				echo json_encode($response);
			}
			
		}
		
		/* Fuel Charges admin manageable changes 06-07-2022 */
		
		public function fuel_charges_settings()
		{
			$data['title'] ="Fuel Charges Settings";
			$data['type'] ="fuel_charges_ettings";
			if ($this->session->get('logged_in'))
			{
				$data['adminConfigValue'] = getPaytracePassword('fuel_charges_value');
				echo view('admin/include/header');
				echo view('admin/admin_config_settings.php',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		
		
		/* Fuel Charges admin manageable changes 06-07-2022 */
		
		public function archieved_order_list()
		{
			$data['title'] ="User Deleted Orders";
			if ($this->session->get('logged_in'))
			{
				$orderData['table'] = "my_orders as o";
				$orderData['order_by'] = "o.id";
				$orderData['order_type'] = "DESC";
				$orderData['join'] = array('user_register as u' => 'o.user_id = u.id');
				$orderData['fields'] = "o.user_id,o.affiliate_id,o.id,CONCAT_WS(' ',u.first_name,u.last_name) as name,u.user_type,u.email,o.sub_aff_commission,o.created_at,o.cart_product_weight,o.order_amount,o.status,o.transaction_pro_id,o.mfg_comm,o.rep_comm,o.aff_comm,o.is_viewed";
				$orderData['where'] = array('o.state' => 0);
				$data['select_orders_list'] = $this->Common_Model->SelectData($orderData);
				echo view('admin/include/header',$data);
				echo view('admin/list_archieve_order_user',$data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function archieved_order_list_csv_download(){
			// file name
			$filename = 'Deleted_Orders_list'.date('Ymd').'.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			$ordersData = $this->Admin_Model->getAllArchievedOrderData();
			// file creation
			if(!empty($ordersData)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Order_id","Customer_name","Customer_type","Customer_email","Order_weight","Order_amount","Order_status	","Transaction_id","Order_date");
				fputcsv($file, $header);
				foreach ($ordersData as $key=>$line){
					$replaceString = array('"',']','[');
					$orderRes = getArchivedOrderDetail($line['id']);
					$name =  str_replace($replaceString,"",$orderRes[0]['bill_to_name']);
					$email =  str_replace($replaceString,"",$orderRes[0]['bill_to_email']);
					$weight = str_replace('LBL',"lbs",str_replace($replaceString,'', $line['cart_product_weight']));
					$amount = "$".number_format($line['order_amount'], 2);
					if($line['affiliate_id'] > 0){
						$userDetails =	getUserDetail($line['affiliate_id']);
						$user_type = ucwords($userDetails[0]->user_type);
					}else
					{
						$user_type = ucwords($line['user_type']);
					}
					$date = formatted_date($line['created_at']);
					$line_2 = array(
					'id'=>$line['id'],
					'name'=>$name,
					'user_type'=>$user_type,
					'email'=>$email,
					'weight'=>$weight,
					'amount'=>$amount,
					'status'=>$line['status'],
					'trans_id'=>$line['transaction_pro_id'],
					'order_date'=>$date
					);
					fputcsv($file,$line_2);
				}
				fclose($file);
				exit;
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("Order_id","Customer_name","Customer_type","Customer_email","Order_weight","Order_amount","Order_status	","Transaction_id","Order_date");
				fputcsv($file, $header);
				fclose($file);
				exit;
			}
		}
		
		public function admin_view_full_archieved_order_details()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$updatViewed = updateViewedModuleByAdmin('orders',$id);
				$result = $this->Admin_Model->get_all_archieved_order_data($id);
				$data['url_back'] = "archieved_order_list";
				if(!empty($result)){
					$data['order_data'] = $result;
					echo view('admin/include/header.php');
					echo view('admin/view_full_order_data.php',$data);
					echo view('admin/include/footer.php');
					} else {
					return redirect()->to('admin/archieved_order_list');
				}	
				}else{
				return redirect()->to('admin');
			}
		}
		
		public function print_full_quote()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_all_quote_data($id);
				$data['last_quote_data'] = json_decode(json_encode($result), true);
				echo view('admin/user_quote_print.php',$data);
				}else{
				return redirect()->to('admin');
			}
		}
		public function print_full_shipping_quote()
		{
			if ($this->session->get('logged_in'))
			{
				$id = $this->request->getUri()->getSegment(3);
				$result = $this->Admin_Model->get_admin_all_ship_quote_data($id);
				$data['last_quote_data'] = json_decode(json_encode($result), true);
				echo view('admin/user_shipping_quote_print',$data);
			}else{
				return redirect()->to('admin');
			}
		}
		
	    public function checkUserDetails(){
			$this->createToken();
			$this->Quickbook_Model->check_user_details();
		}
		
		
		// order_enhanced_details 13-12-2022
		public function order_enhanced_details_show_bk_05_05_2023($id = NULL){
			if (isset($this->session->userdata['logged_in'])){
				$selectData['fields'] ='o.id';
				$selectData['table'] ='my_orders as o';
				if(empty($id)){
					$where = 'o.state = 1 and oed.id IS NULL';
					}else{
					$where = 'o.state = 1';
				}
				$selectData['where'] = $where;
				$selectData['join'] =array('order_enhanced_details as oed' => 'o.id = oed.order_id');
				$this->data['order_ids'] = $this->Common_Model->SelectData($selectData);
				$this->data['id'] = trim($id);
				echo view('admin/include/header');
				echo view('admin/order_enhanced_details',$this->data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function order_enhanced_details_show(){
			if ($this->session->get('logged_in')){
				$selectData['fields'] ='sc.id';
				$selectData['table'] ='is_stock_check as sc';
				$selectData['where'] = 'oed.id IS NULL';
				$selectData['join'] =array('order_enhanced_details as oed' => 'sc.id = oed.sc_id');
				$selectData['order_by'] ='sc.id';
				$selectData['order_type'] ='DESC';
				$this->data['order_ids'] = $this->Common_Model->SelectData($selectData);
				$this->data['id'] = trim($id);
				echo view('admin/include/header');
				echo view('admin/order_enhanced_details',$this->data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function get_order_details_bk_05_05_2023(){
			$response = array();
			if (isset($this->session->userdata['logged_in'])){
				$order_id = $this->request->getPost('order_id');
				if(empty($order_id)){
					$response['status'] = FALSE;
					$response['message'] = "Missing Order ID.";	
					}else{
					$selectData['format'] = 'row';
					$selectData['fields'] = 'my_orders.*, CONCAT(ur.first_name," ",ur.last_name) as customer, DATE_FORMAT(my_orders.created_at, "%d %b %Y") AS order_date_formatted, IF(my_orders.tax >= 1, my_orders.tax, "Exempted") as tax, IF(my_orders.shipping_cost >= 1, my_orders.shipping_cost, "-") as shipping_cost,ROUND(SUM(my_orders.credit_card_charges)+SUM(my_orders.ach_charges)+SUM(my_orders.debit_card_charges),2) as payment_fee';
					$selectData['table'] = 'my_orders';
					$selectData['join'] = array('user_register as ur' => 'my_orders.user_id=ur.id');
					$selectData['where'] =array('my_orders.id' => $order_id);
					$get_order_details = $this->Common_Model->SelectData($selectData);
					$weight = json_decode($get_order_details['cart_product_weight']);
					$get_order_details['weight'] = isset($weight[0]) ? $weight[0] : 0;
					if(!empty($get_order_details) && is_array($get_order_details)){
						$existing_enhanced_details = $this->_get_existing_enhanced_details($order_id);
						$get_order_details['enhanced_details'] = $existing_enhanced_details;
						$response['status'] = TRUE;
				        $response['message'] = "Record Found.";
						$response['data'] = $get_order_details;
						}else{
						$response['status'] = FALSE;
						$response['message'] = "Unable to find Order Details.";
					}
				}
				}else{
				$response['status'] = FALSE;
				$response['message'] = "Session has Expired. Please login again.";				
			}
			echo json_encode($response);
		}
		public function get_order_details(){
			$response = array();
			if ($this->session->get('logged_in')){
				$order_id = $this->request->getPost('order_id');
				if(empty($order_id)){
					$response['status'] = FALSE;
					$response['message'] = "Missing Order ID.";	
					}else{
					$selectData['format'] = 'row';
					$selectData['fields'] = 'is_stock_check.*, CONCAT(ur.first_name," ",ur.last_name) as customer, DATE_FORMAT(is_stock_check.created_at, "%d %b %Y") AS order_date_formatted';
					$selectData['table'] = 'is_stock_check';
					$selectData['join'] = array('user_register as ur' => 'is_stock_check.user_id=ur.id');
					$selectData['where'] =array('is_stock_check.id' => $order_id);
					$get_order_details = $this->Common_Model->SelectData($selectData);
					if(!empty($get_order_details) && is_array($get_order_details)){
						
						$fuelCharges = getPaymentCharges('fuel_charges_value');
						$room_data = json_decode($get_order_details['room_data']);
						$all_total = "0";
						$all_weight_total = "0";
						$total_assemble_price = 0;
						foreach($room_data as $key => $val)
						{
							$sku_val = $val->product_sku;
							$weight_val = $val->product_weight;
							$cost_val = $val->product_cost;
							$cabinets_id_val = $val->product_cabinets_id;
							$checkbox_val1 = $val->checkbox_val1;
							$checkbox_val2 = $val->checkbox_val2;
							$cabinet_name = $val->product_name;
							$cabinet_quantity = $val->product_quantity;
							$cabinet_color = $val->product_cabinets_color;
							$cabinet_description = $val->product_cabinets_description;
							$cabinet_tot_price = $val->product_tot_price;
							$product_assemble_cost = $val->product_assemble_cost;
							$product_note = $val->product_note;
							$count_sku = is_array($sku_val) ? count($sku_val) : 0;				
							$cart_product = array();
							for($i=0;$i<$count_sku;$i++)
							{
								$cart_product[$i]['sku'] = $sku_val[$i];
								$cart_product[$i]['weight'] = $weight_val[$i];
								$cart_product[$i]['cost'] = $cost_val[$i];
								$cart_product[$i]['cabinets_id'] = $cabinets_id_val[$i];
								$cart_product[$i]['cabinet_name'] = $cabinet_name[$i];
								$cart_product[$i]['product_quantity'] = $cabinet_quantity[$i];
								$cart_product[$i]['cabinet_color'] = $cabinet_color[$i];
								$cart_product[$i]['cabinet_description'] = $cabinet_description[$i];
								$cart_product[$i]['cabinet_tot_price'] = $cabinet_tot_price[$i];
								$cart_product[$i]['checkbox_val1'] = $checkbox_val1[$i];
								$cart_product[$i]['checkbox_val2'] = $checkbox_val2[$i];
								$cart_product[$i]['product_assemble_cost'] = $product_assemble_cost[$i];
								$cart_product[$i]['product_note'] = $product_note[$i];
							}
							foreach($cart_product as $cart_product1)
							{
								$all_total = $all_total + $cart_product1['cost'] * $cart_product1['product_quantity'];
								$total_assemble_price = $total_assemble_price + $cart_product1['product_assemble_cost'];
								$all_weight_total = $all_weight_total + $cart_product1['weight'] * $cart_product1['product_quantity'];
							}
						}
						$pallets =  ceil($all_weight_total / 800); 
						$pallets_cost =  $pallets * PALLET_COST;
						$delivery_cost = $get_order_details['delivery_cost'];
						$liftgate_cost = $get_order_details['liftgate_cost'];
						$unload_cost = $get_order_details['unload_cost'];
						$miscellneous_charges = $get_order_details['miscellneous_charges'];
						$total_shipping_charges = $pallets_cost + $delivery_cost + $liftgate_cost + $unload_cost + $miscellneous_charges;
						if($get_order_details['is_updated'] == 1){
							$shipping_cost = $get_order_details['shipping_cost'];
							}else{
							$shipping_cost = 0;
						}
						if($get_order_details['is_shipping_required'] == 1){
							$total_ship_cost = $total_shipping_charges;
							}else {
							$total_ship_cost = $shipping_cost;
						}
						if($get_order_details['is_assemble'] == 1){
							$assemble_price_for_cabinetry = $total_assemble_price;
							}else{
							$assemble_price_for_cabinetry = 0;
						}
						$fuelChargesOrder =  ( ($all_total * $fuelCharges) / 100);
						$totalFuelCharges = number_format((float)$fuelChargesOrder, 2, '.', '');
						$get_order_details['sub_total'] = number_format((float)$all_total, 2, '.', '');
						$all_total = $all_total + $assemble_price_for_cabinetry + $total_ship_cost + $totalFuelCharges;
						$get_order_details['fuel_charges'] = $totalFuelCharges;
						$get_order_details['assemble_cabinetry_charged'] = number_format((float)$assemble_price_for_cabinetry, 2, '.', '');
						$get_order_details['customer_paid'] = number_format((float)$all_total, 2, '.', '');
						$get_order_details['shipping_cost'] = number_format((float)$total_ship_cost, 2, '.', '');
						$existing_enhanced_details = $this->_get_existing_enhanced_details($order_id);
						$get_order_details['enhanced_details'] = $existing_enhanced_details;
						$get_order_details['order_data'] = array();
						if(!empty($get_order_details['orders_id'])){
							$get_order_data = $this->Common_Model->SelectData(array('table' => 'my_orders', 'format' => 'row', 'fields' => 'ROUND(tax,2) as tax, ROUND(SUM(my_orders.credit_card_charges)+SUM(my_orders.ach_charges)+SUM(my_orders.debit_card_charges),2) as payment_fee', 'where' => array('id' => $get_order_details['orders_id'])));
							if(!empty($get_order_data)){
								$get_order_details['order_data'] = $get_order_data;
							}
						}
						$response['status'] = TRUE;
				        $response['message'] = "Record Found.";
						$response['data'] = $get_order_details;
						}else{
						$response['status'] = FALSE;
						$response['message'] = "Unable to find Stock Check Details.";
					}
				}
				}else{
				$response['status'] = FALSE;
				$response['message'] = "Session has Expired. Please login again.";				
			}
			echo json_encode($response);
		}
		private function _get_existing_enhanced_details_bk_05_05_2023($order_id = NULL){
			return $this->Common_Model->SelectData(array('table' => 'order_enhanced_details', 'format' => 'row', 'where' => array('order_id' => $order_id, 'state' => 1)));
		}
		private function _get_existing_enhanced_details($order_id = NULL){
			return $this->Common_Model->SelectData(array('table' => 'order_enhanced_details', 'format' => 'row', 'where' => array('sc_id' => $order_id, 'state' => 1)));
		}
		public function order_enhanced_details_add_bk_05_05_2023(){
			$response = array();
			if (isset($this->session->userdata['logged_in'])){
				$order_id = $this->request->getPost('select_order_id');
				if(empty($order_id)){
					$response['status'] = FALSE;
					$response['message'] = "Order ID is missing";
					$response['message_type'] = "order_id";
					}else{
					// $margin = $this->request->getPost('margin');
					$margin = 0;
					$vendor = $this->request->getPost('vendor');
					$vendor_q = $this->request->getPost('vendor_q');
					$vendor_so = $this->request->getPost('vendor_so');
					$vendor_amount = $this->request->getPost('vendor_amount');
					$shipping_company = $this->request->getPost('shipping_company');
					$dimensions = $this->request->getPost('dimensions');
					$ship_status = $this->request->getPost('ship_status');
					$missing_item_notes = $this->request->getPost('missing_item_notes');
					$notes = $this->request->getPost('notes');
					$cost = $this->request->getPost('cost');
					$image = '';
					$flag = TRUE;
					if(!empty($_FILES['file']['name'])){
						$config['upload_path'] = 'assets/admin/enhanced_details_img/';
						$config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|xlsx|xls|doc|docx';
						//Load upload library and initialize configuration
						$temp = explode(".", $_FILES["file"]["name"]);
						$newfilename = round(microtime(true)) . '_' .date('Y_m_d'). '.' . end($temp);
						$config['file_name'] = $newfilename;
						$this->load->library('upload',$config);
						$this->upload->initialize($config);
						if($this->upload->do_upload('file')){
							$uploadData = $this->upload->data();
							$image = $uploadData['file_name'];
							}else{
							$flag = FALSE;
							$response['status'] = FALSE;
							$response['message'] = $this->upload->display_errors();
							$response['message_type'] = "file";
							echo json_encode($response);
							exit;
						}
					}
					if($flag == TRUE){
						$insertData = array(
						'order_id' 				=>  $order_id,
						'margin' 				=>  $margin,
						'vendor' 				=>  $vendor,
						'vendor_q' 				=>  $vendor_q,
						'vendor_so' 			=>  $vendor_so,
						'vendor_amount' 		=>  $vendor_amount,
						'shipping_company' 		=>  $shipping_company,
						'dimensions' 			=>  $dimensions,
						'ship_status' 			=>  $ship_status,
						'missing_item_notes' 	=>  $missing_item_notes,
						'notes' 				=>  $notes,
						'cost' 				    =>  $cost,
						'file_name' 			=>  !empty($image) ? $image : '',
						'state' 				=>  1,
						);
						$existing_enhanced_details = $this->_get_existing_enhanced_details($order_id);
						if(!empty($existing_enhanced_details)){
							if($image == ''){
								$insertData['file_name'] = $existing_enhanced_details['file_name'];
							}							
							$this->Common_Model->updateData(array('table' => 'order_enhanced_details', 'val' => $insertData, 'cond' => array('id' => $existing_enhanced_details['id'])));
							$message = "Record Updated Successfully.";
							}else{
							$this->Common_Model->insert(array('table' => 'order_enhanced_details', 'val' => $insertData));
							$message = "Record Added Successfully.";
						}
						$response['status'] = TRUE;
						$response['message'] = $message;
						$response['message_type'] = "default";
						}else{
						$response['status'] = FALSE;
						$response['message'] = 'Unable to Upload Image.';
						$response['message_type'] = "default";
					}
				}				
				}else{
				$response['status'] = FALSE;
				$response['message'] = "Session has Expired. Please login again.";
				$response['message_type'] = "default";				
			}
			echo json_encode($response);
		}
		public function order_enhanced_details_add(){
			$response = array();
			if ($this->session->get('logged_in')){
				$order_id = $this->request->getPost('select_order_id');
				if(empty($order_id)){
					$response['status'] = FALSE;
					$response['message'] = "Stock Check ID is missing";
					$response['message_type'] = "order_id";
					}else{
					// $margin = $this->request->getPost('margin');
					$margin = 0;
					$sc_date = $this->request->getPost('order_date');
					$stock_check_status = $this->request->getPost('stock_check_status');
					$customer = $this->request->getPost('customer');
					$customer_paid = $this->request->getPost('customer_paid');
					$sub_total = $this->request->getPost('sub_total');
					$tax = $this->request->getPost('tax');
					$assembly = $this->request->getPost('assembly');
					$shipping = $this->request->getPost('shipping');
					$payment_fee = $this->request->getPost('payment_fee');
					$fuel_charges = $this->request->getPost('fuel_charges');
					$weight = $this->request->getPost('weight');
					$vendor = $this->request->getPost('vendor');
					$vendor_q = $this->request->getPost('vendor_q');
					$vendor_so = $this->request->getPost('vendor_so');
					$vendor_amount = $this->request->getPost('vendor_amount');
					$shipping_company = $this->request->getPost('shipping_company');
					$dimensions = $this->request->getPost('dimensions');
					$ship_status = $this->request->getPost('ship_status');
					$missing_item_notes = $this->request->getPost('missing_item_notes');
					$notes = $this->request->getPost('notes');
					$cost = $this->request->getPost('cost');
					$image = '';
					$flag = TRUE;
					if(!empty($_FILES['file']['name'])){
						$file = $this->request->getFile('file');
						$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'doc', 'docx', 'pdf', 'xlsx', 'xls'];
						$upload_path = 'assets/admin/enhanced_details_img/';
						if ($file->isValid() && !$file->hasMoved()) {
							$fileExtension = $file->getClientExtension();
							if (in_array(strtolower($fileExtension), $allowed_extensions)) {
								$fileOriginalName = pathinfo($file->getName(), PATHINFO_FILENAME);
								$fileName = round(microtime(true)) . '_' . date('Y_m_d') . '.' . $fileExtension;
								if ($file->move($upload_path, $fileName)) {
									$image = $fileName;
								} else {
									$flag = FALSE;
									$response['status'] = FALSE;
									$response['message'] = "Failed to upload the file.";
									$response['message_type'] = "file";
									echo json_encode($response);
									exit;
								}
							} else {
								$flag = FALSE;
								$response['status'] = FALSE;
								$response['message'] = "Only .JPG, .JPEG, .PNG, .GIF, .DOC, .DOCX, .XLS and .PDF files are allowed.";
								$response['message_type'] = "file";
								echo json_encode($response);
								exit;
							}
						}
					}
					if($flag == TRUE){
						$insertData = array(
						'sc_id' 				=>  $order_id,
						'stock_check_status' 				=>  $stock_check_status,
						'sc_date'				=>	!empty($sc_date) ? date('Y-m-d', strtotime($sc_date)) : '',
						'customer'				=>	$customer,
						'customer_paid'			=> 	$customer_paid,
						'sub_total'				=>	$sub_total,
						'tax'					=>	$tax,
						'assembly'				=>	$assembly,
						'shipping'				=> 	$shipping,
						'payment_fee'			=>	$payment_fee,
						'fuel_charges'			=>	$fuel_charges,
						'weight'				=> 	$weight,
						'margin' 				=>  $margin,
						'vendor' 				=>  $vendor,
						'vendor_sc_q' 				=>  $vendor_q,
						'vendor_sale_order' 			=>  $vendor_so,
						'vendor_amount' 		=>  $vendor_amount,
						'shipping_company' 		=>  $shipping_company,
						'dimensions' 			=>  $dimensions,
						'ship_status' 			=>  $ship_status,
						'missing_item_notes' 	=>  $missing_item_notes,
						'notes' 				=>  $notes,
						'cost' 				    =>  $cost,
						'file_name' 			=>  !empty($image) ? $image : '',
						'state' 				=>  1,
						);
						$existing_enhanced_details = $this->_get_existing_enhanced_details($order_id);
						if(!empty($existing_enhanced_details)){
							if($image == ''){
								$insertData['file_name'] = $existing_enhanced_details['file_name'];
							}							
							$this->Common_Model->updateData(array('table' => 'order_enhanced_details', 'val' => $insertData, 'cond' => array('id' => $existing_enhanced_details['id'])));
							$message = "Record Updated Successfully.";
							}else{
							$this->Common_Model->insertData(array('table' => 'order_enhanced_details', 'val' => $insertData));
							$message = "Record Added Successfully.";
						}
						$response['status'] = TRUE;
						$response['message'] = $message;
						$response['message_type'] = "default";
						}else{
						$response['status'] = FALSE;
						$response['message'] = 'Unable to Upload Image.';
						$response['message_type'] = "default";
					}
				}				
				}else{
				$response['status'] = FALSE;
				$response['message'] = "Session has Expired. Please login again.";
				$response['message_type'] = "default";				
			}
			echo json_encode($response);
		}
		public function order_enhanced_details_list_bk_05_05_2023(){
			if (isset($this->session->userdata['logged_in'])){
				$selectData['fields'] ='oed.*, CONCAT(ur.first_name," ",ur.last_name) as customer, o.amount, IF(o.tax >= 1, o.tax, "Exempted") as tax, o.assemble_cabinetry_charged, IF(o.shipping_cost >= 1, o.shipping_cost, "-") as shipping_cost, o.order_amount, ROUND(SUM(o.credit_card_charges)+SUM(o.ach_charges)+SUM(o.debit_card_charges),2) as payment_fee,o.cart_product_weight, sc.id as sc_id, o.fuel_charges';
				$selectData['table'] ='order_enhanced_details as oed';
				$selectData['join'] =array('my_orders as o' => 'oed.order_id=o.id', 'user_register as ur' => 'o.user_id=ur.id','is_stock_check as sc' => 'sc.orders_id=o.id');
				$selectData['where'] =array('oed.state' => 1);
				$selectData['group_by'] ='o.id';
				$selectData['order_by'] ='oed.modified_at';
				$selectData['order_type'] ='DESC';
				$data = $this->Common_Model->SelectData($selectData);
				if(!empty($data) && is_array($data)){
					foreach($data as $key=>$value){
						$weight = json_decode($value['cart_product_weight']);
						$data[$key]['weight'] = isset($weight[0]) ? $weight[0] : 0;
					}
					}else{
					$data = array();
				}
				$this->data['data'] = $data;
				echo view('admin/include/header');
				echo view('admin/order_enhanced_details_list',$this->data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function order_enhanced_details_list(){
			if ($this->session->get('logged_in')) {
				$selectData['fields'] ='oed.*';
				$selectData['table'] ='order_enhanced_details as oed';
				$selectData['where'] =array('oed.state' => 1);
				$selectData['order_by'] ='oed.modified_at';
				$selectData['order_type'] ='DESC';
				$data = $this->Common_Model->SelectData($selectData);
				if(!empty($data) && is_array($data)){
					foreach($data as $key=>$value){
						$order_id = $this->Common_Model->SelectData(array('table' => 'is_stock_check', 'fields' => 'orders_id', 'format' => 'row', 'where' => array('id' => $value['sc_id'])));
						$data[$key]['order_id'] = !empty($order_id) ? $order_id['orders_id'] : '';
					}
					}else{
					$data = array();
				}
				$this->data['data'] = $data;
				echo view('admin/include/header');
				echo view('admin/order_enhanced_details_list',$this->data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function order_enhanced_details_edit($id = NULL){
			if ($this->session->get('logged_in') || empty($id)){
				$selectData['fields'] ='oed.*, sc.orders_id';
				$selectData['format'] = 'row';
				$selectData['table'] ='order_enhanced_details as oed';
				$selectData['where'] = 'oed.sc_id ='.$id;
				$selectData['join'] = array('is_stock_check as sc' => 'oed.sc_id = sc.id');
				$this->data['data'] = $this->Common_Model->SelectData($selectData);
				$this->data['id'] = trim($id);
				echo view('admin/include/header');
				echo view('admin/order_enhanced_details',$this->data);
				echo view('admin/include/footer');
				}else{
				return redirect()->to('admin');
			}
		}
		public function order_enhanced_details_export_csv_bk_05_05_2023(){
			// file name
			$filename = 'Order_tracker_details_CSV'.date('Ymd').'.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			$selectData['fields'] =' IF(sc.id != "", sc.id, "N/A"), oed.order_id, CONCAT(ur.first_name," ",ur.last_name) as customer, o.order_amount, IF(o.tax >= 1, o.tax, "Exempted") as tax, o.assemble_cabinetry_charged, IF(o.shipping_cost >= 1, o.shipping_cost, "-") as shipping_cost, ROUND(SUM(o.credit_card_charges)+SUM(o.ach_charges)+SUM(o.debit_card_charges),2) as payment_fee, oed.vendor, oed.vendor_q, oed.vendor_so, oed.shipping_company, (CASE oed.ship_status WHEN "1" THEN "Delivered" WHEN "2" THEN "Pending" WHEN "3" THEN "In Transition" ELSE "-" END) as shipping_status, o.cart_product_weight, oed.dimensions, oed.notes, oed.cost, o.fuel_charges';
			$selectData['table'] ='order_enhanced_details as oed';
			$selectData['join'] =array('my_orders as o' => 'oed.order_id=o.id', 'user_register as ur' => 'o.user_id=ur.id','is_stock_check as sc' => 'sc.orders_id=o.id');
			$selectData['where'] =array('oed.state' => 1);
			$selectData['group_by'] ='oed.id';
			$selectData['order_by'] ='oed.modified_at';
			$selectData['order_type'] ='DESC';
			$data = $this->Common_Model->SelectData($selectData);
			// file creation
			if(!empty($data)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("SC#","Order #","Customer Name","Customer Paid","Tax","Assembly","Shipping","Payment Charges","Vendor#","Vendor Q#","Vendor SO#","Shipping Company", "Shipping Status", "Weight", "Dimensions", "Notes","Profit Margin");
				fputcsv($file, $header);
				
				foreach ($data as $key=>$line){
					$line['margin'] = 0;
					$profit = 0;
					if($line['cost'] > 0){
						$excess_amount = (floatval($line['tax'])+floatval($line['assemble_cabinetry_charged'])+floatval($line['shipping_cost'])+floatval($line['payment_fee'])+floatval($line['fuel_charges']));
						$sub_total = (floatval($line['order_amount'])-floatval($excess_amount));
						$profit = $sub_total - $line['cost'];
						// $profit_percentage = (floatval($profit)/floatval($line['cost']))*100;
						$line['margin'] = $profit;
					}
					$weight = json_decode($line['cart_product_weight']); 
					$line['cart_product_weight'] = isset($weight[0]) ? $weight[0] : 0;
					unset($line['cost']);
					unset($line['fuel_charges']);
					fputcsv($file,$line);
				}
				fclose($file);
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("SC#","Order #","Customer Name","Customer Paid","Tax","Assembly","Shipping","Payment Charges","Vendor#","Vendor Q#","Vendor SO#","Shipping Company", "Shipping Status", "Weight", "Dimensions", "Notes","Profit Margin");
				fputcsv($file, $header);
				fclose($file);
				exit;
			}
		}
		public function order_enhanced_details_export_csv(){
			// file name
			$filename = 'Order_tracker_details_CSV'.date('Ymd').'.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			$selectData['fields'] ='oed.sc_id, IF(sc.orders_id = 0, "N/A", sc.orders_id) as order_id, CONCAT(ur.first_name," ",ur.last_name) as customer, IF(oed.customer_paid = "", "-", oed.customer_paid) as customer_paid, IF(oed.tax >= 1, oed.tax, "Exempted") as tax, IF(oed.assembly = "", "-", oed.assembly) as assembly, IF(oed.shipping = "", "-", oed.shipping) as shipping, IF(oed.payment_fee = "", "-", oed.payment_fee) as payment_fee, IF(oed.vendor = "", "-", oed.vendor) as vendor, IF(oed.vendor_sc_q = "", "-", oed.vendor_sc_q) as vendor_q, IF(oed.vendor_sale_order = "", "-", oed.vendor_sale_order) as vendor_so, IF(oed.shipping_company = "", "-", oed.shipping_company) as shipping_company, (CASE oed.ship_status WHEN "1" THEN "Delivered" WHEN "2" THEN "Pending" WHEN "3" THEN "In Transition" ELSE "-" END) as shipping_status, IF(oed.weight = "", "-", oed.weight) as weight, IF(oed.dimensions = "", "-", oed.dimensions) as dimensions, IF(oed.notes = "", "-", oed.notes) as notes, oed.fuel_charges, oed.vendor_amount';
			$selectData['table'] ='order_enhanced_details as oed';
			$selectData['join'] =array('is_stock_check as sc' => 'sc.id=oed.sc_id', 'user_register as ur' => 'sc.user_id=ur.id');
			$selectData['where'] =array('oed.state' => 1);
			$selectData['group_by'] ='oed.id';
			$selectData['order_by'] ='oed.modified_at';
			$selectData['order_type'] ='DESC';
			$data = $this->Common_Model->SelectData($selectData);
			// file creation
			if(!empty($data)){
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("SC#","Order #","Customer Name","Customer Paid","Tax","Assembly","Shipping","Payment Charges","Vendor#","Vendor Q#","Vendor SO#","Shipping Company", "Shipping Status", "Weight", "Dimensions", "Notes","Profit Margin");
				fputcsv($file, $header);
				
				foreach ($data as $key=>$line){
					$line['margin'] = 0;
					$profit = 0;
					if($line['vendor_amount'] > 0){
						$sale_price = is_numeric($line['customer_paid']) ? $line['customer_paid'] : 0;
						$vendor_amount = is_numeric($line['vendor_amount']) ? $line['vendor_amount'] : 0;
						$tax = is_numeric($line['tax']) ? $line['tax'] : 0;
						$assembly = is_numeric($line['assembly']) ? $line['assembly'] : 0;
						$shipping = is_numeric($line['shipping']) ? $line['shipping'] : 0;
						$payment_fee = is_numeric($line['payment_fee']) ? $line['payment_fee'] : 0;
						$fuel_charges = is_numeric($line['fuel_charges']) ? $line['fuel_charges'] : 0;
						$cost_price = ($vendor_amount+$tax+$assembly+$shipping+$payment_fee+$fuel_charges);
						$profit = $sale_price - $cost_price;
						$line['margin'] = $profit;
					}
					unset($line['vendor_amount']);
					unset($line['fuel_charges']);
					fputcsv($file,$line);
				}
				fclose($file);
				exit; 
				} else {
				ob_clean();
				$file = fopen('php://output', 'w');
				$header = array("SC#","Order #","Customer Name","Customer Paid","Tax","Assembly","Shipping","Payment Charges","Vendor#","Vendor Q#","Vendor SO#","Shipping Company", "Shipping Status", "Weight", "Dimensions", "Notes","Profit Margin");
				fputcsv($file, $header);
				fclose($file);
				exit;
			}
		}
		
		public function send_quickbook_order_data(){
			$id = $this->request->getUri()->getSegment(3);
			$result = $this->Admin_Model->get_all_order_data($id);
			if (empty($result[0]['quickbook_invoice_id']) || $result[0]['quickbook_invoice_id'] == 0) {
				ob_start();
				$this->createToken();
				$this->Quickbook_Model->invoice_create_new($result);
				ob_end_clean();
				$this->session->setTempdata('order_delete_msg', 'Order Updated in QuickBooks Successfully.', 5);
				return redirect()->to('admin/order_list');
			} else {
				$this->session->setTempdata('order_delete_msg', 'Order already exists in QuickBooks.', 5);
 				return redirect()->to('admin/order_list');
			}	
        }
        public function update_import_inventory_data_cron() {
			$token = $this->request->getPost('token');
			$valid_token = 'yXTz8JqfJ9GjpJOm0AEImPxFIobq97kuf0KWltDQoFF95lBTvv5b9SxODzRrIhQE'; 
			if ($token !== $valid_token) { 
				echo "Invalid token.";
				return;
			}
			$products = $this->db->table('cabinets_product')
                     ->select('*')
                     ->where('quickbook_status', 0)
                     ->limit(20)
                     ->get()
                     ->getResult();
            if (!empty($products)) {
                foreach ($products as $product) { 
                    $dataToSend = [
                        'catalogue' => $product->catalogue,
                        'label' => $product->label,
                        'sku' => $product->sku,
                        'cabinet_color' => $product->cabinet_color,
                        'weight' => $product->weight,
                        'cost' => $product->cost,
                        'description' => $product->description,
                        'manufacture_date' => $product->manufacture_date,
                        'image' => $product->image,
                        'quantity' => $product->quantity,
                        'assemble_cost' => $product->assemble_cost,
                        'status' => $product->status,
                    ];
                    
                    if (!empty($product->quickbook_product_id)) {
                        $quickID = $product->quickbook_product_id;
                        $this->createToken(); 
                        $result = $this->Quickbook_Model->import_update_all_data($quickID, $dataToSend);
                        if ($result) {
                            echo "Successfully updated product ID: " . $product->id . "<br>";
                        } else {
                            echo "Failed to update product ID: " . $product->id . "<br>";
                        }
                    } else {
                        $this->createToken(); 
                        $result = $this->Quickbook_Model->inventory_create($product->id, $dataToSend);
                        
                        if ($result) {
                            echo "Successfully created product in QuickBooks with ID: " . $product->id . "<br>";
                        } else {
                            echo "Failed to create product in QuickBooks with ID: " . $product->id . "<br>";
                        }
                    }
                }
            } else {
                echo "No products found";
            }
        }
		public function updateSet(){
			if(isset($_POST))
			{
				$order_id	=	$_POST['order_id'];
				$sc_id	=	$_POST['sc_id'];
				$mq_id	=	$_POST['mq_id'];
				$selectData['fields'] ='*';
				$selectData['table'] ='order_enhanced_details';
				$selectData['format'] ='row';
				if (!empty($order_id) && $order_id !== 'N/A' && $order_id != 0) {
					$selectData['where'] = array('order_id' => $order_id);
				} elseif (!empty($sc_id) && $sc_id !== 'N/A' && $sc_id != 0) {
					$selectData['where'] = array('sc_id' => $sc_id);
				} elseif (!empty($mq_id) && $mq_id !== 'N/A' && $mq_id != 0) {
					$selectData['where'] = array('mq_id' => $mq_id);
				}else{
					return false;
				}
				$isOrderExist = $this->Common_Model->SelectData($selectData);
				
				if(!empty($isOrderExist))
				{
					//unset($_POST['order_id']);
					$data2['val'] = $_POST;	
					if (!empty($sc_id) && $sc_id !== 'N/A' && $sc_id != 0) {
						$data2['cond'] = array('sc_id' => $sc_id); 
					} elseif(!empty($mq_id) && $mq_id !== 'N/A' && $mq_id != 0) {
						$data2['cond'] = array('mq_id' => $mq_id); 
					} elseif (!empty($order_id) && $order_id !== 'N/A' && $order_id != 0) {
						$data2['cond'] = array('order_id' => $order_id); 
					}else{
    					return false;
    				}
				// 	$data2['cond'] = array('order_id' => $order_id);
					$data2['table'] = "order_enhanced_details";
					$result2 = $this->Common_Model->updateData($data2);
					return true;
				}
				else
				{
					//$_POST['order_id'] = $order_id;
					$this->Common_Model->insertData(array('table' => 'order_enhanced_details', 'val' => $_POST));
					return true;
				}
			}
		}
		
		
		
		
		public function fetch_dashboard2_data()
        {
        	$start = isset($_POST['start']) ? (int) $_POST['start'] : 0;
        	$length = isset($_POST['length']) ? (int) $_POST['length'] : 10;
        	$search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
        	$search_condition = "";
        	if (!empty($search)) {
        		$search = $this->db->escapeLikeString($search);
        		$search_condition = "AND (order_number LIKE '%$search%' 
        			OR job_name LIKE '%$search%' 
        			OR customer LIKE '%$search%' 
        			OR quickbooks_number LIKE '%$search%')";
        	}
        	$order = "ORDER BY created_at DESC";
        	if(isset($_POST['order'])){
        		$column = $_POST['order'][0]['column'];
        		
        		$columnOrder = strtoupper($_POST['order'][0]['dir']);  // 'ASC' or 'DESC'
        
        		if ($columnOrder !== 'ASC' && $columnOrder !== 'DESC') {
        			$columnOrder = 'ASC';
        		}
        		if($column == 1){
        			$order = "ORDER BY created_at $columnOrder";
        		}
        		if($column == 2){
        			$order = "ORDER BY customer $columnOrder";
        		}
        		if($column == 3){
        			$order = "ORDER BY job_name $columnOrder";
        		}
        		if($column == 4){
        			$order = "ORDER BY sc_id $columnOrder";
        		}
        		if($column == 5){
        			$order = "ORDER BY order_number $columnOrder";
        		}
        		if($column == 6){
        			$order = "ORDER BY quickbooks_number $columnOrder";
        		}
        		if($column == 13){
        			$order = "ORDER BY order_amount $columnOrder";
        		}
        		if($column == 14){
        			$order = "ORDER BY sub_total $columnOrder";
        		}
        		if($column == 15){
        			$order = "ORDER BY shipping $columnOrder";
        		}
        		if($column == 16){
        			$order = "ORDER BY fuel_charges_updated $columnOrder";
        		}
        		if($column == 17){
        			$order = "ORDER BY assemble_cabinetry_charged $columnOrder";
        		}
        		if($column == 18){
        			$order = "ORDER BY tax_updated $columnOrder";
        		}
        		if($column == 22){
        			$order = "ORDER BY credit_card_charges $columnOrder";
        		}
        	}
        
        	$subquery = 'SELECT 
        		"my_orders" AS source,
        		o.id AS order_number,
        		o.job_name,
        		o.credit_card_charges,
        		o.all_cart_total,
        		o.fuel_charges,
        		CONCAT(ur.first_name, " ", ur.last_name) AS customer,
        		o.amount,
        		IF(o.tax >= 1, o.tax, "Exempted") AS tax,
        		o.assemble_cabinetry_charged,
        		IF(o.shipping_cost >= 1, o.shipping_cost, "-") AS shipping_cost,
        		o.order_amount,
        		o.cart_product_weight,
        		ROUND(SUM(o.credit_card_charges) + SUM(o.ach_charges) + SUM(o.debit_card_charges), 2) AS payment_fee,
        		sc.id AS sc_id,
        		mq.id AS mq_id,
        		o.quickbook_invoice_id AS quickbooks_number,
        		sc.created_at AS created_at,
        		o.sales_tax,
        		oed.tax AS tax_updated,
        		oed.fuel_charges AS fuel_charges_updated,
        		oed.shipping AS shipping_updated,
        		oed.stock_check_status,
        		oed.vendor_sc_q,
        		oed.vendor,
        		oed.customer_paid,
        		oed.team_paid,
        		oed.vendor_sale_order,
        		oed.vendor_amount,
        		oed.sub_total,
        		oed.miscellaneous,
        		oed.delivery
        		
        	FROM 
        		my_orders AS o
        	LEFT JOIN 
        		user_register AS ur ON o.user_id = ur.id
        	LEFT JOIN 
        		order_enhanced_details AS oed ON oed.order_id = o.id
        	LEFT JOIN 
        		is_stock_check AS sc ON sc.orders_id = o.id	
        	LEFT JOIN 
        		my_quote AS mq ON mq.orders_id = o.id		
        	WHERE 
        		o.state = 1 
        	GROUP BY 
        		o.id
        
        	UNION ALL
        
        	SELECT 
        		"my_quote" AS source,
        		mq.orders_id AS order_number,
        		mq.job_name,
        		NULL AS credit_card_charges,
        		NULL AS all_cart_total,
        		NULL AS fuel_charges,
        		CONCAT(ur.first_name, " ", ur.last_name) AS customer,
        		NULL AS amount,
        		NULL AS tax,
        		NULL AS assemble_cabinetry_charged,
        		NULL AS shipping_cost,
        		NULL AS order_amount,
        		NULL AS cart_product_weight,
        		NULL AS payment_fee,
        		NULL AS sc_id,
        		mq.id AS mq_id,
        		NULL AS quickbooks_number,
        		mq.created_at AS created_at,
        		NULL AS sales_tax,
        		oed.tax AS tax_updated,
        		oed.fuel_charges AS fuel_charges_updated,
        		oed.shipping AS shipping_updated,
        		oed.stock_check_status,
        		oed.vendor_sc_q,
        		oed.vendor,
        		oed.customer_paid,
        		oed.team_paid,
        		oed.vendor_sale_order,
        		oed.vendor_amount,
        		oed.sub_total,
        		oed.miscellaneous,
        		oed.delivery
        	FROM 
        		my_quote AS mq
        		
        	LEFT JOIN 
        		user_register AS ur ON mq.user_id = ur.id
        	LEFT JOIN 
        		order_enhanced_details AS oed ON oed.mq_id = mq.id			
        	WHERE 	mq.orders_id = 0 
        
        	UNION ALL
        
        	SELECT 
        		"is_stock_check" AS source,
        		sc.orders_id AS order_number,
        		sc.job_name,
        		NULL AS credit_card_charges,
        		NULL AS all_cart_total,
        		NULL AS fuel_charges,
        		CONCAT(ur.first_name, " ", ur.last_name) AS customer,
        		NULL AS amount,
        		NULL AS tax,
        		NULL AS assemble_cabinetry_charged,
        		NULL AS shipping_cost,
        		NULL AS order_amount,
        		NULL AS cart_product_weight,
        		NULL AS payment_fee,
        		sc.id AS sc_id,
        		NULL AS mq_id,
        		NULL AS quickbooks_number,
        		sc.created_at AS created_at,
        		NULL AS sales_tax,
        		oed.tax AS tax_updated,
        		oed.fuel_charges AS fuel_charges_updated,
        		oed.shipping AS shipping_updated,
        		oed.stock_check_status,
        		oed.vendor_sc_q,
        		oed.vendor,
        		oed.customer_paid,
        		oed.team_paid,
        		oed.vendor_sale_order,
        		oed.vendor_amount,
        		oed.sub_total,
        		oed.miscellaneous,
        		oed.delivery
        	FROM 
        		is_stock_check AS sc
        	LEFT JOIN 
        		order_enhanced_details AS oed ON oed.sc_id = sc.id		
        	LEFT JOIN 
        		user_register AS ur ON sc.user_id = ur.id
        	WHERE 	sc.orders_id = 0 ';
        
        	$sql = "SELECT * FROM ($subquery) AS combined_data WHERE 1=1 $search_condition $order LIMIT $start, $length";
        	$query = $this->db->query($sql);
        	$enhanced_data = json_decode(json_encode($query->getResult()), true);
        
        	$sqlCount = "SELECT COUNT(*) AS count FROM ($subquery) AS combined_data";
        	$queryCount = $this->db->query($sqlCount);
        	$row = $queryCount->getRow();
        	$rowCount = $row->count;
        
        	$filteredCountSql = "SELECT COUNT(*) as count FROM ($subquery) AS combined_data WHERE 1=1 $search_condition";
        	$filteredCountQuery = $this->db->query($filteredCountSql);
        	$filteredRow = $filteredCountQuery->getRow();
        	$filteredRowCount = $filteredRow->count;
        	
        	if(!empty($enhanced_data) && is_array($enhanced_data)){
        		foreach($enhanced_data as $enkey=> $enval){
        			$weight = json_decode($enval['cart_product_weight']);
        			$enhanced_data[$enkey]['weight'] = isset($weight[0]) ? $weight[0] : 0;
        		}
        	}else{
        		$enhanced_data = array();
        	}
        		$data = array(
        			"recordsTotal" => $rowCount,
        			"lastFiveEnhancedDetails" => $enhanced_data,
        			'recordsFiltered' => $filteredRowCount,
        		);
        		echo json_encode($data);
        		die();
        }


	}
