<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Errors extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	
    public function error_404(){
        $data   = $this->app_data();
        view('errors/404',$data);
     }
    
}