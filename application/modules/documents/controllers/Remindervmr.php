<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Remindervmr extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	    		'templates/js/applications/documents/remindvmr.js',
	    		'templates/js/bootstrap-datepicker.min.js'
	    );
	    $data['css']                = array(
	    		'templates/css/bootstrap-datepicker.min.css'
	    );

//	    $data['js']                = 'templates/js/applications/documents/remindvmr.js';
	    $data['jnsvehicle']        = get_data($this->tbl_m_jnsvehicle,array('where_array'=>array('status'=>1)))->result();
	    $data['datatable']         = 'documents/remindervmr/data';
	    $data['multiple_delete']   = true;
	    $data['parent']            = get_data($this->tbl_m_vehicle,array('where_array'=>array('status'=>1)))->result();
	    
	    view(':documents/remindvmr/content',$data,$data['access']['view']);
	}
	
	
	function data($ve_jns="") {
		$kosong = "";
		$access    = $this->get_access();
	    $this->datatables->select('id AS k,ve_user,upper(ve_nmuser),ve_key_string,(CASE WHEN(ve_jns = 1) THEN "MOBIL" ELSE "MOTOR" END) AS ve_jns,ve_desc,ve_year,DATE_FORMAT(ve_simdate,"%d-%m-%Y") as ve_simdate,DATE_FORMAT(ve_ownershipdate,"%d-%m-%Y") as ve_ownershipdate,ve_email,ve_emailatasan,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_m_vehicle)
	    ->where('ve_sold_date',$kosong);
	   // ->where('status',1);
	  
	    if($ve_jns) $this->datatables->where('ve_jns',$ve_jns);
	    
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'k','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){
	    $kode      = post('id');
	    $data      = get_data($this->tbl_m_vehicle ,array('where_array'=>array('id'=>$kode)))->row();
	    
	    if($data->ve_simdate == '0000-00-00')
	    	$data->ve_simdate    = "";
	    	else
	    		$data->ve_simdate    = date('d-m-Y',strtotime($data->ve_simdate));
	    	
    		if($data->ve_ownershipdate == '0000-00-00')
    			$data->ve_ownershipdate    = "";
    			else
    				$data->ve_ownershipdate    = date('d-m-Y',strtotime($data->ve_ownershipdate));
	    
	    $employee = 'xx,ccc,';
	    
	    $this->returnJson($data);
	}
	
	
    function save(){
        $access             = $this->get_access();
        $id                 = post('id');
        $data               = input();
        
     //   $data['ve_emailatasan'] = implode(',',post('ve_emailatasan'));
     
        if($data['ve_simdate'])
        	$data['ve_simdate']   = date('Y-m-d',strtotime($data['ve_simdate']));
        	else
        		$data['ve_simdate']   = '0000-00-00';
        	
    	if($data['ve_ownershipdate'])
        	$data['ve_ownershipdate']   = date('Y-m-d',strtotime($data['ve_ownershipdate']));
        	else
        		$data['ve_ownershipdate']   = '0000-00-00';
        
        
        if($data['ve_key_string'] && $data['ve_desc']){
            $check = get_data( $this->tbl_m_vehicle ,array('where_array'=>array('ve_key_string'=>$data['ve_key_string'])))->row();
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                $save                   = update_data( $this->tbl_m_vehicle ,$data,'ve_key_string',$data['ve_key_string']);
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }                
                if($check){
                    $this->returnJson(array('message'=>lang('msg_code_has_been_used'),'status'=>'error'));
                    die;
                }
                $save                   = insert_data( $this->tbl_m_vehicle ,$data);                
            }
            if($save){
               $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            }else
                $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
    }
    
    function delete(){
        $kode       = post('id');
        $access     = $this->get_access();
        if($access['delete']){
            $kode_u   = explode(',',$kode);
            if(count($kode_u) == 1){
                $get_data = get_data( $this->tbl_m_vehicle ,array('where_array'=>array('id'=>$kode)))->row();
                if(isset($get_data->id)){
                    $delete = delete_data( $this->tbl_m_vehicle ,'id',$get_data->id);
        			$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($kode_u as $i){
                    $get_data = get_data( $this->tbl_m_vehicle ,array('where_array'=>array('id'=>$i)))->row();
                    if(isset($get_data->id)){
                        $delete     = delete_data( $this->tbl_m_vehicle ,'id',$get_data->id);
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}