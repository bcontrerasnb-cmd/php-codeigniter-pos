<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use CodeIgniter\RESTful\ResourceController;

class Ventas extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $db = \Config\Database::connect();
        $ventas = $db->table('ventas')
            ->orderBy('id', 'DESC')
            ->limit(50)
            ->get()
            ->getResultArray();

        foreach ($ventas as &$venta) {
            $venta['items'] = $db->table('detalle_ventas dv')
                ->select('dv.cantidad, dv.precio_unitario, p.nombre, p.codigo_barra')
                ->join('productos p', 'p.id = dv.producto_id', 'left')
                ->where('dv.venta_id', $venta['id'])
                ->get()
                ->getResultArray();
        }

        return $this->respond($ventas);
    }

    public function procesarVenta()
    {
        $db = \Config\Database::connect();
        $json = $this->request->getJSON(true);

        $items      = $json['items'] ?? [];
        $total      = (float) ($json['total'] ?? 0);
        $metodoPago = trim($json['metodo_pago'] ?? 'Efectivo');

        if (empty($items)) {
            return $this->fail('El carrito de compras está vacío.');
        }

        $db->transStart();

        $fechaVenta = date('Y-m-d H:i:s');
        $db->table('ventas')->insert([
            'total'       => $total,
            'metodo_pago' => $metodoPago,
            'fecha'       => $fechaVenta,
        ]);
        $ventaId = $db->insertID();

        $productoModel = new ProductoModel();

        foreach ($items as $item) {
            $producto = $productoModel->find($item['id']);

            if (!$producto || (int) $producto['stock'] < (int) $item['cantidad']) {
                $db->transRollback();
                return $this->fail('Stock insuficiente para el producto: ' . ($producto['nombre'] ?? 'Desconocido'));
            }

            $db->table('detalle_ventas')->insert([
                'venta_id'        => $ventaId,
                'producto_id'     => $item['id'],
                'cantidad'        => (int) $item['cantidad'],
                'precio_unitario' => (float) $item['precio'],
            ]);

            $nuevoStock = (int) $producto['stock'] - (int) $item['cantidad'];
            $productoModel->update($item['id'], ['stock' => $nuevoStock]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Error en la transacción de la venta.');
        }

        return $this->respondCreated([
            'status'      => 'success',
            'venta_id'    => $ventaId,
            'fecha'       => $fechaVenta,
            'metodo_pago' => $metodoPago,
            'total'       => $total,
        ]);
    }
}