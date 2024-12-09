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
                {{ $project->isPublic ? 'Public' : 'Private' }}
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


</section>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editPrivacyIcon = document.getElementById('edit-privacy-icon');
    const privacyForm = document.querySelector('#privacy-settings form'); // Seleciona o formulário dentro do container
    const cancelButton = document.getElementById('cancel-edit-privacy'); 
    // Inicialmente, o formulário está escondido
    privacyForm.style.display = 'none';

    // Quando clicar no ícone do lápis
    editPrivacyIcon.addEventListener('click', function (e) {
        e.preventDefault();
        privacyForm.style.display = 'block'; // Mostra o formulário
    });

    // Quando clicar no botão "Cancel"
    cancelButton.addEventListener('click', function () {
        privacyForm.style.display = 'none'; // Esconde o formulário
        privacyDisplay.style.display = 'block'; // Mostra o texto
    });
});
</script>