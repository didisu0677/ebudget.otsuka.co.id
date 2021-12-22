<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class b_expenses extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['css']               = 'templates/css/jquery.autocomplete.css';
	    $data['js']                = array(
	        'templates/js/jquery.autocomplete.min.js',
	        'templates/js/applications/budget/b_expenses.js'
	    );
	    
	  if(count($data['kode_divisi']) == 0) {
	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    }
	    
	    $data['branch']        = get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
	    
	    $data['datatable']         = 'budget/b_expenses/data';
	    
	    
	    view(':budget/b_expenses/content',$data,$data['access']['view']);
	}
	
	function data($tahun="",$kode_branch="",$kode_divisi="") {
	    $access    = $this->get_access();
	    $dt        = $this->session->userdata('dt');
	    $view      = "";
	    if($access['edit']) {
	        $view  = 'modal';
	    }
	    
	    
	    
	    $period    = lang('lbl_'.strtolower(date('F',strtotime(post('bulan'))))).' ';
	    $v         = '';
	    
	    
	    if(table_exists($this->tbl_glaccount.'_'.$tahun))  {
	    
    	    $v1 = 'FORMAT(sum(`b`.`bc_debit` - `b`.`bc_credit`),0) As ytd,
                    ';
    	    $v2 = 'FORMAT((sum(`b`.`bc_debit` - `b`.`bc_credit`)) * 1.2,0) As estimasi
                    ';
    	    
    	    
    	    //$v = 'sum(case when month(`posting_date`)=$bulan then `bc_debit` - `bc_credit` end) As tMontn,
            //        sum(case when month(`posting_date`)=2 then `bc_debit` - `bc_credit` end) As Feb,
            //        sum(case when month(`posting_date`)=3 then `bc_debit` - `bc_credit` end) As Mar,
            //        sum(case when month(`posting_date`)=4 then `bc_debit` - `bc_credit` end) As Apr,
            //        sum(case when month(`posting_date`)=5 then `bc_debit` - `bc_credit` end) As may,
            //        sum(case when month(`posting_date`)=6 then `bc_debit` - `bc_credit` end) As Jun,
            //        sum(case when month(`posting_date`)=7 then `bc_debit` - `bc_credit` end) As Jul,
            //        sum(case when month(`posting_date`)=8 then `bc_debit` - `bc_credit` end) As Aug,
            //       sum(case when month(`posting_date`)=9 then `bc_debit` - `bc_credit` end) As Sep,
            //        sum(case when month(`posting_date`)=10 then `bc_debit` - `bc_credit` end) As Oct,
            //        sum(case when month(`posting_date`)=11 then `bc_debit` - `bc_credit` end) As Nov,
            //        sum(case when month(`posting_date`)=12 then `bc_debit` - `bc_credit` end) As Dec1
            //        ';
    	    
    	  //  for($i=1;$i<=date('m');$i++) {
    	  //     $v     .= ($view == "qty") ? ',qty_'.sprintf('%02d',$i) : ',FORMAT(val_'.sprintf('%02d',$i).',0) AS v_'.sprintf('%02d',$i);
    	  //  }
    	    
    	    $this->datatables->select('b.id AS id, a.acctmfg1 ,a.acctname,' .$v1.$v2.','.'0 as bgt,0 as over,0 as incr,
                    c.budget01 as jan,c.budget02 as feb,c.budget03 as mar,c.budget04 as apr,c.budget05 as may,c.budget06 as jun,
                    c.budget07 as jul,c.budget08 as aug,c.budget09 as sep,c.budget10 as oct,c.budget11 as nov,c.budget12 as des,
                    c.total_budget as total')
    	    ->from($this->tbl_account.' a')
    	    ->join($this->tbl_glaccount.'_'.$tahun.' b','trim(a.acctmfg1) = trim(b.gl_account)','LEFT')
    	    ->join($this->tbl_mbudget.'_'.$tahun.' c','trim(b.acctmfg1)+b.cost_center+b.entity = trim(c.gl_account) + c.cost_center + c.entity','LEFT')
    	    ->group_by('a.acctmfg1, a.acctmfg1 ,a.acctname');
       	    
    	//    if($tahun) $this->datatables->where('year(b.posting_date)',$tahun);
    	    
    	    if($kode_branch) {
    	        $this->datatables->where('b.entity',$kode_branch);
    	    } 
    	    
    	    if($kode_divisi) {
    	        $this->datatables->where('b.cost_center',$kode_divisi);
    	    }
    
    	    
    
    //	    if($tahun) $this->datatables->where('month(b.posting_date)',$bulan);
    	    
    	    
    	    if($access['edit']) {   
    	        $this->datatables->add_column('action',get_buttons('$1',false,false,$view),'id',false);
    //	        $this->datatables->add_column('action',get_buttons('$1||$2||$3||$4||',false,false,'modal'),'id',false);
    	    } else {
    	        $this->datatables->add_column('action','','id',false);
    	    }
    	    echo $this->datatables->generate();
    	} else {
    	    echo $this->datatables->select('acctmfg1')->from($this->tbl_account)->where('acctmfg1','26091992')->generate();
    	}
	}
    
	function autocomplete_account() {
	    $key   = get('query');
	    $k     = explode(':',$key);
	    $kode  = (isset($k[0])) ? $k[0] : "";
	    $name = (isset($k[1])) ? $k[1] : "";
	    $add   = '';
	    

	    if(count($k) > 1) {
	        $sql   = 'SELECT `acctmfg1`, `acctname` FROM `m_account` WHERE (`acctmfg1` LIKE "%'.$kode.'%" AND `acctname` LIKE "%'.$name.'%")'.$add;
	        $query = db_query($sql)->result();
	    } else {
	        $sql   = 'SELECT `acctmfg1`, `acctname` FROM `m_account` WHERE (`acctmfg1` LIKE "%'.$key.'%" OR `acctname` LIKE "%'.$key.'%")'.$add;
	        $query = db_query($sql)->result();
	    }
	    $suggestions = array();
	    foreach($query as $result) {
	        $suggestions[] = array(
	            "value"    => $result->acctmfg1 .':'. $result->acctname,
	            "data"     => $result->acctmfg1
	        );
	    }
	    
	    $this->returnJson(array('suggestions' => $suggestions));
	}
	
	function get_detailbudget() {
	    $acctmfg1  = post('acctmfg1');
	    $entity = post('kode_branch');
	    $cost_center = post('kode_divisi');
	    debug($entity);die;
	//    $sector        = get_data($this->tbl_m_sector,array('where_array'=>array('status'=>1)))->result();
	    $detailbudget      = get_data($this->tbl_detail_account,array('where_array'=>array('acctmfg1'=>$acctmfg1,'entity'=>$entity,'cost_center'=>$cost_center)))->result();
	    echo '<table class="table table-striped table-bordered table-custom">';
	    echo '<thead><tr>';
	    echo '<th width="10px">'.lang('lbl_no').'</th>';
	    echo '<th width="200px">'.lang('lbl_description').'</th>';
	    echo '<th width="80px">'.'Jan'.'</th>';
	    echo '<th width="80px">'.'Feb'.'</th>';
	    echo '<th width="80px">'.'Mar'.'</th>';
	    echo '<th width="80px">'.'Apr'.'</th>';
	    echo '<th width="80px">'.'may'.'</th>';
	    echo '<th width="80px">'.'Jun'.'</th>';
	    echo '<th width="80px">'.'Jul'.'</th>';
	    echo '<th width="80px">'.'Aug'.'</th>';
	    echo '<th width="80px">'.'Sep'.'</th>';
	    echo '<th width="80px">'.'oct'.'</th>';
	    echo '<th width="80px">'.'Nov'.'</th>';
	    echo '<th width="80px">'.'Dec'.'</th>';
	    echo '<th width="80px">'.'Total ytd'.'</th>';
        
	    debug($detailbudget);die;
	    
	    echo '</tr></thead>';
	    echo '<tbody>';
	    foreach($detailbudget as $p) {
	        echo '<tr>';
	        echo '<td rowspan="'.count($sector).'">'.$p->kode_distributor.'</td>';
	        echo '<td rowspan="'.count($sector).'">'.$p->kode.'</td>';
	        echo '<td rowspan="'.count($sector).'">'.$p->nama.'</td>';
	        $konversi  = get_data($this->tbl_m_konversi_produk,array('where_array'=>array('kode_distributor'=>$p->kode_distributor,'kode_produk'=>$p->kode)))->row();
	        $kon       = (isset($konversi->konversi)) ? $konversi->konversi : "";
	        echo '<td rowspan="'.count($sector).'" class="text-center"><input type="number" class="form-control" name="konversi['.$p->id_produk.']" value="'.$kon.'" min="0" autocomplete="off" /></td>';
	        foreach($sector as $k => $s) {
	            if($k > 0) echo '<tr>';
	            $where = array(
	                'id_pricelist' => $id_pricelist,
	                'id_produk_oi' => $id_produk_oi,
	                'id_produk'    => $p->id_produk,
	                'kode_sector'  => $s->kode
	            );
	            $detail    = get_data($this->tbl_m_pricelist_detail,array('where_array'=>$where))->row();
	            $hjp       = (isset($detail->hjp) && $detail->hjp) ? number_format($detail->hjp,2,'.',',') : "";
	            $hna       = (isset($detail->hna) && $detail->hna) ? number_format($detail->hna,2,'.',',') : "";
	            $tanggal   = (isset($detail->tanggal) && $detail->tanggal != '0000-00-00') ? date('d/m/Y',strtotime($detail->tanggal)) : date('d/m/Y');
	            echo '<td>';
	            echo '<input type="hidden" name="id_produk[]" value="'.$p->id_produk.'" />';
	            echo '<input type="hidden" name="kode_sector[]" value="'.$s->kode.'" />';
	            echo $s->sector;
	            echo '</td>';
	            echo '<td class="text-center">';
	            echo '<input type="text" name="tanggal[]" value="'.$tanggal.'" class="form-control datepicker" autocomplete="off" />';
	            echo '</td>';
	            echo '<td>';
	            echo '<input type="text" name="hjp[]" value="'.$hjp.'" class="form-control text-right money" autocomplete="off" />';
	            echo '</td>';
	            echo '<td>';
	            echo '<input type="text" name="hna[]" value="'.$hna.'" class="form-control text-right money" autocomplete="off" />';
	            echo '</td>';
	            echo '</tr>';
	        }
	    }
	    echo '</tbody>';
	    echo '</table>';
	}
	
	
	function get_data() {
	    $id_user   = $this->session->userdata('id');
	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$id_user)))->row();
	    $whr       = '';
	    $id        = post('id');

	    $table     = $this->tbl_glaccount.'_2017';
	    $data      = get_data($table,array('where_array'=>array('id'=>$id)))->row_array();
	    $sql       = 'SELECT `id` AS `id`, `item_name` FROM `'.$this->tbl_detail_account.'`
	                  WHERE `acctmfg1`="'.$data['gl_account'].'" and `entity`="'.$data['entity'].'" 
                      and `cost_center`="'.$data['cost_center'].'"
                      '.$whr;
	    $employee  = db_query($sql)->result();
	    
	    $data['table']       = $table;
	  //  $data['qty']         = $data['qty'] - $data['bonus'];
	    $data['employee']    = '<option value=""></option>';
	    foreach($employee as $e) {
	        $data['employee'] .= '<option value="'.$e->nip.'">'.$e->nip.' : '.$e->nama.'</option>';
	    }
	    if($data['faktor_kali'] == 1) $data['unit']    = lang('lbl_unit');
	    else $data['unit'] = lang('lbl_box');
	    $this->returnJson($data);
	}
	
	
	function save(){
	    $access             = $this->get_access();
	    $id                 = post('id');
	    $data               = input();
	    unset($data['acctmfg1']);
	    
	    if($data['acctmfg1']){
	        $produk_oi  = get_data($this->tbl_m_produk_oi,array('where_array'=>array('id'=>$data['id_produk_oi'])))->row();
	        $data['kode_produk']    = $produk_oi->kode;
	        $data['nama_produk']    = $produk_oi->nama;
	        $data['kode_divisi']    = $produk_oi->kode_divisi;
	        $data['kode_team']      = $produk_oi->kode_team;
	        $data['last_update']    = date('Y-m-d H:i:s');
	        if($id){
	            if(!$access['edit']) {
	                $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
	                exit;
	            }
	            $save                   = update_data( $this->tbl_m_pricelist ,$data,'id',$id);
	        }else{
	            if(!$access['input']) {
	                $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
	                exit;
	            }
	            $save                   = insert_data( $this->tbl_m_pricelist ,$data);
	            if($save) $id = $save;
	        }
	        if($save){
	            $id_produk      = post('id_produk');
	            $kode_sector    = post('kode_sector');
	            $tanggal        = post('tanggal');
	            $hjp            = post('hjp');
	            $hna            = post('hna');
	            $konversi       = post('konversi');
	            foreach($konversi as $idp => $kon) {
	                $produk = get_data($this->tbl_m_produk,array('where_array'=>array('id'=>$idp)))->row();
	                if($kon) {
	                    $data_konversi = array(
	                        'kode_distributor'  => $produk->kode_distributor,
	                        'kode_produk'       => $produk->kode,
	                        'konversi'          => $kon
	                    );
	                    $check_konversi = get_data($this->tbl_m_konversi_produk,array(
	                        'where_array'   => array(
	                            'kode_distributor'  => $produk->kode_distributor,
	                            'kode_produk'       => $produk->kode
	                        )
	                    ))->row();
	                    if(isset($check_konversi->kode_distributor)) {
	                        update_data($this->tbl_m_konversi_produk,$data_konversi,array(
	                            'kode_distributor'  => $produk->kode_distributor,
	                            'kode_produk'       => $produk->kode
	                        ));
	                    } else {
	                        insert_data($this->tbl_m_konversi_produk,$data_konversi);
	                    }
	                } else {
	                    delete_data($this->tbl_m_konversi_produk,array(
	                        'kode_distributor'  => $produk->kode_distributor,
	                        'kode_produk'       => $produk->kode
	                    ));
	                }
	            }
	            foreach ($id_produk as $i => $ip) {
	                if($hjp[$i] || $hna[$i]) {
	                    $prdk   = get_data($this->tbl_m_produk,array('where_array'=>array('id'=>$ip)))->row();
	                    $data2  = array(
	                        'id_pricelist'      => $id,
	                        'id_produk_oi'      => $data['id_produk_oi'],
	                        'id_produk'         => $ip,
	                        'kode_distributor'  => $prdk->kode_distributor,
	                        'kode_sector'       => $kode_sector[$i],
	                        'tanggal'           => date('Y-m-d',strtotime(str_replace('/', '-', $tanggal[$i]))),
	                        'hjp'               => str_replace(',', '', $hjp[$i]),
	                        'hna'               => str_replace(',', '', $hna[$i]),
	                    );
	                    $where  = $data2;
	                    unset($where['tanggal']);
	                    unset($where['hjp']);
	                    unset($where['hna']);
	                    unset($where['kode_distributor']);
	                    $check  = get_data($this->tbl_m_pricelist_detail,array('where_array'=>$where))->row();
	                    if(isset($check->id_produk)) {
	                        if(strtotime($check->tanggal) <= strtotime($data2['tanggal'])) {
	                            $save2 = update_data($this->tbl_m_pricelist_detail,$data2,$where);
	                        } else $save2 = true;
	                    } else {
	                        $save2 = insert_data($this->tbl_m_pricelist_detail,$data2);
	                    }
	                    if($save2) {
	                        $produk = get_data($this->tbl_m_produk,array('where_array'=>array('id'=>$data2['id_produk'])))->row();
	                        $data3  = array(
	                            'kode_produk'       => $produk->kode,
	                            'kode_distributor'  => $produk->kode_distributor,
	                            'kode_sector'       => $data2['kode_sector'],
	                            'tanggal'           => $data2['tanggal']
	                        );
	                        $arr_check      = $data3;
	                        $data3['hjp']   = $data2['hjp'];
	                        $data3['hna']   = $data2['hna'];
	                        $check          = get_data($this->tbl_m_pricelist_history,array('where_array'=>$arr_check))->row();
	                        if(isset($check->kode_sector)) {
	                            update_data($this->tbl_m_pricelist_history,$data3,$arr_check);
	                        } else {
	                            insert_data($this->tbl_m_pricelist_history,$data3);
	                        }
	                    }
	                } elseif(!$hjp[$i] && !$hna[$i]) {
	                    delete_data($this->tbl_m_pricelist_detail,array(
	                        'id_pricelist'  => $id,
	                        'id_produk_oi'  => $data['id_produk_oi'],
	                        'id_produk'     => $ip,
	                        'kode_sector'   => $kode_sector[$i],
	                        'tanggal'       => date('Y-m-d',strtotime(str_replace('/', '-', $tanggal[$i])))
	                    ));
	                    $produk = get_data($this->tbl_m_produk,array('where_array'=>array('id'=>$ip)))->row();
	                    $delete = delete_data($this->tbl_m_pricelist_history,array(
	                        'kode_produk'       => $produk->kode,
	                        'kode_distributor'  => $produk->kode_distributor,
	                        'kode_sector'       => $kode_sector[$i],
	                        'tanggal'           => date('Y-m-d',strtotime(str_replace('/', '-', $tanggal[$i])))
	                    ));
	                    if($delete) {
	                        $last_price = get_data($this->tbl_m_pricelist_history,array(
	                            'where_array'   =>array(
	                                'kode_produk'       => $produk->kode,
	                                'kode_distributor'  => $produk->kode_distributor,
	                                'kode_sector'       => $kode_sector[$i],
	                            ),
	                            'sort_by'       => 'tanggal',
	                            'sort'          => 'DESC'
	                        ))->row();
	                        if(isset($last_price->kode_produk)) {
	                            $data_detail  = array(
	                                'id_pricelist'      => $id,
	                                'id_produk_oi'      => $data['id_produk_oi'],
	                                'id_produk'         => $ip,
	                                'kode_distributor'  => $last_price->kode_distributor,
	                                'kode_sector'       => $kode_sector[$i],
	                                'tanggal'           => $last_price->tanggal,
	                                'hjp'               => $last_price->hjp,
	                                'hna'               => $last_price->hna,
	                            );
	                            insert_data($this->tbl_m_pricelist_detail,$data_detail);
	                        }
	                    }
	                }
	            }
	            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
	        }else
	            $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
	    }else
	        $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
	}
	
	function import() {
        $file           = post('file');
        $delimiter      = post('delimiter');
        $overwite       = post('overwrite');
        $fl             = basename($file);
        $exp_fl1        = explode('__', $fl);
        $exp_fl2        = explode('.', $exp_fl1[1]);
        $error['name']  = $exp_fl2[0];
        $jml = 0;
        $update = 0;
        $kode_sector    = array();
        if($file) {
            $file  = fopen($file, 'r');
            $last_update    = date('Y-m-d H:i:s');
            $login_id       = $this->session->userdata('id');
            $login_user     = get_data($this->tbl_user,array('where_array'=>array('id'=>$login_id)))->row();
            $i=1;
            while (!feof($file) ) {
                $data   = fgetcsv($file, 1024, $delimiter);
                if(count($data) == 17) {
                    $nip            = (strlen(trim($data[0]," ")) < 5) ? sprintf('%05d',trim($data[0]," ")) : trim($data[0]," ");
                    $employee       = get_data($this->tbl_pegawai,array('where_array'=>array('nip'=>$nip)))->row();
                    if(empty($employee->nip)) {
                        $employee       = new stdClass();
                        $employee->nip  = trim($data[0]," ");
                        $employee->nama = trim($data[1]," ");                    
                    }
                    $product            = get_data($this->tbl_m_produk_oi,array('where_array'=>array('kode'=>trim($data[2],' '))))->row();
                    if(isset($product->kode) && isset($employee->nip)) {
                        $produk         = get_data($this->tbl_m_produk_oi_detail,array('where_array'=>array(
                            'kode_distributor'  => 'MUP',
                            'id_produk_oi'      => $product->id
                        )))->row();
                        if(isset($produk->kode)) {
                            $price          = get_data($this->tbl_m_pricelist_history,array(
                                'where_array'   => array(
                                    'kode_produk'       => $produk->kode,
                                    'kode_distributor'  => 'MUP',
                                    'kode_sector'       => '001',
                                    'tanggal <='        => $data[4].'-01-01'
                                )
                            ))->row();
                        } else {
                            $produk         = get_data($this->tbl_m_produk_oi_detail,array('where_array'=>array(
                                'id_produk_oi'      => $product->id
                            )))->row();
                            if(isset($produk->kode)) {
                                $price          = get_data($this->tbl_m_pricelist_history,array(
                                    'where_array'   => array(
                                        'kode_produk'       => $produk->kode,
                                        'kode_sector'       => '001',
                                        'tanggal <='        => $data[4].'-01-01'
                                    )
                                ))->row();
                            }
                        }
                        $hjp            = (isset($price->hjp)) ? $price->hjp : 0;
                        $organogram     = get_data($this->tbl_history_organogram_detail,array(
                            'where_array'   => array(
                                'kode_team'     => $product->kode_team,
                                'nip'           => $employee->nip,
                                'tanggal <='    => $data[4].'-01-01',
                            ),
                            'sort_by'   => 'tanggal',
                            'sort'      => 'DESC'
                        ))->row();
                        if(isset($organogram->id_branch) && $organogram->id_branch) {
                            $br = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$organogram->id_branch)))->row();
                            if(isset($br->id)) {
                                $id_branch      = $br->id;
                                $kode_branch    = $br->kode;
                                $branch         = $br->branch;
                            } else {
                                $id_branch      = 0;
                                $kode_branch    = '';
                                $branch         = '';
                            }
                        } else {
                            $id_branch      = 0;
                            $kode_branch    = '';
                            $branch         = '';
                        }
                        $record = array(
                            'nip'                   => $employee->nip,
                            'nama'                  => $employee->nama,
                            'kode_produk'           => $product->kode,
                            'produk'                => $product->nama,
                            'kode_group_produk'     => $product->kode_group,
                            'group_produk'          => $product->group_produk,
                            'kode_subgroup_produk'  => $product->kode_subgroup,
                            'subgroup_produk'       => $product->subgroup_produk,
                            'tahun'                 => $data[4],
                            'id_branch'             => $id_branch,
                            'kode_branch'           => $kode_branch,
                            'branch'                => $branch,
                            'last_update'           => $last_update,
                            'imported_id'           => $login_id,
                            'imported_name'         => $login_user->nama,
                            'tipe'                  => 'regular_sector'
                        );
                        for($j=1;$j<=12;$j++) {
                            if(post('harga') == 'kali') {
                                $qty    = ($data[$j+4]) ? $data[$j+4] : 0;
                                $record['qty_'.sprintf('%02d',$j)] = $qty;
                                $record['val_'.sprintf('%02d',$j)] = $qty * $hjp;
                            } else {
                                $target = ($data[$j+4]) ? $data[$j+4] : 0;
                                if(post('import_type') == 'qty') {
                                    $record['qty_'.sprintf('%02d',$j)] = $target;
                                } else {
                                    $record['val_'.sprintf('%02d',$j)] = $target;
                                }
                            }
                        }
                        $record['kode_team']    = $product->kode_team;
                        $record['kode_divisi']  = $product->kode_divisi;
                        $check  = get_data($this->tbl_target_field_force,array('where_array'=>array(
                            'nip'           => $employee->nip,
                            'kode_produk'   => $product->kode,
                            'tahun'         => $data[4]
                        )))->row();
                        if(empty($check->nip)) {
                            $save = insert_data($this->tbl_target_field_force,$record);
                            if($save)
                                $jml += 1;
                        } else {
                            $save = update_data($this->tbl_target_field_force,$record,array(
                                'nip'           => $employee->nip,
                                'kode_produk'   => $product->kode,
                                'tahun'         => $data[4]
                            ));
                            if($save)
                                $update += 1;
                        }
                    } else {
                        if($i == 1) {
                            $data[]             = 'KETERANGAN_ERROR';
                            $error['content'][] = $data;
                        } else {
                            $ket_error          = array();
                            if(empty($product->kode))   $ket_error[]    = 'Produk tidak valid';
                            if(empty($employee->nip))   $ket_error[]    = 'NIP tidak valid';
                            $data[]           = implode(',', $ket_error);
                            $error['content'][] = $data;
                        }
                    }
                } elseif(count($data) > 17) {
                    if($i == 1) {
                        $data[]             = 'KETERANGAN_ERROR';
                        $error['content'][] = $data;                        
                    }
                    if($i==2) {
                        $data[]             = '';
                        $error['content'][] = $data;
                        $_n = ( count($data) - 5 ) / 12;
                        for($j=1;$j<=$_n;$j++) {
                            $kode_sector[] = $data[4+$j];
                        }
                    } elseif($i > 2) {
                        $nip            = (strlen(trim($data[0]," ")) < 5) ? sprintf('%05d',trim($data[0]," ")) : trim($data[0]," ");
                        $employee       = get_data($this->tbl_pegawai,array('where_array'=>array('nip'=>$nip)))->row();
                        if(empty($employee->nip)) {
                            $employee       = new stdClass();
                            $employee->nip  = trim($data[0]," ");
                            $employee->nama = trim($data[1]," ");                    
                        }
                        $product            = get_data($this->tbl_m_produk_oi,array('where_array'=>array('kode'=>trim($data[2],' '))))->row();                    
                        if(isset($product->kode) && isset($employee->nip)) {
                            $produk         = get_data($this->tbl_m_produk_oi_detail,array('where_array'=>array(
                                'kode_distributor'  => 'MUP',
                                'id_produk_oi'      => $product->id
                            )))->row();
                            foreach ($kode_sector as $k => $s) {
                                if(isset($produk->kode)) {
                                    $price          = get_data($this->tbl_m_pricelist_detail,array(
                                        'where_array'   => array(
                                            'id_produk_oi'      => $product->id,
                                            'kode_distributor'  => 'MUP',
                                            'kode_sector'       => $s
                                        )
                                    ))->row();
                                }
                                $hjp[$k]        = isset($price->hjp) ? $price->hjp : 0;
                            }
                            $organogram     = get_data($this->tbl_history_organogram_detail,array(
                                'where_array'   => array(
                                    'kode_team'     => $product->kode_team,
                                    'nip'           => $employee->nip,
                                    'tanggal <='    => $data[4].'-01-01',
                                ),
                                'sort_by'   => 'tanggal',
                                'sort'      => 'DESC'
                            ))->row();
                            if(isset($organogram->id_branch) && $organogram->id_branch) {
                                $br = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$organogram->id_branch)))->row();
                                if(isset($br->id)) {
                                    $id_branch      = $br->id;
                                    $kode_branch    = $br->kode;
                                    $branch         = $br->branch;
                                } else {
                                    $id_branch      = 0;
                                    $kode_branch    = '';
                                    $branch         = '';
                                }
                            } else {
                                $id_branch      = 0;
                                $kode_branch    = '';
                                $branch         = '';
                            }
                            $record = array(
                                'nip'                   => $employee->nip,
                                'nama'                  => $employee->nama,
                                'kode_produk'           => $product->kode,
                                'produk'                => $product->nama,
                                'kode_group_produk'     => $product->kode_group,
                                'group_produk'          => $product->group_produk,
                                'kode_subgroup_produk'  => $product->kode_subgroup,
                                'subgroup_produk'       => $product->subgroup_produk,
                                'tahun'                 => $data[4],
                                'id_branch'             => $id_branch,
                                'kode_branch'           => $kode_branch,
                                'branch'                => $branch,
                                'last_update'           => $last_update,
                                'imported_id'           => $login_id,
                                'imported_name'         => $login_user->nama,
                                'tipe'                  => 'each_sector'
                            );
                            for($k=1;$k<=12;$k++) {
                                if(post('harga') == 'kali') {
                                    $qty    = 0;
                                    $val    = 0;
                                    for($j=1;$j<=count($kode_sector);$j++) {
                                        $index  = (5-1) + ((count($kode_sector) * ($k-1)) + $j);
                                        $qty    += $data[$index];
                                        $val    += $data[$index] * $hjp[$j-1];
                                    }
                                    $record['qty_'.sprintf('%02d',$k)] = $qty;
                                    $record['val_'.sprintf('%02d',$k)] = $val;
                                } else {
                                    $target = 0;
                                    for($j=1;$j<=count($kode_sector);$j++) {
                                        $index      = (5-1) + ((count($kode_sector) * ($k-1)) + $j);
                                        $target    += $data[$index];
                                    }
                                    if(post('import_type') == 'qty') {
                                        $record['qty_'.sprintf('%02d',$k)] = $target;
                                    } else {
                                        $record['val_'.sprintf('%02d',$k)] = $target;
                                    }
                                }
                            }
                            $record['kode_team']    = $product->kode_team;
                            $record['kode_divisi']  = $product->kode_divisi;
                            $check  = get_data($this->tbl_target_field_force,array('where_array'=>array(
                                'nip'           => $employee->nip,
                                'kode_produk'   => $product->kode,
                                'tahun'         => $data[4]
                            )))->row();
                            if(empty($check->nip)) {
                                $save = insert_data($this->tbl_target_field_force,$record);
                                if($save)
                                    $jml += 1;
                            } else {
                                $save = update_data($this->tbl_target_field_force,$record,array(
                                    'nip'           => $employee->nip,
                                    'kode_produk'   => $product->kode,
                                    'tahun'         => $data[4]
                                ));
                                if($save)
                                    $update += 1;
                            }
                        } else {
                            $ket_error          = array();
                            if(empty($product->kode))   $ket_error[]    = 'Produk tidak valid';
                            if(empty($employee->nip))   $ket_error[]    = 'NIP tidak valid';
                            $data[]           = implode(',', $ket_error);
                            $error['content'][] = $data;
                        }
                    }
                }
                $i++;
            }
            $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('dokumen'));
            $this->session->set_userdata('mapping_outlet_error',$error);
            if($update)
                $msg    = $jml.' '.lang('msg_data_has_been_saved').', '.$update.' '.lang('msg_data_has_been_updated');
            else
                $msg    = $jml.' '.lang('msg_data_has_been_saved');
            $msg        .= '<br /><br /><a href="transaction/field_forces/download_log_error"><i class="fa fa-caret-right"></i> '.lang('lbl_download_invalid_data').'</a>';
            $this->returnJson(array('status'=>'ok','message'=>$msg));
        } else
            $this->returnJson(array('status'=>'error','message'=>lang('lbl_file_not_uploaded')));
    }
    
    function template($sector="sector") {
        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=template_target.xls");
        header("Content-Transfer-Encoding: binary");
        header("Expires: 0");
        header("Cache-Control: must-revalidate");
        header("Pragma: public");
        echo '<table border="1"><thead>';
        if($sector == 'regular') {
            echo '<tr>';
            echo '<th align="right">NIP</th>';
            echo '<th align="right">NAMA</th>';
            echo '<th align="right">KODE_PRODUK</th>';
            echo '<th align="right">PRODUK</th>';
            echo '<th align="right">TAHUN</th>';
            for($i=1;$i<=12;$i++) {
                echo '<th>'.strtoupper(date('M',strtotime('2000-'.$i.'-01'))).'</th>';
            }
            echo '</tr>';
        } else {
            $sector = get_data($this->tbl_m_sector,array('where_array'=>array('status'=>1)))->result();
            echo '<tr>';
            echo '<th align="left" rowspan="2">NIP</th>';
            echo '<th align="left" rowspan="2">NAMA</th>';
            echo '<th align="left" rowspan="2">KODE_PRODUK</th>';
            echo '<th align="left" rowspan="2">PRODUK</th>';
            echo '<th align="left" rowspan="2">TAHUN</th>';
            for($i=1;$i<=12;$i++) {
                echo '<th colspan="'.count($sector).'">'.strtoupper(date('M',strtotime('2000-'.$i.'-01'))).'</th>';
            }
            echo '</tr>';
            echo '<tr>';
            for($i=1;$i<=12;$i++) {
                foreach($sector as $s) {
                    echo '<th  style="mso-number-format:\'\@\'">'.$s->kode.'</th>';
                }
            }            
            echo '</tr>';
        }
        echo '</thead></table>';
    }
    
    function download_log_error() {
        $this->deleteDir(FCPATH . "userdata/temp/log_field_forces");
        $oldmask = umask(0);
        mkdir(FCPATH . "userdata/temp/log_field_forces",0777);
        umask($oldmask);
        $error      = $this->session->userdata('mapping_outlet_error');
        $filename   = "userdata/temp/log_field_forces/".$error['name'].'_error';
        $fp         = fopen($filename.'.csv', 'w');
        foreach ($error['content'] as $fields) {
            fputcsv($fp, $fields);
        }
        fclose($fp);
        $this->load->helper('download');
        force_download($error['name'].'_error.csv',file_get_contents($filename.'.csv'));
    }
    
    function reset_target() {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $target     = get_data($this->tbl_target_field_force)->result();
        foreach($target as $t) {
            $produk   = get_data($this->tbl_m_produk_oi,array('where_array'=>array('kode'=>$t->kode_produk)))->row();
            if(isset($produk->kode)) {
                $organogram     = get_data($this->tbl_history_organogram_detail,array(
                    'where_array'   => array(
                        'kode_team'     => $produk->kode_team,
                        'nip'           => $t->nip,
                        'tanggal <='    => $t->tahun.'-01-01',
                    ),
                    'sort_by'   => 'tanggal',
                    'sort'      => 'DESC'
                ))->row();
                if(isset($organogram->id_branch) && $organogram->id_branch) {
                    $br = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$organogram->id_branch)))->row();
                    if(isset($br->id)) {
                        $id_branch      = $br->id;
                        $kode_branch    = $br->kode;
                        $branch         = $br->branch;
                    } else {
                        $id_branch      = 0;
                        $kode_branch    = '';
                        $branch         = '';
                    }
                } else {
                    $id_branch      = 0;
                    $kode_branch    = '';
                    $branch         = '';
                }
                $data_update    = array(
                    'kode_team'             => $produk->kode_team,
                    'kode_divisi'           => $produk->kode_divisi,
                    'kode_group_produk'     => $produk->kode_group,
                    'group_produk'          => $produk->group_produk,
                    'kode_subgroup_produk'  => $produk->kode_subgroup,
                    'subgroup_produk'       => $produk->subgroup_produk,
                    'id_branch'             => $id_branch,
                    'kode_branch'           => $kode_branch,
                    'branch'                => $branch
                );
                update_data($this->tbl_target_field_force,$data_update,array(
                    'nip'           => $t->nip,
                    'kode_produk'   => $t->kode_produk,
                    'tahun'         => $t->tahun
                ));
            }
        }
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