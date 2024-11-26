@extends('layouts.app')
@section('title', 'Project Members')
@section('content')

<section id="project-members">
    <div class="header-bar">
        <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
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

    @if($isCoordinator)
    <div class="invite-user">
        <h3>Invite User</h3>
        <form method="POST" action="{{route('invitation.invite', ['project'=> $project->id ])}}"  id="invite-user-form">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <label for="email">Invite User</label>
            <input type="text" id="email" name="email" placeholder="Enter email" required>
            <button type="submit">Send Invitation</button>
        </form>
    </div>
</section>
    @endif


@endsection