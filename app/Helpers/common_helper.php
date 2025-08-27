<?php
use App\Models\Admin_Model;
use App\Models\Common_Model;

function formatted_date($date)
{
    return date('M, d Y',strtotime($date));
}

 function random_char($num_chars) {

    $chars = array(
    '?', '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '[', ']', '{', '}', '|', ';', '/', '=', '+'
    );

    $numb = array(
    '1', '2', '3', '4', '5', '6', '7', '8', '9', '0'
    );

    shuffle($chars);
    shuffle($numb);
    $token = '';
    $n_token = '';
    $half = $num_chars/2;
    for ($i = 0; $i < $half; $i++){ // <-- $num_chars instead of $len
        $token .= $chars[mt_rand(0, $half)];
    }
    for ($i = 0; $i < $half; $i++){ // <-- $num_chars instead of $len
        $n_token .= $numb[mt_rand(0, $half)];
    }
    $val = $token.''.$n_token;
    return $val;
}
function getParentDetail($userID)
{ 
    $adminModel = new Admin_Model();
    $user_data = $adminModel->get_user_data($userID);
    $parentID = $user_data[0]->parent_id;
    $repName = "No Representative";
    if($parentID > 0)
    {
        $parentDetails = $adminModel->get_user_data($parentID);
        $repName = $parentDetails[0]->username;
    }
    return ucwords($repName);
}
function getUserDetail($userID)
{ 
    $adminModel = new Admin_Model();
    $user_data = $adminModel->get_user_data($userID);
     
    return $user_data;
}
function getOrderDetail($orderID)
{ 
    $adminModel = new Admin_Model();
    $user_data = $adminModel->get_all_order_data($orderID);
     
    return $user_data;
}

function getArchivedOrderDetail($orderID)
{ 
    $adminModel = new Admin_Model();
    $user_data = $adminModel->get_all_archieved_order_data($orderID);
     
    return $user_data;
}

function getEmailsDetail($emailID = NULL)
{ 
    $adminModel = new Admin_Model();
    $email_data = $adminModel->get_all_email_data($emailID);
    return $email_data;
}

function getAllUsedSmtps($email_id = NULL)
{ 
    $adminModel = new Admin_Model();
    $email_data = $adminModel->get_all_used_smtp($email_id);
    return $email_data;
}

function getCabinetsAssembleCost($id = NULL)
{ 
    $adminModel = new Admin_Model();
    $assemble_data = $adminModel->get_cabinets_assemble_cost($id);
    return $assemble_data;
}

function getCreditCardCharges()
{ 
    $adminModel = new Admin_Model();
    $credit_charges = $adminModel->get_credit_card_charges();
    return $credit_charges;
}

function getVisibleCatalogForUser($id = NULL)
{ 
    $adminModel = new Admin_Model();
    $visible_catalog_result = $adminModel->get_visible_catalog_for_user($id);
    $visible_catalog = json_decode($visible_catalog_result[0]['catalog_visibility']);
    return $visible_catalog;
}

function getShipQuotePopUpData($table,$field,$type=NULL)
{ 
    $adminModel = new Admin_Model();
    $content = $adminModel->get_ship_quote_popup_content($table,$field,$type);
    return $content[0]['content'];
}

function getAchCharges()
{ 
    $adminModel = new Admin_Model();
    $ach_charges = $adminModelget_ach_charges();
    return $ach_charges[0]['option_value'];
}

function getPaymentCharges($type)
{ 
    $adminModel = new Admin_Model();
    $ach_charges = $adminModel->get_payment_charges($type);
    return $ach_charges[0]['option_value'];
}

function getStateOfCounty($id)
{ 
    $adminModel = new Admin_Model();
	$states = $adminModel->get_states_counties($id);
	return $states[0]['state'];
}

function getCountForAlert($type)
{ 
    $adminModel = new Admin_Model();
	$count = $adminModel->get_count_for_alert($type);
	return $count[0]['total'];
}

function updateViewedModuleByAdmin($type,$id)
{ 
    $adminModel = new Admin_Model();
	$status = $adminModel->update_is_viewed_status($type,$id);
	return $status;
}

function headerSortingAdmin()
{ 	
	$id = session()->get('logged_in')['userid'];
    $adminModel = new Admin_Model();
	$sorting = $adminModel->select_admin_menu_sorting($id);
	return json_decode($sorting[0]['sorting_val']);
}

function isStockCheck($cat_name)
{ 	
    $commonModel = new Common_Model();
	$selectProductData['fields'] ='is_stock_check';
	$selectProductData['table'] ='catalogues';
	$selectProductData['where'] = array('name' => $cat_name);
	$selectProductData['format'] = 'row';
	$addedProductData = $commonModel->SelectData($selectProductData);
	return $addedProductData['is_stock_check'];  
	//return $addedProductData;  
}

function getPaytracePassword($key)
{ 	
    $commonModel = new Common_Model();
	$selectConfigData['fields'] ='option_value';
	$selectConfigData['table'] ='site_config';
	$selectConfigData['where'] = array('option_key' => $key);
	$selectConfigData['format'] = 'row';
	$selectedConfigData = $commonModel->SelectData($selectConfigData);
	return $selectedConfigData['option_value'];    
}

function in_array_r($id, $array) {
    foreach ($array as $key => $val) {
       if ($val['value'] == $id) {
           return $key;
       }
    }
   return null;

    return false;
}

function getCatalogueName($id, $sku){
    $adminModel = new Admin_Model();
	$catalogDetails = $adminModel->get_catalogue_name_by_id($id);
	if(empty($catalogDetails) && $catalogDetails == ""){
	  $catalogDetails = $adminModel->get_catalogue_name_by_sku($sku);
	}	
	return $catalogDetails[0];
}

function commonQueryForgetData($table,$field,$where)
{ 
	$commonModel = new Common_Model();
	$selectData['fields'] =$field;
	$selectData['table'] =$table;
	if(!empty($where)){	
	$selectData['where'] =$where;
	}
	$selectData['format'] = "row";
	$allData = $commonModel->SelectData($selectData);
	return $allData[$field]; 
}

function getUserCompanyName($id)
{
	if(empty($id)){
		return false;
	}	
	$commonModel = new Common_Model();
	$selectData1['fields'] ='business_name';
	$selectData1['table'] ='user_register';
	$selectData1['where'] =array('id'=>$id);
	$selectData1['format'] = "row";
	$CompanyName = $commonModel->SelectData($selectData1);
	return $CompanyName['business_name']; 
}

function pr($val)
{
    echo "<pre>";
    print_r($val);
    die;
}

function search($products, $value)
{
  /*  echo "<pre>";
    print_r($products);
    echo "<br>";
    print_r($field);
    echo "<br>";
    print_r($value);
    echo "<br>";*/
   foreach($products as $key => $product)
   {
      if ( $key === $value )
         return $product;
   }
   return false;
}
function get_meta_info($type = NULL)
{
    if(empty($type)){
        return FALSE;
    }
    $commonModel = new Common_Model();
    $meta['fields'] = 'meta_title, meta_keywords, meta_description';
    $meta['format'] = 'row';
    if($type == 'about-us'){
        $meta['table'] = 'about_us_settings';
        $metaData = $commonModel->SelectData($meta);
    }else if($type == 'contact-us'){
        $meta['table'] = 'meta_info';
        $meta['where'] = array('type' => 'contact_us');
        $metaData = $commonModel->SelectData($meta);
    }else if($type == 'door-catalogs'){
        $meta['table'] = 'meta_info';
        $meta['where'] = array('type' => 'door_catalog');
        $metaData = $commonModel->SelectData($meta);
    }else if($type == 'homepage'){
        $meta['table'] = 'meta_info';
        $meta['where'] = array('type' => 'homepage');
        $metaData = $commonModel->SelectData($meta);
    }else{
      /*  $check_slug_exists = $commonModel->SelectData(array('table' => 'blog_posts', 'format' => 'row', 'where' => array('slug' => $type)));
        if($check_slug_exists){
            $metaData = $check_slug_exists;
        }else{
            $metaData=array();
        }*/
        
        $metaData = FALSE;
    }
    return $metaData;
}
function getFirstEmail($emails)
{
	$emails = explode(',',$emails);
	$email = $emails[0];
	return $email;
}