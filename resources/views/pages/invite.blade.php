@extends('layouts.app')
@section('title', 'Users Management')
@section('content')

    <div class="header-bar">
        <a href="{{ route('projects') }}" class="back-arrow"><i class="fas fa-arrow-left"></i></a>
        <h1>Project</h1>
    </div>
    <div class="project-details-container">
        <h2 class="project-title">{{ $project->name }}</h2>
        <p class="project-coordinator"><strong>Coordinator:</strong> {{ $project->coordinator->name }}</p>
    </div>

    <div class="project-members">
        <h3>Project Members</h3>
        <table class="project-members-table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($project->members as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if($account->id === $project->project_coordinator_id)
    <div class="invite-user">
        <h3>Invite User</h3>
        <form method="POST" action="{{route('invitation.invite', ['project'=> $project->id ])}}"  id="invite-user-form">
            @csrf
            <label for="email">Invite User</label>
            <input type="text" id="email" name="email" placeholder="Enter email" required>
            <button type="submit">Send Invitation</button>
        </form>
    </div>
    @endif


@endsection