<!-- LANGUAGE DROPDOWN -->

<div class="dropdown nav-item">
  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-globe"></i>
  </a>
  <ul class="dropdown-menu dropdown-menu-end text-center">
    <li>
      <a class="dropdown-item @if(App::getLocale() == 'es') active bg-secondary-subtle text-dark @endif" href="{{route('changeLang', ['lang'=>'es'])}}">ES</a>
    </li>
    <li>
      <a class="dropdown-item @if(App::getLocale() == 'en') active bg-secondary-subtle text-dark @endif" href="{{route('changeLang', ['lang'=>'en'])}}">EN</a>
    </li>
  </ul>
</div>
