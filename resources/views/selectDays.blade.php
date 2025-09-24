@extends('templates.base')

@section('title','Select_Days')

@section('stepNumber','3/5') <!-- Number of the step in the form -->
@section('progressWidth','60') <!-- Porcentaje de la barra de progreso-->
@section('backRoute', route('createroutine.select.plan'))<!-- URL de la página anterior-->


@section('content')

@include ('templates.navCreate')

<div class="main-routine">
    <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.5_tittle')}}</h2>
        <p>{{ __('yoga_plan.SelectFrecuency')}}</p>
        
    </div>
    
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
        <div class="container-fluid d-flex row p-1 m-2 justify-content-center align-items-center ">

            <div class="container-fluid m-5">
                <img src="{{ asset('img/pictures/calendar.png')}}" class="d-block mx-auto steps_images_plan_s  " alt="calendar">
            </div>
            <div class="container-fluid ">

                <form action="{{route('createroutine.select.days.submit')}}" method="POST">
                @csrf
                <div class="d-flex flex-column gap-2 justify-content-center align-items-center">
                    <!-- Number of DAYS -->
                    <input type="radio" class="btn-check" id="dayly" name="daysSelect" value="7" onclick="toggleDaysSelection(false)" checked>
                    <label class="btn btn_options d-flex justify-content-center align-items-center" for="dayly"> {{ __('yoga_plan.Dayly')}}  </label>
        
                    <input type="radio" class="btn-check" id="seleccionar" name="daysSelect" value="select" onclick="toggleDaysSelection(true)">
                    <label class="btn btn_options d-flex justify-content-center align-items-center" for="seleccionar">{{ __('yoga_plan.SelectNumberDays')}} </label>
        
                    <!-- Contenedor de botones de radio para seleccionar días -->
                        <div id="daysContainer" class="daysActive">
                            <div class="container-fluid d-flex p-1 mt-2 justify-content-between align-items-center ">
                                <input type="radio" class="btn-check" id="oneDay" name="daysSelect" value="1" onclick="updateDays(1)">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="oneDay">{{ __('yoga_plan.1')}} </label>
                        
                                <input type="radio" class="btn-check"  id="twoDays" name="daysSelect" value="2" onclick="updateDays(1)">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="twoDays">{{ __('yoga_plan.2')}}</label>
                                
                                <input type="radio" class="btn-check" id="threeDays" name="daysSelect" value="3" onclick="updateDays(1)">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="threeDays">{{ __('yoga_plan.3')}}</label>
                        
                            </div>
                            <div class="container-fluid d-flex p-1 mt-2 justify-content-between align-items-center">
                                <input type="radio"  class="btn-check" id="fourDays" name="daysSelect" value="4" onclick="updateDays(1)">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="fourDays">{{ __('yoga_plan.4')}}</label>
                                
                                <input type="radio" class="btn-check" id="fiveDays" name="daysSelect" value="5" onclick="updateDays(1)">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="fiveDays">{{ __('yoga_plan.5')}}</label>
                                
                                <input type="radio"  class="btn-check"id="sixDays" name="daysSelect" value="6" onclick="updateDays(1)">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="sixDays">{{ __('yoga_plan.6')}}</label>
                            </div>    
                        </div>

                    <!-- Input oculto donde se almacena la selección final -->
                    <input type="hidden" id="daysInput" name="days" value="7">
                            
                </div>
        
                <!-- Botón de enviar -->
                
                <div class="d-flex flex-wrap mt-4 gap-2 justify-content-center align-items-center">
                    <button type="submit" class="button btn" >
                        <strong> {{ __('yoga_plan.NEXT5')}} </strong>
                    </button>
                </div>
                
                </form>
            </div>
        </div>    
              
    </div>
</div>







@endsection