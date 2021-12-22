<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Language extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    $data['js']    = array(
	            'templates/js/fileupload.min.js',
	            'templates/js/applications/tools/language.js'	            
	    );
	    view(':tools/language/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access            = $this->get_access();
	    $rs0               = $this->get_language();
	    $data['table']     = '';
	    if(count($rs0) > 0) {
	        foreach($rs0 as $r) {
    	        $data['table'] .= '<tr>';
    	        $data['table'] .= '<td><input type="checkbox" name="id[]" value="'.$r.'" class="chk" /></td>';
    	        $data['table'] .= '<td>'.ucfirst($r).'</td>';
    	        $data['table'] .= '<td class="text-center"><img src="application/language/'.$r.'/flag.png" alt="" /></td>';
    	        $data['table'] .= '<td class="text-center">';
    	        if($access['edit'])
    	           $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r.'"><i class="fa fa-edit"></i></a>';
    	        if($access['delete'])
    	           $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r.'"><i class="fa fa-trash"></i></a>';
    	        $data['table'] .= '</td>';
    	        $data['table'] .= '</tr>';
	        }
	    } else {
	        $data['table'] .= '<tr><td colspan="4">'.lang('lbl_data_not_found').'</td></tr>';
	    }
	    echo json_encode($data);
	}
	
	function add(){
	    $access    = $this->get_access();
	
	    if($access['input']) {
	        $language       = strtolower( post('bahasa') );
	        $icon           = $this->input->post('icon');
	        $icon_old       = $this->input->post('old_icon');
	
	        $this->load->helper('directory');
	
	        $srcdir = rtrim(getcwd().'/application/language/english','/');
	        $dstdir = rtrim(getcwd().'/application/language/'.$language,'/');
	
	        if( !is_dir($dstdir) ) mkdir($dstdir, 0777, true);
	
	        $dir_map=directory_map($srcdir);
	
	        foreach($dir_map as $object_key=>$object_value){
	            if(is_numeric($object_key))
	                copy($srcdir.'/'.$object_value,$dstdir.'/'.$object_value);
	            else
	                copy($srcdir.'/'.$object_key,$dstdir.'/'.$object_key);
	        }
	
	        if( $icon ){
	            $dest = "application/language/".$language."/flag.png";
	            if(!@copy($icon,$dest))
	                $ico = $icon_old;
	        }
	
	        if($language){
	            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
	        }else
	            $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
	    } else
	        $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
	}
	
    function get_value(){
        $language           = post( 'language' );
		$file_location		= 'application/language/'.$language.'/asset_lang.php';
		$isi_file			= file_get_contents($file_location);
		$filter				= str_replace('<?php', '', $isi_file);
		$filter2			= str_replace('?>', '', $filter);
		$pecah				= explode(';',$filter2);
		$data = array();
		foreach ($pecah as $i => $p){
			$pecah2 = explode('=',$p);
			if(count($pecah2) > 1){
				$pecah3 			= explode('"',$pecah2[0]);
				$pecah4 			= explode('"',$pecah2[1]);

				$data[$i]['attr'] 	= $pecah3[1];
				$data[$i]['lbl']	= ucfirst( str_replace('_', ' ', $data[$i]['attr']) );
				$data[$i]['val'] 	= $pecah4[1];
			}
		}
		$this->returnJson($data);
    }
    
    function edit($language=""){
        $access = $this->get_access();
        
        if($access['edit']) {
    	    $attr 	= $this->input->post('attr');
    		$val 	= $this->input->post('val');
    		$string	= "<?php " . PHP_EOL;
    		foreach($attr as $key => $a){
    			$string .= '$lang["'.$a.'"] = "'.$val[$key].'";' . PHP_EOL;
    		}
    		$string .= " ?>";
    		$namafile = 'application/language/'.$language.'/asset_lang.php';
    		$handle = fopen ($namafile, "w");
    		if($handle) {
    			fwrite ( $handle, $string );
    		}
    		fclose($handle);
            
            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
        } else
            $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
	}

	function delete(){
	    $id        = post('id');
	    $access    = $this->get_access();
	    if($access['delete'] && $id != "english"){
	        $id_u   = explode(',',$id);
	        if(count($id_u) == 1){
                $this->deleteDir(FCPATH . "application/language/".$id);
                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }else{
	            foreach($id_u as $i){
	                if($i != "english")
	                    $this->deleteDir(FCPATH . "application/language/".$i);
	            }
	            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}
}