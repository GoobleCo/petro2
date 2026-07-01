@extends('layouts.app')

@section('titulo', 'Catálogo de Insumos')

@section('contenido')
    <h1>Catálogo de Hardware</h1>
    
    <ul>
        @forelse($insumos as $insumo)
            <li>
                {{ $loop->iteration }}. 
                <strong>{{ $insumo['nombre'] }}</strong> - ${{ $insumo['precio'] }}
            </li>
        @empty
            <li>No hay insumos cargados en el sistema.</li>
        @endforelse
    </ul>
@endsection