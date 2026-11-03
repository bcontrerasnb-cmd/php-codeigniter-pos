<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use CodeIgniter\RESTful\ResourceController;

class Productos extends ResourceController
{
    protected $modelName = 'App\Models\ProductoModel';
    protected $format    = 'json';

    // GET /api/productos (Listar inventario)
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // POST /api/productos (Crear producto)
    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated(['message' => 'Producto registrado']);
        }
        return $this->fail($this->model->errors());
    }

    // PUT /api/productos/(:num) (Actualizar producto)
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Producto actualizado']);
        }
        return $this->fail($this->model->errors());
    }

    // DELETE /api/productos/(:num) (Eliminar producto)
    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['message' => 'Producto eliminado']);
        }
        return $this->failNotFound('Producto no encontrado');
    }
}