
<!-- FORMULARIO PARA CREAR O EDITAR USUARIOS -->

<div class="mb-1">
    <label for="username" class="form-label">{{ __('admin.UsersUsername')}}</label>
    <input type="text" name="username" autocomplete="hola" class="form-control" value="{{ old('username', $user->username ?? '') }}" required>
        @error('username')
                <small class="alert text_red">{{$message}}</small>
        @enderror
</div>
<div class="mb-1">
    <label for="name" class="form-label">{{ __('admin.UsersName')}}</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name')
                    <small class="alert text_red">{{$message}}</small>
        @enderror
</div>

<div class="mb-1">
    <label for="surname" class="form-label">{{ __('admin.UsersSurname')}}</label>
    <input type="text" name="surname" class="form-control" value="{{ old('surname', $user->surname ?? '') }}" required>
        @error('surname')
                    <small class="alert text_red">{{$message}}</small>
        @enderror
</div>

<div class="mb-1">
    <label for="email" class="form-label">{{ __('admin.UsersEmail')}}</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email')
                    <small class="alert text_red">{{$message}}</small>
        @enderror
</div>

<div class="mb-1">
    <label for="role" class="form-label">{{ __('admin.UsersRole')}}</label>
    <select name="role" class="form-select" required>
        <option value="user" @if($errors->any() ? old('role') === 'user' : $user->role === 'user') selected @endif>{{ __('admin.UsersRoleUser')}}</option>
        <option value="admin" @if($errors->any() ? old('role') === 'admin' : $user->role === 'admin') selected @endif>{{ __('admin.UsersRoleAdmin')}}</option>
    </select>
</div>

<div class="mb-1">
    <label for="password" class="form-label">{{ __('admin.UsersPassword')}}</label>
    <input type="password" name="password" class="form-control" {{ Route::is('admin.adminUsers.create') ? 'required' : '' }} autocomplete="new-password">
        @error('password')
                    <small class="alert text_red">{{$message}}</small>
        @enderror
</div>

<div class="mb-1">
    <label for="password_confirmation" class="form-label">{{ __('admin.UsersPasswordConfirm')}}</label>
    <input type="password" name="password_confirmation" class="form-control" {{ Route::is('admin.adminUsers.create') ? 'required' : '' }} autocomplete="new-password">
    @error('password_confirmation')
                    <small class="alert text_red">{{$message}}</small>
    @enderror
</div>
