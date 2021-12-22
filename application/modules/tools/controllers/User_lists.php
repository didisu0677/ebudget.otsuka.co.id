<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_lists extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = 'templates/js/applications/tools/user_lists.js';
	    $data['datatable']         = 'tools/user_lists/data';
	    $data['user_groups']       = get_data($this->tbl_user_group,array('where_array'=>array('status'=>1)))->result();
	    $data['multiple_delete']   = true;
	    
	    view(':tools/user_lists/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access    = $this->get_access();
	    $this->datatables->select('a.id,a.nama,a.username,b.nama AS group,(CASE WHEN(a.status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_user.' a')
	    ->join($this->tbl_user_group.' b','a.id_group=b.id','LEFT');
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'a.id','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){
	    $id             = post('id');
	    $data           = get_data( $this->tbl_user ,array('where_array'=>array('id'=>$id)))->row();
	    $this->returnJson($data);
	}
	
    function save(){
        $access             = $this->get_access();
        $id                 = post('id');
        $data['username']   = post('username');
        $data['nama']       = post('nama');
        $data['id_group']   = post('id_group');
        if(post('password')) $data['password'] = md5(post('password'));
        $data['status']     = post('status');
        
        if($data['username'] && $data['nama']){
            $check = get_data( $this->tbl_user ,array('where_array'=>array('username'=>$data['username'])))->row();
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                if($check && $check->id != $id){
                    $this->returnJson(array('message'=>lang('msg_invalid_username'),'status'=>'error'));
                    die;
                }
                $save                   = update_data( $this->tbl_user ,$data,'id',$id);
                if($save) $save = $id;
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }                
                if($check){
                    $this->returnJson(array('message'=>lang('msg_invalid_username'),'status'=>'error'));
                    die;
                }
                $save                   = insert_data( $this->tbl_user ,$data);                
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
        if($access['delete'] && $id != 1){
            $id_u   = explode(',',$id);
            if(count($id_u) == 1){
                $get_data = get_data( $this->tbl_user ,array('where_array'=>array('id'=>$id)))->row();
                if(isset($get_data->id) && $this->session->userdata('id') != $get_data->id){
                    $delete_user     = delete_data( $this->tbl_user ,'id',$get_data->id);
        			$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($id_u as $i){
                    $get_data = get_data( $this->tbl_user ,array('where_array'=>array('id'=>$i)))->row();
                    if(isset($get_data->id) && $this->session->userdata('id') != $get_data->id){
                        $delete_user     = delete_data( $this->tbl_user ,'id',$get_data->id);
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}