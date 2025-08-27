<?php 
namespace App\Models;
use CodeIgniter\Model;
class Import_model extends Model {
	
	public function __construct() {
		$this->db = \Config\Database::connect();
	}

  function getUserDetails($cat_id){
    
    $cat_id = $cat_id;
    $response = array();
    $builder = $this->db->table('cabinets_product as c_pro');
            $builder->select('
            cata.name, 
            c_name.cabinets_name, 
            c_pro.label, 
            c_pro.sku, 
            c_pro.cabinet_color, 
            c_pro.weight, 
            c_pro.cost, 
            c_pro.description, 
            c_pro.manufacture_date, 
            c_pro.image, 
            c_pro.quantity, 
            c_pro.assemble_cost
        ');
    $builder->join('cabinets_name as c_name', 'c_pro.cabinets_name = c_name.id', 'left');
    $builder->join('catalogues as cata', 'c_pro.catalogue = cata.id', 'left');
    $builder->where('c_pro.status', 1);
    $builder->where('c_pro.cabinets_name !=', 25);
	$builder->where('cata.id', $cat_id);
    //$this->db->limit(5);
    $query = $builder->get();
    if ($query->getNumRows() > 0) {
      $response = $query->getResultArray();
    } else {
      $response = "";
    }
    return $response;
  }

    function saverecords($data){
		$response =array();
		$sku = $data['sku'];
		$builder = $this->db->table('cabinets_product');
		$builder->select('quickbook_product_id, sku, id, status');
		$builder->where('sku', $sku);
		$builder->where('cabinet_color', $data['cabinet_color']);
		$query = $builder->get();
		$result = $query->getResult();
		$quickId = $result[0]->quickbook_product_id;
		$productId = $result[0]->id;
		$res_sku = $result[0]->sku;
        if(!empty($res_sku))
        {
          if($result[0]->status == 0)
           {
				$builder->where('sku', $sku);
				$builder->where('cabinet_color', $data['cabinet_color']);
				$builder->update($data);
				$response['lastID'] = "Exists";
				$response['quick_id'] = $quickId;
            }  
        } else {
          $builder->insert($data);
          $response['lastID'] = $this->db->insertID();
        }
      return $response;
    }

    function deactivate_all_products_db($cata_id){
        $data = array(
                'status' => 0,
                'quickbook_status' => 0
            );
        $builder = $this->db->table('cabinets_product');
        $builder->where('cabinets_name !=', 25);
        $builder->where('catalogue', $cata_id);
		$response = $builder->update($data);
      return $response;
    }

}