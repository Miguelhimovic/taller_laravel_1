<h2>Reporte de Empleados</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Salario</th>
            <th>Departamento</th>
        </tr>
    </thead>
    <tbody>
        @foreach($empleados as $emp)
        <tr>
            <td>{{ $emp->nombre ?? '' }}</td>
            <td>{{ $emp->salario ?? '' }}</td>
            <td>{{ $emp->departamento ?? '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
