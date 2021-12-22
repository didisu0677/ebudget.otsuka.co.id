<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
	
	function index() {
	    $data              = $this->app_data();
	    $data['group']     = get_data($this->tbl_user_group,array('where_array'=>array('id'=>$data['user_id_group'])))->row();
	    $user              = get_data($this->tbl_user,array('where_array'=>array('id'=>$data['user_id'])))->row();
	    $data['password']  = $user->password;
	    if(count($data['kode_divisi']) > 0) {
            $divisi             = get_data($this->tbl_divisi,array('where_in'=>array('noaccount'=>$data['kode_divisi'])))->result();
            if(count($divisi) > 0) {
                $d      = array();
                $pic    = array();
                $tag    = array();
                foreach($divisi as $div) {
                   $d[]     = $div->divisi;
                   $pic[]   = $div->picture;
                   $tag[]   = $div->tagline;
                }
                $data['divisi']     = implode(', ', $d);
                $data['picture']    = $pic[rand(0,(count($pic)-1))];
                $data['tagline']    = $tag[rand(0,(count($tag)-1))];
            } else {
                $data['divisi']     = '-';
                $data['picture']    = "";
                $data['tagline']    = "";
            }
	    } else {
            $data['divisi']     = lang('lbl_all');
            $data['picture']    = "";
            $data['tagline']    = "";
	    }
	    if(count($data['kode_team']) > 0) {
	        $team             = get_data($this->tbl_divisi,array('where_in'=>array('noaccount'=>$data['kode_team'])))->result();
	        if(count($team) > 0) {
	            $t  = array();
    	        foreach($team as $tim) {
    	            $t[]    = $tim->noaccount;
    	        }
    	        $data['team']     = implode(', ', $t);
	        } else {
	            $data['team']  = '-';
	        }
	    } else {
	        $data['team']     = lang('lbl_all');
	    }
	    view('home/content',$data);
	}
	
    function redirect_(){
        $this->cek_login();
        $this->redirect_menu();
	}
	
	function change_language() {
	    $language  = post('language');
	    if($language) {
	        $cookie1 = array(
	                'name'   => 'language',
	                'value'  => $language,
	                'expire' => '86500'
	        );
	        set_cookie( $cookie1 );
	    }
	}
		
}