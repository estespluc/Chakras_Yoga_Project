@extends('templates.base')

@section('title','Show Survey')

@section('content')

<div class="container mt-5">
    <h2 class="text-center mb-4">{{ __('profile.plansTittle') }}</h2>

    @if(!$plans_user->isEmpty())
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead class="table-light">
              <tr>
                  <th>{{ __('admin.PlanName') }}</th>
                  <th>{{ __('admin.PlanType') }}</th>
                  <th>{{ __('admin.PlanChakra') }}</th>
                  <th>{{ __('admin.PlanNRoutine') }}</th>
                  <th>{{ __('admin.PlanDuration') }}</th>
                  <th>{{ __('admin.PlanDate') }}</th>
                  <th>{{ __('profile.completedPlan') }}</th>
                  <th></th>
              </tr>
          </thead>
          <tbody>
              @foreach($plans_user as $plan)
              <tr>
                  <td>{{ $plan->title }}</td>
                  <td>{{ $plan->type ?? '-' }}</td>
                  <td>
                      @foreach($plan->chakras as $chakra)
                          {{ $chakra->name }}@if (!$loop->last), @endif
                      @endforeach
                  </td>
                  <td>{{ $plan->routines->count() }}</td>
                  <td>{{ $plan->routines->first()?->duration ?? 'N/A' }} min</td>
                  <td>{{ $plan->created_at->format('Y-m-d') }}</td>
                  <td>
                      <input class="form-check-input completed-checkbox" type="checkbox" value="1"
                          id="completedCheckbox_{{ $plan->id }}" data-plan-id="{{ $plan->id }}"
                          {{ $plan->completed ? 'checked' : '' }}>
                  </td>
                  <td class="d-flex justify-content-center gap-2">
                      <button class="btn btn-sm button_actions_s" data-bs-toggle="modal" data-bs-target="#planModal_{{ $plan->id }}">
                          <i class="bi bi-eye-fill"></i>
                      </button>

                      <a class="btn btn-sm button_actions_s generate-pdf-btn" href="{{ route('routinePDF', $plan->id) }}" title="Descargar PDF">
                          <i class="bi bi-file-earmark-pdf-fill"></i>
                      </a>

                      <form action="{{ route('myPlans.destroy', $plan->id) }}" method="POST" class="d-inline delete-plan-form">
                          @csrf
                          <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                          <button type="submit" class="btn btn-sm button_actions_s" title="Borrar Plan">
                              <i class="bi bi-trash-fill"></i>
                          </button>
                      </form>
                  </td>
              </tr>

              <!-- Modal con detalles completos del plan -->
              <div class="modal fade" id="planModal_{{ $plan->id }}" tabindex="-1" aria-labelledby="planModalLabel_{{ $plan->id }}" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $plan->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>{{ __('admin.PlanChakra') }}:</strong>
                                @foreach($plan->chakras as $chakra)
                                    {{ $chakra->name }}@if (!$loop->last), @endif
                                @endforeach
                            </p>

                            @foreach ($plan->routines as $routine)
                                @php
                                    $postures_consecration_ordered = $routine->postures()->where('order', 0)->orderBy('order')->get();
                                    $postures_warmup_ordered = $routine->postures()->where('type', 'warm_up')->orderBy('order')->get();
                                    $postures_regular_ordered = $routine->postures()->where('type', 'regular')->orderBy('order')->get();
                                    $postures_relaxation_ordered = $routine->postures()->where('type', 'relaxation')->orderBy('order')->get();
                                    $meditation = $routine->postures()->where('type', 'meditation')->orderBy('order')->first();
                                @endphp

                                <div class="mt-4">
                                    <h5 class=""><strong>{{ __('yoga_plan.ROUTINE') }} {{ $loop->iteration }}</strong></h5>
                                    <p><strong>{{ __('yoga_plan.Duration') }}:</strong> {{ session('selectedDuration') ?? 'N/A' }} min</p>

                                    <!-- Chakras -->
                                    <div class="mb-3">
                                        <h6>{{ __('yoga_plan.CHAKRASROUTINE') }}</h6>
                                        <div class="d-flex flex-wrap gap-3">
                                            @foreach ($chakras_obj as $chakra)
                                                <div class="border rounded p-2 text-center" style="width: 120px;">
                                                    <img src="{{ asset('img/' . $chakra->lotus_petal) }}" alt="{{ $chakra->name }}" class="img-fluid mb-1">
                                                    <div><strong>{{ $chakra->alt_name }}</strong></div>
                                                    <div>{{ $chakra->name }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Secciones de la rutina -->
                                    @foreach ([
                                        'CONSECRATION' => $postures_consecration_ordered,
                                        'WARM-UP' => $postures_warmup_ordered,
                                        'POSTURES' => $postures_regular_ordered,
                                        'RELAXATION' => $postures_relaxation_ordered
                                    ] as $section => $postures)
                                        <div class="mb-3">
                                            <h6>{{ __('yoga_plan.' . $section) }}</h6>
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach ($postures as $posture)
                                                    <div class="border rounded p-2 text-center" style="width: 180px;">
                                                        @if($posture->image)
                                                        <img src="{{ asset('img/Postures/' . $posture->image) }}" 
                                                        alt="{{ $posture->name }}" 
                                                        class="img-fluid mb-2 posture-image">
                                                        @endif
                                                        <strong>{{ $posture->name ?? 'Sin nombre' }}</strong><br>
                                                        <small>{{ $posture->description }}</small>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach

                                    <!-- Meditación -->
                                    <div class="mb-3">
                                        <h6>{{ __('yoga_plan.MEDITATION') }}</h6>
                                        @if ($meditation)
                                            <div class="border rounded p-2">
                                                <p>{{ $meditation->description }}</p>
                                            </div>
                                        @else
                                            <div class="text-muted fst-italic">{{ __('yoga_plan.noMeditationFound') }}</div>
                                        @endif
                                    </div>

                                </div>
                            @endforeach

                        </div>
                          <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                          </div>
                      </div>
                  </div>
              </div>
              @endforeach
          </tbody>
        </table>
      </div>
    @else
    <div class="alert alert-info text-center mt-5">
        <p>{{ __('profile.plansNoPlans') }}</p>
        <p>{{ __('profile.plansNoPlans2') }}</p>
    </div>
    @endif
</div>

<!-- Modal de carga PDF -->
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
