<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Employee extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['css']               = 'templates/css/bootstrap-datepicker.min.css';
	    $data['js']                = array(
	        'templates/js/fileupload.min.js',
	        'templates/js/bootstrap-datepicker.min.js',
	        'templates/js/applications/tools/employee.js'
	    );
	    
//	switch_database('champ');
//	$tabel = 'tbl_m_stock_product';   
//	      $this->db = $this->load->database('hapis', TRUE);
	//       $this->db = $this->load->database('sispro08', TRUE);
//	      $data  = get_data($tabel)->result();
//	      debug($data);die;
	//       $data  = get_data($this->tbl_setotlet,array('where_array'=>array('dis'=>'MUP','brid'=>'01')))->result();
	      
	//      debug($data);die;
	//   die;
	
//	switch_database();
	    $data['datatable']         = 'tools/employee/data';
	    $data['divisi']            = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();
	    $data['branch']            = get_data($this->tbl_m_branch,array('where_array'=>array('status'=>1)))->result();
	//    $data['branch']            = get_data($this->tbl_m_branch_oi,array('where_array'=>array('status'=>1)))->result();
	    $data['group']             = get_data($this->tbl_user_group,array('where_array'=>array('status'=>1)))->result();
	    $data['bisunit']            = get_data($this->tbl_bisunit,array('where_array'=>array('status'=>1)))->result();
	    
	    
	    $data['multiple_delete']   = true;
	    
	    view(':tools/employee/content',$data,$data['access']['view']);
	}
	
	function data($kode_divisi="",$kode_team="") {
	    $access    = $this->get_access();
	    $this->datatables->select('a.nip AS k,a.nip,a.nama,d.nama AS group,a.telepon,a.email,(CASE WHEN a.status = 1  THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
	    ->from($this->tbl_pegawai.' a')
	  //  ->join($this->tbl_divisi.' b','a.cost_center=b.noaccount','LEFT')
	    ->join($this->tbl_user_group.' d','a.id_group=d.id','LEFT');
	  //  ->join($this->tbl_m_branch_oi.' e','a.id_branch=e.id','LEFT');
	 //   if($kode_divisi) $this->datatables->where('a.kode_divisi',$kode_divisi);
	  //  if($kode_team) $this->datatables->where('a.kode_team',$kode_team);
	    $this->datatables->unset_column('status')
	    ->add_column('status','<div class="$1"></div>','status','false')
	    ->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'a.nip','false');
	    echo $this->datatables->generate();
	}
	
	function get_data(){
	    $nip       = post('nip');
	    $data      = get_data( $this->tbl_pegawai ,array('where_array'=>array('nip'=>$nip)))->row();
	    $data->team    = '';
	    if($data->kode_divisi) {
	        $team          = get_data( $this->tbl_divisi , array('where_array'=>array('bisunit'=>$data->kode_divisi,'status'=>1)))->result();
	        $data->team    .= '<div class="item form-group">';
	        $data->team    .= '<label class="control-label col-md-2 col-sm-3 col-xs-12">';
	        $data->team    .= lang('lbl_cost_center');
	        $data->team    .= '</label>';
	        $data->team    .= '<div class="col-md-9 col-sm-9 col-xs-12">';
	        foreach($team as $t) {
	            $data->team    .= '<div class="checkbox">';
	            $data->team    .= '<label><input type="checkbox" name="kode_team[]" value="'.$t->noaccount.'" /> '.$t->keterangan.'</label>';
	            $data->team    .= '</div>';
            }
            $data->team    .= '</div>';
            $data->team    .= '</div>';
    	}
	    if($data->tanggal_berhenti == '0000-00-00')
	        $data->tanggal_berhenti    = "";
	    else
    	    $data->tanggal_berhenti    = date('d-m-Y',strtotime($data->tanggal_berhenti));
	    $this->returnJson($data);
	}
	
	function get_team(){
	    $bisunit   = post('kode');
	    if($bisunit)
	        $record    = get_data($this->tbl_divisi,array('where_array'=>array('bisunit'=>$bisunit,'status'=>1)))->result();
	    else
    	    $record    = get_data($this->tbl_divisi,array('where_array'=>array('status'=>1)))->result();	    
	    if(post('for') == "refresh") {
    	    echo '<option value="">'.lang('lbl_all').'</option>';
    	    foreach ($record as $r) {
    	        echo '<option value="'.$r->noaccount.'">'.$r->keterangan.'</option>';
    	    }
    	} else {
    	    if($bisunit) {
        	    echo '<div class="item form-group">';
        	    echo '<label class="control-label col-md-2 col-sm-3 col-xs-12">';
    	        echo lang('lbl_cost_center');
        	    echo '</label>';
        	    echo '<div class="col-md-9 col-sm-9 col-xs-12">';
        	    foreach ($record as $r) {
        	        echo '<div class="checkbox">';
        	        echo '<label><input type="checkbox" name="kode_team[]" value="'.$r->noaccount.'" /> '.$r->keterangan.'</label>';
        	        echo '</div>';
        	    }
        	    echo '</div>';
        	    echo '</div>';
    	    }
    	}
	}
	
    function save(){
        $access                     = $this->get_access();
        $id                         = post('id');
        $data                       = input();
        $kode_team                  = post('kode_team');
        $data['kode_team']          = isset($kode_team) && is_array($kode_team) ? implode(',', $kode_team) : "";
        if($data['tanggal_berhenti'])
            $data['tanggal_berhenti']   = date('Y-m-d',strtotime($data['tanggal_berhenti']));
        else
            $data['tanggal_berhenti']   = '0000-00-00';
        if(empty($data['id_branch'])) $data['id_branch'] = 0;
        
        if(isset($data['password'])) unset($data['password']);
        
        
        if($data['nip'] && $data['nama']){
            $check = get_data( $this->tbl_pegawai ,array('where_array'=>array('nip'=>$data['nip'])))->row();
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                $save                   = update_data( $this->tbl_pegawai ,$data,'nip',$data['nip']);
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }                
                if($check){
                    $this->returnJson(array('message'=>lang('msg_employee_id_already_exist'),'status'=>'error'));
                    die;
                }
                $save                   = insert_data( $this->tbl_pegawai ,$data);                
            }
            if($save){
                $data2  = array(
                    'nama'              => $data['nama'],
                    'username'          => $data['nip'],
                    'nip'               => $data['nip'],
                    'status'            => $data['status'],
                    'email'             => $data['email'],
                    'telepon'           => $data['telepon'],
                    'kode_divisi'       => $data['kode_divisi'],
                    'kode_team'         => $data['kode_team'],
                    'id_group'          => $data['id_group'],
                    'id_branch'         => $data['id_branch'],
                    'tanggal_berhenti'  => $data['tanggal_berhenti']
                );
                if(post('password')) $data2['password'] = md5(post('password'));
                $check_user = get_data($this->tbl_user,array('where_array'=>array('username'=>$data['nip'])))->row();
                if(isset($check_user->id))
                    update_data($this->tbl_user,$data2,'id',$check_user->id);
                else
                    insert_data($this->tbl_user,$data2);
                $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            }else
                $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
    }
    
    function import() {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $file       = post('file');
        $delimiter  = post('delimiter');
        $overwite   = post('overwrite');
    
        $jml = 0;
        $update = 0;
        if($file) {
            $file  = fopen($file, 'r');
            while (!feof($file) ) {
                $data = fgetcsv($file, 1024, $delimiter);
                if($data[0] && $data[0] != '..' && strtoupper($data[0]) != 'NIP') {
                    $id_branch  = 0;
                    if(isset($data[7]) && $data[7]) {
                        $branch = get_data($this->tbl_m_branch_oi,array('where_array'=>array('kode'=>trim($data[7],' '))))->row();
                        if(isset($branch->id))
                            $id_branch = $branch->id;
                    }
                    $tanggal_berhenti = (isset($data[8]) && $data[8]) ? date('Y-m-d',strtotime(trim($data[8]," "))) : "";
                    $nip    = (strlen(trim($data[0]," ")) < 5) ? sprintf('%05d',trim($data[0]," ")) : trim($data[0]," ");
                    $record = array(
                        'nip'               => $nip,
                        'nama'              => trim($data[1]," "),
                        'email'             => trim($data[2]," "),
                        'telepon'           => trim($data[3]," "),
                        'kode_divisi'       => trim($data[4]," "),
                        'kode_team'         => trim($data[5]," "),
                        'id_group'          => trim($data[6]," "),
                        'id_branch'         => $id_branch,
                        'status'            => 1,
                        'tanggal_berhenti'  => $tanggal_berhenti
                    );
                    $check  = get_data($this->tbl_pegawai,array('where_array'=>array('nip'=>$record['nip'])))->row();
                    if(empty($check->nip)) {
                        $save = insert_data($this->tbl_pegawai,$record);
                        if($save)
                            $jml += 1;
                    } else {
                        if(isset($overwite) && $overwite) {
                            $save = update_data($this->tbl_pegawai,$record,array('nip'=>$record['nip']));
                            if($save)
                                $update += 1;
                        }
                    }
                    if(isset($save) && $save) {
                        $data  = array(
                            'nama'              => $record['nama'],
                            'username'          => $record['nip'],
                            'nip'               => $record['nip'],
                            'email'             => $record['email'],
                            'telepon'           => $record['telepon'],
                            'kode_divisi'       => $record['kode_divisi'],
                            'kode_team'         => $record['kode_team'],
                            'status'            => $record['status'],
                            'id_group'          => $record['id_group'],
                            'id_branch'         => $record['id_branch'],
                            'tanggal_berhenti'  => $record['tanggal_berhenti']
                        );
                        $check_user = get_data($this->tbl_user,array('where_array'=>array('username'=>$record['nip'])))->row();
                        if(isset($check_user->id))
                            update_data($this->tbl_user,$data,'id',$check_user->id);
                        else {
                            $data['password']   = md5('otsuka');
                            insert_data($this->tbl_user,$data);
                        }
                    }
                }
            }
            $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('dokumen'));
            if(isset($overwite) && $overwite)
                $this->returnJson(array('status'=>'ok','message'=>$jml.' '.lang('msg_data_has_been_saved').', '.$update.' '.lang('msg_data_has_been_updated')));
                else
                    $this->returnJson(array('status'=>'ok','message'=>$jml.' '.lang('msg_data_has_been_saved')));
        } else
            $this->returnJson(array('status'=>'error','message'=>lang('lbl_file_not_uploaded')));
    }
    
    function delete(){
        $nip    = post('nip');
        $access = $this->get_access();
        if($access['delete']){
            $nip_u  = explode(',',$nip);
            if(count($nip_u) == 1){
                $get_data = get_data( $this->tbl_pegawai ,array('where_array'=>array('nip'=>$nip)))->row();
                if(isset($get_data->nip)){
                    delete_data( $this->tbl_pegawai ,'nip',$get_data->nip);
                    delete_data( $this->tbl_user ,'nip',$get_data->nip);
                    delete_data( $this->tbl_organogram_pegawai, 'nip', $get_data->nip);
        			$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
                }else
        			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
            }else{
                foreach($nip_u as $i){
                    $get_data = get_data( $this->tbl_pegawai ,array('where_array'=>array('nip'=>$i)))->row();
                    if(isset($get_data->nip)){
                        delete_data( $this->tbl_pegawai ,'nip',$get_data->nip);
                        delete_data( $this->tbl_user ,'nip',$get_data->nip);
                        delete_data( $this->tbl_organogram_pegawai ,'nip',$get_data->nip);
                    }                    
                }
        		$this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
            }
        }else
			$this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
    }
}