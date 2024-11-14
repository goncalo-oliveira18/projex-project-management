<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;


class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        if (!Auth::check()){
            return redirect('/login');
        } 
        
        else{
            $projects = Auth::user()->projects()->orderBy('id')->get();
            return view('pages.projects', ['projects' => $projects]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        if(!Auth::check()) return redirect('/login');

        $user = Auth::user();
        $projects = Auth::user()->projects()->orderBy('id')->get();
        $project = Project::with('members')->find($id);

       // $this->authorize('memberAccess', $project); // nao a funcionar 
        return view('pages.project', ['user' => $user, 'project' => $project, 'projects' => $projects]);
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
