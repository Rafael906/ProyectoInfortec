@extends('layouts.bootstrap')

@section('template_title')
    Editar Roles de {{ $user->name }}
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Editar Roles — {{ $user->name }}</span>
                        <a href="{{ route('asignar-rol-usuario.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fa fa-fw fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body bg-white">
                    <form method="POST" action="{{ route('asignar-rol-usuario.update', $user->id) }}">
                        @csrf
                        @method('PUT')
                        @include('asignar_rol_usuario.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection