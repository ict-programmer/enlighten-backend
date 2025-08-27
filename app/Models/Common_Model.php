<?php
namespace App\Models;
use CodeIgniter\Model;

class Common_Model extends Model 
{
	public function __construct() {
		//parent::__construct();
    $this->db = \Config\Database::connect();
	}	
	public function updateData($data) {
        if(!empty($data)){
            // if(!array_key_exists('modified',$data['val'])){
            //     $data['val']['modified'] = date("Y-m-d H:i:s");
            // }
            $builder = $this->db->table($data['table']);
			$builder->where($data['cond']);
			$builder->update($data['val']);
			$update = $this->db->affectedRows();
            return $update > 0; 
        }else{
            return false;
        }
    }
    public function selectData($data)
    {
        $builder = $this->db->table($data['table']); // Use Query Builder

        if (isset($data['fields'])) {
            $builder->select($data['fields']);
        }

        if (isset($data['join'])) {
            foreach ($data['join'] as $key => $join) {
                $builder->join($key, $join, 'left');
            }
        }

        if (isset($data['or_where'])) {    
            $builder->orWhere($data['or_where']);
        }

        if (isset($data['where'])) {    
            $builder->where($data['where']);
        }   

        if (isset($data['where_in_field'])) {
            $builder->whereIn($data['where_in_field'], $data['where_in_value']);
        }

        if (isset($data['order_by'])) {
            $builder->orderBy($data['order_by'], $data['order_type']);
        }

        if (isset($data['limit'])) {
            $builder->limit($data['limit']);
        }

        if (isset($data['group_by'])) {
            $builder->groupBy($data['group_by']);
        }

        $query = $builder->get();

        if (isset($data['format']) && $data['format'] == 'row') {
            $result = $query->getRowArray();
        } else {
            $result = $query->getResultArray();
        }

        return $result; 
    }

	function deleteData($data){
        if (isset($data['id']) && isset($data['table'])) {
            return $this->db->table($data['table'])->delete(['id' => $data['id']]);
        }
		return false;
	}

	function insertData($data){
		$builder = $this->db->table($data['table']);
		$result = $builder->insert($data['val']);
		return $result ? true : false;
	}


	public function email_send($to_email,$subject,$msg){
    $this->load->library('email');
	$this->email->to($toemail);
    $this->email->from(ADMIN_EMAIL, EMAIL_NAME);
    $this->email->subject($subject);
    $this->email->message($msg);
    //$mail = $ci->email->send();
    if($mail = $this->email->send()){
    	$response ="success";
    } else {
    	$resrponse ="fail";
    }
    return $response;
	}

}	

?>