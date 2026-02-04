<?php

namespace App\Controllers;
use App\Models\M_user;

class Register extends BaseController
{
    public function register()
    {
        return view('register');
    }

    public function saveRegister()
    {
        $model = new M_user();

        $rules = [
            'username' => 'required',
            'email'    => 'required',
            'password' => 'required',
            'password_confirm' => 'matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $model->save([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => md5($this->request->getPost('password')),
            'level'    => 3, 
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/')->with('success', 'Registrasi berhasil, silakan login.');
    }
}
