<div id="projects-tab" class="tab-content.active">
    <div class="d-flex">
        <div class="admin-title">
            <h1>Manage Projects</h1>
        </div>

        @include('partials.searchBar', [
         'formAction' => route('admin.projects'),
         'placeholder' => 'Search projects...',
         'search' => request()->input('search') ?? '',
         'resultsUrl' => route('admin.projects.search.ajax'),
        'results' => $projects->map(fn($project) => [
          'url' => route('project.show', ['project' => $project->id]),
          'name' => $project->name,
          'description' => $project->description,
        ]),
     ])

        <div class="dynamic-content">
            <table id="all_projects">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($projects as $key => $project)
                    <tr>
                        <td>{{ $projects->firstItem() + $key }}</td>
                        <td>{{ $project->name }}</td>
                        <td>{{ Str::limit($project->description, 50) }}</td>
                        <td>
                            <form action="{{ route('project.show', $project->id) }}" method="GET" style="display:inline;">
                                <button type="submit" class="iconB">
                                    <i class="fas fa-info-circle"></i> Details
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $projects->links() }}
        </div>

    </div>
</div>