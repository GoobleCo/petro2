@extends('layouts.app')

@section('titulo', 'Inicio - Mi Laboratorio')

@section('contenido')
    <h1>Bienvenido, {{ $alumno }}!</h1>

    @if($esAdmin)
        <p><strong>Estado:</strong> Tienes permisos de edición.</p>
    @else
        <p><strong>Estado:</strong> Modo de solo lectura.</p>
    @endif
@endsection