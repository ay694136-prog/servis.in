<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model {
    protected $table = 'users'; // Sesuaikan nama tabel
    protected $allowedFields = ['nama', 'email'];
}