<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Profile extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    redirect('profile/edit_profile');
	}
	
	function edit_profile() {
	    $data          = $this->app_data();
	    $data['js']    = 'templates/js/applications/profile/edit_profile.js';
	    view(':profile/edit_profile',$data,true);
	}
	
	function save_edit_profile() {
	    $data  = input();
	    $id    = $this->session->userdata('id');
	    $save  = update_data($this->tbl_user,$data,'id',$id);
	    if($save) {
	        $check = get_data($this->tbl_pegawai,array('where_array'=>array('nip'=>$data['nip'])))->row();
	        if(isset($check->id))
	            update_data($this->tbl_pegawai,$data,'nip',$data['nip']);
	        $this->returnJson(array('status'=>'ok','message'=>lang('msg_successfully_edited_profile')));
	    } else
	        $this->returnJson(array('status'=>'error','message'=>lang('msg_failed_to_profile')));
	}
	
	function change_password() {
	    $data          = $this->app_data();
	    $data['js']    = 'templates/js/applications/profile/change_password.js';
	    view(':profile/change_password',$data,true);
	}
	
	function save_change_password() {
	    $old_password  = md5(post('old_password'));
	    $password      = md5(post('password'));
        $id            = $this->session->userdata('id');
	    $check         = get_data($this->tbl_user,array('where_array'=>array('id'=>$id,'password'=>$old_password)))->row();
	    if(isset($check->id)) {
	        $save  = update_data($this->tbl_user,array('password'=>$password),'id',$id);
	        if($save)
	            $this->returnJson(array('status'=>'ok','message'=>lang('msg_successfully_changed_password')));
	        else
	            $this->returnJson(array('status'=>'error','message'=>lang('msg_failed_to_change_password')));
	    } else
	        $this->returnJson(array('status'=>'error','message'=>lang('msg_invalid_old_password')));
	}
}