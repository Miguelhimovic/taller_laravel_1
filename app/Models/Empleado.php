<?php
namespace App\Models;
class Empleado {
    public $nombre;
    public $salario;
    public $departamento;

    // Nuevas propiedades para cálculos
    public $salarioNeto;
    public $salarioInteresCompuesto;
    public function __construct($nombre, $salario, $departamento) {
        $this->nombre = $nombre;
        $this->salario = $salario;
        $this->departamento = $departamento;
    }
}
