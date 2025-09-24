<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
  <head> 
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!--<link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <title>@yield('title') - Your Chakra Yoga</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />


    

  </head>
  <body data-bs-theme="light" class="back_body">
    
    
    @if(session()->has('creatingPlanStart') && session('creatingPlanStart') === true ||Route::is('showcreateroutine'))
  <!-- HEADER Y NAV  Si estamos creando la rutina -->
      <header id="mainHeader" class="fixed-top bg-body">
          <div class="cabecera-1">
             <a href="{{route('home')}}">
                <img class="logo" src="{{ asset('img/logo.png') }}" alt="Logotipo">
              </a>
              
          </div>  
          <!--Navbar-->
          @include('templates.nav')  
      </header>

    
    @else  
    <!-- HEADER Y NAV Si NO estamos creando la rutina -->
    <header id="mainHeader" class="fixed-top bg-body">

        @include('templates.nav')  
        
    </header>

    
    @endif



    <main>
       
      <!--Main Content-->
      @yield('content')

    </main>

    <footer>
      @include('templates.footer')  
    </footer>

    <!--Traducciones mensajes alerta javaScript-->
     @include('componentesYoga.traducciones')
    
    <!--Mensajes Toast de Laravel - Bootstrap-->
     @include('componentesYoga.toasts')

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!--Main JAVASCRIPT-->
    <script src="{{ asset('js/app.js') }}" type=""></script>   
    <noscript>El navegador no soporta javaScript</noscript>


  </body>
</html>