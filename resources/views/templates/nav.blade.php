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

    <!-- CENTRO (solo escritorio): Crear plan / Admin -->
    <div class="position-absolute top-50 start-50 translate-middle d-none d-xl-block">
      @if(Auth::check() && Auth::user()->role == "admin")
        <a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('home.Admin') }}</a>
      @elseif(Auth::check() && Auth::user()->role == "user")
        <a class="nav-link" href="{{ route('showcreateroutine') }}">{{ __('home.Create PLan') }}</a>
      @endif
    </div>

    <!-- BOTÓN HAMBURGUESA + controles móviles -->
    <div class="d-flex align-items-center gap-2 d-xl-none">
      @include('componentesYoga.languageMenu')
      <button onclick="cambiarTema()" class="btn nav-link p-1">
        <i id="dl-icon" class="bi bi-moon-fill"></i>
      </button>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarMobile" aria-controls="mainNavbarMobile" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <!-- COLAPSABLE SOLO MÓVIL -->
    <div class="collapse navbar-collapse d-xl-none mt-5" id="mainNavbarMobile">
      <ul class="navbar-nav flex-column text-center w-100">

        <!-- Link crear plan / admin en móvil -->
        @if(Auth::check() && Auth::user()->role == "admin")
          <li class="nav-item">
            <a class="nav-link fw-semibold" href="{{ route('admin.dashboard') }}">{{ __('home.Admin') }}</a>
          </li>
        @elseif(Auth::check() && Auth::user()->role == "user")
          <li class="nav-item">
            <a class="nav-link fw-semibold" href="{{ route('showcreateroutine') }}">{{ __('home.Create PLan') }}</a>
          </li>
        @endif


        <!-- Usuario en móvil -->
        <li class="nav-item">
          <!-- If LOGIN -->
          @if(Auth::check())
            @if(Auth::user()->role == "user")
              <li class="nav-item">
                <a class="nav-link" href="{{ route('usuario.perfil.show') }}">{{ __('home.myProfile') }}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ route('myPlans') }}">{{ __('home.myPlans') }}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ route('mySurvey') }}">{{ __('home.mySurvey') }}</a>
              </li>
            @endif
            <li class="nav-item">
              <a class="nav-link" href="{{ route('logout') }}">{{ __('home.Log_out') }}</a>
            </li>
          @else
            <li class="nav-item">
              <a class="nav-link" href="{{ route('register') }}">{{ __('home.Register') }}</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('login') }}">{{ __('home.Log_in') }}</a>
            </li>
          @endif


        </li>
      </ul>
    </div>

    <!-- CONTENIDO ESCRITORIO -->
    <div class="d-none d-xl-flex align-items-center gap-3 ms-auto">


      <!-- Usuario escritorio -->
      <div class="nav-item dropdown">
        @if(Auth::check())
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            {{ Auth::user()->name }} <i class="bi bi-person"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            @if(Auth::user()->role == "user")
              <li><a class="dropdown-item" href="{{ route('usuario.perfil.show') }}">{{ __('home.myProfile') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('myPlans') }}">{{ __('home.myPlans') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('mySurvey') }}">{{ __('home.mySurvey') }}</a></li>
            @endif
            <li><a class="dropdown-item" href="{{ route('logout') }}">{{ __('home.Log_out') }}</a></li>
          </ul>
        @else
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('register') }}">{{ __('home.Register') }}</a></li>
            <li><a class="dropdown-item" href="{{ route('login') }}">{{ __('home.Log_in') }}</a></li>
          </ul>
        @endif
      </div>

      <!-- Idioma -->
      @include('componentesYoga.languageMenu')

      <!-- Modo oscuro -->
      <button onclick="cambiarTema()" class="btn nav-link p-1">
        <i id="dl-icon" class="bi bi-moon-fill"></i>
      </button>

    </div>

  </div>
</nav>




@endif