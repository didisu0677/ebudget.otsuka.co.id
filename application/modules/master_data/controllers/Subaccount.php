<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Subaccount extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/applications/master_data/subaccount.js'
	    );
	    $data['datatable']         = 'master_data/subaccount/data';
	    $data['multiple_delete']   = true;
	    
	    
	    view(':master_data/subaccount/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access    = $this->get_access();
	    $this->datatables->select('id,subaccount_code,subaccount_desc,prsn_aloc,bisunit,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
        ->from($this->tbl_subaccount)
	    ->where('parent_id',0);
	    
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	//    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){	
		$id                = post('id');
		$data              = get_data( $this->tbl_subaccount ,array('where_array'=>array('id'=>$id)))->row_array();
				
		$sql       = 'SELECT `kode_proses` AS `nip`, `nama` AS `nama` FROM `'.$this->tbl_m_prosesalokasi.'` order by `kode_proses`';
		$employee  = db_query($sql)->result();
		
		//    debug($sql);die;
		
		$data['qty']         = $data['prsn_aloc'];	    
		$data['employee']    = '<option value=""></option>';
		foreach($employee as $e) {
		    $data['employee'] .= '<option value="'.$e->nip.'">'.$e->nip.' : '.$e->nama.'</option>';
		}
		
		
		$data['detail']      = get_data($this->tbl_subaccount,array('select'=>'department as nip, prsn_aloc as qty','where_array'=>array('parent_id'=>$id)))->result();
//		debug($data['detail']);die;
		$this->returnJson($data);	
	}
	
	function view() {
	    $data   = $this->app_data();
	    $id     = (get('i')) ? get('i') : 0;

	    $data              = get_data( $this->tbl_subaccount ,array('where_array'=>array('id'=>$id)))->row_array();
	    
	    $sql       = 'SELECT `noaccount` AS `nip`, `keterangan` AS `nama` FROM `'.$this->tbl_divisi.'`';
	    $employee  = db_query($sql)->result();
	    
	    //    debug($sql);die;
	    
	    $data['employee']    = '<option value=""></option>';
	    foreach($employee as $e) {
	        $data['employee'] .= '<option value="'.$e->nip.'">'.$e->nip.' : '.$e->nama.'</option>';
	    }
	    
	    $this->returnJson($data);	
	    view('master_data/pricelist/view',$data,true);
	}
	
    function save(){
       $access             = $this->get_access();
       $id                 = post('id');
       $data               = input();
       $departement        = post('nip');
       $prsn_aloc          = post('jml');
       $data['parent_id']  = $id;
       
        if($data['subaccount_code'] && $data['subaccount_desc']){
        	$check = get_data( $this->tbl_subaccount ,array('where_array'=>array('id'=>$id)))->row();
        	if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                
              
               unset($data['parent_id']);
               unset($data['department']);

               $save = update_data( $this->tbl_subaccount ,$data,array('id'=>$id,'department'=>""));
                
               $data['parent_id']  = $id;
                foreach($departement as $i => $n) {
                    $data['department'] = $n;
                    $check  = get_data($this->tbl_subaccount,array('where_array'=>array('parent_id'=>$id,'department'=>$n)))->row();
                    if(isset($check->department)) {
                        $data['prsn_aloc']   = $prsn_aloc[$i]; //+ $check->prsn_aloc;
                        $save = update_data($this->tbl_subaccount,$data,array(
                            'parent_id'    => $id,
                            'department'          => $n
                        ));
                        
                    } else {
                        $data['prsn_aloc']   = $prsn_aloc[$i];
                        $data['department']   = $n;
                        $save = insert_data($this->tbl_subaccount,$data);
                    }
                }

               
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }                
                if($check){
                    $this->returnJson(array('message'=>lang('msg_code_has_been_used'),'status'=>'error'));
                    die;
                }
                $data['department']   = '';
                $data['parent_id']    = 0 ;
                $save                   = insert_data( $this->tbl_subaccount ,$data);
                
            }
            if($save){
                #total_alokasi
                $arr_sql    = array(
                    'select'        => 'department, sum(prsn_aloc) as jumlah',
                    'where_array'	=> array('department !=' => ""),
                    'group_by'		=> 'department',
                );
                
                $data1	= get_data($this->tbl_subaccount,$arr_sql)->result();
                
                foreach($data1 as $c) {
                    $save               = update_data($this->tbl_m_prosesalokasi,array(
                        'total_alokasi'           => $c->jumlah,
                    ),
                        array(
                            'kode_proses'       => $c->department,
                        ));
                }
                
                #relokasi query
                $arr_sql    = array(
                    'select'        => 'bisunit, sum(prsn_aloc) as jumlah',
                    'where_array'	=> array('parent_id =' => ""),
                    'group_by'		=> 'bisunit',
                );
                
                $data1	= get_data($this->tbl_subaccount,$arr_sql)->result();
                
                foreach($data1 as $c) {
                    $bisunit = $c->bisunit;
                    $kode_proses = "";
                    switch ($bisunit) {
                        case "CI":
                            $kode_proses = 'A01';
                            break;
                        case "TM":
                            $kode_proses = 'A02';
                            break;
                        case "MD":
                            $kode_proses = 'A05';
                            break;
                        case "EXPORT":
                            $kode_proses = 'A06';
                            break;    
                    }
                    
                    $save               = update_data($this->tbl_m_prosesalokasi,array(
                        'total_alokasi'           => $c->jumlah,
                    ),
                        array(
                            'kode_proses'       => $kode_proses,
                        ));
                }
                
                
            	$this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            }else
            	$this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
    	
    }
    
     
    function delete(){
        $id       = post('id');
        $access     = $this->get_access();
        if($access['delete']){
            $kode_u   = explode(',',$id);
            if(count($kode_u) == 1){
                $get_data = get_data( $this->tbl_subaccount ,array('where_array'=>array('id'=>$id)))->row();
                if(isset($get_data->id)){
                    $delete = delete_data( $this->tbl_subaccount ,'id',$get_data->id);
                    $delete     = delete_data( $this->tbl_subaccount ,'parent_id',$get_data->id);
        			$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($kode_u as $i){
                    $get_data = get_data( $this->tbl_subaccount ,array('where_array'=>array('id'=>$i)))->row();
                    if(isset($get_data->id)){
                        $delete     = delete_data( $this->tbl_subaccount ,'id',$get_data->id);
                        $delete     = delete_data( $this->tbl_subaccount ,'parent_id',$get_data->id);
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}