<div class="members-section">
    <a href="{{ route('projectMembers.show', ['project' => $project->id]) }}" class="view-all-link">Project Members</a>
    <div class="members-list">
        @foreach ($projectMembers as $member)
            <div class="member-item">
                <img src="{{ $member->accountImage->image ?? '/assets/account/defaultUser.png' }}" alt="{{ $member->name }}" class="member-photo">
                <p class="member-name" onclick="window.location='{{ route('memberAccount.show', ['project' => $project->id, 'member' => $member->id]) }}'" style="cursor: pointer;">{{ $member->name }}</p>
            </div>
        @endforeach
    </div>
</div>