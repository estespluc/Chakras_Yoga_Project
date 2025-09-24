@extends('templates.base')

@section('title','adminDashboard')

@section('content')



<div class="main-home">
    
    
<div class="" id="crearUsuario" tabindex="-1" aria-labelledby="crearUsuarioLabel" aria-hidden="true">
    <div class="">
        <div class="content">
            <form action="{{ route('admin.adminUsers.store') }}" method="POST"  novalidate>
                @csrf
                <div class="header">
                    <h4 class="title" id="crearUsuarioLabel">{{ __('admin.UsersCreateUser')}}</h4>
                    
                </div>
                <div class="body">
                    <!-- Formulario tipo para crear/editar usuario -->
                    @include('adminDashboardUsersForm', ['user' => new \App\Models\User])
                </div>
                <div class="footer">
                    <div>
                        <button type="submit" class="btn btn-secondary">{{ __('admin.UsersCreate')}}</button>
                    </div>
                    <div class="mt-2">
                        <a class="btn btn-secondary" href="{{route('admin.dashboard')}}" >{{ __('admin.UsersCancel')}}</a>
                    </div>
                    

                </div>
            </form>
        </div>
    </div>
</div>
    

</div>







@endsection