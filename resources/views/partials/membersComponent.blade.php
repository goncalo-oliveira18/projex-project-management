<div class="members-section">
    <h3>Project Members</h3>
    <div class="members-list">
        @foreach ($projectMembers as $member)
            <div class="member-item">
                <img src="{{ $member->accountImage->image ?? '/assets/account/defaultUser.png' }}" alt="{{ $member->name }}" class="member-photo">
                <p class="member-name">{{ $member->name }}</p>
            </div>
        @endforeach
    </div>
    <a href="{{ route('projectMembers.show', ['project' => $project->id]) }}" class="view-all-link">View All Members</a>
</div>