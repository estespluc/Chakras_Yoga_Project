@extends('templates.base')

@section('title','Create_Routine')

@section('content')


<div class="main-routine">
    <div class="container-fluid d-flex p-1 m-2 justify-content-center align-items-center ">
        <h2 class="text-center m-0" >{{ __('yoga_plan.1_tittle')}}</h2>
    </div>
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center  ">
       
        <!-- PASOS CREAR PLAN - CARROUSEL -->
        <div id="carouselExampleIndicators"  class="carousel slide carousel_container m-2 p-1">

          <!-- Indicadores -->
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
          </div>
      
          <!-- Slides -->
          <div class="carousel-inner text-center">
            <div class="carousel-item active">
              <div class="slide-content ">
                <div class="slide-text adaptive-warning w-100">
                  <h4 class="">{{ __('yoga_plan.Select1') }}</h4>
                </div>
                <div class="steps_images">
                    <img src="img/pictures/chakras_silueta_2.png" class="d-block mx-auto steps_images " alt="chakras_silueta">
                </div>
                <div class="slide-text pt-4">
                  <p>{{ __('yoga_plan.Select1_text') }}</p>
                </div>
              </div>
            </div>
        
            <div class="carousel-item">
              <div class="slide-content">
                <div class="slide-text adaptive-warning w-100">
                  <h4>{{ __('yoga_plan.Select2') }}</h4>
                </div>
                <div class="steps_images">
                    <img src="img/pictures/survey.png" class="d-block mx-auto steps_images " alt="survey">
                </div>
                <div class="slide-text pt-4">
                  <p> {{ __('yoga_plan.Select2_text') }}</p>
                </div>
              </div>
            </div>
        
            <div class="carousel-item">
              <div class="slide-content">
                <div class="slide-text adaptive-warning w-100">
                  <h4>{{ __('yoga_plan.Customize') }}</h4>
                </div>
                <div class="steps_images">
                    <img src="img/pictures/calendar.png" class="d-block mx-auto steps_images " alt="calendar">
                </div>
                <div class="slide-text pt-4">
                  <p>{{ __('yoga_plan.Customize_text') }}</p>
                </div>
              </div>
            </div>
        
            <div class="carousel-item">
              <div class="slide-content">
                <div class="slide-text adaptive-warning w-100">
                  <h4>{{ __('yoga_plan.Obtain') }}</h4>
                </div>
                <div class="steps_images">
                    <img src="img/pictures/planYoga.png" class="d-block mx-auto steps_images" alt="planYoga">
                </div>
                <div class="slide-text pt-4">
                  <p>{{ __('yoga_plan.Obtain_text') }}</p>
                </div>
              </div>
            </div>
          </div>
      
          <!-- Controles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <i class="bi bi-chevron-left fs-1 text-body"></i>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <i class="bi bi-chevron-right fs-1 text-body"></i>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>

        <!-- CREATE BOTÓN -->
        <div class="container-fluid d-flex p-1 mt-3 m-2 justify-content-center align-items-center">
            <a  class="button d-flex btn justify-content-center align-items-center" href="{{route('createroutine.select')}}">
                <strong> {{ __('yoga_plan.CREATE')}} </strong>
            </a>
        </div>  
        
        
        
    </div>
</div>








@endsection