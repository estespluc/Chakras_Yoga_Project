<div class="d-flex align-items-center justify-content-end mb-3">
    <a href="{{ route('admin.adminUsers.create') }}" class="btn btn-sm btn-outline-secondary">
        {{ __('admin.UsersNew') }}
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>{{ __('admin.UsersUsername') }}</th>
                <th>{{ __('admin.UsersName') }}</th>
                <th>{{ __('admin.UsersSurname') }}</th>
                <th>{{ __('admin.UsersRole') }}</th>
                <th>{{ __('admin.UsersEmail') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->username }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->surname }}</td>
                <td><span class="badge bg-light text-dark">{{ ucfirst($user->role) }}</span></td>
                <td>{{ $user->email }}</td>
                <td class="text-end align-middle">
                    <div class="d-flex flex-column flex-md-row justify-content-md-end  gap-2">
                        <!-- Botón de edición -->
                        <div class="">
                            <a href="{{ route('admin.adminUsers.edit', $user) }}" 
                                class="btn btn-sm btn-outline-secondary text-nowrap">
                                 {{ __('admin.UsersEdit') }}
                            </a>
                        </div>
                        
                        <!-- Botón de eliminar -->
                        <form action="{{ route('admin.adminUsers.destroy', $user->id) }}" 
                              method="POST" 
                              class="delete-user-form">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-secondary text-nowrap">
                                {{ __('admin.UsersDelete') }}
                            </button>
                        </form>
                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $users->withQueryString()->fragment('collapseUsers')->links('pagination::bootstrap-5') }}

