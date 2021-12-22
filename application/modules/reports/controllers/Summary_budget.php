<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Summary_budget extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');
	    $data['css']               = array(
	        'templates/css/jquery.autocomplete.css',
	        'templates/css/select2.min.css'
	    );
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/reports/summary_budget.js'
	    );
	    
	    if($data['user_id_group'] == 16) {
	        $data['user'] = get_data($this->tbl_user_atribute.' a',array(
	            'select'    => 'distinct a.username,b.nama',
	            'join'      => $this->tbl_user.' b',
	            'join_on'   => 'a.username = b.username',
	            'join_type' => 'LEFT',
	            'where_array'   => array(
	                'a.status'  => 1,
	                'a.tahun_budget' => $dt['tahun_budget'],
	                'a.username' => $data['user_username']
	            ),
	            'sort_by' => 'a.username'
	        ))->result();
	    } else {
	        $data['user'] = get_data($this->tbl_user_atribute.' a',array(
	            'select'    => 'distinct a.username,b.nama',
	            'join'      => $this->tbl_user.' b',
	            'join_on'   => 'a.username = b.username',
	            'join_type' => 'LEFT',
	            'where_array'   => array(
	                'a.status'  => 1,
	                'a.tahun_budget' => $dt['tahun_budget']
	            ),
	            'sort_by' => 'a.username'
	        ))->result();
	    }
	    
	    
	    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun','where_array'=>array('description'=>"Summary Budget"),'sort_by'  => 'tahun','sort'=>'DESC'))->result();
	    $data['branch']= get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1,'kode_branch !=' =>'A01')))->result();
	    
	    $data['subaccount']= get_data($this->tbl_subaccount,array('where_array'=>array('status'=>1,'parent_id'=>0)))->result();
	    if($data['user_id_group'] < 2){
	       $data['bisunit']            = get_data($this->tbl_bisunit,array('where_array'=>array('status'=>1)))->result();
	    }else{
	        $data['bisunit']            = get_data($this->tbl_bisunit,array('where_array'=>array('kode'=>$data['user_kode_divisi'],'status'=>1)))->result();
	    }
	   
	    if($data['user_id_group'] >= 4 and $data['user_id_group'] <= 5 and $data['user_kode_divisi'] == 'TM'){
	        $arr   = array(
	            'select'           => '*',
	            'where_array'      => array(
	                'status'    => 1
	            )
	        );
	        
	        $arr['where_in']['kode']   = ['TM','MD'];
	        $data['bisunit']        = get_data($this->tbl_bisunit,$arr)->result();
	        
	    }
	    
	    $data['lt_budget'] = $dt['tahun_budget'] - 1;

	    $actual = get_data($this->tbl_actual,array('where_array'=>array('status'=>1,'tahun'=>$data['lt_budget'])))->row_array();

	    $data['bulan_actual'] = $actual['sd_tanggal'];

	    view(':reports/summary_budget/content',$data,$data['access']['view']);
	}
	
	function data($tahun ="", $bisunit1="", $department="", $subaccount="", $view="",$branch="", $username ="") {
	    $access            = $this->get_access();
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $tahun_budget = $tahun ; //$dt['tahun_budget'];
	        
	    $current_year = $tahun_budget - 1;
	    $id_prod[] ="";
	    $prod_allowed ="";
	    
    
	//    debug($dt);die;
	    if($bisunit1) {
	        $lstprod = get_data($this->tbl_subaccount,array('where_array'=>array('bisunit'=>$bisunit1,'parent_id'=>0,'status'=>1)))->result();
	        //    debug($acc_allowed1);die;
	        foreach($lstprod as $t) {
	            $id_prod[] = $t->subaccount_code;
	        }
	        $data['prod'] = $id_prod;
	        $prod_allowed = $data['prod'];
	    }
	    
	    
	    
	    //hanya account yang diisi aja //
	    $id_trx =  array();
	    $id_trx[] ='';
	    
	    $acc_report =  array();
	    $acc_report[] ='';
	    
	    /// test query join
	    if($data['user_id_group']>=2 and $data['user_id_group'] <=5){
    	    $acc_allowed1 = get_data($this->tbl_user_act_account.' a',array(
    	        'select'    => 'a.*,b.kode_divisi',
    	        'multi_join'   => array(
    	            0      => array(
    	                'join'     => $this->tbl_user.' b',
    	                'on'       => 'a.username = b.username',
    	                'type'     => 'left '
    	            ),
    	            1      => array(
    	                'join'     => $this->tbl_alokasi.' c',
    	                'on'       => 'a.id_alokasi = c.id_alokasi',
    	                'type'     => 'left'
    	            ),
    	        ),'where_array'   => array(
    	            'a.tahun_budget' => $tahun_budget,
    	            'b.kode_divisi' => $data['user_kode_divisi']
    	        )
    	    ))->result();
	    }else{
	    //sampai sini test query join
	    /// 
	    
	    $acc_allowed1 = get_data($this->tbl_user_act_account,array('where_array'=>array('username'=>$data['user_username'],
	        'tahun_budget'=>$tahun_budget)))->result();
	    }
	    
	    if($data['user_id_group']==1) {
	        if($username) {
	            $acc_allowed1 = get_data($this->tbl_user_act_account,array('where_array'=>array('username'=>$username,
	                'tahun_budget'=>$tahun_budget)))->result();
	        }else {
	            $acc_allowed1 = get_data($this->tbl_account,array('where_array'=>array('status'=>1)))->result();
	        }
	        
	    }
	    
	//    debug($acc_allowed1);die;
	    foreach($acc_allowed1 as $t) {
	        $id_trx[] = $t->acctmfg1;
	    }
	    
	    $dt['account'] = $id_trx;
	    $acc_allowed = $dt['account'];

	    
	    $account_report = 	get_data($this->tbl_account,array('where_array'=>array('status'=>1)))->result();

	    foreach($account_report as $a) {
	        $acc_report[] = $a->acctmfg1;
	    }
	        
	    
	    
	   //  hanya  
	    
	    $tabel = $this->tbl_account;
	    $arr   = array(
	        'select'           => 'distinct postcode, postdesc',
	        'where_array'      => array(
	            'status'    => 1
	        )
	    );
	    
	    if($view) {
	        $arr['where_in']['acctmfg1']      = $acc_allowed;
	    }
   
	    $rs0  = get_data($tabel.' a',$arr)->result();

	   	    
	    $data['table']     = '';
	    $data['option']    = '<option value="0"></option>';
	    
	    if(table_exists($this->tbl_lstbudget.'_'.$tahun)) {
	        $tabel = $this->tbl_lstbudget . "_" . $tahun ;
        }

	        
	    if(count($rs0) > 0) {
	        foreach($rs0 as $r) {
	            $data['table'] .= '<tr>';
	            $data['table'] .= '<td>'.$r->postcode . ' - ' .$r->postdesc.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            $data['table'] .= '<td>'.'</td>';
	            
		        $data['table'] .= '</td>';
	            $data['table'] .= '</tr>';
		                    

    	        
	            $attr_detail = array(
	                'where_array'      => array(
	                    'postcode'       =>$r->postcode,
	                    'status'       => 1      
	                ),
	                'sort_by'          => 'acctmfg1',
	            );
	            
	            if($view) {
	                $attr_detail['where_in']['acctmfg1']      = $acc_allowed;
	            }
	            $rs1               = get_data($this->tbl_account,$attr_detail)->result();
	            
  	        
                $botal1 = 0 ;
                $total2 = 0 ;
                $total3 = 0 ;
                $total4 = 0 ;
                $total5 = 0 ;
                $total6 = 0 ;
                $total7 = 0 ;
                $total8 = 0 ;
                $total9 = 0 ;
                $total10 = 0 ;
                $total11 = 0 ;
                $total12 = 0 ;
                $total1thn =0;
                $totalactual = 0;
                $totalestimate = 0;
                $totalbudget_yl = 0;
                $prsnach = 0 ;
                $prsnincr = 0 ;

                $stotalactual = 0;
                $stotalestimate=0;
                $stotalbudget_yl =0;
                $prsnach = 0;
                $prsnincr = 0;
                $totalprsnach = 0;
                $totalprsnincr = 0;
                $stotalprsnach = 0;
                $stotalprsnincr = 0;
                $array_check = array();
                $array_check[]='';
	            foreach ($rs1 as $r1) {

	                $select_actual = 'sum(end_balance) AS jmlactual' ;
	                $arr_actual    = array(
	                    'select'       => $select_actual,
	                    'where_array'  => array(
	                        'gl_account'    => $r1->acctmfg1,
	                    )
	                );
	                
	                if($data['user_id_group']>5){
	                    $arr_actual['where_array']['cost_center']  = $data['user_kode_team'];
	                    $arr_actual['where_array']['bisunit']  = $data['user_kode_divisi'];
	                    
	                }
	                
	                if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] != 'TM'){
	                    $arr_actual['where_array']['bisunit']  = $data['user_kode_divisi'];
	                }
	                
	                if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] = 'TM'){
	                    $arr_actual['where_in']['bisunit']  = ['TM','MD'];
	                }
	                
	            //    if($bisunit1) {
	            //        $arr_actual['where_array']['bisunit']      = $bisunit1;
	           //     }
	                
	                if(($bisunit1) and $bisunit1 != 1)  {
	                    $arr_actual['where_array']['bisunit']  =  $bisunit1;
	                }else{
	                    if($bisunit1 == 1) {
	                        $arr_actual['where_in']['bisunit']  =  ['MD','TM'];
	                    }
	                }
	                
	                if($department) {
	                    $arr_actual['where_array']['cost_center']  = $department;
	                }
	                
	                if($subaccount) {
	                    $arr_actual['where_array']['sub_account']  = $subaccount;
	                }
	                
                
	                
	                //       $arr_acc1['where_in']['gl_account']  = $array_check;
	                
	                $last_table_actual = $this->tbl_trial_balance. "_" .$current_year;
	                $act   = get_data($last_table_actual,$arr_actual)->row();
	                $actual   =  $act->jmlactual;
	                $totalactual += $act->jmlactual;
	                $estimate = ($actual/6) * 12;
	                $totalestimate += ($act->jmlactual/6) * 12;
	                

	                // cari budget tahun lalu
	                $select_acc1 = 'id,gl_account  AS account, sum(total_budget ) as total_budget';
	                $arr_acc1    = array(
	                    'select'       => $select_acc1,
	                    'where_array'  => array(
	                        'gl_account'  => $r1->acctmfg1,
	                        'parent_id'   => 0
	                        //          'status_alokasi' => 0,
	                    ),
	                    'group_by'     => 'gl_account',
	                    'sort_by'      => 'gl_account'
	                );
	                
	                if($data['user_id_group']>5){
	                    $arr_acc1['where_array']['cost_center']  = $data['user_kode_team'];
	                    $arr_acc1['where_array']['bisunit']  = $data['user_kode_divisi'];
	                }
	                
	                if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] != 'TM'){
	                    $arr_acc1['where_array']['bisunit']  = $data['user_kode_divisi'];
	                }
	                
	                if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] = 'TM'){
	                    $arr_acc1['where_in']['bisunit']  = ['TM','MD'];
	                }
	                
	         //       if($bisunit1)  {
	         //           $arr_acc1['where_array']['bisunit']  =  $bisunit1;
	         //       }
	                
	                if(($bisunit1) and $bisunit1 != 1)  {
	                    $arr_acc1['where_array']['bisunit']  =  $bisunit1;
	                }else{
	                    if($bisunit1 == 1) {
	                        $arr_acc1['where_in']['bisunit']  =  ['MD','TM'];
	                    }
	                }
	                
	                if($department) {
	                    $arr_acc1['where_array']['cost_center']  = $department;
	                }
	                
	                if($subaccount) {
	                    $arr_acc1['where_array']['sub_account']  = $subaccount;
	                }
	                
	                if($username) {
	                    $arr_acc1['where_array']['username']  = $username;
	                }
	                
                
	                $budget_lalu = 0;
	                $last_table_budget = $this->tbl_lstbudget. "_" .$current_year;
	                if(table_exists($this->tbl_lstbudget.'_'.$current_year)) {
	              //      debug($tabel);die;
	                    $check_blalu               = get_data($last_table_budget,$arr_acc1)->row();
	                    if($check_blalu){
	                        $budget_lalu   =  $check_blalu->total_budget;
	                        $totalbudget_yl +=  $check_blalu->total_budget;
	                    }
	                }
	
	                $prsnach = 0;
	                if($budget_lalu>0) {
	                    $prsnach = ($estimate/$budget_lalu)*100 ;
	                }
	                
	                
	                //      debug($budget_lalu);die;
	                // - sampe sini budget tahun lalu
	                
	                
	                $select_acc = 'id,gl_account  AS account,sum(B_01 ) as B_01,
                                        sum(B_02 ) as B_02, sum(B_03 ) as B_03, sum(B_04 ) as B_04,
                                        sum(B_05 ) as B_05, sum(B_06 ) as B_06, sum(B_07 ) as B_07,
                                        sum(B_08 ) as B_08, sum(B_09 ) as B_09, sum(B_10 ) as B_10,
                                        sum(B_11 ) as B_11, sum(B_12 ) as B_12, sum(total_budget ) as total_budget';
	                $arr_acc    = array(
	                    'select'       => $select_acc,
	                    'where_array'  => array(
	                        'gl_account'  => $r1->acctmfg1,
	                        'parent_id'   => 0
	                        //          'status_alokasi' => 0,
	                    ),
	                    'group_by'     => 'gl_account',
	                    'sort_by'      => 'gl_account'
	                );
	                
	                if($data['user_id_group']>5){
	                    $arr_acc['where_array']['cost_center']  = $data['user_kode_team'];
	                    $arr_acc['where_array']['bisunit']  = $data['user_kode_divisi'];
	                }
	                
	                if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] != 'TM'){
	                    $arr_acc['where_array']['bisunit']  = $data['user_kode_divisi'];
	                }
	                
	                if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] = 'TM'){
	                    $arr_acc['where_in']['bisunit']  = ['TM','MD'];
	                }
	                
            //       if($bisunit1)  {
            //           $arr_acc['where_array']['bisunit']  =  $bisunit1;
            //       }
	                
	                if(($bisunit1) and $bisunit1 != 1)  {
	                    $arr_acc['where_array']['bisunit']  =  $bisunit1;
	                }else{
	                    if($bisunit1 == 1) {
	                        $arr_acc['where_in']['bisunit']  =  ['MD','TM'];
	                    }  
	                }
	               
	                
	                if($department) {
	                    $arr_acc['where_array']['cost_center']  = $department;
	                }
	                
	                if($subaccount) {
	                    $arr_acc['where_array']['sub_account']  = $subaccount ;
	                }

	                if(($branch ) and $branch != 1) {
	                    $arr_acc['where_array']['entity']  = $branch;
	                }else{
	                    if($branch ==1){
	                        $arr_acc['where_array']['entity !=']  = 'A01';
	                    }
	                }

	                if($username) {
	                    $arr_acc['where_array']['username']  = $username;
	                }
               
	                $check               = get_data($tabel,$arr_acc)->row();

	                if($check) {
    	                $botal1 += $check->B_01;
    	                $total2 += $check->B_02;
    	                $total3 += $check->B_03;
    	                $total4 += $check->B_04;
    	                $total5 += $check->B_05;
    	                $total6 += $check->B_06;
    	                $total7 += $check->B_07;
    	                $total8 += $check->B_08;
    	                $total9 += $check->B_09;
    	                $total10 += $check->B_10;
    	                $total11 += $check->B_11;
    	                $total12 += $check->B_12;
    	                $total1thn += $check->total_budget;
        	                
    	                $prsnincr = 0;
    	                if($estimate>0) {
    	                    $prsnincr = (($check->total_budget/$estimate) -1)*100 ;
    	                }
    	                
    	                $totalprsnach = 0 ;
    	                $totalprsnincr = 0 ;
    	                $stotalprsnach = 0;
    	                $stotalprsnincr = 0;
    	                
    	            //    $prsnach = 0 ;
    	            //    $prsnincr = 0 ;
    	                if($totalbudget_yl>0) {
    	                    $totalprsnach = ($totalestimate/$totalbudget_yl)*100 ;
    	                }
    	                
    	                if($totalestimate>0) {
    	                    $totalprsnincr = (($total1thn/$totalestimate) -1)*100 ;
    	                }
    	                
    	                $array_check[]=$r1->acctmfg1;
    
	                }
	            //    debug($check);die;class="text-blue" style="padding-left: 15px;"> '.$r1->acctmfg1.' - '.strtoupper($r1->acctname).'</td>';
	               
	                
	                $data['table'] .= '<td class="text-blue" style="padding-left: 15px;">&nbsp&nbsp&nbsp&nbsp&nbsp '.$r1->acctmfg1.' - '.strtoupper($r1->acctname).'</td>';
	               
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div data-name="B_01" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_01).'">'.number_format($check->B_01).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_02" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_02).'">'.number_format($check->B_02).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_03" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_03).'">'.number_format($check->B_03).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_04" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_04).'">'.number_format($check->B_04).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_05" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_05).'">'.number_format($check->B_05).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_06" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_06).'">'.number_format($check->B_06).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_07" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_07).'">'.number_format($check->B_07).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_08" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_08).'">'.number_format($check->B_08).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_09" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_09).'">'.number_format($check->B_09).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_10" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_10).'">'.number_format($check->B_10).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_11" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_11).'">'.number_format($check->B_11).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="B_12" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_12).'">'.number_format($check->B_12).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }
	                
	                $data['table'] .= '<td class="text-right">';
	                if($check)  {
	                    $data['table'] .= '<div    data-name="total_budget" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->total_budget).'">'.number_format($check->total_budget).'</div></td>';
	                }
	                else {
	                    $data['table'] .= '</td>';
	                }

	                $data['table'] .= '<td class="text-right">';
	             //   if($check)  {
	                    $data['table'] .= '<div    data-name="actual" data-id="" data-account ="" data-value="'.number_format($actual).'">'.number_format($actual).'</div></td>';
	            //    }
	            //    else {
	            //        $data['table'] .= '</td>';
	            //    }
	                
	                $data['table'] .= '<td class="text-right">';
	            //    if($check)  {
	                    $data['table'] .= '<div    data-name="estimate_yl" data-id="" data-account ="" data-value="'.number_format($estimate).'">'.number_format($estimate).'</div></td>';
	            //    }
	            //    else {
	                    $data['table'] .= '</td>';
	            //    }
	                $data['table'] .= '<td class="text-right">';
	         //       debug($budget_lalu);die;
	          //      if($check)  {
	                    $data['table'] .= '<div    data-name="budget_yl" data-id="" data-account ="" data-value="'.number_format($budget_lalu).'">'.number_format($budget_lalu).'</div></td>';
	          //      }
	          //      else {
	                    $data['table'] .= '</td>';
	         //       }
	                
	                $data['table'] .= '<td class="text-right">';
	         //       if($check)  {
	                    $data['table'] .= '<div    data-name="prsnach" data-id="" data-account ="" data-value="'.number_format($prsnach,2,'.','').'">'.number_format($prsnach,2,'.','').'%</div></td>';
	         //       }
	          //      else {
	                    $data['table'] .= '</td>';
	         //       }
	                
	                $data['table'] .= '<td class="text-right">';
	         //       if($check)  {
	                    $data['table'] .= '<div    data-name="prsnincr" data-id="" data-account ="" data-value="'.number_format($prsnincr,2,'.','').'">'.number_format($prsnincr,2,'.','').'%</div></td>';
	         //       }
	         //       else {
	                    $data['table'] .= '</td>';
	         //       }
	                
	                $data['table'] .= '</td>';
	                $data['table'] .= '</tr>';

	            }
	            $data['table'] .= '<tr>';
	            $data['table'] .= '<td class="bg-grey-2"><b>'.strtoupper(lang('lbl_subtotal')).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($botal1).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total2).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total3).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total4).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total5).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total6).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total7).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total8).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total9).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total10).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total11).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total12).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total1thn).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($totalactual).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($totalestimate).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($totalbudget_yl).'</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($totalprsnach,2,'.','').'%</b></td>';
	            $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($totalprsnincr,2,'.','').'%</b></td>';
	        }
	        
	        $select_acc1 = 'sum(B_01 ) as TB_01,
                                        sum(B_02 ) as TB_02, sum(B_03 ) as TB_03, sum(B_04 ) as TB_04,
                                        sum(B_05 ) as TB_05, sum(B_06 ) as TB_06, sum(B_07 ) as TB_07,
                                        sum(B_08 ) as TB_08, sum(B_09 ) as TB_09, sum(B_10 ) as TB_10,
                                        sum(B_11 ) as TB_11, sum(B_12 ) as TB_12, sum(total_budget ) as Ttotal_budget';
	        $arr_acc1    = array(
	            'select'       => $select_acc1,
	            'where_array'  => array(
	                'parent_id'   => 0
	                //          'status_alokasi' => 0,
	            ),
	            'sort_by'      => 'gl_account'
	        );
	        
	        if($data['user_id_group']>5){
	            $arr_acc1['where_array']['cost_center']  = $data['user_kode_team'];
	            $arr_acc1['where_array']['bisunit']  = $data['user_kode_divisi'];
	        }
	        
	        if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] != 'TM'){
	            $arr_acc1['where_array']['bisunit']  = $data['user_kode_divisi'];
	        }
	        
	        if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] = 'TM'){
	            $arr_acc1['where_in']['bisunit']  = ['TM','MD'];
	        }
	        
	//        if($bisunit1)  {
	//            $arr_acc1['where_array']['bisunit']  =  $bisunit1;
	//        }
	        
	        if(($bisunit1) and $bisunit1 != 1)  {
	            $arr_acc1['where_array']['bisunit']  =  $bisunit1;
	        }else{
	            if($bisunit1 == 1) {
	                $arr_acc1['where_in']['bisunit']  =  ['MD','TM'];
	            }
	        }
	        
	        if($department) {
	            $arr_acc1['where_array']['cost_center']  = $department;
	        }
	        
	        if($subaccount) {
	            $arr_acc1['where_array']['sub_account']  = $subaccount;
	        }
	        
	        if(($branch) and $branch != 1) {
	            $arr_acc1['where_array']['entity']  = $branch;
	        }else{
	            if($branch ==1){
	                $arr_acc1['where_array']['entity !=']  = 'A01';
	            }
	        }
	        
	        if($view) {
	            $arr_acc1['where_in']['gl_account']      = $acc_allowed;
	        }
	        
	        if($username) {
	            $arr_acc1['where_array']['username']  = $username;
	        }
	        
	 //       $arr_acc1['where_in']['gl_account']  = $array_check;
	        
	        $total               = get_data($tabel,$arr_acc1)->row();
	        
	        // totalactual
	        $select_actual = 'sum(end_balance) AS jmlactual' ;
	        $arr_actual    = array(
	            'select'       => $select_actual,
	//            'where_array'  => array(
	//                'gl_account'    => $r1->acctmfg1,
	//            )
	        );
	        
	        if($data['user_id_group']>5){
	            $arr_actual['where_array']['cost_center']  = $data['user_kode_team'];
	            $arr_actual['where_array']['bisunit']  = $data['user_kode_divisi'];
	        }
	        
	        if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] != 'TM'){
	            $arr_actual['where_array']['bisunit']  = $data['user_kode_divisi'];
	        }
	        
	        if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] = 'TM'){
	            $arr_actual['where_in']['bisunit']  = ['TM','MD'];
	        }
	        
	        if($bisunit1) {
	            $arr_actual['where_array']['bisunit']      = $bisunit1;
	        }
	        
	        if(($bisunit1) and $bisunit1 != 1)  {
	            $arr_actual['where_array']['bisunit']  =  $bisunit1;
	        }else{
	            if($bisunit1 == 1) {
	                $arr_actual['where_in']['bisunit']  =  ['MD','TM'];
	            }
	        }
	        
	        if($department) {
	            $arr_actual['where_array']['cost_center']  = $department;
	        }
	        
	        if($subaccount) {
	            $arr_actual['where_array']['sub_account']  = $subaccount;
	        }
	        
	  //      if($branch && $branch != 1) {
	  //          $arr_acc['where_array']['entity']  = $branch;
	  //      }else{
	  //          if($branch ==1){
	  //              $arr_acc['where_array']['entity']  != 'A01';
	  //          }
	  //      }
	        
	        if($view) {
	            $arr_actual['where_in']['gl_account']      = $acc_allowed;
	        }else{
	            $arr_actual['where_in']['gl_account']      = $acc_report;	            
	        }

	        
	        
	        $last_table_actual = $this->tbl_trial_balance. "_" .$current_year;
	        $totalact   = get_data($last_table_actual,$arr_actual)->row();
	        $stotalestimate= ($totalact->jmlactual / 6) *12;
	        
	        
	        // cari budget tahun lalu
	        $select_acc1 = 'sum(total_budget ) as total_budget';
	        $arr_acc1    = array(
	            'select'       => $select_acc1,
	            'where_array'  => array(
	                'parent_id'   => 0
	                //          'status_alokasi' => 0,
	            ),
	        );
	        if($data['user_id_group']>5){
	            $arr_acc1['where_array']['cost_center']  = $data['user_kode_team'];
	            $arr_acc1['where_array']['bisunit']  = $data['user_kode_divisi'];
	        }
	        
	        if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] != 'TM'){
	            $arr_acc1['where_array']['bisunit']  = $data['user_kode_divisi'];
	        }
	        
	        if($data['user_id_group']>=2 and $data['user_id_group'] <=5 and $data['user_kode_divisi'] = 'TM'){
	            $arr_acc1['where_in']['bisunit']  = ['TM','MD'];
	        }
	        
	 //       if($bisunit1)  {
	 //           $arr_acc1['where_array']['bisunit']  =  $bisunit1;
	 //       }
	        
	        if(($bisunit1) and $bisunit1 != 1)  {
	            $arr_acc1['where_array']['bisunit']  =  $bisunit1;
	        }else{
	            if($bisunit1 == 1) {
	                $arr_acc1['where_in']['bisunit']  =  ['MD','TM'];
	            }
	        }
	        
	        if($department) {
	            $arr_acc1['where_array']['cost_center']  = $department;
	        }
	        
	        if($subaccount) {
	            $arr_acc1['where_array']['sub_account']  = $subaccount;
	        }
	        
	        if($view) {
	            $arr_acc1['where_in']['gl_account']      = $acc_allowed;
	        }
	        
	        if($username) {
	            $arr_acc1['where_array']['username']  = $username;
	        }
	        
	        
	        $stbudget_lalu = 0;
	        $last_table_budget = $this->tbl_lstbudget. "_" .$current_year;
	        if(table_exists($this->tbl_lstbudget.'_'.$current_year)) {
	            //      debug($tabel);die;
	            $check_blalu               = get_data($last_table_budget,$arr_acc1)->row();
	            if($check_blalu){
	                $stbudget_lalu +=  $check_blalu->total_budget;
	            }
	        }
	        
	        if($stbudget_lalu>0) {
	            $stotalprsnach = (($stotalestimate/$stbudget_lalu))*100 ;
	        }
	        
	        if($stotalestimate>0) {
	            $stotalprsnincr = (($total->Ttotal_budget/$stotalestimate) -1)*100 ;
	        }
	        
	        $data['table'] .= '<tr>';
	        $data['table'] .= '<td class="bg-grey-2"><b>'.strtoupper(lang('lbl_total')).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_01).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_02).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_03).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_04).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_05).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_06).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_07).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_08).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_09).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_10).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_11).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->TB_12).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total->Ttotal_budget).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($totalact->jmlactual).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stotalestimate).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stbudget_lalu).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stotalprsnach,2,'.','').'%</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stotalprsnincr,2,'.','').'%</b></td>';
	        
	    } else {
	        $data['table'] .= '<tr><td colspan="6">'.lang('lbl_data_not_found').'</td></tr>';
	    }
	    echo json_encode($data);
	}
	
	function get_department() {
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
        
	    if($data['user_id_group'] <= 5) {
    	    $department    = get_data($this->tbl_divisi,array('where_array'=>array('bisunit'=>post('kode'),'status'=>1)))->result();
    	    echo '<option value="0">'. lang('lbl_all').'</option>';
    	    foreach($department as $b) {
    	        echo '<option value="'.$b->noaccount.'">'.$b->noaccount.' : '.$b->keterangan.'</option>';
    	    }
	    }else{
	        $department    = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1,'noaccount'=>$data['user_kode_team'])))->result();
	        echo '<option value="0">'. lang('lbl_all').'</option>';
	        foreach($department as $b) {
	            echo '<option value="'.$b->noaccount.'">'.$b->noaccount.' : '.$b->keterangan.'</option>';
	        }
	        
	    }
	}
	
	function get_subaccount() {
	  
	    $subaccount    = get_data($this->tbl_subaccount,array('where_array'=>array('bisunit'=>post('kode'),'parent_id'=>0,'status'=>1)))->result();
	    
	    echo '<option value="0">'. lang('lbl_all').'</option>';

	    foreach($subaccount as $b) {
	        echo '<option value="'.$b->subaccount_code.'">'.$b->subaccount_code.' : '.$b->subaccount_desc.'</option>';
	    }
	}
	
	function import() {
	    $access            = $this->get_access();
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');

	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    $file           = post('file');
	    $delimiter      = post('delimiter');
	    $overwite       = post('overwrite');
	    $sub_account    = post('sub_account');
	    $tahun_budget   = post('tahun');
	    $value_in       = post('value_in');
	//    debug($value_in);die;
	    $tabel = $this->tbl_budget_byprod . "_" . $tahun_budget ;
	    
	    $fl             = basename($file);
	    $exp_fl1        = explode('__', $fl);
	    $exp_fl2        = explode('.', $exp_fl1[1]);
	    $error['name']  = $exp_fl2[0];
	    $jml = 0;
	    $update = 0;
	    if(($file) and table_exists($this->tbl_budget_byprod.'_'.$tahun_budget)) {
	        $file  = fopen($file, 'r');
	        $last_update    = date('Y-m-d H:i:s');
	        $login_id       = $this->session->userdata('id');
	        $login_user     = get_data($this->tbl_user,array('where_array'=>array('id'=>$login_id)))->row();
	        $i=1;
	        

	        while (!feof($file) ) {
	            $data   = fgetcsv($file, 1024, $delimiter);
	            if(count($data) == 20 && $data[0] != 'gl_account') {
	                $gl_account     = (strlen(trim($data[0]," ")) < 6) ? sprintf('%06d',trim($data[0]," ")) : trim($data[0]," ");
	                $account        = get_data($this->tbl_account,array('where_array'=>array('acctmfg1'=>$gl_account)))->row();
	                if(empty($account->gl_account)) {
	                    $account       = new stdClass();
	                    $account->gl_account = trim($data[0]," ");
	                    $account->acctname   = trim($data[1]," ");
	                }
	                
	                $dtl_subaccount        = get_data($this->tbl_subaccount,array('where_array'=>array('subaccount_code'=>$sub_account)))->row();
	                
	                
	                $record = array(
	                    'gl_account'            => $account->gl_account,
	                    'accountname'           => $account->acctname,
	                    'sub_account'           => $sub_account,
	                    'sub_account_name'      => $dtl_subaccount->subaccount_desc,
	                    'bisunit'               => $dtl_subaccount->bisunit,
	                    'last_update'           => $last_update,
	                    'imported_id'           => $login_id,
	                    'imported_name'         => $login_user->nama,
	                    'total_budget'          => $data[14],
	                    'actual'                => $data[15],
	                    'estimate_yl'           => $data[16],
	                    'budget_yl'             => $data[17],
	                    'achievement'           => $data[18],
	                    'increase'              => $data[19],
	                    'value_in'              => $value_in
	                );

	                for($k=1;$k<=12;$k++) {
	                 //   if($data[$k+2] == '#') {
	                 //       $record['B_'.sprintf('%02d',$k)] = 0;
	                 //   } else {

                            $qty    = ($data[$k+1]) ? $data[$k+1] : 0;
                            $record['B_'.sprintf('%02d',$k)] = $qty;
	                        
	                        if(isset($record['B_'.sprintf('%02d',$k)]) && $record['B_'.sprintf('%02d',$k)] == 0) {
	                            unset($record['B_'.sprintf('%02d',$k)]);
	                        }elseif(isset($record['B_'.sprintf('%02d',$k)]) && $record['B_'.sprintf('%02d',$k)] == '#0') {
	                            $record['B_'.sprintf('%02d',$k)] = 0;
	                        }
	                //    }
	                
	                }
	                $check  = get_data($tabel ,array('where_array'=>array(
	                    'gl_account'    => $account->gl_account,
	                    'sub_account'   => $sub_account
	                )))->row();
	                if(empty($check->gl_account)) {
	                    $save = insert_data($tabel,$record);
	                    if($save)
	                        $jml += 1;
	                } else {
	                    $save = update_data($tabel,$record,array(
	                        'gl_account'           => $account->gl_account,
	                        'sub_account'   => $sub_account
	                    ));
	                    if($save)
	                        $update += 1;
	                }
	            }else {
	                $ket_error          = array();
	                if(empty($account->gl_account))   $ket_error[]    = 'No Accoount tidak valid';
	                if(empty($account->accountname))   $ket_error[]   = 'Nama Account valid';
	                $data[]           = implode(',', $ket_error);
	                $error['content'][] = $data;
	            }
	        }
	//        $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('dokumen'));
	//        $this->session->set_userdata('mapping_outlet_error',$error);
	        if($update)
	            $msg    = $jml.' '.lang('msg_data_has_been_saved').', '.$update.' '.lang('msg_data_has_been_updated');
	            else
	                $msg    = $jml.' '.lang('msg_data_has_been_saved');
	                $msg        .= '<br /><br /><a href="transaction/field_forces/download_log_error"><i class="fa fa-caret-right"></i> '.lang('lbl_download_invalid_data').'</a>';
	                $this->returnJson(array('status'=>'ok','message'=>$msg));
	                
		    } else
	        $this->returnJson(array('status'=>'error','message'=>lang('lbl_file_not_uploaded')));
	}
	
}