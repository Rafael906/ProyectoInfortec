@extends('layouts.bootstrap')

@section('template_title')
    {{ $marca->nombre ?? __('Show') . " Marca" }}
@endsection

@section('content')

<section class="content container-fluid">

    <div class="row">

        <div class="col-md-12">

            <div class="card">


                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">


                    <div class="float-left">

                        <span class="card-title">
                            {{ __('Ver') }} Marca
                        </span>

                    </div>



                    <div class="float-right">

                        <a class="btn btn-primary btn-sm" href="{{ route('marcas.index') }}">
                            {{ __('Volver') }}
                        </a>

                    </div>


                </div>



                <div class="card-body bg-white">


                    <div class="form-group mb-2">

                        <strong>Nombre:</strong>

                        {{ $marca->nombre }}

                    </div>



                    <div class="form-group mb-2">

                        <strong>Estado:</strong>


                        @if($marca->estado)

                            <span class="badge bg-success">
                                Activo
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Inactivo
                            </span>

                        @endif


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>


@endsection