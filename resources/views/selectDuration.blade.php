@extends('templates.base')

@section('title','Select_Duration')

@section('stepNumber','4/5') <!-- Number of the step in the form -->
@section('progressWidth','80') <!-- Porcentaje de la barra de progreso-->

  @if(session('selectedPlan')=="Day"){
    @section('backRoute', route('createroutine.select.plan'))<!-- URL de la página anterior-->
  }
  @else{
    @section('backRoute', route('createroutine.select.days'))<!-- URL de la página anterior-->
  }@endif


@section('content')

@include ('templates.navCreate')

<div class="main-routine">
    <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.6_tittle')}}</h2>
        <p>{{ __('yoga_plan.SelectDuration')}}</p>
        
    </div>
    
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
        <div class="container-fluid d-flex row p-1 m-2 justify-content-center align-items-center ">
             <div class="container-fluid m-5">
                <img src="{{ asset('img/pictures/time.png')}}" class="d-block mx-auto steps_images_plan_s  " alt="calendar">
            </div>
            <div class="container-fluid ">
                <form action="{{route('createroutine.select.duration.submit')}}" method="POST">
                @csrf
                <div class="d-flex flex-wrap gap-2 justify-content-center align-items-center">
                    <!-- Types of PLANS -->
                    <input type="radio" class="btn-check" id="30duration" name="duration" value="30" checked>
                    <label class="btn btn_options d-flex justify-content-center align-items-center" for="30duration"> {{ __('yoga_plan.30')}}</label>
        
                    <input type="radio" class="btn-check" id="45duration" name="duration" value="45">
                    <label class="btn btn_options d-flex justify-content-center align-items-center" for="45duration">{{ __('yoga_plan.45')}} </label>
        
                    <input type="radio" class="btn-check" id="60duration" name="duration" value="60">
                    <label class="btn btn_options d-flex justify-content-center align-items-center" for="60duration">{{ __('yoga_plan.60')}}  </label>

                    <input type="radio" class="btn-check" id="90duration" name="duration" value="90">
                    <label class="btn btn_options d-flex justify-content-center align-items-center" for="90duration">{{ __('yoga_plan.90')}}  </label>
                            
                </div>
        
                <!-- Botón de enviar -->
                
                <div class="d-flex flex-wrap mt-4 gap-2 justify-content-center align-items-center">
                    <button type="submit" class="button btn" >
                        <strong>  {{ __('yoga_plan.NEXT6')}} </strong>
                    </button>
                </div>
                
                </form>
            </div>
        </div>    
              
    </div>
</div>







@endsection