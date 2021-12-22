<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cronvmr extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	

	function index(){		
//	    switch_database('apl');
//	    $file_sales    = get_data('Sales')->result_array();	     
//	    echo count($file_sales);
//	    switch_database();
	}
	
	function sim() {
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 0);

		$user_id   = '06041977';
		$dsync	= $date = date('Y-m-d H:i:s');

		
		$kosong ='';
		
		if(get('nip'))  {
			$ve_user      = get('nip');
			$arr   = array(
					'select'   => 'distinct a.ve_user,ve_jns,ve_simdate,ve_email,ve_emailatasan',			
			);
			$arr['where_array']['a.ve_user ']  = $ve_user;
		//	$arr['where_array']['a.status']  = 1;
			
		}
		else {
			$ve_user = '';
			$arr   = array(
					'select '   => 'distinct a.ve_user,ve_jns,ve_simdate,ve_email,ve_emailatasan',
			);
			$arr['where_array']['a.ve_user !=']  = $kosong;
		//	$arr['where_array']['a.status']  = 1;
		}

		$tabel             = $this->tbl_m_vehicle;
		
		$data  = get_data($tabel.' a',$arr)->result();
	

	//		debug($data);
	//		die;
	
		$last_sim = '0000-00-00';
		$cUsr = '';
		$cJns = '';
			
		foreach($data as $t) {
			// update Notiffication Email SIM
			$cUsr = $t->ve_user;
			$cJns = $t->ve_jns;
			
			$tglsim = get_data($this->tbl_m_vehicle,array('where_array'=>array(
					've_user'      => $cUsr,
					've_simdate !=' => '0000-00-00',
					've_simdate <>' => NULL,
					've_jns' => $cJns),
					'sort'     => 'DESC',
					'sort_by'  => 've_year',
					'limit' => 1
			))->row();
			
//			debug($tglsim);
//			die ;
			$last_sim = $tglsim->ve_simdate;
//			debug($last_sim);
//			die ;
			
			$check = get_data($this->tbl_m_vehicle,array('where_array'=>array(
					've_user'     => $cUsr,
					've_simdate !=' => '0000-00-00',
					've_simdate !=' => NULL,
					've_jns' => $cJns),
					'sort'     => 'DESC',
					'sort_by'  => 've_year',
					'limit' => 1
					))->row();
			
			if(isset($check->ve_user)) {
		//		debug($last_sim);
		//		die ;
					update_data($this->tbl_m_vehicle,array('ve_simdate'  => $last_sim, 'syncronize_sim' => $dsync),array(
						've_user'     => $cUsr,
						've_simdate' => '0000-00-00',
						've_jns'    => $cJns		
				));
					
					update_data($this->tbl_m_vehicle,array('ve_simdate'  => $last_sim, 'syncronize_sim' => $dsync),array(
							've_user'     => $cUsr,
							've_simdate' => null,
							've_jns'    => $cJns
					));
				
			}
			
			$kosong ='';
			
			$dtemail = get_data($this->tbl_m_vehicle,array('where_array'=>array(
					've_user'      => $cUsr,
					've_email !=' => $kosong,
					've_email !=' => NULL),
					'sort'     => 'DESC',
					'sort_by'  => 've_year',
					'limit' => 1
			))->row();
			
//			debug($dtemail);
//			die;
			$last_email = $dtemail->ve_email;
			$last_emailatasan = $dtemail->ve_emailatasan;
			
			$check2 = get_data($this->tbl_m_vehicle,array('where_array'=>array(
					've_user'      => $cUsr,
					've_email !=' => $kosong,
					've_email !=' => NULL),
					'sort'     => 'DESC',
					'sort_by'  => 've_year',
					'limit' => 1
			))->row();
			
			if(isset($check2->ve_email)) {
				update_data($this->tbl_m_vehicle,array('ve_email' => $last_email, 've_emailatasan' => $last_emailatasan, 'syncronize_email' => $dsync),array(
						've_user'     => $cUsr
				));
				
			}
			
			
		//	debug($last_sim);
		//	die;			
		}
		 
	}
	
	
}