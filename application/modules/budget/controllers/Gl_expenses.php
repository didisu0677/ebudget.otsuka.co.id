<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class gl_expenses extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/budget/gl_expenses.js'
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
	        
	    $data['datatable']         = 'budget/gl_expenses/data';
	    
	    view(':budget/gl_expenses/content',$data,$data['access']['view']);
	}
	
	function data($tahun="",$kode_branch="",$kode_divisi="",$acctmfg1="") {
	    $access    = $this->get_access();
	    $dt        = $this->session->userdata('dt');

	    if(table_exists($this->tbl_glaccount.'_'.$tahun))  {
	        
    	    $this->datatables->select('id,entity,posting_date,gl_account,gl_description,sub_account_code,sub_account_description,cost_center,cost_center_description,description,FORMAT(bc_debit,0),FORMAT(bc_credit,0)')
    	    ->from($this->tbl_glaccount.'_'.$tahun);
    	    
    	    if($tahun) {
    	        $this->datatables->where('year(posting_date)',$tahun);
    	    }
    	    
    	    if($kode_branch) {
    	    	$this->datatables->where('entity',$kode_branch);
    	    } 
    //	    else {
    //	    	if(count($dt['kode_branch']) > 0)
    //	    		$this->datatables->where_in('entity',$dt['kode_branch']);
    //	    }
    	    
    	    if($kode_divisi) {
    	        $this->datatables->where('cost_center',$kode_divisi);
    	    }
    	        
    	    if($acctmfg1){
    	        $this->datatables->where('gl_account',$acctmfg1);
 //   	    } else {
//    	        if(count($dt['acctmfg1']) > 0)
//    	            $this->datatables->where_in('gl_account',$dt['acctmfg1']);
            }
    	    
    
    	    echo $this->datatables->generate();
	    }
	    else {
	        echo $this->datatables->select('acctmfg1')->from($this->tbl_account)->where('acctmfg1','26091992')->generate();
	    }
	}
    
	function import() {
	    $tahun          = post('tahun');
	    $file           = post('file');
        $delimiter      = post('delimiter');
        $overwite       = post('overwrite');
        $jml = 0;
        $update = 0;
        if($file) {
            $file  = fopen($file, 'r');
            while (!feof($file) ) {
                $data = fgetcsv($file, 1024, $delimiter);
                
         //       if($data[10] && $data[10] != '..') {
         //           $d      = explode(' ', $d);
         //           if(count($d) == 2) $d   = $d[0];
         //           $_exp   = explode('-',$d);
         //           if(count($_exp) == 3) {
         //               $d  = date('d-m-Y',strtotime($d));
         //               $_exp   = explode('-',$d);
         //               if($data[10] == 'posting_date') {
         //                   $record[$data[10]]    = $_exp[2].$_exp[1].$_exp[0];
         //               } else {
         //                   $record[$data[10]]    = $_exp[0].'-'.$_exp[1].'-'.$_exp[2];
         //               }
         //           } else {
         //               $d  = str_replace('/', '-', $d);
         //               $_exp   = explode('-',$d);
         //               if($data[10] == 'posting_date') {
         //                   $record[$data[10]]    = $_exp[2].sprintf('%02d',$_exp[0]).sprintf('%02d',$_exp[1]);
         //               } else {
         //                   $record[$data[10]]    = sprintf('%02d',$_exp[1]).'-'.sprintf('%02d',$_exp[0]).'-'.$_exp[2];
         //               }
         //           }
         //       }
                

                $posting_date = (isset($data[1]) && $data[1]) ? date('Y-m-d',strtotime(trim($data[1]," "))) : "";
                $sys_date = (isset($data[18]) && $data[18]) ? date('Y-m-d',strtotime(trim($data[18]," "))) : "";
                
                $y_date = (isset($data[1]) && $data[1]) ? date('Y',strtotime(trim($data[18]," "))) : "";
                $entity = (isset($data[0]) && $data[0]) ? trim($data[0]," ") : "";
                
                if($data[0] && $data[0] != '..') {
                    $record = array(
                        'entity'                     => trim($data[0]," "),
                        'posting_date'               => $posting_date,
                        'daybook_code'               => trim($data[2]," "),
                        'voucher'                    => trim($data[3]," "),
                        'gl_account'                 => trim($data[4]," "),
                        'gl_description'             => trim($data[5]," "),
                        'sub_account_code'           => trim($data[6]," "),
                        'sub_account_description'    => trim($data[7]," "),
                        'cost_center'                => trim($data[8]," "),
                        'cost_center_description'    => trim($data[9]," "),
                        'description'                => trim($data[10]," "),                        
                        'bc_debit'                   => trim($data[11]," "),
                        'bc_credit'                  => trim($data[12]," "),
                        'daybook_description'        => trim($data[13]," "),
                        'year_gl_period'             => trim($data[14]," "),
                        'saf_1'                      => trim($data[15]," "),
                        'posting_description'        => trim($data[16]," "),
                        'project'                    => trim($data[17]," "),
                        'sys_date'                   => $sys_date,
                        'project_description'        => trim($data[19]," "),
                        'saf_2'                      => trim($data[20]," "),
                        'alocation_key'              => trim($data[21]," "),
                        'alocated'                   => trim($data[22]," "),
                        'sc_debit'                   => trim($data[23]," "),
                        'sc_credit'                  => trim($data[24]," "),
                        'tc_debit'                   => trim($data[25]," "),
                        'tc_credit'                  => trim($data[26]," "),
                        'daybook_type1'              => trim($data[27]," "),
                        'gl_type'                    => trim($data[28]," "),
                        'layer_code'                 => trim($data[29]," "),
                        'type'                       => trim($data[30]," "),
                        'external_invoice_reference' => trim($data[31]," "),
                        'third_party'                => trim($data[32]," "),
                        'origin_daybook_code'        => trim($data[33]," "),
                        'origin_daybook_number'      => trim($data[34]," "),
                        'origin_doc'                 => trim($data[35]," "),
                        'origin_pay_type'            => trim($data[36]," "),
                        'origin_ref'                 => trim($data[37]," "),
                        'origin_trans_type'          => trim($data[38]," "),
                        'creator'                    => trim($data[39]," "),
                        'origin_line_no'             => trim($data[40]," "),
                        'is_reversal'                => trim($data[41]," "),
                        'external_origin'            => trim($data[42]," "),
                        'saf_3'                      => trim($data[43]," "),
                        'saf_4'                      => trim($data[44]," "),
                        'saf_5'                      => trim($data[45]," "),
                        'saf_structure_code'         => trim($data[46]," "),
                        'inter_company_code'         => trim($data[47]," "),
                        'daybook_type2'              => trim($data[48]," "),
                        'batch_number'               => trim($data[49]," "),
                        'tc_balance'                 => trim($data[50]," "),
                        'curr'                       => trim($data[51]," "),
                        'bc_balance'                 => trim($data[52]," "),
                        'bc_curr'                    => trim($data[53]," "),
                        'sc_balance'                 => trim($data[54]," "),
                        'sc_curr'                    => trim($data[55]," "),
                        'legal_document'             => trim($data[56]," ")
                        
                    );          
                    
                    $data2  = array(
                        'entity'                    => trim($data[0]," "),
                        'gl_account'                => trim($data[4]," "),
                        'gl_description'            => trim($data[5]," "),
                        'cost_center'               => trim($data[8]," "),
                        'cost_center_description'   => trim($data[13]," ")
                     );
                    
                    
                    $check  = get_data($this->tbl_glaccount.'_'.$tahun,array(
                        'where_array'=>array(
                            'entity'                    => $record['entity'],
                            'posting_date'              => $posting_date,
                            'daybook_code'              => $record['daybook_code'],
                            'voucher'                   => $record['voucher'],
                            'gl_account'                => $record['gl_account'],
                            'sub_account_code'          => $record['sub_account_code'],
                            'cost_center'               => $record['cost_center'],
                            'description'               => $record['description'],
                            'bc_debit'                  => $record['bc_debit'],
                            'bc_credit'                 => $record['bc_credit'],
                            'origin_line_no'            => $record['origin_line_no']
                        )
                    ))->row();
                
                    /* remark sementara
                    for($i=1;$i<=12;$i++) {
                        $total         = 0;
                        
                     //   $jml           = $check->banyak + $r['banyak'];
                     //   $jmls          = $check->banys + $r['banys'];
                            
                        
                        
                        $arr           = array(
                            'select'       => 'year(posting_date) as tahun,entity,gl_account,cost_center',sum(bc_debit-bc_credit),
                            'where_array'  => array(
                                'year(posting_date)'    => $y_date,
                                'entity'                => $record['entity'],
                                'gl_account'            => $record['gl_account'],
                                'cost_center'           => $record['cost_center'],
                                
                            ),
                            'group_by'     => 'year(posting_date) as tahun,entity,gl_account,cost_center',
                            'sort_by'      => 'gl_account'
                        );
                        
                    }
                    
                    */ 
                   
                    if(empty($check->id)) {
                        $save = insert_data($this->tbl_glaccount.'_'.$tahun,$record);
                        if($save)
                            $jml += 1;
                    } else {
                        if(isset($overwrite) && $overwrite) {
                            $save = update_data($this->tbl_glaccount.'_'.$tahun,$record,array('id'=>$check->id));
                            if($save)
                                $update += 1;
                        }
                    }
                    
                    /* remark sementara
                    $check1  = get_data($this->tbl_lstbudget,array(
                        'where_array'=>array(
                            'entity'             => $record['entity'],
                            'gl_account'         => $record['gl_account'],
                            'cost_center'        => $record['cost_center'],
                            'sub_account'        => $record['sub_account_code']
                        )
                    ))->row();
                    
                    if(empty($check1->gl_account) and $entity != "Entity" ) {
                        $save = insert_data($this->tbl_lstbudget,$data2);
                    } else {
                        if(isset($overwrite) && $overwrite) {
                            $save          = update_data(tbl_lstbudget,$data2,array(
                                'entity'        => $check->entity,
                                'gl_account'    => $check->gl_account,
                                'cost_center'   => $check->cost_center,
                                'sub_account'   => $check->sub_account_code
                            ));
                            
                        }
                    }
                    */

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
        $this->deleteDir(FCPATH . "userdata/temp/log_gl_expenses");
        $oldmask = umask(0);
        mkdir(FCPATH . "userdata/temp/log_gl_expenses",0777);
        umask($oldmask);
        $error      = $this->session->userdata('gl_expenses');
        $filename   = "userdata/temp/log_gl_expenses/".$error['name'].'_error';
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