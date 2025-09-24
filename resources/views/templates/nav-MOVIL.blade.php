@if(session()->has('creatingPlanStart') && session('creatingPlanStart') === true ||Route::is('showcreateroutine'))

 <!-- NAV Si estamos creando la rutina - 1 -->
<nav  class="navbar navbar-expand-xl navbar-light" aria-label="Sixth navbar example">
  <div class="container-fluid d-flex justify-content-between">
    
    <div class="d-flex justify-content-center align-items-center">
      <!-- LANGUAGE DROPDOWN -->
          @include('componentesYoga.languageMenu')
      <!-- DARK/LIGHT BUTTON -->
      <button onclick="cambiarTema()" class="btn rounded-fill"><i id="dl-icon" class="bi bi-moon-fill"></i></button>
    </div>
  </div>

</nav>


@else
<!-- NAV Si NO estamos creando la rutina -->

<nav class="navbar navbar-expand-xl navbar-light bg-body w-100">
  <div class="container-fluid position-relative d-flex justify-content-between align-items-center">

    <!-- LOGO -->
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <img src="{{ asset('img/logo.png') }}" alt="Logo" class="me-2" style="height: 40px;">
      <span class="fs-3">{{ __('home.Your Chakra Yoga') }}</span>
    </a>

    <!-- "CREAR PLAN / ADMIN" SOLO EN ESCRITORIO -->
    <div class="position-absolute top-50 start-50 translate-middle d-none d-xl-block">
      @if(Auth::check() && Auth::user()->role == "admin")
        <a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('home.Admin') }}</a>
      @elseif(Auth::check() && Auth::user()->role == "user")
        <a class="nav-link" href="{{ route('showcreateroutine') }}">{{ __('home.Create PLan') }}</a>
      @endif
    </div>

    <!-- BOTÓN HAMBURGUESA -->
    <div class="d-flex align-items-center gap-2">
      <!-- SOLO MÓVIL: idioma + modo oscuro -->
      <div class="d-flex d-xl-none align-items-center gap-2">
          @include('componentesYoga.languageMenu')
        <button onclick="cambiarTema()" class="btn nav-link p-1">
          <i id="dl-icon" class="bi bi-moon-fill"></i>
        </button>
      </div>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <!-- CONTENIDO COLAPSABLE -->
    <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
      <ul class="navbar-nav align-items-xl-center flex-column flex-xl-row ms-xl-auto">

        <!-- CREAR PLAN para móvil -->
        @if(Auth::check() && Auth::user()->role == "admin")
          <li class="nav-item d-xl-none text-center">
            <a class="nav-link fw-semibold" href="{{ route('admin.dashboard') }}">{{ __('home.Admin') }}</a>
          </li>
        @elseif(Auth::check() && Auth::user()->role == "user")
          <li class="nav-item d-xl-none text-center ">
            <a class="nav-link fw-semibold" href="{{ route('showcreateroutine') }}">{{ __('home.Create PLan') }}</a>
          </li>
        @endif

        <!-- USUARIO -->
        <li class="nav-item dropdown text-center">
          @if(Auth::check())        <!--If Login -->
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            {{ Auth::user()->name ?? '' }} <i class="bi bi-person"></i>
          </a>
          <ul class="dropdown-menu text-center text-xl-start">
            @if(Auth::check() && Auth::user()->role == "user")
              <li><a class="dropdown-item" href="{{ route('usuario.perfil.show') }}">{{ __('home.myProfile') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('myPlans') }}">{{ __('home.myPlans') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('mySurvey') }}">{{ __('home.mySurvey') }}</a></li>
            @endif
            <li><a class="dropdown-item" href="{{ route('logout') }}">{{ __('home.Log_out') }}</a></li>
          </ul>
        
        @else
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('img/private.png') }}" alt="Zona privada">
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('register')}}">{{ __('home.Register')}}</a></li>
            <li><a class="dropdown-item" href="{{route('login')}}">{{ __('home.Log_in')}}</a></li>
            
          </ul>
        </li>  
        @endif

        <!-- SOLO ESCRITORIO: idioma + modo oscuro -->
        <li class="nav-item d-none d-xl-block">
          @include('componentesYoga.languageMenu')
        </li>

        <li class="nav-item d-none d-xl-block">
          <button onclick="cambiarTema()" class="btn nav-link">
            <i id="dl-icon" class="bi bi-moon-fill"></i>
          </button>
        </li>

      </ul>
    </div>
  </div>
</nav>



@endif