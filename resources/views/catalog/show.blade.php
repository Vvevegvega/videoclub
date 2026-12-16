@extends('layouts.master')

@section('content')
    <div class="row">
        <div class="col-sm-4">
            {{-- TODO: Imagen de la película --}}
            <img src="{{ $pelicula['poster'] }}" style="height:200px"/>
        </div>
        <div class="col-sm-8">
            {{-- TODO: Datos de la película --}}
            <h1 style="min-height:45px;margin:5px 0 10px 0">
                {{ $pelicula['title'] }}
            </h1>
            <h4>Año:{{ $pelicula['year'] }}</h4>
            <h4>Director/a: {{ $pelicula['director'] }}</h4>

            <p><strong>Resumen:</strong> {{ $pelicula['synopsis'] }}</p>
            
            @if($pelicula['rented'])
                <p><strong>Estado:</strong> Película actualmente alquilada.</p>
            @else
                <p><strong>Estado:</strong> Pelicula disponible. </p>
            @endif
            <!-- TODO qui creo que puedo hacer que sea mejor adaptable 
                para movil, conseguir que esto sea una row que cuando 
                es pequeño se pongan todos en columna -->
            <div>
                @if($pelicula['rented'])
                    <a class="btn btn-danger text-white">Devolver película</a>
                @else
                    <a class="btn btn-primary text-white">Alquilar película</a>
                @endif
                <a class="btn btn-warning text-white" href="{{ url('/catalog/edit/' . $id) }}">Editar película</a>
                <a class="btn btn-default" href="{{ url('/catalog')}}">volver al listado</a>
            </div>
        </div>
    </div>
@endsection