<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Logout extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	
    public function index(){
        $this->session->unset_userdata('id');
        $this->session->unset_userdata('lock');
        delete_cookie('id');
		redirect('login');
    }
}