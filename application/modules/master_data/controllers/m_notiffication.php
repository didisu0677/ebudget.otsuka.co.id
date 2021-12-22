<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_Notiffication extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}

	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/master_data/m_notiffication.js'
	    );
	    $data['datatable']         = 'master_data/m_notiffication/data';
	    $data['multiple_delete']   = true;
	    
	    view(':master_data/m_notiffication/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access    = $this->get_access();
	    $this->datatables->select('id,kd_notiffication,nm_notiffication,schedulnotiff,opt_schedule,subject_mail,message_mail,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_m_notiffication);
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){	
	    $kode      = post('id');
		$data      = get_data($this->tbl_m_notiffication ,array('where_array'=>array('id'=>$kode)))->row_array();

		$this->returnJson($data);	
	}
	
    function save(){
        $access             = $this->get_access();
        $id                 = post('id');
        $data               = input();
        
        
        if($data['kd_notiffication'] && $data['nm_notiffication']){
            $check = get_data( $this->tbl_m_notiffication ,array('where_array'=>array('kd_notiffication'=>$data['kd_notiffication'])))->row();
         //  debug($check);
       //    die;
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                $save = update_data( $this->tbl_m_notiffication ,$data,'kd_notiffication',$data['kd_notiffication']);
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }                
                if($check){
                    $this->returnJson(array('message'=>lang('msg_code_has_been_used'),'status'=>'error'));
                    die;
                }
                $save                   = insert_data( $this->tbl_m_notiffication ,$data); 
            }
            if($save){
            	$this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            }else
            	$this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
    }
    
    function delete(){
        $id       = post('id');
        $access     = $this->get_access();
        if($access['delete']){
            $kode_u   = explode(',',$id);
            if(count($kode_u) == 1){
                $get_data = get_data( $this->tbl_m_notiffication ,array('where_array'=>array('id'=>$id)))->row();
                if(isset($get_data->id)){
                    $delete = delete_data( $this->tbl_m_notiffication ,'id',$get_data->id);
        			$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($kode_u as $i){
                    $get_data = get_data( $this->tbl_m_notiffication ,array('where_array'=>array('id'=>$i)))->row();
                    if(isset($get_data->id)){
                        $delete     = delete_data( $this->tbl_m_notiffication ,'id',$get_data->id);
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}