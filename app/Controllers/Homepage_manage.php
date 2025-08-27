<?php
namespace App\Controllers;
use App\Models\Admin_Model;
use App\Models\Common_Model;
use App\Models\Import_model;
use CodeIgniter\Controller;

class Homepage_manage extends BaseController
{	
	public function __construct() {
		helper(['form', 'url', 'file']);
		$this->session = \Config\Services::session();
		$this->validation = \Config\Services::validation();
		$this->pagination = \Config\Services::pagination();
		$this->Admin_Model = new Admin_Model();
		$this->Common_Model = new Common_Model();
		$this->Import_model = new Import_model();
		$this->db = \Config\Database::connect();
		error_reporting(E_ALL & ~E_NOTICE);
	}

	public function home_page_management(){
    	$title = "Manage Home Page";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			echo view('admin/include/header',$data);
			echo view('admin/manage_home_page');
			echo view('admin/include/footer');
		}
		else
		{
			return redirect()->to('admin');
		}  
    } 

    public function manage_header_section(){
    	$title = "Manage Header Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'update_header_sec');
			$selectData['format'] = 'row';
			$headerSecData = $this->Common_Model->SelectData($selectData);
			$data['header_sec_data'] = json_decode($headerSecData['option_value']);

			if(!empty($_POST['btn_submit']) && isset($_POST['btn_submit']))
			{
				$rules = [
					'update_phn_number' => [
						'label' => 'Phone Number',
						'rules' => 'required|min_length[9]|max_length[12]'
					],
					'update_header_text' => [
						'label' => 'Header Text',
						'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) {	   
					echo view('admin/include/header',$data);
					echo view('admin/manage_phone_number',$data);
					echo view('admin/include/footer');
				} else {
					if (!empty($_FILES['update_site_logo']['name'])) {
							$file = $this->request->getFile('update_site_logo');
							$upload_path = 'assets/front_site_assets/images';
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
							}
					}else{
					$picture = $this->request->getPost('old_update_site_logo');
					}
					$header_sec_data = array(
						'logo' => $picture,
						'phone_num' => $this->request->getPost('update_phn_number'),
						'header_text' => $this->request->getPost('update_header_text')
						);
					$json_data = json_encode($header_sec_data);
	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'update_header_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);
					if($result == 1){
						$this->session->setTempdata('phn_num_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/manage_header_section');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_phone_number',$data);
				echo view('admin/include/footer');
			}	
		}
		else
		{
			return redirect()->to('admin');
		}  
   } 

    public function manage_top_section(){
    	$title = "Manage Top Banner Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'update_top_section');
			$selectData['format'] = 'row';
			$topSecData = $this->Common_Model->SelectData($selectData);
			$data['topSecData'] = json_decode($topSecData['option_value']);

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{	
				$rules = [
						'update_top_banner_description' => [
							'label' => 'Description',
							'rules' => 'required|max_length[150]'
						]
					];
				if (!$this->validate($rules)) {	  		   
					echo view('admin/include/header',$data);
					echo view('admin/manage_top_section',$data);
					echo view('admin/include/footer');
				} else {
					if (!empty($_FILES['update_top_banner_image']['name'])) {
							$file = $this->request->getFile('update_top_banner_image');
							$upload_path = 'assets/front_site_assets/images';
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
							}
					}else{
					$picture = $this->request->getPost('old_top_banner_image');
					}
	            	$top_section_data = array(
							'image'=>$picture,
							'description'=>$this->request->getPost('update_top_banner_description')
					);
					$json_data = json_encode($top_section_data);
	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'update_top_section');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);
					
					if($result == 1){
					   $this->session->setTempdata('top_sec_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/manage_top_section');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_top_section',$data);
				echo view('admin/include/footer');
			}
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function manage_distributor_diff_sec(){
    	$title = "Manage Distributor Difference Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'update_dist_diff_sec');
			$selectData['format'] = 'row';
			$distSecData = $this->Common_Model->SelectData($selectData);
			$data['distSecData'] = json_decode($distSecData['option_value']);

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'update_sec_heading' => [
						'label' => 'Section Heading',
						'rules' => 'required'
					],
					'update_icon_1_description' => [
						'label' => 'Description',
						'rules' => 'required'
					],
					'update_icon_2_description' => [
						'label' => 'Description',
						'rules' => 'required'
					],
					'update_icon_3_description' => [
						'label' => 'Description',
						'rules' => 'required'
					]
				];

				if (!$this->validate($rules)) {	   
					echo view('admin/include/header',$data);
					echo view('admin/manage_distributor_diff_sec',$data);
					echo view('admin/include/footer');
				} else {
						$picture = [];
						foreach ($this->request->getFiles() as $key => $file) {
							if ($file->isValid() && !$file->hasMoved()) {
								$uploadPath = 'assets/front_site_assets/images';
								$allowedTypes = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];
								if (in_array($file->getClientMimeType(), $allowedTypes)) {
									$fileName = $file->getName();
									if (file_exists($uploadPath . '/' . $fileName)) {
										$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $file->getClientExtension();
									}
									if ($file->move($uploadPath, $fileName)) {
										$picture[$key] = $fileName; 
									}
								}
							} else {
								$picture[$key] = $this->request->getPost('old_' . $key);
							}
						}
					$description = array(
						'update_icon_1_description'=>$this->request->getPost('update_icon_1_description'),
						'update_icon_2_description'=>$this->request->getPost('update_icon_2_description'),
						'update_icon_3_description'=>$this->request->getPost('update_icon_3_description')
						);
						
	            	$dist_section_data = array(
	            			'sec_head' =>$this->request->getPost('update_sec_heading'), 
							'image'=>$picture,
							'description'=>$description
					);
					$json_data = json_encode($dist_section_data);
	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'update_dist_diff_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);

					if($result == 1){
					   $this->session->setTempdata('distributor_diff_sec','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/manage_distributor_diff_sec');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_distributor_diff_sec',$data);
				echo view('admin/include/footer');
			}	
		}
		else
		{
			return redirect()->to('admin');
		}  
    }
    public function first_video_sec(){
    	$title = "Manage First Video Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'first_video_sec');
			$selectData['format'] = 'row';
			$firstVidSecData = $this->Common_Model->SelectData($selectData);
			$data['firstVidSecData'] = json_decode($firstVidSecData['option_value']);

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'update_youtube_first_vid_key' => [
						'label' => 'Youtube Key',
						'rules' => 'required'
					],
					'update_first_vid_description' => [
						'label' => 'Description',
						'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) {	  		   
					echo view('admin/include/header',$data);
					echo view('admin/manage_first_video_sec',$data);
					echo view('admin/include/footer');
				} else {
	            	$first_video_section_data = array(
							'key'=>$this->request->getPost('update_youtube_first_vid_key'),
							'description'=>$this->request->getPost('update_first_vid_description')
					);
					$json_data = json_encode($first_video_section_data);
	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'first_video_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);
					if($result == 1){
					   $this->session->setTempdata('first_video_sec_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/first_video_sec');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_first_video_sec',$data);
				echo view('admin/include/footer');
			}
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function second_video_sec(){
    	$title = "Manage Second Video Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'second_video_sec');
			$selectData['format'] = 'row';
			$secondVidSecData = $this->Common_Model->SelectData($selectData);
			$data['secondVidSecData'] = json_decode($secondVidSecData['option_value']);

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'update_youtube_second_vid_key' => [
						'label' => 'Youtube Key',
						'rules' => 'required'
					],
					'update_second_vid_description' => [
						'label' => 'Description',
						'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) {	 		   
					echo view('admin/include/header',$data);
					echo view('admin/manage_second_video_sec',$data);
					echo view('admin/include/footer');
				} else {
					
	            	$second_video_section_data = array(
							'key'=>$this->request->getPost('update_youtube_second_vid_key'),
							'description'=>$this->request->getPost('update_second_vid_description')
					);
					$json_data = json_encode($second_video_section_data);
	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'second_video_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);

					if($result == 1){
					   $this->session->setTempdata('second_video_sec_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/second_video_sec');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_second_video_sec',$data);
				echo view('admin/include/footer');
			}
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function upper_footer_section(){
    	$title = "Manage Upper Footer Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'upper_footer_sec');
			$selectData['format'] = 'row';
			$upFooterSecData = $this->Common_Model->SelectData($selectData);
			$data['upFooterSecData'] = json_decode($upFooterSecData['option_value']);

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'update_upper_footer_description' => [
						'label' => 'Description',
						'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) { 		   
					echo view('admin/include/header',$data);
					echo view('admin/manage_upper_footer_sec',$data);
					echo view('admin/include/footer');
				} else {
					if(!empty($_FILES['update_upper_footer_banner_image']['name'])){
						$file = $this->request->getFile('update_upper_footer_banner_image');
						$upload_path = 'assets/front_site_assets/images';
						$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];	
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
							}
					}else{
					$picture = $this->request->getPost('old_update_upper_footer_banner_image');
					}
	            	$upp_footer_section_data = array(
							'image'=>$picture,
							'description'=>$this->request->getPost('update_upper_footer_description')
					);
					$json_data = json_encode($upp_footer_section_data);
	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'upper_footer_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);

					if($result == 1){
					   $this->session->setTempdata('up_foot_sec_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/upper_footer_section');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_upper_footer_sec',$data);
				echo view('admin/include/footer');
			}	
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function footer_banner(){
    	$title = "Manage Footer Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'footer_banner_sec');
			$selectData['format'] = 'row';
			$footerBannerData = $this->Common_Model->SelectData($selectData);
			$data['footerBannerData'] = json_decode($footerBannerData['option_value']);

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'update_footer_heading_text' => [
						'label' => 'Footer Heading',
						'rules' => 'required'
					],
					'update_footer_email' => [
						'label' => 'Email',
						'rules' => 'required'
					],
					'update_footer_address' => [
						'label' => 'Address',
						'rules' => 'required'
					],
					'update_footer_copy_right_text' => [
						'label' => 'Copyright Text',
						'rules' => 'required'
					],
					'update_footer_contact_frm_label' => [
						'label' => 'Contact Form Heading',
						'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) { 		   
					echo view('admin/include/header',$data);
					echo view('admin/manage_footer_banner',$data);
					echo view('admin/include/footer');
				} else {
					if(!empty($_FILES['update_footer_banner_image']['name'])){
						$file = $this->request->getFile('update_footer_banner_image');
						$upload_path = 'assets/front_site_assets/images';
						$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];	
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
							}
					}else{
					$picture = $this->request->getPost('old_update_footer_banner_image');
					}

					$footer_sec_data = array(
						'footer_banner'=>$picture,
						'head_text'=>$this->request->getPost('update_footer_heading_text'),
						'email'=>$this->request->getPost('update_footer_email'),
						'address'=>$this->request->getPost('update_footer_address'),
						'copy_right_text'=>$this->request->getPost('update_footer_copy_right_text'),
						'form_label'=>$this->request->getPost('update_footer_contact_frm_label')
						);
	            	$json_encode = json_encode($footer_sec_data);
	            	$data['val'] = array('option_value' => $json_encode);
					$data['cond'] = array('option_type' => 'footer_banner_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);

					if($result == 1){
					   $this->session->setTempdata('footer_banner_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/footer_banner');
				}		 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_footer_banner',$data);
				echo view('admin/include/footer');
			}	
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

       public function update_door_section_data(){
		if ($this->session->get('logged_in'))
		{
			$allImagesArray = array();
			$images = $_FILES['image'];
			foreach ($images as $outerkey => $outerArr) {
				foreach ($outerArr as $ky => $innerArr) {
					$allImagesArray[$ky][$outerkey] = $innerArr;
				}
			}
			$errors = array();
			$combineArray = array();
			if (empty($this->request->getPost('update_sec_heading'))) {
				$errors['update_sec_heading'] = "Main Heading Label is required.";
			}
			foreach ($this->request->getPost('label') as $key => $value) {
				if (empty($value)) {
					$errors['door_label_' . $key] = "Door Label is required.";
				}
			}
			if(!empty($errors))
			{  
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			} else {
				$picture = array();
				foreach ($allImagesArray as $key => $value) {
					if (!empty($allImagesArray[$key]['name'])) {
							$uploadPath = 'assets/front_site_assets/images';
							$allowedTypes = ['image/jpg', 'image/jpeg', 'image/png'];
							$fileName = $value['name'];
							$fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
							if (in_array($value['type'], $allowedTypes)) {
								if (file_exists($uploadPath . '/' . $fileName)) {
									$fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $fileExtension;
								}
								$targetFile = $uploadPath . '/' . $fileName;
								if (move_uploaded_file($value['tmp_name'], $targetFile)) {
									$picture['image'][$key] = $fileName;
								} else {
									$errors['image_' . $key] = "Failed to upload the file.";
									$response = ['status' => false, 'errors' => $errors];
									echo json_encode($response);
									exit;
								}
							} else {
								$errors['image_' . $key] = "Only .jpg, .jpeg, .png files are allowed";
								$response = ['status' => false, 'errors' => $errors];
								echo json_encode($response);
								exit;
							}
					} else {
						$picture['image'][$key] = $this->request->getPost('old_image')[$key];
					}
				}
				$combineArray['label'] = $_POST['label'];
				$combineArray['image'] = $picture['image'];
				$combineArray['old_image'] = $picture['image'];
				$combineArray['status'] = $_POST['status'];
				$newCombineArray =array();
				$newCombineArray['sec_head'] = $_POST['update_sec_heading'];
				foreach ($combineArray as $outerkey => $outerArr) {
					foreach ($outerArr as $ky => $innerArr) {
						$newCombineArray['door_data'][$ky][$outerkey] = $innerArr;
					}
				}
				$json_data = json_encode($newCombineArray);

				$data['val'] = array('option_value' => $json_data);
				$data['cond'] = array('option_type' => 'update_door_sec');
				$data['table'] = "manage_home_page";
				$result = $this->Common_Model->updateData($data);
				$response = "success";
				echo json_encode($response);
				exit;	
			}	 
		}
		else
		{
			return redirect()->to('admin');
		}  
    }
	
	public function manage_door_sec(){
    	$title = "Manage Door Styles Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='option_value';
			$selectData['table'] ='manage_home_page';
			$selectData['where'] = array('option_type' => 'update_door_sec');
			$selectData['format'] = 'row';
			$doorSecData = $this->Common_Model->SelectData($selectData);
			$data['doorSecData'] = json_decode($doorSecData['option_value'],true);
			echo view('admin/include/header',$data);
			echo view('admin/manage_door_sec',$data);
			echo view('admin/include/footer');
		}
		else
		{
			return redirect()->to('admin');
		}  
    }
	
    public function social_media_section(){
    	$title = "Manage Social Media Section";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='*';
			$selectData['table'] ='social_media_management';
			$socialMediaData = $this->Common_Model->SelectData($selectData);
			$data['socialMediaData'] = $socialMediaData;

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'social_media_url' => [
						'label' => 'Social Media URL',
						'rules' => 'required'
					]
				];
				if(empty($_FILES['insert_social_icon_image']['name'])){
					$rules = [
						'insert_social_icon_image' => [
							'label' => 'Social Media Icon',
							'rules' => 'required'
						]
					];	
				}	
				if (!$this->validate($rules)) {   
					echo view('admin/include/header',$data);
					echo view('admin/manage_social_media_icons',$data);
					echo view('admin/include/footer');
				} else {
					if(!empty($_FILES['insert_social_icon_image']['name'])){
						$file = $this->request->getFile('insert_social_icon_image');
						$upload_path = 'assets/front_site_assets/images';
						$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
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
						}
					}else{
					$picture = "";
					}

	            	$soc_media_data = array(
							'image'=>$picture,
							'url'=>$this->request->getPost('social_media_url'),
							'status'=>1
					);
					$result = $this->db->table('social_media_management')->insert($soc_media_data);

					if($result == 1){
					   $this->session->setTempdata('soc_media_sec_saved','Your data has been updated successfully.',5);
					}
					return redirect()->to('homepage_manage/social_media_section');
				}	 
			}else{
				echo view('admin/include/header',$data);
				echo view('admin/manage_social_media_icons',$data);
				echo view('admin/include/footer');
			}	
		}
		else
		{
			return redirect()->to('admin');
		}  
    }


    public function update_social_media_section(){
    	$id = $this->request->getUri()->getSegment(3);
    	$selectData['fields'] ='status';
		$selectData['table'] ='social_media_management';
		$selectData['where'] = array('id' => $id);
		$selectData['format'] = 'row';
		$status = $this->Common_Model->SelectData($selectData);
		$new_status = "";
		if ($status['status'] == 1){
			$new_status = 0;
		} else {
			$new_status = 1;
		}
		$data_status = array('status'=> $new_status);	
    	$data['val'] = $data_status;
		$data['cond'] = array('id' => $id);
		$data['table'] = "social_media_management";
		$result = $this->Common_Model->updateData($data);

		if($result == 1){
			$this->session->setTempdata('soc_media_sec_saved','Status changed successfully!',5);
		}
		return redirect()->to('homepage_manage/social_media_section');
    }

    public function edit_social_media_section(){
    	$title = "Manage Social Media Section";
    	$data['title'] = $title;
    	if ($this->session->get('logged_in'))
		{
	    	$id = $this->request->getUri()->getSegment(3);
	    	$selectData['fields'] ='*';
			$selectData['table'] ='social_media_management';
			$selectData['where'] = array('id' => $id);
			$selectData['format'] = 'row';
			$social_data = $this->Common_Model->SelectData($selectData);
			$data['social_data'] = $social_data;

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
				{	
					$rules = [
						'social_media_url' => [
							'label' => 'Social Media URL',
							'rules' => 'required'
						]
					];	
					if (!$this->validate($rules)) {  		   
						echo view('admin/include/header',$data);
						echo view('admin/manage_social_media_icons',$data);
						echo view('admin/include/footer');
					} else {
						if(!empty($_FILES['insert_social_icon_image']['name'])){
							$file = $this->request->getFile('insert_social_icon_image');
							$upload_path = 'assets/front_site_assets/images';
							$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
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
							}
						}else{
						$picture = $this->request->getPost('old_social_icon_image');
						}

		            	$soc_media_data = array(
								'image'=>$picture,
								'url'=>$this->request->getPost('social_media_url'),
								'status'=>1
						);
						if(isset($_POST['old_social_icon_image'])){
							$data['val'] = $soc_media_data;
							$data['cond'] = array('id' => $id);
							$data['table'] = "social_media_management";
							$result = $this->Common_Model->updateData($data);
							
						} else {
							$result = $this->db->table('social_media_management')->insert($soc_media_data);
						}

						if($result == 1){
						   $this->session->setTempdata('soc_media_sec_saved','Your data has been updated successfully.',5);
						}
						return redirect()->to('homepage_manage/social_media_section');
					}	 
				}else{
					echo view('admin/include/header',$data);
					echo view('admin/manage_social_media_icons',$data);
					echo view('admin/include/footer');
				}
			} else {
				return redirect()->to('admin');
			}	
    }

       public function pages_content_management(){
    	$title = "Manage Success/Error Page Content";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_other_page_contents';
			$othPageData = $this->Common_Model->SelectData($selectData);
			$data['others_pages_content_data'] = $othPageData;
			echo view('admin/include/header',$data);
			echo view('admin/other_pages_list');
			echo view('admin/include/footer');
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function manage_other_pages_management(){
    	$title = "Manage Page Content";
    	$data['title'] = $title;
    	$id = $this->request->getUri()->getSegment(3);
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_other_page_contents';
			$selectData['where'] =array('id'=>$id);
			$selectData['format'] = "row";
			$othPageData = $this->Common_Model->SelectData($selectData);
			$data['others_pages_content_data'] = $othPageData;

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'other_page_description' => [
						'label' => 'Description',
						'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) { 		   
					echo view('admin/include/header.php',$data);
					echo view('admin/edit_others_pages_content.php',$data);
					echo view('admin/include/footer.php');
				} else {

					$page_id = $this->request->getPost('page_id');	
					$page_content_data = array(
						'page_content' => $this->request->getPost('other_page_description')
					);	
	            	$data['val'] = $page_content_data;
					$data['cond'] = array('id' => $page_id);
					$data['table'] = "manage_other_page_contents";
					$result = $this->Common_Model->updateData($data);
					$this->session->setTempdata('oth_page_content_saved','Page content has been updated successfully.',5);
					return redirect()->to('homepage_manage/manage_other_pages_management/'.$id);
				}	 
			}else{
				echo view('admin/include/header.php',$data);
				echo view('admin/edit_others_pages_content.php');
				echo view('admin/include/footer.php');
			}
		}
		else
		{
			return redirect()->to('admin');
		}  
    }
	
	public function add_door_section_homepage(){
		$rules = [
				'label' => [
						'label' => 'Label',
						'rules' => 'required'
				]
		];
			$errors = array();
			$combineArray = array();
			if (!$this->validate($rules)) {	
				$errors['label_mod'] = "Label is required.";
			}
			if(empty($_FILES['image']['name'])){
				$errors['image_mod'] = "Image is required.";
			}
			if(!empty($errors))
			{  
				$response = ['status' => false, 'errors' => $errors];
				echo json_encode($response);
				exit;
			} else {
					$picture = array();
					if(!empty($_FILES['image']['name'])){
						$file = $this->request->getFile('image');
						$upload_path = 'assets/front_site_assets/images';
						$allowed_types = ['image/jpg', 'image/jpeg', 'image/png'];		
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
							$errors['image'] = "Only .jpg, .jpeg, .png files are allowed";
							$response = ['status' => false, 'errors' => $errors];
							echo json_encode($response);
							exit;
						}	
					}else{
						$picture = "";
					}
					$data = array(
						"image" => $picture,
						"label" => $_POST['label'],
						"old_image" => $picture,
						"status" => isset($_POST['status']) ? 1 : 0,
					);
					
					$selectData['fields'] ='option_value';
					$selectData['table'] ='manage_home_page';
					$selectData['where'] = array('option_type' => 'update_door_sec');
					$selectData['format'] = 'row';
					$doorSecData = $this->Common_Model->SelectData($selectData);
					$doorSecDataDecoded = json_decode($doorSecData['option_value'],true);
					
					array_push($doorSecDataDecoded['door_data'], $data);
					
					$json_data = json_encode($doorSecDataDecoded);

	            	$data['val'] = array('option_value' => $json_data);
					$data['cond'] = array('option_type' => 'update_door_sec');
					$data['table'] = "manage_home_page";
					$result = $this->Common_Model->updateData($data);

					$response = "success";
					echo json_encode($response);
					exit;
					
				}
	}

}	