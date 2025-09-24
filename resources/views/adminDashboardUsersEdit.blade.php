@extends('templates.base')

@section('title','adminDashboard-userEdit')

@section('content')



<div class="main-home">
    
    
<div class="" id="editarUsuario" tabindex="-1" aria-labelledby="editarUsuarioLabel" aria-hidden="true">
    <div class="">
        <div class="content">
            <form action="{{ route('admin.adminUsers.update', $user) }}" method="POST"  novalidate>
                @csrf
                @method('PUT')
                <div class="header">
                    <h4 class="title" id="editarUsuarioLabel">{{ __('admin.UsersEditUser')}}</h4>
                    
                </div>
                <div class="body">
                    <!-- Formulario tipo para crear/editar usuario -->
                    @include('adminDashboardUsersForm', ['user' => $user])
                </div>
                <div class="footer">
                    <button type="submit" class="btn btn-secondary">{{ __('admin.UsersUpdate')}}</button>
                    <a href="{{route('admin.dashboard')}}" class="btn btn-secondary">{{ __('admin.UsersCancel')}}</a>
                </div>
            </form>
        </div>
    </div>
</div>
    

</div>







@endsection