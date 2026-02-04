<?php

namespace App\Models;

use CodeIgniter\Model;

class M_lapangan extends Model
{
    protected $table = 'lapangan';
    protected $primaryKey = 'id_lapangan';

    protected $allowedFields = [
        'nama_lapangan',
        'jenis_lapangan',
        'harga_per_jam',
        'status_lapangan',
        'deskripsi',
        'foto_lapangan'
    ];

    protected $returnType = 'array';

    public function getAvailableFields()
    {
        return $this->where('status_lapangan', 'tersedia')
                    ->findAll();
    }

    public function getFieldById($id_lapangan)
    {
        return $this->where('id_lapangan', $id_lapangan)
                    ->first();
    }

    public function getFieldsByType($jenis_lapangan)
    {
        return $this->where('jenis_lapangan', $jenis_lapangan)
                    ->where('status_lapangan', 'tersedia')
                    ->findAll();
    }

    public function updateFieldStatus($id_lapangan, $status)
    {
        return $this->update($id_lapangan, ['status_lapangan' => $status]);
    }

    public function getFieldSchedule($id_lapangan, $tanggal)
    {
        $bookingModel = new M_booking();
        
        return $bookingModel->where('id_lapangan', $id_lapangan)
                           ->where('tanggal_booking', $tanggal)
                           ->where('status_booking !=', 'cancelled')
                           ->orderBy('jam_mulai', 'ASC')
                           ->findAll();
    }
}
