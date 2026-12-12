@extends('layout')
@section('contenido')
<h1>Gestión de proyectos</h1>
@if(session('mensaje'))<p>{{ session('mensaje') }}</p>@endif
<div class="actions"><a href="{{ route('proyectos.create') }}">Nuevo proyecto</a><a href="{{ route('proyectos.pdf') }}">Descargar informe PDF</a></div>
<section><table><thead><tr><th>Id</th><th>Nombre del proyecto</th><th>Fuente de fondos</th><th>Monto planificado</th><th>Monto patrocinado</th><th>Fondos propios</th><th>Acciones</th></tr></thead><tbody>
@forelse($proyectos as $p)
<tr><td>{{ $p->Id }}</td><td>{{ $p->NombreProyecto }}</td><td>{{ $p->fuenteFondos }}</td><td>{{ number_format($p->MontoPlanificado,2) }}</td><td>{{ number_format($p->MontoPatrocinado,2) }}</td><td>{{ number_format($p->MontoFondosPropios,2) }}</td><td><div class="actions"><a href="{{ route('proyectos.edit',$p) }}">Editar</a><form method="POST" action="{{ route('proyectos.destroy',$p) }}" onsubmit="return confirm('¿Eliminar este proyecto?')">@csrf @method('DELETE')<button>Eliminar</button></form></div></td></tr>
@empty<tr><td colspan="7">No hay proyectos registrados.</td></tr>@endforelse
</tbody></table></section>
@endsection