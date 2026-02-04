<?php

namespace App\Controllers;

use App\Models\M_pengaduan;
use App\Models\M_lapangan;
use App\Models\M_customer;
use App\Models\M_form;
use App\Models\M_group_form;
use App\Models\M_booking;

class ManagePengaduan extends BaseController
{
    protected $db;
    
    public function __construct()
    {
        $this->pengaduanModel = new M_pengaduan();
        $this->lapanganModel = new M_lapangan();
        $this->customerModel = new M_customer();
        $this->formModel = new M_form();
        $this->groupFormModel = new M_group_form();
        $this->bookingModel = new M_booking();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $user_level = session()->get('level');
        $user_id = session()->get('id_user');
        $customer_id = session()->get('id_customer');
        
        $can_read = 0;
        $can_create = 0;
        $can_approve = 0;
        
        $form = $this->formModel->where('route', 'manage-booking')->first();
        if ($form) {
            $perm = $this->groupFormModel
                ->where('id_form', $form['id_form'])
                ->where('id_level', $user_level)
                ->first();
            
            if ($perm) {
                $can_read = $perm['can_read'] ?? 0;
                $can_create = $perm['can_create'] ?? 0;
                $can_approve = $perm['can_approve'] ?? 0;
            }
        }
        
        $booking = [];
        
        if ($can_read && $can_create && $can_approve) {
            $booking = $this->pengaduanModel->PengaduanData();
        } elseif ($can_read) {
            $booking = $this->pengaduanModel->select('booking.*, customer.nama_customer')
                ->join('customer', 'customer.id_customer = booking.id_customer', 'left')
                ->where('booking.id_customer', $customer_id)
                ->findAll();
        } elseif ($can_create) {
            $booking = $this->pengaduanModel->PengaduanData();
        } elseif ($can_approve) {
            $booking = $this->pengaduanModel->PengaduanData();
        }
        
        $data['booking'] = $booking;
        $data['lapangan'] = $this->lapanganModel->findAll();
        $data['can_read'] = $can_read;
        $data['can_create'] = $can_create;
        $data['can_approve'] = $can_approve;
        
        echo view('menu');
        echo view('manage_booking', $data);
    }

    private function checkPermissions()
    {
        $user_level = session()->get('level');
        
        $can_read = 0;
        $can_create = 0;
        $can_approve = 0;
        
        $form = $this->formModel->where('route', 'manage-booking')->first();
        if ($form) {
            $perm = $this->groupFormModel
                ->where('id_form', $form['id_form'])
                ->where('id_level', $user_level)
                ->first();
            
            if ($perm) {
                $can_read = $perm['can_read'] ?? 0;
                $can_create = $perm['can_create'] ?? 0;
                $can_approve = $perm['can_approve'] ?? 0;
            }
        }
        
        return [
            'can_read' => $can_read,
            'can_create' => $can_create,
            'can_approve' => $can_approve,
            'has_all' => ($can_read && $can_create && $can_approve)
        ];
    }

    public function edit($id)
    {
        $perms = $this->checkPermissions();
        $booking = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_read (or has_all) can edit, and only when status is 'pending'
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/manage-booking')->with('error', 'Anda tidak memiliki hak akses untuk mengedit data.');
        }
        
        if ($booking->status_booking !== 'pending') {
            return redirect()->to('/manage-booking')->with('error', 'Data hanya dapat diedit saat status "pending".');
        }
        
        if ($perms['can_read'] && !$perms['has_all']) {
            $customer_id = session()->get('id_customer');
            if ($booking->id_customer != $customer_id) {
                return redirect()->to('/manage-booking')->with('error', 'Anda hanya dapat mengedit data yang Anda input.');
            }
        }
        
        $data['booking'] = $booking;
        $data['lapangan'] = $this->lapanganModel->getAvailableFields();
        
        echo view('menu');
        echo view('edit_booking', $data);
    }

    public function update()
    {
        $perms = $this->checkPermissions();
        $id_booking = $this->request->getPost('id_booking');
        $booking = $this->pengaduanModel->find($id_booking);
        
        // Check permissions: only can_read (or has_all) can edit, and only when status is 'pending'
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/manage-booking')->with('error', 'Anda tidak memiliki hak akses untuk mengedit data.');
        }
        
        if ($booking->status_booking !== 'pending') {
            return redirect()->to('/manage-booking')->with('error', 'Data hanya dapat diedit saat status "pending".');
        }
        
        // If only can_read, check if this is their own data
        if ($perms['can_read'] && !$perms['has_all']) {
            $customer_id = session()->get('id_customer');
            if ($booking->id_customer != $customer_id) {
                return redirect()->to('/manage-booking')->with('error', 'Anda hanya dapat mengedit data yang Anda input.');
            }
        }
        
        $this->pengaduanModel->update($id_booking, [
            'id_lapangan' => $this->request->getPost('id_lapangan'),
            'tanggal_booking' => $this->request->getPost('tanggal_booking'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'catatan' => $this->request->getPost('catatan'),
        ]);
        
        return redirect()->to('/manage-booking')->with('success', 'Data booking berhasil diperbarui.');
    }

    public function delete($id)
    {
        $perms = $this->checkPermissions();
        $booking = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_read (or has_all) can delete, and only when status is 'pending'
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/manage-booking')->with('error', 'Anda tidak memiliki hak akses untuk menghapus data.');
        }
        
        if ($booking->status_booking !== 'pending') {
            return redirect()->to('/manage-booking')->with('error', 'Data hanya dapat dihapus saat status "pending".');
        }
        
        // If only can_read, check if this is their own data
        if ($perms['can_read'] && !$perms['has_all']) {
            $customer_id = session()->get('id_customer');
            if ($booking->id_customer != $customer_id) {
                return redirect()->to('/manage-booking')->with('error', 'Anda hanya dapat menghapus data yang Anda input.');
            }
        }
        
        $this->pengaduanModel->delete($id);
        return redirect()->to('/manage-booking')->with('success', 'Booking berhasil dihapus.');
    }

    public function confirm($id)
    {
        $perms = $this->checkPermissions();
        $booking = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_create (or has_all) can confirm, and only when status is 'pending'
        if (!$perms['can_create'] && !$perms['has_all']) {
            return redirect()->to('/manage-booking')->with('error', 'Anda tidak memiliki hak akses untuk mengkonfirmasi booking.');
        }
        
        if ($booking->status_booking !== 'pending') {
            return redirect()->to('/manage-booking')->with('error', 'Booking hanya dapat dikonfirmasi saat status "pending".');
        }
        
        $this->pengaduanModel->update($id, ['status_booking' => 'confirmed']);
        return redirect()->to('/manage-booking')->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function cancel($id)
    {
        $perms = $this->checkPermissions();
        $booking = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_approve (or has_all) can cancel, or user can cancel their own pending booking
        if (!$perms['can_approve'] && !$perms['has_all']) {
            if ($booking->status_booking === 'pending') {
                $customer_id = session()->get('id_customer');
                if ($booking->id_customer != $customer_id) {
                    return redirect()->to('/manage-booking')->with('error', 'Anda hanya dapat membatalkan booking Anda sendiri.');
                }
            } else {
                return redirect()->to('/manage-booking')->with('error', 'Anda tidak memiliki hak akses untuk membatalkan booking.');
            }
        }
        
        $this->pengaduanModel->update($id, ['status_booking' => 'cancelled']);
        return redirect()->to('/manage-booking')->with('success', 'Booking berhasil dibatalkan.');
    }

    public function complete($id)
    {
        $perms = $this->checkPermissions();
        $booking = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_approve (or has_all) can complete, and only when status is 'confirmed'
        if (!$perms['can_approve'] && !$perms['has_all']) {
            return redirect()->to('/manage-booking')->with('error', 'Anda tidak memiliki hak akses untuk menyelesaikan booking.');
        }
        
        if ($booking->status_booking !== 'confirmed') {
            return redirect()->to('/manage-booking')->with('error', 'Booking hanya dapat diselesaikan saat status "confirmed".');
        }
        
        $this->pengaduanModel->update($id, ['status_booking' => 'completed']);
        return redirect()->to('/manage-booking')->with('success', 'Booking berhasil diselesaikan.');
    }

    public function detail($id)
    {
        $data['booking'] = $this->pengaduanModel->getById($id);
        
        echo view('menu');
        echo view('detail_booking', $data);
    }

    public function bayar_booking($id_booking = null)
    {
        if (!$id_booking) {
            return redirect()->to('/manage-booking')->with('error', 'ID booking tidak ditemukan');
        }

        $booking = $this->pengaduanModel
            ->select('booking.*, customer.nama_customer, lapangan.nama_lapangan, lapangan.jenis_lapangan')
            ->join('customer', 'customer.id_customer = booking.id_customer', 'left')
            ->join('lapangan', 'lapangan.id_lapangan = booking.id_lapangan', 'left')
            ->where('booking.id_booking', $id_booking)
            ->first();

        if (!$booking) {
            return redirect()->to('/manage-booking')->with('error', 'Booking tidak ditemukan');
        }

        $data['booking'] = $booking;

        echo view('menu');
        echo view('bayar_booking', $data);
    }

    public function simpan_bukti()
    {
        $id_booking = $this->request->getPost('id_booking');
        $file = $this->request->getFile('bukti_pembayaran');

        if (!$id_booking || !$file->isValid()) {
            return redirect()->back()->with('error', 'Data atau file tidak valid');
        }

        // Buat nama file unik dan simpan di folder public/uploads
        $nama_file = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads', $nama_file);

        // Update field bukti_pembayaran di tabel booking
        $this->pengaduanModel->update($id_booking, [
            'bukti_pembayaran' => $nama_file,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/manage-booking')->with('success', 'Bukti pembayaran berhasil diunggah');
    }

}
