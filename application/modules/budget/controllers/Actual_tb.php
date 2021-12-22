<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Actual_tb extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/budget/actual_tb.js'
	    );
	    
	    if(count($data['kode_team']) == 0) {
	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    }
	    else {
	        //	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('noaccount'=>$kode_divisi,'status'=>1)))->result();
	        $data['divisi']          = get_data($this->tbl_divisi,array('field_in'=>'noaccount','array_in'=>$data['kode_team'],'where_array'=>array('status'=>1)))->result();
	        
	    }
	    
//	    if(count($data['acctmfg1']) == 0) {
	        $data['gl_account']          = get_data($this->tbl_account,array('where_array'=>array('status'=>1)))->result();
//	    } else {
//	        $data['gl_account']          = get_data($this->tbl_account,array('field_in'=>'acctmfg1','array_in'=>$data['acctmfg1'],'where_array'=>array('status'=>1)))->result();
//	    }

	    if(count($data['id_branch']) == 0) {
	            $data['branch']= get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
	        }
	    else {
	            $data['branch']          = get_data($this->tbl_m_branch,array('field_in'=>'id','array_in'=>$data['id_branch'],'where_array'=>array('status'=>1)))->result();
	        }
	        
	    $data['datatable']         = 'budget/actual_tb/data';
	    
	    view(':budget/actual_tb/content',$data,$data['access']['view']);
	}
	
	function data($tahun="",$kode_divisi="",$acctmfg1="") {
	    $access    = $this->get_access();
	    $dt        = $this->session->userdata('dt');

	    if(table_exists($this->tbl_trial_balance.'_'.$tahun))  {
	        
    	    $this->datatables->select('a.id,a.gl_account,a.cost_center,a.cost_center_name,a.sub_account,a.sub_account_name,format(a.end_balance,0)')
    	    ->from($this->tbl_trial_balance.'_'.$tahun. ' a');

      	    
    	    if($kode_divisi) {
    	        $this->datatables->where('cost_center',$kode_divisi);
    	    }
    	        
    	    if($acctmfg1){
    	        $this->datatables->where('gl_account',$acctmfg1);
            }
    	    
    
    	    echo $this->datatables->generate();
	    }
	    else {
	        echo $this->datatables->select('acctmfg1')->from($this->tbl_account)->where('acctmfg1','26091992')->generate();
	    }
	}
    
	function import() {
	    $access            = $this->get_access();
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');

	    
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    $tahun          = post('tahun');
	    $file           = post('file');
        $delimiter      = post('delimiter');
        $overwite       = post('overwrite');
        $jml = 0;
        $update = 0;
        $last_update    = date('Y-m-d H:i:s');

        
        if($file) {
            $file  = fopen($file, 'r');
            while (!feof($file) ) {
                $login_id       = $this->session->userdata('id');

                $login_user     = get_data($this->tbl_user,array('where_array'=>array('id'=>$login_id)))->row();
                $data = fgetcsv($file, 1024, $delimiter);
                                               
                if($data[0] && $data[0] != '..') {
                    $record = array(
                        'gl_account'                     => trim($data[0]," "),
                        'cost_center'                    => trim($data[1]," "),
                        'sub_account'                    => trim($data[2]," "),
                        'end_balance'                    => str_replace(',','', trim($data[3]," ")),
                        'imported_id'                    => $login_id ,
                        'import_name'                    => $login_user->nama        
                    );          
                    
                    $ccname ="";
                    $checkcc  = get_data($this->tbl_divisi,array(
                        'where_array'=>array(
                            'noaccount'               => $record['cost_center']
                        )
                    ))->row();
                    
                    if($checkcc){
                        $ccname = $checkcc ->keterangan;
                    }
                    
                    $record['cost_center_name'] = $ccname;
                    
                    $saname ="";
                    $sbisunit ="";
                    $checksa  = get_data($this->tbl_subaccount,array(
                        'where_array'=>array(
                            'subaccount_code'               => $record['sub_account']
                        )
                    ))->row();
                    
                    if($checksa){
                        $saname = $checksa ->subaccount_desc;
                    }
                    
                    $checkbu  = get_data($this->tbl_divisi,array(
                        'where_array'=>array(
                            'noaccount'               => $record['cost_center']
                        )
                    ))->row();
                        
                    if($checkbu){
                        $sbisunit = $checkbu ->bisunit;
                    }
                    
                    $record['sub_account_name'] = $saname;
                    $record['bisunit'] = $sbisunit;
                    
                    $check  = get_data($this->tbl_trial_balance.'_'.$tahun,array(
                        'where_array'=>array(
                            'gl_account'                => $record['gl_account'],
                            'cost_center'               => $record['cost_center'],
                            'sub_account'               => $record['sub_account'],
                            'end_balance'               => str_replace(',','', $record['end_balance']), 

                        )
                    ))->row();
                
                    
                    
                    if(empty($check->id)) {
                        $save = insert_data($this->tbl_trial_balance.'_'.$tahun,$record);
                        if($save)
                            $jml += 1;
                    } else {
                        if(isset($overwrite) && $overwrite) {
                            $save = update_data($this->tbl_trial_balance.'_'.$tahun,$record,array('id'=>$check->id));
                            if($save)
                                $update += 1;
                        }
                    }
                    
   
                }
            }
        //    $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('dokumen'));
            if(isset($overwrite) && $overwrite)
                $this->returnJson(array('status'=>'ok','message'=>$jml.' '.lang('msg_data_has_been_saved').', '.$update.' '.lang('msg_data_has_been_updated')));
                else
                    $this->returnJson(array('status'=>'ok','message'=>$jml.' '.lang('msg_data_has_been_saved')));
        } else
            $this->returnJson(array('status'=>'error','message'=>lang('lbl_file_not_uploaded')));
	}
    
    
    function download_log_error() {
        $this->deleteDir(FCPATH . "userdata/temp/log_actual_tb");
        $oldmask = umask(0);
        mkdir(FCPATH . "userdata/temp/log_actual_tb",0777);
        umask($oldmask);
        $error      = $this->session->userdata('actual_tb');
        $filename   = "userdata/temp/log_actual_tb/".$error['name'].'_error';
        $fp         = fopen($filename.'.csv', 'w');
        foreach ($error['content'] as $fields) {
            fputcsv($fp, $fields);
        }
        fclose($fp);
        $this->load->helper('download');
        force_download($error['name'].'_error.csv',file_get_contents($filename.'.csv'));
    }
    
      
    function export() {
    	ini_set('memory_limit', '-1');
    	$dt                = $this->session->userdata('dt');
    	$tabel             = $this->tbl_transaksi.'_'.get('tahun').get('bulan');
    	$kode_team         = get('team');
    	$kode_group_produk = get('group_produk');
    	$view              = get('view');
    	if(table_exists($tabel)) {
    		$arr   = array(
    				'select'           => 'id,facno,type,tanggal,kode_distributor,distributor,kode_branch,branch,area,kode_group_outlet,group_outlet,kode_outlet,kode_outlet,outlet,
    	            alamat_outlet,kode_produk,produk,kode_sector,sector,kode_region,region,nip,nama,qty,bonus,FORMAT(hjp,0) AS hjp',
    				'where_array'      => array(
    						'parent_id'    => 0,
    						'missing_facno'=> 0
    				)
    		);
    		if($view) {
    			$arr['where_field']                = 'nip IS NOT NULL';
    			$arr['where_array']['nip !=']    = 'APKS';
    		}
    		if($kode_group_produk) {
    			$arr['where_array']['kode_group_produk'] = $kode_group_produk;
    		}
    		if($kode_team) {
    			$arr['where_array']['kode_team'] = $kode_team;
    		} else {
    			if(count($dt['kode_team']) > 0)
    				$arr['where_in']['kode_team'] = $dt['kode_team'];
    		}
    		$data  = get_data($tabel.' a',$arr)->result();
    
    		$this->deleteDir(FCPATH . "userdata/temp/log_sync");
    		$oldmask = umask(0);
    		mkdir(FCPATH . "userdata/temp/log_sync",0777);
    		umask($oldmask);
    		$file_name = $kode_team ? 'ROW_DATA_'.$kode_team.get('tahun').get('bulan') : 'ROW_DATA_'.get('tahun').get('bulan');
    		$filename  = "userdata/temp/log_sync/".$file_name;
    		$fp        = fopen($filename.'.csv', 'w');
    		$header    = array(
    				'FACNO','TYPE','TANGGAL','KODE_DISTRIBUTOR','DISTRIBUTOR','KODE_BRANCH','BRANCH','AREA','KODE_GROUP_OUTLET','GROUP_OUTLET',
    				'KODE_OUTLET','OUTLET','ALAMAT','KODE_PRODUK','PRODUK','KODE_SECTOR','SECTOR','KODE_REGION','REGION','NIP','NAMA','QTY','BONUS','HARGA'
    		);
    		fputcsv($fp, $header);
    		foreach ($data as $d) {
    			$field = array(
    					$d->facno,$d->type,$d->tanggal,$d->kode_distributor,$d->distributor,$d->kode_branch,$d->branch,$d->area,$d->kode_group_outlet,$d->group_outlet,
    					$d->kode_outlet,$d->outlet,$d->alamat_outlet,$d->kode_produk,$d->produk,$d->kode_sector,$d->sector,$d->kode_region,$d->region,$d->nip,$d->nama,$d->qty,$d->bonus,$d->hjp
    			);
    			if(substr($d->nama,0,3) == 'EX_') {
    				$field[20] = 'EX_'.$field[20];
    			}
    			fputcsv($fp, $field);
    		}
    		fclose($fp);
    		$this->load->helper('download');
    		force_download($file_name.'.csv',file_get_contents($filename.'.csv'));
    	} else {
    		echo lang('lbl_data_not_found');
    	}
    }
    
    
}