<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function input(){
    $value  = post();
    $data = array();
    foreach($value as $key => $val){
        if( $key != 'id' && $key != 'icon' && $key != 'old_icon' && $key != 'file' && $key != 'old_file' && !is_array($val)){
            if($key == "password"){
                if($val)
                    $data[$key] = md5($val);
            }else
                $data[$key] = $val;
        }
    }
    return $data;
}

function post( $post = "" ){
    $CI     = get_instance();
    if( $post ) return xss_clean($CI->input->post($post));
    else return xss_clean($CI->input->post());
}

function get( $get = "" ){
    $CI     = get_instance();
    if( $get ) return $CI->input->get($get);
    else return $CI->input->get();
}

function uri_segment($segment=0) {
    $CI     = get_instance();
    return $CI->uri->segment($segment);
}

function debug($array=array()){
    echo '<pre>';
    print_r($array);
    echo '</pre>';
}

function langDate($date="") {
    if(!$date)  $date = date('Y-m-d H:i:s');
    $arrayBulan = array(lang('lbl_january'), lang('lbl_february'), lang('lbl_march'), lang('lbl_april'), lang('lbl_may'), lang('lbl_june'), lang('lbl_july'), lang('lbl_august'), lang('lbl_september'), lang('lbl_october'), lang('lbl_november'), lang('lbl_december'));
    $tahun      = date('Y',strtotime($date));
    $bulan      = date('m',strtotime($date));
    $tgl        = date('d',strtotime($date));
    $result     = $tgl . " " . $arrayBulan[(int)$bulan-1] . " ". $tahun;
    if($date == date('Y-m-d H:i:s',strtotime($date))){
        $result .= ' '.date('H:i',strtotime($date));
    }
    return($result);
    
}

function view($list_view="",$data=array(),$access=TRUE){
    $CI     = get_instance();
    $explode = explode(':',$list_view);
    if(count($explode) == 2) {
        if(!$access){
            $page   = 'errors/403.php';
            $i = 0;
            if(is_array($page)){
                foreach($page as $p){
                    if($i == 0)
                        $CI->load->view($p,$data);
                    else
                        $CI->load->view($p);
                    $i++;
                }
            }else
                $CI->load->view($page,$data);
        }else{
            $CI->load->view('template/header',$data);
            $explode2   = explode('|',$explode[1]);
            foreach ($explode2 as $e)
                if($e)
                    $CI->load->view($e);
            $CI->load->view('template/footer');
        }
    } else {
        $i = 0;
        if (is_array($list_view)) {
            foreach($list_view as $l) {
                if($i == 0)
                    $CI->load->view($l,$data);
                else
                    $CI->load->view($l);
                $i++;
            }
        } else
            $CI->load->view($list_view,$data);
    }
}

function get_week_of_month($start_date="",$end_date="",$data=array()) {
    if(empty($start_date) || !$start_date) $start_date = date('Y-m-d');
    if(empty($end_date) || !$end_date) {
        $t_date    = date('Y-m-d',strtotime('+1 month',strtotime($start_date)));
        $end_date  = date('Y-m-d',strtotime('-1 day',strtotime($t_date)));
    }
    $day       = date('D',strtotime($start_date));
    if(count($data) == 0 && $day == 'Sun') {
        $s_date    = date('Y-m-d',strtotime('+1 day',strtotime($start_date)));
        $data      = get_week_of_month($s_date, $end_date, $data);
    } else {
        $i         = count($data);
        $data[$i]['start']   = $start_date;
        if($day == 'Mon') $data[$i]['end'] = date('Y-m-d',strtotime('+6 day',strtotime($start_date)));
        if($day == 'Tue') $data[$i]['end'] = date('Y-m-d',strtotime('+5 day',strtotime($start_date)));
        if($day == 'Wed') $data[$i]['end'] = date('Y-m-d',strtotime('+4 day',strtotime($start_date)));
        if($day == 'Thu') $data[$i]['end'] = date('Y-m-d',strtotime('+3 day',strtotime($start_date)));
        if($day == 'Fri') $data[$i]['end'] = date('Y-m-d',strtotime('+2 day',strtotime($start_date)));
        if($day == 'Sat') $data[$i]['end'] = date('Y-m-d',strtotime('+1 day',strtotime($start_date)));
        if($day == 'Sun') $data[$i]['end'] = $start_date;
        if(strtotime($data[$i]['end']) > strtotime($end_date)) $data[$i]['end'] = $end_date;
        if(strtotime($data[$i]['end']) < strtotime($end_date)) {
            $s_date    = date('Y-m-d',strtotime('+1 day',strtotime($data[$i]['end'])));
            $data      = get_week_of_month($s_date, $end_date, $data);
        }
    }
    return $data;
}

function month_lang($bln='') {
    $bln = $bln == '' ? date('m') : sprintf('%02s',$bln);

    $arr_bln = array(
        '01'    => 'Januari',
        '02'    => 'Februari',
        '03'    => 'Maret',
        '04'    => 'April',
        '05'    => 'Mei',
        '06'    => 'Juni',
        '07'    => 'Juli',
        '08'    => 'Agustus',
        '09'    => 'September',
        '10'    => 'Oktober',
        '11'    => 'November',
        '12'    => 'Desember'
    );
    return lang(strtolower($arr_bln[$bln]));
}