@extends('templates.base')

@section('title','Select_Chackras')

@section('stepNumber','1/5') <!-- Number of the step in the form -->
@section('progressWidth','20') <!-- Porcentaje de la barra d progreso-->

@php
    $backRoute = match (session('surveyType')) {
        'corta' => route('createroutine.select.survey', ['surveyType' => 'corta']), // URL de la página anterior - encuesta CORTA
        'larga' => route('createroutine.select.survey', ['surveyType' => 'larga']), // URL de la página anterior - encuesta LARGA
        default => route('createroutine.select.survey.edit'), // URL de la página anterior - encuesta LARGA
    };
@endphp

@section('backRoute', $backRoute)


@section('content')

@include ('templates.navCreate')

<div class="main-routine">
    <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.3_tittle_bis2')}}</h2>
    </div>
    
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
        <div class="container-fluid d-flex p-1 m-2 justify-content-center align-items-center ">

            <form  method="post" action="{{route('createroutine.select.chackras.submit')}}">
                @csrf
                <div class="d-flex flex-wrap gap-2 justify-content-center align-items-center">
                 <!-- Chakras -->
                    <!-- Si se han identificado chakras desequilibrados -->
                    
                    @if ($chakras_unbalanced_ordered->isNotEmpty())
                        <p>{{ __('yoga_plan.survey_subtittle_2')}}</p>    
                        @foreach ($chakras_unbalanced_ordered as $chakras_unbalanced)
                            <input type="hidden"  id="chakra{{$chakras_unbalanced->id}}" name="chakras[]" value="{{$chakras_unbalanced->name_en}}" checked>
                            <label class="btn_options p-4 d-flex justify-content-center align-items-center" for="chakra{{$chakras_unbalanced->id}}"> 
                                <img src="{{ asset('img/' .$chakras_unbalanced->lotus_petal)}}" alt="NAME" class="me-2" width="20" height="20">
                                {{ __('yoga_plan.'.$chakras_unbalanced->name_en)}}  
                            </label>
                        @endforeach

                    </div>
        
                    <!-- Botón de enviar -->
                    <div class="d-flex flex-wrap mt-4 gap-2 justify-content-center align-items-center">
                        <button type="submit" class="button btn" >
                            <strong> {{ __('yoga_plan.NEXT')}} </strong>
                        </button>
                    </div>    

                    <!-- Si NO se han identificado chakras desequilibrados -->    
                    @else 
                            <div>
                            <p class="text-center">
                                {{ __('yoga_plan.mensajeNoChakras1')}}
                            </p>
                            <p class="text-center">
                                {{ __('yoga_plan.mensajeNoChakras2')}}
                            </p>
                            </div>
                        
                            @foreach ($propuestosChakras as $chakras_propuestos)
                                <input type="hidden"  id="chakra{{$chakras_propuestos->id}}" name="chakras[]" value="{{$chakras_propuestos->name_en}}" checked>
                                <label class="btn_options p-4 d-flex justify-content-center align-items-center" for="chakra{{$chakras_propuestos->id}}"> {{ __('yoga_plan.'.$chakras_propuestos->name_en)}}  </label>
                            @endforeach
                        

                        <!-- Botón de VOLVER O ENVIAR -->
                        <div class="d-flex column mt-4 gap-2 justify-content-center align-items-center button-container">
                            <a class="button btn d-flex justify-content-center align-items-center " href={{$backRoute}}>
                                <strong>{{ __('yoga_plan.mensajeNoChakrasVolver')}}</strong>
                            </a>
                            <button type="submit" class="button btn" >
                                <strong> {{ __('yoga_plan.mensajeNoChakrasTodos')}} </strong>
                            </button>
                        </div>  



                    </div>    

                    @endif
                
                
            </form>
        </div>    
              
    </div>
</div>







@endsection