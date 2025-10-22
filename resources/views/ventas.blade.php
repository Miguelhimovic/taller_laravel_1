@extends('layout')
@section('content')
<h2>Ventas</h2>
<form method="POST" action="/ventas/procesar" class="mb-4">
    @csrf
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="ventas[0][id]" placeholder="ID">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="ventas[0][cliente]" placeholder="Cliente">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="ventas[0][producto]" placeholder="Producto">
        </div>
        <div class="col">
            <input type="number" class="form-control" name="ventas[0][cantidad]" placeholder="Cantidad">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="ventas[0][precio]" placeholder="Precio Unitario">
        </div>
        <div class="col">
            <input type="date" class="form-control" name="ventas[0][fecha]" placeholder="Fecha">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="ventas[1][id]" placeholder="ID">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="ventas[1][cliente]" placeholder="Cliente">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="ventas[1][producto]" placeholder="Producto">
        </div>
        <div class="col">
            <input type="number" class="form-control" name="ventas[1][cantidad]" placeholder="Cantidad">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="ventas[1][precio]" placeholder="Precio Unitario">
        </div>
        <div class="col">
            <input type="date" class="form-control" name="ventas[1][fecha]" placeholder="Fecha">
        </div>
    </div>
    <div class="row mb-2">
        <div class="col">
            <input type="text" class="form-control" name="ventas[2][id]" placeholder="ID">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="ventas[2][cliente]" placeholder="Cliente">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="ventas[2][producto]" placeholder="Producto">
        </div>
        <div class="col">
            <input type="number" class="form-control" name="ventas[2][cantidad]" placeholder="Cantidad">
        </div>
        <div class="col">
            <input type="number" step="0.01" class="form-control" name="ventas[2][precio]" placeholder="Precio Unitario">
        </div>
        <div class="col">
            <input type="date" class="form-control" name="ventas[2][fecha]" placeholder="Fecha">
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Procesar</button>
</form>

@if(isset($total_ventas))
    <h4>Resumen general</h4>
    <table class="table table-bordered w-auto mb-4">
        <tbody>
            <tr><th>Total de ventas realizadas</th><td>{{ $total_ventas }}</td></tr>
            <tr><th>Cliente que más gastó</th><td>{{ is_array($max_cliente) ? $max_cliente[0] : $max_cliente }}</td></tr>
            <tr><th>Producto más vendido</th><td>{{ is_array($top_producto) ? $top_producto[0] : $top_producto }}</td></tr>
        </tbody>
    </table>
@endif

@if(isset($totalesPorCliente) && count($totalesPorCliente))
    <h4>Totales de ventas por cliente</h4>
    <table class="table table-striped table-hover w-auto mb-4">
        <thead>
            <tr><th>Cliente</th><th>Total en ventas</th></tr>
        </thead>
        <tbody>
            @foreach($totalesPorCliente as $cliente => $total)
                <tr>
                    <td>{{ $cliente }}</td>
                    <td>{{ number_format($total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if(isset($totalesPorDia) && count($totalesPorDia))
    <h4>Totales de ventas por día</h4>
    <table class="table table-striped table-hover w-auto mb-4">
        <thead>
            <tr><th>Fecha</th><th>Total en ventas</th></tr>
        </thead>
        <tbody>
            @foreach($totalesPorDia as $fecha => $total)
                <tr>
                    <td>{{ $fecha }}</td>
                    <td>{{ number_format($total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<div class="mb-3">
    <form method="POST" action="/ventas/enviar-correo" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-success">Enviar correo con resultados</button>
    </form>

    <a href="/ventas/generar-pdf" class="btn btn-primary" target="_blank">Generar PDF</a>
</div>

@endsection
