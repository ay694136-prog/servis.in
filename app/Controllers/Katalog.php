<?php
namespace App\Controllers;
use App\Models\KatalogModel;

class Katalog extends BaseController
{
    protected $katalogModel;
    
    public function __construct()
    {
        $this->katalogModel = new KatalogModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Data Katalog Produk',
            'katalog' => $this->katalogModel->getAllKatalog()
        ];
        
        return view('katalog_view', $data);
    }
}