<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Kredit extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	
	function index() {
	    $this->load->helper('kredit');
        $nilai_pinjam   = 12000000;
        $lama           = 24;
        $bunga          = 15;
        $bulan          = 4;
        $tahun          = 2017;
        $tipe           = 'anuitas';
        $nilai          = hitung_kredit($nilai_pinjam,$lama,$bunga,$tipe);
        echo '<table border="1">';
        echo '<tr><th>Bulan</th><th>Saldo Angsuran</th><th>Angsuran Pokok</th><th>Bunga</th><th>Jumlah Angsuran</th><th>Sisa Pinjaman</th></tr>';
        foreach($nilai as $n) {
            if($bulan + 1 == 13) {
                $nama_bulan = date('F Y',strtotime('+1 month',strtotime(($tahun-1).'-'.$bulan.'-01')));
            } else {
                $nama_bulan = date('F Y',strtotime('+1 month',strtotime($tahun.'-'.$bulan.'-01')));
            }
            $bulan      = date('m',strtotime('+1 month',strtotime($tahun.'-'.$bulan.'-01')));
            $tahun      = date('Y',strtotime('+1 month',strtotime($tahun.'-'.$bulan.'-01')));
            echo '<tr>';
            echo '<td>'.$nama_bulan.'</td>';
            echo '<td align="right">'.number_format($n['jumlah_pinjaman']).'</td>';
            echo '<td align="right">'.number_format($n['cicilan_pokok']).'</td>';
            echo '<td align="right">'.number_format($n['bunga']).'</td>';
            echo '<td align="right">'.number_format($n['jumlah_cicilan']).'</td>';
            echo '<td align="right">'.number_format($n['sisa_pinjaman']).'</td>';
            echo '</tr>';
        }
        echo '</table>';
	}
		
}