<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class account extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = 'templates/js/applications/master_data/account.js';
	    $data['datatable']         = 'master_data/account/data';
	    $data['multiple_delete']   = true;
	    
	    $data['divisi']           = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1),'sort_by'=>'keterangan'))->result();
	    
	    view(':master_data/account/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access    = $this->get_access();
	    $this->datatables->select('id,acctmfg1,acctmfg2,post_div,acctname,postcode,postdesc,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_account) ;
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
	    echo $this->datatables->generate();
	}
	
	
	function get_data(){
	    $id                = post('id');
	    $data              = get_data( $this->tbl_account ,array('where_array'=>array('id'=>$id)))->row();
	    $data->akses       = get_data( $this->tbl_account_incharge ,array('where_array'=>array('id_gl_account'=>$id)))->result();
	    $this->returnJson($data);
	    
	}
	
    function save(){
        $access             = $this->get_access();
        $id                 = post('id');
        $id_divisi          = post('id_divisi');
        $edit               = post('edit');
        $id_user_akses  = post('id_user_akses');
        $view           = post('view');
        $input          = post('input');
        $edit           = post('edit');
        $delete         = post('delete');
           
        $data               = input();
        
        if($data['acctmfg1'] && $data['acctname']){
            $check = get_data( $this->tbl_account ,array('where_array'=>array('id'=>$id)))->row();
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                $save                   = update_data( $this->tbl_account ,$data,'id',$id);
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }                
                if($check){
                    $this->returnJson(array('message'=>lang('msg_code_has_been_used'),'status'=>'error'));
                    die;
                }
                $save   = insert_data( $this->tbl_account ,$data);
            }
            
            if($save){         
                foreach($id_divisi as $im){
                    $access_ctrl   = 0;
                    if(isset($edit[$im])) $access_ctrl = $edit[$im];
                    
                    $data2 = array(
                        'id_cost_center'  => $im,
                        'id_gl_account'   => $id,
                        'access_ctrl'  => $access_ctrl,
                    );
                    $check  = get_data( $this->tbl_account_incharge , array('where_array'=>array('id_gl_account'=>$id,'id_cost_center'=>$im)))->row();
                    if(isset($check->id))
                        update_data($this->tbl_account_incharge,$data2,'id',$check->id);
                        else
                            insert_data($this->tbl_account_incharge,$data2);
                }
                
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
                $get_data = get_data( $this->tbl_account ,array('where_array'=>array('id'=>$id)))->row();
                if(isset($get_data->id)){
                    $delete = delete_data( $this->tbl_account ,'id',$get_data->id);
        			$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($id_u as $i){
                    $get_data = get_data( $this->tbl_account ,array('where_array'=>array('id'=>$i)))->row();
                    if(isset($get_data->id)){
                        $delete     = delete_data( $this->tbl_account ,'id',$get_data->id);
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}