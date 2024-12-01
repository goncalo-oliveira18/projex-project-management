@extends('layouts.app')
@section('title', 'Project Members')
@section('content')

<section id="project-members">
    <div class="header-bar">
        <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
    </div>
    <div class="project-details-container">
        <h2 class="project-title">{{ $project->name }}</h2>
        <p class="project-coordinator">
            <strong>Coordinator:</strong>
            <span id="current-coordinator">{{ $project->coordinator->name }}</span>
            @if($isCoordinator)
                <i id="edit-coordinator-icon" class="fas fa-pencil"></i>
            @endif
        </p>

        @if($isCoordinator)
            <div id="change-coordinator-section" style="display:none">
                <form id="change-coordinator-form" method="POST" class="confirmation">
                    @csrf
                    @method('PUT')
                    <label for="new-coordinator">Select new coordinator:</label>
                    <div style="display: flex; align-items: center;">
                        <select id="new-coordinator" name="new_coordinator" required>
                            @foreach($project->members as $member)
                                <option value="{{ $member->id }}" {{ $member->id == $project->coordinator->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" id="coordinatorChangeButton" class="icon-button icon-button confirm-action">
                            <i class="fa fa-exchange"></i>
                        </button>
                    </div>
                </form>
            </div>
        @endif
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
    @endif
</section>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editIcon = document.getElementById('edit-coordinator-icon');
        const changeSection = document.getElementById('change-coordinator-section');

        if (editIcon) {
            editIcon.addEventListener('click', function () {
                changeSection.style.display = changeSection.style.display === 'none' ? 'block' : 'none';
            });
        }
        const newCoordinatorSelect = document.getElementById('new-coordinator');
        const changeCoordinatorForm = document.getElementById('change-coordinator-form');

        // Function to update the form action dynamically
        const updateFormAction = () => {
            const selectedCoordinatorId = newCoordinatorSelect.value;
            const newAction = `{{ route('project.changeCoordinator', ['project' => $project->id, 'account' => ':account']) }}`.replace(':account', selectedCoordinatorId);
            changeCoordinatorForm.action = newAction;
        };

        // Initialize the form action on page load
        updateFormAction();

        // Update the form action when the dropdown value changes
        newCoordinatorSelect.addEventListener('change', updateFormAction);
    });
</script>
@endsection