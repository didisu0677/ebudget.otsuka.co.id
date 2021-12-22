<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function switch_database($db_group='default') {
    $CI     = get_instance();
    $CI->session->set_userdata('db_active',$db_group);
}

function db_name() {
    $CI         = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    return $db_group->database;
}

function table_exists($table="") {
    $CI         = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    return $db_group->table_exists($table);
}

function db_query($query=""){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    return $db_group->query($query);
}

function get_field($table="",$get="") {
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    if($get) {
        $field  = $db_group->field_data($table);
        $f      = array();
        foreach ($field as $fi) {
            $f[]    = $fi->$get;
        }
        return $f;
    } else
        return $db_group->field_data($table);
}

function last_query(){
    $CI         = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    return $db_group->last_query();
}

function get_data($table="",$attr=array()){
    $CI         = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    if(isset($attr['select']))
        $db_group->select($attr['select'],false);
        if(isset($attr['select_max']))
            $db_group->select_max($attr['select_max']);
            if(isset($attr['select_min']))
                $db_group->select_min($attr['select_min']);
                if(isset($attr['select_sum']))
                    $db_group->select_sum($attr['select_sum']);
                    if(isset($attr['array_in']) && count($attr['array_in'])!=0 && isset($attr['field_in']))
                        $db_group->where_in($attr['field_in'],$attr['array_in']);
                        if(isset($attr['where_in']) && is_array($attr['where_in'])) {
                            foreach($attr['where_in'] as $field => $arr) {
                                $db_group->where_in($field,$arr);
                            }
                        }
                        if(isset($attr['array_not_in']) && count($attr['array_not_in'])!=0 && isset($attr['field_not_in']))
                            $db_group->where_not_in($attr['field_not_in'],$attr['array_not_in']);
                            if(isset($attr['where_not_in']) && is_array($attr['where_not_in'])) {
                                foreach($attr['where_not_in'] as $field => $arr) {
                                    $db_group->where_not_in($field,$arr);
                                }
                            }
                            if(isset($attr['order']) && is_array($attr['order'])) {
                                foreach($attr['order'] as $k_o => $o) {
                                    $db_group->order_by($k_o,$o);
                                }
                            }
                            if(isset($attr['sort']))
                                $sort = $attr['sort'];
                                else
                                    $sort = 'ASC';
                                    if(isset($attr['sort_by']))
                                        $db_group->order_by($attr['sort_by'],$sort);
                                        if(isset($attr['sort_array']) && count($attr['sort_array']) > 0){
                                            foreach($attr['sort_array'] as $k_sa => $sa){
                                                $db_group->order_by($k_sa,$sa);
                                            }
                                        }
                                        if(isset($attr['where_field'])){
                                            if(is_array($attr['where_field'])){
                                                foreach($attr['where_field'] as $wf){
                                                    $db_group->where($wf);
                                                }
                                            }else{
                                                if(isset($attr['where']))
                                                    $db_group->where($attr['where_field'],$attr['where']);
                                                    else
                                                        $db_group->where($attr['where_field']);
                                            }
                                        }
                                        if(isset($attr['where_or_field'])){
                                            if(isset($attr['where_or']))
                                                $db_group->or_where($attr['where_or_field'],$attr['where_or']);
                                                else
                                                    $db_group->or_where($attr['where_or_field']);
                                        }
                                        if(isset($attr['group_by'])){
                                            if(is_array($attr['group_by'])){
                                                foreach($attr['group_by'] as $g){
                                                    $db_group->group_by($g);
                                                }
                                            }else
                                                $db_group->group_by($attr['group_by']);
                                        }
                                        if(isset($attr['limit']) && $attr['limit'] > 0){
                                            if(isset($attr['offset']))
                                                $db_group->limit($attr['limit'],$attr['offset']);
                                                else
                                                    $db_group->limit($attr['limit']);
                                        }
                                        if(isset($attr['join']) && isset($attr['join_on'])){
                                            if(isset($attr['join_type']))
                                                $db_group->join($attr['join'],$attr['join_on'],$attr['join_type']);
                                                else
                                                    $db_group->join($attr['join'],$attr['join_on']);
                                        }
                                        if(isset($attr['multi_join'])){
                                            foreach($attr['multi_join'] as $mj){
                                                if(isset($mj['type']))
                                                    $db_group->join($mj['join'],$mj['on'],$mj['type']);
                                                    else
                                                        $db_group->join($mj['join'],$mj['join_on']);
                                            }
                                        }
                                        if(isset($attr['like']) && is_array($attr['like'])) {
                                            foreach($attr['like'] as $k_lk => $v_lk) {
                                                if(is_array($v_lk)) {
                                                    foreach($v_lk as $k => $vlk) {
                                                        $db_group->like($k_lk,$vlk);
                                                    }
                                                } else {
                                                    $db_group->like($k_lk,$v_lk);
                                                }
                                            }
                                        }
                                        if(isset($attr['field_like']) && isset($attr['like']))
                                            $db_group->like($attr['field_like'],$attr['like']);
                                            if(isset($attr['field_or_like']) && isset($attr['or_like']))
                                                $db_group->or_like($attr['field_or_like'],$attr['or_like']);
                                                if(isset($attr['or_like']) && is_array($attr['or_like'])) {
                                                    foreach($attr['or_like'] as $k_lk => $v_lk) {
                                                        if(is_array($v_lk)) {
                                                            foreach($v_lk as $k => $vlk) {
                                                                if($k == 0) {
                                                                    $db_group->like($k_lk,$vlk);
                                                                } else {
                                                                    $db_group->or_like($k_lk,$vlk);
                                                                }
                                                            }
                                                        } else {
                                                            $db_group->or_like($k_lk,$v_lk);
                                                        }
                                                    }
                                                }
                                                if(isset($attr['not_like']) && is_array($attr['not_like'])) {
                                                    foreach($attr['not_like'] as $k_lk => $v_lk) {
                                                        if(is_array($v_lk)) {
                                                            foreach($v_lk as $k => $vlk) {
                                                                $db_group->not_like($k_lk,$vlk);
                                                            }
                                                        } else {
                                                            $db_group->not_like($k_lk,$v_lk);
                                                        }
                                                    }
                                                }
                                                if(isset($attr['or_not_like']) && is_array($attr['or_not_like'])) {
                                                    foreach($attr['or_not_like'] as $k_lk => $v_lk) {
                                                        if(is_array($v_lk)) {
                                                            foreach($v_lk as $k => $vlk) {
                                                                if($k == 0) {
                                                                    $db_group->not_like($k_lk,$vlk);
                                                                } else {
                                                                    $db_group->or_not_like($k_lk,$vlk);
                                                                }
                                                            }
                                                        } else {
                                                            $db_group->or_not_like($k_lk,$v_lk);
                                                        }
                                                    }
                                                }
                                                if(isset($attr['where_array']) && count($attr['where_array'])>0)
                                                    return $db_group->get_where($table,$attr['where_array']);
                                                    else
                                                        return $db_group->get($table);
}

function insert_data($table="",$data=array()){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $db_group->insert($table,$data);
    $id = $db_group->insert_id();
    if($id)
        return $id;
        else
            return true;
}

function update_data($table="",$data=array(),$column="",$where=""){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    if(is_array($column) && count($column) > 0){
        foreach($column as $c => $w){
            $db_group->where($c,$w);
        }
    }elseif($column){
        if(is_array($where))
            $db_group->where_in($column,$where);
            else
                $db_group->where($column,$where);
    }
    return $db_group->update($table,$data);
}

function delete_data($table="",$column="",$where=""){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    if(is_array($column)){
        foreach($column as $col => $val){
            $db_group->where($col,$val);
        }
    }else{
        if(is_array($where))
            $db_group->where_in($column,$where);
            else
                $db_group->where($column,$where);
    }
    return $db_group->delete($table);
}

function dropdown_master($setting_table="",$table="",$id=0){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $db_group->where('id',$id);
    $setting = $db_group->get($setting_table)->row();
    $db_group->where('parent_id',$setting->content);
    $db_group->where('status',1);
    return $db_group->get($table)->result();
}

function get_menu( $tabel="" , $tbl_menu="", $id = 0 , $parent_id = 0 ){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $query 	    = $db_group->query( 'SELECT id_menu FROM '.$tabel.' WHERE id_level = '.$id.' AND act_view = 1' )->result_array();
    $get_id[] = 0;
    foreach( $query as $q ){
        $get_id[] = $q['id_menu'];
    }
    $db_group->where_in( 'id' , $get_id );
    $db_group->where( 'parent_id' , $parent_id );
    $db_group->where( 'status' , 1 );
    $db_group->order_by( 'urutan' , 'ASC' );
    return $db_group->get( $tbl_menu )->result();
}

function get_cek_akses( $tabel="" , $level = 0 , $menu = 0 ){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $db_group->where('id_level',$level);
    $db_group->where('id_menu',$menu );
    return $db_group->get($tabel)->row();
}

function get_menu_name($tabel="",$id=""){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $db_group->where('id',$id);
    $data = $db_group->get($tabel)->row();
    if(isset($data->nama)) {
        if( get_instance()->lang->line('lbl_'.strtolower(str_replace(' ','_',$data->nama))) )
            $name       = get_instance()->lang->line('lbl_'.strtolower(str_replace(' ','_',$data->nama)));
            else{
                if( get_instance()->lang->line('lbl_'.$data->target))
                    $name   = get_instance()->lang->line('lbl_'.$data->target);
                    else
                        $name   = $data->nama;
            }
    }else{
        $name           = "";
    }
    return array('name'=>$name);
}

function get_modul_name($tabel="",$id){
    $CI         = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $db_group->where('id',$id);
    $data = $db_group->get($tabel)->row();
    return $data->nama;
}

function get_akses( $tabel = "" , $level = 0 , $menu = 0 ){
    $CI     = get_instance();
    $db_active  = $CI->session->userdata('db_active');
    $db_active  = $db_active ? $db_active : 'default';
    $db_group   = $CI->load->database($db_active,TRUE);
    $db_group->where('id_level',$level);
    $db_group->where('id_menu',$menu);
    return $db_group->get($tabel)->result_array();
}