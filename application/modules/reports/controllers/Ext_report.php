<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Ext_report extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $dt        = $this->session->userdata('dt');
	    $data['tahun_budget'] = $dt['tahun_budget'];

	    $data['js']                = 'templates/js/applications/reports/ext_report.js';
	    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun','where_array'=>array('description'=>"Summary Budget"),'sort_by'  => 'tahun','sort'=>'DESC'))->result();
	    
    
	    $data['subaccount']          = get_data($this->tbl_subaccount,array('where_array'=>array('status'=>1,'parent_id'=>0)))->result();
	    
	    
	    view(':reports/ext_report/content',$data,$data['access']['view']);
	}
	
	function get_content($tahun="",$subaccount="") {
	    $tabel = $this->tbl_account;
	    
	    $tahun = post('tahun');
	    $tabel_budget = $this->tbl_budget_byprod.'_'.$tahun;
	    $arr   = array(
	        'select'           => 'postcode, postdesc, urutan',
	        'where_array'      => array(
	            'status '     => 1,
	            'postcode' => 'SL'
	        ),
	        'sort_by' => 'urutan'
	    );
	    
	    $post_account  = get_data($this->tbl_m_postaccount.' a',$arr)->result();
	    
	    foreach($post_account as $t) {

	        echo '<tr>';
	        echo '<td class="bg-grey-2"><b>'.strtoupper('NET'.' '.$t->postdesc).'</b></td>';
	        echo '<td class="bg-grey-2"></b></td>';
	        echo '</tr>';
	        
	    }
	    
	    $arr   = array(
	        'select'           => 'postcode, postdesc, urutan',
	        'where_array'      => array(
	            'status '     => 1,
	            'postcode' => 'CO',
	        ),
	        'sort_by' => 'urutan',
	        
	    );
	    
	    $post_account  = get_data($this->tbl_m_postaccount.' a',$arr)->result();
	    
	    foreach($post_account as $t) {

	        echo '<tr>';
	        echo '<td class="bg-grey-2"><b>'.strtoupper($t->postdesc).'</b></td>';
	        echo '<td class="bg-grey-2"></b></td>';
	        echo '</tr>';
	    }
	    
	    
	    echo '<tr>';
	    echo '<td class="bg-grey-2"><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspGROSS PROFIT </b></td>';
	    echo '<td class="bg-grey-2"></b></td>';
	    echo '</tr>';
	    echo '<tr><td colspan=2>&nbsp;</td></tr>';
	    $arr   = array(
	        'select'           => 'postcode, postdesc, urutan',
	        'where_array'      => array(
	            'status '     => 1,
	            
	        ),
	        'where_not_in' => array('postcode' => ['SL','CO']),
	        
		        'sort_by' => 'urutan'
	    );
	    
	    
	    $post_account  = get_data($this->tbl_m_postaccount.' a',$arr)->result();
	    

	    $total1 = 0;	 
	    foreach($post_account as $t) {
	        $account  = get_data($this->tbl_account,array('where_array'=>array('postcode'=>$t->postcode,'status'=>1),'sort_by'=>'acctmfg1'))->result();
    
	        foreach($account as $g) {
	            echo '<tr>';
	            echo '<td class="">'.strtoupper($g->acctname).'';


	            
	            $select_acc = 'id,gl_account  AS account, sum(total_budget ) as total_budget';
	            $arr_acc    = array(
	                'select'       => $select_acc,
	                'where_array'  => array(
	                    'gl_account'  => $g->acctmfg1,
	                    'kode_proses !='  => 'A03'
	                ),
	                'group_by'     => 'gl_account',
	                'sort_by'      => 'gl_account'
	            );
	            
	            if($subaccount) {
	                $arr_acc['where_array']['sub_account']  = $subaccount ;
	            }
	            
	            $check               = get_data($tabel_budget,$arr_acc)->row();
	            $total_budget = 0;
	            if(isset($check->total_budget) && !empty($check->total_budget)) {
	                $total_budget = $check->total_budget;

	            }
	            
	            echo '<td class="text-right">'.number_format($total_budget).'';

	            echo '</td>';
	            echo '</tr>';

	            $total1 =+$check->total_budget;

	        }

	  
	        $arr   = array(
	            'select'       => 'sum(a.total_budget) as total_budget',
	            'where_array'  => array(
	                'b.postcode'       =>$t->postcode,
	                'kode_proses !='  => 'A03'
	            ),
	            'join'         => $this->tbl_account.' b',
	            'join_on'      => 'a.gl_account = b.acctmfg1',
	            'join type'    => 'LEFT ',
	            
	        ); 
	            
	        if($subaccount) {
	            $arr['where_array']['a.sub_account']  = $subaccount ;
	        }
	        
	        
	        $rs1               = get_data($tabel_budget.' a',$arr)->row(); 
	        
	        echo '<tr>';
	        echo '<td class="bg-grey-2"><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp'.strtoupper(lang('lbl_total').' '.$t->postdesc).'</b></td>';
	        echo '<td class="bg-grey-2 text-right">'.number_format($rs1->total_budget).'</b></td>';
	        echo '</tr>';
	    }
	    

	    $select_acc = 'sum(total_budget ) as total_budget';
	    $arr_acc1    = array(
	        'select'       => $select_acc,
	        'where_array'  => array(
            'kode_proses '  => 'A03'
	        ),

	    );
	    
	    if($subaccount) {
	        $arr_acc1['where_array']['sub_account']  = $subaccount ;
	    }
	    
	    $check               = get_data($tabel_budget,$arr_acc1)->row();
	    $total_budget_ge = 0;
	    if(isset($check->total_budget) && !empty($check->total_budget)) {
	        $total_budget_ge = $check->total_budget;
	    }
	    
	    //all total budget
	    $select_acc = 'sum(total_budget ) as total_budget1';
	    $arr_acc    = array(
	        'select'       => $select_acc,
	        
	    );
	    
	    if($subaccount) {
	        $arr_acc['where_array']['sub_account']  = $subaccount ;
	    }
	    
//	    debug($arr_acc);die;
	    $check2               = get_data($tabel_budget,$arr_acc)->row();
	    $total_all_budget = 0;
	    if(isset($check2->total_budget1) && !empty($check2->total_budget1)) {
	        $total_all_budget = $check2->total_budget1;
	    }
	    
	    
	    echo '<tr>';
	    echo '<td class="bg-grey-2"><b>TOTAL OTHER SELLING EXPENSES </b></td>';
	    echo '<td class="bg-grey-2"></b></td>';
	    echo '</tr>';
	    
	    echo '<tr>';
	    echo '<td class="bg-grey-2"><b>TOTAL SELLING AND PROMO EXPENSES </b></td>';
	    echo '<td class="bg-grey-2"></b></td>';
	    echo '</tr>';
	    
	    echo '<tr>';
	    echo '<td class="bg-grey-2"><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspNET MARKETING CONTR </b></td>';
	    echo '<td class="bg-grey-2"></b></td>';
	    echo '</tr>';
	    
	    echo '<tr>';
	    echo '<td class="bg-grey-2"><b>TOTAL GENERAL & ADMIN EXPENSES </b></td>';
	    echo '<td class="bg-grey-2 text-right">'.number_format($total_budget_ge).'';
	    echo '</tr>';
	    
	    echo '<tr>';
	    echo '<td class="bg-grey-2"><b>TOTAL ALL BUDGET </b></td>';
	    echo '<td class="bg-grey-2 text-right"><b>'.number_format($total_all_budget).'</b>';
	    echo '</tr>';
	    
	}
	
	function get_subaccount() {
	    
	    $subaccount    = get_data($this->tbl_subaccount,array('where_array'=>array('bisunit'=>post('kode'),'parent_id'=>0,'status'=>1)))->result();
	    
	    echo '<option value="0">'. lang('lbl_all').'</option>';
	    
	    foreach($subaccount as $b) {
	        echo '<option value="'.$b->subaccount_code.'">'.$b->subaccount_code.' : '.$b->subaccount_desc.'</option>';
	    }
	}
	
		
}