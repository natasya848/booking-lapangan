<?php

namespace App\Controllers;

use App\Models\M_lapangan;

class Lapangan extends BaseController
{
    protected $lapanganModel;

    public function __construct()
    {
        $this->lapanganModel = new M_lapangan();
    }

    public function index()
    {
        $data['lapangan'] = $this->lapanganModel->findAll();

        echo view('menu');
        echo view('lapangan', $data);
    }

    public function create()
    {
        echo view('menu');
        echo view('lapangan_tambah');
    }

    public function store()
    {
        $foto = $this->request->getFile('foto_lapangan');
        $namaFoto = null;

        if ($foto && $foto->isValid()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/lapangan', $namaFoto);
        }

        $this->lapanganModel->insert([
            'nama_lapangan'   => $this->request->getPost('nama_lapangan'),
            'jenis_lapangan'  => $this->request->getPost('jenis_lapangan'),
            'harga_per_jam'   => $this->request->getPost('harga_per_jam'),
            'status_lapangan' => $this->request->getPost('status_lapangan'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'foto_lapangan'   => $namaFoto
        ]);

        return redirect()->to('lapangan')->with('success', 'Lapangan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['lapangan'] = $this->lapanganModel->find($id);

        echo view('menu');
        echo view('lapangan_edit', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id_lapangan');
        $lapangan = $this->lapanganModel->find($id);

        $foto = $this->request->getFile('foto_lapangan');
        $namaFoto = $lapangan['foto_lapangan'];

        if ($foto && $foto->isValid()) {
            if ($namaFoto && file_exists('uploads/lapangan/' . $namaFoto)) {
                unlink('uploads/lapangan/' . $namaFoto);
            }
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/lapangan', $namaFoto);
        }

        $this->lapanganModel->update($id, [
            'nama_lapangan'   => $this->request->getPost('nama_lapangan'),
            'jenis_lapangan'  => $this->request->getPost('jenis_lapangan'),
            'harga_per_jam'   => $this->request->getPost('harga_per_jam'),
            'status_lapangan' => $this->request->getPost('status_lapangan'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'foto_lapangan'   => $namaFoto
        ]);

        return redirect()->to('lapangan')->with('success', 'Lapangan berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->lapanganModel->delete($id);
        return redirect()->to('/lapangan')->with('success', 'Lapangan berhasil dihapus');
    }
}
