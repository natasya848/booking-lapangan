<?php

namespace App\Controllers;

use App\Models\M_login;
use App\Models\M_level;
use App\Models\M_siswa;
use App\Models\M_lapangan;
use App\Models\M_customer;
use App\Models\M_pengaduan;

class Home extends BaseController
{
    public function __construct()
    {
        $this->model = new M_login();
        $this->mlevel = new M_level();
        $this->msiswa = new M_siswa();
        $this->mlapangan = new M_lapangan();
        $this->mcustomer = new M_customer();
        $this->mpengaduan = new M_pengaduan();
    }

    public function index()
    {
        $level = session()->get('level');

        if (!$level) {
            return redirect()->to('/');
        }

        echo view('menu');

        if (in_array($level, [1, 2, 11])) {
            echo view('index');
        } 
        elseif ($level == 3) {
            echo view('dashboard'); 
        } 
        else {
            return redirect()->to('/');
        }
    }

    public function tampildata()
    {
        if (in_array(session()->get('level'), [1, 2, 3, 4, 6])) {
            $parent['user'] = $this->model->findAll();
            $parent['level'] = $this->mlevel->findAll();
            $parent['siswa'] = $this->msiswa->SiswaData();
            $parent['lapangan'] = $this->mlapangan->getAvailableFields();
            $parent['customer'] = $this->mcustomer->CustomerData();
            $parent['pengaduan'] = $this->mpengaduan->PengaduanData();

            echo view('header');
            echo view('menu');
            echo view('tampildata', $parent);
        } else {
            return redirect()->to('/');
        }
    }

    public function formdatas()
    {
        if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4 || session()->get('level') == 6){
            $parent['level'] = $this->mlevel->findAll();
            $parent['lapangan'] = $this->mlapangan->getAvailableFields();
            $parent['customer'] = $this->mcustomer->CustomerData();
            $parent['user'] = $this->model->findAll();
            $parent['pengaduan'] = $this->mpengaduan->PengaduanData();
            echo view('header');
            echo view ('menu');
            echo view ('inputdatas', $parent);
            echo view ('footer');
        }else if (session()->get('level')>0){
            return redirect()->to('/error');
        }else{
            return redirect()->to('/');
        }
    }
}
