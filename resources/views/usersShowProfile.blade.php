@extends('templates.base')

@section('title','userProfile')

@section('content')

<div class="main-home">
    <div class="container">
    <h1 class="mb-4">{{ __('profile.profileTittle')}}</h1>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>{{ __('profile.profileUserName')}}:</strong> {{ $user->username }}</p>
            <p><strong>{{ __('profile.profileName')}}:</strong> {{ $user->name }}</p>
            <p><strong>{{ __('profile.profileSurname')}}:</strong> {{ $user->surname }}</p>
            <p><strong>{{ __('profile.profileEmail')}}:</strong> {{ $user->email }}</p>
        </div>
    </div>

    <a class="button btn" href="{{ route('usuario.perfil.edit') }}" class="btn btn-primary">{{ __('profile.profileButton')}}</a>
</div>

</div>





@endsection