<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use CodeIgniter\RESTful\ResourceController;

class Ventas extends ResourceController
{
    protected $format = 'json';

    public function procesarVenta()
    {
        $db = \Config\Database::connect();
        $json = $this->request->getJSON(true);
        
        $items = $json['items'] ?? [];
        $total = $json['total'] ?? 0;

        if (empty($items)) {
            return $this->fail('El carrito de compras está vacío.');
        }

        // Iniciar transacción de base de datos
        $db->transStart();

        // 1. Crear registro de venta cabecera
        $db->table('ventas')->insert([
            'total' => $total,
            'fecha' => date('Y-m-d H:i:s')
        ]);
        $ventaId = $db->insertID();

        $productoModel = new ProductoModel();

        // 2. Procesar detalles y actualizar stock
        foreach ($items as $item) {
            $producto = $productoModel->find($item['id']);

            if (!$producto || $producto['stock'] < $item['cantidad']) {
                $db->transRollback();
                return $this->fail("Stock insuficiente para el producto: " . ($producto['nombre'] ?? 'Desconocido'));
            }

            // Insertar detalle
            $db->table('detalle_ventas')->insert([
                'venta_id'       => $ventaId,
                'producto_id'    => $item['id'],
                'cantidad'       => $item['cantidad'],
                'precio_unitario'=> $item['precio']
            ]);

            // Descontar del inventario
            $nuevoStock = $producto['stock'] - $item['cantidad'];
            $productoModel->update($item['id'], ['stock' => $nuevoStock]);
        }

        // Confirmar transacción
        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Error en la transacción de la venta.');
        }

        return $this->respondCreated(['status' => 'success', 'venta_id' => $ventaId]);
    }
}