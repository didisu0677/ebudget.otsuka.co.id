<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Create_budget extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->cek_login();
	}
    
	function index(){
	    $data                      = $this->app_data();
	    $data['js']                = array(
	        'templates/js/applications/budget/create_budget.js'
	    );
	    $data['datatable']         = 'budget/create_budget/data';
	    
	    view(':budget/create_budget/content',$data,$data['access']['view']);
	}
	
	function data() {
	    $access    = $this->get_access();
	    $this->datatables->select('tabel AS tbl,tabel,(CASE WHEN(`lock` = 0) THEN "'.lang('lbl_unlocked').'" ELSE "'.lang('lbl_locked').'" END) AS status,(CASE WHEN(`lock` = 0) THEN "btn-success" ELSE "btn-danger" END) AS button,(CASE WHEN(`lock` = 0) THEN "'.lang('lbl_lock').'" ELSE "'.lang('lbl_unlock').'" END) AS btn_title')
	    ->from($this->tbl_trx_lock)
		->where('status',1)
	    ->unset_column('button')
	    ->unset_column('btn_title');

	    
	    if($access['edit']) $this->datatables->add_column('action','<a href="javascript:;" data-value="$1" class="btn btn-xs $2">$3</a>','tbl,button,btn_title','false');
	    else $this->datatables->add_column('action','','tbl,button,btn_title','false');
	    echo $this->datatables->generate();
	}

	function save() {
	     $user_id   = $this->session->userdata('id');
         input();
         $tahun = post('tahun');
         if($tahun) {  
            $table     = $this->tbl_lstbudget.'_'.$tahun;
            if(!table_exists($table)) {
               $this->create_tbl_budget($tahun);
            }
            $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
         }   
	}
	
	function create_tbl_budget($tahun) {
	    $this->load->dbforge();
	    $fields = array(
	        'id' => array(
	            'type'             => 'INT',
	            'constraint'       => 11,
	            'auto_increment'   => FALSE
	        ),
	        'username' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '100',
	            'null'             => FALSE,
	        ),
	        'gl_account' => array(
	            'type'             =>'VARCHAR',
	            'constraint'       => '6',
	            'null'             => TRUE,
	        ),
	        'gl_description' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '50',
	            'null'             => TRUE,
	        ),
	        'entity' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '10',
	            'null'             => TRUE,
	        ),
	        'cost_center' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '4',
	            'null'             => TRUE,
	        ),
	        'id_alokasi' => array(
	            'type'             => 'INT',
	            'constraint'       => '9',
	            'null'             => FALSE,
	        ),
	        'sub_account' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '4',
	            'null'             => FALSE,
	        ),
	        'bisunit' => array(
	            'type'             => 'VARCHAR',
	            'constraint'       => '30',
	            'null'             => FALSE,
	        ),
	        'parent_id' => array(
	            'type'             => 'INT',
	            'constraint'       => '9',
	            'null'             => FALSE,
	        ),
			'prsn_alokasi' => array(
				'type'             => 'DOUBLE',
				'constraint'       => '9,2',
				'null'             => FALSE,
			),
	        'ytd_cur' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'estimate' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_01' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_02' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_03' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_04' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_05' => array(
	            'type'             =>'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_06' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_07' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_08' => array(
	            'type'             =>'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_09' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_10' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_11' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
	        'B_12' => array(
	            'type'             => 'BIGINT',
	            'constraint'       => '20',
	            'null'             => FALSE,
	        ),
			'total_budget' => array(
				'type'             => 'BIGINT',
				'constraint'       => '20',
				'null'             => FALSE,
			),
	        'urutan' => array(
	            'type'             => 'INT',
	            'constraint'       => '10',
	            'null'             => FALSE,
	        ),
	        'status' => array(
	            'type'             => 'INT',
	            'constraint'       => '10',
	            'null'             => FALSE,
	        ),
			'status_alokasi' => array(
				'type'             => 'INT',
				'constraint'       => '4',
				'null'             => FALSE,
			)
	    );
	    $table         = $this->tbl_lstbudget.'_'.$tahun;
	    $attributes    = array('ENGINE' => 'MyISAM');
	    $this->dbforge->add_field($fields);
	    $this->dbforge->add_key('id', TRUE);
	    $this->dbforge->create_table($table,true,$attributes);
	    $field_index   = array('id'
	    );
	    $check_trx_lock    = get_data($this->tbl_trx_lock,array('where_array'=>array('tabel'=>$table)))->row();
	    if(empty($check_trx_lock->tabel)) {
	        insert_data($this->tbl_trx_lock,array('tahun'=>$tahun,'tabel'=>$table, 'description'=>'List Budget','status'=>1));
	    }
	    foreach($field_index as $f) {
	        db_query('CREATE INDEX idx_'.$f.' ON '.$table.'('.$f.')');
	    }
	    
//	    $save="";
//	    if($save){
//	        $this->returnJson(array('message'=>lang('msg_data_has_been_saved'),'status'=>'ok'));
//	    }else {
//	        $this->returnJson(array('message'=>lang('msg_data_not_saved'),'status'=>'error'));
//    	}
	}
	
	function action($l="lock") {
	    if($l == 'lock') {
    	    $user_id   = $this->session->userdata('id');
    	    $user      = get_data($this->tbl_user,array('where_array'=>array('id'=>$user_id)))->row();
    	    $data      = array(
    	        'lock'         => 1,
    	        'locked_by'    => $user->id,
    	        'locked_name'  => $user->nama
    	    );
	    } else {
	        $data      = array(
	            'lock'         => 0,
	            'locked_by'    => 0,
	            'locked_name'  => ""
	        );
	    }
	    update_data($this->tbl_trx_lock,$data,'tabel',post('tbl'));
	}
    
}