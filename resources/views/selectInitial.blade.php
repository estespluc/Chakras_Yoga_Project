@extends('templates.base')

@section('title','Select_Initial')

@section('stepNumber','0/5') <!-- Number of the step in the form -->
@section('progressWidth','3') <!-- Porcentaje de la barra de progreso-->
@section('backRoute', route('showcreateroutine'))<!-- URL de la página anterior-->


@section('content')

    @include ('templates.navCreate')

    <div class="main-routine">
        <div class="container-fluid d-flex p-1 m-2 justify-content-center align-items-center ">
            <h2 >{{ __('yoga_plan.2_tittle')}}</h2>
        </div>
        <div class="container-fluid d-flex flex-column flex-md-row justify-content-center gap-3 p-1 m-2 align-items-center">
            <!-- CHAKRAS-->
            <div class="container-fluid d-flex row p-1 m-2 justify-content-between align-items-center">
                <div class="mb-3 steps_images">
                    <img src={{ asset('img/pictures/chakras_silueta.png')}} class="d-block mx-auto steps_images " alt="chakras_silueta">
                </div>
                <a  class="button d-flex btn justify-content-center align-items-center" href="{{route('createroutine.select.chackras')}}">
                    <strong>{{ __('yoga_plan.CHAKRAS')}} </strong>
                </a>
            </div>
            <!-- SURVEY-->
            <div class="container-fluid d-flex row p-1 m-2 justify-content-between align-items-center">
                
                <div class="mb-3 steps_images">
                    <img src={{ asset('img/pictures/survey.png')}} class="d-block mx-auto steps_images " alt="chakras_silueta">
                </div>
                
                <div class="dropdown">
                    <button class="button btn dropdown-toggle d-flex justify-content-center align-items-center" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <strong>{{ __('yoga_plan.SURVEY') }}</strong>
                    </button>
                    <ul class="dropdown-menu shadow-sm bg-white border border-secondary" aria-labelledby="dropdownMenuButton">
                        <li><a class="dropdown-item text-center w-100 fw-bold" href="{{ route('createroutine.select.survey', ['surveyType' => 'corta']) }}"><strong>{{ __('yoga_plan.SURVEY_short')}}</strong></a></li>
                        <li><a class="dropdown-item text-center w-100 fw-bold " href="{{ route('createroutine.select.survey', ['surveyType' => 'larga']) }}">{{ __('yoga_plan.SURVEY_long')}}</a></li>
                        @if(Auth()->user()->survey()->exists()) <!-- Si el usuario tiene ya creada y guardada una encuesta -->
                            <li><a class="dropdown-item text-center w-100s fw-bold" href="{{ route('createroutine.select.survey.edit') }}">{{ __('yoga_plan.SURVEY_exist')}} </a></li>
                        @endif
                    </ul>
                </div>

            </div>


        </div>
    </div>







@endsection