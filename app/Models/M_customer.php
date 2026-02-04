<?php

namespace App\Models;

use CodeIgniter\Model;

class M_customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'id_customer';

    protected $allowedFields = [
        'id_user',
        'nama_customer',
        'no_telepon',
        'alamat',
        'jenis_kelamin',
        'tanggal_lahir'
    ];

    protected $returnType = 'object';

    public function CustomerData()
    {
        return $this->select('customer.*, user.username, user.email')
                    ->join('user', 'user.id_user = customer.id_user', 'left')
                    ->findAll();
    }
    
    public function getById($id_customer)
    {
        return $this->select('customer.*, user.username, user.email')
                    ->join('user', 'user.id_user = customer.id_user', 'left')
                    ->where('customer.id_customer', $id_customer)
                    ->first();
    }

    public function getByUserId($id_user)
    {
        return $this->where('id_user', $id_user)
                    ->first();
    }

    public function createCustomer($data)
    {
        $this->insert($data);
        return $this->getInsertID();
    }

    public function updateCustomer($id_customer, $data)
    {
        return $this->update($id_customer, $data);
    }

    public function deleteCustomer($id_customer)
    {
        return $this->delete($id_customer);
    }
}
