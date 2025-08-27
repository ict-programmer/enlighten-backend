<?php
	namespace App\Controllers;
	use App\Models\Admin_Model;
    use App\Models\Common_Model;
	use App\Libraries\Mathcaptcha;
	use App\Libraries\Send_email;
	use CodeIgniter\Controller;
	class Home extends BaseController
	{	
		public function __construct() {
			helper(['form', 'url', 'file']);
			$this->session = \Config\Services::session();
			$this->validation = \Config\Services::validation();
			$this->db = \Config\Database::connect();
			$this->Admin_Model = new Admin_Model();
			$this->Common_Model = new Common_Model();
			$this->pagination = \Config\Services::pagination();
			$this->send_email = new Send_email();
			$this->mathcaptcha = new Mathcaptcha();
			error_reporting(E_ALL & ~E_NOTICE);
			
		}
		public function index()
		{   
			$config =array(
			'question_format' => 'numeric',
			'operation' => 'addition',
			'answer_format' => 'numeric'
			);
			$this->mathcaptcha->init($config);
		    $data['math_captcha_question'] = $this->mathcaptcha->get_question();
			
		    $selectData['fields'] ='*';
			$selectData['table'] ='social_media_management';
			$socialData = $this->Common_Model->selectData($selectData);
			
			$data['social_data'] = $socialData;
			
		    $selectData['fields'] ='option_type,option_value';
			$selectData['table'] ='manage_home_page';
			$homePageData = $this->Common_Model->selectData($selectData);
			
			$data['header_sec_data'] = json_decode($homePageData[0]['option_value']);
			$data['topSecData'] = json_decode($homePageData[1]['option_value']);
			$data['distSecData'] = json_decode($homePageData[2]['option_value']);
			$data['doorSecPageData'] = json_decode($homePageData[3]['option_value'],true);
			$data['firstVidSecPageData'] = json_decode($homePageData[4]['option_value']);
			$data['SecVidSecPageData'] = json_decode($homePageData[5]['option_value']);
			$data['upFootSecData'] = json_decode($homePageData[6]['option_value']);
			$data['footBannerData'] = json_decode($homePageData[7]['option_value']);
            return view('front/template/header', $data)
            . view('front/homepage', $data)
            . view('front/template/footer', $data);
		}
		// public function homepage()
		// { 
		// 	$this->load->view('front/homepage');
		// }
		public function user_registration()
		{ 
			$config =array(
			'question_format' => 'numeric',
			'operation' => 'addition',
			'answer_format' => 'numeric'
			);
			$this->mathcaptcha->init($config);
	        $data['math_captcha_question'] = $this->mathcaptcha->get_question();
			return view('front/registration_form', $data);
		}
		public function password_check($pass)
		{
			if (preg_match('#[0-9]#', $pass)  && preg_match('/[A-Z]/', $pass) && preg_match('/[!@#$%^&*()\-_=+{};:,<.>§~]/', $pass)) {
				return TRUE;
			}
			$this->validation->setError('userpwd', 'Password must contain 1 capital letter, 1 special character and 1 numeric letter');
			return; 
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
				$this->validation->setError('useremail', "The Email field is required.");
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
					$this->validation->setError('useremail', "This $email is invalid email");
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
					$this->validation->setError('useremail', "This $email is already used");
					return;					
				}
			}
			
		}
		public function save_user_registration()
		{	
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
				'user_address' => [
					'label' => 'Address',
					'rules' => 'required',
				],
				'user_city' => [
					'label' => 'City',
					'rules' => 'required',
				],
				'user_county' => [
					'label' => 'County',
					'rules' => 'required',
				],
				'user_state' => [
					'label' => 'State',
					'rules' => 'required',
				],
				'user_zip' => [
					'label' => 'Zip Code',
					'rules' => 'required|min_length[5]|max_length[6]|is_numeric',
				],
				'user_country' => [
					'label' => 'Country',
					'rules' => 'required',
				],
				'userphone' => [
					'label' => 'Phone',
					'rules' => 'required|min_length[9]|max_length[10]|is_numeric',
				],
				'usercompanyname' => [
					'label' => 'Company Name',
					'rules' => 'required',
				],
				'userpwd' => [
					'label' => 'Password',
					'rules' => [
						'required',
						'min_length[6]',
						[$this, 'password_check'] 
					],
				],
				'passconf' => [
					'label' => 'Confirm Password',
					'rules' => 'required|matches[userpwd]',
				],
				'useremail' => [
					'label' => 'Email',
					'rules' => [
						'required',
						'valid_email',
						[$this, 'checkUniqueEmail'] 
					],
				],	
				'checkbox' => [
					'label' => 'Checkbox',
					'rules' => 'required',
				],
				'math_captcha' => [
					'label' => 'Math CAPTCHA',
					'rules' => [
						'required',
						[$this, 'check_math_captcha'] 
					],
				]		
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
				$capctha_ques = $this->mathcaptcha->get_question();
				$response = ['status' => false, 'errors' => $errors, 'cap_ques' => $capctha_ques];
				echo json_encode($response);
				exit; 
	  			
			}
			else
			{ 
				$username = $_POST['username'];
				$firstname = $_POST['firstname'];
				$lastname = $_POST['lastname'];
				$address = $_POST['user_address'];
				$city = $_POST['user_city'];
				$county = $_POST['user_county'];
				$state = $_POST['user_state'];
				$zip = $_POST['user_zip'];
				$country = $_POST['user_country'];
				$useremail = $_POST['useremail'];
				$userpwd = md5($_POST['userpwd']);
				$usertype = $_POST['usertype'];
				$userphone = $_POST['userphone'];
				$usercompanyname = $_POST['usercompanyname'];
				date_default_timezone_set("America/New_York");
				$now = date('Y-m-d H:i:s');
				$middlename = $_POST['middlename'];
				$robot_checkbox = !empty($_POST['robot_checkbox']) ? $_POST['robot_checkbox'] : '';
				
				$selectData['fields'] ='id';
				$selectData['table'] ='user_register';
				$selectData['where'] =array('user_type'=>'admin');
				$selectData['format'] = "row";
				$adminID = $this->Common_Model->SelectData($selectData);
				
				if($usertype == "representatives"){
					$parent_id = $adminID['id'];
					} else {
					/* $parent_id = ($_POST['user_select_rep']) ? $_POST['user_select_rep'] : ""; */
					$parent_id = 0;
				}
				
				$result = $this->Admin_Model->get_type_wise_point_factor($usertype);
				
				$data = array(
				'user_type'=>$usertype,
				'username'=>$username,
				'first_name'=>$firstname,
				'last_name'=>$lastname,
				'address'=>$address,
				'city'=>$city,
				'county'=>$county,
				'state'=>$state,
				'zipcode'=>$zip,
				'country'=>$country,
				'cell_phone'=>$userphone,
				'business_name'=>$usercompanyname,
				'email'=>$useremail,
				'password'=>$userpwd,
				'point_factor' => $result['0']->point_factor_percentage,
				'status'=>'not_approval',
				'parent_id'=> $parent_id,
				'create_at_date'=>$now	
				);
				
				if(empty($middlename) && empty($robot_checkbox))
				{
					$this->db->table('user_register')->insert($data);
					$last_id = $this->db->insertID();
					
					$data2 = array('user_id'=>$last_id);
					$res= $this->db->table('manage_commissions')->insert($data2);
					
					$data = array(
					'user_id'=>$last_id,
					'user_name'=>$username,
					'pwd'=>$userpwd,
					'role'=>$usertype	
					);
					
					$this->db->table('admin_login')->insert($data);
					$lastID = $this->db->insertID();
					if($lastID){
						
						//create customer in quick book
						//	$result = $this->Quickbook_Model->customerCreate($last_id, $username, $firstname, $lastname, $useremail);
						
						//send email to user
						
						$selectData1['fields'] ='email_content,email_subject,email_from';
						$selectData1['table'] ='manage_emails_content';
						$selectData1['where'] = array('email_slug' => 'register_user');
						$selectData1['format'] = 'row';
						$user_content = $this->Common_Model->SelectData($selectData1);
						
						$selectData2['fields'] ='email_content,email_subject,email_from';
						$selectData2['table'] ='manage_emails_content';
						$selectData2['where'] = array('email_slug' => 'register_admin');
						$selectData2['format'] = 'row';
						$admin_content = $this->Common_Model->SelectData($selectData2);	
						
						$to_email = $useremail;
						$user_sub = $user_content['email_subject'];
						
						$user_format_content = str_replace('{USERNAME}',$username,$user_content['email_content']);
						$user_msg = $user_format_content;  			
						/*$tempData['message'] = $user_msg;
							$tempData['name'] = $username;
						$bodyMessage =$this->load->view('front/email_template/common_email_template');*/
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

						//Email For Admin
						$to_email = ADMIN_EMAIL;
						// $to_email = "pjariyal@cogniter.com";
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
						$result = $this->send_email->process_email($email_data, $email_header, $email_from_admin);
						
						
						
						
						
						
						//pr($result); die;
						/*$result = $this->Common_Model->email_send($to_email,$user_sub,$user_msg);*/
						
						
						/*$admin_email = ADMIN_EMAIL;
							$admin_sub = "Regards new registeration.";
							$admin_msg = "Dear admin a new user ".$to_email."register with us.";
						$result1 = $this->Common_Model->email_send($admin_email,$admin_sub, $admin_msg);*/
						
						
						$response = "success";
						echo json_encode($response); 
						exit; 
						}else{
						$this->session->setTempdata('msg','',5); 
					}
				} 
				else 
				{	
					$response = "success";
					echo json_encode($response); 
					exit;
				}
				$response = "success";
				echo json_encode($response); 
				exit;
			}
			
		}
		
		public function login()
		{
			
			//$this->load->view('front/login_form');
			 return view('front/login_form');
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
		
        public function login_process()
        {
            $rules = [
				'login_useremail' => [
					'label' => 'Username',
					'rules' => 'required'
				],
				'login_userpwd' => [
					'label' => 'Password',
					'rules' => 'required'
				]
			];
            if (!$this->validate($rules)) {
                $errors = [];
                foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
                exit();
            } else {
                
                $email = $this->request->getPost('login_useremail');
                $password = md5($this->request->getPost('login_userpwd'));
                
                $query = $this->db->table('user_register')->where([
                    'username' => $email,
                    'password' => $password
                ])->get();
                //print_r($query);die;
                 $result = $query->getResult();
                //print_r($result);die;
                if (!empty($result)) {
                    $res = $result;
        
                    if ($res[0]->status === "approval") {
                        $session_data = [
                            'username' => $res[0]->username,
                            'userid' => $res[0]->id,
                            'role' => $res[0]->user_type,
                            'point_factor' => $res[0]->point_factor,
                            'door_point_factor' => $res[0]->door_point_factor,
                            'parent_id' => $res[0]->parent_id,
                            'email' => $res[0]->email
                        ];
                        //$this->session->set_userdata('logged_in', $session_data);
                        $this->session->set('logged_in', $session_data);
                        if (!empty($this->request->getPost("remember"))) {
                            setcookie("loginId", $email, time() + (10 * 365 * 24 * 60 * 60));
                            setcookie("loginPass", $this->request->getPost('login_userpwd'), time() + (10 * 365 * 24 * 60 * 60));
                        } else {
                            setcookie("loginId", "", time() - 3600); 
                            setcookie("loginPass", "", time() - 3600);
                        }
                        $response ="success";
                    } else {
                        $response['login_error'] = 'You are not approved to access this account. Please contact to your administrator.';
                    }
                } else {
                    $response['login_error'] = 'Invalid Login. User not found.';
                }
            }
            
            echo json_encode($response);
        }
		
		
		
		function forgotpassword(){
			echo view('front/forgot_password');
		}
		function set_password(){
			$rules = [
				'login_useremail' => [
					'label' => 'Email',
					'rules' => 'required|valid_email'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
                    $errors[$key] = strip_tags($this->validation->getError($key));
				}
                $response = ['status' => false, 'errors' => $errors];
                echo json_encode($response);
				exit();
				} else {
				$email =  $this->request->getPost('login_useremail');
				$selectData = array('table' => 'user_register','where' => array('email' => $email));
				$result = $this->Common_Model->SelectData($selectData);
				if(empty($result)){
					$error_log = array('login_useremail' => 'Please check your email this email is not registered with us.');
					$response = ['status' => false, 'errors' => $error_log];
					echo json_encode($response);
					exit();
					
					}else{
					$name = $result[0]['first_name'];	
					helper('text');
					$random_password = random_string('alnum',8);
					$special_char =random_char(2);
					$password = $random_password.''.$special_char;
					
					$data['val'] = array('password' => md5($password));
					$data['cond'] = array('email' => $email);
					$data['table'] = "user_register";
					$data_a['val'] = array('pwd' => md5($password));
					$data_a['cond'] = array('user_id' => $result[0]['id']);
					$data_a['table'] = "admin_login";
					$result = $this->Common_Model->updateData($data);
					if(empty($result)){
					$result = $this->Common_Model->updateData($data_a);
					}
					
					if(!empty($result)){
						$selectData['fields'] ='email_content,email_subject,email_from';
						$selectData['table'] ='manage_emails_content';
						$selectData['where'] = array('email_slug' => 'forgot_password_user');
						$selectData['format'] = 'row';
						$user_content = $this->Common_Model->SelectData($selectData);
						
						$to_email = $email;
						// $to_email = "pjariyal@cogniter.com";
						$user_sub = $user_content['email_subject'];
						$user_format_content = str_replace('{USERNAME}',$name,$user_content['email_content']);
						$user_formatted_content = str_replace('{PASSWORD}',$password,$user_format_content);
						$admin_msg = $user_formatted_content;
						
						$email_data = array(
						'USER_DISPLAY_NAME' => '',
						'BODY_MESSAGE' => $admin_msg,
						);
						
						$email_header = array(
			            'to_email'  => $to_email,
			            'subject'   => $user_sub
						);
						$email_from = getEmailsDetail($user_content['email_from']);
						$email_from['smtp_pass'] = base64_decode($email_from['smtp_pass']);
						$result_email = $this->send_email->process_email($email_data, $email_header, $email_from);
						if(!empty($result_email)){
							$response = ['status' => true];
							echo json_encode($response);
							exit();
						}
						
						}else{
						$error_log = array('login_useremail' => 'Email is not updated.');
						$response = ['status' => false, 'errors' => $error_log];
						echo json_encode($response);
						exit();
					}
				}
				
			}
		}
		
		public function getUserCounties()
		{
			$config =array(
			'question_format' => 'numeric',
			'operation' => 'addition',
			'answer_format' => 'numeric'
			);
			$this->mathcaptcha->init($config);
			$capctha_ques = $this->mathcaptcha->get_question();
			
			$state = $this->request->getPost('state');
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
				
				$html ="<select id='user_county' name = 'user_county'><option value=''>--Select Your County--</option>";
				foreach($counties as $counties_val){ 
					$html .=	"<option value='".$counties_val['counties']."'>".$counties_val['counties']."</option>";		
				}
				$html .="</select>";
				$html .="<div class='err' style='color: red;'></div>";
				} else {
				$html ="<input type='text' name='user_county' id='user_county'  value ='' />";
				$html .="<div class='err' style='color: red;'></div>";
			}
			$response = ['status' => true, 'html' => $html, 'cap_ques' => $capctha_ques];
			echo json_encode($response);
			
		}
		
		private function _get_footer_data(){
			$config =array(
			'question_format' => 'numeric',
			'operation' => 'addition',
			'answer_format' => 'numeric'
			);
			$this->mathcaptcha->init($config);
			$data['math_captcha_question'] = $this->mathcaptcha->get_question();
			
			$selectData['fields'] ='*';
			$selectData['table'] ='social_media_management';
			$socialData = $this->Common_Model->SelectData($selectData);
			
			$data['social_data'] = $socialData;
			
			$selectData['fields'] ='option_type,option_value';
			$selectData['table'] ='manage_home_page';
			$homePageData = $this->Common_Model->SelectData($selectData);
			
			
			$data['header_sec_data'] = json_decode($homePageData[0]['option_value']);
			$data['topSecData'] = json_decode($homePageData[1]['option_value']);
			$data['distSecData'] = json_decode($homePageData[2]['option_value']);
			$data['doorSecPageData'] = json_decode($homePageData[3]['option_value'],true);
			$data['firstVidSecPageData'] = json_decode($homePageData[4]['option_value']);
			$data['SecVidSecPageData'] = json_decode($homePageData[5]['option_value']);
			$data['upFootSecData'] = json_decode($homePageData[6]['option_value']);
			$data['footBannerData'] = json_decode($homePageData[7]['option_value']);
			return $data;
		}
		public function about_us(){
			$this->data['about_us_data'] = $this->Common_Model->SelectData(array('table' => 'about_us_settings', 'format' => 'row'));
			$this->data['about_us_team_members'] = $this->Common_Model->SelectData(array('table' => 'about_us_team_members', 'where' => array('state' => 1)));
			$data = $this->_get_footer_data();
			return view('front/template/header', $data)
            . view('front/about_us', $this->data)
            . view('front/template/footer', $data);
		}
		public function contact_us(){
			$this->data['contact_us_data'] = $this->Common_Model->SelectData(array('table' => 'meta_info', 'format' => 'row', 'where' => array('type' => 'contact_us')));
			$this->data['data'] = $this->_get_footer_data();
			return view('front/template/header', $this->data['data'])
             . view('front/contact_us', $this->data);
		}
		
	}	