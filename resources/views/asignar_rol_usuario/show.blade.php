@extends('layouts.bootstrap')

@section('template_title')
    Roles de {{ $user->name }}
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Roles de {{ $user->name }}</span>
                        <a href="{{ route('asignar-rol-usuario.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fa fa-fw fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body bg-white">
                    <table class="table table-bordered">
                        <tr>
                            <th>Nombre</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Correo</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Roles Asignados</th>
                            <td>
                                @forelse ($user->roles as $role)
                                    <span class="badge bg-success me-1">{{ $role->name }}</span>
                                @empty
                                    <span class="text-muted">Sin roles asignados</span>
                                @endforelse
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection