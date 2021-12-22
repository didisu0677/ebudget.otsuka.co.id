<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class set_budget extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    
	    $data['css']               = 'templates/css/bootstrap-datepicker.min.css';
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/bootstrap-datepicker.min.js',
	        'templates/js/applications/budget/set_budget.js'
	    );
	    
	    
	    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun'))->result();
	    
	    if(count($data['id_branch']) == 0) {
	        $data['branch']= get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
	    }
	    else {
	        $data['branch']          = get_data($this->tbl_m_branch,array('field_in'=>'id','array_in'=>$data['id_branch'],'where_array'=>array('status'=>1)))->result();
	    }
	    
	        
	    if(count($data['kode_team']) == 0) {
	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    }
	    else {
//	        $data['divisi']        = get_data($this->tbl_divisi,array('where_array'=>array('noaccount'=>$kode_divisi,'status'=>1)))->result();
	        $data['divisi']          = get_data($this->tbl_divisi,array('field_in'=>'noaccount','array_in'=>$data['kode_team'],'where_array'=>array('status'=>1)))->result();
	        
	    }

	    
	    
	    $data['gl_account']          = get_data($this->tbl_account,array('where_array'=>array('status'=>1),
	        'sort_by' => 'acctname',
	    )) ->result();
	    	        
	    view(':budget/set_budget/content',$data,$data['access']['view']);
	}
	
	function data($tahun="",$kode_branch="",$kode_divisi="") {
	    $access            = $this->get_access();
        
    
//	    $tahun = '2017';
	    if(post('tahun')) {
	        //	        $tahun    = explode(',',post(tahun));
	        $data['tahun'] =  post(tahun);
	    }
	    
	    //debug($data['tahun']);die;
	    //	   $this->session->set_userdata('dt',$dt);
	    
	    $attr_detail = array(
	        'where_array'      => array(
	            'parent_id'       => 0
	        ),
	        'sort_by'          => 'urutan'
	    );    
	    

	    if($kode_branch) {
	        $attr_detail['where_array']['entity']  = $kode_branch;
	    }
	    
	    if($kode_divisi) {
	        $attr_detail['where_array']['cost_center']  = $kode_divisi;
	    }

	    $rs0               = get_data($this->tbl_budget . "_" .$tahun,$attr_detail)->result();
	   	    
	    $data['table']     = '';
	    $data['option']    = '<option value="0"></option>';
	    
	    $total01 = 0;
	    $total02 = 0;
	    $total03 = 0;
	    $total04 = 0;
	    $total05 = 0;
	    $total06 = 0;
	    $total07 = 0;
	    $total08 = 0;
	    $total09 = 0;
	    $total10 = 0;
	    $total11 = 0;
	    $total12 = 0;
        $totalytd = 0;
        $totalest = 0;
        $totalbgt = 0;
        $totalover = 0;
        $totalincr = 0;
	    if(count($rs0) > 0) {
	        foreach($rs0 as $r) {
    	        $data['table'] .= '<tr>';
    	        $data['table'] .= '<td><input type="checkbox" name="id[]" value="'.$r->id.'" class="chk" /></td>';
    	        $data['table'] .= '<td>'.$r->item_name.'</td>';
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
    	        $data['table'] .= '<td class="text-center">'.'</td>';
    	        $data['table'] .= '<td class="text-center">';   	        
    	        $data['table'] .= '</td>';
    	        $data['table'] .= '</tr>';
    	        $data['option'] .= '<option value="'.$r->id.'">'.$r->item_name.'</option>';

    	        
    	        $attr_detail = array(
    	            'where_array'      => array(
    	                'parent_id'       =>$r->id
    	            ),
    	            'sort_by'          => 'urutan'
    	        );
    	        
    	        if($kode_branch) {
    	           $attr_detail['where_array']['entity']  = $kode_branch;
    	        }
    	        
    	        if($kode_divisi) {
    	           $attr_detail['where_array']['cost_center']  = $kode_divisi;
    	        }
    	        
    	        $rs1               = get_data($this->tbl_budget. "_" .$tahun,$attr_detail)->result();    	        
    	        $subtotal01 = 0;
    	        $subtotal02 = 0;
    	        $subtotal03 = 0;
    	        $subtotal04 = 0;
    	        $subtotal05 = 0;
    	        $subtotal06 = 0;
    	        $subtotal07 = 0;
    	        $subtotal08 = 0;
    	        $subtotal09 = 0;
    	        $subtotal10 = 0;
    	        $subtotal11 = 0;
    	        $subtotal12 = 0;
    	        $subtotalytd = 0;
    	        $subtotalest = 0;
    	        $subtotalbgt = 0;
    	        $subtotalover = 0;
    	        $subtotalincr = 0;
    	        
        	    foreach ($rs1 as $r1) {
        	        $subtotal01 += $r1->B_01;
        	        $subtotal02 += $r1->B_02;
        	        $subtotal03 += $r1->B_03;
        	        $subtotal04 += $r1->B_04;
        	        $subtotal05 += $r1->B_05;
        	        $subtotal06 += $r1->B_06;
        	        $subtotal07 += $r1->B_07;
        	        $subtotal08 += $r1->B_08;
        	        $subtotal09 += $r1->B_09;
        	        $subtotal10 += $r1->B_10;
        	        $subtotal11 += $r1->B_11;
        	        $subtotal12 += $r1->B_12;
        	       
        	        $data['table'] .= '<tr>';
        	        $data['table'] .= '<td class="text-blue"><input type="checkbox" item_name="id[]" value="'.$r1->id.'" class="chk" /></td>';
        	        $data['table'] .= '<td class="text-blue" style="padding-left: 15px;">- '.$r1->item_name.'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.$subtotalytd.'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.$subtotalytd.'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.$subtotalytd.'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.$subtotalytd.'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.$subtotalytd.'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_01).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_02).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_03).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_04).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_05).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_06).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_07).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_08).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_09).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_10).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_11).'</td>';
        	        $data['table'] .= '<td class="text-blue text-right">'.number_format($r1->B_12).'</td>';
        	        $data['table'] .= '<td class="text-center text-blue">'.$r1->urutan.'</td>';
         	        $data['table'] .= '<td class="text-center">';
        	        if($access['edit'])
    	                $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r1->id.'"><i class="fa fa-edit"></i></a>';
    	            if($access['delete'])
    	                $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r1->id.'"><i class="fa fa-trash"></i></a>';

    	            $data['table'] .= '</td>';    	            
    	            $data['table'] .= '</tr>';
        	        $data['option'] .= '<option value="'.$r1->id.'" style="padding-left: 10px;">- '.$r1->item_name.'</option>';        	        	
              	        
        	        $attr_detail = array(
        	            'where_array'      => array(
        	                'parent_id'       =>$r1->id
        	            ),
        	            'sort_by'          => 'urutan'
        	        );
        	        
        	        if($kode_branch) {
        	           $attr_detail['where_array']['entity']  = $kode_branch;
        	        }
        	        
        	        if($kode_divisi) {
        	           $attr_detail['where_array']['cost_center']  = $kode_divisi;
        	        }
        	        
        	        $rs2               = get_data($this->tbl_budget. "_" .$tahun,$attr_detail)->result();  
        	       
        	        foreach ($rs2 as $r2) {
            	        $data['table'] .= '<tr>';
            	        $data['table'] .= '<td class="text-red"><input type="checkbox" name="id[]" value="'.$r2->id.'" class="chk" /></td>';
            	        $data['table'] .= '<td class="text-red" style="padding-left: 30px;">- '.$r2->item_name.'</td>';
            	        $data['table'] .= '<td class="text-red">'.$subtotalytd.'</td>';
            	        $data['table'] .= '<td class="text-red">'.$subtotalytd.'</td>';
            	        $data['table'] .= '<td class="text-red">'.$subtotalytd.'</td>';
            	        $data['table'] .= '<td class="text-red">'.$subtotalytd.'</td>';
            	        $data['table'] .= '<td class="text-red">'.$subtotalytd.'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_01).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_02).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_03).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_04).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_05).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_06).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_07).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_08).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_09).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_10).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_11).'</td>';
            	        $data['table'] .= '<td class="text-red">'.number_format($r2->B_12).'</td>';
            	        $data['table'] .= '<td class="text-center text-red">'.$r2->urutan.'</td>';
            	        $data['table'] .= '<td class="text-center">';
            	        if($access['edit'])
    	                    $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r2->id.'"><i class="fa fa-edit"></i></a>';
    	                if($access['delete'])
    	                    $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r2->id.'"><i class="fa fa-trash"></i></a>';
            	        $data['table'] .= '</td>';
            	        $data['table'] .= '</tr>';
            	    }
            	    $total01 += $r1->B_01;
            	    $total02 += $r1->B_02;
            	    $total03 += $r1->B_03;
            	    $total04 += $r1->B_04;
            	    $total05 += $r1->B_05;
            	    $total06 += $r1->B_06;
            	    $total07 += $r1->B_07;
            	    $total08 += $r1->B_08;
            	    $total09 += $r1->B_09;
            	    $total10 += $r1->B_10;
            	    $total11 += $r1->B_11;
            	    $total12 += $r1->B_12;
        	    }

        	    $data['table'] .= '<tr>';
        	    $data['table'] .= '<td>';
        	    $data['table'] .= '<td class="bg-grey-2"><b>'.strtoupper(lang('lbl_subtotal')).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$subtotalytd.'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$subtotalytd.'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$subtotalytd.'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$subtotalytd.'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$subtotalytd.'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal01).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal02).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal03).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal04).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal05).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal06).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal07).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal08).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal09).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal10).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal11).'</b></td>';
        	    $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($subtotal12).'</b></td>';
	        }
	        
	        $data['table'] .= '<tr>';
	        $data['table'] .= '<td>';
	        $data['table'] .= '<td class="bg-grey-2"><b>'.strtoupper(lang('lbl_total')).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$totalytd.'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$totalytd.'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$totalytd.'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$totalytd.'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.$totalytd.'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total01).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total02).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total03).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total04).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total05).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total06).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total07).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total08).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total09).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total10).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total11).'</b></td>';
	        $data['table'] .= '<td class="bg-grey-2 text-right"><b>'.number_format($total12).'</b></td>';
	    } else {
	        $data['table'] .= '<tr><td colspan="6">'.lang('lbl_data_not_found').'</td></tr>';
	    }
	    echo json_encode($data);
	}
	
	function get_data() {
	    $id    = post('id');
	    $data  = get_data($this->tbl_budget. "_" .post('tahun'),array('where_array'=>array('id'=>$id)))->row();
     //   debug($data);die;
	 //   $data['noaccount']  = get_data($this->tbl_user,array('where_array'=>array('id'=>163)))->row();
	    echo json_encode($data);
	}
	
	
	function get_accountname(){
	    $kode_account   = post('kode');
        $record    = get_data($this->tbl_account,array('where_array'=>array('acctmfg1'=>$kode_account)))->result();
 //       debug($record);die;
 //       echo '<div class="item form-group">';
 //       echo '<label class="control-label col-md-2 col-sm-3 col-xs-12">';
 //       echo lang('lbl_team');
 //       echo '</label>';
 //       echo '<div class="col-md-10 col-sm-10 col-xs-12">';
        foreach ($record as $r) {
            
            echo '<div class="item form-group">';
            echo '<label class="control-label col-md-2 col-sm-3 col-xs-12">';
            echo lang('lbl_budget_item');
            echo '</label>';
            echo '<div class="col-md-10 col-sm-10 col-xs-12">';
            echo '<input type = "" id ="item_name" class="form-control col-md-7 col-xs-12" type="" type="text" name="item_name1" value="'.$r->acctname.'" />';
        //    echo '</div>';
        }

        
        echo '</div>';
        echo '</div>';
                
//        debug($data);die;
//        echo json_encode($data);
	   }	
	
	   
   
	function save() {
        $access             = $this->get_access();
        $id                 = post('id');
        $data               = input();
           
/*        $data = array(
            'id'                 => post('id'),
            'gl_account'         => post('gl_account'),
            'gl_description'     => post('gl_description'),
            'entity'             => post('entity2'),
            'cost_center'        => post('cost_center2'),
            'item_name'          => post('item_name'),
            'item_name1'         => post('item_name1'),
            'tahun_budget'       => post('tahun_budget'),
            'B_01'              => post('B_01'),
            'B_02'              => post('B_02'),
            'B_03'              => post('B_03'),
            'B_04'              => post('B_04'),
            'B_05'              => post('B_05'),
            'B_06'              => post('B_06'),
            'B_07'              => post('B_07'),
            'B_08'              => post('B_08'),
            'B_09'              => post('B_09'),
            'B_10'              => post('B_10'),
            'B_11'              => post('B_11'),
            'B_12'              => post('B_12'),
            'urutan'            => post('urutan'),
            'status'            => post('status'),         
        );   */       
        
        $tahun = $data['tahun_budget'];
               
  //      debug($data);
  //      die;     
        if($data['item_name'] && $data['gl_account']){
            $acctname = get_data( $this->tbl_account ,array('where_array'=>array('acctmfg1'=>$data['gl_account'])))->row();
            $data['gl_description']   = $acctname -> acctname ;
            
            $cek = get_data( $this->tbl_budget. "_" .$tahun ,array('where_array'=>array('gl_account'=>$data['gl_account']
                ,'parent_id' =>0)))->row();
            
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                $data['entity'] = post('entity');
                $data['cost_center'] = post('cost_center');
                $save = update_data( $this->tbl_budget. "_" .$tahun, $data , 'id' , $id );
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                   
                if(empty($cek->gl_account)) {
                    $data['item_name'] = $data['gl_description'] ;
                    $save   = insert_data( $this->tbl_budget . "_" .$tahun, $data);
                    $id     = $save;
                } else {
                    $cekparent_id = get_data( $this->tbl_budget. "_" .$tahun ,array('where_array'=>array('gl_account'=>$data['gl_account'])))->row();
                    if(isset($cekparent_id->id)) {
                        $data['parent_id'] = $cekparent_id->id ;
                        $save   = insert_data( $this->tbl_budget . "_" .$tahun, $data);
                        $id     = $save;
                    } else {
                        $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                        exit;
                    }
                    
                }
                
            }
            if($save) {
                if($data['parent_id'] == 0)
                    $data2['level1'] = $id;
                else {
                    $parent = get_data($this->tbl_budget. "_" .$tahun,array('where_array'=>array('id'=>$data['parent_id'])))->row();
                    if($parent->level2) {
                        $data2['level1'] = $parent->level1;
                        $data2['level2'] = $parent->level2;
                        $data2['level3'] = $id;
                    } else {
                        $data2['level1'] = $parent->level1;
                        $data2['level2'] = $id;
                    }
                }
                update_data($this->tbl_budget. "_" .$tahun,$data2,'id',$id);
            }
            if($save)
                $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            else
                $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
	}

	
	function delete(){
	    $id        = post('id');
	    $access    = $this->get_access();
	    if($access['delete']){
	        $id_u   = explode(',',$id);
	        if(count($id_u) == 1){
	            $get_data = get_data( $this->tbl_budget. "_" .post('tahun') ,array('where_array'=>array('id'=>$id)))->row();
	            if(isset($get_data->id)){
	                delete_data( $this->tbl_budget. "_" .post('tahun') ,'id',$get_data->id);
	                delete_data( $this->tbl_budget. "_" .post('tahun') ,'level1',$get_data->id);
	                delete_data( $this->tbl_budget. "_" .post('tahun') ,'level2',$get_data->id);
	                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	            }else
	                $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
	        }else{
	            foreach($id_u as $i){
	                $get_data = get_data( $this->tbl_budget. "_" .post('tahun') ,array('where_array'=>array('id'=>$i)))->row();
	                if(isset($get_data->id)){
	                    delete_data( $this->tbl_budget. "_" .post('tahun') ,'id',$get_data->id);
	                    delete_data( $this->tbl_budget. "_" .post('tahun') ,'level1',$get_data->id);
	                    delete_data( $this->tbl_budget. "_" .post('tahun') ,'level2',$get_data->id);
	                }
	            }
	            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}
}