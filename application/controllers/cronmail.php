<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cronmail extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	

	function index(){		
//	    switch_database('apl');
//	    $file_sales    = get_data('Sales')->result_array();	     
//	    echo count($file_sales);
//	    switch_database();
	}
	
	function vmr() {
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    
	    $tabel             = $this->tbl_m_vehicle;
	    
	    $user_id   = '260992';

	    $dkosong = '';
	    $d=strtotime("now");
	    $newDate = date("Y-m-d", $d);
		
	    $check_mailsim = '';
	    $subject = '';
	    $message = '';
		$opt = '';
		$zz = '';
		$interval = '';
	    $check_mailsim = get_data($this->tbl_m_notiffication,array('where_array'=>array('kd_notiffication'=>'01')))->row();
	    if(!empty($check_mailsim)) {
	    	$subject = $check_mailsim->subject_mail;
	    	$message = $check_mailsim->message_mail;
	    	$opt = $check_mailsim->schedulnotiff;
	    	$zz = $check_mailsim->opt_schedule;
	    	
	    	$interval = "DATE_ADD(a.ve_simdate, INTERVAL  $opt  $zz) <= "  ;
	    }
	    $arr   = array(
	    		'select'   => 'a.ve_key_string,a.ve_jns,a.ve_desc,a.ve_license,a.ve_year,a.ve_user,a.ve_nmuser,a.ve_simdate,a.ve_ownershipdate,
    	            a.ve_email,a.ve_emailatasan,a.last_notiffication',
    	            
//	    		'where_array'  => array(
//	    				'DATE_ADD(ve_simdate,INTERVAL 1 MONTH) >='    => $newDate,
//	    		),		
	    );
	
	    $arr['where_array'][$interval]        = $newDate ;
	    $arr['where_array']['a.ve_sold_date'] = $dkosong;
	    $arr['where_array']['a.status']       = 1;
	   // $arr['where_array'][$interval]        = $newDate ;
	     
	     $data  = get_data($tabel.' a',$arr)->result();
	     
	     
	//	debug($data);
	//	die;
		
     
	     
	    $kosong = '';
	    
	    delete_data($this->tbl_emailsim,'ve_key_string !=',$kosong);
	    foreach($data as $t) {
	        // update Notiffication Email SIM
	        
	        $save_sim = insert_data($this->tbl_emailsim,array(
	                've_key_string'             => $t->ve_key_string,
	                've_user'           => $t->ve_user,
	                've_nmuser' => $t->ve_nmuser,
	        		've_simdate' => $t->ve_simdate,
	        		've_email'  => $t->ve_email,
	                've_ccemail'      => $t->ve_emailatasan,
	        		've_subjectmail'      => $subject,
	        		've_mailmessage'      => $message
	            ));
	    }
	    

	    
	    $check_mailspk2rd = '';
	    $subject2 = '';
	    $message2 = '';
	    $check_mailspk2rd = get_data($this->tbl_m_notiffication,array('where_array'=>array('kd_notiffication'=>'02')))->row();

	    if(!empty($check_mailspk2rd)) {
	    	$subject2 = $check_mailspk2rd->subject_mail;
	    	$message2 = $check_mailspk2rd->message_mail;
	    	$opt = $check_mailsim->schedulnotiff;
	    	$zz = $check_mailsim->opt_schedule;
	    	
	    	$interval = "DATE_ADD(a.ve_ownershipdate, INTERVAL  $opt  $zz) <= "  ;
	    }
	    
	    
	    $data2 = '';
	    $arr = '';
	    $arr   = array(
	    		'select'   => 'a.ve_key_string,a.ve_jns,a.ve_desc,a.ve_license,a.ve_year,a.ve_user,a.ve_nmuser,a.ve_simdate,a.ve_ownershipdate,
    	            a.ve_email,a.ve_emailatasan,a.last_notiffication',
	    		 
//	    		'where_array'  => array(
//	    				'DATE_ADD(ve_ownershipdate,INTERVAL 1 MONTH) >='    => $newDate,
//	    		),
	    );

	    $arr['where_array'][$interval]        = $newDate ;
	    $arr['where_array']['a.ve_sold_date'] = $dkosong;
	    $arr['where_array']['a.status'] = 1;
	    // $arr['where_array'][$interval]        = $newDate ;
	    	  
	    
	    $arr['where_array']['a.ve_sold_date'] = $dkosong;
	    $data2  = get_data($tabel.' a',$arr)->result();

	//    	debug($data2);
	//    	die;
	    	  
	    
	    $kosong = '';
	    delete_data($this->tbl_emailspk2rd,'ve_key_string !=',$kosong);
	    foreach($data2 as $x) {
	        // update Notiffication Email SPK2Rd
	        
	    	$save_spk2rd = insert_data($this->tbl_emailspk2rd,array(
	    			've_key_string'             => $x->ve_key_string,
	    			've_user'           => $x->ve_user,
	    			've_nmuser' => $x->ve_nmuser,
	    			've_ownershipdate' => $x->ve_ownershipdate,
	    			've_email'  => $x->ve_email,
	    			've_ccemail'      => $x->ve_emailatasan,
	    			've_subjectmail'      => $subject2,
	    			've_mailmessage'      => $message2
	    	));
	    }    	
	    
	    // Mail config
	    $ci = get_instance();
	    $ci->load->library('email');
	    $config['protocol'] = "smtp";
	    $config['smtp_host'] = "202.158.47.146";
	    $config['smtp_port'] = "587";
	    $config['smtp_user'] = "dsuherdi@ho.otsuka.co.id";
	    $config['smtp_pass'] = "d1d10001";
	    $config['charset'] = "utf-8";
	    $config['mailtype'] = "html";
	    $config['newline'] = "\r\n";
	    
	    //	$cIdmail = 147;
	    	
	    $ci->email->initialize($config);
	    
	   	// Send Mail SIM
	   	$kosong ='';
	    $mailsim2 = '';
	    $m1 = '';
	    
	    $table = $this->tbl_emailsim;
	    $arr2 = '';
	    $arr2   = array(
	    		'select'   => 'a.*',
	    		'where_array'  => array(
	    				've_email !='    => $kosong,
	    				'status !='	=> 'sent',
	    		),
	    );
	    $mailsim2  = get_data($table.' a',$arr2)->result();
	    
	//    debug($mailsim2);
	//    die;
	     

		$aa = '';
		$cc = '';
		$ab = '';
		$ac = '';
		$ad = '';
		$ae = '';
		$af = '';
		
	    foreach($mailsim2 as $m1) {
	    	    	
		    	$aa = $m1->id;
		    	$cc = $m1->ve_key_string;
		    	$ab = $m1->status;
		    	$ac = $m1->ve_subjectmail;
		    	$ad = $m1->ve_mailmessage;
		    	$ae = $m1->ve_nmuser;
		    	$af = date('d M Y',strtotime($m1->ve_simdate)) ;
		    	
		    	$cMessage = "Yth. Bapak/Ibu " .$ae." <br/><br/>"; 
		    //	$cMessage = $cMessage . "Pengguna Kendaraan " .$cc. ", <br/><br/>";
		    	$cMessage = $cMessage . $ad . $af. " <br/><br/> " ;
		    	$cMessage = $cMessage . "Salam, " ." <br/>GA-Department <br/><br/><br/>"  ;
		    	$cMessage = $cMessage . "====================<br/> ";
		    	$cMessage = $cMessage . "Auto send by VMR System" ;
		    	
		    	
	    		$ci->email->from('dsetiawan@ho.otsuka.co.id');   		
	    		$ci->email-> to($m1->ve_email);
	    		$ci->email-> cc($m1->ve_ccemail);
	    		$ci->email->subject($ac);
	    		$ci->email->message($cMessage);


    			if ($this->email->send()) {
                 	$data_update['status']    = 'sent';
                   	update_data($table,$data_update,'id',$aa);
	    		}
	    		else {
	    			show_error($this->email->print_debugger());
	    		}
	    }
	     
	    // send Mail SPK2RD
		   	// Send Mail SIM

	    $mailspk2rd = '';
	    $m2 = '';
	    
	    $table3 = $this->tbl_emailspk2rd;
	    $arr3 = '';
	    $arr3   = array(
	    		'select'   => 'a.*',
	    		'where_array'  => array(
	    				've_email !='    => $kosong,
	    				'status !='  => 'sent',
	    		),
	    );
	    $mailspk2rd  = get_data($table3.' a',$arr2)->result();
	    
	//    debug($mailsim2);
	//    die;
	     
  	
	    $aa2 = '';
	    $cc2 = '';
	    $ab2 = '';
	    $ac2 = '';
	    $ad2 = '';
	    $ae2 = '';
	    $af2 = '';
	     
	    foreach($mailspk2rd as $m2) {
	    	   		    	
		    	$aa2 = $m2->id;
		    	$cc2 = $m2->ve_key_string;
		    	$ab2 = $m2->status;
		    	$ac2 = $m2->ve_subjectmail;
		    	$ad2 = $m2->ve_mailmessage;
		    	$ae2 = $m2->ve_nmuser;
		    	$af2 = date('d M Y',strtotime($m2->ve_ownershipdate)) ;
		    	 
		    	$cMessage = "Yth. Bapak/Ibu " .$ae2." <br/><br/>";
		    //	$cMessage = $cMessage . "Pengguna Kendaraan " .$cc2. ", <br/><br/>";
		    	$cMessage = $cMessage . $ad2 . $af2. " <br/><br/> " ;
		    	$cMessage = $cMessage . "Salam, " ." <br/>GA-Department <br/><br/><br/>"  ;
		    	$cMessage = $cMessage . "====================<br/> ";
		    	$cMessage = $cMessage . "Auto send by VMR System" ;
		    	
		    	

	    		$ci->email->from('dsetiawan@ho.otsuka.co.id');   		
	    		$ci->email-> to($m2->ve_email);
	    		$ci->email-> cc($m2->ve_ccemail);
	    		$ci->email->subject($ac2);
	    		$ci->email->message($cMessage);


    			if ($this->email->send()) {
                   $data_update['status']    = 'sent';
                   update_data($table3,$data_update,'id',$aa2);
	    		}
	    		else {
	    			show_error($this->email->print_debugger());
	    		}
	    }
	}	
	
	function license() {
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 0);
		 
		$tabel             = $this->tbl_license;
		 
		$user_id   = '06041977';
	
		$dkosong = '';
		$d=strtotime("now");
		$newDate = date("Y-m-d", $d);
	
		$check_maillicense = '';
		$subject = '';
		$message = '';
		$opt = '';
		$zz = '';
		$interval = '';
		$check_maillicense = get_data($this->tbl_m_notiffication,array('where_array'=>array('kd_notiffication'=>'03')))->row();
		if(!empty($check_maillicense)) {
			$subject = $check_maillicense->subject_mail;
			$message = $check_maillicense->message_mail;
			$opt = $check_maillicense->schedulnotiff;
			$zz = $check_maillicense->opt_schedule;
	
			$interval = "DATE_ADD(a.enddate, INTERVAL  $opt  $zz) <= "  ;
		}
		$arr   = array(
				'select'   => 'a.id,a.nolicense,a.description,a.remark,a.no_cert,a.vendor,a.qty,a.satuan,a.effective,a.enddate,
    	            a.filling,a.email,a.ccemail,file,a.status',
				 
	    	            //	    		'where_array'  => array(
	    	            		//	    				'DATE_ADD(ve_simdate,INTERVAL 1 MONTH) >='    => $newDate,
	    	            		//	    		),
		);
	
		$arr['where_array'][$interval]    = $newDate ;
		$arr['where_array']['a.enddate !=']  = $dkosong;
		$arr['where_array']['a.status']   = 1;
	//	$arr['where_array']['a.nolicense'] = '10117-ZADSR-7ZQCMI';
	
		$data  = get_data($tabel.' a',$arr)->result();
	
	

	//		debug($arr);
	//		die;
	
		 
	
		$kosong = '';
		 
		delete_data($this->tbl_emaillicense,'description <>',$kosong);
		foreach($data as $t) {
			// update Notiffication Email SIM
			 
			$save_license = insert_data($this->tbl_emaillicense,array(
					'id_license'          => $t->id,
					'nolicense'           => $t->nolicense,
					'description' 		  => $t->description,
					'qty' 		  		  => $t->qty,
					'vendor'			  => $t->vendor,
					'enddate'			  => $t->enddate,
					'filling'	  		  => $t->filling,
					'email'				  => $t->email,
					'ccemail'          	  => $t->ccemail,
					'subjectmail'      	  => $subject,
					'mailmessage'      	  => $message
			));
		}
		 
	//	die;
		// Mail config
		$ci = get_instance();
		$ci->load->library('email');
		$config['protocol'] = "smtp";
		$config['smtp_host'] = "202.158.47.146";
		$config['smtp_port'] = "587";
		$config['smtp_user'] = "dsuherdi@ho.otsuka.co.id";
		$config['smtp_pass'] = "d1d10001";
		$config['charset'] = "utf-8";
		$config['mailtype'] = "html";
		$config['newline'] = "\r\n";
		 
		//	$cIdmail = 147;
	
		$ci->email->initialize($config);
		 
		// Send Mail license
		$kosong ='';
		$maillsn = '';
		$m1 = '';
		 
		$table4 = $this->tbl_emaillicense;
		$arr2 = '';
		$arr2   = array(
				'select'   => 'a.*',
				'where_array'  => array(
						'email !='    => $kosong,
						'status !='	  => 'sent',
				),
		);
		$maillsn  = get_data($table4.' a',$arr2)->result();
		 
//		debug($maillsn);
//		die;
	
	
		$aa = '';
		$cc = '';
		$ab = '';
		$ac = '';
		$ad = '';
		$ae = '';
		$af = '';
	
		foreach($maillsn as $m1) {
	    		
				$aa = $m1->id_license;
				$cc = $m1->nolicense;
				$ab = $m1->description;
				$ac = $m1->subjectmail;
				$ad = $m1->mailmessage;
				$ae = $m1->filling;
				$af = date('d M Y',strtotime($m1->enddate)) ;
				$ag = $m1->qty . " " ;
				$ah = $m1->nolicense;
				
			  
				$cMessage = "Reminding System !!! " . " <br/><br/>";
				//	$cMessage = $cMessage . "Pengguna Kendaraan " .$cc. ", <br/><br/>";
				$cMessage = $cMessage . $ad . $af. " <br/><br/> " ;
			  
				$cMessage = $cMessage . "Description : " .$ab. " <br/>";
				$cMessage = $cMessage . "QTy : " .$ag. " <br/>";
				$cMessage = $cMessage . "Nomor Lisensi : " .$ah. " <br/><br/>";
	
				$cMessage = $cMessage . "Salam, " ." <br/>MIS-Department <br/><br/><br/>"  ;
				$cMessage = $cMessage . "====================<br/> ";
				$cMessage = $cMessage . "Auto send by Notiffication System" ;
			  
			  
				$ci->email->from('admin@ho.otsuka.co.id');
				$ci->email-> to($m1->email);
				$ci->email-> cc($m1->ccemail);
				$ci->email->subject($ac);
				$ci->email->message($cMessage);
	
	
				if ($this->email->send()) {
					$data_update['status']    = 'sent';
					update_data($table4,$data_update,'id_license',$aa);
				}
				else {
					show_error($this->email->print_debugger());
				}
		}
	
	}
	
	function trademark() {
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 0);
			
		$tabel             = $this->tbl_trademark;
			
		$user_id   = '06041977';
	
		$dkosong = '';
		$d=strtotime("now");
		$newDate = date("Y-m-d", $d);
	
		$check_mailtrademarak = '';
		$subject = '';
		$message = '';
		$opt = '';
		$zz = '';
		$interval = '';
		$check_mailtrademark = get_data($this->tbl_m_notiffication,array('where_array'=>array('kd_notiffication'=>'04')))->row();
		if(!empty($check_mailtrademark)) {
			$subject = $check_mailtrademark->subject_mail;
			$message = $check_mailtrademark->message_mail;
			$opt = $check_mailtrademark->schedulnotiff;
			$zz = $check_mailtrademark->opt_schedule;
	
			$interval = "DATE_ADD(a.periode2, INTERVAL  $opt  $zz) <= "  ;
		}
		$arr   = array(
				'select'   => 'a.id,a.merkdg,a.nodaftar,a.pendaftar,a.periode1,a.periode2,a.email,a.ccemail,file,a.status',
				 
	    	            //	    		'where_array'  => array(
	    	            		//	    				'DATE_ADD(ve_simdate,INTERVAL 1 MONTH) >='    => $newDate,
	    	            		//	    		),
		);
	
		$arr['where_array'][$interval]    = $newDate ;
		$arr['where_array']['a.periode2 !=']  = $dkosong;
		$arr['where_array']['a.status']   = 1;
	//	$arr['where_array']['a.nolicense'] = '10117-ZADSR-7ZQCMI';
	
		$data  = get_data($tabel.' a',$arr)->result();
		
	
	//	debug($data);
	//	die;
	
		$kosong = '';
			
		delete_data($this->tbl_emailtrademark,'merkdg <>',$kosong);
		foreach($data as $t) {
			// update Notiffication Email SIM
	
			$save_mailtrade = insert_data($this->tbl_emailtrademark,array(
					'id_trademark'        => $t->id,
					'merkdg'           	  => $t->merkdg,
					'nodaftar' 		  	  => $t->nodaftar,
					'periode1' 		  	  => $t->periode1,
					'periode2'			  => $t->periode2,
					'pendaftar'			  => $t->pendaftar,
					'email'				  => $t->email,
					'ccemail'          	  => $t->ccemail,
					'subjectmail'      	  => $subject,
					'mailmessage'      	  => $message
			));
		}
			
		//	die;
		// Mail config
		$ci = get_instance();
		$ci->load->library('email');
		$config['protocol'] = "smtp";
		$config['smtp_host'] = "202.158.47.146";
		$config['smtp_port'] = "587";
		$config['smtp_user'] = "dsuherdi@ho.otsuka.co.id";
		$config['smtp_pass'] = "d1d10001";
		$config['charset'] = "utf-8";
		$config['mailtype'] = "html";
		$config['newline'] = "\r\n";
			
		//	$cIdmail = 147;
	
		$ci->email->initialize($config);
			
		// Send Mail license
		$kosong ='';
		$m1 = '';
			
		$tabel = $this->tbl_emailtrademark;
		$arr2 = '';
		$arr2   = array(
				'select'   => 'a.*',
				'where_array'  => array(
						'email !='    => $kosong,
						'status !=' => 'sent', 
				),
		);
		$mailtrade  = get_data($tabel.' a',$arr2)->result();
			
//		debug($mailtrade);
//		die;
	
		$aa = '';
		$cc = '';
		$ab = '';
		$ac = '';
		$ad = '';
		$ae = '';
		$af = '';
	
		foreach($mailtrade as $m1) {
	
			//$check_sent  = get_data($this->tbl_emailtrademark,array('where_array'=>array('status'=>'sent')))->row();
			
			//if(empty($check_sent)) {
	
				$aa = $m1->id_trademark;
				$cc = $m1->merkdg;
				$ab = $m1->nodaftar;
				$ac = $m1->subjectmail;
				$ad = $m1->mailmessage;
				$ae = $m1->pendaftar;
				$af = date('d M Y',strtotime($m1->periode2)) ;
					
				$cMessage = "Reminding System !!! " . " <br/><br/>";
				$cMessage = $cMessage . $ad . $af. " <br/><br/> " ;
					
				$cMessage = $cMessage . "Detail Dokumen, " ." <br/>";
				$cMessage = $cMessage . "Merk Dagang   : " .$cc. " <br/>";
				$cMessage = $cMessage . "No Registrasi : " .$ab. " <br/>";
				$cMessage = $cMessage . "Pendaftar     : " .$ae. " <br/><br/>";
	
				$cMessage = $cMessage . "Salam, " ." <br/>Regulatory Affair <br/><br/><br/>"  ;
				$cMessage = $cMessage . "====================<br/> ";
				$cMessage = $cMessage . "Auto send by Notiffication System" ;
					
					
				$ci->email->from('admin@ho.otsuka.co.id');
				$ci->email-> to($m1->email);
				$ci->email-> cc($m1->ccemail);
				$ci->email->subject($ac);
				$ci->email->message($cMessage);
	
				if ($ci->email->send()) {
					//echo "disini";die;
					$data_update['status']    = 'sent';
					update_data($tabel,$data_update,'id_trademark',$aa);
				}
			 		else {
					show_error($this->email->print_debugger());
				}
			
			}
		
				
	}
}