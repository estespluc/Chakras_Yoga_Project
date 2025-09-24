@extends('templates.base')

@section('title','adminDashboard')

@section('content')

<div id="flash-message" 
     data-success="{{ session('success') }}"
     data-error="{{ session('error') }}">
</div>


<div class="main-home">
    <div class="text-center">
      <h1>{{ __('admin.1_tittle')}}</h1>
    </div>
    <div class="row m-5">
        <!-- Total Usuarios -->
        <div class="col-md-4">
            <div class="card text mb-3">
                <div class="card-header text-center">
                  <i class="bi bi-person-fill ms-2"></i>
                  {{ __('admin.statUsers')}}</div>
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $totalUsuarios }}</h5>
                </div>
            </div>
        </div>
    
        <!-- Total Planes -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header text-center ">
                  <i class="bi bi-calendar-check-fill ms-2"></i></i>
                  {{ __('admin.statPlans')}}</div>
                <div class="card-body">
                    <h5 class="card-title text-center"> {{ $totalPlanes }}</h5>
                </div>
            </div>
        </div>
        <!-- Total Posturas -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header text-center ">
                  <i class="bi bi-person-arms-up ms-2"></i>
                  {{ __('admin.statPostures')}}
                </div>
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $totalPostures }}</h5>
                </div>
            </div>
        </div>
            
    </div>
    <div class="accordion" id="accordionExample">
      <!-- USUARIOS -->  
      <div  class="accordion-item">
            <h2 class="accordion-header" id="headingUsers">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="true" aria-controls="collapseOne">
                    <strong>{{ __('admin.Users')}}</strong> 
                </button>
            </h2>
            <div id="collapseUsers" class="accordion-collapse collapse" data-bs-parent="#adminAccordion">
                <div class="accordion-body">
                    @include('adminDashboardUsers')
                </div>
            </div>
      </div>


      <!-- POSTURAS -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePostures" aria-expanded="false" aria-controls="collapseThree">
            <strong>{{ __('admin.Postures')}}</strong> 
          </button>
        </h2>
        <div id="collapsePostures" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            @include('adminDashboardPostures')
          </div>
        </div>
      </div>

      <!-- PLANES -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePlans" aria-expanded="false" aria-controls="collapseTwo">
            <strong>{{ __('admin.Plans')}}</strong> 
          </button>
        </h2>
        <div id="collapsePlans" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            @include('adminDashboardPlans')
          </div>
        </div>
      </div>
      
    </div>
        
    

</div>







@endsection