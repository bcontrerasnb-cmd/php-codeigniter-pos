<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Productos extends ResourceController
{
    protected $modelName = 'App\Models\ProductoModel';
    protected $format    = 'json';

    public function index()
    {
        $productos = $this->model->orderBy('nombre', 'ASC')->findAll();
        return $this->respond($productos);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if (empty($data['codigo_barra']) || empty($data['nombre'])) {
            return $this->failValidationErrors('El código de barras y el nombre son obligatorios.');
        }

        $existe = $this->model->where('codigo_barra', trim($data['codigo_barra']))->first();
        if ($existe) {
            return $this->failResourceExists('Ya existe un producto registrado con ese código de barras.');
        }

        $payload = [
            'codigo_barra' => trim($data['codigo_barra']),
            'nombre'       => trim($data['nombre']),
            'precio'       => (float) ($data['precio'] ?? 0),
            'stock'        => (int) ($data['stock'] ?? 0),
            'stock_minimo' => (int) ($data['stock_minimo'] ?? 5),
        ];

        $id = $this->model->insert($payload);
        if ($id) {
            return $this->respondCreated([
                'message'  => 'Producto registrado correctamente',
                'producto' => $this->model->find($id),
            ]);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $actual = $this->model->find($id);
        if (!$actual) {
            return $this->failNotFound('Producto no encontrado');
        }

        $data = $this->request->getJSON(true);
        $payload = [
            'codigo_barra' => trim($data['codigo_barra'] ?? $actual['codigo_barra']),
            'nombre'       => trim($data['nombre'] ?? $actual['nombre']),
            'precio'       => isset($data['precio']) ? (float) $data['precio'] : $actual['precio'],
            'stock'        => isset($data['stock']) ? (int) $data['stock'] : $actual['stock'],
            'stock_minimo' => isset($data['stock_minimo']) ? (int) $data['stock_minimo'] : $actual['stock_minimo'],
        ];

        if ($this->model->update($id, $payload)) {
            return $this->respond([
                'message'  => 'Producto actualizado correctamente',
                'producto' => $this->model->find($id),
            ]);
        }
        return $this->fail($this->model->errors());
    }

    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Producto no encontrado');
        }

        try {
            if ($this->model->delete($id)) {
                return $this->respondDeleted(['message' => 'Producto eliminado']);
            }
        } catch (\Throwable $e) {
            return $this->fail('No se puede eliminar un producto que ya posee historial de ventas.');
        }

        return $this->fail('No se pudo eliminar el producto');
    }
}