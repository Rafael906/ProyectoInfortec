<div class="row padding-1 p-1">
    <div class="col-md-12">

        {{-- Campo usuario (solo lectura en edición, seleccionable en creación) --}}
        <div class="form-group mb-2">
            <label for="user_id" class="form-label">{{ __('Usuario') }}</label>
            @if(isset($user) && $user->exists)
                <input type="text" class="form-control" 
                    value="{{ $user->name }} ({{ $user->email }})" disabled>
            @else
                <select name="user_id" id="user_id"
                    class="form-control @error('user_id') is-invalid @enderror">
                    <option value="">-- Seleccionar usuario --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
                {!! $errors->first('user_id', '<div class="invalid-feedback"><strong>Esta Rol ya esta asignado</strong></div>') !!}
            @endif
        </div>

        {{-- Roles: checkbox múltiple en edición, select simple en creación --}}
        <div class="form-group mb-2">
            <label class="form-label">{{ __('Rol') }}</label>
            @if(isset($user) && $user->exists)
                @foreach ($roles as $role)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                            name="roles[]"
                            value="{{ $role->id }}"
                            id="role_{{ $role->id }}"
                            {{ $user->roles->contains($role->id) ? 'checked' : '' }}>
                        <label class="form-check-label" for="role_{{ $role->id }}">
                            {{ $role->name }}
                        </label>
                    </div>
                @endforeach
                {!! $errors->first('roles', '<div class="text-danger mt-1"><strong>:message</strong></div>') !!}
            @else
                <select name="role_id" id="role_id"
                    class="form-control @error('role_id') is-invalid @enderror">
                    <option value="">-- Seleccionar rol --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                {!! $errors->first('role_id', '<div class="invalid-feedback"><strong>:message</strong></div>') !!}
            @endif
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Guardar') }}</button>
    </div>
</div>