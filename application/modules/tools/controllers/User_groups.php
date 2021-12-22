<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_groups extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = 'templates/js/applications/tools/user_groups.js';
	    $data['datatable']         = 'tools/user_groups/data';
	    $data['multiple_delete']   = true;
	    $data['menu_l1']           = get_data($this->tbl_menu,array('where_array'=>array('status'=>1,'parent_id'=>0),'sort_by'=>'urutan'))->result();
	    foreach($data['menu_l1'] as $m1) {
	        $data['menu_l2'][$m1->id] = get_data($this->tbl_menu,array('where_array'=>array('status'=>1,'parent_id'=>$m1->id),'sort_by'=>'urutan'))->result();
	        foreach($data['menu_l2'][$m1->id] as $m2)
	            $data['menu_l3'][$m2->id] = get_data($this->tbl_menu,array('where_array'=>array('status'=>1,'parent_id'=>$m2->id),'sort_by'=>'urutan'))->result();
	    }
	    view(':tools/user_groups/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access    = $this->get_access();
	    
	    $this->datatables->select('id,nama,keterangan,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_user_group);
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){
	    $id             = post('id');
	    $data           = get_data( $this->tbl_user_group ,array('where_array'=>array('id'=>$id)))->row();
	    $data->akses    = get_data( $this->tbl_user_akses ,array('where_array'=>array('id_level'=>$id)))->result();
	    $this->returnJson($data);
	}
	
	function save() {
	    $access         = $this->get_access();
        $id             = post('id');
        $nama           = post('nama');
        $keterangan     = post('keterangan');
        $id_menu        = post('id_menu');
        $id_user_akses  = post('id_user_akses');
        $status         = post('status');
        $view           = post('view');
        $input          = post('input');
        $edit           = post('edit');
        $delete         = post('delete');
    
        $data = array(
                'nama'          => $nama,
                'status'        => $status,
                'keterangan'    => $keterangan
        );
    
        if($nama){
            if($id) {
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                update_data($this->tbl_user_group,$data,'id',$id);
            } else {
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                $id = insert_data( $this->tbl_user_group ,$data);
            }
    
            if($id){
                foreach($id_menu as $im){
                    $act_view   = 0;
                    $act_input  = 0;
                    $act_edit   = 0;
                    $act_delete = 0;
                    if(isset($view[$im])) $act_view = $view[$im];
                    if(isset($input[$im])) $act_input = $input[$im];
                    if(isset($edit[$im])) $act_edit = $edit[$im];
                    if(isset($delete[$im])) $act_delete = $delete[$im];
                    $data2 = array(
                            'id_level'  => $id,
                            'id_menu'   => $im,
                            'act_view'  => $act_view,
                            'act_input' => $act_input,
                            'act_edit'  => $act_edit,
                            'act_delete'=> $act_delete
                    );
                    $check  = get_data( $this->tbl_user_akses , array('where_array'=>array('id_level'=>$id,'id_menu'=>$im)))->row();
                    if(isset($check->id))
                        update_data($this->tbl_user_akses,$data2,'id',$check->id);
                    else
                        insert_data($this->tbl_user_akses,$data2);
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
        if($access['delete'] && $id != 1){
            $id_e   = explode(',',$id);
            if(count( $id_e ) == 1){
                $get_user_group = get_data( $this->tbl_user_group ,array('where_array'=>array('id'=>$id)));
                if($get_user_group->num_rows() > 0){
                    $user_group         = $get_user_group->row();
                    $delete_user_group  = delete_data($this->tbl_user_group,'id',$user_group->id);
                    $delete_user_akses  = delete_data($this->tbl_user_akses,'id_level',$user_group->id);
                    $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
                    $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($id_e as $i){
                    $delete_user_group  = delete_data($this->tbl_user_group,'id',$i);
                    $delete_user_akses  = delete_data($this->tbl_user_akses,'id_level',$i);
                }
                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
            $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}