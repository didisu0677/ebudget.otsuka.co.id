<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	        'templates/chart/FusionCharts.js',
	        'templates/chart/FusionCharts.lib.js',
	        'templates/js/applications/dashboard/dashboard.js'
	    );
	    view(':dashboard/content',$data,$data['access']['view']);
	}
	
	function get_chart() {
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row_array();
	    $tahun     = post('tahun');
	    $tipe      = post('tipe');
	    $yname     = $tipe == 'val' ? lang('lbl_value') : lang('lbl_qty');
	    $select    = $tipe == 'val' ? 'SUM(`hjp` * ((`qty` - `bonus`) * `faktor_kali`)) AS jml' : 'SUM((`qty` - `bonus`) * `faktor_kali`) AS jml';
	    $frekuensi = post('frekuensi');
	    if($frekuensi == 'y') {
	        $i_start   = 1;
	        $i_end     = 12;
	        $add_title = '';
	    } elseif($frekuensi == 'c1') {
	        $i_start   = 1;
	        $i_end     = 4;
	        $add_title = ' ('.lang('lbl_cycle').' 1)';
	    } elseif($frekuensi == 'c2') {
	        $i_start   = 5;
	        $i_end     = 8;
	        $add_title = ' ('.lang('lbl_cycle').' 2)';
	    } elseif($frekuensi == 'c3') {
	        $i_start   = 9;
	        $i_end     = 12;
	        $add_title = ' ('.lang('lbl_cycle').' 3)';
	    }
	    if(!get('d3')) {
	        $title = strtoupper(lang('lbl_national'));
	    } else {
	        if(!get('d4')) {
	            $divisi    = get_data($this->tbl_divisi,array('where_array'=>array('kode'=>get('d3'))))->row();
	            $title     = $divisi->divisi;
	        } else {
	            if(!get('d5')) {
	                $team      = get_data($this->tbl_team,array('where_array'=>array('kode'=>get('d4'))))->row();
	                $title     = $team->team;
	            } else {
	                $exp       = explode('--',get('d5'));
	                $title     = $exp[4];
	            }
	        }
	    }
	    $data['graph']['chart'] = array(
	        "caption"                   => $title,
	        "subcaption"                => $tahun.$add_title,
            "yaxisname"                 => $yname,
	        "paletteColors"             => "#E8F5FF,#FFFFE8,#E8FFE8",
	        "exportenabled"             => "1",
	        "exportatclient"            => "1",
	        "animation"                 => "1",
	        "showborder"                => "0",
	        "legendborderalpha"         => "0",
	        "showalternatehgridcolor"   => "1",
	        "showvalues"                => "1",
	        "showsum"                   => "1",
	        "bgcolor"                   => "#ffffff",
	        "borderalpha"               => "20",
	        "showcanvasborder"          => "0",
	        "useplotgradientcolor"      => "0",
	        "plotborderalpha"           => "10",
	        "legendborderalpha"         => "0",
	        "legendshadow"              => "0",
	        "showXAxisLine"             => "1",
	        "valuefontcolor"            => "#ffffff",
	        "xAxisLineColor"            => "#999999",
	        "divlineColor"              => "#999999",
	        "divLineIsDashed"           => "1",
	        "showalternatehgridcolor"   => "0",
	        "subcaptionFontBold"        => "0",
	        "subcaptionFontSize"        => "14"
	    );
	    $data['graph']['dataset']   = array(
	        0  => array(
	            'seriesname'   => ($tahun - 1).$add_title,
	            'alpha'        => '90'
	        ),
	        1  => array(
	            'seriesname'   => lang('lbl_target'),
	            'alpha'        => '90'
	        ),
	        2  => array(
	            'seriesname'   => lang('lbl_actual'),
	            'alpha'        => '90'
	        )
	    );
	    $data['table']      = '<table border="1" class="table table-striped table-bordered table-custom">';
	    $data['table']     .= '<thead><tr><th></th><th class="text-right">'.lang('lbl_target').$add_title.'</th><th class="text-right">'.lang('lbl_actual').$add_title.'</th><th class="text-right">'.($tahun-1).$add_title.'</th><th class="text-center">'.lang('lbl_achievement').'</th><th class="text-center">'.lang('lbl_growth').'</th></tr></thead><tbody>';
	    if(!get('d2')) {
	        $nip   = array();
	        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	            $arr_mr    = array(
	                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                'where_array'  => array(
	                    'n_mr !='      => '',
	                    'tanggal <='   => date('Y-m-d')
	                ),
	                'sort'     => 'DESC',
	                'sort_by'  => 'tanggal'
	            );
	            if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	            else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	            else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	            else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	            else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	            else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	            foreach($mr as $m) {
	                $nip[] = $m->n_mr;
	            }
	        }
	        $arr_select = array();
	        for($i=$i_start;$i<=$i_end;$i++) {
	            $arr_select[]  = '`'.$tipe.'_'.sprintf('%02d',$i).'`';
	        }
	        $select_target = 'SUM('.implode(' + ', $arr_select).') AS jml';
	        $arr_target    = array(
	            'select'       => $select_target,
	            'where_array'  => array(
	                'tahun'    => post('tahun')
	            )
	        );
	        if(count($dt['kode_divisi']) > 0) {
	            $arr_target['where_in']['kode_divisi'] = $dt['kode_divisi'];
	        }
	        if(count($dt['kode_team']) > 0) {
	            $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	        }
	        if(count($nip) > 0) {
	            $arr_target['where_in']['nip'] = $nip;
	        }
	        $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	        $total             = 0;
	        $total_last        = 0;
	        for($i=$i_start;$i<=$i_end;$i++) {
	            $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	            $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	            $arr   = array(
	                'select'        => $select
	            );
	            if(count($dt['kode_divisi']) > 0) {
	                $arr['where_in']['kode_divisi'] = $dt['kode_divisi'];
	            }
	            if(count($dt['kode_team']) > 0) {
	                $arr['where_in']['kode_team'] = $dt['kode_team'];
	            }
	            if($user['id_group'] == 4) {
	                $arr['where_array']['nip_bud']      = $user['nip'];
	            }elseif($user['id_group'] == 5) {
	                $arr['where_array']['nip_asdir']    = $user['nip'];
	            }elseif($user['id_group'] == 6) {
	                $arr['where_array']['nip_nsm']      = $user['nip'];
	            }elseif($user['id_group'] == 7) {
	                $arr['where_array']['nip_rm']       = $user['nip'];
	            }elseif($user['id_group'] == 8) {
	                $arr['where_array']['nip_am']       = $user['nip'];
	            }elseif($user['id_group'] == 9) {
	                $arr['where_array']['nip']          = $user['nip'];
	            }else{
                    $arr['where_array']['parent_id']    = 0;
                }
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $total += $jumlah->jml;
	            }
	            if(table_exists($table_last)) {
	                $jumlah_last    = get_data($table_last,$arr)->row();
	                $total_last += $jumlah_last->jml;
	            }
	        }
	        $ach       = $target->jml == 0 ? '-' : number_format(( $total / $target->jml )  * 100,2,'.','').'%';
	        $growth    = $total_last == 0 ? '-' : number_format((($total - $total_last) / $total_last) * 100,2,'.','').'%';
            $data['graph']['categories']['category'][]['label'] = strtoupper(lang('lbl_national'));
            $data['graph']['dataset'][0]['data'][0]['value'] = $total_last ? $total_last : 0;
            $data['graph']['dataset'][1]['data'][0]['value'] = $target->jml ? $target->jml : 0;
            $data['graph']['dataset'][1]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
            $data['graph']['dataset'][2]['data'][0]['value'] = $total ? $total : 0;
            $data['graph']['dataset'][2]['data'][0]['link']  = 'Javascript:chartPerformance("1","'.$title.'")';
            $data['table']     .= '<tr>';
            $data['table']     .= '<td>'.strtoupper(lang('lbl_national')).'</td>';
            $data['table']     .= '<td class="text-right">'.number_format($target->jml).'</td>';
            $data['table']     .= '<td class="text-right">'.number_format($total).'</td>';
            $data['table']     .= '<td class="text-right">'.number_format($total_last).'</td>';
            $data['table']     .= '<td class="text-center">'.$ach.'</td>';
            $data['table']     .= '<td class="text-center">'.$growth.'</td>';
            $data['table']     .= '</tr>';
	    } else {
	        if(!get('d3')) {
	            $arr_divisi    = array(
	                'select'   => '`kode`,`divisi`'
	            );
	            if(count($dt['kode_divisi']) > 0) {
	                $arr_divisi['where_in']['kode']    = $dt['kode_divisi'];
	            }
	            $divisi    = get_data($this->tbl_divisi,$arr_divisi)->result();
	            foreach($divisi as $k => $b) {
	                $nip   = array();
	                if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	                    $arr_mr    = array(
	                        'select'       => 'DISTINCT(n_mr) AS n_mr',
	                        'where_array'  => array(
	                            'n_mr !='      => '',
	                            'tanggal <='   => date('Y-m-d')
	                        ),
	                        'sort'     => 'DESC',
	                        'sort_by'  => 'tanggal'
	                    );
	                    if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	                    else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	                    else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	                    else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	                    else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	                    else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	                    $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                    foreach($mr as $m) {
	                        $nip[] = $m->n_mr;
	                    }
	                }
	                $arr_select = array();
	                for($i=$i_start;$i<=$i_end;$i++) {
	                    $arr_select[]  = '`'.$tipe.'_'.sprintf('%02d',$i).'`';
	                }
	                $select_target = 'SUM('.implode(' + ', $arr_select).') AS jml';
	                $arr_target    = array(
	                    'select'       => $select_target,
	                    'where_array'  => array(
	                        'tahun'    => post('tahun'),
                            'kode_divisi'  => $b->kode
	                    )
	                );
	                if(count($dt['kode_team']) > 0) {
	                    $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	                }
	                if(count($nip) > 0) {
	                    $arr_target['where_in']['nip'] = $nip;
	                }
	                $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                $total             = 0;
	                $total_last        = 0;
	                for($i=$i_start;$i<=$i_end;$i++) {
	                    $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                    $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	                    $arr   = array(
	                        'select'        => $select,
                            'where_array'   => array(
                                'kode_divisi'  => $b->kode
                            )
	                    );
	                    if(count($dt['kode_team']) > 0) {
	                        $arr['where_in']['kode_team'] = $dt['kode_team'];
	                    }
	                    if($user['id_group'] == 4) {
	                        $arr['where_array']['nip_bud']      = $user['nip'];
	                    }elseif($user['id_group'] == 5) {
	                        $arr['where_array']['nip_asdir']    = $user['nip'];
	                    }elseif($user['id_group'] == 6) {
	                        $arr['where_array']['nip_nsm']      = $user['nip'];
	                    }elseif($user['id_group'] == 7) {
	                        $arr['where_array']['nip_rm']       = $user['nip'];
	                    }elseif($user['id_group'] == 8) {
	                        $arr['where_array']['nip_am']       = $user['nip'];
	                    }elseif($user['id_group'] == 9) {
	                        $arr['where_array']['nip']          = $user['nip'];
	                    }else{
                            $arr['where_array']['parent_id']    = 0;
                        }
	                    if(table_exists($table)) {
	                        $jumlah    = get_data($table,$arr)->row();
	                        $total += $jumlah->jml;
	                    }
	                    if(table_exists($table_last)) {
	                        $jumlah_last    = get_data($table_last,$arr)->row();
	                        $total_last += $jumlah_last->jml;
	                    }
	                }
	                $ach       = $target->jml == 0 ? '-' : number_format(( $total / $target->jml )  * 100,2,'.','').'%';
	                $growth    = $total_last == 0 ? '-' : number_format((($total - $total_last) / $total_last) * 100,2,'.','').'%';
	                $data['graph']['categories']['category'][]['label'] = strtoupper($b->divisi);
	                $data['graph']['dataset'][0]['data'][$k]['value'] = $total_last ? $total_last : 0;
	                $data['graph']['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                $data['graph']['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['graph']['dataset'][2]['data'][$k]['value'] = $total ? $total : 0;
	                $data['graph']['dataset'][2]['data'][$k]['link']  = 'Javascript:chartPerformance("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['table']     .= '<tr>';
	                $data['table']     .= '<td>'.strtoupper($b->divisi).'</td>';
	                $data['table']     .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                $data['table']     .= '<td class="text-right">'.number_format($total).'</td>';
	                $data['table']     .= '<td class="text-right">'.number_format($total_last).'</td>';
	                $data['table']     .= '<td class="text-center">'.$ach.'</td>';
	                $data['table']     .= '<td class="text-center">'.$growth.'</td>';
	                $data['table']     .= '</tr>';
	            }
	        } else {
	            if(!get('d4')) {
	                $arr_team    = array(
	                    'select'       => '`kode`,`team`',
	                    'where_array'  => array(
	                        'kode_divisi'  => get('d3')
	                    )
	                );
	                if(count($dt['kode_team']) > 0) {
	                    $arr_team['where_in']['kode']    = $dt['kode_team'];
	                }
	                $team    = get_data($this->tbl_team,$arr_team)->result();
	                foreach($team as $k => $b) {
	                    $nip   = array();
	                    if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	                        $arr_mr    = array(
	                            'select'       => 'DISTINCT(n_mr) AS n_mr',
	                            'where_array'  => array(
	                                'n_mr !='      => '',
	                                'tanggal <='   => date('Y-m-d')
	                            ),
	                            'sort'     => 'DESC',
	                            'sort_by'  => 'tanggal'
	                        );
	                        if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	                        else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	                        else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	                        else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	                        else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	                        else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	                        $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                        foreach($mr as $m) {
	                            $nip[] = $m->n_mr;
	                        }
	                    }
	                    $arr_select = array();
	                    for($i=$i_start;$i<=$i_end;$i++) {
	                        $arr_select[]  = '`'.$tipe.'_'.sprintf('%02d',$i).'`';
	                    }
	                    $select_target = 'SUM('.implode(' + ', $arr_select).') AS jml';
	                    $arr_target    = array(
	                        'select'       => $select_target,
	                        'where_array'  => array(
	                            'tahun'    => post('tahun'),
	                            'kode_divisi'  => get('d3'),
	                            'kode_team'  => $b->kode
	                        )
	                    );
	                    if(count($dt['kode_team']) > 0) {
	                        $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	                    }
	                    if(count($nip) > 0) {
	                        $arr_target['where_in']['nip'] = $nip;
	                    }
	                    $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                    $total             = 0;
	                    $total_last        = 0;
	                    for($i=$i_start;$i<=$i_end;$i++) {
	                        $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                        $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	                        $arr   = array(
	                            'select'        => $select,
	                            'where_array'   => array(
	                                'kode_divisi'  => get('d3'),
	                                'kode_team'  => $b->kode
	                            )
	                        );
	                        if($user['id_group'] == 4) {
	                            $arr['where_array']['nip_bud']      = $user['nip'];
	                        }elseif($user['id_group'] == 5) {
	                            $arr['where_array']['nip_asdir']    = $user['nip'];
	                        }elseif($user['id_group'] == 6) {
	                            $arr['where_array']['nip_nsm']      = $user['nip'];
	                        }elseif($user['id_group'] == 7) {
	                            $arr['where_array']['nip_rm']       = $user['nip'];
	                        }elseif($user['id_group'] == 8) {
	                            $arr['where_array']['nip_am']       = $user['nip'];
	                        }elseif($user['id_group'] == 9) {
	                            $arr['where_array']['nip']          = $user['nip'];
	                        }else{
                                $arr['where_array']['parent_id']    = 0;
                            }
	                        if(table_exists($table)) {
	                            $jumlah    = get_data($table,$arr)->row();
	                            $total += $jumlah->jml;
	                        }
	                        if(table_exists($table_last)) {
	                            $jumlah_last    = get_data($table_last,$arr)->row();
	                            $total_last += $jumlah_last->jml;
	                        }
	                    }
	                    $ach       = $target->jml == 0 ? '-' : number_format(( $total / $target->jml )  * 100,2,'.','').'%';
	                    $growth    = $total_last == 0 ? '-' : number_format((($total - $total_last) / $total_last) * 100,2,'.','').'%';
	                    $data['graph']['categories']['category'][]['label'] = strtoupper($b->team);
	                    $data['graph']['dataset'][0]['data'][$k]['value'] = $total_last ? $total_last : 0;
	                    $data['graph']['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                    $data['graph']['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['graph']['dataset'][2]['data'][$k]['value'] = $total ? $total : 0;
	                    $data['graph']['dataset'][2]['data'][$k]['link']  = 'Javascript:chartPerformance("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['table']     .= '<tr>';
	                    $data['table']     .= '<td>'.strtoupper($b->team).'</td>';
	                    $data['table']     .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                    $data['table']     .= '<td class="text-right">'.number_format($total).'</td>';
	                    $data['table']     .= '<td class="text-right">'.number_format($total_last).'</td>';
	                    $data['table']     .= '<td class="text-center">'.$ach.'</td>';
	                    $data['table']     .= '<td class="text-center">'.$growth.'</td>';
	                    $data['table']     .= '</tr>';
	                }
	            } else {
	                if(!get('d5')) {
	                    $h_org     = get_data($this->tbl_history_organogram,array(
	                        'where_array'  => array(
	                            'tanggal <='   => post('tahun').'-12-01',
	                            'kode_divisi'  => get('d3'),
	                            'kode_team'    => get('d4'),
	                        ),
	                        'sort_by'      => 'tanggal',
	                        'sort'         => 'DESC'
	                    ))->row();
	                    if(isset($h_org->id)) {
	                        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	                            $arr_org   = array(
	                                'kode_divisi'              => get('d3'),
	                                'kode_team'                => get('d4'),
	                                'id_history_organogram'    => $h_org->id,
	                                'nip'                      => $user['nip']
	                            );
	                            $h_org_peg = get_data($this->tbl_history_organogram_pegawai,array('where_array'=>$arr_org))->row();
	                            $id_par_org    = $h_org_peg->id_organogram;
	                            $child_org = get_data($this->tbl_history_organogram_list,array(
	                                'select'       => 'id_organogram',
	                                'where_array'  => array(
	                                    'kode_divisi'              => get('d3'),
	                                    'kode_team'                => get('d4'),
	                                    'id_history_organogram'    => $h_org->id,
	                                    'id_organogram'            => $id_par_org
	                                )
	                            ))->result();
	                        } else {
	                            $id_par_org    = 0;
	                            $child_org = get_data($this->tbl_history_organogram_list,array(
	                                'select'       => 'id_organogram',
	                                'where_array'  => array(
	                                    'kode_divisi'              => get('d3'),
	                                    'kode_team'                => get('d4'),
	                                    'id_history_organogram'    => $h_org->id,
	                                    'parent_id_organogram'     => $id_par_org
	                                )
	                            ))->result();
	                        }
	                        $id_org    = array();
	                        foreach ($child_org as $co) {
	                            $id_org[]  = $co->id_organogram;
	                        }
	                        if(count($id_org) > 0) {
	                            $arr_emp   = array(
	                                'select'       => 'id_history_organogram AS a,id_organogram AS b,nip AS c,nama AS d,id_group AS e',
	                                'where_array'  => array(
	                                    'kode_divisi'              => get('d3'),
	                                    'kode_team'                => get('d4'),
	                                    'id_history_organogram'    => $h_org->id
	                                ),
	                                'where_in'     => array(
	                                    'id_organogram'            => $id_org
	                                )
	                            );
	                            if($user['id_group'] == 9) $arr_emp['where_array']['nip']  = $user['nip'];
	                            $employee  = get_data($this->tbl_history_organogram_pegawai,$arr_emp)->result();
	                            foreach($employee as $k => $e) {
	                                $org   = get_data($this->tbl_history_organogram_list,array('select'=>'level','where_array'=>array('id_history_organogram'=>$e->a,'id_organogram'=>$e->b)))->row();
	                                $nip   = array();
                                    $arr_mr    = array(
                                        'select'       => 'DISTINCT(n_mr) AS n_mr',
                                        'where_array'  => array(
                                            'n_mr !='      => '',
                                            'tanggal <='   => post('tahun').'-12-01'
                                        ),
                                        'sort'     => 'DESC',
                                        'sort_by'  => 'tanggal'
                                    );
                                    if($org->level == 4) $arr_mr['where_array']['n_bud']         = $e->c;
                                    else if($org->level == 5) $arr_mr['where_array']['n_asdir']  = $e->c;
                                    else if($org->level == 6) $arr_mr['where_array']['n_nsm']    = $e->c;
                                    else if($org->level == 7) $arr_mr['where_array']['n_rm']     = $e->c;
                                    else if($org->level == 8) $arr_mr['where_array']['n_am']     = $e->c;
                                    else if($org->level == 9) $arr_mr['where_array']['n_mr']     = $e->c;
                                    $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
                                    foreach($mr as $m) {
                                        $nip[] = $m->n_mr;
                                    }
                                    $arr_select = array();
                                    for($i=$i_start;$i<=$i_end;$i++) {
                                        $arr_select[]  = '`'.$tipe.'_'.sprintf('%02d',$i).'`';
                                    }
                                    $select_target = 'SUM('.implode(' + ', $arr_select).') AS jml';
                                    $arr_target    = array(
	                                    'select'       => $select_target,
	                                    'where_array'  => array(
	                                        'tahun'    => post('tahun'),
	                                        'kode_divisi'  => get('d3'),
	                                        'kode_team'    => get('d4')
	                                    )
	                                );
	                                if(count($nip) > 0) {
	                                    $arr_target['where_in']['nip'] = $nip;
	                                } else {
                                        $arr_target['where_array']['nip'] = $e->c;
                                    }
	                                $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                                $total             = 0;
	                                $total_last        = 0;
	                                for($i=$i_start;$i<=$i_end;$i++) {
	                                    $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                                    $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	                                    $arr   = array(
	                                        'select'        => $select,
	                                        'where_array'   => array(
	                                            'kode_divisi'  => get('d3'),
	                                            'kode_team'  => get('d4')
	                                        )
	                                    );
	                                    if($org->level == 4) $arr['where_array']['nip_bud']          = $e->c;
	                                    else if($org->level == 5) $arr['where_array']['nip_asdir']   = $e->c;
	                                    else if($org->level == 6) $arr['where_array']['nip_nsm']     = $e->c;
	                                    else if($org->level == 7) $arr['where_array']['nip_rm']      = $e->c;
	                                    else if($org->level == 8) $arr['where_array']['nip_am']      = $e->c;
	                                    else if($org->level == 9) $arr['where_array']['nip']         = $e->c;
	                                    if(table_exists($table)) {
	                                        $jumlah    = get_data($table,$arr)->row();
	                                        $total += $jumlah->jml;
	                                    }
	                                    if(table_exists($table_last)) {
	                                        $jumlah_last    = get_data($table_last,$arr)->row();
	                                        $total_last += $jumlah_last->jml;
	                                    }
	                                }
	                                $ach       = $target->jml == 0 ? '-' : number_format(( $total / $target->jml )  * 100,2,'.','').'%';
	                                $growth    = $total_last == 0 ? '-' : number_format((($total - $total_last) / $total_last) * 100,2,'.','').'%';
	                                $data['graph']['categories']['category'][]['label'] = strtoupper($e->d);
	                                $data['graph']['dataset'][0]['data'][$k]['value'] = $total_last ? $total_last : 0;
	                                $data['graph']['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                                if($user['id_group'] != 9) {
	                                     $data['graph']['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
	                                }
	                                $data['graph']['dataset'][2]['data'][$k]['value'] = $total ? $total : 0;
	                                $data['graph']['dataset'][2]['data'][$k]['link']  = 'Javascript:chartPerformance("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
	                                $data['table']     .= '<tr>';
	                                $data['table']     .= '<td>'.strtoupper($e->d).'</td>';
	                                $data['table']     .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                                $data['table']     .= '<td class="text-right">'.number_format($total).'</td>';
	                                $data['table']     .= '<td class="text-right">'.number_format($total_last).'</td>';
	                                $data['table']     .= '<td class="text-center">'.$ach.'</td>';
	                                $data['table']     .= '<td class="text-center">'.$growth.'</td>';
	                                $data['table']     .= '</tr>';
	                                
	                            }
	                        }
	                    }
	                } else {
	                    $attr      = explode('--', get('d5'));
	                    $child_org = get_data($this->tbl_history_organogram_list,array(
	                        'select'       => 'id_organogram',
	                        'where_array'  => array(
	                            'kode_divisi'              => get('d3'),
	                            'kode_team'                => get('d4'),
	                            'id_history_organogram'    => $attr[0],
	                            'parent_id_organogram'     => $attr[1]
	                        )
	                    ))->result();
	                    $id_org    = array();
	                    foreach ($child_org as $co) {
	                        $id_org[]  = $co->id_organogram;
	                    }
	                    if(count($id_org) > 0) {
	                        $employee  = get_data($this->tbl_history_organogram_pegawai,array(
	                            'select'       => 'id_history_organogram AS a,id_organogram AS b,nip AS c,nama AS d,id_group AS e',
	                            'where_array'  => array(
	                                'kode_divisi'              => get('d3'),
	                                'kode_team'                => get('d4'),
	                                'id_history_organogram'    => $attr[0]
	                            ),
	                            'where_in'     => array(
	                                'id_organogram'            => $id_org
	                            )
	                        ))->result();
	                        foreach($employee as $k => $e) {
	                            $org   = get_data($this->tbl_history_organogram_list,array('select'=>'level','where_array'=>array('id_history_organogram'=>$e->a,'id_organogram'=>$e->b)))->row();	                             
	                            $nip   = array();
	                            $arr_mr    = array(
	                                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                                'where_array'  => array(
	                                    'n_mr !='      => '',
	                                    'tanggal <='   => post('tahun').'-12-01'
	                                ),
	                                'sort'     => 'DESC',
	                                'sort_by'  => 'tanggal'
	                            );
	                            if($org->level == 4) $arr_mr['where_array']['n_bud']         = $e->c;
	                            else if($org->level == 5) $arr_mr['where_array']['n_asdir']  = $e->c;
	                            else if($org->level == 6) $arr_mr['where_array']['n_nsm']    = $e->c;
	                            else if($org->level == 7) $arr_mr['where_array']['n_rm']     = $e->c;
	                            else if($org->level == 8) $arr_mr['where_array']['n_am']     = $e->c;
	                            else if($org->level == 9) $arr_mr['where_array']['n_mr']     = $e->c;
	                            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                            foreach($mr as $m) {
	                                $nip[] = $m->n_mr;
	                            }
	                            $arr_select = array();
	                            for($i=$i_start;$i<=$i_end;$i++) {
	                                $arr_select[]  = '`'.$tipe.'_'.sprintf('%02d',$i).'`';
	                            }
	                            $select_target = 'SUM('.implode(' + ', $arr_select).') AS jml';
	                            $arr_target    = array(
	                                'select'       => $select_target,
	                                'where_array'  => array(
	                                    'tahun'    => post('tahun'),
	                                    'kode_divisi'  => get('d3'),
	                                    'kode_team'    => get('d4')
	                                )
	                            );
	                            if(count($nip) > 0) {
	                                $arr_target['where_in']['nip'] = $nip;
	                            } else {
                                    $arr_target['where_array']['nip'] = $e->c;
                                }
	                            $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                            $total             = 0;
	                            $total_last        = 0;
	                            for($i=$i_start;$i<=$i_end;$i++) {
	                                $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                                $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	                                $arr   = array(
	                                    'select'        => $select,
	                                    'where_array'   => array(
	                                        'kode_divisi'  => get('d3'),
	                                        'kode_team'  => get('d4')
	                                    )
	                                );
	                                if($org->level == 4) $arr['where_array']['nip_bud']          = $e->c;
	                                else if($org->level == 5) $arr['where_array']['nip_asdir']   = $e->c;
	                                else if($org->level == 6) $arr['where_array']['nip_nsm']     = $e->c;
	                                else if($org->level == 7) $arr['where_array']['nip_rm']      = $e->c;
	                                else if($org->level == 8) $arr['where_array']['nip_am']      = $e->c;
	                                else if($org->level == 9) $arr['where_array']['nip']         = $e->c;
	                                if(table_exists($table)) {
	                                    $jumlah    = get_data($table,$arr)->row();
	                                    $total += $jumlah->jml;
	                                }
	                                if(table_exists($table_last)) {
	                                    $jumlah_last    = get_data($table_last,$arr)->row();
	                                    $total_last += $jumlah_last->jml;
	                                }
	                            }
	                            $ach       = $target->jml == 0 ? '-' : number_format(( $total / $target->jml )  * 100,2,'.','').'%';
	                            $growth    = $total_last == 0 ? '-' : number_format((($total - $total_last) / $total_last) * 100,2,'.','').'%';
	                            $data['graph']['categories']['category'][]['label'] = strtoupper($e->d);
	                            $data['graph']['dataset'][0]['data'][$k]['value'] = $total_last ? $total_last : 0;
	                            $data['graph']['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                            if($e->e < 9) {
    	                            $data['graph']['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
	                            }
	                            $data['graph']['dataset'][2]['data'][$k]['value'] = $total ? $total : 0;
	                            $data['graph']['dataset'][2]['data'][$k]['link']  = 'Javascript:chartPerformance("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
	                            $data['table']     .= '<tr>';
	                            $data['table']     .= '<td>'.strtoupper($e->d).'</td>';
	                            $data['table']     .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                            $data['table']     .= '<td class="text-right">'.number_format($total).'</td>';
	                            $data['table']     .= '<td class="text-right">'.number_format($total_last).'</td>';
	                            $data['table']     .= '<td class="text-center">'.$ach.'</td>';
	                            $data['table']     .= '<td class="text-center">'.$growth.'</td>';
	                            $data['table']     .= '</tr>';
	                        }
	                    }
	                }
	            }
	        }
	    }
	    $data['table'] .= '</tbody></table>';
	    $this->returnJson($data);
	}
	
	function get_chart_performance() {
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row_array();
	    $tahun     = post('tahun');
	    $tipe      = post('tipe');
	    $yname     = $tipe == 'val' ? lang('lbl_value') : lang('lbl_qty');
	    $select    = $tipe == 'val' ? 'SUM(`hjp` * ((`qty` - `bonus`) * `faktor_kali`)) AS jml' : 'SUM((`qty` - `bonus`) * `faktor_kali`) AS jml';
	    $frekuensi = post('frekuensi');
	    if($frekuensi == 'y') {
	        $i_start   = 1;
	        $i_end     = 12;
	        $add_title = '';
	    } elseif($frekuensi == 'c1') {
	        $i_start   = 1;
	        $i_end     = 4;
	        $add_title = ' ('.lang('lbl_cycle').' 1)';
	    } elseif($frekuensi == 'c2') {
	        $i_start   = 5;
	        $i_end     = 8;
	        $add_title = ' ('.lang('lbl_cycle').' 2)';
	    } elseif($frekuensi == 'c3') {
	        $i_start   = 9;
	        $i_end     = 12;
	        $add_title = ' ('.lang('lbl_cycle').' 3)';
	    }	     
	    if(!get('d3')) {
	        $title = strtoupper(lang('lbl_national'));
	    } else {
	        if(!get('d4')) {
	            $divisi    = get_data($this->tbl_divisi,array('where_array'=>array('kode'=>get('d3'))))->row();
	            $title     = $divisi->divisi;
	        } else {
	            if(!get('d5')) {
	                $team      = get_data($this->tbl_team,array('where_array'=>array('kode'=>get('d4'))))->row();
	                $title     = $team->team;
	            } else {
	                $exp       = explode('--',get('d5'));
	                $title     = $exp[4];
	            }
	        }
	    }
	    $data['graph']['chart'] = array(
	        "caption"                   => $title,
	        "subcaption"                => $tahun.$add_title,
	        "yaxisname"                 => $yname,
	        "paletteColors"             => "#E8F5FF,#50CE80,#e44a00",
	        "exportenabled"             => "1",
	        "exportatclient"            => "1",
	        "animation"                 => "1",
	        "showborder"                => "0",
	        "legendborderalpha"         => "0",
	        "showalternatehgridcolor"   => "1",
	        "showvalues"                => "1",
	        "showsum"                   => "1",
	        "bgcolor"                   => "#ffffff",
	        "borderalpha"               => "20",
	        "showcanvasborder"          => "0",
	        "useplotgradientcolor"      => "0",
	        "plotborderalpha"           => "10",
	        "legendborderalpha"         => "0",
	        "legendshadow"              => "0",
	        "showXAxisLine"             => "1",
	        "valuefontcolor"            => "#ffffff",
	        "xAxisLineColor"            => "#999999",
	        "divlineColor"              => "#999999",
	        "divLineIsDashed"           => "1",
	        "showalternatehgridcolor"   => "0",
	        "subcaptionFontBold"        => "0",
	        "subcaptionFontSize"        => "14"
	    );
	    $data['graph']['dataset']   = array(
	        0  => array(
	            'seriesname'   => lang('lbl_target'),
	            'alpha'        => '90'
	        ),
	        1  => array(
	            'seriesname'   => lang('lbl_actual'),
	            'renderas'     => 'Line',
	            'alpha'        => '90'
	        ),
	        2  => array(
	            'seriesname'   => ($tahun - 1).$add_title,
	            'renderas'     => 'Line',
	            'alpha'        => '90'
	        )
	    );
	    $data['table']      = '<table border="1" class="table table-striped table-bordered table-custom">';
	    $data['table']     .= '<thead><tr><th></th>';
	    for($i=$i_start;$i<=$i_end;$i++) {
	        $data['table']     .= '<th class="text-center">'.lang('lbl_'.strtolower(date('F',strtotime('2016-'.sprintf('%02d',$i).'-01')))).'</th>';
	    }
	    $data['table']     .= '<th class="text-center">'.lang('lbl_total').'</th></tr></thead><tbody>';
	    if(!get('d3')) {
	        $nip   = array();
	        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	            $arr_mr    = array(
	                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                'where_array'  => array(
	                    'n_mr !='      => '',
	                    'tanggal <='   => post('tahun').'-'.post('bulan').'-01'
	                ),
	                'sort'     => 'DESC',
	                'sort_by'  => 'tanggal'
	            );
	            if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	            else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	            else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	            else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	            else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	            else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	            foreach($mr as $m) {
	                $nip[] = $m->n_mr;
	            }
	        }
	        $total             = 0;
	        $total_last        = 0;
	        $total_target      = 0;
	        $j = 0;
	        for($i=$i_start;$i<=$i_end;$i++) {
	            $select_target = $tipe == 'val' ? 'SUM(`val_'.sprintf('%02d',$i).'`) AS jml' : 'SUM(`qty_'.sprintf('%02d',$i).'`) AS jml';
    	        $arr_target    = array(
    	            'select'       => $select_target,
    	            'where_array'  => array(
    	                'tahun'    => post('tahun')
    	            )
    	        );
    	        if(count($dt['kode_divisi']) > 0) {
    	            $arr_target['where_in']['kode_divisi'] = $dt['kode_divisi'];
    	        }
    	        if(count($dt['kode_team']) > 0) {
    	            $arr_target['where_in']['kode_team'] = $dt['kode_team'];
    	        }
    	        if(count($nip) > 0) {
    	            $arr_target['where_in']['nip'] = $nip;
    	        }
    	        $target        = get_data($this->tbl_target_field_force,$arr_target)->row();
	            $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	            $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	            $arr   = array(
	                'select'        => $select
	            );
	            if(count($dt['kode_divisi']) > 0) {
	                $arr['where_in']['kode_divisi'] = $dt['kode_divisi'];
	            }
	            if(count($dt['kode_team']) > 0) {
	                $arr['where_in']['kode_team'] = $dt['kode_team'];
	            }
	            if($user['id_group'] == 4) {
	                $arr['where_array']['nip_bud']      = $user['nip'];
	            }elseif($user['id_group'] == 5) {
	                $arr['where_array']['nip_asdir']    = $user['nip'];
	            }elseif($user['id_group'] == 6) {
	                $arr['where_array']['nip_nsm']      = $user['nip'];
	            }elseif($user['id_group'] == 7) {
	                $arr['where_array']['nip_rm']       = $user['nip'];
	            }elseif($user['id_group'] == 8) {
	                $arr['where_array']['nip_am']       = $user['nip'];
	            }elseif($user['id_group'] == 9) {
	                $arr['where_array']['nip']          = $user['nip'];
	            }else{
                    $arr['where_array']['parent_id']    = 0;
                }
	            $actualy[$i]   = 0;
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $total     += $jumlah->jml;
	                $actualy[$i]   = $jumlah->jml;
	            }
	            $last[$i]   = 0;
	            if(table_exists($table_last)) {
	                $jumlah_last   = get_data($table_last,$arr)->row();
	                $total_last    += $jumlah_last->jml;
	                $last[$i]      = $jumlah_last->jml;
	            }
	            $total_target += $target->jml;
	            $trg[$i]       = $target->jml;
	            $data['graph']['categories']['category'][]['label'] = lang('lbl_'.strtolower(date('F',strtotime('2016-'.sprintf('%02d',$i).'-01'))));
	            $data['graph']['dataset'][0]['data'][$j]['value'] = $target->jml ? $target->jml : 0;
	            $data['graph']['dataset'][1]['data'][$j]['value'] = $actualy[$i] ? $actualy[$i] : 0;
	            $data['graph']['dataset'][2]['data'][$j]['value'] = $last[$i] ? $last[$i] : 0;
	            $j++;
	        }
	    } elseif(!get('d4')) {
	        $nip   = array();
	        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	            $arr_mr    = array(
	                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                'where_array'  => array(
	                    'n_mr !='      => '',
	                    'tanggal <='   => post('tahun').'-'.post('bulan').'-01'
	                ),
	                'sort'     => 'DESC',
	                'sort_by'  => 'tanggal'
	            );
	            if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	            else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	            else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	            else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	            else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	            else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	            foreach($mr as $m) {
	                $nip[] = $m->n_mr;
	            }
	        }
	        $total             = 0;
	        $total_last        = 0;
	        $total_target      = 0;
	        $j = 0;
	        for($i=$i_start;$i<=$i_end;$i++) {
	            $select_target = $tipe == 'val' ? 'SUM(`val_'.sprintf('%02d',$i).'`) AS jml' : 'SUM(`qty_'.sprintf('%02d',$i).'`) AS jml';
	            $arr_target    = array(
	                'select'       => $select_target,
	                'where_array'  => array(
	                    'tahun'        => post('tahun'),
	                    'kode_divisi'  => get('d3')
	                )
	            );
	            if(count($dt['kode_team']) > 0) {
	                $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	            }
	            if(count($nip) > 0) {
	                $arr_target['where_in']['nip'] = $nip;
	            }
	            $target        = get_data($this->tbl_target_field_force,$arr_target)->row();
	            $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	            $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	            $arr   = array(
	                'select'       => $select,
	                'where_array'  => array(
    	                'kode_divisi'  => get('d3')
                    )
	            );
	            if(count($dt['kode_team']) > 0) {
	                $arr['where_in']['kode_team'] = $dt['kode_team'];
	            }
	            if($user['id_group'] == 4) {
	                $arr['where_array']['nip_bud']      = $user['nip'];
	            }elseif($user['id_group'] == 5) {
	                $arr['where_array']['nip_asdir']    = $user['nip'];
	            }elseif($user['id_group'] == 6) {
	                $arr['where_array']['nip_nsm']      = $user['nip'];
	            }elseif($user['id_group'] == 7) {
	                $arr['where_array']['nip_rm']       = $user['nip'];
	            }elseif($user['id_group'] == 8) {
	                $arr['where_array']['nip_am']       = $user['nip'];
	            }elseif($user['id_group'] == 9) {
	                $arr['where_array']['nip']          = $user['nip'];
	            }else{
                    $arr['where_array']['parent_id']    = 0;
                }
	            $actualy[$i]   = 0;
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $total     += $jumlah->jml;
	                $actualy[$i]   = $jumlah->jml;
	            }
	            $last[$i]   = 0;
	            if(table_exists($table_last)) {
	                $jumlah_last   = get_data($table_last,$arr)->row();
	                $total_last    += $jumlah_last->jml;
	                $last[$i]      = $jumlah_last->jml;
	            }
	            $total_target += $target->jml;
	            $trg[$i]       = $target->jml;
	            $data['graph']['categories']['category'][]['label'] = lang('lbl_'.strtolower(date('F',strtotime('2016-'.sprintf('%02d',$i).'-01'))));
	            $data['graph']['dataset'][0]['data'][$j]['value'] = $target->jml ? $target->jml : 0;
	            $data['graph']['dataset'][1]['data'][$j]['value'] = $actualy[$i] ? $actualy[$i] : 0;
	            $data['graph']['dataset'][2]['data'][$j]['value'] = $last[$i] ? $last[$i] : 0;
	            $j++;
	        }
	    } elseif(!get('d5')) {
	        $nip   = array();
	        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {	            	            
	            $arr_mr    = array(
	                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                'where_array'  => array(
	                    'n_mr !='      => '',
	                    'tanggal <='   => post('tahun').'-'.post('bulan').'-01'
	                ),
	                'sort'     => 'DESC',
	                'sort_by'  => 'tanggal'
	            );
	            if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	            else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	            else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	            else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	            else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	            else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	            foreach($mr as $m) {
	                $nip[] = $m->n_mr;
	            }
	        }
	        $total             = 0;
	        $total_last        = 0;
	        $total_target      = 0;
	        $j = 0;
	        for($i=$i_start;$i<=$i_end;$i++) {
	            $select_target = $tipe == 'val' ? 'SUM(`val_'.sprintf('%02d',$i).'`) AS jml' : 'SUM(`qty_'.sprintf('%02d',$i).'`) AS jml';
	            $arr_target    = array(
	                'select'       => $select_target,
	                'where_array'  => array(
	                    'tahun'        => post('tahun'),
	                    'kode_divisi'  => get('d3'),
	                    'kode_team'    => get('d4')
	                )
	            );
	            if(count($nip) > 0) {
	                $arr_target['where_in']['nip'] = $nip;
	            }
	            $target        = get_data($this->tbl_target_field_force,$arr_target)->row();
	            $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	            $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	            $arr   = array(
	                'select'       => $select,
	                'where_array'  => array(
    	                'kode_divisi'  => get('d3'),
	                    'kode_team'    => get('d4')
                    )
	            );
	            if($user['id_group'] == 4) {
	                $arr['where_array']['nip_bud']      = $user['nip'];
	            }elseif($user['id_group'] == 5) {
	                $arr['where_array']['nip_asdir']    = $user['nip'];
	            }elseif($user['id_group'] == 6) {
	                $arr['where_array']['nip_nsm']      = $user['nip'];
	            }elseif($user['id_group'] == 7) {
	                $arr['where_array']['nip_rm']       = $user['nip'];
	            }elseif($user['id_group'] == 8) {
	                $arr['where_array']['nip_am']       = $user['nip'];
	            }elseif($user['id_group'] == 9) {
	                $arr['where_array']['nip']          = $user['nip'];
	            }else{
                    $arr['where_array']['parent_id']    = 0;
                }
	            $actualy[$i]   = 0;
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $total     += $jumlah->jml;
	                $actualy[$i]   = $jumlah->jml;
	            }
	            $last[$i]   = 0;
	            if(table_exists($table_last)) {
	                $jumlah_last   = get_data($table_last,$arr)->row();
	                $total_last    += $jumlah_last->jml;
	                $last[$i]      = $jumlah_last->jml;
	            }
	            $total_target += $target->jml;
	            $trg[$i]       = $target->jml;
	            $data['graph']['categories']['category'][]['label'] = lang('lbl_'.strtolower(date('F',strtotime('2016-'.sprintf('%02d',$i).'-01'))));
	            $data['graph']['dataset'][0]['data'][$j]['value'] = $target->jml ? $target->jml : 0;
	            $data['graph']['dataset'][1]['data'][$j]['value'] = $actualy[$i] ? $actualy[$i] : 0;
	            $data['graph']['dataset'][2]['data'][$j]['value'] = $last[$i] ? $last[$i] : 0;
	            $j++;
	        }
	    } else {
	        $attr  = explode('--', get('d5'));
	        $org   = get_data($this->tbl_history_organogram_list,array('select'=>'level','where_array'=>array('id_history_organogram'=>$attr[0],'id_organogram'=>$attr[1])))->row();
	        $nip   = array();
	        $arr_mr    = array(
	            'select'       => 'DISTINCT(n_mr) AS n_mr',
	            'where_array'  => array(
	                'n_mr !='      => '',
	                'tanggal <='   => post('tahun').'-12-01'
	            ),
	            'sort'     => 'DESC',
	            'sort_by'  => 'tanggal'
	        );
	        if($org->level == 4) $arr_mr['where_array']['n_bud']         = $attr[2];
	        else if($org->level == 5) $arr_mr['where_array']['n_asdir']  = $attr[2];
	        else if($org->level == 6) $arr_mr['where_array']['n_nsm']    = $attr[2];
	        else if($org->level == 7) $arr_mr['where_array']['n_rm']     = $attr[2];
	        else if($org->level == 8) $arr_mr['where_array']['n_am']     = $attr[2];
	        else if($org->level == 9) $arr_mr['where_array']['n_mr']     = $attr[2];
	        $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	        foreach($mr as $m) {
	            $nip[] = $m->n_mr;
	        }
	        $total             = 0;
	        $total_last        = 0;
	        $total_target      = 0;
	        $j = 0;
	        for($i=$i_start;$i<=$i_end;$i++) {
	            $select_target = $tipe == 'val' ? 'SUM(`val_'.sprintf('%02d',$i).'`) AS jml' : 'SUM(`qty_'.sprintf('%02d',$i).'`) AS jml';
	            $arr_target    = array(
	                'select'       => $select_target,
	                'where_array'  => array(
	                    'tahun'        => post('tahun'),
	                    'kode_divisi'  => get('d3'),
	                    'kode_team'    => get('d4')
	                )
	            );
	            if(count($dt['kode_team']) > 0) {
	                $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	            }
	            if(count($nip) > 0) {
	                $arr_target['where_in']['nip'] = $nip;
	            } else {
                    $arr_target['where_array']['nip'] = $attr[2];
                }
	            $target        = get_data($this->tbl_target_field_force,$arr_target)->row();
	            $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	            $table_last    = $this->tbl_transaksi.'_'.($tahun - 1).sprintf('%02d',$i);
	            $arr   = array(
	                'select'       => $select,
	                'where_array'  => array(
	                    'kode_divisi'  => get('d3'),
	                    'kode_team'    => get('d4')
	                )
	            );
	            if($org->level == 4) $arr['where_array']['nip_bud']         = $attr[2];
	            else if($org->level == 5) $arr['where_array']['nip_asdir']  = $attr[2];
	            else if($org->level == 6) $arr['where_array']['nip_nsm']    = $attr[2];
	            else if($org->level == 7) $arr['where_array']['nip_rm']     = $attr[2];
	            else if($org->level == 8) $arr['where_array']['nip_am']     = $attr[2];
	            else if($org->level == 9) $arr['where_array']['nip']        = $attr[2];
	            $actualy[$i]   = 0;
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $total     += $jumlah->jml;
	                $actualy[$i]   = $jumlah->jml;
	            }
	            $last[$i]   = 0;
	            if(table_exists($table_last)) {
	                $jumlah_last   = get_data($table_last,$arr)->row();
	                $total_last    += $jumlah_last->jml;
	                $last[$i]      = $jumlah_last->jml;
	            }
	            $total_target += $target->jml;
	            $trg[$i]       = $target->jml;
	            $data['graph']['categories']['category'][]['label'] = lang('lbl_'.strtolower(date('F',strtotime('2016-'.sprintf('%02d',$i).'-01'))));
	            $data['graph']['dataset'][0]['data'][$j]['value'] = $target->jml ? $target->jml : 0;
	            $data['graph']['dataset'][1]['data'][$j]['value'] = $actualy[$i] ? $actualy[$i] : 0;
	            $data['graph']['dataset'][2]['data'][$j]['value'] = $last[$i] ? $last[$i] : 0;
	            $j++;
	        }
	    }
	    $data['table'] .= '<tr><td>'.lang('lbl_target').'</td>';
	    for($i=$i_start;$i<=$i_end;$i++) {
	        $data['table'] .= '<td class="text-right">'.number_format($trg[$i]).'</td>';
	    }
	    $data['table'] .= '<td class="text-right"><b>'.number_format($total_target).'</b></td></tr>';
	    $data['table'] .= '<tr><td>'.lang('lbl_actual').'</td>';
	    for($i=$i_start;$i<=$i_end;$i++) {
	        $data['table'] .= '<td class="text-right">'.number_format($actualy[$i]).'</td>';
	    }
	    $data['table'] .= '<td class="text-right"><b>'.number_format($total).'</b></td></tr>';
	    $data['table'] .= '<tr><td>'.($tahun-1).'</td>';
	    for($i=$i_start;$i<=$i_end;$i++) {
	        $data['table'] .= '<td class="text-right">'.number_format($last[$i]).'</td>';
	    }
	    $data['table'] .= '<td class="text-right"><b>'.number_format($total_last).'</b></td></tr>';
	    $data['table'] .= '<tr><td>'.lang('lbl_achievement').'</td>';
	    for($i=$i_start;$i<=$i_end;$i++) {
	        $ach   = $trg[$i] == 0 ? '-' : number_format(( $actualy[$i] / $trg[$i] )  * 100,2,'.','').'%';
	        $data['table'] .= '<td class="text-center"><b>'.$ach.'</b></td>';
	    }
	    $ach   = $total_target == 0 ? '-' : number_format(( $total / $total_target )  * 100,2,'.','').'%';
	    $data['table'] .= '<td class="text-right"><b>'.$ach.'</b></td></tr>';
	    $data['table'] .= '<tr><td>'.lang('lbl_growth').'</td>';
	    for($i=$i_start;$i<=$i_end;$i++) {
	        $growth    = $last[$i] == 0 ? '-' : number_format((($actualy[$i] - $last[$i]) / $last[$i]) * 100,2,'.','').'%';
	        $data['table'] .= '<td class="text-center"><b>'.$growth.'</b></td>';
	    }
	    $growth    = $total_last == 0 ? '-' : number_format((($total - $total_last) / $total_last) * 100,2,'.','').'%';
	    $data['table'] .= '<td class="text-right"><b>'.$growth.'</b></td></tr>';
	    $data['table']     .= '</tbody></table>';
	    $this->returnJson($data);
	}
	
	function get_chart_ytd() {
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row_array();
	    $tahun     = post('tahun');
	    $bulan     = post('bulan');
	    $tipe      = post('tipe');
	    $yname     = $tipe == 'val' ? lang('lbl_value') : lang('lbl_qty');
	    $select    = $tipe == 'val' ? 'SUM(`hjp` * ((`qty` - `bonus`) * `faktor_kali`)) AS jml' : 'SUM((`qty` - `bonus`) * `faktor_kali`) AS jml';
	    if(!get('d3')) {
	        $title = strtoupper(lang('lbl_national'));
	    } else {
	        if(!get('d4')) {
	            $divisi    = get_data($this->tbl_divisi,array('where_array'=>array('kode'=>get('d3'))))->row();
	            $title     = $divisi->divisi;
	        } else {
	            if(!get('d5')) {
	                $team      = get_data($this->tbl_team,array('where_array'=>array('kode'=>get('d4'))))->row();
	                $title     = $team->team;
	            } else {
	                $exp       = explode('--',get('d5'));
	                $title     = $exp[4];
	            }
	        }
	    }
	    $data['graph']['chart'] = array(
	        "caption"                   => $title,
	        "subcaption"                => lang('lbl_'.strtolower(date('F',strtotime($tahun.'-'.$bulan.'-01')))).' '.$tahun,
	        "yaxisname"                 => $yname,
	        "paletteColors"             => "#FCD9D9,#FFFFE8,#E8F5FF,#FAE8FF,#E8FFE8,#E8FFF9",
	        "exportenabled"             => "1",
	        "exportatclient"            => "1",
	        "animation"                 => "1",
	        "showborder"                => "1",
	        "legendborderalpha"         => "0",
	        "showalternatehgridcolor"   => "1",
	        "showvalues"                => "1",
	        "showsum"                   => "1",
	        "bgcolor"                   => "#ffffff",
	        "borderalpha"               => "20",
	        "showcanvasborder"          => "0",
	        "useplotgradientcolor"      => "0",
	        "plotborderalpha"           => "10",
	        "legendborderalpha"         => "0",
	        "legendshadow"              => "0",
	        "showXAxisLine"             => "1",
	        "valuefontcolor"            => "#ffffff",
	        "xAxisLineColor"            => "#999999",
	        "divlineColor"              => "#999999",
	        "divLineIsDashed"           => "1",
	        "showalternatehgridcolor"   => "0",
	        "subcaptionFontBold"        => "0",
	        "subcaptionFontSize"        => "14"
	    );
        $ytd   = substr(lang('lbl_january'),0,3);
        if($bulan > 2) {
            $ytd .= '-'.substr(lang('lbl_'.strtolower(date('F',strtotime($tahun.'-'.($bulan-1).'-01')))),0,3);
        }
	    $data['graph']['dataset'][0]['dataset']   = array(
	        0  => array(
	            'seriesname'   => ($tahun - 1).' '.$ytd
	        ),
	        1  => array(
	            'seriesname'   => ($tahun - 1).' '.substr(lang('lbl_'.strtolower(date('F',strtotime($tahun.'-'.$bulan.'-01')))),0,3)
	        )
	    );
	    $data['graph']['dataset'][1]['dataset']   = array(
	        0  => array(
	            'seriesname'   => lang('lbl_target').' '.$ytd
	        ),
	        1  => array(
	            'seriesname'   => lang('lbl_target').' '.substr(lang('lbl_'.strtolower(date('F',strtotime($tahun.'-'.$bulan.'-01')))),0,3)
	        )
	    );
	    $data['graph']['dataset'][2]['dataset']   = array(
	        0  => array(
	            'seriesname'   => $ytd
	        ),
	        1  => array(
	            'seriesname'   => substr(lang('lbl_'.strtolower(date('F',strtotime($tahun.'-'.$bulan.'-01')))),0,3)
	        )
	    );
	    $data['table']      = '<table border="1" class="table table-striped table-bordered table-custom">';
	    $data['table']     .= '<thead><tr><th rowspan="2"></th><th class="text-center" colspan="5">'.lang('lbl_'.strtolower(date('F',strtotime($tahun.'-'.$bulan.'-01')))).'</th><th class="text-center" colspan="5">YTD</th></tr>';
	    $data['table']     .= '<tr><th class="text-center">'.lang('lbl_target').'</th><th class="text-center">'.lang('lbl_actual').'</th><th class="text-center">'.($tahun-1).'</th><th class="text-center">'.lang('lbl_achievement').'</th><th class="text-center">'.lang('lbl_growth').'</th><th class="text-center">'.lang('lbl_target').'</th><th class="text-center">'.lang('lbl_actual').'</th><th class="text-center">'.($tahun-1).'</th><th class="text-center">'.lang('lbl_achievement').'</th><th class="text-center">'.lang('lbl_growth').'</th></tr></thead><tbody>';
	    if(!get('d2')) {
	        $nip   = array();
	        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	            $arr_mr    = array(
	                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                'where_array'  => array(
	                    'n_mr !='      => '',
	                    'tanggal <='   => post('tahun').'-'.post('bulan').'-01'
	                ),
	                'sort'     => 'DESC',
	                'sort_by'  => 'tanggal'
	            );
	            if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	            else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	            else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	            else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	            else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	            else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	            foreach($mr as $m) {
	                $nip[] = $m->n_mr;
	            }
	        }
	        $select_ytd_target = array();
	        for($i=1;$i<=$bulan;$i++) {
	            if($tipe == 'val') {
	                $select_ytd_target[] = '`val_'.sprintf('%02d',$i).'`';
	            } else {
	                $select_ytd_target[] = '`qty_'.sprintf('%02d',$i).'`';
	            }
	        }
	        $select_target = $tipe == 'val' ? 'SUM(`val_'.$bulan.'`) AS jml' : 'SUM(`qty_'.$bulan.'`) AS jml';
	        $arr_target    = array(
	            'select'       => $select_target,
	            'where_array'  => array(
	                'tahun'    => post('tahun')
	            )
	        );
	        $arr_target_ytd    = array(
	            'select'       => 'SUM('.implode(' + ',$select_ytd_target).') AS jml',
	            'where_array'  => array(
	                'tahun'    => post('tahun')
	            )
	        );
	        if(count($dt['kode_divisi']) > 0) {
	            $arr_target['where_in']['kode_divisi'] = $dt['kode_divisi'];
	            $arr_target_ytd['where_in']['kode_divisi'] = $dt['kode_divisi'];
	        }
	        if(count($dt['kode_team']) > 0) {
	            $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	            $arr_target_ytd['where_in']['kode_team'] = $dt['kode_team'];
	        }
	        if(count($nip) > 0) {
	            $arr_target['where_in']['nip'] = $nip;
	            $arr_target_ytd['where_in']['nip'] = $nip;
	        }
	        $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	        $target_ytd        = get_data($this->tbl_target_field_force,$arr_target_ytd)->row();

	        $arr   = array(
	            'select'        => $select
	        );
	        if(count($dt['kode_divisi']) > 0) {
	            $arr['where_in']['kode_divisi'] = $dt['kode_divisi'];
	        }
	        if(count($dt['kode_team']) > 0) {
	            $arr['where_in']['kode_team'] = $dt['kode_team'];
	        }
	        if($user['id_group'] == 4) {
	            $arr['where_array']['nip_bud']      = $user['nip'];
	        }elseif($user['id_group'] == 5) {
	            $arr['where_array']['nip_asdir']    = $user['nip'];
	        }elseif($user['id_group'] == 6) {
	            $arr['where_array']['nip_nsm']      = $user['nip'];
	        }elseif($user['id_group'] == 7) {
	            $arr['where_array']['nip_rm']       = $user['nip'];
	        }elseif($user['id_group'] == 8) {
	            $arr['where_array']['nip_am']       = $user['nip'];
	        }elseif($user['id_group'] == 9) {
	            $arr['where_array']['nip']          = $user['nip'];
	        }else{
	            $arr['where_array']['parent_id']    = 0;
	        }
	        
	        $total             = 0;
	        $table             = $this->tbl_transaksi.'_'.$tahun.$bulan;
	        if(table_exists($table)) {
	            $jumlah    = get_data($table,$arr)->row();
	            $total += $jumlah->jml;
	        }
	        $total_ytd         = 0;
	        for($i=1;$i<=$bulan;$i++) {
	            $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $total_ytd += $jumlah->jml;
	            }
	        }
	        if($target->jml) {
	            $ach   = number_format(($total / $target->jml) * 100,2,'.','').'%';
	        } else {
	            $ach   = '-';
	        }
	        if($target_ytd->jml) {
	            $ach_ytd   = number_format(($total_ytd / $target_ytd->jml) * 100,2,'.','').'%';
	        } else {
	            $ach_ytd   = '-';
	        }
	        $last              = 0;
	        $table             = $this->tbl_transaksi.'_'.($tahun-1).$bulan;
	        if(table_exists($table)) {
	            $jumlah    = get_data($table,$arr)->row();
	            $last += $jumlah->jml;
	        }
	        $last_ytd          = 0;
	        for($i=1;$i<=$bulan;$i++) {
	            $table         = $this->tbl_transaksi.'_'.($tahun-1).sprintf('%02d',$i);
	            if(table_exists($table)) {
	                $jumlah    = get_data($table,$arr)->row();
	                $last_ytd += $jumlah->jml;
	            }
	        }
	        if($last) {
	            $grw   = number_format((($total - $last) / $last) * 100,2,'.',',').'%';
	        } else {
	            $grw   = '-';
	        }
	        if($last_ytd) {
	            $grw_ytd   = number_format((($total_ytd - $last_ytd) / $last_ytd) * 100,2,'.',',').'%';
	        } else {
	            $grw_ytd   = '-';
	        }
	        $data['table'] .= '<tr>';
	        $data['table'] .= '<td>'.strtoupper(lang('lbl_national')).'</td>';
	        $data['table'] .= '<td class="text-right">'.number_format($target->jml).'</td>';
	        $data['table'] .= '<td class="text-right">'.number_format($total).'</td>';
	        $data['table'] .= '<td class="text-right">'.number_format($last).'</td>';
	        $data['table'] .= '<td class="text-center">'.$ach.'</td>';
	        $data['table'] .= '<td class="text-center">'.$grw.'</td>';
	        $data['table'] .= '<td class="text-right">'.number_format($target_ytd->jml).'</td>';
	        $data['table'] .= '<td class="text-right">'.number_format($total_ytd).'</td>';
	        $data['table'] .= '<td class="text-right">'.number_format($last_ytd).'</td>';
	        $data['table'] .= '<td class="text-center">'.$ach_ytd.'</td>';
	        $data['table'] .= '<td class="text-center">'.$grw_ytd.'</td>';
	        $data['table'] .= '</tr>';
	        $data['graph']['categories']['category'][]['label'] = strtoupper(lang('lbl_national'));
	        $data['graph']['dataset'][0]['dataset'][0]['data'][0]['value'] = $last_ytd - $last;
	        $data['graph']['dataset'][0]['dataset'][1]['data'][0]['value'] = $last ? $last : 0;
	        $data['graph']['dataset'][1]['dataset'][0]['data'][0]['value'] = $target_ytd->jml - $target->jml;
	        $data['graph']['dataset'][1]['dataset'][1]['data'][0]['value'] = $target->jml ? $target->jml : 0;
	        $data['graph']['dataset'][2]['dataset'][0]['data'][0]['value'] = $total_ytd - $total;
	        $data['graph']['dataset'][2]['dataset'][1]['data'][0]['value'] = $total ? $total : 0;
	        $data['graph']['dataset'][0]['dataset'][0]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
	        $data['graph']['dataset'][0]['dataset'][1]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
	        $data['graph']['dataset'][1]['dataset'][0]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
	        $data['graph']['dataset'][1]['dataset'][1]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
	        $data['graph']['dataset'][2]['dataset'][0]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
	        $data['graph']['dataset'][2]['dataset'][1]['data'][0]['link']  = 'Javascript:chartDetail("1","'.$title.'")';
	    } else {
	        if(!get('d3')) {
	            $arr_divisi    = array(
	                'select'   => '`kode`,`divisi`'
	            );
	            if(count($dt['kode_divisi']) > 0) {
	                $arr_divisi['where_in']['kode']    = $dt['kode_divisi'];
	            }
	            $divisi    = get_data($this->tbl_divisi,$arr_divisi)->result();
	            foreach($divisi as $k => $b) {
	                $nip   = array();
	                if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	                    $arr_mr    = array(
	                        'select'       => 'DISTINCT(n_mr) AS n_mr',
	                        'where_array'  => array(
	                            'n_mr !='      => '',
	                            'tanggal <='   => post('tahun').'-'.post('bulan').'-01'
	                        ),
	                        'sort'     => 'DESC',
	                        'sort_by'  => 'tanggal'
	                    );
	                    if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	                    else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	                    else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	                    else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	                    else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	                    else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	                    $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                    foreach($mr as $m) {
	                        $nip[] = $m->n_mr;
	                    }
	                }
	                $select_ytd_target = array();
	                for($i=1;$i<=$bulan;$i++) {
	                    if($tipe == 'val') {
	                        $select_ytd_target[] = '`val_'.sprintf('%02d',$i).'`';
	                    } else {
	                        $select_ytd_target[] = '`qty_'.sprintf('%02d',$i).'`';
	                    }
	                }
	                $select_target = $tipe == 'val' ? 'SUM(`val_'.$bulan.'`) AS jml' : 'SUM(`qty_'.$bulan.'`) AS jml';
	                $arr_target    = array(
	                    'select'       => $select_target,
	                    'where_array'  => array(
	                        'tahun'    => post('tahun'),
	                        'kode_divisi'  => $b->kode
	                    )
	                );
	                $arr_target_ytd    = array(
	                    'select'       => 'SUM('.implode(' + ' ,$select_ytd_target).') AS jml',
	                    'where_array'  => array(
	                        'tahun'    => post('tahun'),
	                        'kode_divisi'  => $b->kode
	                    )
	                );
	                if(count($dt['kode_team']) > 0) {
	                    $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	                    $arr_target_ytd['where_in']['kode_team'] = $dt['kode_team'];
	                }
	                if(count($nip) > 0) {
	                    $arr_target['where_in']['nip'] = $nip;
	                    $arr_target_ytd['where_in']['nip'] = $nip;
	                }
	                $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                $target_ytd        = get_data($this->tbl_target_field_force,$arr_target_ytd)->row();
	                
	                $arr   = array(
	                    'select'        => $select,
	                    'where_array'   => array(
	                        'kode_divisi'  => $b->kode
	                    )
	                );
	                if(count($dt['kode_team']) > 0) {
	                    $arr['where_in']['kode_team'] = $dt['kode_team'];
	                }
	                if($user['id_group'] == 4) {
	                    $arr['where_array']['nip_bud']      = $user['nip'];
	                }elseif($user['id_group'] == 5) {
	                    $arr['where_array']['nip_asdir']    = $user['nip'];
	                }elseif($user['id_group'] == 6) {
	                    $arr['where_array']['nip_nsm']      = $user['nip'];
	                }elseif($user['id_group'] == 7) {
	                    $arr['where_array']['nip_rm']       = $user['nip'];
	                }elseif($user['id_group'] == 8) {
	                    $arr['where_array']['nip_am']       = $user['nip'];
	                }elseif($user['id_group'] == 9) {
	                    $arr['where_array']['nip']          = $user['nip'];
	                }else{
	                    $arr['where_array']['parent_id']    = 0;
	                }
	                
	                $total             = 0;
	                $table             = $this->tbl_transaksi.'_'.$tahun.$bulan;
	                if(table_exists($table)) {
	                    $jumlah    = get_data($table,$arr)->row();
	                    $total += $jumlah->jml;
	                }
	                $total_ytd         = 0;
	                for($i=1;$i<=12;$i++) {
	                    $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                    if(table_exists($table)) {
	                        $jumlah    = get_data($table,$arr)->row();
	                        $total_ytd += $jumlah->jml;
	                    }
	                }
	                if($target->jml) {
	                    $ach   = number_format(($total / $target->jml) * 100,2,'.','').'%';
	                } else {
	                    $ach   = '-';
	                }
	                if($target_ytd->jml) {
	                    $ach_ytd   = number_format(($total_ytd / $target_ytd->jml) * 100,2,'.','').'%';
	                } else {
	                    $ach_ytd   = '-';
	                }
	                $last              = 0;
	                $table             = $this->tbl_transaksi.'_'.($tahun-1).$bulan;
	                if(table_exists($table)) {
	                    $jumlah    = get_data($table,$arr)->row();
	                    $last += $jumlah->jml;
	                }
	                $last_ytd          = 0;
	                for($i=1;$i<=$bulan;$i++) {
	                    $table         = $this->tbl_transaksi.'_'.($tahun-1).sprintf('%02d',$i);
	                    if(table_exists($table)) {
	                        $jumlah    = get_data($table,$arr)->row();
	                        $last_ytd += $jumlah->jml;
	                    }
	                }
	                if($last) {
	                    $grw   = number_format((($total - $last) / $last) * 100,2,'.',',').'%';
	                } else {
	                    $grw   = '-';
	                }
	                if($last_ytd) {
	                    $grw_ytd   = number_format((($total_ytd - $last_ytd) / $last_ytd) * 100,2,'.',',').'%';
	                } else {
	                    $grw_ytd   = '-';
	                }
	                $data['table'] .= '<tr>';
	                $data['table'] .= '<td>'.strtoupper($b->divisi).'</td>';
	                $data['table'] .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                $data['table'] .= '<td class="text-right">'.number_format($total).'</td>';
	                $data['table'] .= '<td class="text-right">'.number_format($last).'</td>';
	                $data['table'] .= '<td class="text-center">'.$ach.'</td>';
	                $data['table'] .= '<td class="text-center">'.$grw.'</td>';
	                $data['table'] .= '<td class="text-right">'.number_format($target_ytd->jml).'</td>';
	                $data['table'] .= '<td class="text-right">'.number_format($total_ytd).'</td>';
	                $data['table'] .= '<td class="text-right">'.number_format($last_ytd).'</td>';
	                $data['table'] .= '<td class="text-center">'.$ach_ytd.'</td>';
	                $data['table'] .= '<td class="text-center">'.$grw_ytd.'</td>';
	                $data['table'] .= '</tr>';
	                $data['graph']['categories']['category'][]['label'] = strtoupper($b->divisi);
	                $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['value'] = $last_ytd - $last;
	                $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['value'] = $last ? $last : 0;
	                $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['value'] = $target_ytd->jml - $target->jml;
	                $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['value'] = $total_ytd - $total;
	                $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['value'] = $total ? $total : 0;
	                $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	                $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->divisi).'")';
	            }
	        } else {
	            if(!get('d4')) {
	                $arr_team    = array(
	                    'select'       => '`kode`,`team`',
	                    'where_array'  => array(
	                        'kode_divisi'  => get('d3')
	                    )
	                );
	                if(count($dt['kode_team']) > 0) {
	                    $arr_team['where_in']['kode']    = $dt['kode_team'];
	                }
	                $team    = get_data($this->tbl_team,$arr_team)->result();
	                foreach($team as $k => $b) {
	                    $nip   = array();
	                    if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	                        $arr_mr    = array(
	                            'select'       => 'DISTINCT(n_mr) AS n_mr',
	                            'where_array'  => array(
	                                'n_mr !='      => '',
	                                'tanggal <='   => post('tahun').'-'.post('bulan').'-01'
	                            ),
	                            'sort'     => 'DESC',
	                            'sort_by'  => 'tanggal'
	                        );
	                        if($user['id_group'] == 4) $arr_mr['where_array']['n_bud']         = $user['nip'];
	                        else if($user['id_group'] == 5) $arr_mr['where_array']['n_asdir']  = $user['nip'];
	                        else if($user['id_group'] == 6) $arr_mr['where_array']['n_nsm']    = $user['nip'];
	                        else if($user['id_group'] == 7) $arr_mr['where_array']['n_rm']     = $user['nip'];
	                        else if($user['id_group'] == 8) $arr_mr['where_array']['n_am']     = $user['nip'];
	                        else if($user['id_group'] == 9) $arr_mr['where_array']['n_mr']     = $user['nip'];
	                        $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                        foreach($mr as $m) {
	                            $nip[] = $m->n_mr;
	                        }
	                    }
	                    $select_ytd_target = array();
	                    for($i=1;$i<=$bulan;$i++) {
	                        if($tipe == 'val') {
	                            $select_ytd_target[] = '`val_'.sprintf('%02d',$i).'`';
	                        } else {
	                            $select_ytd_target[] = '`qty_'.sprintf('%02d',$i).'`';
	                        }
	                    }
	                    $select_target = $tipe == 'val' ? 'SUM(`val_'.$bulan.'`) AS jml' : 'SUM(`qty_'.$bulan.'`) AS jml';
	                    $arr_target    = array(
	                        'select'       => $select_target,
	                        'where_array'  => array(
	                            'tahun'    => post('tahun'),
	                            'kode_divisi'  => get('d3'),
	                            'kode_team'  => $b->kode
	                        )
	                    );
	                    $arr_target_ytd    = array(
	                        'select'       => 'SUM('.implode(' + ',$select_ytd_target).') AS jml',
	                        'where_array'  => array(
	                            'tahun'    => post('tahun'),
	                            'kode_divisi'  => get('d3'),
	                            'kode_team'  => $b->kode
	                        )
	                    );
	                    if(count($dt['kode_team']) > 0) {
	                        $arr_target['where_in']['kode_team'] = $dt['kode_team'];
	                        $arr_target_ytd['where_in']['kode_team'] = $dt['kode_team'];
	                    }
	                    if(count($nip) > 0) {
	                        $arr_target['where_in']['nip'] = $nip;
	                        $arr_target_ytd['where_in']['nip'] = $nip;
	                    }
	                    $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                    $target_ytd        = get_data($this->tbl_target_field_force,$arr_target_ytd)->row();
	                    
	                    $arr   = array(
	                        'select'        => $select,
	                        'where_array'   => array(
	                            'kode_divisi'  => get('d3'),
	                            'kode_team'  => $b->kode
	                        )
	                    );
	                    if($user['id_group'] == 4) {
	                        $arr['where_array']['nip_bud']      = $user['nip'];
	                    }elseif($user['id_group'] == 5) {
	                        $arr['where_array']['nip_asdir']    = $user['nip'];
	                    }elseif($user['id_group'] == 6) {
	                        $arr['where_array']['nip_nsm']      = $user['nip'];
	                    }elseif($user['id_group'] == 7) {
	                        $arr['where_array']['nip_rm']       = $user['nip'];
	                    }elseif($user['id_group'] == 8) {
	                        $arr['where_array']['nip_am']       = $user['nip'];
	                    }elseif($user['id_group'] == 9) {
	                        $arr['where_array']['nip']          = $user['nip'];
	                    }else{
	                        $arr['where_array']['parent_id']    = 0;
	                    }
	                     
	                    $total             = 0;
	                    $table         = $this->tbl_transaksi.'_'.$tahun.$bulan;
	                    if(table_exists($table)) {
	                        $jumlah    = get_data($table,$arr)->row();
	                        $total += $jumlah->jml;
	                    }
	                    $total_ytd         = 0;
	                    for($i=1;$i<=$bulan;$i++) {
	                        $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                        if(table_exists($table)) {
	                            $jumlah    = get_data($table,$arr)->row();
	                            $total_ytd += $jumlah->jml;
	                        }
	                    }
	                    if($target->jml) {
	                        $ach   = number_format(($total / $target->jml) * 100,2,'.','').'%';
	                    } else {
	                        $ach   = '-';
	                    }
	                    if($target_ytd->jml) {
	                        $ach_ytd   = number_format(($total_ytd / $target_ytd->jml) * 100,2,'.','').'%';
	                    } else {
	                        $ach_ytd   = '-';
	                    }
	                    $last              = 0;
	                    $table             = $this->tbl_transaksi.'_'.($tahun-1).$bulan;
	                    if(table_exists($table)) {
	                        $jumlah    = get_data($table,$arr)->row();
	                        $last += $jumlah->jml;
	                    }
	                    $last_ytd          = 0;
	                    for($i=1;$i<=$bulan;$i++) {
	                        $table         = $this->tbl_transaksi.'_'.($tahun-1).sprintf('%02d',$i);
	                        if(table_exists($table)) {
	                            $jumlah    = get_data($table,$arr)->row();
	                            $last_ytd += $jumlah->jml;
	                        }
	                    }
	                    if($last) {
	                        $grw   = number_format((($total - $last) / $last) * 100,2,'.',',').'%';
	                    } else {
	                        $grw   = '-';
	                    }
	                    if($last_ytd) {
	                        $grw_ytd   = number_format((($total_ytd - $last_ytd) / $last_ytd) * 100,2,'.',',').'%';
	                    } else {
	                        $grw_ytd   = '-';
	                    }
	                    $data['table'] .= '<tr>';
	                    $data['table'] .= '<td>'.strtoupper($b->team).'</td>';
	                    $data['table'] .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                    $data['table'] .= '<td class="text-right">'.number_format($total).'</td>';
	                    $data['table'] .= '<td class="text-right">'.number_format($last).'</td>';
	                    $data['table'] .= '<td class="text-center">'.$ach.'</td>';
	                    $data['table'] .= '<td class="text-center">'.$grw.'</td>';
	                    $data['table'] .= '<td class="text-right">'.number_format($target_ytd->jml).'</td>';
	                    $data['table'] .= '<td class="text-right">'.number_format($total_ytd).'</td>';
	                    $data['table'] .= '<td class="text-right">'.number_format($last_ytd).'</td>';
	                    $data['table'] .= '<td class="text-center">'.$ach_ytd.'</td>';
	                    $data['table'] .= '<td class="text-center">'.$grw_ytd.'</td>';
	                    $data['table'] .= '</tr>';
	                    $data['graph']['categories']['category'][]['label'] = strtoupper($b->team);
	                    $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['value'] = $last_ytd - $last;
	                    $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['value'] = $last ? $last : 0;
	                    $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['value'] = $target_ytd->jml - $target->jml;
	                    $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                    $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['value'] = $total_ytd - $total;
	                    $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['value'] = $total ? $total : 0;
	                    $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                    $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$b->kode.'","'.strtoupper($b->team).'")';
	                }
	            } else {
	                if(!get('d5')) {
	                    $h_org     = get_data($this->tbl_history_organogram,array(
	                        'where_array'  => array(
	                            'tanggal <=' => post('tahun').'-12-01',
	                            'kode_divisi'  => get('d3'),
	                            'kode_team'    => get('d4'),
	                        ),
	                        'sort_by'      => 'tanggal',
	                        'sort'         => 'DESC'
	                    ))->row();
	                    if(isset($h_org->id)) {
	                        if($user['id_group'] >= 4 && $user['id_group'] <= 9) {
	                            $arr_org   = array(
	                                'kode_divisi'              => get('d3'),
	                                'kode_team'                => get('d4'),
	                                'id_history_organogram'    => $h_org->id,
	                                'nip'                      => $user['nip']
	                            );
	                            $h_org_peg = get_data($this->tbl_history_organogram_pegawai,array('where_array'=>$arr_org))->row();
	                            $id_par_org    = $h_org_peg->id_organogram;
	                            $child_org = get_data($this->tbl_history_organogram_list,array(
	                                'select'       => 'id_organogram',
	                                'where_array'  => array(
	                                    'kode_divisi'              => get('d3'),
	                                    'kode_team'                => get('d4'),
	                                    'id_history_organogram'    => $h_org->id,
	                                    'id_organogram'            => $id_par_org
	                                )
	                            ))->result();
	                        } else {
	                            $id_par_org    = 0;
	                            $child_org = get_data($this->tbl_history_organogram_list,array(
	                                'select'       => 'id_organogram',
	                                'where_array'  => array(
	                                    'kode_divisi'              => get('d3'),
	                                    'kode_team'                => get('d4'),
	                                    'id_history_organogram'    => $h_org->id,
	                                    'parent_id_organogram'     => $id_par_org
	                                )
	                            ))->result();
	                        }
	                        $id_org    = array();
	                        foreach ($child_org as $co) {
	                            $id_org[]  = $co->id_organogram;
	                        }
	                        if(count($id_org) > 0) {
	                            $arr_emp   = array(
	                                'select'       => 'id_history_organogram AS a,id_organogram AS b,nip AS c,nama AS d,id_group AS e',
	                                'where_array'  => array(
	                                    'kode_divisi'              => get('d3'),
	                                    'kode_team'                => get('d4'),
	                                    'id_history_organogram'    => $h_org->id
	                                ),
	                                'where_in'     => array(
	                                    'id_organogram'            => $id_org
	                                )
	                            );
	                            if($user['id_group'] == 9) $arr_emp['where_array']['nip']  = $user['nip'];
	                            $employee  = get_data($this->tbl_history_organogram_pegawai,$arr_emp)->result();
	                            foreach($employee as $k => $e) {
	                                $org   = get_data($this->tbl_history_organogram_list,array('select'=>'level','where_array'=>array('id_history_organogram'=>$e->a,'id_organogram'=>$e->b)))->row();
	                                $nip   = array();
	                                $arr_mr    = array(
	                                    'select'       => 'DISTINCT(n_mr) AS n_mr',
	                                    'where_array'  => array(
	                                        'n_mr !='      => '',
	                                        'tanggal <='   => post('tahun').'-12-01'
	                                    ),
	                                    'sort'     => 'DESC',
	                                    'sort_by'  => 'tanggal'
	                                );
	                                if($org->level == 4) $arr_mr['where_array']['n_bud']         = $e->c;
	                                else if($org->level == 5) $arr_mr['where_array']['n_asdir']  = $e->c;
	                                else if($org->level == 6) $arr_mr['where_array']['n_nsm']    = $e->c;
	                                else if($org->level == 7) $arr_mr['where_array']['n_rm']     = $e->c;
	                                else if($org->level == 8) $arr_mr['where_array']['n_am']     = $e->c;
	                                else if($org->level == 9) $arr_mr['where_array']['n_mr']     = $e->c;
	                                $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                                foreach($mr as $m) {
	                                    $nip[] = $m->n_mr;
	                                }
	                                $select_ytd_target = array();
	                                for($i=1;$i<=$bulan;$i++) {
	                                    if($tipe == 'val') {
	                                        $select_ytd_target[] = '`val_'.sprintf('%02d',$i).'`';
	                                    } else {
	                                        $select_ytd_target[] = '`qty_'.sprintf('%02d',$i).'`';
	                                    }
	                                }
	                                $select_target = $tipe == 'val' ? 'SUM(`val_'.$bulan.'`) AS jml' : 'SUM(`qty_'.$bulan.'`) AS jml';
	                                $arr_target    = array(
	                                    'select'       => $select_target,
	                                    'where_array'  => array(
	                                        'tahun'    => post('tahun'),
	                                        'kode_divisi'  => get('d3'),
	                                        'kode_team'    => get('d4')
	                                    )
	                                );
	                                $arr_target_ytd    = array(
	                                    'select'       => 'SUM('.implode(' + ', $select_ytd_target).') AS jml',
	                                    'where_array'  => array(
	                                        'tahun'    => post('tahun'),
	                                        'kode_divisi'  => get('d3'),
	                                        'kode_team'    => get('d4')
	                                    )
	                                );
	                                if(count($nip) > 0) {
	                                    $arr_target['where_in']['nip'] = $nip;
	                                    $arr_target_ytd['where_in']['nip'] = $nip;
	                                } else {
	                                    $arr_target['where_array']['nip'] = $e->c;
	                                    $arr_target_ytd['where_array']['nip'] = $e->c;
	                                }
	                                $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                                $target_ytd        = get_data($this->tbl_target_field_force,$arr_target_ytd)->row();
	                                
	                                $arr   = array(
	                                    'select'        => $select,
	                                    'where_array'   => array(
	                                        'kode_divisi'  => get('d3'),
	                                        'kode_team'  => get('d4')
	                                    )
	                                );
	                                if($org->level == 4) $arr['where_array']['nip_bud']          = $e->c;
	                                else if($org->level == 5) $arr['where_array']['nip_asdir']   = $e->c;
	                                else if($org->level == 6) $arr['where_array']['nip_nsm']     = $e->c;
	                                else if($org->level == 7) $arr['where_array']['nip_rm']      = $e->c;
	                                else if($org->level == 8) $arr['where_array']['nip_am']      = $e->c;
	                                else if($org->level == 9) $arr['where_array']['nip']         = $e->c;
	                                 
	                                $total             = 0;
	                                $table         = $this->tbl_transaksi.'_'.$tahun.$bulan;
	                                if(table_exists($table)) {
	                                    $jumlah    = get_data($table,$arr)->row();
	                                    $total += $jumlah->jml;
	                                }
	                                $total_ytd         = 0;
	                                for($i=1;$i<=12;$i++) {
	                                    $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                                    if(table_exists($table)) {
	                                        $jumlah    = get_data($table,$arr)->row();
	                                        $total_ytd += $jumlah->jml;
	                                    }
	                                }
	                                if($target->jml) {
	                                    $ach   = number_format(($total / $target->jml) * 100,2,'.','').'%';
	                                } else {
	                                    $ach   = '-';
	                                }
	                                if($target_ytd->jml) {
	                                    $ach_ytd   = number_format(($total_ytd / $target_ytd->jml) * 100,2,'.','').'%';
	                                } else {
	                                    $ach_ytd   = '-';
	                                }
	                                $last              = 0;
	                                $table             = $this->tbl_transaksi.'_'.($tahun-1).$bulan;
	                                if(table_exists($table)) {
	                                    $jumlah    = get_data($table,$arr)->row();
	                                    $last += $jumlah->jml;
	                                }
	                                $last_ytd          = 0;
	                                for($i=1;$i<=$bulan;$i++) {
	                                    $table         = $this->tbl_transaksi.'_'.($tahun-1).sprintf('%02d',$i);
	                                    if(table_exists($table)) {
	                                        $jumlah    = get_data($table,$arr)->row();
	                                        $last_ytd += $jumlah->jml;
	                                    }
	                                }
	                                if($last) {
	                                    $grw   = number_format((($total - $last) / $last) * 100,2,'.',',').'%';
	                                } else {
	                                    $grw   = '-';
	                                }
	                                if($last_ytd) {
	                                    $grw_ytd   = number_format((($total_ytd - $last_ytd) / $last_ytd) * 100,2,'.',',').'%';
	                                } else {
	                                    $grw_ytd   = '-';
	                                }
	                                $data['table'] .= '<tr>';
	                                $data['table'] .= '<td>'.strtoupper($e->d).'</td>';
	                                $data['table'] .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                                $data['table'] .= '<td class="text-right">'.number_format($total).'</td>';
	                                $data['table'] .= '<td class="text-right">'.number_format($last).'</td>';
	                                $data['table'] .= '<td class="text-center">'.$ach.'</td>';
	                                $data['table'] .= '<td class="text-center">'.$grw.'</td>';
	                                $data['table'] .= '<td class="text-right">'.number_format($target_ytd->jml).'</td>';
	                                $data['table'] .= '<td class="text-right">'.number_format($total_ytd).'</td>';
	                                $data['table'] .= '<td class="text-right">'.number_format($last_ytd).'</td>';
	                                $data['table'] .= '<td class="text-center">'.$ach_ytd.'</td>';
	                                $data['table'] .= '<td class="text-center">'.$grw_ytd.'</td>';
	                                $data['table'] .= '</tr>';
	                                $data['graph']['categories']['category'][]['label'] = strtoupper($e->d);
	                                $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['value'] = $last_ytd - $last;
	                                $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['value'] = $last ? $last : 0;
	                                $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['value'] = $target_ytd->jml - $target->jml;
	                                $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                                $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['value'] = $total_ytd - $total;
	                                $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['value'] = $total ? $total : 0;
	                                if($user['id_group'] != 9) {
    	                                $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                                $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                                $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                                $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                                $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                                $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
	                                }
	                            }
	                        }
	                    }
	                } else {
	                    $attr      = explode('--', get('d5'));
	                    $child_org = get_data($this->tbl_history_organogram_list,array(
	                        'select'       => 'id_organogram',
	                        'where_array'  => array(
	                            'kode_divisi'              => get('d3'),
	                            'kode_team'                => get('d4'),
	                            'id_history_organogram'    => $attr[0],
	                            'parent_id_organogram'     => $attr[1]
	                        )
	                    ))->result();
	                    $id_org    = array();
	                    foreach ($child_org as $co) {
	                        $id_org[]  = $co->id_organogram;
	                    }
	                    if(count($id_org) > 0) {
	                        $employee  = get_data($this->tbl_history_organogram_pegawai,array(
	                            'select'       => 'id_history_organogram AS a,id_organogram AS b,nip AS c,nama AS d,id_group AS e',
	                            'where_array'  => array(
	                                'kode_divisi'              => get('d3'),
	                                'kode_team'                => get('d4'),
	                                'id_history_organogram'    => $attr[0]
	                            ),
	                            'where_in'     => array(
	                                'id_organogram'            => $id_org
	                            )
	                        ))->result();
	                        foreach($employee as $k => $e) {
	                            $org   = get_data($this->tbl_history_organogram_list,array('select'=>'level','where_array'=>array('id_history_organogram'=>$e->a,'id_organogram'=>$e->b)))->row();	                             
	                            $nip   = array();
	                            $arr_mr    = array(
	                                'select'       => 'DISTINCT(n_mr) AS n_mr',
	                                'where_array'  => array(
	                                    'n_mr !='      => '',
	                                    'tanggal <='   => post('tahun').'-12-01'
	                                ),
	                                'sort'     => 'DESC',
	                                'sort_by'  => 'tanggal'
	                            );
	                            if($org->level == 4) $arr_mr['where_array']['n_bud']         = $e->c;
	                            else if($org->level == 5) $arr_mr['where_array']['n_asdir']  = $e->c;
	                            else if($org->level == 6) $arr_mr['where_array']['n_nsm']    = $e->c;
	                            else if($org->level == 7) $arr_mr['where_array']['n_rm']     = $e->c;
	                            else if($org->level == 8) $arr_mr['where_array']['n_am']     = $e->c;
	                            else if($org->level == 9) $arr_mr['where_array']['n_mr']     = $e->c;
	                            $mr    = get_data($this->tbl_history_organogram_detail,$arr_mr)->result();
	                            foreach($mr as $m) {
	                                $nip[] = $m->n_mr;
	                            }
	                            $select_ytd_target = array();
	                            for($i=1;$i<=$bulan;$i++) {
	                                if($tipe == 'val') {
	                                    $select_ytd_target[] = '`val_'.sprintf('%02d',$i).'`';
	                                } else {
	                                    $select_ytd_target[] = '`qty_'.sprintf('%02d',$i).'`';
	                                }
	                            }
	                            $select_target = $tipe == 'val' ? 'SUM(`val_'.$bulan.'`) AS jml' : 'SUM(`qty_'.$bulan.'`) AS jml';
	                            $arr_target    = array(
	                                'select'       => $select_target,
	                                'where_array'  => array(
	                                    'tahun'    => post('tahun'),
	                                    'kode_divisi'  => get('d3'),
	                                    'kode_team'    => get('d4')
	                                )
	                            );
	                            $arr_target_ytd    = array(
	                                'select'       => 'SUM('.implode(' + ',$select_ytd_target).') AS jml',
	                                'where_array'  => array(
	                                    'tahun'    => post('tahun'),
	                                    'kode_divisi'  => get('d3'),
	                                    'kode_team'    => get('d4')
	                                )
	                            );
	                            if(count($nip) > 0) {
	                                $arr_target['where_in']['nip'] = $nip;
	                                $arr_target_ytd['where_in']['nip'] = $nip;
	                            } else {
	                                $arr_target['where_array']['nip'] = $e->c;
	                                $arr_target_ytd['where_array']['nip'] = $e->c;
	                            }
	                            $target            = get_data($this->tbl_target_field_force,$arr_target)->row();
	                            $target_ytd        = get_data($this->tbl_target_field_force,$arr_target_ytd)->row();
	                            
	                            $arr   = array(
	                                'select'        => $select,
	                                'where_array'   => array(
	                                    'kode_divisi'  => get('d3'),
	                                    'kode_team'  => get('d4')
	                                )
	                            );
	                            if($org->level == 4) $arr['where_array']['nip_bud']          = $e->c;
	                            else if($org->level == 5) $arr['where_array']['nip_asdir']   = $e->c;
	                            else if($org->level == 6) $arr['where_array']['nip_nsm']     = $e->c;
	                            else if($org->level == 7) $arr['where_array']['nip_rm']      = $e->c;
	                            else if($org->level == 8) $arr['where_array']['nip_am']      = $e->c;
	                            else if($org->level == 9) $arr['where_array']['nip']         = $e->c;
	                             
	                            $total             = 0;
	                            $table         = $this->tbl_transaksi.'_'.$tahun.$bulan;
	                            if(table_exists($table)) {
	                                $jumlah    = get_data($table,$arr)->row();
	                                $total += $jumlah->jml;
	                            }
	                             
	                            $total_ytd         = 0;
	                            for($i=1;$i<=12;$i++) {
	                                $table         = $this->tbl_transaksi.'_'.$tahun.sprintf('%02d',$i);
	                                if(table_exists($table)) {
	                                    $jumlah    = get_data($table,$arr)->row();
	                                    $total_ytd += $jumlah->jml;
	                                }
	                            }
	                            if($target->jml) {
	                                $ach   = number_format(($total / $target->jml) * 100,2,'.','').'%';
	                            } else {
	                                $ach   = '-';
	                            }
	                            if($target_ytd->jml) {
	                                $ach_ytd   = number_format(($total_ytd / $target_ytd->jml) * 100,2,'.','').'%';
	                            } else {
	                                $ach_ytd   = '-';
	                            }
	                            $last              = 0;
	                            $table             = $this->tbl_transaksi.'_'.($tahun-1).$bulan;
	                            if(table_exists($table)) {
	                                $jumlah    = get_data($table,$arr)->row();
	                                $last += $jumlah->jml;
	                            }
	                            $last_ytd          = 0;
	                            for($i=1;$i<=$bulan;$i++) {
	                                $table         = $this->tbl_transaksi.'_'.($tahun-1).sprintf('%02d',$i);
	                                if(table_exists($table)) {
	                                    $jumlah    = get_data($table,$arr)->row();
	                                    $last_ytd += $jumlah->jml;
	                                }
	                            }
	                            if($last) {
	                                $grw   = number_format((($total - $last) / $last) * 100,2,'.',',').'%';
	                            } else {
	                                $grw   = '-';
	                            }
	                            if($last_ytd) {
	                                $grw_ytd   = number_format((($total_ytd - $last_ytd) / $last_ytd) * 100,2,'.',',').'%';
	                            } else {
	                                $grw_ytd   = '-';
	                            }
	                            $data['table'] .= '<tr>';
	                            $data['table'] .= '<td>'.strtoupper($e->d).'</td>';
	                            $data['table'] .= '<td class="text-right">'.number_format($target->jml).'</td>';
	                            $data['table'] .= '<td class="text-right">'.number_format($total).'</td>';
	                            $data['table'] .= '<td class="text-right">'.number_format($last).'</td>';
	                            $data['table'] .= '<td class="text-center">'.$ach.'</td>';
	                            $data['table'] .= '<td class="text-center">'.$grw.'</td>';
	                            $data['table'] .= '<td class="text-right">'.number_format($target_ytd->jml).'</td>';
	                            $data['table'] .= '<td class="text-right">'.number_format($total_ytd).'</td>';
	                            $data['table'] .= '<td class="text-right">'.number_format($last_ytd).'</td>';
	                            $data['table'] .= '<td class="text-center">'.$ach_ytd.'</td>';
	                            $data['table'] .= '<td class="text-center">'.$grw_ytd.'</td>';
	                            $data['table'] .= '</tr>';
	                            $data['graph']['categories']['category'][]['label'] = strtoupper($e->d);
	                            $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['value'] = $last_ytd - $last;
	                            $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['value'] = $last ? $last : 0;
	                            $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['value'] = $target_ytd->jml - $target->jml;
	                            $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['value'] = $target->jml ? $target->jml : 0;
	                            $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['value'] = $total_ytd - $total;
	                            $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['value'] = $total ? $total : 0;
	                            if($e->e < 9) {
    	                            $data['graph']['dataset'][0]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                            $data['graph']['dataset'][0]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                            $data['graph']['dataset'][1]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                            $data['graph']['dataset'][1]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                            $data['graph']['dataset'][2]['dataset'][0]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
    	                            $data['graph']['dataset'][2]['dataset'][1]['data'][$k]['link']  = 'Javascript:chartDetail("'.$e->a.'--'.$e->b.'--'.$e->c.'--'.$e->e.'--'.strtoupper($e->d).'","'.strtoupper($e->d).'")';
	                            }
	                        }
	                    }
	                }
	            }
	        }
	    }
	    $data['table']     .= '</tbody></table>';
	    $this->returnJson($data);
	}
	
}