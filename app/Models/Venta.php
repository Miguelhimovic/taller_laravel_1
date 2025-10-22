<?php
namespace App\Models;
class Venta {
    public $id;
    public $cliente;
    public $producto;
    public $cantidad;
    public $precio;
    public $fecha;
    public function __construct($id, $cliente, $producto, $cantidad, $precio, $fecha) {
        $this->id = $id;
        $this->cliente = $cliente;
        $this->producto = $producto;
        $this->cantidad = $cantidad;
        $this->precio = $precio;
        $this->fecha = $fecha;
    }
}
