<?php

namespace App\Controllers;

use App\Models\M_login;
use App\Helpers\LogHelper;

class Login extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new M_login();
    }

    public function login()
    {
        $angka1 = rand(1, 10);
        $angka2 = rand(1, 10);

        session()->set('captcha_jawaban', $angka1 + $angka2);

        return view('login', [
            'soal_captcha' => "$angka1 + $angka2"
        ]);
    }

    public function aksi_login()
    {
        $isOnline = $this->request->getPost('is_online');

        if ($isOnline == "1") {
            $recaptcha_secret  = "6LeZQekqAAAAAIk1nT3Xbz4KcKFyZ4Uk51w8m1b4";
            $recaptcha_response = $this->request->getPost('g-recaptcha-response');

            $verify_url = "https://www.google.com/recaptcha/api/siteverify";
            $response = file_get_contents($verify_url . "?secret={$recaptcha_secret}&response={$recaptcha_response}");
            $result = json_decode($response, true);

            if (empty($result['success'])) {
                return redirect()->back()->with('error', 'reCAPTCHA verification failed.');
            }
        } else {
            $jawabanUser   = $this->request->getPost('captcha_jawaban');
            $jawabanBenar  = session()->get('captcha_jawaban');

            if ((int)$jawabanUser !== (int)$jawabanBenar) {
                return redirect()->back()->with('error', 'Jawaban captcha salah!');
            }
        }

        $username = $this->request->getPost('user');
        $password = md5($this->request->getPost('pass'));

        $user = $this->model
            ->where('username', $username)
            ->where('password', $password)
            ->first(); 

        if (!$user) {
            return redirect()->to('/')->with('error', 'Invalid login credentials');
        }

        $sessionData = [
            'id_user'  => $user['id_user'],
            'email'    => $user['email'],
            'username' => $user['username'],
            'level'    => $user['level'],
            'foto'     => $user['foto'],
            'logged_in' => true
        ];

        $customerModel = new \App\Models\M_customer();
        $customer = $customerModel->getByUserId($user['id_user']);
        
        if ($customer) {
            $sessionData['id_customer'] = $customer->id_customer;
            $sessionData['user_type'] = 'customer';
        }

        session()->set($sessionData);

        LogHelper::logActivity($user['id_user'], "User {$user['username']} logged in successfully");


        if (isset($sessionData['user_type']) && $sessionData['user_type'] == 'customer') {
            return redirect()->to('/pengaduan');
        } 
        return redirect()->to('/home');
    }

    public function signin()
    {
        return view('signin');
    }

    public function logout()
    {
        $userId = session()->get('id_user');
        $username = session()->get('username');
        
        session()->destroy();
        
        if ($userId && $username) {
            LogHelper::logActivity($userId, "User {$username} logged out");
        }
        
        return redirect()->to('/')->with('success', 'You have been logged out.');
    }
}
