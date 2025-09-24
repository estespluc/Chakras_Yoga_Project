
      <!-- PLANES -->
 
<div class="container-fluid">
    <div class="container mt-4">
        <div class="table-responsive">
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>{{ __('admin.PlanName')}}</th>
                        <th>{{ __('admin.PlanType')}}</th>
                        <th>{{ __('admin.PlanChakra')}}</th>
                        <th>{{ __('admin.PlanNRoutine')}}</th>
                        <th>{{ __('admin.PlanDuration')}}</th>
                        <th>{{ __('admin.PlanDate')}}</th>
                        <th>{{ __('admin.PlanUsername')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($planesConDetalle as $plan)
                        <tr>
                            <td>{{ $plan->title }}</td>
                            <td>{{ $plan->type }}</td>
                            <td>
                                @foreach($plan->chakras as $chakra)
                                    {{ $chakra->name }}@if (!$loop->last), @endif
                                @endforeach
                            </td>
                            <td>{{ $plan->routines->count() }}</td>
                            <td>{{ $plan->routines->first()?->duration ?? 'N/A' }}</td>
                            <td>{{ $plan->created_at->format('Y-m-d') }}</td>
                            <td>{{ $plan->user?->username ?? 'Sin usuario' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        {{ $planesConDetalle->withQueryString()->fragment('collapsePlans')->links('pagination::bootstrap-5') }}
    </div>
</div>
