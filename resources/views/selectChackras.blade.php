@extends('templates.base')

@section('title','Select_Chackras')

@section('stepNumber','1/5') <!-- Number of the step in the form -->
@section('progressWidth','20') <!-- Pocentaje de la barra d progreso-->
@section('backRoute', route('createroutine.select'))<!-- URL de la página anterior-->

@php
    $selectedChakras = session('selectedChackras', []);
@endphp


@section('content')

@include ('templates.navCreate')

<div class="main-routine">
    <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.3_tittle')}}</h2>
        <p>{{ __('yoga_plan.SelectChakras')}}</p>
    </div>
    
    <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
        <div class="container-fluid d-flex flex-column flex-md-row justify-content-center align-items-center gap-4 p-1 m-2">
            <div class="container-fluid steps_images_plan m-5">
                    <img src="{{ asset('img/pictures/chakras_silueta_2.png')}}" class="d-block mx-auto steps_images_plan  " alt="chakras_silueta">
            </div>
            <div class="container-fluid w-20">
                <form  method="post" action="{{route('createroutine.select.chackras.submit')}}">
                @csrf
                <div class="d-flex flex-wrap gap-2 justify-content-center align-items-center">
                    <!-- Chakras -->
                    <input type="checkbox" class="btn-check" id="chakra7" name="chakras[]" value="Crown"
                        {{ in_array('Crown', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                    <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra7"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Crown_Tooltip') }}">

                        <img src="{{ asset('img/Sahasrara.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Crown')}}  
                    </label>
                    
                    <input type="checkbox" class="btn-check" id="chakra6" name="chakras[]" value="Third Eye"
                        {{ in_array('Third Eye', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                    <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra6"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Eye_Tooltip') }}">
                        
                        <img src="{{ asset('img/Ajna.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Third Eye')}}  
                    </label>
        
                    <input type="checkbox" class="btn-check" id="chakra5" name="chakras[]" value="Throat"
                        {{ in_array('Throat', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                    <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra5"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Throat_Tooltip') }}">
                        
                        <img src="{{ asset('img/Vishuddha.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Throat')}}  
                    </label>
        
                    <input type="checkbox" class="btn-check" id="chakra4" name="chakras[]" value="Heart"
                        {{ in_array('Heart', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                    <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra4"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Heart_Tooltip') }}">

                        <img src="{{ asset('img/Anahata.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Heart')}}  
                    </label>
        
                    <input type="checkbox" class="btn-check" id="chakra3" name="chakras[]" value="Solar Plexus"
                        {{ in_array('Solar Plexus', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                    <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra3"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Solar_Tooltip') }}">

                        <img src="{{ asset('img/Manipura.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Solar Plexus')}}  
                    </label>
        
                    <input type="checkbox" class="btn-check" id="chakra2" name="chakras[]" value="Sacral"
                        {{ in_array('Sacral', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                   <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra2"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Sacral_Tooltip') }}">

                        <img src="{{ asset('img/Svadhishthana.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Sacral')}} 
                    </label>
        
                    <input type="checkbox" class="btn-check" id="chakra1" name="chakras[]" value="Root"
                        {{ in_array('Root', $selectedChakras) ? 'checked' : '' }}><!--Valores seleccionados antes-->
                    <label class="btn btn_options d-flex justify-content-center align-items-center" 
                        for="chakra1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="right"
                        title="{{ __('yoga_plan.Root_Tooltip') }}">

                        <img src="{{ asset('img/Muladhara.png')}}" alt="NAME" class="me-2" width="20" height="20">
                        {{ __('yoga_plan.Root')}}  
                    </label>
                            
                </div>

                <!-- Errores validación -->
                @error('chakras')
                    <div class="alert text_red">{{ $message }}</div>
                @enderror

        
                <!-- Botón de enviar -->
                
                <div class="d-flex flex-wrap mt-4 gap-2 justify-content-center align-items-center">
                    <button type="submit" class="button btn" >
                        <strong> {{ __('yoga_plan.NEXT')}} </strong>
                    </button>
                </div>
                
                </form>
            </div>
        </div>    
              
    </div>
</div>







@endsection