<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Test extends MY_Controller {
    function __construct(){
        parent::__construct();
        //		$this->cek_login();
    }
    
    function index(){
    //    ini_set('memory_limit', '-1');
    //    ini_set('max_execution_time', 0);
    //    switch_database('akreditasi');
    //    $newemployee  = get_data('pegawai')->result();
   //     debug($newemployee);die;
    //    switch_database();
    }
    
     
    function cron_kary_akreditasi() {
        $arr   = array(
            'select'           => 'NIP, nama',
            'where_array'      => array(
                'TglKeluar'  => NULL
                
            ),
            
            'sort_by' => 'nama'
        );
        
        $newemployee  = get_data($this->tbl_karyawan,$arr)->result();
        $id = array();
        foreach($newemployee as $v) $id[] = $v->NIP;
       
        
        switch_database('akreditasi');
        $tabelhapis =$this->tbl_ext_pegawai;
        $check2 = get_data($tabelhapis)->result();
        
        debug($check2);die;
        
        $tabelhapis = $this->tbl_karyawan;
        $jum1 = 0;
        $jum2 = 0;
        foreach($result as $v) {
            
            $data = array(
                'NIP' => $v->nip,
                'Nama' => $v->nama,
                'NamaKecil' => $v->namakecil,
                'Alamat' => $v->alamat,
                'Kelurahan' => $v->kelurahan,
                'Kecamatan' => $v->kecamatan,
                'Kota' => $v->kota,
                'KodePos' => $v->kodepos,
                'Telpon' => $v->telpon,
                'Agama' => $v->agama,
                'Kewarganegaraan' => $v->kewarganegaraan,
                'SukuBangsa' => $v->sukubangsa,
                'NoKtp' => $v->noktp,
                'NPWP' => $v->npwp,
                'Keterangan' => $v->keterangan,
                'KdKlas' => $v->kdklas,
                'TtlKontrak' => $v->ttlkontrak,
                'TglKontrakAkhir' => $v->tglkontrakakhir,
                'Tingkatan'           => $v->tingkatan,
                'Status'         => $v->status,
                'AnakTtgg'           => $v->anakttgg,
                'JnsKlmn'           => $v->jnsklmn,
                'StsMed'           => $v->stsmed,
                'StsPjk'           => $v->stspjk,
                'TglLahir'           => $v->tgllahir,
                'TempatLahir'           => $v->tempatlahir,
                'NamaKontak'           => $v->namakontak,
                'AlamatKontak'           => $v->alamatkontak,
                'KotaKontak'           => $v->kotakontak,
                'TelponKontak'           => $v->telponkontak,
                'TglMasuk'           => $v->tglmasuk,
                'FlgGnt'           => $v->flggnt,
                'Payroll'           => $v->payroll,
                'AccHolder'           => $v->accholder,
                'BankRef'           => $v->bankref,
                'Rkbnk'           => $v->rkbnk,
                'TglMutasi'           => $v->tglmutasi,
                'KdArea'           => $v->kdarea,
                'KdCaba'           => $v->kdcaba,
                'KdUUsa'           => $v->kduusa,
                'KdUker'           => $v->kduker,
                'KdKJab'           => $v->kdkjab,
                'KdJaba'           => $v->kdjaba,
                'MasaKerja'           => $v->masakerja,
                'KdCurr'           => $v->kdcurr,
                'TunjIst'           => $v->tunjist,
                'TunjAnak'           => $v->tunjanak,
                'TglKeluar'           => $v->tglkeluar,
                'KdTerr'           => $v->kdterr,
                'Foto'           => $v->foto,
                'NoYDTP'           => $v->noydtp
            );
            
            $check2 = get_data($tabelhapis,array('where_array'=>array('NIP'=>$v->nip,'Nama'=>$v->nama,'TglLahir'=>$v->tgllahir)))->row();
            
            if(!isset($check2->NIP) || empty($check2->NIP)) {
                $save = insert_data($tabelhapis,$data);
                $jum1++ ;
            }else {
                //           debug($prsnaloc);die;
                $save               = update_data($tabelhapis,array(
                    'Nama' => $v->nama,
                    'NamaKecil' => $v->namakecil,
                    'Alamat' => $v->alamat,
                    'Kelurahan' => $v->kelurahan,
                    'Kecamatan' => $v->kecamatan,
                    'Kota' => $v->kota,
                    'KodePos' => $v->kodepos,
                    'Telpon' => $v->telpon,
                    'Agama' => $v->agama,
                    'Kewarganegaraan' => $v->kewarganegaraan,
                    'SukuBangsa' => $v->sukubangsa,
                    'NoKtp' => $v->noktp,
                    'NPWP' => $v->npwp,
                    'Keterangan' => $v->keterangan,
                    'KdKlas' => $v->kdklas,
                    'TtlKontrak' => $v->ttlkontrak,
                    'TglKontrakAkhir' => $v->tglkontrakakhir,
                    'Tingkatan'           => $v->tingkatan,
                    'Status'         => $v->status,
                    'AnakTtgg'           => $v->anakttgg,
                    'JnsKlmn'           => $v->jnsklmn,
                    'StsMed'           => $v->stsmed,
                    'StsPjk'           => $v->stspjk,
                    'TglLahir'           => $v->tgllahir,
                    'TempatLahir'           => $v->tempatlahir,
                    'NamaKontak'           => $v->namakontak,
                    'AlamatKontak'           => $v->alamatkontak,
                    'KotaKontak'           => $v->kotakontak,
                    'TelponKontak'           => $v->telponkontak,
                    'TglMasuk'           => $v->tglmasuk,
                    'FlgGnt'           => $v->flggnt,
                    'Payroll'           => $v->payroll,
                    'AccHolder'           => $v->accholder,
                    'BankRef'           => $v->bankref,
                    'Rkbnk'           => $v->rkbnk,
                    'TglMutasi'           => $v->tglmutasi,
                    'KdArea'           => $v->kdarea,
                    'KdCaba'           => $v->kdcaba,
                    'KdUUsa'           => $v->kduusa,
                    'KdUker'           => $v->kduker,
                    'KdKJab'           => $v->kdkjab,
                    'KdJaba'           => $v->kdjaba,
                    'MasaKerja'           => $v->masakerja,
                    'KdCurr'           => $v->kdcurr,
                    'TunjIst'           => $v->tunjist,
                    'TunjAnak'           => $v->tunjanak,
                    'TglKeluar'           => $v->tglkeluar,
                    'KdTerr'           => $v->kdterr,
                    'Foto'           => $v->foto,
                    'NoYDTP'           => $v->noydtp
                ),
                    array(
                        'NIP'        => $v->nip
                    ));
                $jum2++ ;
            }
            
        }
        
        echo 'success input ' . $jum1;
        echo 'success update ' . $jum2;
        exit();
        
        
        
    }
}


