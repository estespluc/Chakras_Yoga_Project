@extends('templates.base')

@section('title','Home')

@section('content')


<div class="position-relative text-center w-100">
    <h1 class="position-absolute pt-5 top-0 start-50 translate-middle-x text-black">
        {!! __('landing.tittle') !!}
    </h1>

    <!-- INTRO (Solo visible en escritorio) -->
    <div class="position-absolute me-5 top-50 start-50 bg-body rounded d-none d-md-flex justify-content-center align-items-center">
        <div class="shadow-lg m-4 p-3 bg-body-tertiary rounded">
            <p class="fs-6 mb-0">{!! __('landing.intro') !!}</p>
        </div>
    </div>

    <!-- FONDO -->
    <img class="img-fluid" src="img/pictures/yoga_img.jpg" alt="chakras">

    <!-- INTRO (Solo visible en móvil) -->
    <div class="d-block d-md-none mt-3 px-3">
        <div class="shadow-lg p-3 bg-body-tertiary rounded">
            <p class="fs-6 mb-0">{!! __('landing.intro') !!}</p>
        </div>
    </div>
</div>



<div class="main-home">
    <!-- CHAKRAS -->
    <div class="container-fluid d-flex p-1 m-2 justify-content-center align-items-center ">
        <div></div>
        <h1 >{!! __('landing.tittle2')!!}</h1>
    </div>
    <div class="p-1 m-2">
        <p>{!! __('landing.chakras_intro')!!}</p>
    </div>
    
    <div class="container-fluid d-flex justify-content-center align-items-center ">
        <div class=" d-flex  ">
            <img class="chakras_img" src="img/pictures/chakras_img.jpg" alt="chakras">
        </div>
    </div>

    <!-- CHAKRAS list -->
     <div class="container py-5">
      <div class="row justify-content-center">

        <!-- Chakra 1 -->
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="chakra-card">
            <h5>{{$chakras_list[0]->alt_name}}</h5>
            <img src="{{ asset('img/Muladhara.png')}}" alt="Muladhara" class="chakra-img">
            <h5>{{$chakras_list[0]->name}}</h5>
            <p>{{ __('landing.MuladharaText')}}</p>
          </div>
        </div>

        <!-- Chakra 2 -->
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="chakra-card">
            <h5>{{$chakras_list[1]->alt_name}}</h5>
            <img src="{{ asset('img/Svadhishthana.png')}}" alt="Svadhishthana" class="chakra-img">
            <h5>{{$chakras_list[1]->name}}</h5>
            <p>{{ __('landing.SvadhishthanaText')}}</p>
          </div>
        </div>

        <!-- Chakra 3 -->
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="chakra-card">
            <h5>{{$chakras_list[2]->alt_name}}</h5>
            <img src="{{ asset('img/Manipura.png')}}" alt="Manipura" class="chakra-img">
            <h5>{{$chakras_list[2]->name}}</h5>
            <p>{{ __('landing.ManipuraText')}}</p>
          </div>
        </div>

        <!-- Chakra 4 -->
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="chakra-card">
            <h5>{{$chakras_list[3]->alt_name}}</h5>
            <img src="{{ asset('img/Anahata.png')}}" alt="Anahata" class="chakra-img">
            <h5>{{$chakras_list[3]->name}}</h5>
            <p>{{ __('landing.AnahataText')}}</p>
          </div>
        </div>

        <!-- Chakra 5 -->
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="chakra-card">
            <h5>{{$chakras_list[4]->alt_name}}</h5>
            <img src="{{ asset('img/Vishuddha.png')}}" alt="Vishuddha" class="chakra-img">
            <h5>{{$chakras_list[4]->name}}</h5>
            <p>{{ __('landing.VishuddhaText')}}</p>
          </div>
        </div>

        <!-- Chakra 6 -->
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="chakra-card">
            <h5>{{$chakras_list[5]->alt_name}}</h5>
            <img src="{{ asset('img/Ajna.png')}}" alt="Ajna" class="chakra-img">
            <h5>{{$chakras_list[5]->name}}</h5>
            <p>{{ __('landing.AjnaText')}}</p>
          </div>
        </div>

        <!-- Chakra 7 -->
        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
          <div class="chakra-card" style="width: 100%; max-width: 300px;">
            <h5>{{$chakras_list[6]->alt_name}}</h5>
            <img src="{{ asset('img/Sahasrara.png')}}" alt="Sahasrara" class="chakra-img">
            <h5>{{$chakras_list[6]->name}}</h5>
            <p>{{ __('landing.SahasraraText')}}</p>
          </div>
        </div>

      </div>
    </div>
    

    <!-- YOGA PLANS -->

</div>





@endsection