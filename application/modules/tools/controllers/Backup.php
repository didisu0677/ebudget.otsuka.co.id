<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Backup extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    view(':tools/backup/content',$data,$data['access']['view']);
	}
		
	function download_db() {
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    
	    $this->load->dbutil();
	    $prefs = array(
	        'format'      => 'zip',
	        'filename'    => 'otsuka_budget.sql'
	    );
	    $backup = $this->dbutil->backup($prefs);
	    
	    $db_name = 'DB_BUDGET_'. date("Y_m_d_H_i_s") .'.zip';
	    $save = 'userdata/backup/'.$db_name;
	    
	    $this->load->helper('file');
	    write_file($save, $backup);
	     
	    $this->load->helper('download');
	    force_download($db_name, $backup);
	}
	
}