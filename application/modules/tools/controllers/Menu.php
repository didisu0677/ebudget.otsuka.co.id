<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menu extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    $data['js']    = 'templates/js/applications/tools/menu.js';
	    view(':tools/menu/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access            = $this->get_access();
	    $rs0               = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>0),'sort_by'=>'urutan'))->result();
	    $data['table']     = '';
	    $data['option']    = '<option value="0"></option>';
	    if(count($rs0) > 0) {
	        foreach($rs0 as $r) {
    	        $data['table'] .= '<tr>';
    	        $data['table'] .= '<td><input type="checkbox" name="id[]" value="'.$r->id.'" class="chk" /></td>';
    	        $data['table'] .= '<td>'.$r->nama.'</td>';
    	        $data['table'] .= '<td>'.$r->target.'</td>';
    	        $data['table'] .= '<td class="text-center">'.$r->urutan.'</td>';
    	        $data['table'] .= '<td><span class="';
    	        $data['table'] .= ($r->status == 1) ? "indicator-active" : "indicator-inactive";
    	        $data['table'] .= '"></span></td>';
    	        $data['table'] .= '<td class="text-center">';
    	        if($access['edit'])
    	           $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r->id.'"><i class="fa fa-edit"></i></a>';
    	        if($access['delete'])
    	           $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r->id.'"><i class="fa fa-trash"></i></a>';
    	        $data['table'] .= '</td>';
    	        $data['table'] .= '</tr>';
    	        $data['option'] .= '<option value="'.$r->id.'">'.$r->nama.'</option>';
        	    $rs1   = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$r->id),'sort_by'=>'urutan'))->result();
        	    foreach ($rs1 as $r1) {
        	        $data['table'] .= '<tr>';
        	        $data['table'] .= '<td class="text-blue"><input type="checkbox" name="id[]" value="'.$r1->id.'" class="chk" /></td>';
        	        $data['table'] .= '<td class="text-blue" style="padding-left: 15px;">- '.$r1->nama.'</td>';
        	        $data['table'] .= '<td class="text-blue">'.$r->target.'/'.$r1->target.'</td>';
        	        $data['table'] .= '<td class="text-center text-blue">'.$r1->urutan.'</td>';
        	        $data['table'] .= '<td><span class="';
        	        $data['table'] .= ($r1->status == 1) ? "indicator-active" : "indicator-inactive";
        	        $data['table'] .= '"></span></td>';
        	        $data['table'] .= '<td class="text-center">';
        	        if($access['edit'])
    	                $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r1->id.'"><i class="fa fa-edit"></i></a>';
    	            if($access['delete'])
    	                $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r1->id.'"><i class="fa fa-trash"></i></a>';
        	        $data['table'] .= '</td>';
        	        $data['table'] .= '</tr>';
        	        $data['option'] .= '<option value="'.$r1->id.'" style="padding-left: 10px;">- '.$r1->nama.'</option>';        	        	
        	        $rs2   = get_data($this->tbl_menu,array('where_array'=>array('parent_id'=>$r1->id),'sort_by'=>'urutan'))->result();
            	    foreach ($rs2 as $r2) {
            	        $data['table'] .= '<tr>';
            	        $data['table'] .= '<td class="text-red"><input type="checkbox" name="id[]" value="'.$r2->id.'" class="chk" /></td>';
            	        $data['table'] .= '<td class="text-red" style="padding-left: 30px;">- '.$r2->nama.'</td>';
            	        $data['table'] .= '<td class="text-red">'.$r->target.'/'.$r2->target.'</td>';
            	        $data['table'] .= '<td class="text-center text-red">'.$r2->urutan.'</td>';
            	        $data['table'] .= '<td><span class="';
            	        $data['table'] .= ($r2->status == 1) ? "indicator-active" : "indicator-inactive";
            	        $data['table'] .= '"></span></td>';
            	        $data['table'] .= '<td class="text-center">';
            	        if($access['edit'])
    	                    $data['table'] .= '<a class="btn btn-warning btn-xs btn-input" data-value="'.$r2->id.'"><i class="fa fa-edit"></i></a>';
    	                if($access['delete'])
    	                    $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r2->id.'"><i class="fa fa-trash"></i></a>';
            	        $data['table'] .= '</td>';
            	        $data['table'] .= '</tr>';
            	    }
        	    }
	        }
	    } else {
	        $data['table'] .= '<tr><td colspan="6">'.lang('lbl_data_not_found').'</td></tr>';
	    }
	    echo json_encode($data);
	}
	
	function get_data() {
	    $id    = post('id');
	    $data  = get_data($this->tbl_menu,array('where_array'=>array('id'=>$id)))->row();
	    echo json_encode($data);
	}
	
	function save() {
        $access             = $this->get_access();
        $id                 = post('id');
        $data               = input();
        $data['akses_view'] = 1;
        if(!post('akses_input'))     $data['akses_input']   = 0;
        if(!post('akses_edit'))      $data['akses_edit']    = 0;
        if(!post('akses_delete'))    $data['akses_delete']  = 0;

        if($data['nama'] && $data['target']){
            if($id){
                if(!$access['edit']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                $save = update_data( $this->tbl_menu , $data , 'id' , $id );
            }else{
                if(!$access['input']) {
                    $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                    exit;
                }
                $save   = insert_data( $this->tbl_menu , $data);
                $id     = $save;
            }
            if($save) {
                if($data['parent_id'] == 0)
                    $data2['level1'] = $id;
                else {
                    $parent = get_data($this->tbl_menu,array('where_array'=>array('id'=>$data['parent_id'])))->row();
                    if($parent->level2) {
                        $data2['level1'] = $parent->level1;
                        $data2['level2'] = $parent->level2;
                        $data2['level3'] = $id;
                    } else {
                        $data2['level1'] = $parent->level1;
                        $data2['level2'] = $id;
                    }
                }
                update_data($this->tbl_menu,$data2,'id',$id);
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
	            $get_data = get_data( $this->tbl_menu ,array('where_array'=>array('id'=>$id)))->row();
	            if(isset($get_data->id)){
	                delete_data( $this->tbl_menu ,'id',$get_data->id);
	                delete_data( $this->tbl_menu ,'level1',$get_data->id);
	                delete_data( $this->tbl_menu ,'level2',$get_data->id);
	                $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	            }else
	                $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_delete_failed') ) );
	        }else{
	            foreach($id_u as $i){
	                $get_data = get_data( $this->tbl_menu ,array('where_array'=>array('id'=>$i)))->row();
	                if(isset($get_data->id)){
    	                delete_data( $this->tbl_menu ,'id',$get_data->id);
    	                delete_data( $this->tbl_menu ,'level1',$get_data->id);
    	                delete_data( $this->tbl_menu ,'level2',$get_data->id);
	                }
	            }
	            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	        }
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}
}