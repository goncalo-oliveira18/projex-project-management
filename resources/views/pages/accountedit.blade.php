@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<script src={{ asset('js/register.js') }} defer></script>
<section id="edit-profile" class="profile-page">
    <div class="profile-content">
    @if (Auth::check() && Auth::user()->admin)
        <a href="{{ route('admin.users') }}" class="btn btn-secondary go-back-button">Go Back</a>
    @endif
    <form method="POST" action="{{ route('account.update', ['id' => $account->id]) }}">
        {{ csrf_field() }}
        {{ method_field('PUT') }}

        <div class="profile-photo">
            <div class="image-container">
                @if(empty(Auth::user()->account_image))
                    <img src="/assets/account/defaultUser.png" class="round-photo" alt="Profile Picture">
                @else
                    <img src="{{ Auth::user()->account_image }}" class="round-photo" alt="Profile Picture">
                @endif
            </div>
            <input type="file" name="account_image" accept="image/*">
        </div>

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $account->name) }}" required>
        @if ($errors->has('name'))
            <span class="error">{{ $errors->first('name') }}</span>
        @endif

        <label for="username">Username</label>
        <input id="username" type="text" name="username" value="{{ old('username', $account->username) }}" required>
        @if ($errors->has('username'))
            <span class="error">{{ $errors->first('username') }}</span>
        @endif

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $account->email) }}" required>
        @if ($errors->has('email'))
            <span class="error">{{ $errors->first('email') }}</span>
        @endif

        <label for="country">Country</label>
        <select id="country" name="country">
            <option value="">Select a country</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" {{ old('country', $account->country ?? null) == $country->id ? 'selected' : '' }}>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>
        @if ($errors->has('country'))
            <span class="error">{{ $errors->first('country') }}</span>
        @endif

        <label for="city">City</label>
        <select id="city" name="city" disabled>
            <option value="">Select a city</option>
        </select>
        @if ($errors->has('city'))
        <span class="error">
            {{ $errors->first('city') }}
        </span>
        @endif

        <label for="workfield">Work Field</label>
        <input id="workfield" type="text" name="workfield" value="{{ old('workfield', $account->workfield) }}">
        @if ($errors->has('workfield'))
            <span class="error">{{ $errors->first('workfield') }}</span>
        @endif

        <label for="current_password">Current Password</label>
        <input id="current_password" type="password" name="current_password">
        @if ($errors->has('current_password'))
            <span class="error">{{ $errors->first('current_password') }}</span>
        @endif

        <label for="password">New Password</label>
        <input id="password" type="password" name="password">
        @if ($errors->has('password'))
            <span class="error">{{ $errors->first('password') }}</span>
        @endif

        <label for="password_confirmation">Confirm New Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation">
        @if ($errors->has('password_confirmation'))
            <span class="error">{{ $errors->first('password_confirmation') }}</span>
        @endif

        <button type="submit" class="save-button">Save Changes</button>
    </form>

    </div>
</section>
@if (Auth::user()->admin)
    <section id="user-projects">
        <h2>Projects</h2>
        @forelse ($projects as $project)
            <div class="project">
                <h3>{{ $project->name }}</h3> 
                
                <form method="POST" action="{{ route('projects.removeUser', ['project' => $project->id, 'user' => $account->id]) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to remove this user from the project?')">
                        Remove User from Project
                    </button>
                </form>

                <p>{{ $project->description }}</p>

                
                <ul>
                    @forelse ($project->taskTables as $taskTable)
                        <strong>{{ $taskTable->name }}</strong>
                        @forelse ($taskTable->tasks as $task)
                            <li>
                                <strong>{{ $task->name }}</strong>
                                - {{ $task->description ?? 'No description' }}
                                <form action="{{ route('tasks.removeUser', ['task' => $task->id, 'user' => $account->id]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to remove this user from the task?')">
                                        Remove User from Task
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li>No tasks assigned in this task table.</li>
                        @endforelse
                    @empty
                        <li>No task tables available in this project.</li>
                    @endforelse
                </ul>
            </div>
        @empty
            <p>This user is not part of any projects.</p>
        @endforelse
    </section>
@endif


@endsection
