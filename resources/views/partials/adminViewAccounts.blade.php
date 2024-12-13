<div id="users-tab" class="tab-content.active">
    <div class="d-flex">
        <div class="admin-title add-user">
            <h1>Manage Users</h1>
            <form method="GET" action="{{ route('register') }}">
                <button type="submit" class="addUser">Add User</button>
            </form>
        </div>

        @include('partials.searchBar', [
            'formAction' => route('admin.accounts'),
            'placeholder' => 'Search accounts...',
            'search' => request()->input('search') ?? '',  // Get the current search query
            'filters' => ['All Accounts', 'Blocked', 'Not Blocked'],  // The available filter options
            'currentFilter' => $filter ?? '',
            'resultsUrl' => route('users.search.ajax'),
            'results' => $users->map(fn($user) => [
                'url' => route('account.show', ['user' => $user->id]),  // URL for each result
                'name' => $user->name,  // Display the name of the user
                'description' => $user->email,
            ]),
        ])

        <div class="dynamic-content">
            <table id="users_table">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @if(!$users->isEmpty())
                    @foreach ($users as $key => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $key }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if (!$user->admin)
                                    <form action="{{ url('/account/manage', $user->id) }}" method="GET" style="display:inline;">
                                        <button type="submit" class="iconB"><i class="fas fa-edit"></i>Edit</button>
                                    </form>
                                @endif

                                @if (!$user->admin)
                                    <form action="{{ url('/admin/block', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        @if ($user->blocked)
                                            <button type="submit" class="iconB"><i class="fas fa-lock-open"></i>Unblock</button>
                                        @else
                                            <button type="submit" class="iconB"><i class="fas fa-lock"></i>Block</button>
                                        @endif
                                    </form>
                                @endif

                                @if (!$user->admin)
                                    <form action="{{ route('account.delete', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="iconB" onclick="return confirm('Are you sure you want to delete this user?')">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" style="text-align: center;">No users found</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>

        <div id="pag_all" class="pagination">
            {{ $users->appends(request()->query() + ['filter' => 'all'], 'all_users')->links() }}
        </div>

    </div>
</div>
