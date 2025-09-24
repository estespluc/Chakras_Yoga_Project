<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Routine PDF</title>
    <style>
        {!! file_get_contents(public_path('css/pdf-styles.css')) !!}
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center">{{ __('yoga_plan.8_tittle')}}</h1>
        <!--<p>PONER NOMBRE DEL PLAN)</p>-->

        <div class="container-custom ">
            <div class="container-inner">
                <div class="section-title page-break-area">PLAN</div>
                    <ul>
                        <li><strong> {{ __('yoga_plan.Type')}}</strong> {{ __('yoga_plan.' .session('selectedPlan')) }}</li>
                        <li><strong> {{ __('yoga_plan.Frecuency')}}</strong> {{ session('selectedDays') }} {{ __('yoga_plan.selectedDays')}} </li>
                        <li><strong> {{ __('yoga_plan.Routine Duration')}}</strong> {{ session('selectedDuration') }} {{ __('yoga_plan.selectedDuration')}}</li>
                    </ul>
                    
    
                </div>
                <div class="section-title page-break-area">CHAKRAS</div>
                <div class="rectangle-row">
                    @foreach ($chakras_obj as $chakra)
                        <div class="rectangle_chakra">
                            <div class="image-wrapper">
                                <img src="{{ public_path('img/' . $chakra->lotus_petal) }}" alt="{{ $chakra->name }}">
                            </div>
                            <div><strong>{{$chakra->alt_name}}</strong></div>
                            <div>({{ $chakra->name }})</div>
                            <div>{{ $chakra->description }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            
        </div>
        <div class="">
            @foreach ($routines as $routine)
                @php
                    $postures_consecration_ordered = $routine->postures()->where('order',0)->orderBy('order')->get();
                    $postures_warmup_ordered = $routine->postures()->where('type',"warm_up")->orderBy('order')->get();
                    $postures_regular_ordered = $routine->postures()->where('type',"regular")->orderBy('order')->get();
                    $postures_relaxation_ordered = $routine->postures()->where('type',"relaxation")->orderBy('order')->get();
                    $meditation = $routine->postures()->where('type',"meditation")->orderBy('order')->first();
                @endphp

                <div class="container-custom @if(!$loop->first) page-break-routine @endif">

                    <div class="section-title text-center">{{ __('yoga_plan.ROUTINE')}} {{ $loop->iteration }} </div>
                    <div class="text-left "><strong>{{ __('yoga_plan.Duration')}}</strong> {{ session('selectedDuration') }}min </div>

                    <div class="container-inner page-break-area">
                        <div class="section-title">{{ __('yoga_plan.CONSECRATION')}}</div>
                        @foreach ($postures_consecration_ordered as $posture)
                            <p>{{ $posture->description }}</p>
                        @endforeach
                    </div>

                    <div class="container-inner">
                        <div class="section-title">{{ __('yoga_plan.WARM-UP')}}</div>
                        <div class="rectangle-row">
                            @foreach ($postures_warmup_ordered as $posture)
                                <div class="rectangle page-break-area">
                                    <div class="image-wrapper">
                                        <img src="{{ public_path('img/Postures/' . $posture->image)  }}" alt="Postura">
                                    </div>
                                    <div><strong>{{ $posture->name }}</strong> ({{ $posture->min_time }} min)</div>
                                    <div class="rectangle-text">{{ $posture->description }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="container-inner page-break-area">
                        <div class="section-title">{{ __('yoga_plan.POSTURES')}}</div>
                        <div class="rectangle-row">
                            @foreach ($postures_regular_ordered as $posture)
                                <div class="rectangle page-break-area">
                                    <div class="image-wrapper">
                                        <img src="{{ public_path('img/Postures/' . $posture->image) }}" alt="{{ $posture->name }}">
                                    </div>
                                    <div><strong>{{ $posture->name }}</strong> ({{ $posture->min_time }} min)</div>
                                    <div class="rectangle-text">{{ $posture->description }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="container-inner page-break-area">
                        <div class="section-title ">{{ __('yoga_plan.RELAXATION')}}</div>
                        @foreach ($postures_relaxation_ordered as $posture)
                            <div class="image-description">
                                <img src="{{ public_path('img/Postures/' . $posture->image) }}" alt="Relaxation">
                                <p>{{ $posture->description }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="container-inner page-break-area">
                        <div class="section-title ">{{ __('yoga_plan.MEDITATION')}}</div>
                        <div class="image-description">
                            <img src="{{ public_path('img/Postures/' . $meditation->image) }}" alt="Meditation">
                            <p>{{ $meditation->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
