@extends('templates.base')

@section('title','Select_Chackras')

@section('stepNumber','0/5') <!-- Number of the step in the form -->
@section('progressWidth','10') <!-- Porcentaje de la barra de progreso-->
@section('backRoute', route('createroutine.select'))<!-- URL de la página anterior-->

@section('content')

@include ('templates.navCreate')

<div class="">
    <div id= "titulo_edit_survey" class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('yoga_plan.3_tittle_bis_update')}}</h2>
        <p>{{ __('yoga_plan.survey_subtittle_update')}}</p>
    </div>
    

    
    <form method="POST" id="survey-update-form" action="{{ route('createroutine.select.survey.edit') }}">
        @csrf
        @method('PATCH')
        <!-- Campo oculto para enviar el valor de Guardar o No Guardar la encuesta por el usuario -->
          <input type="hidden" name="save" id="save-update-survey" value="0"> <!-- Por defecto NO guardar -->

        <div class="container">
            <div class="row">
                <!-- Columna CUERPO -->
                <div class="col-md-6 col-12  mb-4">
                    <h3>{{ __('yoga_plan.char_physically_tittle') }}</h3>
                    
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                          <tr>
                            <th class="text-start"></th>
                            @foreach ([  __('yoga_plan.Never') => 1, __('yoga_plan.Sometimes') => 2, __('yoga_plan.Often') => 3, __('yoga_plan.Always') => 4] as $label => $value)
                                <th class="align-middle text-center">{{ $label }}<br></th>
                            @endforeach
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Características que representan los chakras -->
                          @foreach ($characteristics_body as $chakra_id => $characteristics)
                              @foreach ($characteristics as $characteristic)
                              <tr>
                              <td class="text-start">{{ $characteristic->description}}</td>
                              @foreach (['never' => 1, 'sometimes' => 2, 'often' => 3, 'always' => 4] as $label => $value)
                                  <td>
                                    <div class="form-check">
                                      {{-- Mostramos los valores del usuario de la encuesta existente --}}
                                      <input class="form-check-input" 
                                        type="radio" 
                                        name="responses[{{ $characteristic->id }}]" 
                                        value="{{ $value }}" 
                                        @if(isset($previous_responses[$characteristic->id]) && $previous_responses[$characteristic->id] == $value)
                                            checked
                                        @endif
                                        required>
                                    </div>
                                  </td>
                              @endforeach
                              </tr>
                            @endforeach  
                          @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Columna MENTE -->
                <div class="col-md-6 col-12 mb-4">
                    <h3>{{ __('yoga_plan.char_psycho_tittle') }}</h3>
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                          <tr>
                            <th class="text-start"></th>
                            @foreach ([  __('yoga_plan.Never') => 1, __('yoga_plan.Sometimes') => 2, __('yoga_plan.Often') => 3, __('yoga_plan.Always') => 4] as $label => $value)
                                <th class="align-middle text-center">{{ $label }}<br></th>
                            @endforeach
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Características que representan los chakras -->
                          @foreach ($characteristics_mind as $chakra_id => $characteristics)
                              @foreach ($characteristics as $characteristic)
                              <tr>
                              <td class="text-start">{{ $characteristic->description}}</td>
                                @foreach (['never' => 1, 'sometimes' => 2, 'often' => 3, 'always' => 4] as $label => $value)
                                    <td>
                                      <div class="form-check">
                                        {{-- Mostramos los valores del usuario de la encuesta existente --}}
                                      <input class="form-check-input" 
                                        type="radio" 
                                        name="responses[{{ $characteristic->id }}]" 
                                        value="{{ $value }}" 
                                        @if(isset($previous_responses[$characteristic->id]) && $previous_responses[$characteristic->id] == $value)
                                            checked
                                        @endif
                                        required>
                                      </div>
                                    </td>
                                @endforeach
                              </tr>
                              @endforeach
                          @endforeach  

                        </tbody>
                    </table>
                </div>
            </div>
            

            <div class="text-center">
                <button type="submit" id="survey-update-submit" class="btn button">
                  {{ __('yoga_plan.SurveySubmit') }}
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




@endsection