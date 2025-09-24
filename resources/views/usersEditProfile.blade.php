@extends('templates.base')

@section('title','userCreate')

@section('content')

<div class="main-home">
    <div class="container">
    <h1>{{ __('profile.profileTittleEdit')}}</h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('usuario.perfil.update') }}" method="POST">
        @csrf
        @method('PATCH')

        <!-- Nombre -->
        <div class="mb-3">
            <label for="name" class="form-label">{{ __('profile.profileName')}}</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="form-control @error('name') is-invalid @enderror" >
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Apellidos -->
        <div class="mb-3">
            <label for="surname" class="form-label">{{ __('profile.profileSurname')}}</label>
            <input type="text" name="surname" value="{{ old('surname', $user->surname) }}"
                   class="form-control @error('surname') is-invalid @enderror" >
            @error('surname') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        

        <!-- Contraseña -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('profile.profilePassword')}}</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Confirmar contraseña -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">{{ __('profile.profilePasswordConfirm')}}</label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
        </div>

        <button type="submit" class="button btn">{{ __('profile.profileEditSave')}} </button>
    </form>
</div>
    

</div>





@endsection