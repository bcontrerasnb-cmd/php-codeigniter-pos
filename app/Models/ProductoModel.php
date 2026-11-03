<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table            = 'productos';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['codigo_barra', 'nombre', 'precio', 'stock', 'stock_minimo'];
    protected $useTimestamps    = false;
}