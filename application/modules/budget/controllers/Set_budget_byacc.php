<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Set_budget_byacc extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();   

	    $dt        = $this->session->userdata('dt');
	    $data['id_alokasi'] = $dt['id_alokasi'];
	    $data['user_status'] = $dt['user_status'];
	    $tahun_budget = $dt['tahun_budget'];
	    $user_id   = $this->session->userdata('id');

	//    debug($data);die;
	    
	    $data['css']               = array(
	        'templates/css/jquery.autocomplete.css',
	        'templates/css/select2.min.css'
	    );
	    $data['js']                = array(
	        'templates/js/jquery.autocomplete.min.js',
	        'templates/js/select2.min.js',
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/budget/set_budget_byacc.js?'
	    );

	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row_array();
	    
	    $username = $user['username'];

	    if($data['user_id_group'] <= 2) {
	  //        $data['lstuser'] = get_data($this->tbl_user_atribute,array('where_array'=>array('tahun_budget'=>$tahun_budget,'status'=>1)))->result();
	          $data['lstuser'] = get_data($this->tbl_user_atribute.' a',array(
	              'select'    => 'a.*,b.nama,c.nama_alokasi',
	              'multi_join'   => array(
	                  0      => array(
	                      'join'     => $this->tbl_user.' b',
	                      'on'       => 'a.username = b.username and a.cost_center = b.kode_team',
	                      'type'     => 'left '
	                  ),
	                  1      => array(
	                      'join'     => $this->tbl_alokasi.' c',
	                      'on'       => 'a.id_alokasi = c.id_alokasi',
	                      'type'     => 'left'
	                  ),
	              ),
	              'where_array'   => array(
	                  'a.tahun_budget'  => $tahun_budget
	              )
	          ))->result();
	 
	          
	
	    
	    }else {
	  //      $data['lstuser']         = get_data($this->tbl_user_atribute,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget,'status'=>1)))->result();
	        $data['lstuser'] = get_data($this->tbl_user_atribute.' a',array(
	            'select'    => 'a.*,b.nama,c.nama_alokasi',
	            'multi_join'   => array(
	                0      => array(
	                    'join'     => $this->tbl_user.' b',
	                    'on'       => 'a.username = b.username and a.cost_center = b.kode_team',
	                    'type'     => 'left '
	                ),
	                1      => array(
	                    'join'     => $this->tbl_alokasi.' c',
	                    'on'       => 'a.id_alokasi = c.id_alokasi',
	                    'type'     => 'left'
	                ),
	            ),'where_array'   => array(
	       //         'a.status'  => 1,
	                'a.username' => $username,
	                'tahun_budget' => $tahun_budget
	            )
	        ))->result();
	    
	    }
	    
	    
	    $subacc_allowed = get_data($this->tbl_user_prnalokasi,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget)))->result();
	    foreach($subacc_allowed as $t) {
	        $id_subacc[] = $t->cost_center;
	    }
	    
	    $data['subaccount'] = $id_subacc;
	    $subacc_allowed = $data['subaccount'];
	    
	   
	    if($data['id_alokasi'] == 5) {
	        
	        $tabel = $this->tbl_subaccount;
	        $arr   = array(
	            'select'           => 'subaccount_code, subaccount_desc',
	            'where_array'      => array(
	                'status'    => 1,
	                'parent_id' => 0
	            )
	        );
	        
	        $arr['where_in']['subaccount_code']      = $subacc_allowed;
	        $data['subaccount']        = get_data($this->tbl_subaccount,$arr)->result();
	    }else{
	        $data['subaccount'] = '';
	    }
	    
	    $data['m_account']         = get_data($this->tbl_account,array('where_array'=>array('status'=>1)))->result();
	    
	    $lock  = get_data($this->tbl_trx_lock,array('where_array'=>array('tabel'=>$this->tbl_lstbudget.'_'.$tahun_budget)))->row();
	    $data['lock'] = $lock->lock;
	    
	    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun'))->result(); 
	   
	    $data['alokasi']          = get_data($this->tbl_alokasi,array('field_in'=>'id_alokasi','array_in'=>$dt['id_alokasi'],'where_array'=>array('status'=>1)))->result();
 
//	    if($data['id_alokasi'] == 1 or $data['user_id_group'] <=2) {
//	        $data['branch']= get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
//	    }
//	    else {
//	        $data['branch']          = get_data($this->tbl_m_branch,array('where_array'=>array('id'=>$data['user_id_branch'],'status'=>1)))->result();
//	    }
	    
	        
//	    if($data['id_alokasi'] == 1 or $data['user_id_group'] <=2){
//	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
//	    }
//	    else {
//	        $data['divisi']          = get_data($this->tbl_divisi,array('where_array'=>array('noaccount'=>$data['user_kode_team'],'status'=>1)))->result();
	        
//	    }

	    
	    
	    $data['gl_account']          = get_data($this->tbl_account,array('where_array'=>array('status'=>1),
	        'sort_by' => 'acctname',
	    )) ->result();

	   	$data['lt_budget'] = $dt['tahun_budget'] - 1;

	    $actual = get_data($this->tbl_actual,array('where_array'=>array('status'=>1,'tahun'=>$data['lt_budget'])))->row_array();

	    $data['bulan_actual'] = $actual['sd_tanggal'];   

	    view(':budget/set_budget_byacc/content',$data,$data['access']['view']);
	}
	
	function data($username ="", $id_alokasi="",$kode_branch="",$divisi="",$view="", $subaccount="") {
	    $access            = $this->get_access();
	    $data          = $this->app_data();  
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $tahun_budget = $dt['tahun_budget'];
	

	    $current_year = $tahun_budget - 1;
	 //   $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row_array();
	    
	//    $username = $user['username'];
	    $id_trx =  array();
	    $id_trx[] ='';
	    $acc_allowed1 = get_data($this->tbl_user_act_account,array('where_array'=>array('username'=>$username,
	           'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi)))->result();
	//    debug($acc_allowed1);die;
	    foreach($acc_allowed1 as $t) {
	        $id_trx[] = $t->acctmfg1;
	    }
	    
	    $dt['account'] = $id_trx;
	    $acc_allowed = $dt['account'];
	    
	    if($divisi) {
	        $divisi =  $divisi;
	    }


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
	    
//	    $rs0 = get_data($this->tbl_account ,array('select '=> ' distinct postcode, postdesc'))->result();
	    
//	   	debug($rs0);die;    
	    $data['table']     = '';
	    $data['option']    = '<option value="0"></option>';
	   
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

    	  //      $data['table'] .= '<td class="text-center">'.'</td>';
    	        $data['table'] .= '<td class="text-center">';   	  
    	        
    	 //       if($lock->lock == 0) {   
         //	        if($access['edit'])
         //	            $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r->id.'"><i class="fa fa-edit"></i></a>';
        //	        if($access['delete'])
        //	           $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r->id.'"><i class="fa fa-trash"></i></a>';
    	 //       }    	                
    	        $data['table'] .= '</td>';
    	        $data['table'] .= '</tr>';
    	//        $data['option'] .= '<option value="'.$r->id.'">'.$r->postdesc.'</option>';

    	        /* Join
    	        $arr   = array(
    	            'select'       => 'a.*',
    	            'where_array'  => array(
    	                'a.postcode'       =>$r->postcode,
    	                'b.id_cost_center' => '1'
    	            ),
    	            'join'         => $this->tbl_account_incharge.' b',
    	            'join_on'      => 'a.id = b.id_gl_account',
    	            'join type'    => 'LEFT ',
    	            'sort_by'          => 'a.acctmfg1',
    	        ); 
    	        
    	        */
    	        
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
    	        
    	  //      debug($rs1);die;
    
    	        $actual = 0 ;
    	        $total1 = 0 ;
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
    	        $total1thn = 0;
    	        $totalactual = 0;
    	        $totalestimate = 0;
    	        $totalbudget_yl = 0;
    	        
    	        $stotal1 = 0 ;
    	        $stotal2 = 0 ;
    	        $stotal3 = 0 ;
    	        $stotal4 = 0 ;
    	        $stotal5 = 0 ;
    	        $stotal6 = 0 ;
    	        $stotal7 = 0 ;
    	        $stotal8 = 0 ;
    	        $stotal9 = 0 ;
    	        $stotal10 = 0 ;
    	        $stotal11 = 0 ;
    	        $stotal12 = 0 ;
    	        $stotal1thn = 0;
    	        $stotalactual = 0;
    	        $stotalestimate = 0;
    	        $stotalbudget_yl = 0;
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
        	        
        	        if($data['user_id_group']>2){
        	            $arr_actual['where_array']['cost_center']  = $data['user_kode_team'];
        	            $arr_actual['where_array']['bisunit']  = $data['user_kode_divisi'];
        	        }
        	        
        	   	        
        	        if($divisi) {
        	            $arr_actual['where_array']['cost_center']  = $divisi;
        	        }
        	        
        	        if($subaccount) {
        	            $arr_actual['where_array']['sub_account']  = $subaccount;
        	        }
        	        
        	        $last_table_actual = $this->tbl_trial_balance. "_" .$current_year;
        	        $act   = get_data($last_table_actual,$arr_actual)->row();
        	        $actual   =  $act->jmlactual;
         	        $estimate = ($actual/6) * 12;
         	    //    $totalactual += $act->jmlactual;
         	    //    $totalestimate += ($act->jmlactual/6) * 12;
        	        
        	        // cari budget tahun lalu 
        	        $select_acc = 'id,gl_account  AS account, sum(total_budget ) as total_budget';
        	        $arr_acc    = array(
        	            'select'       => $select_acc,
        	            'where_array'  => array(
        	                'gl_account'  => $r1->acctmfg1,
        	                //          'status_alokasi' => 0,
        	            ),
        	            'group_by'     => 'gl_account',
        	            'sort_by'      => 'gl_account'
        	        );
        	        
        	        if($divisi) {
        	            $arr_acc['where_array']['cost_center']  = $divisi;
        	        }
        	      //  if($bisunit1)  {
        	      //      $arr_acc['where_in']['sub_account']  =  $prod_allowed;
        	     //   }
        	        
        	        if($subaccount) {
        	            $arr_acc['where_array']['sub_account']  = $subaccount;
        	        }
        	        
        	        $budget_lalu = 0;
        	        $last_table_budget = $this->tbl_lstbudget. "_" .$current_year;
        	        if(table_exists($this->tbl_lstbudget.'_'.$current_year)) {
        	            $tabel = $this->tbl_lstbudget . "_" . $current_year ;
        	        }
        	        
        	        $check_blalu               = get_data($last_table_budget,$arr_acc)->row();
        	        if($check_blalu){
         	            $budget_lalu   =  $check_blalu->total_budget;
        	        }
         	  //      debug($budget_lalu);die;
        	        // - sampe sini budget tahun lalu
        	        
        	        
        	        $select_acc = 'id,gl_account  AS account,B_01,B_02,B_03,B_04,B_05,B_06,B_07,B_08,B_09,B_10,B_11,B_12,total_budget';
        	        $arr_acc    = array(
        	            'select'       => $select_acc,
        	            'where_array'  => array(
        	                'gl_account'  => $r1->acctmfg1,
        	      //          'status_alokasi' => 0,
        	            )
        	        );
        	        
        	               	        
        	        if($kode_branch) {
        	            $arr_acc['where_array']['entity']  = $kode_branch;
        	        }
        	        
        	        if($divisi) {
        	            $arr_acc['where_array']['cost_center']  = $divisi;
        	        }
        	        
        	        if($subaccount) {
        	            $arr_acc['where_array']['sub_account']  = $subaccount;
        	        }else{
        	            $arr_acc['where_array']['sub_account']  = "";
        	        }
        	        
        	        if($username) {
        	            $arr_acc['where_array']['username']  = $username;
        	        }
        	        
        	        if($id_alokasi) {
        	            $arr_acc['where_array']['id_alokasi']  = $id_alokasi;
        	        }
        	        
        	     //   debug($arr_acc);die;
        	            	        
        	        
        	        $check               = get_data($this->tbl_lstbudget.'_'.$tahun_budget,$arr_acc)->row();
                    
        	        $stotal = 0;
        	        if ($check){
        	            $stotal1 += $check->B_01;
        	            $stotal2 += $check->B_02;
        	            $stotal3 += $check->B_03;
        	            $stotal4 += $check->B_04;
        	            $stotal5 += $check->B_05;
        	            $stotal6 += $check->B_06;
        	            $stotal7 += $check->B_07;
        	            $stotal8 += $check->B_08;
        	            $stotal9 += $check->B_09;
        	            $stotal10 += $check->B_10;
        	            $stotal11 += $check->B_11;
        	            $stotal12 += $check->B_12;
        	            $stotal1thn += $check->total_budget;
        	            
        	            $totalactual += $act->jmlactual;
        	            $totalestimate += ($act->jmlactual/6) * 12;
        	            $array_check[]=$r1->acctmfg1;

        	        }
        	        
        	        
        	        $data['table'] .= '<tr>';
           	        $data['table'] .= '<td class="text-blue" style="padding-left: 15px;">&nbsp&nbsp&nbsp&nbsp&nbsp '.$r1->acctmfg1.' - '.strtoupper($r1->acctname).' </div></td>';
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_01" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_01).'">'.number_format($check->B_01).'</div></td>';
        	            $total1 += $check->B_01;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_02" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_02).'">'.number_format($check->B_02).'</div></td>';
        	            $total2 += $check->B_02;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_03" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_03).'">'.number_format($check->B_03).'</div></td>';
        	            $total3 += $check->B_03;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_04" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_04).'">'.number_format($check->B_04).'</div></td>';
        	            $total4 += $check->B_04;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_05" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_05).'">'.number_format($check->B_05).'</div></td>';
        	            $total5 += $check->B_05;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_06" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_06).'">'.number_format($check->B_06).'</div></td>';
        	            $total6 += $check->B_06;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_07" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_07).'">'.number_format($check->B_07).'</div></td>';
        	            $total7 += $check->B_07;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_08" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_08).'">'.number_format($check->B_08).'</div></td>';
        	            $total8 += $check->B_08;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_09" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_09).'">'.number_format($check->B_09).'</div></td>';
        	            $total9 += $check->B_09;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_10" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_10).'">'.number_format($check->B_10).'</div></td>';
        	            $total10 += $check->B_10;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_11" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_11).'">'.number_format($check->B_11).'</div></td>';
        	            $total11 += $check->B_11;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: #ffd3c4;" style="min-height: 10px; width: 50px; overflow: hidden;" contenteditable="true" class="edit-value" data-name="B_12" data-id="'.$check->id.'" data-account ="'.$check->account.'" data-value="'.number_format($check->B_12).'">'.number_format($check->B_12).'</div></td>';
        	            $total12 += $check->B_12;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right text-blue">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: ;" style="min-height: 10px; width: 50px; overflow: hidden;" data-name="total_budget" data-id="'.$r1->id.'" data-value="'.number_format($check->total_budget).'">'.number_format($check->total_budget).'</div></td>';
        	            $total1thn += $check->total_budget;
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }
        	        
        	        $data['table'] .= '<td class="text-right text-blue">';
        	  //      if($check)  {
        	            $data['table'] .= '<div style="background: ;" style="min-height: 10px; width: 50px; overflow: hidden;" data-name="actual" data-id="" data-value="'.number_format($actual).'">'.number_format($actual).'</div></td>';
        	            $totalactual += $actual;
        	 //       }
        	 //       else {
        	            $data['table'] .= '</td>';
        	 //       }
        	        
        	        $data['table'] .= '<td class="text-right text-blue">';
        	 //       if($check)  {
        	            $data['table'] .= '<div style="background: ;" style="min-height: 10px; width: 50px; overflow: hidden;" data-name="estimate" data-id="'.$r1->id.'" data-value="'.number_format($estimate).'">'.number_format($estimate).'</div></td>';
        	            $totalestimate += $estimate;
        	//        }
        	 //       else {
        	            $data['table'] .= '</td>';
        	 //       }
        	        
        	       
        	        
        	        $data['table'] .= '<td class="text-right text-blue">';
        	  //      if($check)  {
        	            $data['table'] .= '<div style="background: ;" style="min-height: 10px; width: 50px; overflow: hidden;" data-name="last_budget" data-id="'.$r1->id.'" data-value="'.number_format($budget_lalu).'">'.number_format($budget_lalu).'</div></td>';
        	            $totalbudget_yl += $budget_lalu;
        	   //     }
        	  //      else {
        	            $data['table'] .= '</td>';
        	 //       }
        	        
        	        
        	        $data['table'] .= '<td class="text-right text-blue">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: ;" style="min-height: 10px; width: 50px; overflow: hidden;" data-name="over_bgt" data-id="'.$r1->id.'" data-value="'.number_format(0).'%">'.number_format(0).'%</div></td>';
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }

        	        $data['table'] .= '<td class="text-right text-blue">';
        	        if($check)  {
        	            $data['table'] .= '<div style="background: ;" style="min-height: 10px; width: 50px; overflow: hidden;" data-name="increase" data-id="'.$r1->id.'" data-value="'.number_format(0).'%">'.number_format(0).'%</div></td>';
        	        }
        	        else {
        	            $data['table'] .= '</td>';
        	        }


        	        
        	    //    $data['table'] .= '<td class="text-center text-blue">'.$r1->urutan.'</td>'; 

        	        

         
         	        
    	   //         $data['table'] .= '</td>';    	            
    	   //         $data['table'] .= '</tr>';
    	   //         $data['option'] .= '<option value="'.$r1->id.'" style="padding-left: 10px;">- '.strtoupper($r1->acctname).'</option>';        	        	
              	        
        	    }
        	    $data['table'] .= '<tr>';
        	    $data['table'] .= '<td class="bg-grey-2"><b>'.strtoupper(lang('lbl_subtotal')).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total1).'</b></td>';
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
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format(0).'%</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format(0).'%</b></td>';
	        }
	        
	        $select_acc = 'sum(B_01 ) as TB_01,
                                        sum(B_02 ) as TB_02, sum(B_03 ) as TB_03, sum(B_04 ) as TB_04,
                                        sum(B_05 ) as TB_05, sum(B_06 ) as TB_06, sum(B_07 ) as TB_07,
                                        sum(B_08 ) as TB_08, sum(B_09 ) as TB_09, sum(B_10 ) as TB_10,
                                        sum(B_11 ) as TB_11, sum(B_12 ) as TB_12, sum(total_budget ) as Ttotal_budget';
	        $arr_acc    = array(
	            'select'       => $select_acc,
	            'where_array'  => array(
	                'parent_id' => 0
	            )
	        );
	        
	        
	        if($kode_branch) {
	            $arr_acc['where_array']['entity']  = $kode_branch;
	        }
	        
	        if($divisi) {
	            $arr_acc['where_array']['cost_center']  = $divisi;
	        }
	        
	        if($subaccount) {
	            $arr_acc['where_array']['sub_account']  = $subaccount;
	        }else{
	            $arr_acc['where_array']['sub_account']  = "";
	        }
	        
	        if($username) {
	            $arr_acc['where_array']['username']  = $username;
	        }
	        
	        if($id_alokasi) {
	            $arr_acc['where_array']['id_alokasi']  = $id_alokasi;
	        }
	        
	        $checktotal               = get_data($this->tbl_lstbudget.'_'.$tahun_budget,$arr_acc)->row();
	        
	        $data['table'] .= '<tr>';
	        $data['table'] .= '<td class="bg-grey-2"><b>'.strtoupper(lang('lbl_total')).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_01).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_02).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_03).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_04).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_05).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_06).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_07).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_08).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_09).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_10).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_11).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->TB_12).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($checktotal->Ttotal_budget).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stotalactual).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stotalestimate).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($stotalbudget_yl).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format(0).'%</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format(0).'%</b></td>';
	    } else {
	        $data['table'] .= '<tr><td colspan="6">'.lang('lbl_data_not_found').'</td></tr>';
	    }
	    echo json_encode($data);
	}
	
	function edit_data() {
    
	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $tahun_budget = $dt['tahun_budget'];
	    
	           
	    $data 	= json_decode(post('json'),true);
	//    debug($data);die;   
	    foreach($data as $id => $record) {
	 

	//        $save = update_data($this->tbl_lstbudget.'_'.$tahun_budget,$record,array(
	//            'id'    => $id,
	//            'username'          => $n
	//        ));
	        
	        $save = update_data($this->tbl_lstbudget.'_'.$tahun_budget,$record,'id',$id);
	        if ($save) {
	            
	            $select_total = 'SUM(`B_01`+`B_02`+`B_03`+`B_04`+`B_05`+`B_06`+`B_07`+`B_08`+`B_09`+`B_10`+`B_11`+`B_12`) AS jml';
	            $arr_target    = array(
	                'select'       => $select_total,
	                'where_array'  => array(
	                    'id'    => $id,
	                ));
	            $target        = get_data($this->tbl_lstbudget.'_'.$tahun_budget,$arr_target)->row();
	            
	            $record['total_budget'] = $target->jml;
	            $save = update_data($this->tbl_lstbudget.'_'.$tahun_budget,$record,'id',$id);
	        }
	   }
	   
	   echo 'success';
	}
	
	
	function get_profile($username="",$tahun_budget="") {
	    $data          = $this->app_data(); 

	    $dt        = $this->session->userdata('dt');
	    $user_id   = $this->session->userdata('id');
	    $tahun_budget = $dt['tahun_budget'];
	    
	    if($username){
	        $username = $username;
	    }else {
	        $username = $dt['id_attr'];
	    }
	
	    $name_b      = get_data($this->tbl_user_atribute,array('where_array'=>array('id'=>$username)))->row();
        $username = $name_b->username;
        $tahun_budget = $name_b->tahun_budget;
        $id_alokasi = $name_b->id_alokasi;
        
	    $user      = get_data($this->tbl_user,array('where_array'=>array('username'=>$username)))->row_array();


	    $id = $user['id'];
	    $id_branch = $user['id_branch'];
 	    
//	    $arr   = array(
//	        'select'           => 'a.username,a.cost_center,a.tahun_budget,a.id_alokasi,
//             	 b.kode_divisi,b.kode_team,b.nama,c.nama_alokasi,d.keterangan',
//	        
//	        'multi_join'   => array(
//	            0      => array(
//	                'join'     => $this->tbl_user.' b',
//	                'on'       => 'a.username = b.username and a.cost_center = b.kode_team',
//	                'type'     => 'left '
//	            ),
//	            1      => array(
//	                'join'     => $this->tbl_alokasi.' c',
//	                'on'       => 'a.id_alokasi = c.id_alokasi',
//	                'type'     => 'left'
//	            ),
//	            2      => array(
//	                'join'     => $this->tbl_divisi.' d',
//	                'on'       => 'a.cost_center= d.noaccount',
//	                'type'     => 'left'
//	            )
//	        ),
	        
	        
//	    );
	    
	    $branch1      = get_data($this->tbl_m_branch,array('where_array'=>array('id'=>$id_branch)))->row_array();
	    $data['branch1'] = $branch1['kode_branch'];
	//    debug($branch1);die;
	    
	    $data['username'] = $name_b->username;
	    $data['nama'] = $user['nama'];
	    $data['bisunit'] = $user['kode_divisi'];
	    $data['cost_center'] = $name_b->cost_center;
	    $data['id_alokasi'] = $name_b->id_alokasi;
	    $data['tahun_budget'] = $tahun_budget;
	    
	    $id_trx    = array();
	    $trx   = get_data($this->tbl_user_act_account,array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$tahun_budget, 'id_alokasi'=>$id_alokasi)))->result();
	    foreach($trx as $t) {
	        $id_trx[] = $t->acctmfg1;
	    }
	    
	    $data['account'] = $id_trx;


	    $id_trx2    = array();
	    $id_trx2[]  = '';
	    $trx2   = get_data($this->tbl_user_prnalokasi,array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi)))->result();
	    foreach($trx2 as $t) {
	        $id_trx2[] = $t->cost_center;
	    }
	    
   //     $data['divisi']          = get_data($this->tbl_divisi,array('field_in'=>'noaccount','array_in'=>$data['kode_team'],'where_array'=>array('status'=>1)))->row();
	        
	    
	    $data['subaccount'] = $id_trx2;
	    echo json_encode($data);
	}
	
	
	function get_subaccount() {
	    $access            = $this->get_access();
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');
	    
	    $tahun_budget = $dt['tahun_budget'];
	    $user_group = $data['user_id_group'];
	  //  $username = $data['user_username'];
	    $username = post('username');
	    
	    $kode   =  post('cost_center');
	    $id_alokasi = post('id_alokasi');
	    
	    $id_trx2    = array();
	    $trx2   = get_data($this->tbl_user_prnalokasi,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi)))->result();
	    foreach($trx2 as $t) {
	        $id_trx2[] = $t->cost_center;
	    }
	    
	    
	    $data['subaccount'] = $id_trx2;
	    $subacc_allowed = $data['subaccount'];
	    
	//    $data = get_data($this->tbl_user_atribute. ' a', array('where_array'=>array('a.username'=>$username,'a.tahun_budget'=>$tahun_budget)))->row_array();
	    $data['id_alokasi'] = $id_alokasi;
	    
	    if ($data['id_alokasi'] == 5) {
	        $attr_detail = array(
	            'where_array'      => array(
	                'status'       =>1,
	                'parent_id'    =>0
	            )
	        );
	        
	        
	        $attr_detail['where_in']['subaccount_code']      = $subacc_allowed;
	        
	        
	        
	        
	        
	        //        $data  = get_data($this->tbl_subaccount,$attr_detail)))->result();
	        $data  = get_data($this->tbl_subaccount,$attr_detail)->result();
	        
	    }else {
	        $data  = get_data($this->tbl_subaccount,array('where_array'=>array('department'=>$kode,'status'=>1)))->result();
	        
	    }
	    
	  //  $data  = get_data($this->tbl_subaccount,array('where_array'=>array('department'=>$kode,'status'=>1)))->result();
	    echo '<option value=""></option>';
	    foreach($data as $b) {
	        echo '<option value="'.$b->subaccount_code.'">'.$b->subaccount_code.' : '.$b->subaccount_desc.'</option>';
	    }
	}
	
	function get_alocationtype(){
	    $access            = $this->get_access();
	    $data          = $this->app_data();
	    $dt        = $this->session->userdata('dt');

	    $tahun_budget = $dt['tahun_budget'];
	    $user_group = $data['user_id_group'];
	 //   $username = $data['user_username'];
	    $username = post('username');
	    
	    $kode   =  post('cost_center');
	    $id_alokasi = post('id_alokasi');
	    $id_trx2    = array();
	    if($kode) 
	        $trx2   = get_data($this->tbl_user_prnalokasi,array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi)))->result();
	        foreach($trx2 as $t) {
	            $id_trx2[] = $t->cost_center;
	        }
	        
	               
	        $data['subaccount'] = $id_trx2;
	        $subacc_allowed = $data['subaccount'];
	         
	    //    $data = get_data($this->tbl_user_atribute. ' a', array('where_array'=>array('a.username'=>$username,'a.tahun_budget'=>$tahun_budget)))->row_array();
	    //    $data['id_alokasi'] = $id_alokasi;
	        
	        if ($id_alokasi == 5) {
	            $attr_detail = array(
	                'where_array'      => array(
	                    'status'       =>1,
	                    'parent_id'    =>0
	                )
	            );
	            

	                $attr_detail['where_in']['subaccount_code']      = $subacc_allowed;
	            
	            
	      
	            
	   
	       //        $data  = get_data($this->tbl_subaccount,$attr_detail)))->result();
	               $data  = get_data($this->tbl_subaccount,$attr_detail)->result();
	       //        debug($data);die;
	        }else {
	            $data  = get_data($this->tbl_subaccount,array('where_array'=>array('department'=>$kode,'status'=>1)))->result();
	            
	        }
	        
	                    echo '<div class="item form-group">';
	                    echo '<label class="control-label col-md-2 col-sm-3 col-xs-12">';
	                    echo 'Product';
	                    echo '</label>';
	                    echo '<div class="col-md-9 col-sm-9 col-xs-12">';
	                    
	                    echo '<option value=""></option>';
	                    foreach($data as $b) {
	                        echo '<option value="'.$b->subaccount_code.'">'.$b->subaccount_code.' : '.$b->subaccount_desc. '       == ('. $b->prsn_aloc . '%)</option>';
	                    }
	                    
		}
	
	function get_department($id_alokasi="") {
	    $data          = $this->app_data();
	    
	    $dt        = $this->session->userdata('dt');
	    $data['id_alokasi'] = $dt['id_alokasi'];
	    $id_alokasi = $dt['id_alokasi'];
	 //   debug($data);die;
	    if($id_alokasi){
	        $id_alokasi = post('id_alokasi');
	    }
	        
	 //   debug($id_alokasi);die;
	    if($id_alokasi == 1 or $data['user_id_group'] <= 2) {
	       $department   = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    }else {
	        $department          = get_data($this->tbl_divisi,array('where_array'=>array('noaccount'=>$data['user_kode_team'],'status'=>1)))->result();
	    }
	        
	    if ($id_alokasi == 1 and $data['user_kode_divisi'] != 'COMMON'){
	        $department          = get_data($this->tbl_divisi,array('where_array'=>array('bisunit'=>$data['user_kode_divisi'],'status'=>1)))->result();
	    }
	    
	    echo '<option value=""></option>';
	    foreach($department as $b) {
	        echo '<option value="'.$b->noaccount.'">'.$b->noaccount.' : '.$b->keterangan.'</option>';
	    }
	}
	
	function get_branch($cost_center="") {
	    $data          = $this->app_data();
	    
	    $dt        = $this->session->userdata('dt');
	    $data['id_alokasi'] = $dt['id_alokasi'];
	    $cost_center = $data['user_kode_team'];
	    

	    if($cost_center){
	        $cost_center = post('cost_center');
	    }
	    
	    //    debug($cost_center);die;
	    $os = array("7710","7110","7810");
	    if(in_array($cost_center,$os) or $data['user_id_group'] <= 2) {
	        $branch   = get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
	    }else {
	        $branch          = get_data($this->tbl_m_branch,array('where_array'=>array('id'=>$data['user_id_branch'],'status'=>1)))->result();
	    }
	    
	    echo '<option value=""></option>';
	    foreach($branch as $b) {
	        echo '<option value="'.$b->kode_branch.'">'.$b->kode_branch.' : '.$b->branch_name.'</option>';
	    }
	    
	}
		
	function save() {
        $access             = $this->get_access();
        $id                 = post('id');
        $data               = input();
        
        $data['account']    = post('account');
        $data['sub_account']    = post('sub_account');
        $tahun_budget = $data['panel_tahun'];
        $tabel = $this->tbl_lstbudget. "_" .$tahun_budget;
        
        $bisunit  = get_data( $this->tbl_divisi , array('where_array'=>array('noaccount'=>$data['divisi'])))->row();
        $vbisunit = $bisunit->bisunit;

        unset($data['team']);
        unset($data['branch1']);
  //      debug($data['sub_account']);die;
        //tambahan
        $arr_gl_account  = array(
            'select'       => '*',
            'where_array'  => array(
                'username'  => $data['username'],
                'cost_center' => $data['divisi'],
                'entity' => $data['branch'],
                'sub_account' => $data['sub_account'],
                'id_alokasi' => $data['alokasi'],
                'bisunit' => $vbisunit
            ),
        );
        $arr_gl_account['where_not_in']['gl_account'] = $data['account'];
        $gl_not = get_data($tabel,$arr_gl_account)->result();
        
        foreach ($gl_not as $p) {
            $get_data = get_data( $tabel ,array('where_array'=>array('username'=>$data['username'],'id'=>$p->id)))->row();
        //    $get_data = get_data( $tabel ,array('where_array'=>array('id'=>$p->id)))->row();
            if(isset($get_data->id)){
                $delete     = delete_data( $tabel ,array('id',$get_data->id,'username'=>$data['username']));
            }  
        }
        
        //debug($id);die;
        //sampaisini
        $acc_allow    = array();
        $account_allow   = get_data($this->tbl_user_act_account ,array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$tahun_budget,'id_alokasi'=>$data['alokasi'],'acctmfg1 !='=>"")))->result();
        foreach($account_allow as $a) {
            $acc_allow[] = $a->acctmfg1;
        }
        

        
        
        if($data['username'] && $data['account']){
            
            foreach($acc_allow as $acc){
                $data2 = array(
                    'username'  => $data['username'],
                    'tahun_budget'   => $data['panel_tahun'],
                    'acctmfg1'  => $acc,
                    'cost_center' => $data['divisi'],
                    'entity' => $data['branch'],
                    'sub_account' => $data['sub_account'],
                    'id_alokasi' => $data['alokasi'],
                    'bisunit' => $vbisunit
                );
                
                $checkgl  = get_data( $this->tbl_account , array('where_array'=>array('acctmfg1'=>$acc)))->row();
                if (isset($checkgl->acctname) and !empty($checkgl->acctname))
                  //  debug($data['alokasi']);die;
                    if($data['alokasi'] == 5 and $data['sub_account'] =='') {
                        $this->returnJson(array('message'=>"Process Data Not Completed, please select product charge !" ,'status'=>'gagal'));
                        die;
                    }
                        
                    $dataacc = array(
                        'username'          => $data['username'],
                        'cost_center'       => $data['divisi'],
                        'id_alokasi'        => $data['alokasi'],
                        'gl_account'        => $acc,
                        'gl_description'    => $checkgl->acctname,
                        'entity'            => $data['branch'],
                        'sub_account'       => $data['sub_account'],
                        'id_alokasi'        => $data['alokasi'],
                        'bisunit' => $vbisunit
                    );
                    //   debug($dataacc);die;
                    $check  = get_data( $this->tbl_user_act_account , array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$tahun_budget,'acctmfg1'=>$acc)))->row();
                    if(isset($check->username))
                            
                        $check2 = get_data($tabel,array('where_array'=>array('username'=>$data['username'],'gl_account'=>$acc,'entity'=>$data['branch'],'cost_center'=>$data['divisi'],'sub_account'=>$data['sub_account'],'id_alokasi'=>$data['alokasi'])))->row();
                        if(!isset($check2->gl_account) || empty($check2->gl_account)) {
                                $save = insert_data($tabel,$dataacc);
                            };
                
            }
            
            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            
        }
	}

		
	function check_lock(){
	    $tbl   = $this->tbl_lstbudget . "_" .post('tahun');
	    $lock  = get_data($this->tbl_trx_lock,array('where_array'=>array('tabel'=>$tbl)))->row();
	    echo isset($lock->tabel) && $lock->lock == 0 ? 'unlock' : 'lock';	    
	}
	
	function alocation_process(){
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    
	    $access             = $this->get_access();
	    $data               = input();
	    $tahun_budget       = post('tahun_budget');
	    $branch             = post('branch');
	    $username           = post('username');
	    $divisi             = post('kode_divisi');
	    $sub_account        = post('sub_account');
	    
	 //   debug($sub_account );die;
	    if(empty($sub_account)) {
	        $dtalokasi       = get_data( $this->tbl_subaccount ,array('where_array'=>
	           array('department'=>$divisi,'status'=>1, 'prsn_aloc !=' =>0)))->result();  
	    }
	    
	//    debug($dtalokasi);die;
	    
	//    if( $dtalokasi['department'] &&  $dtalokasi['prsn_aloc']){
	    $tabel = $this->tbl_lstbudget. "_" .$tahun_budget;
	        foreach($dtalokasi as $dt1){
	            $databudget = get_data($tabel,array('where_array'=>array('username'=>$username,'entity'=>$branch,'cost_center'=>$divisi, 'parent_id' => 0)))->result();
	            foreach($databudget as $dt){
	                $val_awal = 0;
	                $prsnaloc = 0;
	                $alokasiawal = get_data($this->tbl_subaccount,array('where_array'=>array('subaccount_code'=>$dt1->subaccount_code,'parent_id'=>0)))->row();
	                if($alokasiawal){
	                    $val_awal = $alokasiawal->prsn_aloc;
	                }

	                $prsnaloc = ($dt1->prsn_aloc * ($val_awal /100));

	                   $data = array(
        	                'username'  => $dt->username,
        	                'parent_id' => $dt->id,
        	                'gl_account' => $dt->gl_account,
        	                'gl_description' => $dt->gl_description,
        	                'entity'   => $dt->entity,
        	                'cost_center'  => $dt->cost_center,
        	                'id_alokasi' => $dt->id_alokasi,
        	                'sub_account' => $dt1->subaccount_code,
	                       'prsn_alokasi' => $prsnaloc,
	                       'B_01' => ($prsnaloc/100) * $dt->B_01,
	                       'B_02' => ($prsnaloc/100) * $dt->B_02,
	                       'B_03' => ($prsnaloc/100) * $dt->B_03,
	                       'B_04' => ($prsnaloc/100) * $dt->B_04,
	                       'B_05' => ($prsnaloc/100) * $dt->B_05,
	                       'B_06' => ($prsnaloc/100) * $dt->B_06,
	                       'B_07' => ($prsnaloc/100) * $dt->B_07,
	                       'B_08' => ($prsnaloc/100) * $dt->B_08,
	                       'B_09' => ($prsnaloc/100) * $dt->B_09,
	                       'B_10' => ($prsnaloc/100) * $dt->B_10,
	                       'B_11' => ($prsnaloc/100) * $dt->B_11,
	                       'B_12' => ($prsnaloc/100) * $dt->B_12,
	                       'total_budget' => ($prsnaloc/100) * $dt->total_budget,
        	                'status_alokasi' => 1,
        	                
        	            );
        	            
         	                    
        	            $check2 = get_data($tabel,array('where_array'=>array('username'=>$username,'gl_account'=>$dt->gl_account,'entity'=>$dt->entity,'cost_center'=>$dt->cost_center,'sub_account'=>$dt1->subaccount_code)))->row();
        	                    if(empty($check2)) {
        	                        $save = insert_data($tabel,$data);
        	                    }else {
        	             //           debug($prsnaloc);die;
        	                        $save               = update_data($tabel,array(
         	                            'id_alokasi' => $dt->id_alokasi,        	           
        	                            'prsn_alokasi' => $prsnaloc,
        	                            'B_01' => ($prsnaloc/100) * $dt->B_01,
        	                            'B_02' => ($prsnaloc/100) * $dt->B_02,
        	                            'B_03' => ($prsnaloc/100) * $dt->B_03,
        	                            'B_04' => ($prsnaloc/100) * $dt->B_04,
        	                            'B_05' => ($prsnaloc/100) * $dt->B_05,
        	                            'B_06' => ($prsnaloc/100) * $dt->B_06,
        	                            'B_07' => ($prsnaloc/100) * $dt->B_07,
        	                            'B_08' => ($prsnaloc/100) * $dt->B_08,
        	                            'B_09' => ($prsnaloc/100) * $dt->B_09,
        	                            'B_10' => ($prsnaloc/100) * $dt->B_10,
        	                            'B_11' => ($prsnaloc/100) * $dt->B_11,
        	                            'B_12' => ($prsnaloc/100) * $dt->B_12,
        	                            'total_budget' => ($prsnaloc/100) * $dt->total_budget,
        	                            'status_alokasi' => 1),                                    
        	                            array(
            	                        'username'          => $username,
            	                        'gl_account'        => $dt->gl_account,
            	                        'entity'            => $dt->entity,
            	                        'cost_center'       => $dt->cost_center,
            	                        'sub_account'       => $dt1->subaccount_code  
            	                    ));
        	                        
        	                    }
        	                    
	            }
        	                    
        	 }
        	 if($save){
	               $this->returnJson(array('message'=>lang('msg_data_has_been_alocated'),'status'=>'ok'));
        	 }
	//    }

	}
	
	function import() {
	    ini_set('memory_limit', '-1');
	    ini_set('max_execution_time', 0);
	    $file           = post('file');
	    $delimiter      = post('delimiter');
	    $overwite       = post('overwrite');
	    $fl             = basename($file);
	    $exp_fl1        = explode('__', $fl);
	    $exp_fl2        = explode('.', $exp_fl1[1]);
	    $error['name']  = $exp_fl2[0];
	    $jml = 0;
	    $update = 0;
	    
	    $dt        = $this->session->userdata('dt');
     //   debug($dt);die;
        
	    
	    $import_department    = post('import_department');
	    $import_charge    = post('import_charge');
	    $import_branch    = post('import_branch');
	    $import_alokasi    = post('import_alokasi');
	    $tahun_budget  = $dt['tahun_budget'];
	    
	    if($import_alokasi == 5 && empty($import_charge)) {
	        $this->returnJson(array('message'=>'Alokasi Produk harus menyertakan charge produknya','status'=>'ok'));
	        die ;
	    }
	    	    
	    if($file) {
	        $file  = fopen($file, 'r');
	        $last_update    = date('Y-m-d H:i:s');
	        $login_id       = $this->session->userdata('id');
	        $login_user     = get_data($this->tbl_user,array('where_array'=>array('id'=>$login_id)))->row();
	        $i=1;
	        $x = array();
	        while (!feof($file) ) {
	            $data   = fgetcsv($file, 1024, $delimiter);
	   //         if(count($data) == 17) {
	   //             $nip            = (strlen(trim($data[0]," ")) <= 6) ? sprintf('%06d',trim($data[0]," ")) : trim($data[0]," ");
	            $nip            = trim($data[0]," ");
	            
	                $y = explode(' ',$nip);

	                if(count($y)>0){
    	                $arr   = array(
    	                    'select'           => 'acctmfg1',
    	                    'where_array'      => array(
    	                        'status'    => 1,
    	                    )
    	                );
    	                
    	                $arr['where_in']['acctmfg1']      = $y;
    	                

    	                $gl_account        = get_data($this->tbl_account,$arr)->row();
    	                $a = 0;
    	                if(isset($gl_account->acctmfg1)){
    	               //     debug($gl_account->acctmfg1);die;
    	                    $check_akses  = get_data($this->tbl_user_act_account,array(
    	                        'where_array'=>array(
    	                            'acctmfg1'                => $gl_account->acctmfg1,
    	                            'tahun_budget'            => $tahun_budget,
    	                            'username'                => $login_user->username,
    	                            'id_alokasi'              => $import_alokasi
    	                        )
    	                    ))->row();
    	                    
    	                    if(isset($check_akses->username)) {
    	                    
        	                    $login_id       = $this->session->userdata('id');
        	                    $login_user     = get_data($this->tbl_user,array('where_array'=>array('id'=>$login_id)))->row();
        	                    $bisunit        = get_data($this->tbl_divisi,array('where_array'=>array('noaccount'=>$import_department)))->row();
        	                    
        	                    $gl_account     = $gl_account->acctmfg1;
        	                    $account1       = get_data($this->tbl_account,array('where_array'=>array('acctmfg1'=>$gl_account)))->row();
        	                    $account        = get_data($this->tbl_lstbudget . '_' . $tahun_budget ,array('where_array'=>array('gl_account'=>$gl_account)))->row();
        	                    
        	                    $account       = new stdClass();
        	                    $account->acctmfg1  = $gl_account;
        	                    $account->acctname  = $account1->acctname;
        	                    $account->B_01  = trim($data[1]," ");
        	                    $account->B_02  = trim($data[2]," ");
        	                    $account->B_03  = trim($data[3]," ");
        	                    $account->B_04  = trim($data[4]," ");
        	                    $account->B_05  = trim($data[5]," ");
        	                    $account->B_06  = trim($data[6]," ");
        	                    $account->B_07  = trim($data[7]," ");
        	                    $account->B_08  = trim($data[8]," ");
        	                    $account->B_09  = trim($data[9]," ");
        	                    $account->B_10  = trim($data[10]," ");
        	                    $account->B_11  = trim($data[11]," ");
        	                    $account->B_12  = trim($data[12]," ");
        	                    
        	                    $total_budget = 0;
        	                    $total_budget = str_replace(',','',$account->B_01)+str_replace(',','',$account->B_02)+str_replace(',','',$account->B_03)+str_replace(',','',$account->B_04)+
        	                                    str_replace(',','',$account->B_05)+str_replace(',','',$account->B_06)+str_replace(',','',$account->B_07)+str_replace(',','',$account->B_08)+
        	                                    str_replace(',','',$account->B_09)+str_replace(',','',$account->B_10)+str_replace(',','',$account->B_11)+str_replace(',','',$account->B_12);
        	                    $record = array(
        	                        'username'        => $login_user->username, 
        	                        'gl_account'      => $account->acctmfg1,
        	                        'gl_description'  => $account->acctname,
        	                        'entity'          => $import_branch,
        	                        'cost_center'     => $import_department,
        	                        'id_alokasi'      => $import_alokasi,
        	                        'sub_account'     => $import_charge,
        	                        'bisunit'         => $bisunit->bisunit, 
        	                        'B_01'            => str_replace(',','',$account->B_01),
        	                        'B_02'            => str_replace(',','',$account->B_02),
        	                        'B_03'            => str_replace(',','',$account->B_03),
        	                        'B_04'            => str_replace(',','',$account->B_04),
        	                        'B_05'            => str_replace(',','',$account->B_05),
        	                        'B_06'            => str_replace(',','',$account->B_06),
        	                        'B_07'            => str_replace(',','',$account->B_07),
        	                        'B_08'            => str_replace(',','',$account->B_08),
        	                        'B_09'            => str_replace(',','',$account->B_09),
        	                        'B_10'            => str_replace(',','',$account->B_10),
        	                        'B_11'            => str_replace(',','',$account->B_11),
        	                        'B_12'            => str_replace(',','',$account->B_12),
        	                        'total_budget'    => str_replace(',','',$total_budget),
        	                    );
        	                    
        	                    
        	                    $check  = get_data($this->tbl_lstbudget.'_'.$tahun_budget,array(
        	                        'where_array'=>array(
        	                            'gl_account'                => $record['gl_account'],
        	                            'entity'                    => $record['entity'],
        	                            'cost_center'               => $record['cost_center'],
        	                            'id_alokasi'                => $record['id_alokasi'],
        	                            'sub_account'               => $record['sub_account'],
        	                            'bisunit'                   => $record['bisunit']
        	                            
        	                        )
        	                    ))->row();
        	                    
        	                    
        	                    
        	                    if(empty($check->id)) {
        	                        $save = insert_data($this->tbl_lstbudget .'_'. $tahun_budget,$record);
        	                        if($save)
        	                            $jml += 1;
        	                    } else {
        	                        $overwrite = update_data($this->tbl_lstbudget .'_'. $tahun_budget,$record,array('id'=>$check->id));
        	                        if($overwrite)
        	                                $update += 1;
        	                    }
        	                    
        	                    $x[] =  $record['gl_account'] ;
           	                    $a++;
    	                    }
     	                }	                
	                }
          //      debug($x);die;
	            $i++;

	        }
	        if(isset($overwrite) && $overwrite)
	            $this->returnJson(array('status'=>'ok','message'=>$jml.' '.lang('msg_data_has_been_saved').', '.$update.' '.lang('msg_data_has_been_updated')));
	            else
	                $this->returnJson(array('status'=>'ok','message'=>$jml.' '.lang('msg_data_has_been_saved')));
	                
	       // debug($x);die;


	    } else
	        $this->returnJson(array('status'=>'error','message'=>lang('lbl_file_not_uploaded')));
	}
			
}