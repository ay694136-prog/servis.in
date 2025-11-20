<?php
namespace App\Controllers;
use App\Models\UserModel;

class User extends BaseController {
    public function index() {
        $model = new UserModel();
        $data['users'] = $model->findAll(); // Ambil semua data
        return view('user_view', $data);
    }
}