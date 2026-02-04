<?php

namespace App\Controllers;

use App\Models\M_pengaduan;
use App\Models\M_lapangan;
use App\Models\M_customer;
use App\Helpers\LogHelper;

class Pengaduan extends BaseController
{
    public function __construct()
    {
        $this->model = new M_pengaduan();
        $this->mlapangan = new M_lapangan();
        $this->mcustomer = new M_customer();
    }

    public function index()
    {
        $data['lapangan'] = $this->mlapangan->getAvailableFields();
        echo view('menu');
        echo view('inputbooking', $data);
    }

    public function input()
    {
        $id_lapangan = $this->request->getPost('id_lapangan');
        $tanggal_booking = $this->request->getPost('tanggal_booking');
        $jam_mulai = $this->request->getPost('jam_mulai');
        $jam_selesai = $this->request->getPost('jam_selesai');
        
        $existingBookings = $this->model->checkAvailability($id_lapangan, $tanggal_booking, $jam_mulai, $jam_selesai);
        
        if (!empty($existingBookings)) {
            return redirect()->back()->with('error', 'Lapangan tidak tersedia pada waktu tersebut. Silakan pilih waktu lain.');
        }
        
        // Calculate total price
        $lapangan = $this->mlapangan->getFieldById($id_lapangan);
        $duration = (strtotime($jam_selesai) - strtotime($jam_mulai)) / 3600; // in hours
        $total_harga = $lapangan['harga_per_jam'] * $duration;
        
        $data = [
            'id_customer' => session()->get('id_customer'),
            'id_lapangan' => $id_lapangan,
            'tanggal_booking' => $tanggal_booking,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'total_harga' => $total_harga,
            'status_booking' => 'pending',
            'catatan' => $this->request->getPost('catatan'),
        ];
        
        $this->model->insert($data);
        
        // Log booking creation
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} made a new booking for field ID: {$id_lapangan} on {$tanggal_booking}");
        
        return redirect()->back()->with('success', 'Booking berhasil ditambahkan. Menunggu konfirmasi.');
    }

    public function editview($id)
    {
        $parent['booking'] = $this->model->getById($id);
        $parent['lapangan'] = $this->mlapangan->getAvailableFields();

        echo view('header');
        echo view('editbooking', $parent);
        echo view('footer');
    }

    public function simpan()
    {
        $id_booking = $this->request->getPost('id_booking');

        $this->model->update($id_booking, [
            'id_customer' => $this->request->getPost('id_customer'),
            'id_lapangan' => $this->request->getPost('id_lapangan'),
            'tanggal_booking' => $this->request->getPost('tanggal_booking'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'total_harga' => $this->request->getPost('total_harga'),
            'status_booking' => $this->request->getPost('status_booking'),
            'catatan' => $this->request->getPost('catatan'),
        ]);
        
        // Log booking update
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} updated booking ID: {$id_booking}");
        
        return redirect()->to('/tampildata')
            ->with('success', 'Berhasil edit data.');
    }

    public function hapus($id)
    {
        // Log booking deletion
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} deleted booking ID: {$id}");
        
        $this->model->delete($id);
        return redirect()->to('/tampildata')->with('success', 'Booking has been deleted.');
    }

    public function confirm($id)
    {
        $this->model->update($id, ['status_booking' => 'confirmed']);
        
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} confirmed booking ID: {$id}");
        
        return redirect()->back()->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function cancel($id)
    {
        $this->model->update($id, ['status_booking' => 'cancelled']);
        
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} cancelled booking ID: {$id}");
        
        return redirect()->back()->with('success', 'Booking berhasil dibatalkan.');
    }

}
