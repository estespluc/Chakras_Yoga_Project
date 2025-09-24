@extends('templates.base')

@section('title','Select_Chackras')

@section('content')



<div class="">
    <div id= "titulo_edit_survey" class="container-fluid d-flex flex-column p-1 m-2 justify-content-center align-items-center ">
        <h2 >{{ __('profile.surveyTittle')}}</h2>
        
    </div>
    
  <!-- SI el USUARIO NO tiene SURVEY -->  
  @if (!$hasSurvey)
      <div class="alert alert-info text-center my-4">
          <p>{!! __('profile.no_survey_message') !!}</p>
      </div>

  <!-- SI el USUARIO tiene SURVEY -->     
  @else  
    <form method="POST" id="survey-readonly-editable-form" action="{{ route('createroutine.select.survey.edit') }}">
        @csrf
        @method('PATCH')
        <!-- Campo oculto para enviar el valor de que el usuario SÍ QUIERE ACTUALIZAR la SURVEY en la base de datos -->
          <input type="hidden" name="save" id="save-update-survey" value="1">
          <input type="hidden" name="userEditingSurveyProfile" id="save-update-survey" value="1"> 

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
                                      <input class="form-check-input inputDisabled" 
                                        type="radio" 
                                        name="responses[{{ $characteristic->id }}]" 
                                        value="{{ $value }}" 
                                        @if(isset($previous_responses[$characteristic->id]) && $previous_responses[$characteristic->id] == $value)
                                            checked
                                        @endif
                                        required
                                        disabled>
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
                                      <input class="form-check-input inputDisabled" 
                                        type="radio" 
                                        name="responses[{{ $characteristic->id }}]" 
                                        value="{{ $value }}" 
                                        @if(isset($previous_responses[$characteristic->id]) && $previous_responses[$characteristic->id] == $value)
                                            checked
                                        @endif
                                        required
                                        disabled>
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

            <div class="text-center EditSurvey_button" >
                <button 
                    type="submit" 
                    id="survey-readonly-editable-submit" 
                    class="btn button" 
                    data-save-text="{{ __('custom::js.SaveSurvey') }}"
                  >
                    {{ __('profile.EditSurvey') }}
                </button>

            </div>
        </div>
    </form>

  @endif
    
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