<h2>Reporte de Ventas</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Fecha</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ventas as $venta)
        <tr>
            <td>{{ $venta->id }}</td>
            <td>{{ $venta->cliente }}</td>
            <td>{{ $venta->producto }}</td>
            <td>{{ $venta->cantidad }}</td>
            <td>{{ $venta->precio }}</td>
            <td>{{ $venta->fecha }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
