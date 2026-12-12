@extends('layout')
@section('contenido')
<h1>{{ $proyecto->exists ? 'Editar proyecto' : 'Nuevo proyecto' }}</h1>
<section><form method="POST" action="{{ $proyecto->exists ? route('proyectos.update',$proyecto) : route('proyectos.store') }}">
@csrf
@if($proyecto->exists) @method('PUT') @endif
@foreach(['NombreProyecto'=>'Nombre del proyecto','fuenteFondos'=>'Fuente de fondos','MontoPlanificado'=>'Monto planificado ($)','MontoPatrocinado'=>'Monto patrocinado ($)','MontoFondosPropios'=>'Fondos propios ($)'] as $campo=>$etiqueta)
<label for="{{ $campo }}">{{ $etiqueta }}</label>
<input id="{{ $campo }}" name="{{ $campo }}" value="{{ old($campo,$proyecto->$campo) }}" required @if(str_starts_with($campo,'Monto')) type="number" min="0" max="9999999999.99" step="0.01" @else type="text" maxlength="255" @endif>
@error($campo)<div class="error">{{ $message }}</div>@enderror
@endforeach
<div class="actions"><button>Guardar proyecto</button><a href="{{ route('proyectos.index') }}">Cancelar</a></div></form></section>
@endsection