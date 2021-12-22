<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tools extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	public function index(){
	    $this->redirect_submenu();
	}
	
}