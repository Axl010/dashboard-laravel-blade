@extends('template')

@section('title', 'Crear Producto')

@push('css')
    <style>
        #descripcion{
            resize:none;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('bootstrap533/css/bootstrap.min.css') }}">

@endpush

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <nav class="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Productos</a></li>
                <li class="breadcrumb-item active">Crear Producto</li>
            </ol>
        </nav>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-10 col-sm-12">
                <div class="d-flex align-items-center"> 
                    <a href="{{ route('productos.index') }}" class="button-back text-dark">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    <h2 class="h4 ml-2">Agregar Producto</h2>
                </div>
            </div>
            <div class="mb-3"></div>
            <div class="col-lg-6 col-md-9 col-sm-12 mb-3">
                <form action="{{ route('productos.store') }}" id="form" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control form-control-sm" name="codigo" id="codigo" value="{{old('codigo')}}" tabindex="1"/>
                                @error('codigo')
                                    <small class="text-danger">{{$mensaje}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="producto" class="form-label">Título *</label>
                                <input type="text" class="form-control form-control-sm" name="producto" id="producto" value="{{old('titulo')}}" tabindex="2"/>
                                @error('titulo')
                                    <small class="text-danger">{{$mensaje}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{old('descripcion')}}</textarea>
                                @error('descripcion')
                                    <small class="text-danger">{{$mensaje}}</small>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="marca_id" class="form-label">Marca</label>
                                <select class="form-select form-select-sm" id="marca_id" name="marca_id" tabindex="4">
                                    @foreach ($marcas as $marca)
                                        <option value="{{$marca->id}}">{{$marca->caracteristica->nombre}}</option>
                                    @endforeach
                                </select>
                                @error('marca_id')
                                    <small class="text-danger">{{$mensaje}}</small>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="foto" class="form-label">Foto del Producto</label>
                                <input type="file" class="form-control form-control-sm" name="foto" id="foto" accept="image/*" tabindex="5"/>
                            </div>
                            <!-- Vista previa de la imagen -->
                            <div class="form-group vista-img">
                                <label class="form-label">Vista previa</label>
                                <img id="imgPreview" class="mx-auto d-block text-center" src="" alt="Selecciona una Imagen"/>                                                              
                            </div>
                            <div class="form-group">
                                <label for="precio" class="form-label">Precio *</label>
                                <input type="text" class="form-control form-control-sm" name="precio" id="precio" tabindex="6" placeholder="$ 0.00"/>
                            </div>
                            <div class="form-group mb-3">
                                <label for="categoria_id" class="form-label">Categoría</label>
                                <select class="form-select form-select-sm" id="categoria_id" name="categoria_id" tabindex="7">
                                    @foreach ($categorias as $categoria)
                                        <option value="{{$categoria->id}}">{{$categoria->caracteristica->nombre}}</option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                    <small class="text-danger">{{$mensaje}}</small>
                                @enderror
                            </div>
                        </div> 
                    </div> 
                </form>
            </div>

            <div class="col-lg-3 col-md-9 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="estado" class="form-label bold">Estado</label>
                            <select class="form-select form-select-sm" id="estado" name="estado" tabindex="7">
                                <option value="activo" selected>Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-row-reverse mt-4">
                    <input type="submit" class="btn btn-primary btn-sm btn-submit" id="habilitar" name="Guardar" value="Guardar" tabindex="8">
                    <a href="{{ route('productos.index') }}" role="button" class="btn btn-secondary btn-sm btn-reset  mr-2" tabindex="9">Cancelar</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
@endpush