@extends('layout')
@section('content')
<h2>Empleados</h2>
<form method="POST" action="/empleados/procesar" class="mb-4">
    @csrf
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="empleados[0][nombre]" placeholder="Nombre">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="empleados[0][salario]" placeholder="Salario">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="empleados[0][departamento]" placeholder="Departamento">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="empleados[1][nombre]" placeholder="Nombre">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="empleados[1][salario]" placeholder="Salario">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="empleados[1][departamento]" placeholder="Departamento">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="empleados[2][nombre]" placeholder="Nombre">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="empleados[2][salario]" placeholder="Salario">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="empleados[2][departamento]" placeholder="Departamento">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="empleados[3][nombre]" placeholder="Nombre">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="empleados[3][salario]" placeholder="Salario">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="empleados[3][departamento]" placeholder="Departamento">
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Procesar</button>
</form>

@if(isset($empleados) && count($empleados))
<h3>Cálculos detallados por empleado</h3>
<table class="table table-striped table-bordered w-auto mb-4">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Salario Bruto</th>
            <th>Salario Neto</th>
            <th>Salario con Interés Compuesto (3 años, 5%)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($empleados as $e)
        <tr>
            <td>{{ $e->nombre }}</td>
            <td>{{ number_format($e->salario, 2) }}</td>
            <td>{{ number_format($e->salarioNeto, 2) }}</td>
            <td>{{ number_format($e->salarioInteresCompuesto, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

@if(isset($dept_avg) && count($dept_avg))
<h4>Promedio salarios por departamento:</h4>
<table class="table table-striped table-bordered w-auto">
    <thead>
        <tr>
            <th>Departamento</th>
            <th>Promedio Salarios</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dept_avg as $d => $avg)
        <tr>
            <td>{{ $d }}</td>
            <td>{{ number_format($avg, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<h4>Departamento con mayor salario promedio: {{ $max_dept }}</h4>

<form method="POST" action="/empleados/enviar-correo" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-success">Enviar correo con resultados</button>
</form>

<a href="/empleados/generar-pdf" class="btn btn-primary" target="_blank">Generar PDF</a>

@endif
@endsection
