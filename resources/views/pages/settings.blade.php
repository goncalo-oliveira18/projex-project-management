@extends('layouts.app')
@section('title', 'Project Settings')
@section('content')
@if ($isCoordinator )
    <script src="{{ asset('js/utils.js') }}" defer></script>
    <script src="{{ asset('js/projectMembersCoordinator.js') }}" defer></script>
@endif

<section id="project-members">
    <div class="header-bar">
        <a href="{{route('project.show', ['project' => $project->id])}}" class="back-arrow"><i class="fas fa-arrow-left"></i><h1>Project Page</h1></a>
    </div>
    <div class="settings-container">
        <h1>Settings</h1>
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
        
        <div id="privacy-settings">
            <p>
                <strong>Privacy:</strong> 
                {{ $project->ispublic ? 'Public' : 'Private' }}
                @if($isCoordinator)
                    <a href="#" id="edit-privacy-icon" class="projectMembersIcon icon-button">
                        <i class="fa fa-pencil"></i>
                    </a>
                @endif
            </p>
            
            @if($isCoordinator)
                <form action="{{ route('project.updatePrivacy', ['project' => $project->id]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <label for="visibility">Change project´s privacy:</label>
                    <select id="visibility" name="visibility" required>
                        <option value="public" {{ $project->ispublic ? 'selected' : '' }}>Public</option>
                        <option value="private" {{ !$project->ispublic ? 'selected' : '' }}>Private</option>
                    </select>
                    <button type="submit" id="save-privacy">Save</button>
                    <button type="button" id="cancel-edit-privacy">Cancel</button>
                </form>

            @endif

        </div>

        @if ($isCoordinator)
                <form action="{{ route('projects.toggleArchive', ['project' => $project->id]) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-manage-members"
                            onclick="return confirm('Are you sure you want to {{ $project->archived ? 'unarchive' : 'archive' }} this project?')">
                        {{ $project->archived ? 'Unarchive Project' : 'Archive Project' }}
                    </button>
                </form>

            @endif
    </div>
    </div>

    <div class="project-details-container">
        <h3>Customize Right Side bar</h3>
        @php
            $defaultTopComponent = 'forum_component';
            $defaultBottomComponent = 'members_component';

            $topComponent = $userSettings['forum_component'] === 'RightUp' ? 'forum_component' :
                            ($userSettings['analytics_component'] === 'RightUp' ? 'analytics_component' :
                            ($userSettings['members_component'] === 'RightUp' ? 'members_component' :
                            ($userSettings['productivity_component'] === 'RightUp' ? 'productivity_component' : $defaultTopComponent)));

            $bottomComponent = $userSettings['forum_component'] === 'RightDown' ? 'forum_component' :
                            ($userSettings['analytics_component'] === 'RightDown' ? 'analytics_component' :
                            ($userSettings['members_component'] === 'RightDown' ? 'members_component' :
                            ($userSettings['productivity_component'] === 'RightDown' ? 'productivity_component' : $defaultBottomComponent)));
        @endphp

        <form action="{{ route('project.updateSidebar', ['project' => $project->id]) }}" method="POST">
            @csrf
            <div class="component-config">
                <label for="right-up-component">Top Component</label>
                <select id="right-up-component" name="right_up_component">
                    <option value="forum_component" {{ $topComponent === 'forum_component' ? 'selected' : '' }}>Forum Messages</option>
                    <option value="analytics_component" {{ $topComponent === 'analytics_component' ? 'selected' : '' }}>Analytics</option>
                    <option value="members_component" {{ $topComponent === 'members_component' ? 'selected' : '' }}>Project Members</option>
                    <option value="productivity_component" {{ $topComponent === 'productivity_component' ? 'selected' : '' }}>Productivity</option>
                </select>
            </div>

            <div class="component-config">
                <label for="right-down-component">Bottom Component</label>
                <select id="right-down-component" name="right_down_component">
                    <option value="forum_component" {{ $bottomComponent === 'forum_component' ? 'selected' : '' }}>Forum Messages</option>
                    <option value="analytics_component" {{ $bottomComponent === 'analytics_component' ? 'selected' : '' }}>Analytics</option>
                    <option value="members_component" {{ $bottomComponent === 'members_component' ? 'selected' : '' }}>Project Members</option>
                    <option value="productivity_component" {{ $bottomComponent === 'productivity_component' ? 'selected' : '' }}>Productivity</option>
                </select>
            </div>

            <button type="submit" class="btn">Save</button>
        </form>


    </div>


</section>
@include('partials.sidebar', ['project' => $project, 'page' => 'settings'])
@endsection