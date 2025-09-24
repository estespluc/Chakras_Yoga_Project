 <!-- NAV Si estamos creando la rutina - 2 -->

<nav  class=" navbar navbar-expand-xl navbar-light nav_create" aria-label="Sixth navbar example">
  <div class="container-fluid d-flex justify-content-center">
    <div class="d-flex justify-content-between align-items-center w-100 progress_bar_container ">
    
      <div class="d-flex justify-content-center align-items-center">
      <a class="nav-link" aria-current="page" href=@yield('backRoute')>
        <i class="fas fa-arrow-left icon"></i>
      </a>
      </div>
      <div id="progress_bar" class="progress flex-grow-1 mx-3" style="height: 15px;" role="progressbar" aria-label="Basic example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
          <div class="progress-bar  progress_bar" style="width: @yield('progressWidth')%" ></div>
      </div>
      <div class="d-flex justify-content-center align-items-center">
      <div class="me-5">
        <span class="text-body">@yield('stepNumber')</span>
      </div>
            

      </div>

    </div>
  </div>

</nav>
