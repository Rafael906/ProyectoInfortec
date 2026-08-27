@extends('layouts.bootstrap')

@section('template_title')
    Marcas
@endsection

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span id="card_title">
                            {{ __('Marcas') }}
                        </span>
                        <div class="float-right">
                            <a href="{{ route('marcas.create') }}" class="btn btn-primary btn-sm float-right">
                                {{ __('Agregar Marca') }}
                            </a>
                        </div>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                @if ($message = Session::get('error'))
                    <div class="alert alert-danger m-4">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                <div class="card-body bg-white">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    <th>Nombre</th>
                                    <th>Estado</th>
                                    <th style="min-width: 220px;">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($marcas as $marca)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>{{ $marca->nombre }}</td>

                                        <td>
                                            @if ($marca->estado)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{-- Ver --}}
                                            <a class="btn btn-sm btn-primary"
                                               href="{{ route('marcas.show', $marca->id) }}">
                                                <i class="fa fa-fw fa-eye"></i>
                                                {{ __('Ver') }}
                                            </a>

                                            {{-- Editar --}}
                                            <a class="btn btn-sm btn-success"
                                               href="{{ route('marcas.edit', $marca->id) }}">
                                                <i class="fa fa-fw fa-edit"></i>
                                                {{ __('Modificar') }}
                                            </a>

                                            {{-- Eliminar en su propio form separado --}}
                                            <form action="{{ route('marcas.destroy', $marca->id) }}"
                                                  method="POST"
                                                  style="display: inline-block; margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="event.preventDefault(); confirm('¿Está seguro de eliminar?') ? this.closest('form').submit() : false;">
                                                    <i class="fa fa-fw fa-trash"></i>
                                                    {{ __('Eliminar') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {!! $marcas->withQueryString()->links() !!}
        </div>
    </div>
</div>

@endsection