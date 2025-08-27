<?php
namespace App\Controllers;
use App\Models\Admin_Model;
use App\Models\Common_Model;
use App\Models\Import_model;
use CodeIgniter\Controller;
class Emails_manage extends BaseController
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
	public function email_content_management(){
    	$title = "Manage Emails Content";
    	$data['title'] = $title;
		if (session()->get('logged_in'))
		{
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_emails_content';
			$regEmailData = $this->Common_Model->SelectData($selectData);
			$data['email_data'] = $regEmailData;
			echo view('admin/include/header',$data);
			echo view('admin/email_content_management');
			echo view('admin/include/footer');
		}
		else
		{
			return redirect()->to('admin');
		}  
    }
    public function edit_emails_content(){
    	$title = "Manage Emails Content";
    	$data['title'] = $title;
    	$id = $this->request->getUri()->getSegment(3);
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_emails_content';
			$selectData['where'] =array('id'=>$id);
			$selectData['format'] = "row";
			$regEmailData = $this->Common_Model->SelectData($selectData);
			$data['email_data'] = $regEmailData;
			$data['email_details'] = getEmailsDetail();

			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'email_subject' => [
							'label' => 'Subject',
							'rules' => 'required'
					],
					'email_description' => [
							'label' => 'Description',
							'rules' => 'required'
					],
					'email_from' => [
							'label' => 'Email From',
							'rules' => 'required'
					]
				];
				if (!$this->validate($rules)) {   
					echo view('admin/include/header.php',$data);
					echo view('admin/edit_emails_content.php',$data);
					echo view('admin/include/footer.php');
				} else {

					$email_id = $this->request->getPost('email_id');	
					$email_data = array(
						'email_subject' => $this->request->getPost('email_subject'),
						'email_content' => $this->request->getPost('email_description'),
						'email_from' => $this->request->getPost('email_from')
					);	
	            	$data['val'] = $email_data;
					$data['cond'] = array('id' => $email_id);
					$data['table'] = "manage_emails_content";
					$result = $this->Common_Model->updateData($data);
					//if($result == 1){
					   $this->session->setTempdata('reg_email_saved','Email content has been updated successfully.',5);
					//}
					return redirect()->to('emails_manage/edit_emails_content/'.$id);
				}	 
			}else{
				echo view('admin/include/header.php',$data);
				echo view('admin/edit_emails_content.php');
				echo view('admin/include/footer.php');
			}
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function smtp_details_management(){
    	$title = "Manage SMTP Details";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_emails_details';
			$regEmailData = $this->Common_Model->SelectData($selectData);
			$data['smtp_data'] = $regEmailData;
			echo view('admin/include/header.php',$data);
			echo view('admin/smtp_details_management.php');
			echo view('admin/include/footer.php');
		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function add_smtp_details(){
    	$title = "Add SMTP Details";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$rules = [
					'smtp_host' => [
						'rules' => 'required',
						'label' => 'SMTP Host'
					],
					'smtp_user' => [
						'rules' => 'required|is_unique[manage_emails_details.smtp_user]',
						'label' => 'SMTP Username'
					],
					'smtp_pass' => [
						'rules' => 'required',
						'label' => 'SMTP Password'
					],
					'smtp_port' => [
						'rules' => 'required|numeric',
						'label' => 'SMTP Port'
					],
					'smtp_encrypt' => [
						'rules' => 'required',
						'label' => 'SMTP Encryption'
					],
					'from_email' => [
						'rules' => 'required|valid_email',
						'label' => 'From Email'
					],
				];
				if (!$this->validate($rules)) {	   
					echo view('admin/include/header.php',$data);
					echo view('admin/add_smtp_details.php',$data);
					echo view('admin/include/footer.php');
				} else {
					$smtp_pass = $this->request->getPost('smtp_pass');
					$smtp_pass_encode = base64_encode ($smtp_pass);

					$smtp_data = array(
						'smtp_host' => $this->request->getPost('smtp_host'),
						'smtp_user' => $this->request->getPost('smtp_user'),
						'smtp_pass' => $smtp_pass_encode,
						'smtp_port' => $this->request->getPost('smtp_port'),
						'smtp_encryption' => $this->request->getPost('smtp_encrypt'),
						'smtp_from_email' => $this->request->getPost('from_email'),
					);	
	            	$data['val'] = $smtp_data;
					$data['table'] = "manage_emails_details";
					$result = $this->Common_Model->insertData($data);
					//if($result == 1){
					   $this->session->setTempdata('smtp_saved','SMTP details has been added successfully.',5);
					//}
					return redirect()->to('emails_manage/smtp_details_management/');
				}	 
			}else{
				echo view('admin/include/header.php',$data);
				echo view('admin/add_smtp_details.php');
				echo view('admin/include/footer.php');
			}

		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function edit_smtp_content(){
    	$title = "Edit SMTP Details";
    	$data['title'] = $title;
		if ($this->session->get('logged_in'))
		{
			$smtp_id = $this->request->getUri()->getSegment(3);
			$selectData['fields'] ='*';
			$selectData['table'] ='manage_emails_details';
			$selectData['where'] =array('id'=>$smtp_id);
			$selectData['format'] = "row";
			$smtpData = $this->Common_Model->SelectData($selectData);
			$data['smtp_data'] = $smtpData;
			if(!empty($_POST['submitBtn']) && isset($_POST['submitBtn']))
			{
				$smtp_user = $this->request->getPost('update_smtp_user');
				$old_smtp_user = $this->request->getPost('old_smtp_user');
				$rules = [
					'update_smtp_host' => [
						'rules' => 'required',
						'label' => 'SMTP Host'
					],
					'update_smtp_pass' => [
						'rules' => 'required',
						'label' => 'SMTP Password'
					],
					'update_smtp_port' => [
						'rules' => 'required|numeric',
						'label' => 'SMTP Port'
					],
					'update_smtp_encryption' => [
						'rules' => 'required',
						'label' => 'SMTP Encryption'
					],
					'update_from_email' => [
						'rules' => 'required|valid_email',
						'label' => 'From Email'
					]
				];
				if ($smtp_user !== $old_smtp_user) {
					$rules['update_smtp_user'] = [
						'rules' => 'required|is_unique[manage_emails_details.smtp_user]',
						'label' => 'SMTP Username'
					];
				} else {
					$rules['update_smtp_user'] = [
						'rules' => 'required',
						'label' => 'SMTP Username'
					];
				}
				if (!$this->validate($rules)) {	 		  
					echo view('admin/include/header.php',$data);
					echo view('admin/edit_smtp_details.php',$data);
					echo view('admin/include/footer.php');
				} else {
					$id = $this->request->getPost('smtp_id');
					$smtp_pass = $this->request->getPost('update_smtp_pass');
					$smtp_pass_encode = base64_encode ($smtp_pass);

					$smtp_data = array(
						'smtp_host' => $this->request->getPost('update_smtp_host'),
						'smtp_user' => $this->request->getPost('update_smtp_user'),
						'smtp_pass' => $smtp_pass_encode,
						'smtp_port' => $this->request->getPost('update_smtp_port'),
						'smtp_encryption' => $this->request->getPost('update_smtp_encryption'),
						'smtp_from_email' => $this->request->getPost('update_from_email'),
					);	
					$data['val'] = $smtp_data;
					$data['cond'] = array('id' => $id);
					$data['table'] = "manage_emails_details";
					$result = $this->Common_Model->updateData($data);
					//if($result == 1){
					   $this->session->setTempdata('smtp_saved','SMTP details has been updated successfully.',5);
					//}
					return redirect()->to('emails_manage/smtp_details_management/');
				}	 
			}else{
				echo view('admin/include/header.php',$data);
				echo view('admin/edit_smtp_details.php');
				echo view('admin/include/footer.php');
			}

		}
		else
		{
			return redirect()->to('admin');
		}  
    }

    public function delete_smtp(){
    	if ($this->session->get('logged_in'))
		{
			$s_id=$this->request->getUri()->getSegment(3);
			$data['id'] = $s_id;
			$data['table'] = "manage_emails_details";
			$result = $this->Common_Model->deleteData($data);
			if($result == 1){
				$this->session->setTempdata('smtp_delete','SMTP details has been deleted successfully.',5);
			}
			return redirect()->to('emails_manage/smtp_details_management/');
			
		}
		else
		{
			return redirect()->to('admin');
		}
    }

    public function delete_multi_smtp(){
			$data = json_decode(stripslashes($_POST['data']));	
			$this->Admin_Model->delete_smtp_data($data);
			$response = 1;
			echo $response;
			exit;
		}

}    