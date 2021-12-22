<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function hitung_kredit($jumlah_pinjam=0,$jumlah_lama=0,$nilai_bunga=0,$tipe="flat") {
    if($tipe == 'flat') {
        $cicilan_pokok  = $jumlah_pinjam / $jumlah_lama;
        $bunga          = ($jumlah_pinjam * ($nilai_bunga / 100) ) / $jumlah_lama;
        $angsuran       = $cicilan_pokok + $bunga;
        $total_bayar    = $angsuran * $jumlah_lama;
        $data           = array();
        for($i=0;$i<$jumlah_lama;$i++) {
            $data[$i]['jumlah_pinjaman']    = $jumlah_pinjam;
            $data[$i]['cicilan_pokok']      = $cicilan_pokok;
            $data[$i]['bunga']              = $bunga;
            $data[$i]['jumlah_cicilan']     = $angsuran;
            $data[$i]['sisa_pinjaman']      = $jumlah_pinjam = $jumlah_pinjam - $cicilan_pokok;
        }
        return $data;
    } elseif($tipe == 'efektif') {
        $cicilan_pokok  = $jumlah_pinjam / $jumlah_lama;
        for($i=1;$i<=$jumlah_lama;$i++) {
            $bunga[$i-1]    = round((($jumlah_pinjam - (($i-1) * $cicilan_pokok)) * ($nilai_bunga / 100)) / $jumlah_lama);
            $angsuran[$i-1] = $cicilan_pokok + $bunga[$i-1];
        }
        for($i=0;$i<$jumlah_lama;$i++) {
            $data[$i]['jumlah_pinjaman']    = $jumlah_pinjam;
            $data[$i]['cicilan_pokok']      = $cicilan_pokok;
            $data[$i]['bunga']              = $bunga[$i];
            $data[$i]['jumlah_cicilan']     = $angsuran[$i];
            $data[$i]['sisa_pinjaman']      = $jumlah_pinjam = $jumlah_pinjam - $cicilan_pokok;
        }
        return $data;
    } elseif($tipe == 'anuitas') {
        $angsuran   = round(($jumlah_pinjam*(($nilai_bunga / 100)/12))/(1-1/pow((1+($nilai_bunga / 100)/12),$jumlah_lama)));
        for($i = 0; $i < $jumlah_lama; $i++) {            
            $bunga                          = $jumlah_pinjam * (($nilai_bunga / 100) / 12);
            $data[$i]['jumlah_pinjaman']    = $jumlah_pinjam;
            $data[$i]['cicilan_pokok']      = $angsuran - $bunga;
            $data[$i]['bunga']              = $bunga;
            $data[$i]['jumlah_cicilan']     = $angsuran;
            if(($i + 1) == $jumlah_lama) {
                $data[$i]['sisa_pinjaman']      = $jumlah_pinjam = $jumlah_pinjam - $jumlah_pinjam;
            } else {
                $data[$i]['sisa_pinjaman']      = $jumlah_pinjam = $jumlah_pinjam - $data[$i]['cicilan_pokok'];
            }
        }
        return $data;
    }
        
}