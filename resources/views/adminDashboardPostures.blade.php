<div class="container-fluid">
    <div class="container mt-4">
        <div class="table-responsive">
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>{{ __('admin.PostureName') }}</th>
                        <th>{{ __('admin.PostureType') }}</th>
                        <th>{{ __('admin.PostureChakras') }}</th>
                        <th>{{ __('admin.PostureDescription') }}</th>
                        <th>{{ __('admin.PostureImage') }}</th>
                        <th>{{ __('admin.PostureOrder') }}</th>
                        <th>{{ __('admin.PostureTime') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posturasConDetalle as $posture)
                    <tr>
                        <td>{{ $posture->name }}</td>
                        <td>{{ __('admin.posture_types.' . $posture->type) }}</td>
                        <td>
                            @if($posture->chakras->isNotEmpty())
                                @foreach($posture->chakras as $chakra)
                                    {{ $chakra->name }}@if (!$loop->last), @endif
                                @endforeach
                            @else
                                --
                            @endif
                        </td>
                        <td>{{ $posture->description }}</td>
                        <td>
                            <img src="{{ asset('img/Postures/' . $posture->image) }}" alt="Posture Image" width="80" height="80">
                        </td>
                        <td>{{ $posture->order }}</td>
                        <td>{{ $posture->min_time }} s</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        {{ $posturasConDetalle->withQueryString()->fragment('collapsePostures')->links('pagination::bootstrap-5') }}
    </div>
</div>
