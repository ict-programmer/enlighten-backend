<?php
namespace App\Controllers;
use App\Models\Admin_Model;
use CodeIgniter\Controller;

class Paytrace extends BaseController
{	
	public function __construct() {
		helper(['form', 'url', 'file', 'pagination']);
		$this->Admin_Model = new Admin_Model();
		$this->session = \Config\Services::session();
		$this->validation = \Config\Services::validation();
		$this->pagination = \Config\Services::pager();
	}
	public function index()
	{ 
/*		if (isset($this->session->userdata['logged_in'])) 
		{ 
			redirect('admin/dashboard');
		}else{*/
			//echo base_url();
			//$this->load->view('admin/include/header');
			echo view('front/paytrace/checkoutInfo');
			//$this->load->view('admin/include/footer');
		//}
	}
	public function response()
	{ 
/*		if (isset($this->session->userdata['logged_in'])) 
		{ 
			redirect('admin/dashboard');
		}else{*/

			//$this->load->view('admin/include/header');
			echo view('front/paytrace/checkoutResponse_old');
			//$this->load->view('admin/include/footer');
		//}
	}
}	