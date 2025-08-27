<?php
namespace App\Controllers;
use App\Models\Admin_Model;
use App\Models\Common_Model;
use App\Models\Import_model;

class Manage_settings extends BaseController
{
	public function __construct(){
		helper(['form', 'url', 'file']);
		$this->session = \Config\Services::session();
		$this->validation = \Config\Services::validation();
		$this->pagination = \Config\Services::pagination();
		$this->Admin_Model = new Admin_Model();
		$this->Common_Model = new Common_Model();
		$this->Import_model = new Import_model();
		$this->db = \Config\Database::connect();
		error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
	}
	public function about_us_settings(){
		if ($this->session->get('logged_in')){
			$selectData['format'] = 'row';
			$selectData['fields'] = 'about_us_settings.*';
			$selectData['table'] = 'about_us_settings';
			$this->data['data'] = $this->Common_Model->SelectData($selectData);
			$this->data['team_members'] = $this->Common_Model->SelectData(array('table' => 'about_us_team_members', 'where' => array('state' => 1)));
			$this->data['member_count'] = count($this->data['team_members']);
			echo view('admin/include/header');
			echo view('admin/about_us_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}		
	public function about_us_settings_add(){
		if ($this->session->get('logged_in')){
			$member_count = $this->request->getPost('member_count');
			$rules = [
				'title' => [
					'label' => 'Title',
					'rules' => 'trim|required'
				],
				'description' => [
					'label' => 'Description',
					'rules' => 'trim|required'
				],
				'meta_title' => [
					'label' => 'Meta Title',
					'rules' => 'trim|required'
				],
				'meta_keywords' => [
					'label' => 'Meta Keywords',
					'rules' => 'trim|required'
				],
				'meta_description' => [
					'label' => 'Meta Description',
					'rules' => 'trim|required'
				]
			];
			for($key = 1; $key <= $member_count; $key++) {
				if(isset($_POST['member_title_'.$key]) && isset($_POST['member_description_'.$key])){
					$rules = array_merge($rules, [
						'member_title_'.$key => [
							'label' => 'Member Title',
							'rules' => 'trim|required'
						],
						'member_description_'.$key => [
							'label' => 'Member Description',
							'rules' => 'trim|required|max_length[200]'
						]
					]);
					if(!isset($_POST['member_id_'.$key])){
						if(empty($_FILES['file_'.$key]['name'])){
						$rules = array_merge($rules, [
							'file_'.$key => [
								'label' => 'Member Image',
								'rules' => 'required'
							]
						]);
							$errors['file_'.$key] = "Member Image is required";
						}
					}
				}
			}
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{			
				$selectData['format'] = 'row';
				$selectData['fields'] = 'about_us_settings.*';
				$selectData['table'] = 'about_us_settings';
				$data = $this->Common_Model->SelectData($selectData);
				$title = $this->request->getPost('title');
				$description = $this->request->getPost('description');
				$meta_title = $this->request->getPost('meta_title');
				$meta_keywords = $this->request->getPost('meta_keywords');
				$meta_description = $this->request->getPost('meta_description');
				$insertData = array(
					'title' 				=>  $title,
					'description' 			=>  $description,
					'meta_title' 			=>  $meta_title,
					'meta_keywords' 		=>  $meta_keywords,
					'meta_description' 		=>  $meta_description
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'about_us_settings', 'val' => $insertData, 'cond' => array('id' => $data['id'])));
					$id = $data['id'];
				}else{
					$id = $this->Common_Model->insertData(array('table' => 'about_us_settings', 'val' => $insertData));
				}
				if(!empty($id)){
					for($key = 1; $key <= $member_count; $key++) {
						if(isset($_POST['member_title_'.$key])){
							$member_title = $this->request->getPost('member_title_'.$key);
							$member_description = $this->request->getPost('member_description_'.$key);
							$member_flag = $this->request->getPost('member_flag_'.$key);
							$member_id = $this->request->getPost('member_id_'.$key);
							$old_member_image = $this->request->getPost('old_file_'.$key);
							$image = '';
							if(!empty($_FILES['file_'.$key]['name'])){
								$file = $this->request->getFile('file_'.$key);
								$upload_path = 'assets/admin/team_members/';
								$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];	
								//Load upload library and initialize configuration
								if ($file->isValid() && !$file->hasMoved()) {
									if (in_array($file->getClientMimeType(), $allowed_types)) {
												$fileName = $file->getName();
										if (file_exists($upload_path . '/' . $fileName)) {
											$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
										}
										if ($file->move($upload_path, $fileName)) {
											$image = $fileName; 
										}
										else {
											$response['status'] = FALSE;
											$response['errors']['file_' . $key . '_err'] = 'Failed to move the uploaded file.';
											echo json_encode($response);
											exit;
										}
									}
								}else{
									$flag = FALSE;
									$response['status'] = FALSE;
									$response['errors']['file_'.$key.'_err'] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
									echo json_encode($response);
									exit;
								}
							}
							if(!empty($member_id)){
								if(empty($image)){
									$image = $old_member_image;
								}
								$updateMemberData = array(
									'member_title'	=> $member_title,
									'member_description' => $member_description,
									'state' => $member_flag,
									'member_image'=> $image,
								);
								$this->Common_Model->updateData(array('table' => 'about_us_team_members', 'val' => $updateMemberData, 'cond' => array('id' => $member_id)));
							}else{
								$insertMemberData = array(
									'member_title'	=> $member_title,
									'member_description' => $member_description,
									'state' => 1,
									'member_image'=> $image,
								);
								$id = $this->Common_Model->insertData(array('table' => 'about_us_team_members', 'val' => $insertMemberData));
							}
						}
					}
				}
				$response = ['status' => true, 'message' => "Record updated Successfully."];
				echo json_encode($response);
				exit;
			}		
		}else{
			$response = ['status' => false, 'message' => "Session Expired."];
				echo json_encode($response);
				exit;
		}
	}
	/*public function blog_pages_list(){
			if ($this->session->get('logged_in')){
				$selectData['fields'] = 'blog_posts.*';
				$selectData['table'] = 'blog_posts';
				$selectData['where'] = 'state != -1';
				$selectData['order_by'] = 'blog_posts.id';
				$selectData['order_type'] = 'DESC';
				$this->data['data'] = $this->Common_Model->SelectData($selectData);
				echo view('admin/include/header');
				echo view('admin/blog_posts_list',$this->data);
				echo view('admin/include/footer');
			}else{
				return redirect()->to('admin');
			}
	}
	public function add_blog_posts($id = NULL){
		if ($this->session->get('logged_in')){
			$this->data['data'] = array();
			if(!empty($id)){
				$form_type = 'edit';
				$selectData['format'] = 'row';
				$selectData['fields'] = 'blog_posts.*';
				$selectData['table'] = 'blog_posts';
				$selectData['where'] = 'blog_posts.id = '.$id;
				$this->data['data'] = $this->Common_Model->SelectData($selectData);
			}
			echo view('admin/include/header');
			echo view('admin/blog_posts_add',$this->data);
			echo view('admin/include/footer');
		}else{
			return redirect()->to('admin');
		}
	}	
	public function blog_posts_add($id = NULL){
		if ($this->session->get('logged_in')){
			$title = $this->request->getPost('title');
			$description = $this->request->getPost('description');
			$short_description = $this->request->getPost('short_description');
			$meta_title = $this->request->getPost('meta_title');
			$meta_keywords = $this->request->getPost('meta_keywords');
			$meta_description = $this->request->getPost('meta_description');
			$blog_id = $this->request->getPost('blog_id');
			$old_file = $this->request->getPost('old_file');
			$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
			$image = '';
			$rules = [
				'title' => [
					'label' => 'Title',
					'rules' => 'trim|required'
				],
				'description' => [
					'label' => 'Description',
					'rules' => 'trim|required'
				],
				'short_description' => [
					'label' => 'Short Description',
					'rules' => 'trim|required|max_length[200]'
				],
				'meta_title' => [
					'label' => 'Meta Title',
					'rules' => 'trim|required'
				],
				'meta_keywords' => [
					'label' => 'Meta Keywords',
					'rules' => 'trim|required'
				],
				'meta_description' => [
					'label' => 'Meta Description',
					'rules' => 'trim|required'
				]
			];
			if(empty($blog_id) && empty($_FILES['file']['name'])){
				$rules = array_merge($rules, [
							'file' => [
								'label' => 'Blog Image',
								'rules' => 'required'
							]
				]);
				$errors['file'] = "Blog Image is required";
			}
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				if(!empty($_FILES['file']['name'])){
					$file = $this->request->getFile('file');
					$upload_path = 'assets/admin/blog_images/';
					$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];		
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
					}else{
						$flag = FALSE;
						$response['status'] = FALSE;
						$response['errors']['file_err'] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
						echo json_encode($response);
						exit;
					}
				}
				$count = 1;
				while($this->_slug_exist($slug)){
					$slug = $slug.'-'.$count++;
				}
				
				$data = array(
					'title' => $title,
					'description' => $description,
					'short_description' => $short_description,
					'image' => $image,
					'slug' => $slug,
					'meta_title' => $meta_title,
					'meta_keywords' => $meta_keywords,
					'meta_description' => $meta_description,
					'state' => 1
				);				
				if(!empty($blog_id)){
					if(empty($image)){
						$data['image'] = $old_file;
					}
					$this->Common_Model->updateData(array('table' => 'blog_posts', 'val' => $data, 'cond' => array('id' => $blog_id)));
					$response = ['status' => true, 'message' => "Record updated Successfully."];
				}else{
					$this->Common_Model->insertData(array('table' => 'blog_posts', 'val' => $data));
					$response = ['status' => true, 'message' => "Record added Successfully."];
				}
				echo json_encode($response);
				exit;
			}
		}else{
			return redirect()->to('admin');
		}
	}
	private function _slug_exist($slug = NULL){
		$check_slug_exists = $this->Common_Model->SelectData(array('table' => 'blog_posts', 'where' => array('slug' => $slug)));
		if(!empty($check_slug_exists)){
			return TRUE;
		}else{
			return FALSE;
		}
	}
	public function blog_posts_delete(){
		if ($this->session->get('logged_in')){
			$id = $this->request->getUri()->getSegment(3);
			$this->Common_Model->updateData(array('table' => 'blog_posts', 'val' => array('state' => -1), 'cond' => array('id' => $id)));
			$response = ['status' => true, 'message' => "Record Deleted Successfully."];
			echo json_encode($response);
			exit;
		}else{
			return redirect()->to('admin');
		}
	}*/	
	public function registration_page_settings(){
		if ($this->session->get('logged_in')){
			$selectData['format'] = 'row';
			$selectData['fields'] = 'registration_page_settings.*';
			$selectData['table'] = 'registration_page_settings';
			$this->data['data'] = $this->Common_Model->SelectData($selectData);
			echo view('admin/include/header');
			echo view('admin/registration_page_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function registration_page_settings_add(){
		if ($this->session->get('logged_in')){
			$representative = $this->request->getPost('representative');
			$distributor = $this->request->getPost('distributor');
			$showroom = $this->request->getPost('showroom');
			$dealer = $this->request->getPost('dealer');
			$installer = $this->request->getPost('installer');
			$meta_title = $this->request->getPost('meta_title');
			$meta_keywords = $this->request->getPost('meta_keywords');
			$meta_description = $this->request->getPost('meta_description');
			$rules = [
				'representative' => [
					'label' => 'Representative',
					'rules' => 'trim|required'
				],
				'distributor' => [
					'label' => 'Distributor',
					'rules' => 'trim|required'
				],
				'showroom' => [
					'label' => 'Showroom',
					'rules' => 'trim|required'
				],
				'dealer' => [
					'label' => 'Dealer',
					'rules' => 'trim|required'
				],
				'installer' => [
					'label' => 'Installer',
					'rules' => 'trim|required'
				],
				'meta_title' => [
					'label' => 'Meta Title',
					'rules' => 'trim|required'
				],
				'meta_keywords' => [
					'label' => 'Meta Keywords',
					'rules' => 'trim|required'
				],
				'meta_description' => [
					'label' => 'Meta Description',
					'rules' => 'trim|required'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				$selectData['format'] = 'row';
				$selectData['fields'] = 'registration_page_settings.*';
				$selectData['table'] = 'registration_page_settings';
				$data = $this->Common_Model->SelectData($selectData);
				$insertData = array(
					'representative_content' => $representative,
					'distributor_content' => $distributor,
					'showroom_content' => $showroom,
					'dealer_content' => $dealer,
					'installer_content' => $installer,
					'meta_title' => $meta_title,
					'meta_keywords' => $meta_keywords,
					'meta_description' => $meta_description
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'registration_page_settings', 'val' => $insertData, 'cond' =>array('id' => $data['id'])));
					$response = ['status' => true, 'message' => 'Record updated Successfully.'];
				}else{
					$this->Common_Model->insertData(array('table' => 'registration_page_settings', 'val' => $insertData));
					$response = ['status' => true, 'message' => 'Record added Successfully'];
				}
				echo json_encode($response);
			}		
		}else{
			return redirect()->to('admin');
		}
	}
	public function contact_us_settings(){
		if ($this->session->get('logged_in')){
			$selectData['format'] = 'row';
			$selectData['fields'] = 'meta_info.*';
			$selectData['where'] = array('type' => 'contact_us');
			$selectData['table'] = 'meta_info';
			$this->data['data'] = $this->Common_Model->SelectData($selectData);
			echo view('admin/include/header');
			echo view('admin/contact_us_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function contact_us_settings_add(){
		if ($this->session->get('logged_in')){
			$meta_title = $this->request->getPost('meta_title');
			$meta_keywords = $this->request->getPost('meta_keywords');
			$meta_description = $this->request->getPost('meta_description');
			$rules = [
				'meta_title' => [
					'label' => 'Meta Title',
					'rules' => 'trim|required'
				],
				'meta_keywords' => [
					'label' => 'Meta Keywords',
					'rules' => 'trim|required'
				],
				'meta_description' => [
					'label' => 'Meta Description',
					'rules' => 'trim|required'
				]
			];	
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				$selectData['format'] = 'row';
				$selectData['fields'] = 'meta_info.*';
				$selectData['where'] = array('type' => 'contact_us');
				$selectData['table'] = 'meta_info';
				$data = $this->Common_Model->SelectData($selectData);
				$insertData = array(
					'meta_title' => $meta_title,
					'meta_keywords' => $meta_keywords,
					'meta_description' => $meta_description
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'meta_info', 'val' => $insertData, 'cond' =>array('id' => $data['id'])));
					$response = ['status' => true, 'message' => 'Record updated Successfully.'];
				}else{
					$insertData['type'] = 'contact_us';
					$this->Common_Model->insertData(array('table' => 'meta_info', 'val' => $insertData));
					$response = ['status' => true, 'message' => 'Record added Successfully'];
				}
				echo json_encode($response);
			}		
		}else{
			return redirect()->to('admin');
		}
	}
	public function door_catalog_settings(){
		if ($this->session->get('logged_in')){
			$selectData['format'] = 'row';
			$selectData['fields'] = 'meta_info.*';
			$selectData['where'] = array('type' => 'door_catalog');
			$selectData['table'] = 'meta_info';
			$this->data['data'] = $this->Common_Model->SelectData($selectData);
			echo view('admin/include/header');
			echo view('admin/door_catalog_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function door_catalog_settings_add(){
		if ($this->session->get('logged_in')){
			$meta_title = $this->request->getPost('meta_title');
			$meta_keywords = $this->request->getPost('meta_keywords');
			$meta_description = $this->request->getPost('meta_description');
			$rules = [
				'meta_title' => [
					'label' => 'Meta Title',
					'rules' => 'trim|required'
				],
				'meta_keywords' => [
					'label' => 'Meta Keywords',
					'rules' => 'trim|required'
				],
				'meta_description' => [
					'label' => 'Meta Description',
					'rules' => 'trim|required'
				]
			];	
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				$selectData['format'] = 'row';
				$selectData['fields'] = 'meta_info.*';
				$selectData['where'] = array('type' => 'door_catalog');
				$selectData['table'] = 'meta_info';
				$data = $this->Common_Model->SelectData($selectData);
				$insertData = array(
					'meta_title' => $meta_title,
					'meta_keywords' => $meta_keywords,
					'meta_description' => $meta_description
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'meta_info', 'val' => $insertData, 'cond' =>array('id' => $data['id'])));
					$response = ['status' => true, 'message' => 'Record updated Successfully.'];
				}else{
					$insertData['type'] = 'door_catalog';
					$this->Common_Model->insertData(array('table' => 'meta_info', 'val' => $insertData));
					$response = ['status' => true, 'message' => 'Record added Successfully'];
				}
				echo json_encode($response);
			}		
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_banner_settings(){
		if ($this->session->get('logged_in')){
			$selectData['fields'] = 'homepage_banners.*';
			$selectData['table'] = 'homepage_banners';
			$selectData['where'] = array('state' => 1);
			$banner_data = $this->Common_Model->SelectData($selectData);
			$this->data['data'] = $banner_data;
			$this->data['banner_count'] = count($banner_data);
			echo view('admin/include/header');
			echo view('admin/homepage_banner_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_banner_settings_add(){
		if ($this->session->get('logged_in')){
			$banner_count = $this->request->getPost('banner_count');
			$rules = [
				'banner_count' => [
					'label' => 'Banner Count',
					'rules' => 'required'
				]
			];
			$counter = 0;
			for($key = 1; $key <= $banner_count; $key++) {
				if(isset($_POST['description_'.$key])){
					$rules = array_merge($rules, [
							'description_'.$key => [
								'label' => 'Description',
								'rules' => 'trim|required'
							]
						]);
					if(!isset($_POST['banner_id_'.$key])){
						if(empty($_FILES['banner_file_'.$key]['name'])){
							$rules = array_merge($rules, [
							'banner_file_'.$key => [
								'label' => 'Banner Image',
								'rules' => 'required'
							]
							]);
							$errors['banner_file_'.$key] = "Banner Image is required";
						}
						$counter++;
					}else if($_POST['banner_flag_'.$key] != -1){
						$counter++;
					}					
				}
			}
			if($counter < 2 || $counter > 5){
				$errors['banner_count'] = "There are maximum 5 banners and atleast 2 banners allowed.";
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				for($key = 1; $key <= $banner_count; $key++) {
					if(isset($_FILES['banner_file_'.$key])){
						$description = $this->request->getPost('description_'.$key);
						$banner_flag = $this->request->getPost('banner_flag_'.$key);
						$banner_id = $this->request->getPost('banner_id_'.$key);
						$old_banner_image = $this->request->getPost('old_file_'.$key);
						$image = '';
						if(!empty($_FILES['banner_file_'.$key]['name'])){
							$file = $this->request->getFile('banner_file_'.$key);
							$upload_path = 'assets/admin/homepage_banners/';
							$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];	
								//Load upload library and initialize configuration
							if ($file->isValid() && !$file->hasMoved()) {
								if (in_array($file->getClientMimeType(), $allowed_types)) {
									$fileName = $file->getName();
										if (file_exists($upload_path . '/' . $fileName)) {
											$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
										}
										if ($file->move($upload_path, $fileName)) {
											$image = $fileName; 
										}
										else {
											$response['status'] = FALSE;
											$response['errors']['banner_file_' . $key . '_err'] = 'Failed to move the uploaded file.';
											echo json_encode($response);
											exit;
										}
									}
								}else{
									$flag = FALSE;
									$response['status'] = FALSE;
									$response['errors']['banner_file_' . $key . '_err'] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
									echo json_encode($response);
									exit;
								}
						}
						if(!empty($banner_id)){
							if(empty($image)){
								$image = $old_banner_image;
							}
							$updateBannerData = array(
								'state' => $banner_flag,
								'file'=> $image,
								'description' => $description
							);
							$this->Common_Model->updateData(array('table' => 'homepage_banners', 'val' => $updateBannerData, 'cond' => array('id' => $banner_id)));
						}else{
							$insertBannerData = array(
								'state' => 1,
								'file'=> $image,
								'description' => $description
							);
							$id = $this->Common_Model->insertData(array('table' => 'homepage_banners', 'val' => $insertBannerData));
						}
					}
				}
				$response = ['status' => true, 'message' => "Record updated Successfully."];
				echo json_encode($response);
				exit;
			}		
		}else{
			$response = ['status' => false, 'message' => "Session Expired."];
			echo json_encode($response);
			exit;
		}
	}
	public function about_company_settings(){
		if ($this->session->get('logged_in')){
			$this->data['data'] = array();
			$selectData['format'] = 'row';
			$selectData['fields'] = 'manage_home_page.*';
			$selectData['where'] = array('section_type' => 'brief_about_company');
			$selectData['table'] = 'manage_home_page';
			$data = $this->Common_Model->SelectData($selectData);
			if(!empty($data)){
				$this->data['data'] = json_decode($data['option_value'],true);
			}
			echo view('admin/include/header');
			echo view('admin/about_company_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function about_company_settings_add(){
		if ($this->session->get('logged_in')){
			$about_company = $this->request->getPost('about_company');
			$rules = [
				'about_company' => [
					'label' => 'Description',
					'rules' => 'trim|required'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				$selectData['format'] = 'row';
				$selectData['fields'] = 'manage_home_page.*';
				$selectData['where'] = array('section_type' => 'brief_about_company');
				$selectData['table'] = 'manage_home_page';
				$data = $this->Common_Model->SelectData($selectData);
				$insertData = array(
					'about_company' => $about_company
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'manage_home_page', 'val' => array('option_value' => json_encode($insertData)), 'cond' =>array('id' => $data['id'])));
					$response = ['status' => true, 'message' => 'Record updated Successfully.'];
				}else{
					$this->Common_Model->insertData(array('table' => 'manage_home_page', 'val' => array('section_type' => 'brief_about_company', 'option_type' => 'brief_about_company', 'option_value' => json_encode($insertData))));
					$response = ['status' => true, 'message' => 'Record added Successfully'];
				}
				echo json_encode($response);
			}		
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_usp_settings(){
		if ($this->session->get('logged_in')){
			$this->data['data'] = array();
			$selectData['format'] = 'row';
			$selectData['fields'] = 'manage_home_page.*';
			$selectData['where'] = array('section_type' => 'homepage_usp');
			$selectData['table'] = 'manage_home_page';
			$data = $this->Common_Model->SelectData($selectData);
			if(!empty($data)){
				$this->data['data'] = json_decode($data['option_value'],true);
			}
			echo view('admin/include/header');
			echo view('admin/homepage_usp_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_usp_settings_add(){
		if ($this->session->get('logged_in')){
			$usp = $this->request->getPost('usp');
			$rules = [
				'usp' => [
					'label' => 'USP',
					'rules' => 'trim|required'
				]
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				$selectData['format'] = 'row';
				$selectData['fields'] = 'manage_home_page.*';
				$selectData['where'] = array('section_type' => 'homepage_usp');
				$selectData['table'] = 'manage_home_page';
				$data = $this->Common_Model->SelectData($selectData);
				$insertData = array(
					'usp' => $usp
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'manage_home_page', 'val' => array('option_value' => json_encode($insertData)), 'cond' =>array('id' => $data['id'])));
					$response = ['status' => true, 'message' => 'Record updated Successfully.'];
				}else{
					$this->Common_Model->insertData(array('table' => 'manage_home_page', 'val' => array('section_type' => 'homepage_usp', 'option_type' => 'homepage_usp', 'option_value' => json_encode($insertData))));
					$response = ['status' => true, 'message' => 'Record added Successfully'];
				}
				echo json_encode($response);
			}		
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_styles_settings(){
		if ($this->session->get('logged_in')){
			$selectData['fields'] = 'homepage_styles.*';
			$selectData['table'] = 'homepage_styles';
			$selectData['where'] = array('state' => 1);
			$styles_data = $this->Common_Model->SelectData($selectData);
			$this->data['data'] = $styles_data;
			$this->data['styles_count'] = count($styles_data);
			echo view('admin/include/header');
			echo view('admin/homepage_styles_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_styles_settings_add(){
		if ($this->session->get('logged_in')){
			$styles_count = $this->request->getPost('styles_count');
			$rules = [
				'styles_count' => [
					'label' => 'Styles Count',
					'rules' => 'required'
				]
			];
			for($key = 1; $key <= $styles_count; $key++) {
				if(isset($_FILES['style_file_'.$key])){
					if(!isset($_POST['style_id_'.$key])){
						if(empty($_FILES['style_file_'.$key]['name'])){
							$rules = array_merge($rules, [
							'style_file_'.$key => [
								'label' => 'Style Image',
								'rules' => 'required'
							]
							]);
							$errors['style_file_'.$key] = "Style Image is required";
						}
						$counter++;
					}else if($_POST['style_flag_'.$key] != -1){
						$counter++;
					}					
				}
			}
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				for($key = 1; $key <= $styles_count; $key++) {
					if(isset($_FILES['style_file_'.$key])){
						$style_flag = $this->request->getPost('style_flag_'.$key);
						$style_id = $this->request->getPost('style_id_'.$key);
						$old_style_image = $this->request->getPost('old_file_'.$key);
						$image = '';
						if(!empty($_FILES['style_file_'.$key]['name'])){
							$file = $this->request->getFile('style_file_'.$key);
							$upload_path = 'assets/admin/homepage_styles/';
							$allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];	
								//Load upload library and initialize configuration
							if ($file->isValid() && !$file->hasMoved()) {
								if (in_array($file->getClientMimeType(), $allowed_types)) {
									$fileName = $file->getName();
										if (file_exists($upload_path . '/' . $fileName)) {
											$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
										}
										if ($file->move($upload_path, $fileName)) {
											$image = $fileName; 
										}
										else {
											$response['status'] = FALSE;
											$response['errors']['style_file_' . $key . '_err'] = 'Failed to move the uploaded file.';
											echo json_encode($response);
											exit;
										}
									}
								}else{
									$flag = FALSE;
									$response['status'] = FALSE;
									$response['errors']['style_file_' . $key . '_err'] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
									echo json_encode($response);
									exit;
								}
						}
						if(!empty($style_id)){
							if(empty($image)){
								$image = $old_style_image;
							}
							$updateStyleData = array(
								'state' => $style_flag,
								'file'=> $image,
							);
							$this->Common_Model->updateData(array('table' => 'homepage_styles', 'val' => $updateStyleData, 'cond' => array('id' => $style_id)));
						}else{
							$insertStyleData = array(
								'state' => 1,
								'file'=> $image,
							);
							$id = $this->Common_Model->insertData(array('table' => 'homepage_styles', 'val' => $insertStyleData));
						}
					}
				}
				$response = ['status' => true, 'message' => "Record updated Successfully."];
				echo json_encode($response);
				exit;
			}		
		}else{
			$response = ['status' => false, 'message' => "Session Expired."];
			echo json_encode($response);
			exit;
		}
	}
	public function homepage_meta_settings(){
		if ($this->session->get('logged_in')){
			$selectData['fields'] = 'meta_info.*';
			$selectData['table'] = 'meta_info';
			$selectData['where'] = array('type' => 'homepage');
			$meta_data = $this->Common_Model->SelectData($selectData);
			$this->data['data'] = $meta_data;
			$this->data['meta_count'] = count($meta_data);
			echo view('admin/include/header');
			echo view('admin/homepage_meta_settings',$this->data);
			echo view('admin/include/footer');			
		}else{
			return redirect()->to('admin');
		}
	}
	public function homepage_meta_settings_add(){
		if ($this->session->get('logged_in')){
			$meta_title = $this->request->getPost('meta_title');
			$meta_keywords = $this->request->getPost('meta_keywords');
			$meta_description = $this->request->getPost('meta_description');
			$rules = [
				'meta_title' => [
					'label' => 'Meta Title',
					'rules' => 'trim|required'
				],
				'meta_keywords' => [
					'label' => 'Meta Keywords',
					'rules' => 'trim|required'
				],
				'meta_description' => [
					'label' => 'Meta Description',
					'rules' => 'trim|required'
				],
				
			];
			if (!$this->validate($rules)) {
				foreach ($_POST as $key => $val) {
					$errors[$key] = strip_tags($this->validation->getError($key));
				}
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			}else{
				$selectData['format'] = 'row';
				$selectData['fields'] = 'meta_info.*';
				$selectData['where'] = array('type' => 'homepage');
				$selectData['table'] = 'meta_info';
				$data = $this->Common_Model->SelectData($selectData);
				$insertData = array(
					'meta_title' => $meta_title,
					'meta_keywords' => $meta_keywords,
					'meta_description' => $meta_description
				);
				if(!empty($data)){
					$this->Common_Model->updateData(array('table' => 'meta_info', 'val' => $insertData, 'cond' =>array('id' => $data['id'])));
					$response = ['status' => true, 'message' => 'Record updated Successfully.'];
				}else{
					$insertData['type'] = 'homepage';
					$this->Common_Model->insertData(array('table' => 'meta_info', 'val' => $insertData));
					$response = ['status' => true, 'message' => 'Record added Successfully'];
				}
				echo json_encode($response);
			}		
		}else{
			return redirect()->to('admin');
		}
	}
}		