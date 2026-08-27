@extends('layouts.bootstrap')

@section('template_title')
    Asignación de Roles
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span id="card_title">Asignación de Rol a Usuario</span>
                        <a href="{{ route('asignar-rol-usuario.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-fw fa-plus"></i> Asignar Rol
                        </a>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                <div class="card-body bg-white">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Roles Asignados</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @forelse ($user->roles as $role)
                                            <span class="badge bg-success">{{ $role->name }}</span>
                                        @empty
                                            <span class="badge bg-secondary">Sin rol</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        <form action="{{ route('asignar-rol-usuario.destroy', $user->id) }}" method="POST">
                                            <a class="btn btn-sm btn-primary" href="{{ route('asignar-rol-usuario.show', $user->id) }}">
                                                <i class="fa fa-fw fa-eye"></i> Ver
                                            </a>
                                            <a class="btn btn-sm btn-success" href="{{ route('asignar-rol-usuario.edit', $user->id) }}">
                                                <i class="fa fa-fw fa-edit"></i> Modificar
                                            </a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="event.preventDefault(); confirm('¿Quitar todos los roles de este usuario?') ? this.closest('form').submit() : false;">
                                                <i class="fa fa-fw fa-trash"></i> Quitar Roles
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
            {!! $users->withQueryString()->links() !!}
        </div>
    </div>
</div>
@endsection