<?php

namespace App\Http\Controllers;

use App\Events\NotificationEvent;
use App\Models\City;
use App\Models\Country;
use App\Models\ForumMessage;
use App\Models\Invitation;
use App\Models\Project;
use App\Models\TaskTable;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;
use Illuminate\Support\Facades\DB;



class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list(Request $request)
    {
        $search = $request->input('search', '');
        $projects = [];
        if ($search) {
            $projects = Auth::user()->projects()->where('archived', false)->selectraw(
                "*, ts_rank(tsvectors, to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')) as rank",
                [$search]
            )->whereRaw(
                "tsvectors @@ to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')",
                [$search]
            )->orderByDesc('rank')->paginate(10, ['*'], 'my_projects');

            $favouriteProjects = Auth::user()->projects()->wherePivot('is_favourite', true)->selectraw(
                "*, ts_rank(tsvectors, to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')) as rank",
                [$search]
            )->whereRaw(
                "tsvectors @@ to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')",
                [$search]
            )->orderByDesc('rank')->paginate(10, ['*'], 'favourite_projects');

            $publicProjects = DB::table('project')->where('ispublic', true)->selectraw(
                "*, ts_rank(tsvectors, to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')) as rank",
                [$search]
            )->whereRaw(
                "tsvectors @@ to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')",
                [$search]
            )->orderByDesc('rank')->paginate(10, ['*'], 'public_projects');

            $archivedProjects = DB::table('project')->where('archived', true)->selectraw(
                "*, ts_rank(tsvectors, to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')) as rank",
                [$search]
            )->whereRaw(
                "tsvectors @@ to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')",
                [$search]
            )->orderByDesc('rank')->paginate(10, ['*'], 'archived_projects');
        } else {
            $publicProjects = DB::table('project')
                ->leftJoin('project_member', function ($join) {
                    $join->on('project.id', '=', 'project_member.project')
                        ->where('project_member.account', '=', Auth::id());
                })
                ->select(
                    'project.*',
                    DB::raw('CASE WHEN project_member.is_favourite IS NOT NULL THEN project_member.is_favourite ELSE false END as is_favourite')
                )
                ->where('ispublic', true)
                ->orderBy('project.id')
                ->paginate(10, ['*'], 'public_projects');
            $archivedProjects = DB::table('project')
                ->leftJoin('project_member', function ($join) {
                    $join->on('project.id', '=', 'project_member.project')
                        ->where('project_member.account', '=', Auth::id());
                })
                ->select(
                    'project.*',
                    DB::raw('CASE WHEN project_member.is_favourite IS NOT NULL THEN project_member.is_favourite ELSE false END as is_favourite')
                )
                ->where('archived', true)
                ->orderBy('id')
                ->paginate(10, ['*'], 'archived_projects');
            $favouriteProjects = Auth::user()->projects()->wherePivot('is_favourite', true)->orderBy('id')->paginate(10, ['*'], 'favourite_projects');
            $projects = Auth::user()->projects()->where('archived', false)->orderBy('id')->paginate(10, ['*'], 'my_projects');
        }
        return view('pages.projects', ['projects' => $projects, 'favouriteProjects' => $favouriteProjects, 'publicProjects' => $publicProjects, 'archivedProjects' => $archivedProjects,'search' => $search]);
    }

    public function searchAjax(Request $request)
    {
        $search = $request->input('search', '');
        $projects = Auth::user()->projects()->selectraw(
            "*, ts_rank(tsvectors, to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')) as rank",
            [$search]
        )->whereRaw(
            "tsvectors @@ to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')",
            [$search]
        )->orderByDesc('rank')
            ->limit(10)
            ->get();

        return response()->json(['projects' => $projects]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'isPublic' => 'required|boolean',
            'finishDate' => 'nullable|date|after_or_equal:today',
        ]);

        DB::transaction(function () use ($request) {
            $project = new Project();
            $project->name = $request->name;
            $project->description = $request->description;
            $project->project_coordinator_id = Auth::user()->id;
            $project->ispublic = $request->isPublic;
            $project->save();

            $user = Auth::user();
            $user->projects()->attach($project->id, ['is_favourite' => false]);

            //$pos = 0;
            $deletedTasksTable = new TaskTable();
            $deletedTasksTable->name = 'Deleted tasks';
            $deletedTasksTable->project = $project->id;
            $deletedTasksTable->position = 0;
            $deletedTasksTable->save();
        });

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project created successfully.',
        ]);
        return response()->json(['success' => true, 'message' => 'Project created successfully.']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search', '');
        $filter = $request->input('filter', '');
        $projects = Auth::user()->projects()->orderBy('id')->get();
        $project = Project::with(['members', 'coordinator'])->find($id);
        try {
            $this->authorize('view', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }

        $taskTables = $project->taskTables()->with(['tasks' => function ($query) use ($search, $filter) {
            if ($search) {
                $query->whereRaw(
                    "tsvectors @@ to_tsquery('english', NULLIF(websearch_to_tsquery('english', ?)::text, '') || ':*')",
                    [$search]
                );
            }
            if ($filter) {
                $query->where('priority', $filter);
            }
            $query->orderBy('position');
        }])->where('position', '>', 0)->orderBy('position')->get();


        $isCoordinator = Auth::user()->id === $project->project_coordinator_id;

        try {
            $this->authorize('interact', $project);
            $isMember = true;
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'You can only view this project, not edit.',
            ]);
            $isMember = false;
        }
        $forumMessages = $project->forumMessages()->get();
        $projectMembers = $project->members;

        $association = $project->members->map(function ($member) {
            return [
                'name' => $member->name,
                'forum_component' => $member->pivot->forum_component,
                'analytics_component' => $member->pivot->analytics_component,
                'members_component' => $member->pivot->members_component,
                'productivity_component' => $member->pivot->productivity_component,
            ];
        });

        $projectEvents = $project->projectEvents()->orderBy('time', 'desc')->get();
        $assignedTasks = $user->tasks()->get()->filter(function ($task) use ($project) {
            return is_null($task->finish_date) && $task->getProject()->id === $project->id;
        });
        $assignedTasks = $assignedTasks->values();
        $taskCount = $assignedTasks->count();
        $startDates = $assignedTasks->pluck('start_date')->map(fn($date) => \Carbon\Carbon::parse($date));
        $deadlineDates = $assignedTasks->pluck('deadline_date')->filter()->map(fn($date) => \Carbon\Carbon::parse($date));
        $priorities = $assignedTasks->pluck('priority')->map(function ($priority) {
            return $priority->value;
        })->toArray();
        $priorityCounts = array_merge(
            ['High' => 0, 'Medium' => 0, 'Low' => 0],
            array_count_values($priorities)
        );
        $startDateRange = $startDates->isNotEmpty() ? $startDates->min()->format('d M Y') . ' - ' . $startDates->max()->format('d M Y') : 'N/A';
        $deadlineRange = $deadlineDates->isNotEmpty() ? $deadlineDates->min()->format('d M Y') . ' - ' . $deadlineDates->max()->format('d M Y') : 'N/A';
        return view('pages.project', ['user' => $user, 'project' => $project, 'projects' => $projects, 'taskTables' => $taskTables,'search' => $search, 'filter' => $filter, 'isCoordinator' => $isCoordinator, 'isMember' => $isMember, 'forumMessages'=>$forumMessages, 'projectMembers'=>$projectMembers, 'association' => $association, 'projectEvents' => $projectEvents, 'assignedTasks' => $assignedTasks, 'taskCount' => $taskCount, 'startDateRange' => $startDateRange, 'deadlineRange' => $deadlineRange, 'priorityCounts' => $priorityCounts]);
    }

    public function removeAccountFromProject(Project $project, Account $user)
    {
        $authUser = Auth::user();

        try {
            if($authUser->id != $user->id) {
                $this->authorize('removeAccount', $project);
            }
            else {
                $this->authorize('leaveProject', $project);
            }
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }

        $tasks = Task::whereHas('taskTable', function ($query) use ($project) {
            $query->where('project', $project->id);
        })->get();

        foreach ($tasks as $task) {
            $task->accounts()->detach($user->id);
        }

        $project->members()->detach($user->id);

        if($authUser->id == $user->id) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'Left Project successfully..',
            ]);
            return redirect('/projects');
        }
        session()->flash('message', [
            'type' => 'success',
            'text' => 'User removed from the project.',
        ]);
        return redirect()->back()->with('success', 'Account removed from the project.');
    }

    /**
     * Show the project members page
     */
    public function showProjectMembers(Project $project){
        try {
            $this->authorize('view', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }
        $account = Auth::user();
        $isCoordinator = Auth::user()->id === $project->project_coordinator_id;
        $invitedAccountsIds = $project->invitations()
            ->where('accepted', false)  // Filter invitations where accepted is false
            ->with('account')  // Eager load the 'account' relationship
            ->get()
            ->pluck('account');
        $invitedAccounts = Account::whereIn('id', $invitedAccountsIds)->get();
        return view('pages.projectMembers', compact( 'project', 'isCoordinator', 'invitedAccounts', 'account'));
    }

    public function showMemberPage(Project $project, Account $member)
    {
        if(Auth::check()) {
            try {
                $this->authorize('view', $project);
            } catch (\Exception $e) {
                session()->flash('message', [
                    'type' => 'error',
                    'text' => 'Unauthorized action.',
                ]);
                return redirect()->back();
            }
            if ($project->members->contains($member)) {
                $city = $member->city ? City::find($member->city) : null;
                $country = $city ? Country::find($city->country) : null;
                $accountImage = $member->accountImage ?? null;
                $account = $member;
                return view('pages.accountpage', compact('project','account', 'accountImage', 'city', 'country'));
            }
            else {
                session()->flash('message', [
                    'type' => 'error',
                    'text' => 'The requested user could not be found.',
                ]);
                return redirect()->back();
            }
        }

        session()->flash('message', [
            'type' => 'error',
            'text' => 'Not logged-in.',
        ]);
        return view('pages.mainPage');
    }

    public function addToFavourites(Request $request, $projectId)
    {
        $user = Auth::user();
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return redirect()->back();
        }
        $user->projects()->updateExistingPivot($project->id, [
            'is_favourite' => true,
        ]);
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project added to favourites successfully.',
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Project added to favourites successfully.',
        ], 200);
    }

    public function removeFromFavorites(Request $request, $projectId)
    {
        $user = Auth::user();
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return redirect()->back();
        }
        $user->projects()->updateExistingPivot($project->id, [
            'is_favourite' => false,
        ]);
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project removed from favourites successfully.',
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Project removed from favourites successfully.',
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
    public function changeCoordinator(Request $request, $projectId, $newCoordinatorId)
    {
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return redirect()->back()->with('error', 'The requested project could not be found');
        }
        try {
            $newCoordinator = Account::findOrFail($newCoordinatorId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested account could not be found.',
            ]);
            return redirect()->back()->with('error', 'The requested account could not be found');
        }
        try {
            $this->authorize('changeCoordinator', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back()->with('error', 'Failed changing project coordinator');
        }
        $project->update(['project_coordinator_id' => $newCoordinator->id]);
        $notification = DB::table('notification')
            ->where('project', $projectId)
            ->where('type', 'Coordinator_Change')
            ->latest('id')
            ->first();
        $projectMembers = $project->members;
        foreach ($projectMembers as $member) {
            broadcast(new NotificationEvent($notification->id, $member->id));
        }
        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project coordinator changed successfully.',
        ]);
        return redirect()->back()->with('success', 'Project coordinator changed successfully');
    }

    public function changeDescription(Request $request, $projectId)
    {
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return response()->json(['error' => 'The requested project could not be found.'], 404);

        }
        try {
            $this->authorize('changeDescription', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return response()->json(['error' => 'Failed changing project description.'], 403);
        }
        $request->validate([
            'description' => 'nullable|string|max:500',
        ]);
        $project->update(['description' => $request->description]);
        return response()->json(['success' => true, 'message' => 'Project description changed successfully']);
    }

    public function showForumPage(Request $request, $projectId)
    {
        $user = Auth::user();
        try {
            $project = Project::findOrFail($projectId);
        } catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'The requested project could not be found.',
            ]);
            return redirect()->back();
        }
        try {
            $this->authorize('interact', $project);
            $isMember = true;
        }
        catch (\Exception $e) {
            try {
                $this->authorize('view', $project);
                session()->flash('message', [
                    'type' => 'success',
                    'text' => 'You can only view this project, not edit.',
                ]);
                $isMember = false;
            }
            catch (\Exception $e) {
                session()->flash('message', [
                    'type' => 'error',
                    'text' => 'Unauthorized action.',
                ]);
                return redirect()->back();
            }
        }
        $forumMessages = $project->forumMessages()->get();
        return view('pages.forum', compact('project','forumMessages', 'isMember'));
    }

    public function toggleArchive(Project $project)
    {
        if (Auth::user()->id !== $project->project_coordinator_id) {
            abort(403, 'Unauthorized action.');
        }

        $project->archived = !$project->archived;
        $project->save();

        if ($project->archived) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'Project archived successfully.',
            ]);
        } else {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'Project unarchived successfully.',
            ]);
        }

        $message = $project->archived ? 'Project archived successfully.' : 'Project unarchived successfully.';


        return redirect()->route('projects')->with('success', $message);
    }

    public function showProjectTimelinePage(Request $request, Project $project)
    {
        try {
            $this->authorize('view', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }
        $projectEvents = $project->projectEvents()->orderBy('time', 'desc')->get();

        // Determine the date range
        $minDate = $projectEvents->min('time'); // Use 'time' for min/max
        $maxDate = $projectEvents->max('time');

        $start = $minDate ? (new \DateTime($minDate))->setTime(0, 0) : new \DateTime();
        $end = $maxDate ? (new \DateTime($maxDate))->setTime(0, 0) : new \DateTime();

        // Generate the date range
        $interval = new \DateInterval('P1D'); // 1 day interval
        $dateRange = new \DatePeriod($start, $interval, $end->modify('+1 day')); // Include the last date

        // Count events per day
        $eventsPerDay = [];
        foreach ($dateRange as $date) {
            $day = $date->format('Y-m-d');
            $eventsPerDay[] = [
                'date' => $day,
                'count' => $projectEvents->filter(function ($event) use ($day) {
                    // Group by date (ignoring time)
                    $eventDate = (new \DateTime($event->time))->format('Y-m-d');
                    return $eventDate === $day;
                })->count(),
            ];
        }

        // Extract data and labels for the chart
        $data = array_column($eventsPerDay, 'count');
        $labels = array_column($eventsPerDay, 'date');

        // Build the chart
        $chart = Chartjs::build()
            ->name('ProjectEventsChart')
            ->type('line')
            ->size(['width' => 400, 'height' => 200])
            ->labels($labels)
            ->datasets([
                [
                    'label' => 'Events Count',
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'data' => $data,
                ]
            ])
            ->options([
                'scales' => [
                    'x' => [
                        'type' => 'time',
                        'time' => [
                            'unit' => 'day',
                            'tooltipFormat' => 'YYYY-MM-DD',
                            'displayFormats' => [
                                'day' => 'YYYY-MM-DD',
                            ],
                        ],
                    ],
                ],
                'plugins' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Daily Project Events',
                    ],
                ],
            ]);

        return view('pages.projectTimeline', compact('project', 'projectEvents', 'chart'));
    }

    public function showTaskManagementPage(Request $request, Project $project){
        $account = Auth::user();
        try {
            $this->authorize('view', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return redirect()->back();
        }
        $assignedTasks = $account->tasks()->get()->filter(function ($task) use ($project) {
            return is_null($task->finish_date) && $task->getProject()->id === $project->id;
        });
        $taskSortWeight = $project->members()
            ->where('account.id', Auth::id())
            ->first()?->pivot->task_sort_weight ?? 50;

        // Compute summary data
        $taskCount = $assignedTasks->count();
        $startDates = $assignedTasks->pluck('start_date')->map(fn($date) => \Carbon\Carbon::parse($date));
        $deadlineDates = $assignedTasks->pluck('deadline_date')->filter()->map(fn($date) => \Carbon\Carbon::parse($date));
        $priorities = $assignedTasks->pluck('priority')->map(function ($priority) {
            return $priority->value;
        })->toArray();
        $priorityCounts = array_merge(
            ['High' => 0, 'Medium' => 0, 'Low' => 0],
            array_count_values($priorities)
        );
        $startDateRange = $startDates->isNotEmpty() ? $startDates->min()->format('d M Y') . ' - ' . $startDates->max()->format('d M Y') : 'N/A';
        $deadlineRange = $deadlineDates->isNotEmpty() ? $deadlineDates->min()->format('d M Y') . ' - ' . $deadlineDates->max()->format('d M Y') : 'N/A';
        $assignedTasks = $assignedTasks->values();
        return view('pages.taskManagement', compact('project', 'assignedTasks', 'taskSortWeight', 'taskCount', 'startDateRange', 'deadlineRange', 'priorityCounts'));
    }
    /*
     * Update the slider value from the bar in the Project Suggestions Page
     */
    public function updateSliderValue(Request $request, Project $project) {
        $user = Auth::user();

        // Validate the input
        $request->validate([
            'weight' => 'required|integer|min:0|max:100',
        ]);

        // Check if the user is authorized for this project
        try {
            $this->authorize('view', $project);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized action.'], 403);
        }

        // Update the task_sort_weight for the user and project
        DB::table('project_member')
            ->where('account', $user->id)
            ->where('project', $project->id)
            ->update(['task_sort_weight' => $request->input('weight')]);

        return response()->json(['status' => 'success']);
    }

    public function settings(Project $project)
    {
        $this->authorize('view', $project); 
        $isCoordinator = Auth::user()->id === $project->project_coordinator_id;
        $user = Auth::user();
        $userSettings = $project->members()
        ->where('account', $user->id)
        ->first()
        ->pivot;

        return view('pages.settings', compact('project', 'isCoordinator', 'userSettings'));
    }

    public function updatePrivacy(Request $request, Project $project)
    {
        try {
            $this->authorize('updatePrivacy', $project);
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Unauthorized action.',
            ]);
            return response()->json(['error' => 'Failed updating project privacy.'], 403);
        }
       
        $validated = $request->validate([
            'visibility' => 'required|in:public,private',
        ]);

        $project->ispublic = $validated['visibility'] === 'public';
        $project->save();

        $visibilityText = $project->isPublic ? 'public' : 'private';
        session()->flash('message', [
            'type' => 'success',
            'text' => "Privacy settings updated successfully. The project is now {$visibilityText}.",
        ]);

        return redirect()->route('project.settings', ['project' => $project->id])
                        ->with('success', 'Privacy settings updated successfully.');
    }

    public function updateSidebar(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        try {
            $this->authorize('interact', $project);
            $isMember = true;
        }
        catch (\Exception $e) {
            session()->flash('message', [
                'type' => 'success',
                'text' => 'You can´t edit this project´s layout.',
            ]);
            $isMember = false;
        }
        $user = Auth::user();
        $settings = $request->only(['right_up_component', 'right_down_component']);

        // Validação para evitar seleção duplicada
        $validatedData = $request->validate([
            'right_up_component' => 'required|in:forum_component,members_component,analytics_component,productivity_component',
            'right_down_component' => 'required|in:forum_component,members_component,analytics_component,productivity_component|different:right_up_component',
        ]);

        // Obter o projeto e verificar a associação do usuário
        if (!$project->members()->where('account', $user->id)->exists()) {
            return redirect()->back()->with('error', 'You are not part of this project.');
        }

        // Atualizar os valores na tabela pivot
        /*$project->members()->updateExistingPivot($user->id, [
            'forum_component' => $validatedData['right_up_component'] === 'forum_component' ? 'RightUp' : 'None',
            'members_component' => $validatedData['right_up_component'] === 'members_component' ? 'RightUp' : 'None',
            'analytics_component' => $validatedData['right_up_component'] === 'analytics_component' ? 'RightUp' : 'None',
            'productivity_component' => $validatedData['right_up_component'] === 'productivity_component' ? 'RightUp' : 'None',
            'forum_component' => $validatedData['right_down_component'] === 'forum_component' ? 'RightDown' : 'None',
            'members_component' => $validatedData['right_down_component'] === 'members_component' ? 'RightDown' : 'None',
            'analytics_component' => $validatedData['right_down_component'] === 'analytics_component' ? 'RightDown' : 'None',
            'productivity_component' => $validatedData['right_down_component'] === 'productivity_component' ? 'RightDown' : 'None',
        ]);*/

        $updateData = [
            'forum_component' => 'None',
            'members_component' => 'None',
            'analytics_component' => 'None',
            'productivity_component' => 'None',
        ];

        $updateData[$validatedData['right_up_component']] = 'RightUp';
        $updateData[$validatedData['right_down_component']] = 'RightDown';
    
        // Atualizar os valores na tabela pivot
        $project->members()->updateExistingPivot($user->id, $updateData);

        session()->flash('message', [
            'type' => 'success',
            'text' => "Sidebar updated successfully.",
        ]);

        return redirect()->route('project.show', ['project' => $projectId])
            ->with('message', 'Sidebar updated successfully!');
    }


}


