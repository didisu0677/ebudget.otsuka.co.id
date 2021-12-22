<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Transaction_table extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data          = $this->app_data();
	    $data['js']    = 'templates/js/applications/tools/transaction_table.js';
	    view(':tools/transaction_table/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access            = $this->get_access();
	    $trx               = get_data($this->tbl_trx_lock)->row();
	    $data['table']     = '';
	    $data['option']    = '<option value=""></option>';
	    if(isset($trx->tabel)) {
	        $rs0               = get_field($trx->tabel);
	        foreach($rs0 as $r) {
    	        $data['table'] .= '<tr>';
    	        $data['table'] .= '<td>'.$r->name.'</td>';
    	        $data['table'] .= '<td>'.$r->type.'</td>';
    	        $data['table'] .= '<td class="text-center">'.$r->max_length.'</td>';
    	        $primary        = $r->primary_key ? "PRIMARY KEY" : "";
    	        $data['table'] .= '<td>'.$primary.'</td>';
    	        if($access['delete']) {
                    $data['table'] .= '<td class="text-center">';
                    $data['table'] .= '<a class="btn btn-danger btn-xs btn-delete" data-value="'.$r->name.'"><i class="fa fa-trash"></i></a>';
                    $data['table'] .= '</td>';
    	        }
             $data['table'] .= '</tr>';
    	        $data['option'].= '<option value="'.$r->name.'">'.$r->name.'</option>';
	        }
	    } else {
	        $data['table'] .= '<tr><td colspan="4">'.lang('lbl_data_not_found').'</td></tr>';
	    }
	    echo json_encode($data);
	}
	
	function save() {
        $access             = $this->get_access();
        $data               = input();
        if(!$data['length'] && $data['type'] == 'VARCHAR') $data['length'] = 255;
        if($data['name'] && $data['type'] && $data['after']){
            if(!$access['input']) {
                $this->returnJson(array('message'=>lang('msg_permission_denied'),'status'=>'error'));
                exit;
            }
            $transaction_all    = db_query("SHOW TABLES FROM `".db_name()."` WHERE LEFT(`Tables_in_".db_name()."`,".strlen($this->tbl_transaksi.'_').") = '".$this->tbl_transaksi."_'")->result_array();
            foreach($transaction_all as $t) {
                if(table_exists($t['Tables_in_'.db_name()])) {
                    $check  = db_query("SELECT COLUMN_NAME AS `kolom` FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '".db_name()."' AND TABLE_NAME = '".$t['Tables_in_'.db_name()]."' AND COLUMN_NAME = '".$data['name']."'")->row();
                    if(isset($check->kolom)) {
                        $type   = $data['length'] ? $data['type'].'('.$data['length'].')' : $data['type'];
                        $sql    = 'ALTER TABLE `'.$t['Tables_in_'.db_name()].'` CHANGE `'.$data['name'].'` `'.$data['name'].'` '.$type.' NOT NULL';
                    } else {
                        $type   = $data['length'] ? $data['type'].'('.$data['length'].')' : $data['type'];
                        $sql    = 'ALTER TABLE `'.$t['Tables_in_'.db_name()].'` ADD `'.$data['name'].'` '.$type.' NOT NULL AFTER `'.$data['after'].'`';
                    }
                    db_query($sql);
                }
            }
            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
        }else
            $this->returnJson(array('message'=>lang('msg_insert_not_completed'),'status'=>'error'));
	}
	
	function delete(){
	    $kolom        = post('kolom');
	    $access    = $this->get_access();
	    if($access['delete']){
	        $transaction_all    = db_query("SHOW TABLES FROM `".db_name()."` WHERE LEFT(`Tables_in_".db_name()."`,".strlen($this->tbl_transaksi.'_').") = '".$this->tbl_transaksi."_'")->result_array();
	        foreach($transaction_all as $t) {
	            if(table_exists($t['Tables_in_'.db_name()])) {
	                $check  = db_query("SELECT COLUMN_NAME AS `kolom` FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '".db_name()."' AND TABLE_NAME = '".$t['Tables_in_'.db_name()]."' AND COLUMN_NAME = '".$kolom."'")->row();
	                if(isset($check->kolom)) {
	                    $sql    = 'ALTER TABLE `'.$t['Tables_in_'.db_name()].'` DROP COLUMN `'.$kolom.'`';
	                    db_query($sql);
	                }
	            }
	        }
            $this->returnJson( array( 'status' => 'ok', 'message' => lang('msg_delete_success') ) );
	    }else
	        $this->returnJson( array( 'status' => 'error', 'message' => lang('msg_permission_denied') ) );
	}
}