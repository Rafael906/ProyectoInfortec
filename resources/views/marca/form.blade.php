<div class="row padding-1 p-1">

    <div class="col-md-12">

        <div class="form-group mb-2 mb20">

            <label for="nombre" class="form-label">
                {{ __('Nombre') }}
            </label>

            <input 
                type="text" 
                name="nombre" 
                class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $marca?->nombre) }}"
                id="nombre"
            >

            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>Esta Marca ya esta creada</strong></div>') !!}

        </div>


        <input type="hidden" name="estado" value="1">

    </div>


    <div class="col-md-12 mt20 mt-2">

        <button type="submit" class="btn btn-primary">
            {{ __('Guardar') }}
        </button>

    </div>

</div>