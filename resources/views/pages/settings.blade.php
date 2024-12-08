@extends('layouts.app')
@section('title', 'Project Settings')
@section('content')

<section id="project-settings">
    <div class="header-bar">
        <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
    </div>
    <div class="settings-container">
        <h2>Settings</h2>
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

    </div>
</section>

@endsection
