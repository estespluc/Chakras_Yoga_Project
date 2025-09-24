@extends('templates.base')

@section('title','Select_Summary')

@section('stepNumber','5/5') <!-- Number of the step in the form -->
@section('progressWidth','100') <!-- Porcentaje de la barra de progreso-->
@section('backRoute', route('createroutine.select.duration'))<!-- URL de la página anterior-->


@section('content')

@include ('templates.navCreate')

 <div class="main-routine">
    <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.7_tittle')}}</h2>
        
    </div>
    
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
        <div class="container-fluid d-flex flex-column flex-md-row justify-content-center align-items-center gap-4 p-1 m-2">
            <div class="container-fluid m-5">
                <img src="{{ asset('img/pictures/planYoga.png')}}" class="d-block mx-auto steps_images_plan_m" alt="calendar">
            </div>
            <div class="container-fluid ">
                <form action="{{route('createroutine.select.summary.submit')}}" method="POST">
                @csrf
                <div class="d-flex flex-column gap-2 justify-content-center align-items-center">
                    <!-- SUMMARY of the PLAN -->
                    <div class="container-fluid d-flex p-1 mt-2 justify-content-between align-items-center ">
                        @foreach ( session('selectedChackras')  as $chackra)
                            <input type="hidden" id="{{$chackra}}" name="selectedChackras[]" value="{{$chackra}}">
                        @endforeach
                    </div>
                    <label class="btn_options p-4 d-flex justify-content-center align-items-center" for="chackras">
                        {{ __('yoga_plan.CHAKRASTOTAL') }} 
                        {{ implode(', ', array_map(function($item) { return __('yoga_plan.' . $item); }, session('selectedChackras'))) }}
                    </label>
        
                    <input type="hidden" name="typePlan" value="{{ session('selectedPlan') }}">
                    <label class=" btn_options p-4 d-flex justify-content-center align-items-center" for="weekPlan">{{ __('yoga_plan.' .session('selectedPlan') )}} </label>
        
                    <input type="hidden" name="days" value="{{ session('selectedDays') }}">
                    <label class=" btn_options p-4 d-flex justify-content-center align-items-center" for="monthPlan">{{ session('selectedDays') }} {{ __('yoga_plan.selectedDays')}}  </label>

                    <input type="hidden" name="duration" value="{{ session('selectedDuration') }} ">
                    <label class=" btn_options p-4 d-flex justify-content-center align-items-center" for="duration">{{ session('selectedDuration') }}{{ __('yoga_plan.selectedDuration')}} </label>
                            
                </div>
        
                
            </div>
             
        </div>  
        <div>
            <!-- Botón de enviar -->
                
                <div class="d-flex flex-wrap mt-4 gap-2 justify-content-center align-items-center">
                    <button type="submit" class="button btn" >
                        <strong> {{ __('yoga_plan.CREATEPLANFINAL')}} </strong>
                    </button>
                </div>
        
        </div>  
        </form>
            @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
            @endif
              
    </div>
    </div>


@endsection