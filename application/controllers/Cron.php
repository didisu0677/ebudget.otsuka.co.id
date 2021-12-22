<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cron extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	
	function tes(){
	    $number = 23;
	    $a = (string) $number;
	    echo $a[1];
	}
	
	function index(){
	    switch_database('apl');
	    $file_sales    = get_data('Sales')->result_array();	     
	    echo count($file_sales);
	    switch_database();
	}
	
	function fix_apks($tahun="",$bulan="") {
	    if($tahun && $bulan) {
	        $table = $this->tbl_transaksi.'_'.$tahun.$bulan;
	    } else {
	        $date      = date('Y-m-d',strtotime('-1 day',strtotime(date('Y-m-d'))));
	        $get_cutoff    = get_data($this->tbl_m_cutoff_period,array(
	            'where_array' => array(
	                'start_date <='    => $date,
	                'end_date >='      => $date
	            )
	        ))->row();
	        if(isset($get_cutoff->tahun)) {
	            $table     = $this->tbl_transaksi.'_'.$get_cutoff->tahun.$get_cutoff->bulan;
	        }
	    }
	    $query = 'UPDATE '.$table.' SET nip_am="",nip_rm="",nip_nsm="",nip_asdir="",nip_bud="" WHERE nip="APKS"';
	    db_query($query);
	}
	
	function apl() {
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    
	    $user_id   = '260992';
	    if(get('tahun') && get('bulan')) {
	        $date      = date('Y-m-d',strtotime('+1 month',strtotime(get('tahun').'-'.get('bulan').'-01')));
	        $date      = date('Y-m-d',strtotime('-1 day',strtotime($date)));
	    } else {
    	    $date      = date('Y-m-d',strtotime('-1 day',strtotime(date('Y-m-d'))));
	    }
	    switch_database('apl');
	    $last_log          = get_data('Sales',array(
	        'select'       => '`LOG_DATE` AS lg',
	        'where_array'  => array(
	            'MONTH(`LOG_DATE`)'    => date('m',strtotime($date))
	        ),
	        'sort_by'      => 'lg',
	        'sort'         => 'DESC',
	        'limit'        => 1
	    ))->row();
	    $lg                = isset($last_log->lg) ? $last_log->lg : '0000-00-00 00:00:00';
	    $file_sales        = get_data('Sales',array(
	        'where_array'  => array(
	            'LOG_DATE' => $lg
	        )
	    ))->result_array();
	    
	    switch_database();
	    $field         = get_field($this->tmp_apl_trx,'name');
	    delete_data($this->tmp_apl_trx,'import_by',$user_id);
	    foreach($file_sales as $fs) {
	        $data  = array();
	        foreach ($field as $f) {
	            if(isset($fs[strtoupper($f)])) {
	                $data[$f] = $f == 'nama_lang' || $f == 'almt_1' ? clean_schar($fs[strtoupper($f)]) : $fs[strtoupper($f)];
	            }
	        }
	        if(count($data) > 0) {
	            $data['import_by'] = $user_id;
	            $data['hrdok']     = date('Ymd',strtotime($data['hrdok']));
	            $data['kddokjdi']  = $data['banyak'] < 0 ? '13' : '08';
	            $data['banyak']    = str_replace(',', '.', $data['banyak']);
	            $check             = get_data($this->tmp_apl_trx,array('where_array'=>array(
	                'kddokjdi'     => $data['kddokjdi'],
	                'nodokjdi'     => $data['nodokjdi'],
	                'hrdok'        => $data['hrdok'],
	                'kode_type'    => $data['kode_type'],
	                'kode_lang'    => $data['kode_lang'],
	                'kodesalur'    => $data['kodesalur'],
	                'kodeprod'     => $data['kodeprod'],
	                'batch'        => $data['batch'],
	                'import_by'    => $user_id    
	            )))->row();
	            if(isset($check->kddokjdi)) {
	                $jml               = $check->banyak + $data['banyak'];
	                $jmls              = $check->prins + $data['prins'];
	                $save              = update_data($this->tmp_apl_trx,array('banyak'=>$jml,'prins'=>$jmls),array(
	                    'kddokjdi'     => $data['kddokjdi'],
	                    'nodokjdi'     => $data['nodokjdi'],
	                    'hrdok'        => $data['hrdok'],
	                    'kode_type'    => $data['kode_type'],
	                    'kode_lang'    => $data['kode_lang'],
	                    'kodesalur'    => $data['kodesalur'],
	                    'kodeprod'     => $data['kodeprod'],
	                    'batch'        => $data['batch'],
	                    'import_by'    => $user_id
	                ));
	            } else {
	                $save               = insert_data($this->tmp_apl_trx,$data);
	            }
	        }
	    }
	    
        $cur_date      = $date;
        $cur_trx       = date('Ym',strtotime($cur_date));
        $last_trx      = date('Ym',strtotime('-1 month',strtotime($cur_date)));
        $next_trx      = date('Ym',strtotime('+1 month',strtotime($cur_date)));
        if(table_exists($this->tbl_transaksi.'_'.$cur_trx)) {
            update_data($this->tbl_transaksi.'_'.$cur_trx,array('missing_facno'=>1),array(
                'kode_distributor' => 'APL',
                'MONTH(tanggal)'   => date('m',strtotime($date)),
                'YEAR(tanggal)'    => date('Y',strtotime($date))
            ));
        }
        if(table_exists($this->tbl_transaksi.'_'.$last_trx)) {
            update_data($this->tbl_transaksi.'_'.$last_trx,array('missing_facno'=>1),array(
                'kode_distributor' => 'APL',
                'MONTH(tanggal)'   => date('m',strtotime($date)),
                'YEAR(tanggal)'    => date('Y',strtotime($date))
            ));
        }
        if(table_exists($this->tbl_transaksi.'_'.$next_trx)) {
            update_data($this->tbl_transaksi.'_'.$next_trx,array('missing_facno'=>1),array(
                'kode_distributor' => 'APL',
                'MONTH(tanggal)'   => date('m',strtotime($date)),
                'YEAR(tanggal)'    => date('Y',strtotime($date))
            ));
        }
	    
	    $dis       = get_data($this->tbl_m_distributor,array('where_array'=>array('kode'=>'APL')))->row();
	    $sector    = get_data($this->tbl_m_sector_kondisi,array('where_array'=>array('kode_distributor'=>'APL'),'sort'=>'ASC','sort_by'=>'prioritas'))->result();
	    $trx_apl   = get_data($this->tmp_apl_trx,array('where_array'=>array('import_by'=>$user_id)))->result();
	    foreach($trx_apl as $t) {
	        // update branch
	        $check_branch  = get_data($this->tbl_m_branch,array('where_array'=>array('kode_distributor'=>'APL','kode'=>$t->kode_comp)))->row();
	        if(empty($check_branch->kode)) {
	            $save_branch = insert_data($this->tbl_m_branch,array(
	                'kode'             => $t->kode_comp,
	                'branch'           => '<new>',
	                'kode_distributor' => 'APL',
	                'distributor'      => $dis->distributor,
	                'status'           => 1
	            ));
	            $branch_oi  = get_data($this->tbl_m_branch_oi,array('select'=>'MAX(RIGHT(kode,6)) AS idmax','sort'=>'DESC'))->row();
	            if(isset($branch_oi->idmax))
	                $ai = $branch_oi->idmax + 1;
	                else $ai = 1;
	                $kode_oi    = 'OI03'.sprintf('%06d',$ai);
	                $save_branch_oi = insert_data($this->tbl_m_branch_oi,array(
	                    'kode'      => $kode_oi,
	                    'branch'    => 'NEW',
	                    'status'    => 1
	                ));
	                if($save_branch_oi) {
	                    $save_branch_oi_detail  = insert_data($this->tbl_m_branch_oi_detail,array(
	                        'id_branch_oi'      => $save_branch_oi,
	                        'id_branch'         => $save_branch,
	                        'kode'              => $t->kode_comp,
	                        'branch'            => '<new>',
	                        'kode_distributor'  => 'APL',
	                        'distributor'       => $dis->distributor,
	                    ));
	                    if($save_branch_oi_detail){
	                        update_data($this->tbl_m_branch,array(
	                            'kode_oi'   => $kode_oi,
	                            'branch_oi' => 'NEW'
	                        ),'id',$save_branch);
	                    }
	                }
	                $check_branch  = get_data($this->tbl_m_branch,array('where_array'=>array('kode_distributor'=>'APL','kode'=>$t->kode_comp)))->row();
	        }
	        // update produk
	        $check_produk  = get_data($this->tbl_m_produk,array('where_array'=>array('kode_distributor'=>'APL','kode'=>$t->kodeprod)))->row();
	        if(empty($check_produk->kode)) {
	            insert_data($this->tbl_m_produk,array(
	                'kode'             => $t->kodeprod,
	                'nama'             => $t->namaprod,
	                'kode_distributor' => 'APL',
	                'distributor'      => $dis->distributor,
	                'status'           => 1
	            ));
	        }
	        // update outlet group
	        $check_otgroup = get_data($this->tbl_m_outlet_group,array('where_array'=>array('kode_distributor'=>'APL','kode'=>$t->kode_type)))->row();
	        if(empty($check_otgroup->kode)) {
	            insert_data($this->tbl_m_outlet_group,array(
	                'kode'             => $t->kode_type,
	                'keterangan'       => '<new>',
	                'kode_distributor' => 'APL',
	                'distributor'      => $dis->distributor,
	                'status'           => 1
	            ));
	        }
	        // update outlet
	        $check_outlet  = get_data($this->tbl_m_outlet,array(
	            'where_array'  => array(
	                'kode_distributor' => 'APL',
	                'kode_group'       => $t->kode_type,
	                'kode_branch'      => $t->kode_comp,
	                'area'             => $t->kode_kota,
	                'kode'             => $t->kode_lang
	            )
	        ))->row();
	        if(empty($check_outlet->kode)) {
	            $ot_branch     = (isset($check_branch->kode)) ? $check_branch->branch : '<new>';
	            $ot_group      = (isset($check_otgroup->kode)) ? $check_otgroup->keterangan : '<new>';
	            $save_outlet = insert_data($this->tbl_m_outlet,array(
	                'kode_distributor' => 'APL',
	                'distributor'      => $dis->distributor,
	                'kode_branch'      => $t->kode_comp,
	                'branch'           => $ot_branch,
	                'kode_group'       => $t->kode_type,
	                'group_outlet'     => $ot_group,
	                'area'             => $t->kode_kota,
	                'kode'             => $t->kode_lang,
	                'outlet'           => $t->nama_lang,
	                'alamat'           => $t->almt_1,
	                'status'           => 1
	            ));
	            $branch_oi_detail = get_data($this->tbl_m_branch_oi_detail,array('where_array'=>array(
	                'kode'              => $t->kode_comp,
	                'kode_distributor'  => 'APL'
	            )))->row();
	            if(isset($branch_oi_detail->id_branch_oi)) {
	                $branch_oi  = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$branch_oi_detail->id_branch_oi)))->row();
	                if(isset($branch_oi->id)) {
	                    $check_by_name  = get_data($this->tbl_m_outlet_oi,array('where_array'=>array(
	                        'outlet'        => strtoupper($t->nama_lang),
	                        'alamat'        => strtoupper($t->almt_1),
	                        'id_branch_oi'  => $branch_oi->id
	                    )))->row();
	                    if(isset($check_by_name->id)) {
	                        $save_outlet_oi_detail  = insert_data($this->tbl_m_outlet_oi_detail,array(
	                            'id_outlet_oi'      => $check_by_name->id,
	                            'id_outlet'         => $save_outlet,
	                            'kode'              => $t->kode_lang,
	                            'outlet'            => $t->nama_lang,
	                            'alamat'            => $t->almt_1,
	                            'kode_distributor'  => 'APL',
	                            'distributor'       => $dis->distributor,
	                            'kode_branch'       => $t->kode_comp,
	                            'branch'            => $ot_branch,
	                        ));
	                        if($save_outlet_oi_detail){
	                            update_data($this->tbl_m_outlet,array(
	                                'kode_oi'   => $check_by_name->kode,
	                                'outlet_oi' => $check_by_name->outlet
	                            ),'id',$save_outlet);
	                        }
	                    } else {
	                        $outlet_oi  = get_data($this->tbl_m_outlet_oi,array('select'=>'MAX(RIGHT(kode,6)) AS idmax','sort'=>'DESC'))->row();
	                        if(isset($outlet_oi->idmax))
	                            $ai = $outlet_oi->idmax + 1;
	                            else $ai = 1;
	                            $kode_oi           = 'OI01'.sprintf('%06d',$ai);
	                            $save_outlet_oi    = insert_data($this->tbl_m_outlet_oi,array(
	                                'kode'              => $kode_oi,
	                                'outlet'            => strtoupper($t->nama_lang),
	                                'alamat'            => strtoupper($t->almt_1),
	                                'id_branch_oi'      => $branch_oi->id,
	                                'kode_branch_oi'    => $branch_oi->kode,
	                                'branch_oi'         => $branch_oi->branch,
	                                'status'            => 1
	                            ));
	                            if($save_outlet_oi) {
	                                $save_outlet_oi_detail  = insert_data($this->tbl_m_outlet_oi_detail,array(
	                                    'id_outlet_oi'      => $save_outlet_oi,
	                                    'id_outlet'         => $save_outlet,
	                                    'kode'              => $t->kode_lang,
	                                    'outlet'            => $t->nama_lang,
	                                    'alamat'            => $t->almt_1,
	                                    'kode_distributor'  => 'APL',
	                                    'distributor'       => $dis->distributor,
	                                    'kode_branch'       => $t->kode_comp,
	                                    'branch'            => $ot_branch,
	                                ));
	                                if($save_outlet_oi_detail){
	                                    update_data($this->tbl_m_outlet,array(
	                                        'kode_oi'   => $kode_oi,
	                                        'outlet_oi' => strtoupper($t->nama_lang)
	                                    ),'id',$save_outlet);
	                                }
	                            }
	                    }
	                }
	            }
	            $check_outlet  = get_data($this->tbl_m_outlet,array(
	                'where_array'  => array(
	                    'kode_distributor' => 'APL',
	                    'kode_group'       => $t->kode_type,
	                    'kode_branch'      => $t->kode_comp,
	                    'area'             => $t->kode_kota,
	                    'kode'             => $t->kode_lang
	                )
	            ))->row();
	        }
	        // update transaksi
	        $trx_year      = substr($t->hrdok,0,4);
	        $trx_month     = substr($t->hrdok,4,2);
	        $trx_day       = substr($t->hrdok,6,2);
	        $edate         = date('Y-m-d',strtotime(str_replace('/', '-', $t->tglexp)));
	        $get_cutoff    = get_data($this->tbl_m_cutoff_period,array(
	            'where_array' => array(
	                'start_date <='    => $trx_year.'-'.$trx_month.'-'.$trx_day,
	                'end_date >='      => $trx_year.'-'.$trx_month.'-'.$trx_day
	            )
	        ))->row();
	        if(isset($get_cutoff->tahun)) {
	            $table     = $this->tbl_transaksi.'_'.$get_cutoff->tahun.$get_cutoff->bulan;
	            $tbl_month = $get_cutoff->bulan;
	            $tbl_year  = $get_cutoff->tahun;
	        } else {
	            $table     = $this->tbl_transaksi.'_'.$trx_year.$trx_month;
	            $tbl_month = $trx_month;
	            $tbl_year  = $trx_year;
	        }
	        if(!table_exists($table)) {
	            $this->create_tbl_transaction($tbl_year,$tbl_month);
	        }
	        $check_trx = get_data($table,array(
	            'where_array' => array(
	                'kode_distributor'     => 'APL',
	                'type'                 => $t->kddokjdi,
	                'facno'                => $t->nodokjdi,
	                'tanggal'              => $trx_year.'-'.$trx_month.'-'.$trx_day,
	                'kode_produk'          => $t->kodeprod,
	                'kode_branch'          => $t->kode_comp,
	                'kode_group_outlet'    => $t->kode_type,
	                'kode_outlet'          => $t->kode_lang,
	                'batch'                => $t->batch,
	                'parent_id'            => 0
	            )
	        ))->row();
	        if(empty($check_trx->id)) {
	            $product       = get_data($this->tbl_m_produk,array('where_array'=>array('kode_distributor'=>'APL','kode'=>$t->kodeprod)))->row();
	            $konversi      = get_data($this->tbl_m_konversi_produk,array('where_array'=>array('kode_distributor'=>'APL','kode_produk'=>$t->kodeprod)))->row();
	            $data          = array(
	                'kode_distributor'         => 'APL',
	                'distributor'              => $dis->distributor,
	                'type'                     => $t->kddokjdi,
	                'facno'                    => $t->nodokjdi,
	                'tanggal'                  => $trx_year.'-'.$trx_month.'-'.$trx_day,
	                'area'                     => $t->kode_kota,
	                'qty'                      => $t->banyak,
	                'harga'                    => str_replace(',','',$t->harga),
	                'tanggal_expired'          => $edate,
	                'kode_salur'               => $t->kodesalur,
	                'batch'                    => $t->batch,
	                'bonus'                    => $t->prins
	            );
	            if($t->tot1) {
	                $data['prsnpot']           = (($t->prinpnel + $t->prinxtra) / $t->tot1) * 100;
	            }
	            if(isset($check_outlet->id)) {
	                $map_ot_oi     = get_data($this->tbl_m_outlet_oi_detail,array('where_array'=>array('id_outlet'=>$check_outlet->id)))->row();
	                if(isset($map_ot_oi->id_outlet_oi)) {
	                    $ot_oi     = get_data($this->tbl_m_outlet_oi,array('where_array'=>array('id'=>$map_ot_oi->id_outlet_oi)))->row();
	                    if(isset($ot_oi->id)) {
	                        $data['kode_outlet_oi']    = $ot_oi->kode;
	                        $data['outlet_oi']         = $ot_oi->outlet;
	                        $data['alamat_outlet_oi']  = $ot_oi->alamat;
	                    }
	                }
	            }
	            $map_br_oi     = get_data($this->tbl_m_branch_oi_detail,array(
	                'where_array'  => array(
	                    'kode'             => $t->kode_comp,
	                    'kode_distributor' => 'APL'
	                )
	            ))->row();
	            if(isset($map_br_oi->id_branch_oi)) {
	                $br_oi     = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$map_br_oi->id_branch_oi)))->row();
	                if(isset($br_oi->id)) {
	                    $data['id_branch_oi']      = $br_oi->id;
	                    $data['kode_branch_oi']    = $br_oi->kode;
	                    $data['branch_oi']         = $br_oi->branch;
	                }
	            }
	            if(isset($product->id)) {
	                $map_prod_oi   = get_data($this->tbl_m_produk_oi_detail,array('where_array'=>array('id_produk'=>$product->id)))->row();
	                if(isset($map_prod_oi->id_produk_oi)) {
	                    $prod_oi   = get_data($this->tbl_m_produk_oi,array('where_array'=>array('id'=>$map_prod_oi->id_produk_oi)))->row();
	                    if(isset($prod_oi->id)) {
	                        $data['kode_produk_oi']    = $prod_oi->kode;
	                        $data['produk_oi']         = $prod_oi->nama;
	                    }
	                }
	            }
	            $data['kode_outlet']           = (isset($check_outlet->kode)) ? $check_outlet->kode : $t->kode_lang;
	            $data['outlet']                = (isset($check_outlet->kode)) ? $check_outlet->outlet : $t->nama_lang;
	            $data['alamat_outlet']         = (isset($check_outlet->kode)) ? $check_outlet->alamat : $t->almt_1;
	            $data['kode_group_outlet']     = (isset($check_outlet->kode)) ? $check_outlet->kode_group : $t->kode_type;
	            $data['group_outlet']          = (isset($check_outlet->kode)) ? $check_outlet->group_outlet : $ot_group;
	            $data['kode_branch']           = (isset($check_outlet->kode)) ? $check_outlet->kode_branch : $t->kode_comp;
	            $data['branch']                = (isset($check_outlet->kode)) ? $check_outlet->branch : $ot_branch;
	            $data['kode_channel']          = (isset($check_outlet->kode)) ? $check_outlet->kode_channel : '';
	            $data['channel']               = (isset($check_outlet->kode)) ? $check_outlet->channel : '';
	            $data['kode_sub_channel']      = (isset($check_outlet->kode)) ? $check_outlet->kode_sub_channel : '';
	            $data['sub_channel']           = (isset($check_outlet->kode)) ? $check_outlet->sub_channel : '';
	            $data['type_outlet']           = (isset($check_outlet->kode)) ? $check_outlet->type_outlet : '';
	            $data['kode_produk']           = (isset($product->kode)) ? $product->kode : $t->kodeprod;
	            $data['produk']                = (isset($product->kode)) ? $product->nama : $t->namaprod;
	            $data['kode_group_produk']     = (isset($product->kode)) ? $product->kode_group : "";
	            $data['group_produk']          = (isset($product->kode)) ? $product->group_produk : "";
	            $data['kode_subgroup_produk']  = (isset($product->kode)) ? $product->kode_subgroup : "";
	            $data['subgroup_produk']       = (isset($product->kode)) ? $product->subgroup_produk : "";
	            $data['kode_divisi']           = (isset($product->kode)) ? $product->kode_divisi : "";
	            $data['kode_team']             = (isset($product->kode)) ? $product->kode_team : "";
	            $data['faktor_kali']           = (isset($konversi->konversi)) ? $konversi->konversi : 1;
	            $get_divisi                    = get_data($this->tbl_divisi,array('where_array'=>array('kode'=>$data['kode_divisi'])))->row();
	            if(isset($get_divisi->kode))   $data['divisi'] = $get_divisi->divisi;
	            $get_team                      = get_data($this->tbl_team,array('where_array'=>array('kode'=>$data['kode_team'])))->row();
	            if(isset($get_team->kode))     $data['team']   = $get_team->team;
	            if(isset($data['id_branch_oi'])) {
	                $get_region    = get_data($this->tbl_m_region_detail,array('where_array'=>array(
	                    'kode_divisi'  => $data['kode_divisi'],
	                    'kode_team'    => $data['kode_team'],
	                    'id_branch_oi' => $data['id_branch_oi']
	                )))->row();
	                if(isset($get_region->id_region)) {
	                    $reg   = get_data($this->tbl_m_region,array('where_array'=>array('id'=>$get_region->id_region)))->row();
	                    if(isset($reg->id)) {
	                        $data['kode_region']   = $reg->kode;
	                        $data['region']        = $reg->region;
	                    }
	                } else {
	                    $get_region    = get_data($this->tbl_m_region_detail,array('where_array'=>array(
	                        'kode_divisi'  => $data['kode_divisi'],
	                        'id_branch_oi' => $data['id_branch_oi']
	                    )))->row();
	                    if(isset($get_region->id_region)) {
	                        $reg   = get_data($this->tbl_m_region,array('where_array'=>array('id'=>$get_region->id_region)))->row();
	                        if(isset($reg->id)) {
	                            $data['kode_region']   = $reg->kode;
	                            $data['region']        = $reg->region;
	                        }
	                    }
	                }
	            }
	            $get_employee                  = get_data($this->tbl_mapping_outlet,array(
	                'where_array'              => array(
	                    'kode_distributor'     => 'APL',
	                    'kode_branch'          => $data['kode_branch'],
	                    'kode_group_outlet'    => $data['kode_group_outlet'],
	                    'kode_outlet'          => $data['kode_outlet'],
	                    'kode_team'            => $data['kode_team'],
	                    'area'                 => $data['area'],
	                    'tanggal_valid <='     => $data['tanggal'],
	                    'nip !='               => ''
	                ),
	                'sort_by'                  => 'tanggal_valid',
	                'sort'                     => 'DESC'
	            ))->row();
	            if(isset($get_employee->nip)) {
	                if($get_employee->nip)
	                    $data['nip']           = $get_employee->nip;
	                    $data['nama']              = $get_employee->nama;
	                    $d_organogram              = get_data($this->tbl_history_organogram_detail,array(
	                        'where_array'  => array(
	                            'tanggal <='       => $data['tanggal'],
	                            'kode_team'        => $data['kode_team'],
	                            'nip'              => $get_employee->nip
	                        ),
	                        'sort_by'      => 'tanggal',
	                        'sort'         => 'DESC'
	                    ))->row();
	                    $employee_attr  = get_data($this->tbl_pegawai,array('where_array'=>array('nip'=>$get_employee->nip)))->row();
	                    if(isset($employee_attr->nip) && $employee_attr->tanggal_berhenti != '0000-00-00' && strtotime($employee_attr->tanggal_berhenti) <= strtotime($data['tanggal'])) {
	                        $data['nama']    = 'EX_'.$data['nama'];
	                    }
	                    if(isset($d_organogram->id_history_organogram)) {
	                        $branch_employee               = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$d_organogram->id_branch)))->row();
	                        if(isset($branch_employee->id)) {
	                            $data['id_branch_oi']      = $branch_employee->id;
	                            $data['kode_branch_oi']    = $branch_employee->kode;
	                            $data['branch_oi']         = $branch_employee->branch;
	                        }
	                        $data['id_organogram_mr']      = $d_organogram->id_organogram_mr;
	                        $data['organogram_mr']         = $d_organogram->organogram_mr;
	                        $data['id_organogram_am']      = $d_organogram->id_organogram_am;
	                        $data['organogram_am']         = $d_organogram->organogram_am;
	                        $data['id_organogram_rm']      = $d_organogram->id_organogram_rm;
	                        $data['organogram_rm']         = $d_organogram->organogram_rm;
	                        $data['id_organogram_nsm']     = $d_organogram->id_organogram_nsm;
	                        $data['organogram_nsm']        = $d_organogram->organogram_nsm;
	                        $data['id_organogram_asdir']   = $d_organogram->id_organogram_asdir;
	                        $data['organogram_asdir']      = $d_organogram->organogram_asdir;
	                        $data['id_organogram_bud']     = $d_organogram->id_organogram_bud;
	                        $data['organogram_bud']        = $d_organogram->organogram_bud;
	                        $data['nip_am']                = $d_organogram->n_am;
	                        $data['nama_am']               = $d_organogram->nama_am;
	                        $data['nip_rm']                = $d_organogram->n_rm;
	                        $data['nama_rm']               = $d_organogram->nama_rm;
	                        $data['nip_nsm']               = $d_organogram->n_nsm;
	                        $data['nama_nsm']              = $d_organogram->nama_nsm;
	                        $data['nip_asdir']             = $d_organogram->n_asdir;
	                        $data['nama_asdir']            = $d_organogram->nama_asdir;
	                        $data['nip_bud']               = $d_organogram->n_bud;
	                        $data['nama_bud']              = $d_organogram->nama_bud;
	                    }
	            }
	            $save                          = insert_data($table,$data);
	            if($save) {
	                $search_sector             = true;
	                foreach($sector as $s) {
	                    if($search_sector) {
	                        if($s->kondisi) {
	                            $check_sector      = db_query('SELECT `id` FROM `'.$table.'` WHERE `id` = '.$save.' AND '.$s->kondisi)->row();
	                        } else {
	                            $check_sector      = db_query('SELECT `id` FROM `'.$table.'` WHERE `id` = '.$save)->row();
	                        }
	                        if(isset($check_sector->id)) {
	                            $data_update   = array(
	                                'kode_sector'  => $s->kode_sector,
	                                'sector'       => $s->sector,
	                            );
	                            $get_pricelist = get_data($this->tbl_m_pricelist_history,array(
	                                'where_array'  => array(
	                                    'tanggal <='       => $data['tanggal'],
	                                    'kode_distributor' => 'APL',
	                                    'kode_produk'      => $data['kode_produk'],
	                                    'kode_sector'      => $s->kode_sector
	                                ),
	                                'sort_by'      => 'tanggal',
	                                'sort'         => 'DESC'
	                            ))->row();
	                            if(isset($get_pricelist->hjp)) {
	                                $data_update['hjp']    = $get_pricelist->hjp;
	                                $data_update['hna']    = $get_pricelist->hna;
	                            }
	                            update_data($table,$data_update,'id',$save);
	                            $search_sector = false;
	                        }
	                    }
	                }
	            }
	        } else {
	            $data_edit = array('missing_facno'=>0);
	            if($check_trx->qty != $t->banyak || $check_trx->bonus != $t->prins) {
	                $data_edit['qty']      = $t->banyak;
	                $data_edit['bonus']    = $t->prins;
	            }
	            $edit = update_data($table,$data_edit,'id',$check_trx->id);
	            if($edit) {
	                update_data($table,array('missing_facno'=>0),'parent_id',$check_trx->id);
	            }
	        }
	    }
	    delete_data($this->tmp_apl_trx,'import_by',$user_id);
	    $this->fix_apks();
	    echo 'success';
	    exit();
	}
	
	function mup() {
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    
	    $user_id   = '260992';
	    if(get('tahun') && get('bulan')) {
	        $date      = date('Y-m-d',strtotime('+1 month',strtotime(get('tahun').'-'.get('bulan').'-01')));
	        $date      = date('Y-m-d',strtotime('-1 day',strtotime($date)));
	        $hrdok_min = get('tahun').get('bulan').'00';
	        $hrdok_max = get('tahun').get('bulan').'32';
	    } else {
	        $date      = date('Y-m-d',strtotime('-1 day',strtotime(date('Y-m-d'))));
    	    $hrdok_min = date('Y').date('m',strtotime($date)).'00';
    	    $hrdok_max = date('Y').date('m',strtotime($date)).'32';
	    }
	    
	    switch_database('mup');
	    $file_do   = get_data('do',array('where_array'=>array(
	        'HRDOK >'      => $hrdok_min,
	        'HRDOK <'      => $hrdok_max
	    )))->result_array();
	    $file_hd   = get_data('hd',array('where_array'=>array(
	        'TGLDOKACU >'  => $hrdok_min,
	        'TGLDOKACU <'  => $hrdok_max
	    )))->result_array();
	    
	    switch_database();
	    delete_data($this->tmp_mup_do,'import_by',$user_id);
	    $field = get_field($this->tmp_mup_do,'name');
	    foreach($file_do as $fd) {
	        $data  = array();
	        foreach($field as $f) {
	            if(isset($fd[strtoupper($f)])) {
	                $data[$f]  = $f == 'nmlang' || $f == 'almtlang' ? clean_schar($fd[strtoupper($f)]) : $fd[strtoupper($f)];
	            }
	        }
	        $data['import_by'] = $user_id;
	        $data['kddokjdi']  = $data['banyak'] < 0 ? '13' : '08';
	        $check             = get_data($this->tmp_mup_do,array('where_array'=>array(
	            'whse'         => $data['whse'],
	            'kddokjdi'     => $data['kddokjdi'],
	            'nodokjdi'     => $data['nodokjdi'],
	            'hrdok'        => $data['hrdok'],
	            'gruplang'     => $data['gruplang'],
	            'kodelang'     => $data['kodelang'],
	            'kodeprod'     => $data['kodeprod'],
	            'import_by'    => $user_id
	        )))->row();
	        if(isset($check->whse)) {
	            $jml           = $check->banyak + $data['banyak'];
	            $jmls          = $check->banys + $data['banys'];
	            $save          = update_data($this->tmp_mup_do,array('banyak'=>$jml,'banys'=>$jmls),array(
	                'whse'         => $data['whse'],
	                'kddokjdi'     => $data['kddokjdi'],
	                'nodokjdi'     => $data['nodokjdi'],
	                'hrdok'        => $data['hrdok'],
	                'gruplang'     => $data['gruplang'],
	                'kodelang'     => $data['kodelang'],
	                'kodeprod'     => $data['kodeprod'],
	                'import_by'    => $user_id
	            ));
	        }else{
	            $save          = insert_data($this->tmp_mup_do,$data);
	        }
	    }
	    foreach($file_hd as $fh) {
	        update_data($this->tmp_mup_do,array(
	            'nodokacu'     => $fh['NODOKACU'],
	            'tgldokacu'    => $fh['TGLDOKACU']
	        ),array(
	            'whse'         => $fh['WHSE'],
	            'kddokjdi'     => $fh['KDDOKJDI'],
	            'nodokjdi'     => $fh['NODOKJDI'],
	            'gruplang'     => $fh['GRUPLANG'],
	            'kodelang'     => $fh['KODELANG']
	        ));
	    }
	    
	    $cur_date      = $date;
	    $cur_trx       = date('Ym',strtotime($cur_date));
	    $last_trx      = date('Ym',strtotime('-1 month',strtotime($cur_date)));
	    $next_trx      = date('Ym',strtotime('+1 month',strtotime($cur_date)));
	    if(table_exists($this->tbl_transaksi.'_'.$cur_trx)) {
	        update_data($this->tbl_transaksi.'_'.$cur_trx,array('missing_facno'=>1),array(
	            'kode_distributor' => 'MUP',
	            'MONTH(tanggal)'   => date('m',strtotime($date)),
	            'YEAR(tanggal)'    => date('Y',strtotime($date))
	        ));
	    }
	    if(table_exists($this->tbl_transaksi.'_'.$last_trx)) {
	        update_data($this->tbl_transaksi.'_'.$last_trx,array('missing_facno'=>1),array(
	            'kode_distributor' => 'MUP',
	            'MONTH(tanggal)'   => date('m',strtotime($date)),
	            'YEAR(tanggal)'    => date('Y',strtotime($date))
	        ));
	    }
	    if(table_exists($this->tbl_transaksi.'_'.$next_trx)) {
	        update_data($this->tbl_transaksi.'_'.$next_trx,array('missing_facno'=>1),array(
	            'kode_distributor' => 'MUP',
	            'MONTH(tanggal)'   => date('m',strtotime($date)),
	            'YEAR(tanggal)'    => date('Y',strtotime($date))
	        ));
	    }
	    
	    $dis       = get_data($this->tbl_m_distributor,array('where_array'=>array('kode'=>'MUP')))->row();
	    $sector    = get_data($this->tbl_m_sector_kondisi,array('where_array'=>array('kode_distributor'=>'MUP'),'sort'=>'ASC','sort_by'=>'prioritas'))->result();
	    $trx_mup   = get_data($this->tmp_mup_do,array('where_array'=>array('import_by'=>$user_id)))->result();
	    foreach($trx_mup as $t) {
	        // update branch
	        $check_branch  = get_data($this->tbl_m_branch,array('where_array'=>array('kode_distributor'=>'MUP','kode'=>substr($t->whse,1))))->row();
	        if(empty($check_branch->kode)) {
	            $save_branch = insert_data($this->tbl_m_branch,array(
	                'kode'             => substr($t->whse,1),
	                'branch'           => '<new>',
	                'kode_distributor' => 'MUP',
	                'distributor'      => $dis->distributor,
	                'status'           => 1
	            ));
	            $branch_oi  = get_data($this->tbl_m_branch_oi,array('select'=>'MAX(RIGHT(kode,6)) AS idmax','sort'=>'DESC'))->row();
	            if(isset($branch_oi->idmax))
	                $ai = $branch_oi->idmax + 1;
	                else $ai = 1;
	                $kode_oi    = 'OI03'.sprintf('%06d',$ai);
	                $save_branch_oi = insert_data($this->tbl_m_branch_oi,array(
	                    'kode'      => $kode_oi,
	                    'branch'    => 'NEW',
	                    'status'    => 1
	                ));
	                if($save_branch_oi) {
	                    $save_branch_oi_detail  = insert_data($this->tbl_m_branch_oi_detail,array(
	                        'id_branch_oi'      => $save_branch_oi,
	                        'id_branch'         => $save_branch,
	                        'kode'              => substr($t->whse,1),
	                        'branch'            => '<new>',
	                        'kode_distributor'  => 'MUP',
	                        'distributor'       => $dis->distributor,
	                    ));
	                    if($save_branch_oi_detail){
	                        update_data($this->tbl_m_branch,array(
	                            'kode_oi'   => $kode_oi,
	                            'branch_oi' => 'NEW'
	                        ),'id',$save_branch);
	                    }
	                }
	                $check_branch  = get_data($this->tbl_m_branch,array('where_array'=>array('kode_distributor'=>'MUP','kode'=>substr($t->whse,1))))->row();
	        }
	        // update produk
	        $check_produk  = get_data($this->tbl_m_produk,array('where_array'=>array('kode_distributor'=>'MUP','kode'=>$t->kodeprod)))->row();
	        if(empty($check_produk->kode)) {
	            insert_data($this->tbl_m_produk,array(
	                'kode'             => $t->kodeprod,
	                'nama'             => $t->nmprod,
	                'kode_distributor' => 'MUP',
	                'distributor'      => $dis->distributor,
	                'status'           => 1
	            ));
	        }
	        // update outlet group
	        $check_otgroup = get_data($this->tbl_m_outlet_group,array('where_array'=>array('kode_distributor'=>'MUP','kode'=>$t->gruplang)))->row();
	        if(empty($check_otgroup->kode)) {
	            insert_data($this->tbl_m_outlet_group,array(
	                'kode'             => $t->gruplang,
	                'keterangan'       => '<new>',
	                'kode_distributor' => 'MUP',
	                'distributor'      => $dis->distributor,
	                'status'           => 1
	            ));
	        }
	        // update outlet
	        $check_outlet  = get_data($this->tbl_m_outlet,array(
	            'where_array'  => array(
	                'kode_distributor' => 'MUP',
	                'kode_group'       => $t->gruplang,
	                'kode_branch'      => substr($t->whse,1),
	                'area'             => substr($t->area,0,5),
	                'kode'             => substr($t->kodelang,3)
	            )
	        ))->row();
	        if(empty($check_outlet->kode)) {
	            $ot_branch     = (isset($check_branch->kode)) ? $check_branch->branch : '<new>';
	            $ot_group      = (isset($check_otgroup->kode)) ? $check_otgroup->keterangan : '<new>';
	            $save_outlet   = insert_data($this->tbl_m_outlet,array(
	                'kode_distributor' => 'MUP',
	                'distributor'      => $dis->distributor,
	                'kode_branch'      => substr($t->whse,1),
	                'branch'           => $ot_branch,
	                'kode_group'       => $t->gruplang,
	                'group_outlet'     => $ot_group,
	                'area'             => substr($t->area,0,5),
	                'kode'             => substr($t->kodelang,3),
	                'outlet'           => $t->nmlang,
	                'alamat'           => $t->almtlang,
	                'kode_pos'         => $t->kodepos,
	                'status'           => 1
	            ));
	            $branch_oi_detail = get_data($this->tbl_m_branch_oi_detail,array('where_array'=>array(
	                'kode'              => substr($t->whse,1),
	                'kode_distributor'  => 'MUP'
	            )))->row();
	            if(isset($branch_oi_detail->id_branch_oi)) {
	                $branch_oi  = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$branch_oi_detail->id_branch_oi)))->row();
	                if(isset($branch_oi->id)) {
	                    $check_by_name  = get_data($this->tbl_m_outlet_oi,array('where_array'=>array(
	                        'outlet'        => strtoupper($t->nmlang),
	                        'alamat'        => strtoupper($t->almtlang),
	                        'id_branch_oi'  => $branch_oi->id
	                    )))->row();
	                    if(isset($check_by_name->id)) {
	                        $save_outlet_oi_detail  = insert_data($this->tbl_m_outlet_oi_detail,array(
	                            'id_outlet_oi'      => $check_by_name->id,
	                            'id_outlet'         => $save_outlet,
	                            'kode'              => substr($t->kodelang,3),
	                            'outlet'            => $t->nmlang,
	                            'alamat'            => $t->almtlang,
	                            'kode_distributor'  => 'MUP',
	                            'distributor'       => $dis->distributor,
	                            'kode_branch'       => substr($t->whse,1),
	                            'branch'            => $ot_branch
	                        ));
	                        if($save_outlet_oi_detail){
	                            update_data($this->tbl_m_outlet,array(
	                                'kode_oi'   => $check_by_name->kode,
	                                'outlet_oi' => $check_by_name->outlet
	                            ),'id',$save_outlet);
	                        }
	                    } else {
	                        $outlet_oi  = get_data($this->tbl_m_outlet_oi,array('select'=>'MAX(RIGHT(kode,6)) AS idmax','sort'=>'DESC'))->row();
	                        if(isset($outlet_oi->idmax))
	                            $ai = $outlet_oi->idmax + 1;
	                            else $ai = 1;
	                            $kode_oi           = 'OI01'.sprintf('%06d',$ai);
	                            $save_outlet_oi    = insert_data($this->tbl_m_outlet_oi,array(
	                                'kode'              => $kode_oi,
	                                'outlet'            => strtoupper($t->nmlang),
	                                'alamat'            => strtoupper($t->almtlang),
	                                'id_branch_oi'      => $branch_oi->id,
	                                'kode_branch_oi'    => $branch_oi->kode,
	                                'branch_oi'         => $branch_oi->branch,
	                                'status'            => 1
	                            ));
	                            if($save_outlet_oi) {
	                                $save_outlet_oi_detail  = insert_data($this->tbl_m_outlet_oi_detail,array(
	                                    'id_outlet_oi'      => $save_outlet_oi,
	                                    'id_outlet'         => $save_outlet,
	                                    'kode'              => substr($t->kodelang,3),
	                                    'outlet'            => $t->nmlang,
	                                    'alamat'            => $t->almtlang,
	                                    'kode_distributor'  => 'MUP',
	                                    'distributor'       => $dis->distributor,
	                                    'kode_branch'       => substr($t->whse,1),
	                                    'branch'            => $ot_branch
	                                ));
	                                if($save_outlet_oi_detail){
	                                    update_data($this->tbl_m_outlet,array(
	                                        'kode_oi'   => $kode_oi,
	                                        'outlet_oi' => strtoupper($t->nmlang)
	                                    ),'id',$save_outlet);
	                                }
	                            }
	                    }
	                }
	            }
	            $check_outlet  = get_data($this->tbl_m_outlet,array(
	                'where_array'  => array(
	                    'kode_distributor' => 'MUP',
	                    'kode_group'       => $t->gruplang,
	                    'kode_branch'      => substr($t->whse,1),
	                    'area'             => substr($t->area,0,5),
	                    'kode'             => substr($t->kodelang,3)
	                )
	            ))->row();
	        }
	        // update transaksi
	        $trx_year      = substr($t->hrdok,0,4);
	        $trx_month     = substr($t->hrdok,4,2);
	        $trx_day       = substr($t->hrdok,6,2);
	        if($t->edate) {
	            $edate     = substr($t->edate,0,4).'-'.substr($t->edate,4,2).'-'.substr($t->edate,6,2);
	        } else {
	            $edate     = '0000-00-00';
	        }
	        $get_cutoff    = get_data($this->tbl_m_cutoff_period,array(
	            'where_array' => array(
	                'start_date <='    => $trx_year.'-'.$trx_month.'-'.$trx_day,
	                'end_date >='      => $trx_year.'-'.$trx_month.'-'.$trx_day
	            )
	        ))->row();
	        if(isset($get_cutoff->tahun)) {
	            $table     = $this->tbl_transaksi.'_'.$get_cutoff->tahun.$get_cutoff->bulan;
	            $tbl_month = $get_cutoff->bulan;
	            $tbl_year  = $get_cutoff->tahun;
	        } else {
	            $table     = $this->tbl_transaksi.'_'.$trx_year.$trx_month;
	            $tbl_month = $trx_month;
	            $tbl_year  = $trx_year;
	        }
	        if(!table_exists($table)) {
	            $this->create_tbl_transaction($tbl_year,$tbl_month);
	        }
	        $check_trx = get_data($table,array(
	            'where_array' => array(
	                'kode_distributor'     => 'MUP',
	                'type'                 => $t->kddokjdi,
	                'facno'                => $t->nodokjdi,
	                'tanggal'              => $trx_year.'-'.$trx_month.'-'.$trx_day,
	                'kode_produk'          => $t->kodeprod,
	                'kode_branch'          => substr($t->whse,1),
	                'kode_group_outlet'    => $t->gruplang,
	                'kode_outlet'          => substr($t->kodelang,3),
	                'parent_id'            => 0
	            )
	        ))->row();
	        if(empty($check_trx->id)) {
	            $product       = get_data($this->tbl_m_produk,array('where_array'=>array('kode_distributor'=>'MUP','kode'=>$t->kodeprod)))->row();
	            $konversi      = get_data($this->tbl_m_konversi_produk,array('where_array'=>array('kode_distributor'=>'MUP','kode_produk'=>$t->kodeprod)))->row();
	            $data          = array(
	                'kode_distributor'         => 'MUP',
	                'distributor'              => $dis->distributor,
	                'type'                     => $t->kddokjdi,
	                'facno'                    => $t->nodokjdi,
	                'tanggal'                  => $trx_year.'-'.$trx_month.'-'.$trx_day,
	                'area'                     => substr($t->area,0,5),
	                'qty'                      => $t->banyak,
	                'harga'                    => str_replace(',', '', $t->harga),
	                'whse'                     => substr($t->whse,0,1),
	                'tanggal_expired'          => $edate,
	                'prsnd'                    => $t->prsnd,
	                'prsnpot'                  => $t->pott,
	                'prsnt'                    => $t->prsnt,
	                'prsnbp'                   => $t->prsnbp,
	                'prsnbmp'                  => $t->prsnbmp,
	                'momup'                    => $t->mom,
	                'bonus'                    => $t->banys,
	                'facAcu'                   => $t->nodokacu,
	                'tanggalAcu'               => substr($t->tgldokacu,0,4).'-'.substr($t->tgldokacu,4,2).'-'.substr($t->tgldokacu,6,2),
	                'sistype'                  => $t->cdisc,
	                'bumn'                     => $t->bumn,
	                'dun'                      => $t->dun
	            );
	            if(isset($check_outlet->id)) {
	                $map_ot_oi     = get_data($this->tbl_m_outlet_oi_detail,array('where_array'=>array('id_outlet'=>$check_outlet->id)))->row();
	                if(isset($map_ot_oi->id_outlet_oi)) {
	                    $ot_oi     = get_data($this->tbl_m_outlet_oi,array('where_array'=>array('id'=>$map_ot_oi->id_outlet_oi)))->row();
	                    if(isset($ot_oi->id)) {
	                        $data['kode_outlet_oi']    = $ot_oi->kode;
	                        $data['outlet_oi']         = $ot_oi->outlet;
	                        $data['alamat_outlet_oi']  = $ot_oi->alamat;
	                    }
	                }
	            }
	            $map_br_oi     = get_data($this->tbl_m_branch_oi_detail,array(
	                'where_array'  => array(
	                    'kode'             => substr($t->whse,1),
	                    'kode_distributor' => 'MUP'
	                )
	            ))->row();
	            if(isset($map_br_oi->id_branch_oi)) {
	                $br_oi     = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$map_br_oi->id_branch_oi)))->row();
	                if(isset($br_oi->id)) {
	                    $data['id_branch_oi']      = $br_oi->id;
	                    $data['kode_branch_oi']    = $br_oi->kode;
	                    $data['branch_oi']         = $br_oi->branch;
	                }
	            }
	            if(isset($product->id)) {
	                $map_prod_oi   = get_data($this->tbl_m_produk_oi_detail,array('where_array'=>array('id_produk'=>$product->id)))->row();
	                if(isset($map_prod_oi->id_produk_oi)) {
	                    $prod_oi   = get_data($this->tbl_m_produk_oi,array('where_array'=>array('id'=>$map_prod_oi->id_produk_oi)))->row();
	                    if(isset($prod_oi->id)) {
	                        $data['kode_produk_oi']    = $prod_oi->kode;
	                        $data['produk_oi']         = $prod_oi->nama;
	                    }
	                }
	            }
	            $data['kode_outlet']           = (isset($check_outlet->kode)) ? $check_outlet->kode : substr($t->kodelang,3);
	            $data['outlet']                = (isset($check_outlet->kode)) ? $check_outlet->outlet : $t->nmlang;
	            $data['alamat_outlet']         = (isset($check_outlet->kode)) ? $check_outlet->alamat : $t->almtlang;
	            $data['kode_group_outlet']     = (isset($check_outlet->kode)) ? $check_outlet->kode_group : $t->gruplang;
	            $data['group_outlet']          = (isset($check_outlet->kode)) ? $check_outlet->group_outlet : $ot_group;
	            $data['kode_branch']           = (isset($check_outlet->kode)) ? $check_outlet->kode_branch : substr($t->whse,1);
	            $data['branch']                = (isset($check_outlet->kode)) ? $check_outlet->branch : $ot_branch;
	            $data['kode_channel']          = (isset($check_outlet->kode)) ? $check_outlet->kode_channel : '';
	            $data['channel']               = (isset($check_outlet->kode)) ? $check_outlet->channel : '';
	            $data['kode_sub_channel']      = (isset($check_outlet->kode)) ? $check_outlet->kode_sub_channel : '';
	            $data['sub_channel']           = (isset($check_outlet->kode)) ? $check_outlet->sub_channel : '';
	            $data['type_outlet']           = (isset($check_outlet->kode)) ? $check_outlet->type_outlet : '';
	            $data['kode_produk']           = (isset($product->kode)) ? $product->kode : $t->kodeprod;
	            $data['produk']                = (isset($product->kode)) ? $product->nama : $t->nmprod;
	            $data['kode_group_produk']     = (isset($product->kode)) ? $product->kode_group : "";
	            $data['group_produk']          = (isset($product->kode)) ? $product->group_produk : "";
	            $data['kode_subgroup_produk']  = (isset($product->kode)) ? $product->kode_subgroup : "";
	            $data['subgroup_produk']       = (isset($product->kode)) ? $product->subgroup_produk : "";
	            $data['kode_divisi']           = (isset($product->kode)) ? $product->kode_divisi : "";
	            $data['kode_team']             = (isset($product->kode)) ? $product->kode_team : "";
	            $data['faktor_kali']           = (isset($konversi->konversi)) ? $konversi->konversi : 1;
	            $get_divisi                    = get_data($this->tbl_divisi,array('where_array'=>array('kode'=>$data['kode_divisi'])))->row();
	            if(isset($get_divisi->kode))   $data['divisi'] = $get_divisi->divisi;
	            $get_team                      = get_data($this->tbl_team,array('where_array'=>array('kode'=>$data['kode_team'])))->row();
	            if(isset($get_team->kode))     $data['team']   = $get_team->team;
	            if(isset($data['id_branch_oi'])) {
	                $get_region    = get_data($this->tbl_m_region_detail,array('where_array'=>array(
	                    'kode_divisi'  => $data['kode_divisi'],
	                    'kode_team'    => $data['kode_team'],
	                    'id_branch_oi' => $data['id_branch_oi']
	                )))->row();
	                if(isset($get_region->id_region)) {
	                    $reg   = get_data($this->tbl_m_region,array('where_array'=>array('id'=>$get_region->id_region)))->row();
	                    if(isset($reg->id)) {
	                        $data['kode_region']   = $reg->kode;
	                        $data['region']        = $reg->region;
	                    }
	                } else {
	                    $get_region    = get_data($this->tbl_m_region_detail,array('where_array'=>array(
	                        'kode_divisi'  => $data['kode_divisi'],
	                        'id_branch_oi' => $data['id_branch_oi']
	                    )))->row();
	                    if(isset($get_region->id_region)) {
	                        $reg   = get_data($this->tbl_m_region,array('where_array'=>array('id'=>$get_region->id_region)))->row();
	                        if(isset($reg->id)) {
	                            $data['kode_region']   = $reg->kode;
	                            $data['region']        = $reg->region;
	                        }
	                    }
	                }
	            }
	            $get_employee                  = get_data($this->tbl_mapping_outlet,array(
	                'where_array'              => array(
	                    'kode_distributor'     => 'MUP',
	                    'kode_branch'          => $data['kode_branch'],
	                    'kode_group_outlet'    => $data['kode_group_outlet'],
	                    'kode_outlet'          => $data['kode_outlet'],
	                    'area'                 => $data['area'],
	                    'kode_team'            => $data['kode_team'],
	                    'tanggal_valid <'      => $data['tanggal'],
	                    'nip !='               => ''
	                ),
	                'sort_by'                  => 'tanggal_valid',
	                'sort'                     => 'DESC'
	            ))->row();
	            if(isset($get_employee->nip)) {
	                if($get_employee->nip)
	                    $data['nip']           = $get_employee->nip;
	                    $data['nama']              = $get_employee->nama;
	                    $d_organogram              = get_data($this->tbl_history_organogram_detail,array(
	                        'where_array'  => array(
	                            'tanggal <='       => $data['tanggal'],
	                            'kode_team'        => $data['kode_team'],
	                            'nip'              => $get_employee->nip
	                        ),
	                        'sort_by'      => 'tanggal',
	                        'sort'         => 'DESC'
	                    ))->row();
	                    $employee_attr  = get_data($this->tbl_pegawai,array('where_array'=>array('nip'=>$get_employee->nip)))->row();
	                    if(isset($employee_attr->nip) && $employee_attr->tanggal_berhenti != '0000-00-00' && strtotime($employee_attr->tanggal_berhenti) <= strtotime($data['tanggal'])) {
	                        $data['nama']    = 'EX_'.$data['nama'];
	                    }
	                    if(isset($d_organogram->id_history_organogram)) {
	                        $branch_employee               = get_data($this->tbl_m_branch_oi,array('where_array'=>array('id'=>$d_organogram->id_branch)))->row();
	                        if(isset($branch_employee->id)) {
	                            $data['id_branch_oi']      = $branch_employee->id;
	                            $data['kode_branch_oi']    = $branch_employee->kode;
	                            $data['branch_oi']         = $branch_employee->branch;
	                        }
	                        $data['id_organogram_mr']      = $d_organogram->id_organogram_mr;
	                        $data['organogram_mr']         = $d_organogram->organogram_mr;
	                        $data['id_organogram_am']      = $d_organogram->id_organogram_am;
	                        $data['organogram_am']         = $d_organogram->organogram_am;
	                        $data['id_organogram_rm']      = $d_organogram->id_organogram_rm;
	                        $data['organogram_rm']         = $d_organogram->organogram_rm;
	                        $data['id_organogram_nsm']     = $d_organogram->id_organogram_nsm;
	                        $data['organogram_nsm']        = $d_organogram->organogram_nsm;
	                        $data['id_organogram_asdir']   = $d_organogram->id_organogram_asdir;
	                        $data['organogram_asdir']      = $d_organogram->organogram_asdir;
	                        $data['id_organogram_bud']     = $d_organogram->id_organogram_bud;
	                        $data['organogram_bud']        = $d_organogram->organogram_bud;
	                        $data['nip_am']                = $d_organogram->n_am;
	                        $data['nama_am']               = $d_organogram->nama_am;
	                        $data['nip_rm']                = $d_organogram->n_rm;
	                        $data['nama_rm']               = $d_organogram->nama_rm;
	                        $data['nip_nsm']               = $d_organogram->n_nsm;
	                        $data['nama_nsm']              = $d_organogram->nama_nsm;
	                        $data['nip_asdir']             = $d_organogram->n_asdir;
	                        $data['nama_asdir']            = $d_organogram->nama_asdir;
	                        $data['nip_bud']               = $d_organogram->n_bud;
	                        $data['nama_bud']              = $d_organogram->nama_bud;
	                    }
	            }
	            $save                          = insert_data($table,$data);
	            if($save) {
	                $search_sector             = true;
	                foreach($sector as $s) {
	                    if($search_sector) {
	                        if($s->kondisi) {
	                            $check_sector      = db_query('SELECT `id` FROM `'.$table.'` WHERE `id` = '.$save.' AND '.$s->kondisi)->row();
	                        } else {
	                            $check_sector      = db_query('SELECT `id` FROM `'.$table.'` WHERE `id` = '.$save)->row();
	                        }
	                        if(isset($check_sector->id)) {
	                            $data_update   = array(
	                                'kode_sector'  => $s->kode_sector,
	                                'sector'       => $s->sector,
	                            );
	                            $get_pricelist = get_data($this->tbl_m_pricelist_history,array(
	                                'where_array'  => array(
	                                    'tanggal <='       => $data['tanggal'],
	                                    'kode_distributor' => 'MUP',
	                                    'kode_produk'      => $data['kode_produk'],
	                                    'kode_sector'      => $s->kode_sector
	                                ),
	                                'sort_by'      => 'tanggal',
	                                'sort'         => 'DESC'
	                            ))->row();
	                            if(isset($get_pricelist->hjp)) {
	                                $data_update['hjp']    = $get_pricelist->hjp;
	                                $data_update['hna']    = $get_pricelist->hna;
	                            }
	                            update_data($table,$data_update,'id',$save);
	                            $search_sector = false;
	                        }
	                    }
	                }
	            }
	        } else {
	            $data_edit = array('missing_facno'=>0);
	            if($check_trx->qty != $t->banyak || $check_trx->bonus != $t->banys) {
	                $data_edit['qty']      = $t->banyak;
	                $data_edit['bonus']    = $t->banys;
	            }
	            $edit = update_data($table,$data_edit,'id',$check_trx->id);
	            if($edit) {
	                update_data($table,array('missing_facno'=>0),'parent_id',$check_trx->id);
	            }
	        }
	    }
        delete_data($this->tmp_mup_do,'import_by',$user_id);
        $this->fix_apks();        
        echo 'success';
        exit();
	}
	
	function create_tbl_transaction($year="",$month="") {
	    $this->load->dbforge();
	    $fields = array(
	        'id' => array(
	            'type'             => 'INT',
	            'constraint'       => 11,
	            'unsigned'         => TRUE,
	            'auto_increment'   => TRUE
	        ),
	        'kode_distributor' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE
	        ),
	        'distributor' => array(
	            'type'             =>'VARCHAR',
	            'constraint'       => '50',
	            'null'             => true,
	        ),
	        'type' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '5',
	            'null'             => TRUE,
	        ),
	        'facno' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'tanggal' => array(
	            'type'             => 'date'
	        ),
	        'kode_produk' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'produk' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_produk_oi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'produk_oi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_group_produk' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'group_produk' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_subgroup_produk' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'subgroup_produk' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_branch' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE
	        ),
	        'branch' => array(
	            'type'             =>'VARCHAR',
	            'constraint'       => '50',
	            'null'             => true,
	        ),
	        'id_branch_oi' => array(
	            'type'             => 'INT',
	            'constraint'       => '11'
	        ),
	        'kode_branch_oi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE
	        ),
	        'branch_oi' => array(
	            'type'             =>'VARCHAR',
	            'constraint'       => '50',
	            'null'             => true,
	        ),
	        'area' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'kode_outlet' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'outlet' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'alamat_outlet' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '255',
	            'null'             => TRUE
	        ),
	        'kode_outlet_oi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'outlet_oi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'alamat_outlet_oi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '255',
	            'null'             => TRUE
	        ),
	        'kode_group_outlet' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'group_outlet' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_salur' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'kode_sector' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'sector' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_channel' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	        ),
	        'channel' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'kode_sub_channel' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	        ),
	        'sub_channel' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'type_outlet' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	        ),
	        'kode_region' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	        ),
	        'region' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'qty' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'faktor_kali' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'hjp' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '20,2',
	        ),
	        'hjp2' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hna' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '20,2',
	        ),
	        'hpc' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hphb' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'harga' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'whse' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '1',
	            'null'             => TRUE,
	        ),
	        'tanggal_expired' => array(
	            'type'             => 'DATE',
	        ),
	        'batch' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '20',
	            'null'             => TRUE,
	        ),
	        'prsnd' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	            'null'             => TRUE,
	        ),
	        'prsnpot' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	            'null'             => TRUE,
	        ),
	        'prsnt' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	            'null'             => TRUE,
	        ),
	        'prsnbp' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	            'null'             => TRUE,
	        ),
	        'prsnbmp' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	            'null'             => TRUE,
	        ),
	        'momtyp' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'mom' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'momup' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'dismup' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'disoi' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'dof' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'cn1' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'cn2' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'cn3' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'cn4' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'cn5' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'addisc' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'bonus' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'facAcu' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '20',
	            'null'             => TRUE,
	        ),
	        'tanggalAcu' => array(
	            'type'             => 'DATE',
	        ),
	        'matchMom' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'sendBr' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'diff' => array(
	            'type'             => 'DOUBLE',
	            'constraint'       => '11,2',
	        ),
	        'sistype' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '20',
	            'null'             => TRUE,
	        ),
	        'nip' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'nama' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'id_organogram_mr' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'organogram_mr' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'nip_am' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'nama_am' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'id_organogram_am' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'organogram_am' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'nip_rm' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'nama_rm' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'id_organogram_rm' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'organogram_rm' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'nip_nsm' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'nama_nsm' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'id_organogram_nsm' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'organogram_nsm' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'nip_asdir' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'nama_asdir' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'id_organogram_asdir' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'organogram_asdir' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'nip_bud' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'nama_bud' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => TRUE,
	        ),
	        'id_organogram_bud' => array(
	            'type'             => 'INT',
	            'constraint'       => '11',
	        ),
	        'organogram_bud' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	        ),
	        'kode_divisi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'divisi' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'kode_team' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => TRUE,
	        ),
	        'team' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'bumn' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '1',
	            'null'             => TRUE,
	        ),
	        'dun' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'eod_close' => array(
	            'type'             => 'DATETIME',
	        ),
	        'hjp3' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hjp4' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hjp5' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hjp6' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hna2' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hna3' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hna4' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hna5' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'hna6' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	        ),
	        'tb' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '6',
	            'null'             => TRUE,
	        ),
	        'tpdisc' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '1',
	            'null'             => TRUE,
	        ),
	        'distribute_apks' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'distributed_id' => array(
	            'type'             => 'INT',
	            'constraint'       => '11'
	        ),
	        'distributed_name' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100'
	        ),
	        'parent_id' => array(
	            'type'             => 'INT',
	            'constraint'       => '11'
	        ),
	        'subdist' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'dist_sector' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30'
	        ),
	        'proccess_price' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'proccess_employee' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'proccess_download' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'proccess_attr_oi' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'missing_facno'    => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        ),
	        'hint_edit' => array(
	            'type'             => 'INT',
	            'constraint'       => '11'
	        ),
	        'is_update' => array(
	            'type'             => 'TINYINT',
	            'constraint'       => '1'
	        )
	    );
	    $table         = $this->tbl_transaksi.'_'.$year.$month;
	    $attributes    = array('ENGINE' => 'MyISAM');
	    $this->dbforge->add_field($fields);
	    $this->dbforge->add_key('id', TRUE);
	    $this->dbforge->create_table($table,true,$attributes);
	    $field_index   = array(
	        'kode_distributor', 'distributor', 'type', 'facno', 'tanggal', 'kode_produk', 'produk', 'kode_produk_oi', 'produk_oi', 'hjp',
	        'kode_group_produk', 'group_produk', 'kode_subgroup_produk', 'subgroup_produk', 'kode_branch', 'branch', 'kode_outlet_oi', 'outlet_oi',
	        'id_branch_oi', 'kode_branch_oi', 'branch_oi', 'id_organogram_mr', 'id_organogram_am', 'id_organogram_rm', 'id_organogram_nsm',
	        'id_organogram_asdir', 'id_organogram_bud', 'area', 'kode_outlet', 'outlet', 'kode_group_outlet', 'group_outlet', 'kode_salur', 'kode_sector', 'kode_channel', 'kode_sub_channel', 'kode_region', 'sector', 'nip', 'nama',
	        'nip_am', 'nama_am', 'nip_rm', 'nama_rm', 'nip_nsm', 'nama_nsm', 'nip_asdir', 'nama_asdir', 'nip_bud', 'nama_bud','subdist','dist_sector',
	        'kode_divisi', 'divisi', 'kode_team', 'team', 'distribute_apks', 'parent_id', 'proccess_price', 'proccess_employee', 'proccess_download', 'proccess_attr_oi', 'missing_facno'
	    );
	    $check_trx_lock    = get_data($this->tbl_trx_lock,array('where_array'=>array('tabel'=>$table)))->row();
	    if(empty($check_trx_lock->tabel)) {
	        insert_data($this->tbl_trx_lock,array('tabel'=>$table));
	    }
	    foreach($field_index as $f) {
	        db_query('CREATE INDEX idx_'.$f.' ON '.$table.'('.$f.')');
	    }
	    $transaction_all    = db_query("SHOW TABLES FROM `".db_name()."` WHERE LEFT(`Tables_in_".db_name()."`,".strlen($this->tbl_transaksi.'_').") = '".$this->tbl_transaksi."_'")->result_array();
	    $transaction_yearly = db_query("SHOW TABLES FROM `".db_name()."` WHERE LEFT(`Tables_in_".db_name()."`,".strlen($this->tbl_transaksi.'_'.$year).") = '".$this->tbl_transaksi."_".$year."'")->result_array();
	    $trx_all            = array();
	    $trx_yearly         = array();
	    foreach($transaction_all as $q) {
	        $trx_all[] = 'SELECT * FROM '.$q['Tables_in_'.db_name()];
	    }
	    foreach($transaction_yearly as $q) {
	        $trx_yearly[] = 'SELECT * FROM '.$q['Tables_in_'.db_name()];
	    }
	    db_query('CREATE OR REPLACE VIEW '.$this->view_transaksi.' AS '.implode(' UNION ',$trx_all));
	    db_query('CREATE OR REPLACE VIEW '.$this->view_transaksi.'_'.$year.' AS '.implode(' UNION ',$trx_yearly));
	}
	
}