<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TaskTable;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Account;
use Illuminate\Support\Facades\Validator;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list(Request $request)
    {
        if (!Auth::check()){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }
        
        else{
            $search = $request->input('search', '');
            $projects = [];
            if ($search) {
                $projects = Auth::user()->projects()->selectraw(
                    "*, ts_rank(tsvectors, to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')) as rank",
                    [$search]
                )->whereRaw(
                    "tsvectors @@ to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')",
                    [$search]
                )->orderByDesc('rank')->paginate(10, ['*'], 'my_projects');
                $favouriteProjects = Auth::user()->projects()->wherePivot('is_favourite', true)->selectraw(
                    "*, ts_rank(tsvectors, to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')) as rank",
                    [$search]
                )->whereRaw(
                    "tsvectors @@ to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')",
                    [$search]
                )->orderByDesc('rank')->paginate(10, ['*'], 'favourite_projects');
            } else {
                $favouriteProjects = Auth::user()->projects()->wherePivot('is_favourite', true)->orderBy('id')->paginate(10, ['*'], 'favourite_projects');
                $projects = Auth::user()->projects()->orderBy('id')->paginate(10, ['*'], 'my_projects');
            }
            return view('pages.projects', ['projects' => $projects, 'favouriteProjects' => $favouriteProjects,'search' => $search]);
        }
    }

    public function searchAjax(Request $request)
    {
        if (!Auth::check()){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }

        else {
            $search = $request->input('search', '');
            $projects = Auth::user()->projects()->selectraw(
                "*, ts_rank(tsvectors, to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')) as rank",
                [$search]
            )->whereRaw(
                "tsvectors @@ to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')",
                [$search]
            )->orderByDesc('rank')->get();

            return response()->json(['projects' => $projects]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check()){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }

        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'isPublic' => 'required|boolean',
            'finishDate' => 'nullable|date|after_or_equal:today',
        ]);
        if ($validator->fails()) {
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Invalid data.',
            ]);
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('activeTab', 'createProjectForm');
        }

        DB::transaction(function () use ($request) {
            $project = new Project();
            $project->name = $request->name;
            $project->description = $request->description;
            $project->project_coordinator_id = Auth::user()->id;
            $project->save();

            $user = Auth::user();
            $user->projects()->attach($project->id, ['is_favourite' => false]);

            //$pos = 0;
            $deletedTasksTable = new TaskTable();
            $deletedTasksTable->name = 'Deleted tasks';
            $deletedTasksTable->project = $project->id;
            $deletedTasksTable->position = 0;
            $deletedTasksTable->save();

            $request->merge(['isPublic' => $request->has('isPublic') ? $request->isPublic : 0]);
        });

        session()->flash('message', [
            'type' => 'success',
            'text' => 'Project created successfully.',
        ]);
        return response();
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        if (!Auth::check()){
            session()->flash('message', [
                'type' => 'error',
                'text' => 'Not logged-in.',
            ]);
            return redirect('/login');
        }

        $user = Auth::user();
        $search = $request->input('search', '');
        $projects = Auth::user()->projects()->orderBy('id')->get();
        $project = Project::with(['members', 'coordinator'])->find($id);

        $taskTables = $project->taskTables()->with(['tasks' => function ($query) use ($search) {
            if ($search) {
                $query->whereRaw(
                    "tsvectors @@ to_tsquery('simple', websearch_to_tsquery('simple', ?)::text || ':*')",
                    [$search]
                )->orderBy('position')->get();
            }
            else {
                $query->orderBy('position')->get();
            }
        }])->where('position', '>', 0)->orderBy('position')->get();

        $isCoordinator = Auth::user()->id === $project->project_coordinator_id;
        return view('pages.project', ['user' => $user, 'project' => $project, 'projects' => $projects, 'taskTables' => $taskTables,'search' => $search, 'isCoordinator' => $isCoordinator]);
    }

    public function removeUserFromProject(Project $project, Account $user)
    {
        $tasks = Task::whereHas('taskTable', function ($query) use ($project) {
            $query->where('project', $project->id);
        })->get();
    
        foreach ($tasks as $task) {
            $task->accounts()->detach($user->id);
        }

        $project->members()->detach($user->id);

        session()->flash('message', [
            'type' => 'success',
            'text' => 'User removed from the project.',
        ]);
        return redirect()->back();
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
}
