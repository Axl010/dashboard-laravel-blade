@extends('template')

@section('title','Categorías')

@push('css')
<script src="{{ asset('sweetalert/sweetalert2@11') }}"></script>
@endpush

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">Categorías</h3>
        <a href="{{ route('categorias.create') }}">
            <button class="btn btn-sm btn-primary">Agregar Categoría</button>
        </a> 
        <nav class="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('inicio') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Categorías</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                <table id="order-listing" class="table">
                    <thead>
                        <tr>
                            <th>Categoria</th>
                            <th>Descripcion</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categorias as $categoria)
                        <tr>
                            <td>{{$categoria->caracteristica->nombre}}</td>
                            <td>{{$categoria->caracteristica->descripcion}}</td>
                            <td>
                                @if ($categoria->caracteristica->estado == 'activo')
                                <span class="fw-bolder rounded bg-success text-white p-1">{{$categoria->caracteristica->estado}}</span>
                                @else
                                <span class="fw-bolder rounded bg-danger text-white p-1">{{$categoria->caracteristica->estado}}</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{route('categorias.edit', ['categoria' => $categoria])}}" method="get">
                                    @csrf
                                    <button type="submit" class="btn btn-inverse-primary btn-icon">
                                        <i class="fa fa-pen"></i>
                                    </button>
                                    @if ($categoria->caracteristica->estado == 'activo')
                                    <button type="button" class="btn btn-inverse-danger btn-icon" data-toggle="modal" data-target="#confirmModal-{{$categoria->id}}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    @else
                                    <button type="button" class="btn btn-inverse-success btn-icon" data-toggle="modal" data-target="#confirmModal-{{$categoria->id}}">
                                        <i class="fa fa-check"></i>
                                    </button>
                                    @endif
                                </form>
                            </td>
                        </tr>

                        <!-- Modal de Eliminación-->
                        <div class="modal fade" id="confirmModal-{{$categoria->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLongTitle">Mensaje de confirmación</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        {{$categoria->caracteristica->estado == 'activo' ? 'Estas seguro de eliminar la categoria?' : 'Estas seguro de activar la categoria?'}}
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                        <form action="{{ route('categorias.destroy',['categoria'=>$categoria->id]) }}" method="post">
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit" class="btn btn-primary">Confirmar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>

{{-- Sweet Alert --}}
@if (session('success'))
    <script>
        let mensaje = "{{ session('success') }}"
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
            Toast.fire({
            icon: "success",
            title: mensaje
        });
    </script>
@endif

@endsection

@push('js')
<script src="{{ asset('js/data-table.js') }}"></script>
@endpush