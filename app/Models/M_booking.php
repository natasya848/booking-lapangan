<?php

namespace App\Models;

use CodeIgniter\Model;

class M_booking extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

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

    public function BookingData()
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

    public function getBookingByCustomer($id_customer)
    {
        return $this->select('booking.*, lapangan.nama_lapangan, lapangan.jenis_lapangan')
                    ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                    ->where('booking.id_customer', $id_customer)
                    ->orderBy('booking.tanggal_booking', 'DESC')
                    ->orderBy('booking.jam_mulai', 'ASC')
                    ->findAll();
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

    public function getTodayBookings()
    {
        return $this->select('booking.*, customer.nama_customer, lapangan.nama_lapangan')
                    ->join('customer', 'customer.id_customer = booking.id_customer', 'left')
                    ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                    ->where('booking.tanggal_booking', date('Y-m-d'))
                    ->where('booking.status_booking !=', 'cancelled')
                    ->orderBy('booking.jam_mulai', 'ASC')
                    ->findAll();
    }

    public function getWeeklyBookings()
    {
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
        
        return $this->select('booking.*, customer.nama_customer, lapangan.nama_lapangan')
                    ->join('customer', 'customer.id_customer = booking.id_customer', 'left')
                    ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
                    ->where('booking.tanggal_booking >=', $startOfWeek)
                    ->where('booking.tanggal_booking <=', $endOfWeek)
                    ->where('booking.status_booking !=', 'cancelled')
                    ->orderBy('booking.tanggal_booking', 'ASC')
                    ->orderBy('booking.jam_mulai', 'ASC')
                    ->findAll();
    }
}
