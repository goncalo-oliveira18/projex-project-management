@extends('layouts.app')
@section('title', 'Project Members')
@section('content')
@if ($isCoordinator )
    <script src="{{ asset('js/utils.js') }}" defer></script>
    <script src="{{ asset('js/projectMembersCoordinator.js') }}" defer></script>
@endif

<section id="project-members">
    <div class="header-bar">
        <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
    </div>
    <div class="project-details-container">
        <h2 class="project-title">{{ $project->name }}</h2>
        <div id="project-description-container">
            <strong>Description:</strong>
            @if($isCoordinator)
                <a href="#" id="edit-description-icon" class="projectMembersIcon icon-button">
                    <i class="fa fa-pencil"></i>
                </a>
            @endif
            <div id="description-display" style="display: block;">
                <p>{{ $project->description }}</p>
            </div>

            @if($isCoordinator)
                <form id="description-form" style="display: none;" action="{{ route('project.changeDescription', ['project' => $project->id]) }}" method="POST">
                    @csrf
                    <textarea id="description-input" name="description" rows="4" style="width: 100%;" required>{{ $project->description }}</textarea>
                    <button type="submit" id="save-description">Save</button>
                    <button type="button" id="cancel-edit-description">Cancel</button>
                </form>
            @endif
        </div>
        <p class="project-coordinator">
            <strong>Coordinator:</strong>
            <span id="current-coordinator">{{ $project->coordinator->name }}</span>
            @if($isCoordinator)
                <a href="#" id="editCoordinatorIcon"  class="projectMembersIcon icon-button">
                    <i class="fa fa-pencil"></i>
                </a>
            @endif
        </p>

        @if($isCoordinator)
            <div id="change-coordinator-section" style="display:none">
                <div id="project-container" data-project-id="{{ $project->id }}">
                    <label for="new-coordinator">Select new coordinator:</label>
                    <div style="display: flex; align-items: center;">
                        <select id="new-coordinator" name="new_coordinator" required>
                            @foreach($project->members as $member)
                                @if($member->id !== Auth::user()->id)
                                    <option value="{{ $member->id }}" {{ $member->id == $project->coordinator->id ? 'selected' : '' }}>
                                        {{ $member->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <form id="change-coordinator-form" method="POST" class="confirmation">
                            @csrf
                            @method('PUT')
                            <button type="submit" id="coordinatorChangeButton"  class="projectMembersIcon icon-button confirm-action">
                                <i class="fa fa-exchange"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($isCoordinator)
    <div class="invite-user">
        <h3>Invite User</h3>
        <form method="POST" action="{{route('invitation.invite', ['project'=> $project->id ])}}"  id="invite-user-form">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <label for="username/email">Invite User</label>
            <input type="text" id="username/email" name="username/email" placeholder="Enter email" required>
            <button type="submit">Send Invitation</button>
        </form>
    </div>
    @endif

    <div class="project-members">
        <h3>Project Members</h3>
        <table id="project-members-table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
            </tr>
            </thead>
            <tbody class = "project-members-rows">
                @foreach ($project->members as $member)
                    <tr>
                        <td onclick="window.location='{{ route('memberAccount.show', ['project' => $project->id,'member' => $member->id]) }}'" style="cursor: pointer;">{{ $member->name }}</td>
                        <td>
                            {{ $member->email }}
                            @if($isCoordinator && $member->id != Auth::user()->id)
                                <form class="remove-member-form confirmation"
                                      method="POST"
                                      action="{{ route('project.removeAccount', ['project' => $project->id, 'user' => $member->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="projectMembersIcon icon-button confirm-action"
                                            title="Remove Member">
                                        <i class="fa-solid fa-user-slash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tbody class="invited-accounts-rows">
                @foreach ($invitedAccounts as $invited)
                    <tr>
                        <td>{{ $invited->name }}</td>
                        <td>
                            {{ $invited->email }}
                            <p class="pending-invitation">Invitation Pending</p>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="leaveProject-container">
        <form id="leaveProject-form" action="{{ route('project.removeAccount', ['project' => $project->id, 'user' => $account->id]) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="projectMembersIcon icon-button confirm-action">Leave Project  </button>
        </form>

    </div>
</section>
@include('partials.sidebar', ['project' => $project, 'page' => 'members'])

@endsection