@extends('layouts.app')

@section('titulo', 'Detalle de Insumo')

@section('contenido')
    <h2>Detalle del Insumo ID: {{ $id }}</h2>
    <p><a href="{{ route('catalogo') }}">← Volver al catálogo</a></p>
@endsection