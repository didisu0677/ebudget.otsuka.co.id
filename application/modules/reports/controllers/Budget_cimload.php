<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Budget_cimload extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
    
	    $data['css']               = array(
	        'templates/css/jquery.autocomplete.css',
	        'templates/css/select2.min.css'
	    );
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/reports/budget_cimload.js'
	    );
	    
	    
	//    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun','where_array'=>array('description'=>"Summary Budget"),'sort_by'  => 'tahun','sort'=>'DESC'))->result();
	    
	//    $data['subaccount']= get_data($this->tbl_subaccount,array('where_array'=>array('status'=>1,'parent_id'=>0)))->result();
	    $data['cost_center']            = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();   
	    view(':reports/budget_cimload/content',$data,$data['access']['view']);
	}
	

	
	function Budget_cimload2() {
	    $cc = post('cost_center');
	    $tahun = post('tahun');
	    
	    $table  = 'tbl_budget_byprod_cimload_' . $tahun;
	    

	//    $gl     = get_data($table,[
	//        'select'        => 'distinct(gl_account) AS gl_account',
	//        'where_array'   => [
	//            'total_budget >'    => 0
	//        ]
	//    ])->result_array();

	    $select_acc = 'distinct(gl_account) AS gl_account';
	    $arr_acc    = array(
	        'select'       => $select_acc,
	        'where_array'  => array(
	            'total_budget >' => 0,
	        ),
	        'sort_by' => 'gl_account'
	    );
	    
	    if($cc) {
	        $arr_acc['where_array']['cost_center']      = $cc;
	    }
	    
	    $gl = get_data($table,$arr_acc)->result_array();
	    
	    $data['table']  = '<table border="1">';
	    $data['table']  .= '<tr>';
	    $data['table']  .= '<th >Account</th>';
	    $data['table']  .= '<th >sub Account</th>';
	    $data['table']  .= '<th >cost_center</th>';
	    for($i=1;$i<=12;$i++) {
	        $data['table']  .= '<th>'.date('F',strtotime('2019-'.$i.'-01')).'</th>';
	    }
	    $data['table']  .= '</tr>';
	    foreach($gl as $g) {
	        $data['table']  .= '<tr>';
	        $data['table']  .= '<td >'.$g['gl_account'].'</td>';
	        $data['table']  .= '<td >&nbsp;</td>';
	        $data['table']  .= '</tr>';
	        
	 //       $sub_account    = get_data($table,[
	 //           'select'        => 'distinct(sub_account) AS sub_account',
	 //           'where_array'   => [
	 //               'total_budget >'    => 0,
	 //               'gl_account'        => $g['gl_account']
	 //           ]
	 //       ])->result_array();
	 
	        $select_acc1 = 'distinct(sub_account) AS sub_account';
	        $arr_acc1    = array(
	            'select'       => $select_acc1,
	            'where_array'  => array(
	                'total_budget >' => 0,
	                'gl_account' => $g['gl_account'],
	            ),
	            'sort_by' => 'sub_account'
	        );
	        
	        if($cc) {
	            $arr_acc1['where_array']['cost_center']  = $cc;
	        }
	        
	        $sub_account = get_data($table,$arr_acc1)->result_array();
	        
	        foreach($sub_account as $s) {
	            $data['table']  .= '<tr>';
	            $data['table']  .= '<td>&nbsp;</td>';
	            $data['table']  .= '<td >'.$s['sub_account'].'</td>';
	            $data['table']  .= '<td >&nbsp;</td>';
	            $data['table']  .= '</tr>';
	            
	   //         $cost_center    = get_data($table,[
	   //             'where_array'   => [
	   //                 'total_budget >'    => 0,
	   //                 'gl_account'        => $g['gl_account'],
	   //                 'sub_account'       => $s['sub_account']
	   //             ]
	   //         ])->result_array();
	   
	            $select_acc2 = '*';
	            $arr_acc2    = array(
	                'select'       => $select_acc2,
	                'where_array'  => array(
	                    'total_budget >' => 0,
	                    'gl_account' => $g['gl_account'],
	                    'sub_account' => $s['sub_account'],
	                ),
	                
	            );
	            
	            if($cc) {
	                $arr_acc2['where_array']['cost_center']  = $cc;
	            }
	            
	            $cost_center = get_data($table,$arr_acc2)->result_array();
	            
	            foreach($cost_center as $c) {
	                $data['table']  .= '<tr>';
	                $data['table']  .= '<td>&nbsp;</td>';
	                $data['table']  .= '<td>&nbsp;</td>';
	                $data['table']  .= '<td>'.$c['cost_center'].'</td>';
	                for($i=1;$i<=12;$i++) {
	                    $data['table']  .= '<td style="text-align: right; width: 100px;">'.number_format($c['B_'.sprintf('%02s',$i)]).'</td>';
	                }
	                $data['table']  .= '</tr>';
	            }
	            
	        }
	    }
	    $data['table']  .= '</table>';
	    header("Content-type: application/vnd-ms-excel");
	    header("Content-Disposition: attachment; filename=hasil.xls");
	    echo $data['table'];
	    
	}
	

	
}