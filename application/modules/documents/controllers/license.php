<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class License extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}

	function index(){
	    $data                      = $this->app_data();
	    
	    $data['js']                = array(
	    		'templates/js/applications/documents/license.js',
	    		'templates/js/bootstrap-datepicker.min.js',
	    		'templates/js/fileupload.min.js'
	    );
	    $data['css']                = array(
	    		'templates/css/bootstrap-datepicker.min.css' );
	    		
	    $data['datatable']         = 'documents/license/data';
	    $data['multiple_delete']   = true;
//	    $data['category']          = get_data($this->tbl_license,array('where_array'=>array('kode_team'=>'STN')))->result();
	    
	    view(':documents/license/content',$data,$data['access']['view']);
	}

	function data() {
		$access    = $this->get_access();
		$this->datatables->select('id, description, vendor, qty, satuan, DATE_FORMAT(effective,"%d-%m-%Y") as effective, DATE_FORMAT(enddate,"%d-%m-%Y") as enddate, filling, email, ccemail,file,(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
        ->unset_column('file')
        ->unset_column('status','<div class="$1"></div>','status','false')
        ->add_column(lang('lbl_file'),'<a href="userdata/license/$1" target="blank">$1</a>','file','none')
           
		->from($this->tbl_license);
        $this->datatables->add_column('status','<div class="$1"></div>','status','false');
        $this->datatables->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
		
		echo $this->datatables->generate();
	}

    function get_data(){
	    $id = post('id');
	    $data = get_data( $this->tbl_license ,array('where_array'=>array('id'=>$id)))->row();
	    if($data->effective == '0000-00-00')
	    	$data->effective    = "";
	    	else
	    		$data->effective    = date('d-m-Y',strtotime($data->effective));
	    	  
	    		if($data->enddate == '0000-00-00')
	    			$data->enddate  = "";
	    			else
	    				$data->enddate    = date('d-m-Y',strtotime($data->enddate));
	    				 
	    				    				
	    $this->returnJson($data);
	}

	function save(){
	    $access     = $this->get_access();
        $id         = post('id');
        $data       = array(
            'nolicense'      => post('nolicense'),
        	'no_cert'	=> post('no_cert'),
        	'remark'	=> post('remark'),
        	'description'	=> post('description'),
        	'vendor'	=> post('vendor'),
        	'qty'   => post('qty'),
        	'satuan' => post('satuan'),
        	'effective' => post('effective'),
        	'enddate' => post('enddate'),	
        	'filling' => post('filling'),
        	'email' => post('email'),
        	'ccemail' => post('ccemail'),
        	'status' => post('status'),	
            'file'      => post('file')
        );

  //      $data               = input();
        if($data['effective'])
        	$data['effective']   = date('Y-m-d',strtotime($data['effective']));
        	else
        		$data['effective']   = '0000-00-00';
        		 
        		if($data['enddate'])
        			$data['enddate']   = date('Y-m-d',strtotime($data['enddate']));
        			else
        				$data['enddate']   = '0000-00-00';
        			
        
        $file       = post('file');
        $old_file   = post('old_file');
        
        if($data['nolicense']){
            if($file){
                $doc = basename($file);
                if(!is_dir(FCPATH . "userdata/license/")){
                    $oldmask = umask(0);
                    mkdir(FCPATH . "userdata/license/",0777);
                    umask($oldmask);
                }
                $dest = "userdata/license/".$doc;
                if(!@copy($file,$dest))
                    $d = "";
                else{
                    $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('dokumen'));
                    if($old_file && $id){
                        $old_data   = get_data($this->tbl_license, array('where_array'=>array('id'=>$id)))->row_array();
                        @unlink('userdata/license/'.$old_data['file']);
                    }
                    $d = $doc;
                }
            }else
                $d = $old_file;
            
            $data['file']       = $d;

            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));                    
                    exit;
                }
                $save = update_data($this->tbl_license ,$data,'id',$id);
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                $save = insert_data($this->tbl_license ,$data);
            }
            if($save){
                $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
            }else
                $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
	}
	
	function delete(){
	    $post       = post('id');
	    $access     = $this->get_access();
	    if($access['delete']){
	        $post_u   = explode(',',$post);
	        if(count($post_u) == 1){
	            $get_data   = get_data( $this->tbl_license ,array('where_array'=>array('id'=>$post)))->row();
	            if(isset($get_data->id)){
	                $delete     = delete_data( $this->tbl_license ,array('id'=>$post));
	                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	            }else
	                $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
	        }else{
	            foreach($post_u as $i){
	                $get_data   = get_data( $this->tbl_license ,array('where_array'=>array('id'=>$i)))->row();
	                if(isset($get_data->id)){
	                    $delete     = delete_data( $this->tbl_license ,array('id'=>$i));
	                }
	            }
	            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}

}
