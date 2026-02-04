<?php

namespace App\Controllers;

use App\Models\M_login;
use App\Models\M_level;
use App\Models\M_user;
use App\Helpers\LogHelper;

class User extends BaseController
{
    public function __construct()
    {
        $this->model  = new M_login();
        $this->mlevel = new M_level();
        $this->userModel = new M_user();
    }

    public function index()
    {
        $data['users'] = $this->userModel
            ->select('user.*, level.nama_level')
            ->join('level', 'level.id_level = user.level', 'left')
            ->findAll();

        echo view('menu');
        echo view('user_table', $data);
    }

    public function create()
    {
        $data['levels'] = $this->mlevel->findAll();
        echo view('menu');
        echo view('input_user', $data);
    }

    public function store()
    {
        $fotoName = null;

        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fotoName = $file->getRandomName();
            $file->move('uploads/user/', $fotoName);
        }

        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'level'    => $this->request->getPost('level'),
            'foto'     => $fotoName
        ]);

        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['user']   = $this->userModel->find($id);
        $data['levels'] = $this->mlevel->findAll();

        if (!$data['user']) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan');
        }

        echo view('menu');
        echo view('edit_user', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan');
        }

        $fotoName = $user['foto']; 

        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fotoName = $file->getRandomName();
            $file->move('uploads/user/', $fotoName);

            if ($user['foto'] && file_exists('uploads/user/'.$user['foto'])) {
                unlink('uploads/user/'.$user['foto']);
            }
        }

        $dataUpdate = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'level'    => $this->request->getPost('level'),
            'foto'     => $fotoName
        ];

        // password hanya diubah kalau diisi
        if ($this->request->getPost('password')) {
            $dataUpdate['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $dataUpdate);

        return redirect()->to('/user')->with('success', 'User berhasil diperbarui');
    }

    public function hapus($id)
    {
        // Log user deletion
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} deleted user ID: {$id}");
        
        $this->model->delete($id);
        return redirect()->to('/user')->with('success', 'User berhasil dihapus.');
    }
}
