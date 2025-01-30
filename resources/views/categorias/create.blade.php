@extends('template')

@section('title','Crear categoría')

@push('css')
<link rel="stylesheet" href="{{ asset('bootstrap533/css/bootstrap.min.css')}}">
@endpush

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <nav class="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categorias.index') }}">Categorías</a></li>
                <li class="breadcrumb-item active">Crear categoría</li>
            </ol>
        </nav>
    </div>
    <div class="container">
        <form action="{{ route('categorias.store') }}" id="form" method="POST" class="needs-validation" novalidate>
            @csrf
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-9 col-sm-12">
                    <div class="d-flex align-items-center"> 
                        <a href="{{ route('categorias.index') }}" class="button-back text-dark">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                        <h2 class="h4 ml-2">Agregar Categoría</h2>
                    </div>
                </div>
                <div class="mb-3"></div>
                <div class="col-lg-6 col-md-9 col-sm-12">
                    <div class="card"> 
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nombre" class="form-label">Nombre *</label>
                                <input type="text" class="form-control form-control-sm" value="{{old('nombre')}}" name="nombre" id="nombre" tabindex="1" required/>
                            </div>
                            <div class="form-group">
                                <label for="descripcion" class="form-label">Descripción *</label>
                                <textarea class="form-control form-control-sm" name="descripcion" id="descripcion" rows="3" tabindex="2">{{old('descripcion')}}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-row-reverse mt-3">
                        <button type="submit" class="btn btn-primary btn-sm btn-submit" tabindex="3">Guardar</button>
                        <a href="{{ route('categorias.index')}}" role="button" class="btn btn-dark btn-sm btn-reset mr-2" tabindex="4">Cancelar</a>
                    </div>
                </div><!--/.col -->
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
@endpush