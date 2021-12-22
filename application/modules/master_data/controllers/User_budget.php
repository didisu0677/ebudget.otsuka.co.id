<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_budget extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    
	    $data['css']               = array(
	        'templates/css/select2.min.css'
	    );
	    
	    $data['js']                = array(
	        'templates/js/select2.min.js',
	        'templates/js/applications/master_data/user_budget.js'
	    );
	    
	    
	    $idgrup               = array(
	        1,2,16
	    );
	    
	    $data['datatable']         = 'master_data/user_budget/data';
	    $data['user_budget']       = get_data($this->tbl_user,array('field_in'=>'id_group','array_in'=>$idgrup,'where_array'=>array('status'=>1)))->result();
	    $data['tahun']= get_data($this->tbl_trx_lock ,array('select '=> ' distinct tahun as tahun','where_array'=>array('description'=>"Summary Budget"),'sort_by'  => 'tahun','sort'=>'DESC'))->result();
	    $data['user_groups']       = get_data($this->tbl_user_group,array('where_array'=>array('status'=>1)))->result();
	    $data['divisi']            = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    $data['bisunit']           = get_data($this->tbl_bisunit,array('where_array'=>array('status'=>1)))->result();
	    $data['alokasi']           = get_data($this->tbl_alokasi,array('where_array'=>array('status'=>1)))->result();
	    $data['subaccount']        = get_data($this->tbl_subaccount,array('where_array'=>array('status'=>1,'parent_id'=>0)))->result();
	    $data['m_account']         = get_data($this->tbl_account,array('where_array'=>array('status'=>1)))->result();
	    
	//    debug($data['m_account']);die;
	//    $data['multiple_delete']   = true;
	    view(':master_data/user_budget/content',$data,$data['access']['view']);
	}
	
	function data($tahun="") {
	    $access    = $this->get_access();

	    
	    $this->datatables->select('a.id,a.username,b.nama,c.keterangan,d.nama_alokasi,a.tahun_budget,
            (CASE WHEN(a.status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
            ->from($this->tbl_user_atribute.' a')
	    ->join($this->tbl_user.' b','a.username=b.username','LEFT')
	    ->join($this->tbl_divisi.' c','a.cost_center=c.noaccount','LEFT') 
	    ->join($this->tbl_alokasi.' d', 'a.id_alokasi=d.id_alokasi','LEFT');
	    
	    $this->datatables->where_in('b.id_group',[16,1,2]) ;
	    if($tahun) $this->datatables->where('tahun_budget',$tahun);
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'a.id','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){
	    $id             = post('id');
	    
	    
	    $arr   = array(
	        'select'           => 'a.*,
             	 b.kode_divisi,b.kode_team,b.nama,c.keterangan',
	        
	        'multi_join'   => array(
	            0      => array(
	                'join'     => $this->tbl_user.' b',
	                'on'       => 'trim(a.username) = trim(b.username)',
	                'type'     => 'left'
	            ),
	            1      => array(
	                'join'     => $this->tbl_divisi.' c',
	                'on'       => 'trim(a.cost_center) = trim(c.noaccount)',
	                'type'     => 'left'
	            )
	        ),
	        	        
	    );
	    
	  //  debug($arr);die;
	    
	    
	    
	    $data = get_data($this->tbl_user_atribute. ' a',array('where_array'=>array('a.id'=>$id)))->row_array();
	    
	  //  $data = get_data($this->tbl_user_atribute.' a',$arr)->result();
	    
	    
#	    $this->db->where('id', $id);
#	    $data = $this->db->get($this->tbl_user_atribute)->result_array();
    
//	    debug($data);die;
        $id_trx    = array();
        $trx   = get_data($this->tbl_user_act_account,array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$data['tahun_budget'],'id_alokasi'=>$data['id_alokasi'])))->result();
        foreach($trx as $t) {
                $id_trx[] = $t->acctmfg1;
        }
	   
	    $data['account'] = $id_trx;
	    
	    $id_trx2    = array();
	    $trx2   = get_data($this->tbl_user_prnalokasi,array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$data['tahun_budget'],'id_alokasi'=>$data['id_alokasi'])))->result();
	    foreach($trx2 as $t) {
	        $id_trx2[] = $t->cost_center;
	    }
	    
	    $data['subaccount'] = $id_trx2;
	    
	    $this->returnJson($data);
	}
	
	function get_userdetail() {
	    $user    = get_data($this->tbl_user,array('where_array'=>array('username'=>post('username'),'status'=>1)))->row();
        
    //    echo '<input type ="" id="username" class="form-control col-md-6 col-xs-12" name="username" autocomplete="off" value="'.$user->username.'" type="text" required />';
    //    echo '<input type ="" id="cost_center" class="form-control col-md-6 col-xs-12" name="cost_center" autocomplete="off" value="'.$user->kode_team.'" type="text" required />';
          
	      echo '<div>';
	      echo '<input type ="hidden" id="username" name="username"'; 
          echo 'value="'.$user->username.'"';
          echo '</>';
          echo '<input type ="hidden" id="cost_center" name="cost_center"'; 
          echo 'value="'.$user->kode_team.'"';
          echo '</>';
          echo '</div>';
	}
	
	
    function save(){
        $access                 = $this->get_access();
        $id             = post('id');
        $username       = post('username');
        $cost_center    = post('cost_center');
        $tahun_budget   = post('tahun_budget');
        $status         = post('status');
        $id_alokasi     = post('id_alokasi');
        $subaccount     = post('subaccount');
        
        $account        = post('account');
        
        $data = array(
            'username'          => $username,
            'cost_center'       => $cost_center,
            'tahun_budget'      => $tahun_budget,
            'id_alokasi'        => $id_alokasi,
            'status'            => $status,
        );
        
      
        
        if($username){
           
            $check = get_data( $this->tbl_user_atribute ,array('where_array'=>array('username'=>$data['username'],'tahun_budget'=>$data['tahun_budget'], 'id_alokasi'=>$data['id_alokasi'])))->row();
            if($check) {
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                if($check && $check->id != $id){
                    $this->returnJson(array('message'=>lang('msg_invalid_username'),'status'=>'error'));
                    die;
                }
                $save                   = update_data( $this->tbl_user_atribute ,$data,'id',$id);
                if($save) $save = $id;
            } else {
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                if($check){
                    $this->returnJson(array('message'=>lang('msg_invalid_username'),'status'=>'error'));
                    die;
                }
                $save                   = insert_data( $this->tbl_user_atribute ,$data);   
            }
            
            if ($save) {
                delete_data( $this->tbl_user_act_account , array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi));
                delete_data( $this->tbl_user_prnalokasi , array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi));
      //          delete_data( $this->tbl_user_type , array('username'=>$username,'tahun_budget'=>$tahun_budget));
                
                $tabel = $this->tbl_lstbudget. "_" .$tahun_budget;
                foreach($account as $acc){
                    $data2 = array(
                        'username'  => $username,
                        'tahun_budget'   => $tahun_budget,
                        'id_alokasi' => $id_alokasi,
                        'acctmfg1'  => $acc
                    );
                    
                    $check  = get_data( $this->tbl_user_act_account , array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi,'acctmfg1'=>$acc)))->row();
                    if(isset($check->username))                        
                        $save             = update_data($this->tbl_user_act_account,$data2,'id',$check->id);
                        else
                            $save             = insert_data($this->tbl_user_act_account,$data2);
                                                   
               }
                

                foreach($subaccount as $sacc){
                    $data3 = array(
                        'username'  => $username,
                        'tahun_budget'   => $tahun_budget,
                        'id_alokasi'   => $id_alokasi,
                        'cost_center'  => $sacc,
                        'prsnalokasi'  => 0
                    );
                    $check1  = get_data( $this->tbl_user_prnalokasi , array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$id_alokasi,'cost_center'=>$sacc)))->row();
                    if(isset($check1->username))
                        $save             = update_data($this->tbl_user_prnalokasi,$data3,'id',$check1->id);
                        else
                            $save             = insert_data($this->tbl_user_prnalokasi,$data3);
                    
       
                }
                
                
   //             foreach($id_alokasi as $aloc){
   //                 $data4 = array(
  //                      'username'  => $username,
  ///                      'tahun_budget'   => $tahun_budget,
  //                      'id_alokasi'  => $aloc
  //                  );
                    
  //                  $check1  = get_data( $this->tbl_user_type , array('where_array'=>array('username'=>$username,'tahun_budget'=>$tahun_budget,'id_alokasi'=>$aloc)))->row();
  //                  if(isset($check1->username))
  //                      $save             = update_data($this->tbl_user_type,$data4,'id',$check1->id);
  //                      else
  //                          $save             = insert_data($this->tbl_user_type,$data4);
                            
                            
  //              }
                
            }
            
            if($save){
                $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            }else
                $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
    }
    
    function delete(){
        $id         = post('id');
        $access     = $this->get_access();
        if($access['delete'] && $id != 1){
            $id_u   = explode(',',$id);
            if(count($id_u) == 1){
                $get_data = get_data( $this->tbl_user_atribute ,array('where_array'=>array('id'=>$id)))->row();
                if(isset($get_data->id) && $this->session->userdata('id') != $get_data->id){
                    $delete_user     = delete_data( $this->tbl_user_atribute ,'id',$get_data->id);
                    delete_data( $this->tbl_user_act_account , array('username'=>$get_data->username,'tahun_budget'=>$get_data->tahun_budget,'id_alokasi'=>$get_data->id_alokasi));
                    delete_data( $this->tbl_user_prnalokasi , array('username'=>$get_data->username,'tahun_budget'=>$get_data->tahun_budget,'id_alokasi'=>$get_data->id_alokasi));
                    
                    
                    $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($id_u as $i){
                    $get_data = get_data( $this->tbl_user_atribute ,array('where_array'=>array('id'=>$i)))->row();
                    if(isset($get_data->id)){
                        $delete_user     = delete_data( $this->tbl_user_atribute ,'id',$get_data->id);
                        delete_data( $this->tbl_user_act_account , array('username'=>$get_data->username,'tahun_budget'=>$get_data->tahun_budget,'id_alokasi'=>$get_data->id_alokasi));
                        delete_data( $this->tbl_user_prnalokasi , array('username'=>$get_data->username,'tahun_budget'=>$get_data->tahun_budget,'id_alokasi'=>$get_data->id_alokasi));
                        
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
    
    
    function lock(){
        $tahun_budget   = post('tahun');
        $access     = $this->get_access();
        if($access['delete']){
            
            $save               = update_data($this->tbl_user_atribute,array(
                'status'           => 0,
            ),
                array(
                    'tahun_budget'       => $tahun_budget));
            
                $this->returnJson( array( 'status' => 'ok', 'message' => 'All User Locked' ) );
        }else
            $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
    
    function unlock(){
        $tahun_budget   = post('tahun');
        $access     = $this->get_access();
        if($access['delete']){
            
            $save               = update_data($this->tbl_user_atribute,array(
                'status'           => 1,
            ),
                array(
                    'tahun_budget'       => $tahun_budget));
                
                $this->returnJson( array( 'status' => 'ok', 'message' => 'All User un-Locked' ) );
        }else
            $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}