<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class detail_account extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['css']               = array(
	        'templates/css/select2.min.css'
	    );
	    $data['js']                = array(
	        'templates/js/select2.min.js',
	        'templates/js/applications/master_data/detail_account.js'
	    );
	    
	    $data['multiple_delete']   = true;
	    
	    
    	    
	    if(count($data['id_branch']) == 0) {
	        $data['branch']= get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
	    }
	    else {
	        $data['branch']          = get_data($this->tbl_m_branch,array('field_in'=>'id','array_in'=>$data['id_branch'],'where_array'=>array('status'=>1)))->result();
	    }
	    
	    if(count($data['kode_team']) == 0) {
	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    }
	    else {
	        $data['divisi']          = get_data($this->tbl_divisi,array('field_in'=>'noaccount','array_in'=>$data['kode_team'],'where_array'=>array('status'=>1)))->result();   
	    }
	    
	    $data['arr_account']          = get_data($this->tbl_account,array('where_array'=>array('status'=>1)))->result();
	    
	    
	    $data['datatable']         = 'master_data/detail_account/data';
	    
	    
	    view(':master_data/detail_account/content',$data,$data['access']['view']);
	}
	
	function data($kode_branch="",$kode_divisi="",$acctmfg1="") {
	        
	    $access    = $this->get_access();
	    $dt        = $this->session->userdata('dt');
    	    
	    $this->datatables->select('id,gl_account,entity,cost_center,item_name,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_detail_account) ;
	    
	    if($kode_branch) {
	        $this->datatables->where('entity',$kode_branch);
	    }
	    
	    if($kode_divisi) {
	        $this->datatables->where('cost_center',$kode_divisi);
	    }
	    
	    if($acctmfg1){
	        $this->datatables->where('gl_account',$acctmfg1);
	    }
	    
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
	    echo $this->datatables->generate();
    	    
	}
    
	function get_data(){
	    $id                = post('id');
	    $data              = get_data( $this->tbl_detail_account ,array('where_array'=>array('id'=>$id)))->row_array();
	    $this->returnJson($data);  
	}
	
	function save(){
	    $access             = $this->get_access();
	    $id                 = post('id');
	    $data               = input();
	  
	//    debug($data);die;
	    
	    if($data['gl_account'] && $data['item_name']){
	        $check = get_data( $this->tbl_detail_account,array('where_array'=>array('id'=>$id)))->row();
	        if($id){
	            if(!$access['edit']) {
	                $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
	                exit;
	            }
	            $save                   = update_data( $this->tbl_detail_account ,$data,'id',$id);
	        }else{
	            if(!$access['input']) {
	                $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
	                exit;
	            }
	            if($check){
	                $this->returnJson(array('message'=>lang('msg_code_has_been_used'),'status'=>'error'));
	                die;
	            }
	            $save   = insert_data( $this->tbl_detail_account ,$data);
	        }
	        if($save){
	            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
	        }else
	            $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
	    }else
	        $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
	}
	
	function delete(){
	    $id         = post('id');
	    $access     = $this->get_access();
	    if($access['delete']){
	        $id_u   = explode(',',$id);
	        if(count($id_u) == 1){
	            $get_data = get_data( $this->tbl_detail_account ,array('where_array'=>array('id'=>$id)))->row();
	            if(isset($get_data->id)){
	                $delete = delete_data( $this->tbl_detail_account,'id',$get_data->id);
	                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	            }else
	                $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
	        }else{
	            foreach($id_u as $i){
	                $get_data = get_data( $this->tbl_detail_account ,array('where_array'=>array('id'=>$i)))->row();
	                if(isset($get_data->id)){
	                    $delete     = delete_data( $this->tbl_detail_account ,'id',$get_data->id);
	                }
	            }
	            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}
    
}