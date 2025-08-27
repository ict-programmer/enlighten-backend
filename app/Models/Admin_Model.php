<?php
namespace App\Models;
use CodeIgniter\Model;
use App\Libraries\Send_email;
class Admin_Model extends Model 
{
	public function __construct() {
		$this->db = \Config\Database::connect();
		$this->send_email = new Send_email();
		$this->email = \Config\Services::email(); 
	}	
	public function login($data)
	{
		$builder = $this->db->table('admin_login');
		$builder->select('*');
		$builder->where('user_name', $data['user_name']);
		$builder->where('pwd', $data['pwd']);
		$builder->limit(1);
		$query = $builder->get();
		if ($query->getNumRows() == 1) {
			return true;
		} else {
			return false;
		}
	}
	public function read_user_information($username) {
		$builder = $this->db->table('admin_login');
		$builder->select('*');
		$builder->where('user_name', $username);
		$builder->limit(1);
		$query = $builder->get();
		if ($query->getNumRows() == 1) {
			return $query->getResult(); 
		} else {
			return false;
		}
	}
	public function get_user()
	{
		$builder = $this->db->table('user_register');
		$builder->select('*');
		$builder->where('status', 'not_approval');
		$builder->limit(10);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function insert_point_factor_query($data)
	{
		$data = array(
			'user_type'=>$data['user_type'],
			'point_factor_percentage'=>$data['point_factor_percentage']
		);
		$this->db->table('point_factor')->insert($data);
	}
	public function get_point_factor()
	{
		$builder = $this->db->table('point_factor'); 
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function edit_point_factor($id)
	{
		$builder = $this->db->table('point_factor');
		$builder->select('*');
		$builder->where('id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_point_factor_query($data1)
	{
		$data = array( 
			'user_type' => $data1['update_user_type'],
			'point_factor_percentage' => $data1['update_point_factor_name']
		);
		$this->db->table('point_factor')
			->where('id', $data1['point_factor_id'])
			->update($data);
	}
	public function delete_point_factor($id)
	{
		$this->db->table('point_factor')
			->where('id', $id)
			->delete();
	}
	public function get_type_user_data($type)
	{
        $builder = $this->db->table('user_register');
        if ($type == "approved") {
            $builder->where('status', 'approval');
        } elseif ($type == "un-approved") {
            $builder->where('status', 'not_approval');
        }
        $builder->orderBy('id', 'DESC');
        if ($userType = service('request')->getPost('userType')) {
            $builder->where('user_type', $userType);
        }
        $builder->select('*');
        $query = $builder->get();
        return $query->getNumRows() > 0 ? $query->getResult() : false;
    }
	public function user_all_data_insert($data)
	{
		date_default_timezone_set("America/New_York");
		$now = date('Y-m-d H:i:s');
		$data1 = [
			'user_type' => $data['user_type'],
			'username' => $data['username'],
			'first_name' => $data['fname'],
			'last_name' => $data['lname'],
			'address' => $data['address'],
			'city' => $data['city'],
			'state' => $data['state'],
			'zipcode' => $data['zip'],
			'cell_phone' => $data['cell_phone'],
			'email' => $data['email'],
			'password' => $data['password'],
			'office_phone' => $data['office_phone'],
			'business_name' => $data['business_name'],
			'website_url' => $data['website_url'],
			'point_factor' => $data['point_factor'],
			'status' => $data['status'],
			'county' => $data['county'],
			'country' => $data['country'],
			'parent_id' => $data['parent_id'],
			'create_at_date' => $now,
			'door_point_factor' => $data['door_point_factor'],
			'catalog_visibility' => $data['catalog_visibility'],
			'is_taxable_user' => $data['is_taxable_user'],
		];
		$builder = $this->db->table('user_register');
		$result['status'] = $builder->insert($data1);
		$insert_id = $this->db->insertID();
		$result['last_id'] = $insert_id;
		$data2 = [
			'user_id' => $insert_id,
			'user_name' => $data['username'],
			'pwd' => $data['password'],
			'role' => $data['user_type']
		];
		$builder = $this->db->table('admin_login');
		$builder->insert($data2);
		$data3 = [
			'user_id' => $insert_id,
			'gross_sales' => $data['gross_sales']
		];
		$builder = $this->db->table('manage_commissions');
		$builder->insert($data3);

		return $result;
	}
	public function update_order($id,$result)
	{
		//echo "<pre>";print_r($this->request->getPost());die;
		$data_result = json_decode($result[0]['room_data'], true);
		// echo "<pre>";print_r($data_result);die;
		foreach($data_result as  $key => $val) {
			$key_d=str_replace(' ', '', $key);
			$sku_val = $val['product_sku'];
			$pulled = $this->request->getPost('pulled'.$key_d) ?? [];
			$assembled = $this->request->getPost('assembled'.$key_d) ?? [];
			$delivered = $this->request->getPost('delivered'.$key_d) ?? [];

			$pulled_v = implode(',', $pulled);
			$assembled_v = implode(',', $assembled);
			$delivered_v = implode(',', $delivered);
			//print_r($pulled_n);
			$count_sku = count($sku_val);
			for($i=0;$i<$count_sku;$i++){
			 $sku=$sku_val[$i].'~~'.$key_d; 
					 if (in_array($sku, $pulled)) {
					 $data_result[$key]['product_check_box_pulled'] = $pulled_v;
					 } else {
					 //$data_result[$key]['product_check_box_pulled'] ='';    
					 }
					 
					 if (in_array($sku, $assembled)){
					 $data_result[$key]['product_check_box_assembled'] = $assembled_v;
					 } else {
					 //$data_result[$key]['product_check_box_assembled'] ='';    
					 }
					 if (in_array($sku, $delivered)){
					 $data_result[$key]['product_check_box_delivered'] = $delivered_v;
					 } else {
					 //$data_result[$key]['product_check_box_delivered'] ='';    
					 }
			}
									
		}
		   
		$updatedJsonData = json_encode($data_result);
		//echo "<pre>"; print_r($data_result); echo"</pre>";die();
		// Get form data
			$data = [
				'art_start' => $this->request->getPost('artStar'),
				'other' => $this->request->getPost('others'),
				'date_pick' => $this->request->getPost('others_date'),
				'vendor' => $this->request->getPost('others_vendor'),
				'others_quote_number' => $this->request->getPost('others_quote_number'),
				'others_quote_amount' => $this->request->getPost('others_quote_amount'),
				'others_order_number' => $this->request->getPost('others_order_number'),
				'missing' => $this->request->getPost('missing_details'),
				'damaged' => $this->request->getPost('damaged_details'),
				'Undeliverable' => $this->request->getPost('undeliverable_details'),
				'date_problems' => $this->request->getPost('date_problems_details'),
				'room_data'=>$updatedJsonData
			];

			// Call the update method in your model
			   
			$builder = $this->db->table('my_orders');
			$builder->where('id', $id);
			$builder->update($data);

			return $this->db->affectedRows() > 0;
				// Redirect to the print view
			   // redirect('admin/warehouse_pick_list_print/' . $id);
		   
	}

	public function delete_user_record($id)
	{
		$this->db->table('user_register')->where('id', $id)->delete();
		$this->db->table('admin_login')->where('user_id', $id)->delete();
		$this->db->table('manage_commissions')->where('user_id', $id)->delete();
	}
	public function edit_select_user($id)
	{
		/*$this->db->select("*");
		$this->db->from("user_register");
		$this->db->where('id',$id);*/
        $builder = $this->db->table('user_register as u'); 
        $builder->select("u.*, user_reg.username as parent_name, user_reg.user_type as parent_type, user_reg.id as parent_id")
                ->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT')
                ->where('u.id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			 return $query->getResult();
		} else {
			return false;
		}
	}
	public function user_all_data_update($data)
	{
		date_default_timezone_set("America/New_York");
		$now = date('Y-m-d H:i:s');
		$data1 = [
			'user_type' => $data['update_user_type'],
			'username' => $data['update_username'],
			'first_name' => $data['update_fname'],
			'last_name' => $data['update_lname'],
			'address' => $data['update_address'],
			'city' => $data['update_city'],
			'state' => $data['update_state'],
			'zipcode' => $data['update_zip'],
			'cell_phone' => $data['update_cell_phone'],
			'email' => $data['update_email'],
			'password' => $data['update_pwd'],
			'office_phone' => $data['update_office_phone'],
			'business_name' => $data['update_business_name'],
			'website_url' => $data['update_website_url'],
			'county' => $data['update_county'],
			'country' => $data['update_country'],
			'parent_id' => $data['update_parent_id'],
			'create_at_date' => $now,
			'door_point_factor' => $data['door_point_factor'],
			'catalog_visibility' => $data['catalog_visibility'],
			'is_taxable_user' => $data['is_taxable_user'],
		];
		if (empty($data['update_pwd'])) {
			unset($data1['password']);
		}
		$builder1 = $this->db->table('user_register');
		$builder1->where('id', $data['update_user_id']);
		$builder1->update($data1);
		$data2 = [
			'user_name' => $data['update_username'],
			'pwd' => $data['update_pwd'],
			'role' => $data['update_user_type']
		];
		$builder2 = $this->db->table('admin_login');
		$builder2->where('user_id', $data['update_user_id']);
		$builder2->update($data2);
		$data3 = [
			'gross_sales' => $data['update_gross_sales']
		];
		$builder3 = $this->db->table('manage_commissions');
		$builder3->where('user_id', $data['update_user_id']);
		$builder3->update($data3);
	}

	public function update_user_profile($user_id, $data)
	{
		$builder = $this->db->table('user_register');
		$builder->where('id', $userId);
		$result = $builder->update($data);
	}

	public function ForgotPassword($email)
    {
        $builder = $this->db->table('user_register');
		$builder->select('*');
		$builder->where('email', $email);
		$query = $builder->get();
        return $query->getRowArray();
    }
    public function sendpassword($data)
    {
        $id = $data['id'];
        $query = $this->db->query("SELECT * FROM admin_login WHERE user_id = ?", [$id]); 
        $row = $query->getResultArray();
        
        if (count($row) > 0) {
            $passwordplain  = $row['0']['pwd'];
            
            $message='Dear '.$data['first_name'].','. "\r\n";
            $message.='Thanks for contacting regarding to forgot password'."\r\n";
            $message.='Your Password is `'.$passwordplain.'`'."\r\n";
            $from = 'admin@inifaresworkshops.com';
            $to = $data['email'];
            $subject = "Forgot Password";
            $this->email->setNewLine("\r\n");
            $this->email->setFrom($from, 'Admin');
            $this->email->setTo($to);
            $this->email->setSubject($subject);
            $this->email->setMessage($message);
    
            if (!$this->email->send()) {
    
                echo "<script>alert('Failed to send password, please try again!')</script>";
            } else {
    
                echo "<script>alert('Password sent to your email!')</script>";
            }
           return redirect()->to('admin','refresh');
           

        }
        else
        {
    
            echo "<script>alert('Email not found try again!')</script>";
            return redirect()->to('admin/forgot_password','refresh');
        }
    }
	public function get_user_data($id)
	{
		$builder = $this->db->table('user_register');
		$query = $builder->getWhere(['id' => $id]);
		
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_user_commissions($user_id)
	{
		$query = $this->db->table('manage_commissions')
                ->where('user_id', $user_id)
                ->get();
		if ($query->getNumRows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}
	public function insert_inventory_img($inventorydata)
	{
		$insert = $this->db->table('manage_inventory')->insert($inventorydata);
		if($insert){
            return true;
        }else{
            return false;    
        }
	}
	public function get_inventory_all_data()
	{
		$builder = $this->db->table('manage_inventory');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_id_inventory_data($id)
	{
		$builder = $this->db->table('manage_inventory');
		$builder->select('*');
		$builder->where('id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_inventory_img($update_data,$edit_id)
	{
		$builder = $this->db->table('manage_inventory');
		$builder->where('id', $edit_id);
		$builder->update($update_data);
	}
	public function delete_inventory_data($id)
	{
		$builder = $this->db->table('manage_inventory');
		$builder->select('*');
		$builder->where('id', $id);
		$query = $builder->get();
		$result = $query->getRow();
		
		unlink('assets/admin/inventory_img/'.$result['0']->image);
		
		$builder->where('id', $id);
		$builder->delete();
	}
	public function get_inventory_count($st = NULL)
    {
        if ($st == "NIL") $st = "";
		$builder = $this->db->table('manage_inventory');
        $builder->like('name', $st);
		$builder->orLike('sku', $st);
        $query = $builder->get();
        return $query->getNumRows();
    }
	public function get_search_inventory($limit, $start, $st = NULL)
    {
		$builder = $this->db->table('manage_inventory');
		if ($st != "NIL") {
			$builder->groupStart()
					->like('name', $st)
					->orLike('sku', $st)
					->groupEnd();
		}
		$builder->limit($limit, $start);
		return $builder->get()->getResult();
    }
	public function get_all_orders_list($id)
	{
		$sql = "SELECT * FROM my_orders WHERE state = 1 AND (user_id = ".$id." OR affiliate_id = ".$id.") ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_all_orders_list1()
	{
		$sql = "SELECT * FROM my_orders ORDER BY created_at DESC";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_all_orders_list_for_report($id)
	{
		$user_data_child = "SELECT id FROM user_register WHERE parent_id = ?";
		$user_data_res_child = $this->db->query($user_data_child, [$id]);
		$user_results_child = $user_data_res_child->getResultArray();
		$uids=array();
		$uids[]=$id;
		if(!empty($user_results_child)){
			foreach($user_results_child as $child_user){
				$uids[]=$child_user['id'];
			}
		}
		$ids=implode("','",$uids);
		
		//$sql = "select * from my_orders where user_id=".$id;
		$sql = "SELECT * FROM my_orders WHERE user_id IN('$ids')";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_type_wise_user($id)
	{
		$sql = "select * from user_register where parent_id = ".$id." and status = 'approval'";
 		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_type_wise_user1()
	{
		$sql = "SELECT * FROM user_register";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_user_info_by_id($id)
	{
		$sql = "SELECT * FROM user_register WHERE id = ?";
		$query = $this->db->query($sql, [$id]);
		if ($query->getNumRows() > 0) {
			return $query->getRow();
		} else {
			return false;
		}
	}
	public function insert_bulletin_data($data)
	{
		$this->db->table('bulletin')->insert($data);
	}
	public function list_bulletin_all_data()
	{
		$sql = "SELECT * FROM bulletin";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_bulletin_id_data($id)
	{
		$sql = "SELECT * FROM bulletin where id=".$id;
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_bulletin_data($data1)
	{
		$data = array( 
			'select_user_send_option' => $data1['select_user_send_option'],
			'select_user_type' => $data1['select_user_type'],
			'title' => $data1['title'],
			'description' => $data1['description'],
			'file_type' => $data1['file_type'],
			'file_name' => $data1['file_name']
		);
		$this->db->table('bulletin')
         ->where('id', $data1['edit_id'])
         ->update($data);
	}
	public function delete_bulletin_data($id)
	{
		$this->db->table('bulletin')
				 ->where('id', $id)
				 ->delete();
	}
	public function get_all_bulletin()
	{
		$sql = "select * from bulletin ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}

	public function get_all_bulletin_everyone()
	{
		$sql = "select * from bulletin where select_user_send_option = 'every_one' ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	
	public function get_all_bulletin1()
	{
		$sql = "select * from bulletin ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}

	public function get_selected_past_bulletin($id)
	{
		$sql = "select * from bulletin where id=".$id;
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getRow();
		} else {
			return false;
		}
	}
	
	public function insert_cabinet_val($data)
	{
		$this->db->table('cabinets_name')->insert($data);
	}
	public function get_all_cabinet_val()
	{
		$sql = "SELECT * FROM cabinets_name";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_select_cabinet_val($id)
	{
		$sql = "SELECT * FROM cabinets_name where id=".$id;
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_cabinets_record($data1)
	{
		$data = array(
			'cabinets_name' => $data1['update_cabinets_name_val'],
			'assemble_price' => $data1['update_cabinets_assemble_val']
		);
		$builder = $this->db->table('cabinets_name');
		$builder->where('id', $data1['edit_id']);
		$builder->update($data);
	}
	public function delete_cabinets_data($id)
	{
		$builder = $this->db->table('cabinets_name');
		$builder->where('id', $id);
		$builder->delete();
	}
	public function insert_cabinet_product_data($data)
	{
		$dimensions_label = @$data['dimensions_label'];
		$dimensions_value = @$data['dimensions_value'];

		$dimensionsFields = array();

		$fieldIndex = 1;

		if($dimensions_label)
		{
			unset($data['dimensions_label']);
			unset($data['dimensions_value']);

			if(is_array($dimensions_label) && count($dimensions_label) > 0)
			{
				foreach($dimensions_label as $i => $label)
				{
					if($label)
					{
						$dimensionsFields['label_'.$fieldIndex] = $label;
						$dimensionsFields['value_'.$fieldIndex] = @$dimensions_value[$i];

						$fieldIndex++;
					}
				}
			}
		}

		if(is_array($dimensionsFields) && count($dimensionsFields) > 0)
		{
			$data = array_merge($data, $dimensionsFields);
		}
		unset($data['dimensions_label']);
		unset($data['dimensions_value']);
		$builder = $this->db->table('cabinets_product');
		$builder->insert($data);
		$lastID = $this->db->insertID();
		return $lastID;
	}
	public function get_all_cabinet_product()
	{
		$sql = "SELECT * FROM cabinets_product WHERE status = 1";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function edit_cabinet_product($id)
	{
		$sql = "SELECT * FROM cabinets_product WHERE id=".$id;
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_cabinets_data($data1)
	{
		$dimensions_label = @$data1['dimensions_label'];
		$dimensions_value = @$data1['dimensions_value'];

		$dimensionsFields = array();

		$fieldIndex = 1;

		if($dimensions_label)
		{
			if(is_array($dimensions_label) && count($dimensions_label) > 0)
			{
				foreach($dimensions_label as $i => $label)
				{
					if($label)
					{
						$dimensionsFields['label_'.$fieldIndex] = $label;
						$dimensionsFields['value_'.$fieldIndex] = @$dimensions_value[$i];

						$fieldIndex++;
					}
				}
			}
		}

		$data = array(
			'cabinets_name' => $data1['update_select_cabinet_val'],
			'cabinet_color' => $data1['update_select_cabinet_color'],
			'catalogue' => $data1['update_select_catalogue'],
			'label' => $data1['update_cabinets_product_label'],
			'sku' => $data1['update_cabinets_product_sku'],
			'weight' => $data1['update_cabinets_product_weight'],
			'cost' => $data1['update_cabinets_product_cost'],
			'description' => $data1['update_cabinets_product_description'],
			'manufacture_date' => $data1['manufacture_date'],
			'assemble_cost' => $data1['assemble_cost'],
			'quantity' => $data1['quantity'],
			'status' => 1
		);

		$image = $data1['image'];

		if($image != 'no_update')
		{
			$dimensionsFields['image'] = $image;
		}

		if(is_array($dimensionsFields) && count($dimensionsFields) > 0)
		{
			$data = array_merge($data, $dimensionsFields);
		}

		$builder = $this->db->table('cabinets_product');
		$builder->where('id', $data1['edit_id']);
		$builder->update($data);
	}

	public function update_cabinets_image($id=0, $imageName='')
	{
		$data = array(
			'image' => $imageName,
		);

		$builder = $this->db->table('cabinets_product');
		$builder->where('id', $id);
		$builder->update($data);
	}

	public function delete_cabinets_product_data($id)
	{
		$builder = $this->db->table('cabinets_product');
		$builder->where('id', $id);
		$builder->delete();
	}
	public function insert_order_data($data)
	{
		$this->db->table('my_quote')->insert($data);

	}
	public function insert_order_data1($data)
	{
		$builder = $this->db->table('print_order');
		$builder->insert($data);
		$insert_id = $this->db->insertID();
		return  $insert_id;
	}
	public function get_order_quote_data($id)
	{
		$builder = $this->db->table('my_quote');
		$builder->where('user_id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}
	public function insert_cart_data($data)
	{
		// echo "<pre>";
		// print_r($data);die;
		if ($this->db->table('my_orders')->insert($data)) {
			$lastID = $this->db->insertID();
			$data['last_id'] = $lastID;
			$data['result'] = true;
			return $data;
		}
	}
	
	public function get_all_order_data($id)
	{
		$builder = $this->db->table('my_orders');
		$builder->select('*');
		$builder->where('id', $id);
		$builder->where('state', 1);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false; 
		}
	}
	
	public function get_all_archieved_order_data($id)
	{
		$query = $this->db->table('my_orders')
                      ->where('id', $id)
                      ->where('state', 0)
                      ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}
	public function get_all_order_data_front_user($id)
	{
		$user_id = session()->get('logged_in')['userid'];
		$builder = $this->db->table('my_orders');
		$query = $builder->where('id', $id)
						 ->where('user_id', $user_id)
						 ->get();

		if ($query->getNumRows() > 0) {
			return $query->getResult('array');
		} else {
			return false;
		}
	}

	public function get_all_quote_data($id)
	{
		$sql = "SELECT * FROM my_quote WHERE id = ?";
		$query = $this->db->query($sql, [$id]);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_all_quote_data_front_user($id)
	{
		$user_id = session()->get('logged_in')['userid'];
		$builder = $this->db->table('my_quote');
		$builder->where('id', $id);
		$builder->where('user_id', $user_id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_last_quote_data($id)
	{
		$sql = "SELECT * FROM print_order WHERE id = ?";
		$query = $this->db->query($sql, [$id]);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_admin_print_order_data($id)
	{
		$query = $this->db->table('my_orders')->getWhere(['id' => $id]);
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}
	public function insert_upload_document($data,$id)
	{
		$data = array(
			'user_id' => $id,
			'file_name' => $data['image'],
			'description' => $data['description']
		);
		$builder = $this->db->table('user_uploads');
		$builder->insert($data);
	}
	public function get_user_upload_file($id)
	{
		$builder = $this->db->table('user_uploads');
		$builder->where('user_id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_select_file_data($id)
	{
		$builder = $this->db->table('user_uploads');
		$builder->where('id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_upload_document($data,$user_id)
	{
		$data = array(
			'file_name' => $data['image_metadata'],
			'description' => $data['description']
		);
		$builder = $this->db->table('user_uploads');
		$builder->where('id', $user_id);
		$builder->update($data);
	}
	public function delete_select_file_data($id)
	{
		$builder = $this->db->table('user_uploads');
		$builder->where('id', $id);
		$builder->delete();
	}
	public function get_user_select_file($id)
	{
		$builder = $this->db->table('user_uploads');
		$builder->where('user_id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_user_select_file1()
	{
		$builder = $this->db->table('user_uploads');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function insert_payment_gatway_info($data)
	{
		$builder = $this->db->table('payment_gatway_details');
		$builder->insert($data);
	}
	public function get_payment_details()
	{
		$builder = $this->db->table('payment_gatway_details');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_select_payment_details($id)
	{
		$sql = "SELECT * FROM payment_gatway_details WHERE id =".$id;
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_payment_gatway_info($data1)
	{
		$data = array(
			'api_url' => $data1['api_url'],
			'api_login_id' => $data1['api_login_id'],
			'api_transaction_key' => $data1['api_transaction_key']
		);
		$builder = $this->db->table('payment_gatway_details');
		$builder->where('id', $data1['edit_id']);
		$builder->update($data);
	}
	public function delete_select_payment_details($id)
	{
		$builder = $this->db->table('payment_gatway_details');
		$builder->where('id', $id);
		$builder->delete();
	}

	public function get_all_site_config_data()
	{
		$query = $this->db->query("SELECT * FROM site_config");
		if ($query->getNumRows() > 0)
		{
			$result = $query->getResult();
			return $result;
		}
		return false;
	}

	public function get_update_site_config_by_value($optionKey='', $optionValue='')
	{
		$data = array( 
			'option_value' => $optionValue
		);

		$this->db->table('site_config')->update($data, ['option_key' => $optionKey]);
	}

	public function getSiteOptionValueByKey($optionKey='')
	{
		$optionValue = '';
		$query = $this->db->table('site_config')
                      ->where('option_key', $optionKey)
                      ->get();
		if ($query->getNumRows() > 0) 
		{
			$row = $query->getRow();
			if($row)
			{
				$optionValue = $row->option_value;
			}
		}

		return $optionValue;
	}

	public function getCabinetDetailsBySKU($sku='')
	{
		$sql = "SELECT cp.*, cm.cabinets_name AS cabinet_category_name 
            FROM cabinets_product cp
            JOIN cabinets_name cm ON cp.cabinets_name = cm.id
            WHERE cp.sku = '" . $sku . "'";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			$result = $query->getResult();
			return $result;
		}
		return false;
	}
	public function get_type_wise_point_factor($type)
	{
		$builder = $this->db->table('point_factor');
		$builder->select('*');
		$builder->where('user_type', $type);
		$query = $builder->get();
		if ($query->getNumRows() > 0) 
		{
			return $query->getResult();
		}

		return false;
	}

	public function update_user_status($data1)
	{
		$data = array( 
			'status' => $data1['status']
		);

		$builder = $this->db->table('user_register');
		$builder->where('id', $data1['update_id']);
		$builder->update($data);
	}	
	public function insert_claims_order_data($claims_data)
	{
		$data = array(
			'claims_product_val' => json_encode($claims_data['claims_product_val']),
			'claims_order_message' => $claims_data['claims_order_message'],
			'claims_order_image' => $claims_data['claims_order_image'],
			'claims_order_id' => $claims_data['claims_order_id'],
			'claims_order_user_id' => $claims_data['claims_order_user_id']
		);
		$this->db->table('claims_order')->insert($data);
		return "done";
	}	
	public function get_insert_claims_order_data($id)
	{
		$query = $this->db->table('claims_order')
                      ->where('claims_order_id', $id)
                      ->get();
		if ($query->getNumRows() > 0) 			  
		{
			return $query->getResult();
		}
		return false;
	}
	public function get_user_claims($id)
	{
		$query = $this->db->table('claims_order')
                    ->where('claims_order_user_id', $id)
                    ->get();
		if ($query->getNumRows() > 0)  
		{
			return $query->getResult();
		}
		return false;
	}	
	public function get_full_claim_detail($id)
	{
		$query = $this->db->table('claims_order')
                      ->where('id', $id)
                      ->get();
		if ($query->getNumRows() > 0)
		{
			return $query->getResult();
		}
		return false;
	}
	public function get_full_claim_detail_front_user($id)
	{
		$user_id = session()->get('logged_in.userid');
		$query = $this->db->table('claims_order')
                      ->where('id', $id)
                      ->where('claims_order_user_id', $user_id)
                      ->get();
		if ($query->getNumRows() > 0) 
		{
			return $query->getResult();
		}
		return false;
	}
	public function get_all_claims()
	{
		$builder = $this->db->table('claims_order');
		$builder->orderBy('id', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) 
		{
			return $query->getResult();
		}
		return false;		
	}
	public function get_all_order()
	{
		$query = $this->db->table('my_orders')->get();
		if ($query->getNumRows() > 0) 
		{
			return $query->getResult();
		}
		return false;
	}
	public function get_representatives_user()
	{
		$builder = $this->db->table('user_register');
		$builder->where('user_type', 'representatives');
		$builder->where('status', 'approval');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_showroom_user()
	{
		$builder = $this->db->table('user_register');
		$builder->where('user_type', 'showrooms');
		$builder->where('parent_id <', 1);
		$builder->where('status', 'approval');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_distibutor_user()
	{
		$builder = $this->db->table('user_register');
		$builder->where('user_type', 'distributors');
		$builder->where('parent_id <', 1);
		$builder->where('status', 'approval');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_dealer_user()
	{
		$builder = $this->db->table('user_register');
		$builder->where('user_type', 'dealers');
		$builder->where('parent_id <', 1);
		$builder->where('status', 'approval');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function update_representatives_user($data1)
	{
		$data = array( 
			'parent_id' => $data1['admin_id']
		);
        return $this->db->table('user_register')
                        ->where('id', $data1['user_name'])
                        ->update($data);
	}
	public function update_showroom_user($result)
	{
		$data = array( 
			'parent_id' => $result['representatives_name']
		);
		return $this->db->table('user_register')
                        ->where('id', $result['showroom_user_id'])
                        ->update($data);
	}
	public function update_dealer_user($result)
	{
		$data = array( 
			'parent_id' => $result['representatives_name']
		);
		return $this->db->table('user_register')
                        ->where('id', $result['dealer_user_id'])
                        ->update($data);
	}	
	public function update_distributor_to_rep($result)
	{
		$data = array( 
			'parent_id' => $result['rep_name']
		);
		return $this->db->table('user_register')
                        ->where('id', $result['distributor_user_id'])
                        ->update($data);
	}
	public function front_login($data)
	{
		$builder = $this->db->table('user_register');
		$builder->where('username', $data['user_name']);
		$builder->where('password', $data['pwd']);
		$query = $builder->get(1);
		if ($query->getNumRows() == 1) {
			return true;
		} else {
			return false;
		}
	}	
	public function read_user_information1($username)
	{
		$builder = $this->db->table('user_register');
		$builder->where('username', $username);
		$query = $builder->get(1);
		if ($query->getNumRows() == 1) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_all_user_orders_list_for_report($user_id)
	{
		$builder = $this->db->table('my_orders');
		$builder->where('user_id', $user_id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_manage_document()
	{
		$query = $this->db->query("SELECT * FROM manage_document");
		if ($query->getNumRows() > 0) {
			return $query->getResult(); 
		} else {
			return false;
		}
	}
	public function get_select_documents($id)
	{
		$query = $this->db->table('manage_document')
                      ->where('id', $id)
                      ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}	
	public function update_manage_documents($val)
	{
		$data = array( 
			'user_type' => $val['edit_select_user_type'],
			'document_name' => $val['file_name']
		);
		$builder = $this->db->table('manage_document');
		$builder->where('id', $val['user_id']);
		$builder->update($data);
	}	
	public function delete_select_documents($id)
	{
		$document = $this->db->table('manage_document')->where('id', $id)->get()->getRow();
		if ($document) {
			$filePath = 'assets/admin/manage_document/' . $document->document_name;
			if (file_exists($filePath)) {
				unlink($filePath); 
			}
			$this->db->table('manage_document')->where('id', $id)->delete();
		}		
	}	
	public function get_upload_document1($type)
	{
		$con = array('all',$type);
		$builder = $this->db->table('manage_document');
		$builder->select('*');
		$builder->whereIn('user_type', $con);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray(); 
		} else {
			return false;
		}	
	}
	public function delete_quote_data($id)
	{
		$this->db->table('my_quote')->where('id', $id)->delete();
	}
	
	public function complete_quote_data_order($id,$orderID)
	{
		$data = array( 
			'status' => 0,
			'orders_id' => $orderID,
		);
		$builder = $this->db->table('my_quote');
		$builder->update($data, ['id' => $id]);
	}

	public function insert_user_query_data($data)
	{
		$builder = $this->db->table('contact_us'); 
		$result = $builder->insert($data);
		return $result;
	}

	public function get_all_user_queries()
	{
		$sql = "SELECT * FROM contact_us ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}

	public function getAllOrderData(){
	$response = array();
        $query = $this->db->table('my_orders as o')
                      ->select('o.user_id, o.affiliate_id, o.id, u.user_type, u.email, o.created_at, o.cart_product_weight, o.order_amount, o.status, o.transaction_pro_id')
                      ->join('user_register as u', 'o.user_id = u.id', 'left')
                      ->where('o.state', 1)
                      ->orderBy('o.id', 'DESC')
                      ->get();
    if ($query->getNumRows() > 0) {
		$response = $query->getResultArray();
    } else {
      $response = "";
    }
    //pr($response);
    return $response;
	}
	
	public function getAllArchievedOrderData(){
	$response = array();
    $this->db->select('o.user_id,o.affiliate_id,o.id,u.user_type,u.email,o.created_at,o.cart_product_weight,o.order_amount,o.status,o.transaction_pro_id');
    $this->db->from("my_orders as o");
    $this->db->join('user_register as u', 'o.user_id = u.id', 'LEFT');
    $this->db->where('o.state = 0');
     $this->db->order_by('o.id', 'DESC');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      $response = $query->result_array();
    } else {
      $response = "";
    }
    return $response;
	}

	public function get_all_quotes_data()
	{
		$builder = $this->db->table('my_quote'); 
		$builder->orderBy('id', 'DESC');
		$query = $builder->get();
        if ($query->getNumRows() > 0) {
            return $query->getResultArray(); 
        } else {
            return false;
        }
	}

	public function get_representatives_user_connect_to_admin()
	{
		$builder = $this->db->table('user_register');
		$builder->where('user_type', 'representatives');
		$builder->where('parent_id', 4);
		$builder->where('status', 'approval');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}	

	/*public function get_showroom_user_connect_to_rep()
	{
		$response = array();
		$where = "u.user_type = 'showrooms' and u.parent_id != 0 and u.status='approval'";
	    $this->db->select('u.username as showroom_name,user_reg.username as rep_name');
	    $this->db->from("user_register as u");
	    $this->db->where($where);
	    $this->db->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $this->db->get();

	    if ($query->num_rows() > 0) {
	      $response = $query->result_array();
	    } 
	    return $response;
	}

	public function get_dealer_user_connect_to_rep()
	{
		$response = array();
		$where = "u.user_type = 'dealers' and u.parent_id != 0 and u.status='approval'";
	    $this->db->select('u.username as dealer_name,user_reg.username as rep_name');
	    $this->db->from("user_register as u");
	    $this->db->where($where);
	    $this->db->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $this->db->get();

	    if ($query->num_rows() > 0) {
	      $response = $query->result_array();
	    } 
	     return $response;
	}*/

	public function get_showroom_user_connect_to_rep($id)
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as showroom_name, u.id as showroom_id');
	    $builder->where('u.user_type', 'showrooms');
	    $builder->where('u.parent_id', $id);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
	      $response = $query->getResultArray();
	    } 
	    return $response;
	}

	public function get_affi_user_connect_to_showroom($id)
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as showroom_affi_name');
	    $builder->where('u.user_type', 'affiliate');
	    $builder->where('u.parent_id', $id);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
			$response = $query->getResultArray();
	    } 
	     return $response;
	}

	public function get_dealer_user_connect_to_rep($id)
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as dealer_name, u.id as dealer_id');
	    $builder->where('u.user_type', 'dealers');
	    $builder->where('u.parent_id', $id);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
	      $response = $query->getResultArray();
	    } 
	    return $response;
	}

	public function get_affi_user_connect_to_dealer($id)
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as dealer_affi_name');
	    $builder->where('u.user_type', 'affiliate');
	    $builder->where('u.parent_id', $id);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
	      $response = $query->getResultArray();
	    } 
	     return $response;
	}

	public function get_distributors_user_connect_to_rep($id)
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as distributors_name, u.id as distributors_id');
	    $builder->where('u.user_type', 'distributors');
	    $builder->where('u.parent_id', $id);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
	      $response = $query->getResultArray();
	    } 
	    return $response;
	}

	public function get_affi_user_connect_to_distributors($id)
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as distributors_affi_name');
	    $builder->where('u.user_type', 'affiliate');
	    $builder->where('u.parent_id', $id);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
			$response = $query->getResultArray();
	    } 
	     return $response;
	}


	public function get_dealer_user_connect_to_showroom()
	{
		$response = array();
		$builder = $this->db->table('user_register as u');
	    $builder->select('u.username as dealer_name, user_reg.username as showroom_name');
	    $builder->where('u.user_type', 'dealers');
	    $builder->where('u.parent_id !=', 0);
		$builder->where('u.status', 'approval');
	    $builder->join('user_register as user_reg', 'user_reg.id = u.parent_id', 'LEFT');
	    $query = $builder->get();
	    if ($query->getNumRows() > 0) {
			$response = $query->getResultArray();
	    } 
	     return $response;
	}

	public function get_type_user_commission_data($data)
	{
		$builder = $this->db->table('user_register');
		$builder->select('*');
		$builder->where('user_type', $data['user_type']);
		$builder->where('status', 'approval');
		$builder->orderBy('id', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}

	public function get_all_user_except_admin(){
		$builder = $this->db->table('user_register');
		$builder->select('username, id, user_type');
		$builder->where(['user_type' => 'representatives', 'status' => 'approval']);
		$query = $builder->get();
		return $query->getNumRows() > 0 ? $query->getResult() : false;
	}

	public function get_selected_commission($param)
	{
		$builder = $this->db->table('my_orders as o');
		$builder->select('o.id, o.user_id, o.job_name, o.room_data, o.rep_comm, o.aff_comm, o.id, u.first_name, u.last_name, o.created_at, o.order_amount, o.id');
		$builder->join('user_register as u', 'u.id = o.user_id');
		if (!empty($param['rep']) && !empty($param['date_type']) && $param['rep'] != "all" && $param['date_type'] != "all") {
			$builder->where("o.state", 1);
			$builder->where("o.rep_id", $param['rep']);
			$builder->where("DATE(o.created_at) BETWEEN '{$param['from_date']}' AND '{$param['to_date']}'");
		} else if ($param['rep'] != "all" && $param['date_type'] == "all") {
			$builder->where("o.state", 1);
			$builder->where("o.rep_id", $param['rep']);
		} else {
			$builder->where("o.state", 1);
		}
		$builder->orderBy("o.created_at", "DESC");
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}
	public function get_all_commission_report(){
		$builder = $this->db->table('my_orders as o');
		$builder->select('o.id, o.user_id, o.job_name, o.room_data, o.rep_comm, o.aff_comm, o.rep_id, o.parent_id, o.id, u.first_name, u.last_name, o.created_at, o.order_amount, o.id');
		$builder->join('user_register as u', 'u.id = o.user_id');
		$builder->where('o.state', 1);
		$builder->orderBy('o.created_at', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray(); 
		} else {
			return false;
		}

	}

	public function get_representative_commission_report($user_id){
		$builder = $this->db->table('my_orders as o');
		$builder->select('o.id, o.user_id, o.job_name, o.room_data, o.rep_comm, o.aff_comm, o.rep_id, o.parent_id, o.created_at, o.order_amount, o.id');
		$builder->join('user_register as u', 'u.id = o.user_id');
		$builder->where('o.rep_id', $user_id);
		$builder->orderBy('o.created_at', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	public function get_selected_representative_commission($param){
		$user_id = session()->get('logged_in')['userid'];
		$builder = $this->db->table('my_orders as o');
		$builder->select('o.id, o.user_id, o.job_name, o.room_data, o.rep_comm, o.aff_comm, o.rep_id, o.parent_id, o.created_at, o.order_amount, o.id');
		$builder->join('user_register as u', 'u.id = o.user_id');
		if (!empty($param['from_date']) && !empty($param['to_date'])) {
			$builder->where('o.rep_id', $user_id)
                ->where('DATE(o.created_at) BETWEEN', [$param['from_date'], $param['to_date']]);
		} else {
			$builder->where('o.rep_id', $user_id);
		}	
		$builder->orderBy('o.created_at', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	public function get_user_par_commission_report($user_id){
		$builder = $this->db->table('my_orders as o');
		$builder->select('o.id, o.user_id, o.job_name, o.room_data, o.rep_comm, o.aff_comm, o.rep_id, o.parent_id, o.created_at, o.order_amount, o.id');
		$builder->join('user_register as u', 'u.id = o.user_id');
		$builder->where('o.parent_id', $user_id);
		$builder->orderBy('o.created_at', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	public function get_selected_user_parent_commission($param){
		//pr($param);
		$user_id = session()->get('logged_in')['userid'];
		$builder = $this->db->table('my_orders as o');
		$builder->select('o.id, o.user_id, o.job_name, o.room_data, o.rep_comm, o.aff_comm, o.rep_id, o.parent_id, o.created_at, o.order_amount, o.id');
		$builder->join('user_register as u', 'u.id = o.user_id');
		if (!empty($param['from_date']) && !empty($param['to_date'])) {
			$builder->where('o.parent_id', $user_id);
			$builder->where('DATE(o.created_at) BETWEEN "' . $param['from_date'] . '" AND "' . $param['to_date'] . '"');
		} else {
			$builder->where('o.parent_id', $user_id);
		}	
		$builder->orderBy('o.created_at', 'DESC');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	public function get_all_email_data($id = null)
	{
		$builder = $this->db->table('manage_emails_details');

		if (!empty($id)) {
			$builder->where('id', $id);
		}
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			if (!empty($id)) {
				return $query->getRowArray();
			} else {
				return $query->getResultArray();
			}
		} else {
			return false;
		}
	}

	public function delete_smtp_data($id)
	{
		$builder = $this->db->table('manage_emails_details');
		$builder->whereIn('id', (array) $id);
		$builder->delete();
	}
	
	public function get_all_used_smtp($id)
	{
		$builder = $this->db->table('manage_emails_content');
		$builder->select('id');
		if (!is_array($id)) {
			$id = [$id];
		}
		$builder->whereIn('email_from', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();	
		} else {
			return false;
		}
	}

	public function delete_multi_cabinets_product_data($id)
	{
		$data = array('status' => 0);
		$builder = $this->db->table('cabinets_product');
		$builder->whereIn('id', $id);
		$response = $builder->update($data);
		return $response;
	}
	public function delete_single_cabinets_product_data($id)
	{
		$data = array('status' => 0);
		$builder = $this->db->table('cabinets_product');
		$builder->where('id', $id);
		$response = $builder->update($data);
		return $response;
	}

	public function update_add_cabinet_product_data($data1)
	{
		$dimensions_label = @$data1['dimensions_label'];
		$dimensions_value = @$data1['dimensions_value'];

		$dimensionsFields = array();

		$fieldIndex = 1;

		if($dimensions_label)
		{
			if(is_array($dimensions_label) && count($dimensions_label) > 0)
			{
				foreach($dimensions_label as $i => $label)
				{
					if($label)
					{
						$dimensionsFields['label_'.$fieldIndex] = $label;
						$dimensionsFields['value_'.$fieldIndex] = @$dimensions_value[$i];

						$fieldIndex++;
					}
				}
			}
		}

		$data = array(
			'cabinets_name' => $data1['update_select_cabinet_val'],
			'cabinet_color' => $data1['update_select_cabinet_color'],
			'catalogue' => $data1['update_select_catalogue'],
			'label' => $data1['update_cabinets_product_label'],
			'sku' => $data1['update_cabinets_product_sku'],
			'weight' => $data1['update_cabinets_product_weight'],
			'cost' => $data1['update_cabinets_product_cost'],
			'description' => $data1['update_cabinets_product_description'],
			'manufacture_date' => $data1['manufacture_date'],
			'quantity' => $data1['quantity'],
			'status' => $data1['status'],
		);

		$image = $data1['image'];

		if($image != 'no_update')
		{
			$dimensionsFields['image'] = $image;
		}

		if(is_array($dimensionsFields) && count($dimensionsFields) > 0)
		{
			$data = array_merge($data, $dimensionsFields);
		}
		$builder = $this->db->table('cabinets_product'); 
		$builder->where('id', $data1['edit_id']);
		$builder->update($data);
	}


	/* credit_card_charges and assembly cabinet charges*/

	public function get_cabinets_assemble_cost($id){
		$builder = $this->db->table('cabinets_name');
		$builder->select('assemble_price');
		$builder->where('id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	public function get_credit_card_charges(){
		$builder = $this->db->table('site_config');
		$builder->select('option_value')
            ->where('option_key', 'credit_card_charges');
		$query = $builder->get();
		$result = $query->getRowArray();
		if ($result) {
			return $result;
		} else {
			return false;
		}
	}

	/* credit_card_charges and assembly cabinet charges*/

	/* changes for shipping quote*/
	public function get_visible_catalog_for_user($id){
		$query = $this->db->table('user_register')
            ->select('catalog_visibility')
            ->where('id', $id)
            ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	public function insert_shipping_quote_data($data)
	{
		$this->db->table('my_shipping_quotes')->insert($data);
		$lastID = $this->db->insertID();
		return $lastID;
	}

	public function get_shipping_quote_data($id)
	{
		$sql = "SELECT * FROM my_shipping_quotes WHERE user_id = ? AND is_quote_purchased != 1 ORDER BY id DESC";
		$query = $this->db->query($sql, [$id]);
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}

	public function get_all_shipping_quote_data($id)
	{
		$user_id = session()->get('logged_in')['userid'];
		$builder = $this->db->table('my_shipping_quotes');
		$builder->where('id', $id);
		$builder->where('user_id', $user_id);
		$builder->where('is_quote_purchased !=', 1);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}

	public function get_admin_shipping_quotes_data()
	{
		$query = $this->db->table('my_shipping_quotes')
						  ->orderBy('id', 'DESC')
						  ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}

	public function get_admin_all_ship_quote_data($id)
	{
		$query = $this->db->table('my_shipping_quotes')
                      ->where('id', $id)
                      ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}

	public function get_ship_quote_popup_content($table,$field,$type){
	
		$builder = $this->db->table($table); 
		$builder->select($field);
		if($type == "shipping_pop_up" || $type == "stock_check_approve_pop_up" || $type =="stock_check_shipping_pop_up"){
			$builder->where('slug', $type);
		} else {
			$builder->where('option_key', $type);
		}	
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}

	/* changes for shipping quote*/

	public function get_ach_charges(){
		$builder = $this->db->table('site_config');
		$builder->select('option_value');
		$builder->where('option_key', 'ach_pay_charges');
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}
	
	public function get_states_counties($id){
		$builder = $this->db->table('team_states');
		$builder->select('state')
            ->where('id', $id);
		$query = $builder->get();	
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}

	}
	
	public function get_payment_charges($type) {
		$builder = $this->db->table('site_config');
		$builder->select('option_value');
		$builder->where('option_key', $type);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false; 
		}
	}



	/* alert for users,quotes,orders,claims..... in admin */
	public function get_count_for_alert($type)
	{
		switch ($type) {
			case "claims":
				$table = 'claims_order';
				break;
			case "users":
				$table = 'user_register';
				break;
			case "shipQuote":
				$table = 'my_shipping_quotes';
				break;
			case "orders":
				$table = 'my_orders';
				break;
			case "quotes":
				$table = 'my_quote';
				break;
			case "stockCheckQuote":
				$table = 'is_stock_check';
				break;
			default:
				$table = 'contact_us';
				break;
		}

		$builder = $this->db->table($table);
		$builder->select('count(id) as total');
		if ($type == "orders") {        
			$builder->where('is_viewed', 0);
			$builder->where('state', 1);
		} else {
			$builder->where('is_viewed', 0);
		}
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}
	public function update_is_viewed_status($type, $id)
	{
		$data = [
			'is_viewed' => 1
		];

		switch ($type) {
			case 'claims':
				$table = 'claims_order';
				break;
			case 'users':
				$table = 'user_register';
				break;
			case 'shipQuote':
				$table = 'my_shipping_quotes';
				break;
			case 'orders':
				$table = 'my_orders';
				break;
			case 'quotes':
				$table = 'my_quote';
				break;
			case 'stockCheckQuote':
				$table = 'is_stock_check';
				break;
			default:
				$table = 'contact_us';
		}
		$builder = $this->db->table($table);
		
		if ($id === "all" && $table === 'contact_us') {
			 $result = $builder->update($data);	
		} else {
			$builder->where('id', $id);
			$result = $builder->update($data);
		}	
		return $result;
	}

	/* alert for users,quotes,orders,claims..... in admin */
	
	/* Admin Saving Report (exclude commssion,sales tax, other payment charges) */
		
	
	public function get_all_saving_report(){
		$wednesday = date("Y-m-d", strtotime("last Wednesday"));
		$wednesdayTimestamp = strtotime($wednesday);
		// Check if this Wednesday is in the current week, if so, go back one more week
		$wednesday = date('W', $wednesdayTimestamp) == date('W') 
			? date("Y-m-d", $wednesdayTimestamp - 7 * 86400) 
			: $wednesday;

		// Calculate last Thursday based on the adjusted Wednesday
		$lastThursday = date('Y-m-d', strtotime('-6 days', strtotime($wednesday)));

		// Build the query using CI4's query builder
		$builder = $this->db->table('my_orders as o');
		$builder->select('
			o.id, o.ship_to_county, o.user_id, o.job_name, o.room_data, 
			o.rep_comm, o.rep_id, o.parent_id, o.aff_comm, o.id, 
			u.first_name, u.last_name, o.created_at, o.order_amount, o.id, 
			o.debit_card_charges, o.ach_charges, o.credit_card_charges, 
			o.sales_tax, o.tax, o.shipping_cost, o.created_at, 
			o.fuel_charges, o.assemble_cabinetry_charged
		');
		$builder->join('user_register as u', 'u.id = o.user_id');
		$builder->where("DATE(o.created_at) >=", $lastThursday);
		$builder->where("DATE(o.created_at) <=", $wednesday);
		$builder->where("o.state", 1);
		$builder->orderBy("o.created_at", "DESC");
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}
	
	public function get_selected_saving_report($param)
	{
		$wednesday = date("Y-m-d", strtotime("last Wednesday"));
		$wednesday = date('W', strtotime($wednesday)) == date('W') ? date("Y-m-d", strtotime($wednesday . ' -7 days')) : $wednesday;
		$last_thursday = date('Y-m-d', strtotime('-6 days', strtotime($wednesday)));

		$builder = $this->db->table('my_orders as o')
			->select('o.id, o.ship_to_county, o.user_id, o.job_name, o.room_data, o.rep_comm, o.rep_id, o.parent_id, o.aff_comm, o.id, u.first_name, u.last_name, o.created_at, o.order_amount, o.id, o.debit_card_charges, o.ach_charges, o.credit_card_charges, o.sales_tax, o.tax, o.shipping_cost, o.created_at, o.fuel_charges, o.assemble_cabinetry_charged')
			->join('user_register as u', 'u.id = o.user_id')
			->where('o.state', 1)
			->orderBy('o.created_at', 'DESC');

		// Set filters based on `rep` and `date_type` parameters
		if (!empty($param['rep']) && !empty($param['date_type']) && $param['rep'] !== "all") {
			if ($param['date_type'] === "select_range") {
				$builder->where("o.rep_id", $param['rep']);
				$builder->where("DATE(o.created_at) BETWEEN '{$param['from_date']}' AND '{$param['to_date']}'");
			} elseif ($param['date_type'] === "last_week") {
				$builder->where("o.rep_id", $param['rep']);
				$builder->where("DATE(o.created_at) >=", $last_thursday);
				$builder->where("DATE(o.created_at) <=", $wednesday);
			} elseif ($param['date_type'] === "this_week") {
				$builder->where("o.rep_id", $param['rep']);
				$builder->where("YEARWEEK(DATE(o.created_at), 1) = YEARWEEK(CURDATE(), 1)");
			} elseif ($param['date_type'] === "this_month") {
				$builder->where("o.rep_id", $param['rep']);
				$builder->where("MONTH(o.created_at) = MONTH(CURDATE())");
			} elseif ($param['date_type'] === "last_month") {
				$builder->where("o.rep_id", $param['rep']);
				$builder->where("MONTH(o.created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH)");
			} else {
				$builder->where("o.rep_id", $param['rep']);
			}
		} elseif ($param['rep'] === "all" && !empty($param['date_type'])) {
			if ($param['date_type'] === "select_range") {
				$builder->where("DATE(o.created_at) BETWEEN '{$param['from_date']}' AND '{$param['to_date']}'");
			} elseif ($param['date_type'] === "last_week") {
				$builder->where("DATE(o.created_at) >=", $last_thursday);
				$builder->where("DATE(o.created_at) <=", $wednesday);
			} elseif ($param['date_type'] === "this_week") {
				$builder->where("YEARWEEK(DATE(o.created_at), 1) = YEARWEEK(CURDATE(), 1)");
			} elseif ($param['date_type'] === "this_month") {
				$builder->where("MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())");
			} elseif ($param['date_type'] === "last_month") {
				$builder->where("MONTH(o.created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH) AND YEAR(o.created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)");
			}
		} else {
			$builder->where("DATE(o.created_at) >=", $last_thursday);
			$builder->where("DATE(o.created_at) <=", $wednesday);
		}

		$query = $builder->get();
		
		return $query->getNumRows() > 0 ? $query->getResultArray() : false;
	}
	/* Admin Saving Report (exclude commssion,sales tax, other payment charges) */
	
	/* admin menu sorting functionality drag and drop*/
	public function update_admin_header_sorting($user_id, $sort){
		$data = ['sorting_val' => $sort];
		$builder = $this->db->table('admin_header_menu_sorting');
		$builder->where('user_id', $user_id);
		$builder->update($data);
	}
	
	public function select_admin_menu_sorting($id)
	{
		$builder = $this->db->table('admin_header_menu_sorting');
		$builder->select('sorting_val');
		$builder->where('user_id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}

	/* admin menu sorting functionality drag and drop*/
	
	
	/* stock check functionality*/
	
	public function insert_stock_check_data($data)
	{
		$this->db->table('is_stock_check')->insert($data);
		$lastID = $this->db->insertID();
		return $lastID;
	}
	
	public function get_admin_all_stock_check_quote_data($id)
	{
		$builder = $this->db->table('is_stock_check');
		$query = $builder->getWhere(['id' => $id]);
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function get_stock_check_quote_data($id)
	{
		$sql = "SELECT * FROM is_stock_check WHERE user_id = ? AND is_purchased != 1 ORDER BY id DESC";
		 $query = $this->db->query($sql, [$id]);
		if ($query->getNumRows() > 0) {
			return $query->getResultArray();
		} else {
			return false;
		}
	}

	public function get_all_stock_check_quote_data($id)
	{
		$user_id = session()->get('logged_in')['userid']; 
		$query = $this->db->table('is_stock_check')
                      ->where('id', $id)
                      ->where('user_id', $user_id)
                      ->where('is_purchased !=', 1)
                      ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	
	public function get_all_stock_check_quote_data_admin($id)
	{
		$user_id = session()->get('logged_in')['userid'];
		$builder = $this->db->table('is_stock_check');
		$builder->where('id', $id);
		$query = $builder->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	
	
	/* stock check functionality*/
	
	public function get_catalogue_name_by_id($id)
	{
		$builder = $this->db->table('cabinets_product as cp');
		$builder->select("cp.catalogue as cata_id, c.name as cata_name");
		$builder->join('catalogues as c', 'c.id = cp.catalogue', 'LEFT');
		$builder->where('cp.id', $id);
		$builder->where('cp.status', 1);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			return $query->getResult(); 
		} else {
			return false; 
		}
	}
	public function get_catalogue_name_by_sku($sku)
	{
		$builder = $this->db->table('cabinets_product as cp');
		$builder->select("cp.catalogue as cata_id, c.name as cata_name");
		$builder->join('catalogues as c', 'c.id = cp.catalogue', 'LEFT');
		$builder->where('cp.sku', $sku);
		$builder->where('cp.status', 1);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	/* stock check functionality*/
	
	/* Edit stock check request changes 27-10-2021 */
	
	public function check_is_quote_edited($quoteType,$quoteID)
	{
        $query = $this->db->table('edit_quote_data')
                          ->select('*')
                          ->where('quote_type', $quoteType)
                          ->where('quote_id', $quoteID)
                          ->get();
		if ($query->getNumRows() > 0) {
			return $query->getResult();
		} else {
			return false;
		}
	}
	public function add_quote_edited_data($data)
	{
		$this->db->table('edit_quote_data')->insert($data);
		return $this->db->insertID();
	}
	
	public function update_quote_edited_data($data,$quoteType,$quoteID){
        $this->db->table('edit_quote_data')
                 ->where('quote_type', $quoteType)
                 ->where('quote_id', $quoteID)
                 ->update($data); 
	}
	
	public function update_data_to_main_tables($data,$quoteType,$quoteID){
        if ($quoteType == "stock_check_quote") {
            $result = $this->db->table('is_stock_check')
                         ->where('id', $quoteID)
                         ->update($data);
        } else if ($quoteType == "shipping_quote") {
            $result = $this->db->table('my_shipping_quotes')
                         ->where('id', $quoteID)
                         ->update($data);
        } else {
            $result = $this->db->table('my_quote')
                         ->where('id', $quoteID)
                         ->update($data);
        }
		return $result;		
	}
	
	
	/* Edit stock check request changes 27-10-2021 */
	
	public function update_stock_check_data($data,$id)
	{
		$this->db->table('is_stock_check')->where('id', $id)->update($data);
		return $id;
	}
	
	public function check_custom_val($quoteType)
	{
		$this->db->select("items_comments");
		$this->db->from("is_stock_check");
		$this->db->where('id',$quoteType);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}
		
}	

?>