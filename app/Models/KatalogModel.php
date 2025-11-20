<?php
namespace App\Models;
use CodeIgniter\Model;

class KatalogModel extends Model
{
    protected $table = 'katalog';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = ['nama_barang', 'stock', 'kategori', 'harga'];
    protected $returnType = 'array';
    
    public function getAllKatalog()
    {
        return $this->findAll();
    }
}