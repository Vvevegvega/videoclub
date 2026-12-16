@extends('layouts.master')

@section('content')
    <div class="row justify-content-center">
        <div class="col-sm-4 col-sm-offset-4">
            <h1>Modificar película</h1>
            <form method='POST' action="">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="title">Título</label>
                    <input class="form-control" id="title" name="title" type="text" value="{{$pelicula['title']}}">
                </div>
                <div class="form-group">
                    <label for="year">Año</label>
                    <input class="form-control" id="year" name="year" type="text" value="{{$pelicula['year']}}">
                </div>
                <div class="form-group">
                    <label for="director">Director/a</label>
                    <input class="form-control" id="director" name="director" type="text" value="{{$pelicula['director']}}">
                </div>
                <div class="form-group">
                    <label for="poster">Poster</label>
                    <input class="form-control" id="poster" name="poster" type="text" value="{{$pelicula['poster']}}">
                </div>
                <div class="form-group">
                    <label for="synopsis">Resumen</label>
                    <textarea class="form-control" id="synopsis" name="synopsis" rows="3">{{$pelicula['synopsis']}}</textarea>
                </div>
                <button type="submit" class="btn btn-primary mb-2">Modificar película</button>
            </form>
        </div>
    </div>
@endsection