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
	    
	    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun','where_array'=>array('description'=>"Summary Budget"),'sort_by'  => 'tahun','sort'=>'DESC'))->result();
	    
	    $data['subaccount']= get_data($this->tbl_subaccount,array('where_array'=>array('status'=>1,'parent_id'=>0)))->result();
	    if($data['user_id_group'] < 2){
	        $data['bisunit']            = get_data($this->tbl_bisunit,array('where_array'=>array('status'=>1)))->result();
	    }else{
	        $data['bisunit']            = get_data($this->tbl_bisunit,array('where_array'=>array('kode'=>$data['user_kode_divisi'],'status'=>1)))->result();
	    }
	    
	    view(':dashboard/content',$data,$data['access']['view']);
	}
	
	function get_chart($tahun="",$divisi="") {


	    $tahun_budget = $tahun;
	    $current_year = $tahun - 1;
	    
	    $username       = array();
	    $user_id   = $this->session->userdata('id');
	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row_array();
	    
	    $yname     = 'Total budget' ;
	    
	    $data['graph']['chart'] = array(
	        "caption"                   => 'Budget By Departement',
	        "subcaption"                => '',
	        "yaxisname"                 => $yname,
	        "paletteColors"             => "#E8F5FF,#FCD9D9,#E8F5FF,#FAE8FF,#E8FFE8,#E8FFF9",
	        "exportenabled"             => "1",
	        "exportatclient"            => "1",
	        "animation"                 => "1",
	        "showborder"                => "1",
	        "legendborderalpha"         => "0",
	        "showalternatehgridcolor"   => "1",
	        "showvalues"                => "1",
	        "showsum"                   => "1",
	        "bgcolor"                   => "#FFFFFF",
	        "borderalpha"               => "20",
	        "showcanvasborder"          => "0",
	        "useplotgradientcolor"      => "0",
	        "plotborderalpha"           => "10",
	        "legendborderalpha"         => "0",
	        "legendshadow"              => "0",
	        "showXAxisLine"             => "1",
	        "valuefontcolor"            => "#4682B4",
	        "xAxisLineColor"            => "#999999",
	        "divlineColor"              => "#999999",
	        "divLineIsDashed"           => "1",
	        "showalternatehgridcolor"   => "0",
	        "subcaptionFontBold"        => "0",
	        "subcaptionFontSize"        => "14"
	    );
	    
	    $data['graph']['dataset']   = array(
	        0  => array(
	            'seriesname'   => 'Budget ' . $tahun_budget,
	            'alpha'        => '90'
	        ),
	        1  => array(
	            'seriesname'   => 'Budget ' . $current_year,
	            'alpha'        => '90'
	        ),	        
	    );
	    
	    

	    $arr_sql    = array(
	        'select'       => 'a.cost_center,b.keterangan,sum(a.total_budget) as total',
	        
	        'join' => $this->tbl_divisi.' b',
	        'join_on' => 'a.cost_center = b.noaccount',
	        'where_array'  => array(
	            'a.bisunit !='   => '',
	        ),
	        'group_by'		=> 'a.cost_center',
	        
	    );
	    
	    
	    
	    if($divisi){
	        $arr_sql['where_array']['a.bisunit']  = $divisi;
	    }
	    
	    

	    $project	= get_data($this->tbl_lstbudget .'_' .$tahun_budget.' a',$arr_sql)->result();
	    
	    $j=1;
	    foreach($project as $r) {

	        $arr_sql1    = array(
	            'select'       => 'a.cost_center,b.keterangan,sum(a.total_budget) as total',
	            
	            'join' => $this->tbl_divisi.' b',
	            'join_on' => 'a.cost_center = b.noaccount',
	            'where_array'  => array(
	                'a.cost_center ='   => $r->cost_center,
	            ),
	            'group_by'		=> 'a.cost_center',
	            
	        );

	        $tahun_budget = $current_year;
	        
	        $total = 0;
	        $project2	= get_data($this->tbl_lstbudget .'_' .$tahun_budget.' a',$arr_sql1)->row();
	        if(isset($project2->total)){
	           $total = $project2->total;
	        }
	     //   debug($total);die;
	        
	        $data['graph']['categories']['category'][]['label'] = $r->keterangan;
	        $data['graph']['dataset'][0]['data'][]['value'] = $r->total ;
	        $data['graph']['dataset'][1]['data'][]['value'] =  $total ;
	        //   $data['graph']['dataset'][2]['data'][$j]['value'] = $r[$j] ? $r[$j] : 0;
	        $j++;
	    }
	//    $data['table']      = '<table border="1" class="table table-striped table-bordered table-custom">';
	//    $data['table']     .= '<thead><tr><th rowspan="2"></th><th class="text-center" colspan="5"></th><th class="text-center" colspan="5">YTD</th></tr>';
	//    $data['table']     .= '<tr><th class="text-center">'.lang('lbl_target').'</th><th class="text-center"></th><th class="text-center"></th><th class="text-center">'.lang('lbl_achievement').'</th><th class="text-center">'.lang('lbl_growth').'</th><th class="text-center">'.lang('lbl_target').'</th><th class="text-center">'.lang('lbl_actual').'</th><th class="text-center"></th><th class="text-center">'.lang('lbl_achievement').'</th><th class="text-center">'.lang('lbl_growth').'</th></tr></thead><tbody>';

	    /*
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
	   */     
	    $this->returnJson($data);
	}	
}