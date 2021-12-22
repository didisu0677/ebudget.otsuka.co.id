<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	public $tbl_user                       = 'tbl_user';
	public $tbl_user_group                 = 'tbl_user_group';
	public $tbl_user_akses                 = 'tbl_user_akses';	
	public $tbl_profile_site               = 'tbl_profile_site';
	public $tbl_menu                       = 'tbl_menu';
	public $tbl_pegawai                    = 'tbl_pegawai';

	public $tbl_organogram                 = 'tbl_organogram';
	public $tbl_organogram_pegawai         = 'tbl_organogram_pegawai';
	public $tbl_history_organogram         = 'tbl_history_organogram';
	public $tbl_history_organogram_list    = 'tbl_history_organogram_list';
	public $tbl_history_organogram_pegawai = 'tbl_history_organogram_pegawai';
	public $tbl_history_organogram_detail  = 'tbl_history_organogram_detail';
	
	public $tbl_divisi                     = 'm_divisi';
	public $tbl_bisunit                    = 'tbl_divisi';
	public $tbl_account		               = 'm_account';
	public $tbl_detail_account             = 'tbl_detail_account';
	public $tbl_team                       = 'm_jnsacc';
	public $tbl_subaccount                 = 'tbl_subaccount';
	public $tbl_glaccount                  = 'tbl_glaccount';
	public $tbl_mbudget                    = 'tbl_mbudget';
	public $tbl_budget                     = 'tbl_dbudget';
	public $tbl_lstbudget                  = 'tbl_lstbudget';
	public $tbl_budget_byprod              = 'tbl_budget_byprod';
	public $tbl_budget_cimload             = 'tbl_budget_byprod_cimload';
	
	public $tbl_capex                      = 'tbl_capex';
	public $tbl_account_incharge           = 'tbl_account_incharge';
	public $tbl_alokasi                    = 'tbl_alokasi';
	public $tbl_user_atribute              = 'tbl_user_atribute';
	public $tbl_user_act_account           = 'tbl_user_act_account';
	public $tbl_user_prnalokasi            = 'tbl_user_prnalokasi';
	public $tbl_prsnalokasi                = 'tbl_prsnalokasi';
	public $tbl_user_type                  = 'tbl_user_type';
	public $tbl_trial_balance              = 'tbl_trial_balance';
	public $tbl_m_prosesalokasi            = 'tbl_m_prosesalokasi';
	public $tbl_detail_mprosesalokasi      = 'tbl_detail_mprosesalokasi';
	public $tbl_detail_mprosesalokasi2     = 'tbl_detail_mprosesalokasi2';	
	public $tbl_m_postaccount              = 'tbl_m_postaccount';
	public $tbl_actual		               = 'tbl_actual';
	
	
	
	public $tbl_m_vehicle                  = 'vehicle';
	public $tbl_m_jnsvehicle			   = 'm_jnsvehicle';	
	public $tbl_emailsim			   	   = 'tbl_emailsim';	
	public $tbl_emailspk2rd			       = 'tbl_emailspk2rd';
	public $tbl_emaillicense			   = 'tbl_emaillicense';
	public $tbl_emailtrademark			   = 'tbl_emailtrademark';
	
	public $tbl_m_notiffication		       = 'tbl_m_notiffication';
	public $tbl_license				       = 'tbl_license';
	public $tbl_trademark			       = 'tbl_trademark';
	public $tbl_karyawan			       = 'm15pega';
	public $tbl_m_customer                 = 'tbl_m_customer';
	public $tbl_setotlet                   = 'setotlet';
	
	public $tbl_m_distributor              = 'tbl_m_distributor';
	public $tbl_m_branch                   = 'tbl_m_branch';
	public $tbl_m_branch_oi                = 'tbl_m_branch_oi';
	public $tbl_m_branch_oi_detail         = 'tbl_m_branch_oi_detail';
	public $tbl_m_outlet_group             = 'tbl_m_outlet_group';
	public $tbl_m_outlet                   = 'tbl_m_outlet';
	public $tbl_m_outlet_oi                = 'tbl_m_outlet_oi';
	public $tbl_m_outlet_oi_detail         = 'tbl_m_outlet_oi_detail';
	public $tbl_m_produk_group             = 'tbl_m_produk_group';
	public $tbl_m_produk_subgroup          = 'tbl_m_produk_subgroup';
	public $tbl_m_produk                   = 'tbl_m_produk';
	public $tbl_m_produk_oi                = 'tbl_m_produk_oi';
	public $tbl_m_produk_oi_detail         = 'tbl_m_produk_oi_detail';
	public $tbl_m_sector                   = 'tbl_m_sector';
	public $tbl_m_sector_kondisi           = 'tbl_m_sector_kondisi';
	public $tbl_m_channel                  = 'tbl_m_channel';
	public $tbl_m_pricelist                = 'tbl_m_pricelist';
	public $tbl_m_pricelist_detail         = 'tbl_m_pricelist_detail';
	public $tbl_m_pricelist_history        = 'tbl_m_pricelist_history';
	public $tbl_m_cutoff                   = 'tbl_m_cutoff';
	public $tbl_m_cutoff_detail            = 'tbl_m_cutoff_detail';	
	public $tbl_m_cutoff_period            = 'tbl_m_cutoff_period';
	public $tbl_m_diskon                   = 'tbl_m_diskon';
	public $tbl_m_konversi_produk          = 'tbl_m_konversi_produk';
	public $tbl_m_region                   = 'tbl_m_region';
	public $tbl_m_region_detail            = 'tbl_m_region_detail';
	
	public $tbl_mapping_outlet             = 'tbl_mapping_outlet';
	public $tbl_transaksi                  = 'tbl_transaksi';
	public $tbl_trx_lock                   = 'tbl_trx_lock';
	public $tbl_transaksi_approval         = 'tbl_trx_approval';
	public $tbl_log_apks                   = 'tbl_log_apks';
	public $tbl_log_apks_detail            = 'tbl_log_apks_detail';
	public $tbl_target_field_force         = 'dt_budget';
	public $tbl_target_nsm                 = 'tbl_target_nsm';
	public $tbl_target_outlet              = 'tbl_target_outlet';
	public $tbl_target_outlet_approval     = 'tbl_target_outlet_approval';

	public $tmp_all_trx                    = 'tmp_all_trx';
	public $tmp_apl_trx                    = 'tmp_apl_trx';
	public $tmp_igm_trx                    = 'tmp_igm_trx';
	public $tmp_mup_do                     = 'tmp_mup_do';
	public $tmp_mup_fibran                 = 'tmp_mup_fibran';
	public $tmp_mup_filang                 = 'tmp_mup_filang';
	public $tmp_mup_hd                     = 'tmp_mup_hd';
	public $tmp_mup_st                     = 'tmp_mup_st';
	
	public $view_transaksi                 = 'view_transaksi';
	
	public function __construct(){
		parent::__construct();
		date_default_timezone_set('Asia/Jakarta');                
		$this->bahasa = $this->bahasa($this->cur_language());
		if(!$this->session->userdata('id')){
    		$check = get_cookie('id');
    		if($check){
    		    $data = array(
    		        'id'            => $check
    		    );
    		    $this->session->set_userdata($data);
    		    $userid             = $check;
    		    $user               = get_data($this->tbl_user,array('where_array'=>array('id'=>$userid)))->row();
    		    $_team = get_data($this->tbl_team,array('where_array'=>array('status'=>1),'select'=>'kode'))->result();
    		    $kd_team   = array('""');
    		    foreach ($_team as $t) {
    		        $kd_team[] = '"'.$t->kode.'"';
    		    }
    		    $k_team = implode(',', $kd_team);
    		    $dt['kode_divisi'] = array();
    		    $dt['kode_team']   = array();
    		    $dt['id_branch']   = array();
    		    if($user->id_group > 3 && $user->id_group < 10) {
    		        if($user->id_group == 4)       $whr  = '`a`.`n_bud` = "'.$user->nip.'"';
    		        else if($user->id_group == 5)  $whr  = '`a`.`n_asdir` = "'.$user->nip.'"';
    		        else if($user->id_group == 6)  $whr  = '`a`.`n_nsm` = "'.$user->nip.'"';
    		        else if($user->id_group == 7)  $whr  = '`a`.`n_rm` = "'.$user->nip.'"';
    		        else if($user->id_group == 8)  $whr  = '`a`.`n_am` = "'.$user->nip.'"';
    		        else if($user->id_group == 9)  $whr  = '`a`.`n_mr` = "'.$user->nip.'"';
    		        $sql   = 'SELECT `a`.`kode_divisi`,`a`.`kode_team`,`a`.`id_branch`
					          FROM `'.$this->tbl_history_organogram_detail.'` `a`
					          WHERE `a`.`tanggal` = (SELECT MAX(`b`.`tanggal`) FROM `'.$this->tbl_history_organogram_detail.'` `b` WHERE `b`.`kode_team` = `a`.`kode_team` AND `b`.`id_branch` = `a`.`id_branch`) AND '.$whr.'
					          AND `a`.`kode_team` in('.$k_team.') GROUP BY `a`.`kode_team`, `a`.`id_branch`, `a`.`tanggal` ORDER BY `a`.`tanggal` DESC';
    		        $sql_d = 'SELECT `kode_divisi` FROM ('.$sql.') `a` GROUP BY `kode_divisi`';
    		        $sql_t = 'SELECT `kode_team` FROM ('.$sql.') `a` GROUP BY `kode_team`';
    		        $divisi    = db_query($sql_d)->result();
    		        $team      = db_query($sql_t)->result();
    		        $kd_team       = array('""');
    		        foreach($team as $t) {
    		            $kd_team[] = '"'.$t->kode_team.'"';
    		        }
    		        $sql_branch    = 'SELECT `a`.`id_branch` FROM `'.$this->tbl_history_organogram_detail.'` `a`
					                  WHERE `a`.`tanggal` = (SELECT MAX(`b`.`tanggal`) FROM `'.$this->tbl_history_organogram_detail.'` `b`
					                  WHERE `b`.`kode_team`=`a`.`kode_team` AND `b`.`kode_divisi`=`a`.`kode_divisi`) AND '.$whr.' AND a.kode_team IN ('.implode(',', $kd_team).') GROUP BY `a`.`id_branch`';
    		        $branch        = db_query($sql_branch)->result();
    		        foreach($divisi as $d) $dt['kode_divisi'][]    = $d->kode_divisi;
    		        foreach($team as $d)   $dt['kode_team'][]      = $d->kode_team;
    		        foreach($branch as $d)
    		            if($d->id_branch > 0)
    		                $dt['id_branch'][]      = $d->id_branch;
	                if(count($dt['kode_divisi']) == 0) $dt['kode_divisi'][]    = '-';
	                if(count($dt['kode_team']) == 0)   $dt['kode_team'][]      = '-';
	                if(count($dt['id_branch']) == 0)   $dt['id_branch'][]      = '-';
		        } elseif($user->id_group == 2) {
				    $dt['kode_divisi'][]   = $user->kode_divisi;
				    $team                  = get_data($this->tbl_team,array('where_array'=>array('kode_divisi'=>$user->kode_divisi)))->result();
				    $dt['kode_team'][]     = '';
				    foreach($team as $d)   $dt['kode_team'][]      = $d->kode;
				} elseif($user->id_group >= 10) {
				    if($user->kode_divisi) {
				        $kode_divisi   = explode(',',$user->kode_divisi);
				        foreach($kode_divisi as $kd) $dt['kode_divisi'][] = $kd;
				    }
				    if($user->kode_team) {
				        $kode_team     = explode(',',$user->kode_team);
				        foreach($kode_team as $kt) $dt['kode_team'][] = $kt;
				    }
				}
    		    $this->session->set_userdata('dt',$dt);
    		}
		}
	}
	
	public function app_data() {
	    $site      = get_data($this->tbl_profile_site)->row();
	    $data      = array(
            'site_company'     => $site->perusahaan,
            'site_logo'        => $site->logo,
	        'site_description' => $site->deskripsi,
            'site_favicon'     => $site->fav_icon,
            'site_title'       => $site->judul,
	        'start_year'       => $site->tahun_mulai,
            'language'         => $this->get_language(),
            'cur_language'     => $this->cur_language()
	    );
	    
        if( $this->session->userdata('id')){
    		$userid         = $this->session->userdata('id');
        } else {
            $userid         = 0;
        }
		$user             = get_data($this->tbl_user,array('where_array'=>array('id'=>$userid)))->row();
		if(isset($user->id)) {
		    $data['user_id']          = $user->id;
		    $data['user_nip']         = $user->nip;
		    $data['user_name']        = $user->nama;
		    $data['user_id_group']    = $user->id_group;
		    $data['user_username']    = $user->username;
		    $data['user_email']       = $user->email;
		    $data['user_telepon']     = $user->telepon;
		    $data['user_kode_divisi'] = $user->kode_divisi;
		    $data['user_kode_team']   = $user->kode_team;
		    $data['user_id_branch']   = $user->id_branch;
		    $data['menu']             = $this->get_menu();
		    $data['access']           = $this->get_access();
		    $data['title']            = $this->get_title();
		}
		$dt_  = $this->session->userdata('dt');
		$data['kode_divisi']          = isset($dt_['kode_divisi']) ? $dt_['kode_divisi'] : array();
		$data['kode_team']            = isset($dt_['kode_team']) ? $dt_['kode_team'] : array();
		$data['id_branch']            = isset($dt_['id_branch']) ? $dt_['id_branch'] : array();

		
		return $data;
	}
	
	private function cur_language() {
	    if(get_cookie('language'))  $lang   = get_cookie('language');
	    else                        $lang   = "english";
	    if(!file_exists(FCPATH . '/application/language/' .$lang))
	        $lang = 'english';
	    return $lang;
	}
	
	public function bahasa($language=""){
		$this->load->language('asset',$language);
	}
    
    private function get_menu(){
        $user           = get_data($this->tbl_user,array('where_array'=>array('id'=>$this->session->userdata('id'))))->row();
        $menu           = get_menu( $this->tbl_user_akses, $this->tbl_menu, $user->id_group );
        $segment        = (uri_segment(2)) ? uri_segment(2) : uri_segment(1);
        $cur_menu       = get_data($this->tbl_menu,array('where_array'=>array('target'=>$segment)))->row();
        $get_menu       = '<ul class="nav navbar-nav">';
        foreach( $menu as $m ){
            $str_clean  = str_replace('-', '', $m->nama);
            $str_clean  = str_replace('(', '', $str_clean);
            $str_clean  = str_replace(')', '', $str_clean);
            $str_clean  = strtolower(str_replace(' ', '_', $str_clean));
            $title      = (lang('lbl_'.$str_clean)) ? lang('lbl_'.$str_clean) : $m->nama;
            $submenu    = get_menu( $this->tbl_user_akses, $this->tbl_menu, $user->id_group , $m->id );
            if(count($submenu) == 0) {
                if(isset($cur_menu->level1) && $cur_menu->level1 == $m->id)
                    $get_menu   .= '<li class="active"><a href="'.$m->target.'">'.$title.'</a></li>';
                else
                    $get_menu   .= '<li><a href="'.$m->target.'">'.$title.'</a></li>';
            } else {
                if(isset($cur_menu->level1) && $cur_menu->level1 == $m->id)
                    $get_menu   .= '<li class="dropdown active">';
                else
                    $get_menu   .= '<li class="dropdown">';
                $get_menu   .= '<a href="'.$m->target.'" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">'.$title.' <span class="caret"></span></a>';
                $get_menu   .= '<ul class="dropdown-menu">';
                foreach($submenu as $s) {
                    $str_clean  = str_replace('-', '', $s->nama);
                    $str_clean  = str_replace('(', '', $str_clean);
                    $str_clean  = str_replace(')', '', $str_clean);
                    $str_clean  = strtolower(str_replace(' ', '_', $str_clean));
                    $title      = (lang('lbl_'.$str_clean)) ? lang('lbl_'.$str_clean) : $s->nama;
                    $submenu2   = get_menu( $this->tbl_user_akses, $this->tbl_menu, $user->id_group , $s->id );
                    if(count($submenu2) == 0) {
                        if(isset($cur_menu->level1) && $cur_menu->level2 == $s->id)
                            $get_menu   .= '<li class="active"><a href="'.$m->target.'/'.$s->target.'">'.$title.'</a></li>';
                        else
                            $get_menu   .= '<li><a href="'.$m->target.'/'.$s->target.'">'.$title.'</a></li>';
                    } else {
                        if(isset($cur_menu->level1) && $cur_menu->level2 == $s->id)
                            $get_menu   .= '<li class="dropdown-submenu active">';
                        else
                            $get_menu   .= '<li class="dropdown-submenu">';
                        $get_menu   .= '<a href="'.$m->target.'/'.$s->target.'">'.$title.'</a>';
                        $get_menu   .= '<ul class="dropdown-menu">';
                        foreach($submenu2 as $s2) {
                            $str_clean  = str_replace('-', '', $s2->nama);
                            $str_clean  = str_replace('(', '', $str_clean);
                            $str_clean  = str_replace(')', '', $str_clean);
                            $str_clean  = strtolower(str_replace(' ', '_', $str_clean));
                            $title      = (lang('lbl_'.$str_clean)) ? lang('lbl_'.$str_clean) : $s2->nama;
                            if(isset($cur_menu->level1) && $cur_menu->level3 == $s2->id)
                                $get_menu   .= '<li class="active"><a href="'.$m->target.'/'.$s2->target.'">'.$title.'</a></li>';
                            else
                                $get_menu   .= '<li><a href="'.$m->target.'/'.$s2->target.'">'.$title.'</a></li>';
                        }
                        $get_menu   .= '</ul>';
                        $get_menu   .= '</li>';
                    }                 
                }
                $get_menu   .= '</ul>';
                $get_menu   .= '</li>';
            }
        }
        $get_menu       .= "</ul>";
        return $get_menu;
    }
    
    public function get_title() {
        $segment        = (uri_segment(2)) ? uri_segment(2) : uri_segment(1);
        $cur_menu       = get_data($this->tbl_menu,array('where_array'=>array('target'=>$segment)))->row();
        
        if(isset($cur_menu->id)) {
            $str_clean  = str_replace('-', '', $cur_menu->nama);
            $str_clean  = str_replace('(', '', $str_clean);
            $str_clean  = str_replace(')', '', $str_clean);
            $str_clean  = strtolower(str_replace(' ', '_', $str_clean));
            return (lang('lbl_'.$str_clean)) ? lang('lbl_'.$str_clean) : $cur_menu->nama;
        } else
            return 'Unkwown';
    }
    	
	public function get_access($segment = 0){
        $user           = get_data($this->tbl_user,array('where_array'=>array('id'=>$this->session->userdata('id'))))->row();
        if($segment) 
            $segment    = uri_segment($segment);
        else
            $segment    = (uri_segment(2)) ? uri_segment(2) : uri_segment(1);
        $cur_menu       = get_data($this->tbl_menu,array('where_array'=>array('target'=>$segment)))->row();
	    $id_menu        = (isset($cur_menu->id)) ? $cur_menu->id : 0;
	    
        $data['view']   = FALSE;
        $data['input']  = FALSE;
        $data['edit']   = FALSE;
        $data['delete'] = FALSE;
        if($id_menu) {
            $level1 = get_cek_akses( $this->tbl_user_akses, $user->id_group , $cur_menu->level1 );
            if($cur_menu->level2)
                $level2 = get_cek_akses( $this->tbl_user_akses, $user->id_group , $cur_menu->level2 );
            if($cur_menu->level3)
                $level3 = get_cek_akses( $this->tbl_user_akses, $user->id_group , $cur_menu->level3 );
            
            if( $cur_menu->level3) {
                if((isset($level1->act_view) && $level1->act_view) && (isset($level2->act_view) && $level2->act_view) && isset($level3->act_view)) {
                    if($level3->act_view)      $data['view']   = TRUE;
                    if($level3->act_input)     $data['input']  = TRUE;
                    if($level3->act_edit)      $data['edit']   = TRUE;
                    if($level3->act_delete)    $data['delete'] = TRUE;
                }
            }elseif( $cur_menu->level2 ) {
                if((isset($level1->act_view) && $level1->act_view) && isset($level2->act_view)) {
                    if($level2->act_view)      $data['view']   = TRUE;
                    if($level2->act_input)     $data['input']  = TRUE;
                    if($level2->act_edit)      $data['edit']   = TRUE;
                    if($level2->act_delete)    $data['delete'] = TRUE;
                }
            }elseif($cur_menu->level1){
                if(isset($level1->act_view)) {
                    if($level1->act_view)      $data['view']   = TRUE;
                    if($level1->act_input)     $data['input']  = TRUE;
                    if($level1->act_edit)      $data['edit']   = TRUE;
                    if($level1->act_delete)    $data['delete'] = TRUE;
                }
            }
        }
        return $data;
	}
	
	public function cek_login(){
		if(!$this->session->userdata('id')){
			redirect('login');
		}
	}
		
	public function returnJson($message){
		echo json_encode($message);
		exit;
	}
	
	public function deleteDir($directory, $empty = false) {
    	if(substr($directory,-1) == "/") {
            $directory = substr($directory,0,-1);
        }
    
        if(!file_exists($directory) || !is_dir($directory)) {
            return false;
        } elseif(!is_readable($directory)) {
            return false;
        } else {
            $directoryHandle = opendir($directory);
           
            while ($contents = readdir($directoryHandle)) {
                if($contents != '.' && $contents != '..') {
                    $path = $directory . "/" . $contents;
                   
                    if(is_dir($path)) {
                        $this->deleteDir($path);
                    } else {
                        @unlink($path);
                    }
                }
            }
           
            closedir($directoryHandle);
    
          //  if($empty == false) {
          //      if(!rmdir($directory)) {
          //          return false;
          //      }
          //  }
           
            return true;
        } 
	}
	
	function get_language( $folder = "" ){
		$dir    = getcwd().'/application/language'.$folder;
		$files 	= scandir($dir);
	
		$data = array();
		foreach( $files as $f ){
			if( ( $f != "." ) && ( $f != ".." ) && ( $f != "index.html" ) ) $data[] = $f;
		}
		return $data;
	}
    
    function download($name,$content){
        $this->load->helper('download'); 
        $data = file_get_contents($content);
        force_download($name,$data);
	}
    
    function mydate($date) {
        $arrayBulan = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'Nopember', 'Desember');
        $tahun      = date('Y',strtotime($date));
        $bulan      = date('m',strtotime($date));
        $tgl        = date('d',strtotime($date));
        $result     = $tgl . " " . $arrayBulan[(int)$bulan-1] . " ". $tahun;
        if($date == date('Y-m-d H:i:s',strtotime($date))){
            $result .= ' '.date('H:i:s',strtotime($date));
        }
        return($result);
    }
    
    function redirect_menu(){
        $user   = get_data($this->tbl_user,array('where_array'=>array('id'=>$this->session->userdata('id'))))->row();
        $menu   = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>0),'sort_by'=>'urutan'))->result();
        foreach($menu as $mn){
            $akses = get_cek_akses( $this->tbl_user_akses, $user->id_group , $mn->id );
            if(isset($akses->act_view) && $akses->act_view > 0){
                $submenu = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$mn->id),'sort_by'=>'urutan'))->result();
                if(count($submenu) > 0){
                    foreach($submenu as $sm){
                        $akses = get_cek_akses( $this->tbl_user_akses , $user->id_group , $sm->id );
                        if(isset($akses->act_view) && $akses->act_view > 0){
                            $submenu2 = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$sm->id),'sort_by'=>'urutan'))->result();
                            if(count($submenu2) > 0){
                                foreach($submenu2 as $sm2){
                                    $akses = get_cek_akses( $this->tbl_user_akses , $user->id_group , $sm2->id );
                                    if(isset($akses->act_view) && $akses->act_view > 0){
                                        redirect($mn->target . '/' . $sm2->target);
                                        exit;
                                    }
                                }
                            } else {
                                redirect($mn->target . '/' . $sm->target);
                                exit;
                            }
                        }
                    }
                }else{
                    redirect($mn->target);
                    exit;
                }
            }
        }
        view('errors/000');
    }
    
    function redirect_submenu(){
        $segment    = (uri_segment(2)) ? uri_segment(2) : uri_segment(1);
        $user       = get_data($this->tbl_user,array('where_array'=>array('id'=>$this->session->userdata('id'))))->row();
        if(uri_segment(2)) {
            $menu       = get_data($this->tbl_menu,array('where_array'=>array('target'=>$segment)))->row();
            if(isset($menu->id)) {
                $parent     = get_data($this->tbl_menu,array('where_array'=>array('id'=>$menu->parent_id)))->row();
                $submenu    = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$menu->id),'sort_by'=>'urutan'))->result();
                if(count($submenu) > 0){
                    foreach($submenu as $sm){
                        $akses = get_cek_akses( $this->tbl_user_akses , $user->id_group , $sm->id );
                        if(isset($akses->act_view) && $akses->act_view > 0){
                            redirect($parent->target . '/' . $sm->target);
                            exit;
                        }
                    }
                }
            }
        } else {
            $menu       = get_data($this->tbl_menu,array('where_array'=>array('target'=>$segment)))->row();
            if(isset($menu->id)) {
                $submenu    = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$menu->id),'sort_by'=>'urutan'))->result();
                if(count($submenu) > 0){
                    foreach($submenu as $sm){
                        $akses = get_cek_akses( $this->tbl_user_akses , $user->id_group , $sm->id );
                        if(isset($akses->act_view) && $akses->act_view > 0){
                            $submenu2   = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$sm->id),'sort_by'=>'urutan'))->result();
                            if(count($submenu2) > 0) {
                                foreach($submenu as $sm2){
                                    $akses = get_cek_akses( $this->tbl_user_akses , $user->id_group , $sm2->id );
                                    if(isset($akses->act_view) && $akses->act_view > 0){
                                        redirect($menu->target . '/' . $sm2->target);
                                        exit;
                                    }
                                }
                            } else {
                                redirect($menu->target . '/' . $sm->target);
                                exit;
                            }
                        }
                    }
                }
            }            
        }
        view('errors/403');
    }
    
    function get_file($folder="",$extention=TRUE){
		$dir    = getcwd().'/'.$folder;
		$files 	= scandir($dir);
	
		$data = array();
		foreach( $files as $f ){
			if( ( $f != "." ) && ( $f != ".." ) && (!is_dir($dir.'/'.$f))){
			    if($extention)
                    $data[] = $f;
			    else{
			        $exp = explode('.',$f);
			        if(isset($exp[count($exp)-2]))
    			        $data[] = $exp[count($exp)-2];
			    }
            }
		}
		return $data;
	}
    
    function enkripsi($input) {
        $this->load->library('encrypt');
        $enc_username=$this->encrypt->encode($input);
        return str_replace(array('+', '/', '='), array('-', '_', '4l154'), $enc_username);
    }

    function dekripsi($input) {
        $this->load->library('encrypt');
        $dec_username=str_replace(array('-', '_', '4l154'), array('+', '/', '='), $input);
        return $this->encrypt->decode($dec_username);
    }
    
    function get_dec($param) {
    	$p = $this->dekripsi($this->input->get($param));
    	$exp = explode('___',$p);
    	return $exp[count($exp)-1];
    }

    function readCSV($csvFile){
    	$file  = fopen($csvFile, 'r');
    	while (!feof($file) ) {
    		$data[] = fgetcsv($file, 1024);
    	}
    	fclose($file);
    	return $data;
    }
       
}