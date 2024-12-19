
    <div id="right-sidebar-toggle" onclick="toggleRightSidebar()">
        <i class="fa fa-chevron-right" id="toggle-icon"></i>
    </div>
    <div id="right-sidebar-content">
    @php
        // Verifica se há algum componente com RightUp ou RightDown
        $hasRightComponents = $association->contains(function ($item) {
            return in_array('RightUp', [$item['forum_component'], $item['members_component'], $item['analytics_component'], $item['productivity_component']]) ||
                   in_array('RightDown', [$item['forum_component'], $item['members_component'], $item['analytics_component'], $item['productivity_component']]);
        });
    @endphp
    @if ($hasRightComponents)
    @foreach ($association as $item)
        @if ($item['forum_component'] === 'RightUp' )
            <!-- Forum Section -->
            @include('partials.forumMessagesComponent', ['project' => $project, 'forumMessages' => $forumMessages])

        @endif

        @if ($item['members_component'] === 'RightUp' )
            <!-- Project Members Section -->
            @include('partials.membersComponent', ['project' => $project, 'projectMembers' => $projectMembers])
        @endif

        @if ($item['analytics_component'] === 'RightUp' )
            <!-- Analytics Section -->
            <div class="members-section">
                <a href="{{ route('project.timeline', ['project' => $project->id]) }}" class="view-all-link">History</a>
                @include('partials.analyticsComponent', compact('projectEvents', 'project'))
            </div>
        @endif

        @if ($item['productivity_component'] === 'RightUp' )
            <!-- Productivity Section -->
            <div class="members-section">
                <a href="{{ route('project.table.show', ['project' => $project->id]) }}" class="view-all-link">Productivity</a>
                @include('partials.productivityComponent', compact('projectEvents', 'project'))
            </div>
        @endif
        @endforeach
        @foreach ($association as $item)
            @if ($item['forum_component'] === 'RightDown')
                <!-- Forum Section -->
                @include('partials.forumMessagesComponent', ['project' => $project, 'forumMessages' => $forumMessages])

            @endif

            @if ($item['members_component'] === 'RightDown')
                <!-- Project Members Section -->
                @include('partials.membersComponent', ['project' => $project, 'projectMembers' => $projectMembers])
            @endif

            @if ($item['analytics_component'] === 'RightDown')
                <!-- Analytics Section -->
                <div class="members-section">
                    <a href="{{ route('project.timeline', ['project' => $project->id]) }}" class="view-all-link">History</a>
                    @include('partials.analyticsComponent', compact('projectEvents', 'project'))
                </div>
            @endif

            @if ($item['productivity_component'] === 'RightDown')
                <!-- Productivity Section -->
                <div class="members-section">
                    <a href="{{ route('project.table.show', ['project' => $project->id]) }}" class="view-all-link">Productivity</a>
                    @include('partials.productivityComponent', ['assignedTasks' => $assignedTasks])
                </div>
            @endif
        @endforeach
        @else
        
        @include('partials.forumMessagesComponent', ['project' => $project, 'forumMessages' => $forumMessages])

        @include('partials.membersComponent', ['project' => $project, 'projectMembers' => $projectMembers])

        
    @endif
    </div>

</div>