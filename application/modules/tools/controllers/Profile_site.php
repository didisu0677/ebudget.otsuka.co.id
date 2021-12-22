<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Profile_site extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    $data['js']    = array(
	            'templates/js/fileupload.min.js',
	            'templates/js/applications/tools/profile_site.js'
	    );
	    view(':tools/profile_site/content',$data,$data['access']['view']);
	}
		
	function save() {
        $access         = $this->get_access();
        $icon           = post('icon');
        $icon_old       = post('old_icon');
        $icon2          = post('icon2');
        $icon_old2      = post('old_icon2');
        
        $data           = input();
        if($data['tahun_mulai'] > date('Y')) $data['tahun_mulai'] = date('Y');
        unset($data['icon2']);
        unset($data['old_icon2']);
        
        if(!$access['edit']) {
            $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
            exit;
        }
        if( $data['judul'] ){
            if( $icon ){
                $ico = basename($icon);
                if(!is_dir(FCPATH . "userdata/site-profile/"))
				    mkdir(FCPATH . "userdata/site-profile/");
                $dest = "userdata/site-profile/".$ico;
                if(!@copy($icon,$dest))
		 		   $ico = $icon_old;
                else{
                    $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('temp_folder'));
                    if($icon_old != 'otsuka.png')
                        @unlink('userdata/site-profile/'.$icon_old);
                }
            }else 
                $ico = $icon_old;
                
            if( $icon2 ){
                $ico2 = basename($icon2);
                if(!is_dir(FCPATH . "userdata/site-profile/"))
				    mkdir(FCPATH . "userdata/site-profile/");
                $dest = "userdata/site-profile/".$ico2;
                if(!@copy($icon2,$dest))
		 		   $ico2 = $icon_old2;
                else{
                    $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('temp_folder2'));
                    if($icon_old2 != 'favicon.png')
                        @unlink('userdata/profile_site/'.$icon_old2);
                }
            }else 
                $ico2 = $icon_old2;

            $data['logo']       = $ico;
            $data['fav_icon']   = $ico2;

            $save = update_data( $this->tbl_profile_site , $data , 'id' , 1 );
            if($save)
                $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            else
                $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
	}
}