<?php

namespace App\Models;

use CodeIgniter\Model;

class M_pengaduan extends Model
{

    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

    // ✅ MUST EXIST
    protected $allowedFields = [
        'id_customer',
        'id_lapangan',
        'tanggal_booking',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'status_booking',
        'catatan',
        'bukti_pembayaran',
        'created_at',
        'updated_at'
    ];

    protected $returnType = 'object';

    public function PengaduanData()
    {
        return $this->select('booking.*, customer.nama_customer, lapangan.nama_lapangan, lapangan.jenis_lapangan')
                ->join('customer', 'customer.id_customer = booking.id_customer', 'left')
                ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                ->orderBy('booking.tanggal_booking', 'DESC')
                ->orderBy('booking.jam_mulai', 'ASC')
                ->findAll();
    }
    
    public function getById($id_booking)
    {
        return $this->select('booking.*, customer.nama_customer, lapangan.nama_lapangan, lapangan.jenis_lapangan, lapangan.harga_per_jam')
                ->join('customer', 'customer.id_customer = booking.id_customer', 'left')
                ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                ->where('booking.id_booking', $id_booking)
                ->first();
    }

    public function checkAvailability($id_lapangan, $tanggal_booking, $jam_mulai, $jam_selesai)
    {
        return $this->where('id_lapangan', $id_lapangan)
                    ->where('tanggal_booking', $tanggal_booking)
                    ->where('status_booking !=', 'cancelled')
                    ->groupStart()
                        ->groupStart()
                            ->where('jam_mulai <=', $jam_mulai)
                            ->where('jam_selesai >', $jam_mulai)
                        ->groupEnd()
                        ->orGroupStart()
                            ->where('jam_mulai <', $jam_selesai)
                            ->where('jam_selesai >=', $jam_selesai)
                        ->groupEnd()
                        ->orGroupStart()
                            ->where('jam_mulai >=', $jam_mulai)
                            ->where('jam_selesai <=', $jam_selesai)
                        ->groupEnd()
                    ->groupEnd()
                    ->findAll();
    }

}
