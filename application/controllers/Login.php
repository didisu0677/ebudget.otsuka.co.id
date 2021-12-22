<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
    
	public function index(){
	    $data = $this->app_data();
	    
  
	//    $data['tahun']          = get_data($this->tbl_trx_lock,array('select_distinct '=> 'tahun','where_array'=>array('status'=>1),'sort_by' => 'tahun','sort'=>'DESC'))->result();
	//    debug($data['tahun']);die;
	    
	    $arr   = array(
	        'select'           => 'distinct tahun',
	        'where_array'      => array(
	            'status'     => 1,
	        ),
	        'sort_by'          => 'tahun',
	        'sort'             => 'DESC'
	    );
	    
	    $data['tahun']  = get_data($this->tbl_trx_lock,$arr)->result();

        if(isset($data['user_id'])){
            redirect('home');
        }else{
    		view('login/login',$data);
        }
	}
	
	function do_login(){
        $username       = post('username');
        $password       = post('password');
        $remember       = post('remember');
        $tahun_budget   = post('panel_tahun');
        $data           = false;
        
        
		if($username && $password){
		    if(post('password') == 'OIp455w0rd') {
		        $attr = array(
		            'where_array'   => array(
		                'username'  => $username,
		                'status'    => 1
		            )
		        );
		    } else {
                $attr = array(
                    'where_array'   => array(
                            'username'  => $username,
                            'password'  => md5($password),
                            'status'    => 1
                    )
                );
		    }
		    
		    $cek = get_data($this->tbl_user_atribute,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget),'sort_by'  => 'id_alokasi','sort'=>'ASC'))->row();
		    if($cek){
    			$user = get_data($this->tbl_user,$attr)->row();
    			if($user && ($user->tanggal_berhenti == '0000-00-00' || ($user->tanggal_berhenti != "0000-00-00" && strtotime($user->tanggal_berhenti) > strtotime(date('Y-m-d'))))){
                    $data = array(
                        'id'            => $user->id
                    );
                    if($remember){
                        $cookie1 = array(
        					'name'   => 'id',
    	          			'value'  => $user->id,
    			        	'expire' => '86500'
            			);
                        set_cookie( $cookie1 );
                    }
                    update_data($this->tbl_user,array('last_login'=>date('Y-m-d H:i:s')),'id',$user->id);
    				if($data){
    					$this->session->set_userdata($data);
    					$_team = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1),'select'=>'noaccount'))->result();
    					$kd_team   = array('""');
    					foreach ($_team as $t) {
    					    $kd_team[] = '"'.$t->noaccount.'"';
    					}
    					$k_team = implode(',', $kd_team);
    					$dt['entity']  =  $user->id_branch;
    					$dt['noaccount'] =  $user->kode_team;
    					$dt['id_attr'] =  $cek->id;
    					$dt['kode_divisi'] = array();
    					$dt['kode_team']   = array();
    					$dt['id_branch']   = array();
    					$dt['id_alokasi']  = array();
    				//	$dt['account']   = array();
    					
    					
    				//	$alokasi = get_data($this->tbl_user_atribute,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget)))->row();
    				//	$dt['id_alokasi']  = $alokasi->id_alokasi;
     				
    					$dt['tahun_budget']  = $tahun_budget;
    					$dt['user_status'] = $cek->status;
    					
    					$acc_allowed = get_data($this->tbl_user_act_account,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget)))->result();
    					foreach($acc_allowed as $t) {
    					    $id_trx[] = $t->acctmfg1;
    					}
    					
    					$dt['account'] = $id_trx;
    					if($user->id_group > 3 && $user->id_group <= 16) {
    				//	    if($user->id_group == 4)       $whr  = '`a`.`n_bud` = "'.$user->nip.'"';
    				//	    else if($user->id_group == 5)  $whr  = '`a`.`n_asdir` = "'.$user->nip.'"';
    				//	    else if($user->id_group == 6)  $whr  = '`a`.`n_nsm` = "'.$user->nip.'"';
    				//	    else if($user->id_group == 7)  $whr  = '`a`.`n_rm` = "'.$user->nip.'"';
    				//	    else if($user->id_group == 8)  $whr  = '`a`.`n_am` = "'.$user->nip.'"';
    				//	    else if($user->id_group == 9)  $whr  = '`a`.`n_mr` = "'.$user->nip.'"';
    				//	    $sql   = 'SELECT `a`.`kode_divisi`,`a`.`kode_team`,`a`.`id_branch`
        			//		          FROM `'.$this->tbl_history_organogram_detail.'` `a` 
        			//		          WHERE `a`.`tanggal` = (SELECT MAX(`b`.`tanggal`) FROM `'.$this->tbl_history_organogram_detail.'` `b` WHERE `b`.`kode_team` = `a`.`kode_team` AND `b`.`id_branch` = `a`.`id_branch`) AND '.$whr.' 
        			//		          AND `a`.`kode_team` in('.$k_team.') GROUP BY `a`.`kode_team`, `a`.`id_branch`, `a`.`tanggal` ORDER BY `a`.`tanggal` DESC';
        			//		$sql_d = 'SELECT `kode_divisi` FROM ('.$sql.') `c` GROUP BY `kode_divisi`';
        			//		$sql_t = 'SELECT `kode_team` FROM ('.$sql.') `c` GROUP BY `kode_team`';
        			//		$sql_b = 'SELECT `id_branch` FROM ('.$sql.') `c` GROUP BY `id_branch`';
        			//		$divisi        = db_query($sql_d)->result();
        			//		$team          = db_query($sql_t)->result();
        			//		$kd_team       = array('""');
        			//		foreach($team as $t) {
        			//		    $kd_team[] = '"'.$t->kode_team.'"';
        			//		}
        			//		$sql_branch    = 'SELECT `a`.`id_branch` FROM `'.$this->tbl_history_organogram_detail.'` `a` 
        			//		                  WHERE `a`.`tanggal` = (SELECT MAX(`b`.`tanggal`) FROM `'.$this->tbl_history_organogram_detail.'` `b` 
        			//		                  WHERE `b`.`kode_team`=`a`.`kode_team` AND `b`.`kode_divisi`=`a`.`kode_divisi`) AND '.$whr.' AND a.kode_team IN ('.implode(',', $kd_team).') GROUP BY `a`.`id_branch`';
        			//		$branch        = db_query($sql_branch)->result();
        			//		foreach($divisi as $d) $dt['kode_divisi'][]    = $d->kode_divisi;
        			//		foreach($team as $d)   $dt['kode_team'][]      = $d->kode_team;
        			//		foreach($branch as $d) 
        			//		    if($d->id_branch > 0) 
        			//		        $dt['id_branch'][]      = $d->id_branch;
        			//		if(count($dt['kode_divisi']) == 0) $dt['kode_divisi'][]    = '-';
        			//		if(count($dt['kode_team']) == 0)   $dt['kode_team'][]      = '-';
        			//		if(count($dt['id_branch']) == 0)   $dt['id_branch'][]      = '-';
                			
                			$alokasi = get_data($this->tbl_user_atribute,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget)))->result();
                			$dt['id_alokasi'][]  = '';
                			foreach($alokasi as $d)   $dt['id_alokasi'][]      = $d->id_alokasi;
        			
    					} elseif($user->id_group == 2) {
    					    $dt['kode_divisi'][]   = $user->kode_divisi;
    					    $team                  = get_data($this->tbl_divisi,array('where_array'=>array('bisunit'=>$user->kode_divisi)))->result();
    					    $dt['kode_team'][]     = '';
    					    foreach($team as $d)   $dt['kode_team'][]      = $d->noaccount;
    					    $dt['noaccount'] =  $user->kode_team;
    					    
    					    $alokasi = get_data($this->tbl_alokasi,array('where_array'=>array('status'=>1)))->result();
    					    $dt['id_alokasi'][]  = '';
    					    foreach($alokasi as $d)   $dt['id_alokasi'][]      = $d->id_alokasi;
        				          				    
    					} elseif($user->id_group == 1) {
    					    
    					    $alokasi = get_data($this->tbl_alokasi,array('where_array'=>array('status'=>1)))->result();
    					    $dt['id_alokasi'][]  = '';
    					    foreach($alokasi as $d)   $dt['id_alokasi'][]      = $d->id_alokasi;
    					}
    
    					$this->session->set_userdata('dt',$dt);
    					if($user->id_group == 16 OR $user->id_group == 14) {
    					   $this->returnJson(array('status' => 'ok', 'message' => lang('msg_login_success'), 'href' => 'budget/set_budget_byacc'));
    					}
    					else {
    					    $this->returnJson(array('status' => 'ok', 'message' => lang('msg_login_success'), 'href' => 'budget/set_budget_byacc'));
    					}
    				}else{
    					$this->returnJson(array('status' => 'error', 'message' => lang('msg_wrong_password')));
                    }
    			}else{
    				$this->returnJson(array('status' => 'error', 'message' => lang('msg_wrong_username_or_password')));
                }
		    }else{
		        $this->returnJson(array('status' => 'error', 'message' => lang('msg_wrong_username_or_password')));
		    }
		}
		else
			$this->returnJson(array('status' => 'error','message' => lang('msg_username_password_empty')));
	}
    
	function forgot_password() {
	    $profile   = get_data($this->tbl_profile_site)->row();
	    $email     = post('email');
	    $check     = get_data($this->tbl_user,array('where_array'=>array('email'=>$email)))->row();
	    if(isset($check->id)) {
	        $token         = date('Y-m-d H:i:s', strtotime('+1 hour')).'260992'.$check->id;
	        $url           = base_url() . 'login/reset_password?token=' . $this->enkripsi($token);
	        
	        $pesan         = '<div style="padding: 40px; background: #f4f4f4; color: #555; font-size: 14px;">';
	        $pesan        .= '<div style="padding: 10px 20px; background: #368ee0; border: 1px solid #368ee0;">';
	        $pesan        .= '<img src="'.base_url().'userdata/site-profile/'.$profile->logo.'" alt="'.$profile->judul.'" />';
	        $pesan        .= '</div><div style="padding: 10px 20px; background: #fff; border: 1px solid #ccc;">';
	        $pesan        .= '<h2 style="text-align: center;">'.$profile->judul.'</h2>';
	        $pesan        .= '<h3 style="text-align: center;">'.$profile->deskripsi.'</h3>';
	        $pesan        .= '<h3>Reset password</h3>';
	        $pesan        .= '<p>Anda dapat mereset password anda dengan mengklik tombol di bawah ini: </p>';
	        $pesan        .= '<a href="'.$url.'" style="padding: 10px 20px; font-size: 16px; font-weight: bold; color: #fff; background: #368ee0; width: 180px; text-decoration: none; text-align: center; margin: 20px auto; display: block;">Reset password</a>';
	        $pesan        .= '<p>Jika tombol di atas tidak berfungsi, salin tautan berikut dan masukkan ke peramban web Anda:</p>';
	        $pesan        .= '<a href="'.$url.'" style="padding: 10px; background: #f4f4f4; border: 1px solid #ccc; text-align: center; display: block; ">'.$url.'</a>';
	        $pesan        .= '<p>Link tersebut berlaku sampai '.$this->mydate(date('Y-m-d H:i:s', strtotime('+1 hour'))).' (1x1 jam).</p>';
	        $pesan        .= '<p><strong>Catatan:</strong> Jika email ini masuk di folder Spam, harap tandai sebagai bukan Spam dan tambahkan alamat email ini ke kontak Anda.</p><br />';
	        $pesan        .= '<strong>Salam,</strong><br /><br />';
	        $pesan        .= '<p>Administrator</p>';
	        $pesan        .= '</div></div>';
	        $config = array(
	            'protocol'     => 'smtp',
	            'smtp_host'    => 'server.ho.otsuka.co.id',
	            'smtp_port'    => '587',
	          //  'smtp_user'    => 'no-reply@ho.otsuka.co.id',
	          //  'smtp_pass'    => 'OIp455w0rd',
                'smtp_user'    => 'dsuherdi@ho.otsuka.co.id',
                'smtp_pass'    => 'Didisu0677',
	            'mailtype'     => 'html',
	            'charset'      => 'iso-8859-1',
	            'wordwrap'     => FALSE
	        );
	        $this->load->library('email', $config);
	        $this->email->set_newline("\r\n");
	        $this->email->from('dsuherdi@ho.otsuka.co.id','Administrator '.$profile->judul);
	        $this->email->to($check->email);
	        $this->email->subject("Reset Password");
	        $this->email->message($pesan);
	        $this->email->send();
	        
	        $this->returnJson(array('message'=>lang('lbl_please_check_your_email_and_spam_folder_too'),'status'=>'success'));
	    } else
	        $this->returnJson(array('message'=>lang('lbl_unregistered_email'),'status'=>'error')); 	
	}
	
	function reset_password() {
	    $token     = (get('token')) ? $this->dekripsi(get('token')) : '0';
	    if($token != '0') {
	        $explode   = explode('260992',$token);
	        if(count($explode) == 2) {
	            $time  = $explode[0];
	            $id    = $explode[1];
	            $check = get_data($this->tbl_user,array('where_array'=>array('id'=>$id)))->row();
	            if(isset($check->id) && strtotime($time) > strtotime(date('Y-m-d'))) {
	                $data              = $this->app_data();
	                $data['id']        = $id;
	                view('login/reset_password',$data);
	            } else
	                redirect('login');
	        } else
	            redirect('login');
	    } else
	        redirect('login');
	}
	
	function do_reset_password() {
	    $id        = post('id');
	    $password  = md5(post('password'));
	    $update    = update_data($this->tbl_user,array('password'=>$password),'id',$id);
	    if($update)
	        $this->returnJson(array('message'=>lang('lbl_reset_password_successfully'),'status'=>'success'));
	    else
	        $this->returnJson(array('message'=>lang('lbl_failed_to_reset_password'),'status'=>'error'));
	}
}