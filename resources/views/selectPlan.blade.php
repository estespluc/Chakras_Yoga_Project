@extends('templates.base')

@section('title','Select_Plan')

@section('stepNumber','2/5') <!-- Number of the step in the form -->
@section('progressWidth','40') <!-- Porcentaje de la barra de progreso-->

@php
    $backRoute = null;
    if (session('SurveyPlan') === true) {
        $backRoute = route('createroutine.select.survey.summary');
    } else {
        $backRoute = route('createroutine.select.chackras');  //URL de la página anterior
    }
@endphp

@section('backRoute', $backRoute)


@section('content')

@include ('templates.navCreate')

<div class="main-routine">
    <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.4_tittle')}}</h2>
        <p>{{ __('yoga_plan.SelectPlan')}}</p>
        
    </div>
    
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
        <div class="container-fluid d-flex row p-1 m-2 justify-content-center align-items-center ">
            <div class="container-fluid m-5">
                <img src="{{ asset('img/pictures/calendar.png')}}" class="d-block mx-auto steps_images_plan_s  " alt="calendar">
            </div>
            <div class="container-fluid ">

                <form action="{{route('createroutine.select.plan.submit')}}" method="POST">
                    
                    @csrf
                    <div class="d-flex flex-wrap gap-2 justify-content-center align-items-center">
                        <!-- Types of PLANS -->
                        <input type="radio" class="btn-check" id="dayPlan" name="planType" value="Day" checked required>
                        <label class="btn btn_options d-flex justify-content-center align-items-center" for="dayPlan"> {{ __('yoga_plan.Day')}}   </label>
                    
                        <input type="radio" class="btn-check" id="weekPlan" name="planType" value="Weekly" required>
                        <label class="btn btn_options d-flex justify-content-center align-items-center" for="weekPlan">{{ __('yoga_plan.Weekly')}} </label>
                    
                        <input type="radio" class="btn-check" id="monthPlan" name="planType" value="Monthly" required>
                        <label class="btn btn_options d-flex justify-content-center align-items-center" for="monthPlan">{{ __('yoga_plan.Monthly')}}  </label>

                    </div>
                
                    <!-- Botón de enviar -->

                    <div class="d-flex flex-wrap mt-4 gap-2 justify-content-center align-items-center">
                        <button type="submit" class="button btn" >
                            <strong> {{ __('yoga_plan.NEXT4')}} </strong>
                        </button>
                    </div>

                </form>
            </div>
        </div>    
              
    </div>
</div>







@endsection