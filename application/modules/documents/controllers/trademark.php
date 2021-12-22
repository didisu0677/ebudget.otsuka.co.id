<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Trademark extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}

	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	    		'templates/js/applications/documents/trademark.js',
	    		'templates/js/bootstrap-datepicker.min.js',
	    		'templates/js/fileupload.min.js'
	    );
	    $data['css']                = array(
	    		'templates/css/bootstrap-datepicker.min.css' );
	    
	    $data['datatable']         = 'documents/trademark/data';
	    $data['multiple_delete']   = true;
//	    $data['category']          = get_data($this->tbl_license,array('where_array'=>array('kode_team'=>'STN')))->result();
	    
	    view(':documents/trademark/content',$data,$data['access']['view']);
	}

	function data() {
		$access    = $this->get_access();
		$this->datatables->select('id, upper(merkdg), nodaftar, pendaftar, DATE_FORMAT(tgldaftar,"%d-%m-%Y") as tgldaftar, 
				DATE_FORMAT(periode1,"%d-%m-%Y") as periode1, 
				DATE_FORMAT(periode2,"%d-%m-%Y") as periode2,
				docori,doccopy,email,ccemail,file,
				(CASE WHEN(status = 1) THEN "indicator-active" ELSE "indicator-inactive" END) AS status')
        ->unset_column('file')
        ->unset_column('status','<div class="$1"></div>','status','false')
        ->add_column(lang('lbl_file'),'<a href="userdata/trademark/$1" target="blank">$1</a>','file','none')
        ->from($this->tbl_trademark);
        $this->datatables->add_column('status','<div class="$1"></div>','status','false');
		$this->datatables->add_column('action',get_buttons('$1',$access['edit'],$access['delete']),'id','false');
		echo $this->datatables->generate();
	}

    function get_data(){
	    $id = post('id');
	    $data = get_data( $this->tbl_trademark ,array('where_array'=>array('id'=>$id)))->row();
	    
	    if($data->tgldaftar == '0000-00-00')
	    	$data->tgldaftar    = "";
	   		else
    			$data->tgldaftar    = date('d-m-Y',strtotime($data->tgldaftar));
	    
    			if($data->tglterima == '0000-00-00')
    				$data->tglterima    = "";
   					else
   						$data->tglterima    = date('d-m-Y',strtotime($data->tglterima));

   			if($data->periode1 == '0000-00-00')
   				$data->periode1    = "";
   				else
   					$data->periode1    = date('d-m-Y',strtotime($data->periode1));
   				  
   					if($data->periode2 == '0000-00-00')
   						$data->periode2    = "";
   						else
   							$data->periode2    = date('d-m-Y',strtotime($data->periode2));
   			
   							if($data->reviewdt == '0000-00-00')
   								$data->reviewdt    = "";
   								else
   									$data->reviewdt    = date('d-m-Y',strtotime($data->reviewdt));	    				
	    				
	    				
	    $this->returnJson($data);
	}

	function save(){
	    $access     = $this->get_access();
        $id         = post('id');
        $data               = input();
//        $data       = array(
//            'kode'      => post('kode'),
//            'title'     => post('title'),
//            'file'      => post('file')
//        );

        
        if($data['tgldaftar'])
        	$data['tgldaftar']   = date('Y-m-d',strtotime($data['tgldaftar']));
        	else
        		$data['tgldaftar']   = '0000-00-00';
        		 
        		if($data['tglterima'])
        			$data['tglterima']   = date('Y-m-d',strtotime($data['tglterima']));
        			else
        				$data['tglterima']   = '0000-00-00';
        			
        				if($data['periode1'])
        					$data['periode1']   = date('Y-m-d',strtotime($data['periode1']));
        					else
        						$data['periode1']   = '0000-00-00';
        						 
        						if($data['periode2'])
        							$data['periode2']   = date('Y-m-d',strtotime($data['periode2']));
        							else
        								$data['periode2']   = '0000-00-00';
        							
        								if($data['reviewdt'])
        									$data['reviewdt']   = date('Y-m-d',strtotime($data['reviewdt']));
        									else
        										$data['reviewdt']   = '0000-00-00';
        			
        				
        				
        $file       = post('file');
        $old_file   = post('old_file');
        
        if($data['merkdg']){
            if($file){
                $doc = basename($file);
                if(!is_dir(FCPATH . "userdata/trademark/")){
                    $oldmask = umask(0);
                    mkdir(FCPATH . "userdata/trademark/",0777);
                    umask($oldmask);
                }
                $dest = "userdata/trademark/".$doc;
                if(!@copy($file,$dest))
                    $d = "";
                else{
                    $this->deleteDir(FCPATH . "userdata/temp/".$this->session->userdata('dokumen'));
                    if($old_file && $id){
                        $old_data   = get_data($this->tbl_trademark, array('where_array'=>array('id'=>$id)))->row_array();
                        @unlink('userdata/trademark/'.$old_data['file']);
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
                $save = update_data($this->tbl_trademark ,$data,'id',$id);
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                $save = insert_data($this->tbl_trademark ,$data);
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
	            $get_data   = get_data( $this->tbl_trademark ,array('where_array'=>array('id'=>$post)))->row();
	            if(isset($get_data->id)){
	                $delete     = delete_data( $this->tbl_trademark ,array('id'=>$post));
	                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	            }else
	                $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
	        }else{
	            foreach($post_u as $i){
	                $get_data   = get_data( $this->tbl_trademark ,array('where_array'=>array('id'=>$i)))->row();
	                if(isset($get_data->id)){
	                    $delete     = delete_data( $this->tbl_trademark ,array('id'=>$i));
	                }
	            }
	            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}

}
