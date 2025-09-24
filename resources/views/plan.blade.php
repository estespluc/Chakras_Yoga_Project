@extends('templates.base')

@section('title','Plan')

@section('content')

    <div class="main-routine">
        <div class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
            <h2 >{{ __('yoga_plan.8_tittle')}}</h2>
            <p>"{{$planCreated->title}}"</p>
            
            
            @php
                $routines = $planCreated->routines;
                $chakras_obj = $planCreated->chakras;
            @endphp

            
        </div>

        <div class="container-fluid d-flex row  p-1 m-2  align-items-center ">
            <div class="container-fluid d-flex p-1 m-2 justify-content-center align-items-center ">

                <div class="container-fluid d-flex flex-COLUMN p-1 mt-2 justify-content-between align-items-center ">
               
                  
                  <!-- Mostrar ROUTINES -->
                    @foreach ($routines as $routine)
                            @php
                              $postures_consecration_ordered=$routine->postures()->where('order',0)->orderBy('order')->get();
                              $postures_warmup_ordered=$routine->postures()->where('type',"warm_up")->orderBy('order')->get();
                              $postures_regular_ordered=$routine->postures()->where('type',"regular")->orderBy('order')->get();
                              $postures_relaxation_ordered=$routine->postures()->where('type',"relaxation")->orderBy('order')->get();
                              $meditation=$routine->postures()->where('type',"meditation")->orderBy('order')->first();
                              
                            @endphp

                              <div class="container-fluid d-flex flex-column p-1 mt-2 justify-content-between align-items-center">
                                <input type="radio" class="btn-check" id="{{ $loop->iteration }}" name="daysSelect" value="{{ $loop->iteration }}" onclick="toggleContainer({{ $loop->iteration }})">
                                <label class="btn btn_options2 d-flex justify-content-center align-items-center" for="{{ $loop->iteration }}">{{ __('yoga_plan.Routine')}} {{ $loop->iteration }}</label>
                              </div>
                          
                              <!-- Contenedor que se mostrará solo si el radio está seleccionado -->
                          <div id="container_plan_{{ $loop->iteration }}" class="container-plan container-custom flex-column" style="display: none;">
                                <div class="text-center section-title mb-4">{{ __('yoga_plan.ROUTINE')}} {{ $loop->iteration }} </div>
                                <div class="text-left m-3"><strong>{{ __('yoga_plan.Duration')}} </strong> {{ session('selectedDuration') }}min </div>


                            <!-- Container de CHACKRAS -->
                            <div class="container-inner">
                              <div class="d-flex justify-content-between">
                                <div class="section-title">{{ __('yoga_plan.CHAKRASROUTINE')}}</div>
                              </div>
                              <div class="rectangles-container">
                                @foreach ($chakras_obj as $chakra)
                                  <div class="rectangle">
                                    <div class="image-wrapper">
                                      <img src="{{ asset('img/' . $chakra->lotus_petal) }}" alt="{{ $chakra->name }}">
                                    </div>
                                    <div><strong>{{$chakra->alt_name}}</strong></div>
                                    <div><strong>{{$chakra->name}}</strong></div>
                                    <div>{{$chakra->description}}</div>
                                    
                                  </div>
                                @endforeach
                              </div>
                            </div>
                        
                            <!-- Container de CONSECRATION -->
                            <div class="container-inner">
                              <div class="d-flex justify-content-between">
                                <div class="section-title">{{ __('yoga_plan.CONSECRATION')}}</div>
                              </div>
                              @foreach ($postures_consecration_ordered as $posture_consecration)
                                  <div class="text-left">
                                    <div class="container-inner">
                                      <p>{{$posture_consecration->description}}</p>
                                    </div>
                                  </div>
                              @endforeach
                            </div>
                        
                            <!-- Container de WARM-UP (Posturas de Yoga) -->
                            <div class="container-inner">
                              <div class="d-flex justify-content-between">
                                <div class="section-title">{{ __('yoga_plan.WARM-UP')}}</div>
                              </div>
                              <div class="rectangles-container">
                                @foreach ($postures_warmup_ordered as $posture_warmup)
                                  <div class="rectangle">
                                    <img src="{{ asset('img/Postures/' . $posture_warmup->image)}}" alt="Postura 1">
                                    <div><strong>{{$posture_warmup->name}}</strong></div>
                                    <div class="rectangle-text">{{ $posture_warmup->description }}</div>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                        
                            <!-- Container de POSTURES (Posturas de Yoga 2) -->
                            <div class="container-inner">
                              <div class="d-flex justify-content-between">
                                <div class="section-title">{{ __('yoga_plan.POSTURES')}}</div>
                              </div>
                              <div class="rectangles-container">
                                @foreach ($postures_regular_ordered as $posture_regular)
                                  <div class="rectangle">
                                    <img src="{{ asset('img/Postures/' . $posture_regular->image) }}" alt="{{ $posture_regular->name }}">
                                    <div><strong>{{$posture_regular->name}} </strong>({{$posture_regular->min_time ." min"}})</div>
                                    <div>{{$posture_regular->description}}</div>
                                  </div>
                                @endforeach
                              </div>
                            </div>
                        
                            <!-- Container de RELAXATION -->
                            <div class="container-inner">
                              <div class="d-flex flex-row justify-content-left align-items-center">
                                <div class="section-title">{{ __('yoga_plan.RELAXATION')}}</div>
                                <p class="ms-3 mb-0">({{$posture_regular->min_time ." min"}})</p>
                              </div>
                              
                              @foreach ($postures_relaxation_ordered as $posture_relaxation)
                                <div class="image-description-container">
                                  <img src="{{ asset('img/Postures/' . $posture_relaxation->image)}}" alt="Imagen Relaxation">
                                  <div class="b-2 text-left">
                                    <p>{{ $posture_relaxation->description}}</p>
                                  </div>
                                </div>
                              @endforeach
                              
                            </div>
                        
                            <!-- Container de MEDITATION -->
                            <div class="container-inner">
                              <div class="d-flex flex-row justify-content-left align-items-center">
                                <div class="section-title">{{ __('yoga_plan.MEDITATION')}}</div>
                                <p class="ms-3 mb-0">{{ __('yoga_plan.MEDITATION_optional')}}</p>
                                <p class="ms-3 mb-0">({{$posture_regular->min_time ." min"}})</p>
                              </div>
                              <div class="image-description-container">
                                <img src="{{ asset('img/Postures/' . $meditation->image)}}" alt="Imagen Meditation">
                                <div class="text-left">
                                  <p>{{$meditation->description}}</p>
                                </div>
                              </div>
                            </div>
                        
                          </div>

                          
                        
                    @endforeach
                    
                    <div>
                      <a class="button d-flex btn justify-content-center align-items-center generate-pdf-btn" href="{{ route('routinePDF', $planCreated->id) }}">
                          <strong> PDF </strong>
                      </a>
                    </div>

                </div>
                
            </div>




        </div>
    </div>

<!-- MODAL que aparecerá con un spinning mientras se imprime PDF -->
    <div class="modal fade" id="pdfLoadingModal" tabindex="-1" aria-labelledby="pdfLoadingLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
          <div class="spinner-border text-primary mb-3" role="status"></div>
          <h5 class="modal-title" id="pdfLoadingLabel">{{ __('pdf.generatingPdf')}}</h5>
          <p class="mt-2">{{ __('pdf.please_wait')}}</p>
        </div>
      </div>
    </div>




    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif




@endsection